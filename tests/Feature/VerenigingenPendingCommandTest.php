<?php

declare(strict_types=1);

use App\Models\User;
use App\Models\Vereniging;
use App\Services\VerenigingModeratie;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;

test('verenigingen:pending --json geeft count en items', function () {
    $maker = User::factory()->create([
        'name' => 'Pending Maker',
        'email' => 'pending-maker@example.com',
        'email_verified_at' => now(),
    ]);
    $v = Vereniging::query()->create([
        'slug' => 'pending-json-club',
        'naam' => 'Pending JSON Club',
        'plaats' => 'Delft',
        'type' => 'tuinvereniging',
        'status' => Vereniging::STATUS_PENDING,
        'created_by' => $maker->id,
        'vraag_tekst' => VerenigingModeratie::DEFAULT_VRAAG,
        'vraag_mailed_at' => now(),
    ]);
    Vereniging::query()->create([
        'slug' => 'approved-niet-in-pending',
        'naam' => 'Al Goedgekeurd',
        'plaats' => 'Delft',
        'type' => 'volkstuin',
        'status' => Vereniging::STATUS_APPROVED,
        'created_by' => $maker->id,
    ]);

    expect(Artisan::call('verenigingen:pending', ['--json' => true]))->toBe(0);
    $json = json_decode(Artisan::output(), true);
    expect($json)->toBeArray()
        ->and($json['count'])->toBe(1)
        ->and($json['items'][0]['id'])->toBe($v->id)
        ->and($json['items'][0]['naam'])->toBe('Pending JSON Club')
        ->and($json['items'][0]['vraag']['tekst'])->toBe(VerenigingModeratie::DEFAULT_VRAAG);
});

test('pending webhook doet geen HTTP-call bij count 0', function () {
    Http::fake();
    config([
        'stekjes.verenigingen_pending_webhook_url' => 'https://hooks.example.test/pending',
        'stekjes.verenigingen_pending_webhook_secret' => 'geheim',
    ]);

    expect(Artisan::call('verenigingen:pending', [
        '--json' => true,
        '--notify-webhook' => true,
    ]))->toBe(0);
    expect(json_decode(Artisan::output(), true))->toBe(['count' => 0, 'items' => []]);
    Http::assertNothingSent();
});

test('pending webhook POST bij count > 0 met secret-header', function () {
    Http::fake([
        'https://hooks.example.test/pending' => Http::response(['ok' => true], 200),
    ]);
    config([
        'stekjes.verenigingen_pending_webhook_url' => 'https://hooks.example.test/pending',
        'stekjes.verenigingen_pending_webhook_secret' => 'geheim-token',
    ]);

    $maker = User::factory()->create([
        'email' => 'webhook-maker@example.com',
        'email_verified_at' => now(),
    ]);
    Vereniging::query()->create([
        'slug' => 'webhook-pending-club',
        'naam' => 'Webhook Pending Club',
        'plaats' => 'Gouda',
        'type' => 'buurttuin',
        'status' => Vereniging::STATUS_PENDING,
        'created_by' => $maker->id,
    ]);

    $this->artisan('verenigingen:pending', [
        '--json' => true,
        '--notify-webhook' => true,
    ])->assertSuccessful();

    Http::assertSent(function (Request $request) {
        $data = $request->data();

        return $request->url() === 'https://hooks.example.test/pending'
            && $request->method() === 'POST'
            && $request->hasHeader('X-Webhook-Secret', 'geheim-token')
            && ($data['count'] ?? null) === 1
            && is_array($data['items'] ?? null)
            && ($data['items'][0]['naam'] ?? null) === 'Webhook Pending Club';
    });
});
