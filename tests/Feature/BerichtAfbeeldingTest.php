<?php

declare(strict_types=1);

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Services\AvgService;
use App\Services\ImageProcessor;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Mail::fake();
    Storage::fake('bericht_fotos');
    $this->sender = User::factory()->create();
    $this->recipient = User::factory()->create();
    $this->conversation = Conversation::query()->create([
        'user_a_id' => $this->sender->id,
        'user_b_id' => $this->recipient->id,
    ]);
    $this->actingAs($this->sender);
});

// Echte beeldbytes; niet alleen de door UploadedFile::fake opgegeven MIME.
function chatImage(string $extension = 'jpg'): UploadedFile
{
    $image = imagecreatetruecolor(32, 24);
    ob_start();
    match ($extension) {
        'jpg' => imagejpeg($image),
        'png' => imagepng($image),
        'webp' => imagewebp($image),
        'gif' => imagegif($image),
    };
    $bytes = ob_get_clean();
    imagedestroy($image);

    return UploadedFile::fake()->createWithContent('foto.'.$extension, $bytes);
}

function chatPhotoRoute(Conversation $conversation, Message $message, ?string $variant = null): string
{
    return route('account.gesprek.foto', ['gesprek' => $conversation, 'message' => $message, 'variant' => $variant]);
}

test('echte afbeeldingen worden privé herschreven en zijn zichtbaar voor beide deelnemers', function (string $extension, string $body) {
    $response = $this->post(route('account.gesprek.store', $this->conversation), [
        'image' => chatImage($extension), 'body' => $body, 'form_started' => time(),
    ], ['Accept' => 'application/json'])->assertCreated()->assertJsonPath('ok', true)
        ->assertJsonPath('message.body', $body);
    $message = Message::query()->sole();
    expect($message->image_disk)->toBe('bericht_fotos')
        ->and($message->image_path)->toMatch('/^[a-zA-Z0-9]{40}\.jpg$/')
        ->and($message->image_mime)->toBe('image/jpeg')
        ->and($message->image_width)->toBe(32)
        ->and($message->image_height)->toBe(24)
        ->and($message->body)->toBe($body);
    $disk = Storage::disk('bericht_fotos');
    $disk->assertExists([$message->image_path, $message->image_thumb_path]);
    expect(strlen($disk->get($message->image_path)))->toBe($message->image_bytes);
    $url = $response->json('message.image_url');
    expect($url)->toBe(chatPhotoRoute($this->conversation, $message));
    foreach ([$this->sender, $this->recipient] as $user) {
        $this->actingAs($user)->get(route('account.gesprek', $this->conversation))
            ->assertOk()->assertSee($url)->assertSee($response->json('message.image_thumb_url'));
        foreach ([null, 'full', 'thumb'] as $variant) {
            $photo = $this->get(chatPhotoRoute($this->conversation, $message, $variant))
                ->assertOk()->assertHeader('Content-Type', 'image/jpeg')
                ->assertHeader('X-Content-Type-Options', 'nosniff');
            expect($photo->headers->get('Cache-Control'))->toContain('private', 'no-store', 'max-age=0');
        }
    }
})->with(['jpg', 'png', 'webp', 'gif'])->with(['', 'Hier is de foto.']);

test('onveilige en vermomde bestanden worden geweigerd', function (string $name, string $content) {
    $this->post(route('account.gesprek.store', $this->conversation), [
        'image' => UploadedFile::fake()->createWithContent($name, $content),
    ], ['Accept' => 'application/json'])->assertUnprocessable()->assertJsonPath('ok', false)->assertJsonStructure(['error']);
    expect(Message::query()->count())->toBe(0)
        ->and(Storage::disk('bericht_fotos')->allFiles())->toBe([]);
})->with([
    ['foto.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'],
    ['foto.php', '<?php echo "test";'],
    ['foto.jpg', 'Dit is geen JPEG.'],
]);

test('echte afbeelding met verkeerde extensie wordt geweigerd', function () {
    $file = chatImage();
    $this->post(route('account.gesprek.store', $this->conversation), [
        'image' => UploadedFile::fake()->createWithContent('foto.php', file_get_contents($file->getPathname())),
    ], ['Accept' => 'application/json'])->assertUnprocessable()->assertJsonPath('ok', false);
    expect(Message::query()->count())->toBe(0);
});

test('ingestelde maximale bestandsgrootte wordt gehandhaafd', function () {
    config(['stekjes.bericht_fotos.max_bytes' => 100]);
    $this->post(route('account.gesprek.store', $this->conversation), ['image' => chatImage()], ['Accept' => 'application/json'])
        ->assertUnprocessable()->assertJsonPath('ok', false);
    expect(Message::query()->count())->toBe(0)
        ->and(Storage::disk('bericht_fotos')->allFiles())->toBe([]);
});

test('foto route weigert derden gasten en berichten uit een ander gesprek', function () {
    $this->post(route('account.gesprek.store', $this->conversation), ['image' => chatImage()]);
    $message = Message::query()->sole();
    $third = User::factory()->create();
    $url = chatPhotoRoute($this->conversation, $message);
    $this->actingAs($third)->get($url)->assertForbidden();
    $this->app['auth']->forgetGuards();
    $this->get($url)->assertRedirect(route('account.inloggen'));
    $other = Conversation::query()->create(['user_a_id' => $this->sender->id, 'user_b_id' => $third->id]);
    $this->actingAs($this->sender)->get(chatPhotoRoute($other, $message))->assertNotFound();
    $this->get(chatPhotoRoute($this->conversation, $message, 'invalid'))->assertNotFound();
});

test('padtraversal en symlinks buiten de privémap zijn geblokkeerd', function () {
    $this->post(route('account.gesprek.store', $this->conversation), ['image' => chatImage()]);
    $message = Message::query()->sole();
    $disk = Storage::disk('bericht_fotos');
    $outside = dirname(rtrim($disk->path(''), '/')).'/chat-outside.jpg';
    file_put_contents($outside, $disk->get($message->image_path));
    try {
        foreach (['../chat-outside.jpg', $outside, "bad\0.jpg", '..\\chat-outside.jpg'] as $path) {
            $message->update(['image_path' => $path]);
            $this->get(chatPhotoRoute($this->conversation, $message))->assertNotFound();
        }
        symlink($outside, $disk->path('outside.jpg'));
        $message->update(['image_path' => 'outside.jpg']);
        $this->get(chatPhotoRoute($this->conversation, $message))->assertNotFound();
    } finally {
        @unlink($disk->path('outside.jpg'));
        @unlink($outside);
    }
});

test('JPEG EXIF en bijgesloten inhoud verdwijnen bij opnieuw coderen', function (string $driver) {
    if ($driver === ImageProcessor::DRIVER_IMAGICK && ! extension_loaded('imagick')) {
        $this->markTestSkipped('Imagick is niet beschikbaar.');
    }
    $this->app->instance(ImageProcessor::class, new ImageProcessor($driver));
    $file = chatImage();
    $jpeg = file_get_contents($file->getPathname());
    // Geldige EXIF/TIFF met ImageDescription (ASCII).
    $description = "GPS-PRIVACY-TEST\0";
    $exif = "Exif\0\0II".pack('vV', 42, 8).pack('v', 1)
        .pack('vvVV', 0x010E, 2, strlen($description), 26).pack('V', 0).$description;
    $bytes = substr($jpeg, 0, 2)."\xFF\xE1".pack('n', strlen($exif) + 2).$exif.substr($jpeg, 2).'APPENDED-PAYLOAD';
    $upload = UploadedFile::fake()->createWithContent('exif.jpg', $bytes);
    expect(exif_read_data($upload->getPathname())['ImageDescription'])->toBe('GPS-PRIVACY-TEST');
    $this->post(route('account.gesprek.store', $this->conversation), ['image' => $upload], ['Accept' => 'application/json'])->assertCreated();
    $message = Message::query()->sole();
    foreach ([$message->image_path, $message->image_thumb_path] as $path) {
        $stored = Storage::disk('bericht_fotos')->get($path);
        expect($stored)->not->toContain('Exif', 'GPS-PRIVACY-TEST', 'APPENDED-PAYLOAD');
        expect(exif_read_data(Storage::disk('bericht_fotos')->path($path))['ImageDescription'] ?? null)->toBeNull();
    }
})->with([ImageProcessor::DRIVER_GD, ImageProcessor::DRIVER_IMAGICK]);

test('gesprek wordt niet gecachet en snelle tekstberichten krijgen direct een JSON berichtobject', function () {
    $response = $this->get(route('account.gesprek', $this->conversation))->assertOk()->assertHeader('Pragma', 'no-cache');
    expect($response->headers->get('Cache-Control'))->toContain('no-store', 'private');
    foreach (['Hallo', 'Nog een bericht'] as $body) {
        $this->post(route('account.gesprek.store', $this->conversation), [
            'body' => $body, 'form_started' => time(),
        ], ['Accept' => 'application/json'])->assertCreated()->assertJsonPath('ok', true)
            ->assertJsonPath('message.body', $body)->assertJsonPath('message.image_url', null)
            ->assertJsonStructure(['message' => ['id', 'sender_id', 'body', 'created_at', 'image_url', 'image_thumb_url']]);
    }
    $this->post(route('account.gesprek.store', $this->conversation), ['image' => chatImage(), 'form_started' => time()], ['Accept' => 'application/json'])
        ->assertCreated()->assertJsonPath('ok', true)->assertJsonPath('message.body', '');
    expect(Message::query()->count())->toBe(3);
});

test('HTML fallback zonder Referer gaat terug naar het gesprek bij succes en fout', function () {
    $this->post(route('account.gesprek.store', $this->conversation), ['body' => 'Hallo'])
        ->assertRedirect(route('account.gesprek', $this->conversation));
    $this->post(route('account.gesprek.store', $this->conversation), ['image' => chatImage()])
        ->assertRedirect(route('account.gesprek', $this->conversation));
    $this->post(route('account.gesprek.store', $this->conversation), [])
        ->assertRedirect(route('account.gesprek', $this->conversation))->assertSessionHas('error');
});

test('lege berichten en honeypot worden geweigerd en rate limit blijft werken', function () {
    $url = route('account.gesprek.store', $this->conversation);
    $this->postJson($url, [])->assertUnprocessable()->assertJsonPath('ok', false);
    $this->postJson($url, ['body' => 'Hallo', 'website' => 'spam'])->assertUnprocessable();
    RateLimiter::increment('message:127.0.0.1', 3600, 30);
    $this->postJson($url, ['body' => 'Hallo'])->assertStatus(429)->assertJsonPath('ok', false);
    expect(Message::query()->count())->toBe(0);
});

test('account wissen verwijdert ook fotos van de gesprekspartner', function () {
    $this->post(route('account.gesprek.store', $this->conversation), ['image' => chatImage()]);
    $this->actingAs($this->recipient)->post(route('account.gesprek.store', $this->conversation), ['image' => chatImage()]);
    expect(Storage::disk('bericht_fotos')->allFiles())->toHaveCount(4);
    app(AvgService::class)->purgeUserAccount($this->sender);
    expect(Message::query()->count())->toBe(0)
        ->and(Storage::disk('bericht_fotos')->allFiles())->toBe([]);
});

test('gesprek.js gebruikt form.getAttribute(action) omdat input[name=action] form.action overschaduwt', function () {
    $js = (string) file_get_contents(resource_path('js/gesprek.js'));

    expect($js)->toContain("form.getAttribute('action')");
    expect($js)->not->toContain('fetch(form.action');
});
