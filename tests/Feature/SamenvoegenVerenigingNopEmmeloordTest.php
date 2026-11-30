<?php

declare(strict_types=1);

use App\Models\Aanbod;
use App\Models\User;
use App\Models\Vereniging;
use App\Services\SamenvoegenGroeiBloeiNop;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

function groeiBloeiVereniging(int $id, string $plaats, string $slug): Vereniging
{
    $vereniging = new Vereniging;
    $vereniging->id = $id;
    $vereniging->slug = $slug;
    $vereniging->naam = SamenvoegenGroeiBloeiNop::VERWACHT_NAAM;
    $vereniging->plaats = $plaats;
    $vereniging->type = 'plantenclub';
    $vereniging->status = Vereniging::STATUS_APPROVED;
    $vereniging->save();

    return $vereniging->fresh();
}

function groeiBloeiLid(?int $id = null): User
{
    $user = User::factory()->create([
        'email_verified_at' => now(),
        'active' => true,
    ]);
    if ($id !== null && (int) $user->id !== $id) {
        DB::table('users')->where('id', $user->id)->update(['id' => $id]);
        $user = User::query()->findOrFail($id);
    }

    return $user;
}

function groeiBloeiKoppel(User $user, int $verenigingId, bool $zichtbaar = false): void
{
    DB::table('vereniging_user')->insert([
        'vereniging_id' => $verenigingId,
        'user_id' => $user->id,
        'zichtbaar' => $zichtbaar,
        'created_at' => now(),
    ]);
}

function groeiBloeiFixture(bool $metLid78OpBron = true, bool $metLid78OpDoel = false): array
{
    $doel = groeiBloeiVereniging(
        SamenvoegenGroeiBloeiNop::DOEL_ID,
        SamenvoegenGroeiBloeiNop::DOEL_PLAATS,
        SamenvoegenGroeiBloeiNop::DOEL_SLUG,
    );
    $bron = groeiBloeiVereniging(
        SamenvoegenGroeiBloeiNop::BRON_ID,
        SamenvoegenGroeiBloeiNop::BRON_PLAATS,
        SamenvoegenGroeiBloeiNop::BRON_SLUG,
    );
    $lid78 = groeiBloeiLid(SamenvoegenGroeiBloeiNop::LID_ID);
    if ($metLid78OpBron) {
        groeiBloeiKoppel($lid78, $bron->id, true);
    }
    if ($metLid78OpDoel) {
        groeiBloeiKoppel($lid78, $doel->id, false);
    }

    return ['doel' => $doel, 'bron' => $bron, 'lid78' => $lid78];
}

test('oude Groei & Bloei Noordoostpolder-URL geeft 301 naar Emmeloord', function () {
    $this->get('/organisaties/'.SamenvoegenGroeiBloeiNop::BRON_SLUG)
        ->assertStatus(301)
        ->assertRedirect('/organisaties/'.SamenvoegenGroeiBloeiNop::DOEL_SLUG);
});

test('gp:samenvoegen-vereniging-nop-emmeloord dry-run schrijft niets', function () {
    $fixture = groeiBloeiFixture();
    $alleenBron = groeiBloeiLid();
    groeiBloeiKoppel($alleenBron, SamenvoegenGroeiBloeiNop::BRON_ID);

    $this->artisan('gp:samenvoegen-vereniging-nop-emmeloord')
        ->expectsOutputToContain('Dry-run: er wordt niets opgeslagen.')
        ->expectsOutputToContain('koppelingen_bron: 2')
        ->expectsOutputToContain('koppelingen_te_verplaatsen: 2')
        ->assertSuccessful();

    expect(Vereniging::query()->whereKey(SamenvoegenGroeiBloeiNop::BRON_ID)->exists())->toBeTrue()
        ->and(DB::table('vereniging_user')->where('vereniging_id', SamenvoegenGroeiBloeiNop::BRON_ID)->count())->toBe(2)
        ->and(DB::table('vereniging_user')->where('vereniging_id', SamenvoegenGroeiBloeiNop::DOEL_ID)->count())->toBe(0);
});

test('apply verplaatst koppelingen, voorkomt dubbels, neemt zichtbaar over en verwijdert id 7', function () {
    $fixture = groeiBloeiFixture(metLid78OpBron: true, metLid78OpDoel: true);
    $alleenBron = groeiBloeiLid();
    groeiBloeiKoppel($alleenBron, SamenvoegenGroeiBloeiNop::BRON_ID, true);
    $alOpDoel = groeiBloeiLid();
    groeiBloeiKoppel($alOpDoel, SamenvoegenGroeiBloeiNop::DOEL_ID, false);
    groeiBloeiKoppel($alOpDoel, SamenvoegenGroeiBloeiNop::BRON_ID, true);
    Aanbod::factory()->create(['user_id' => $alleenBron->id]);

    $this->artisan('gp:samenvoegen-vereniging-nop-emmeloord', ['--apply' => true])
        ->expectsOutputToContain('koppelingen_te_verplaatsen: 1')
        ->expectsOutputToContain('koppelingen_te_verwijderen_als_dubbel: 2')
        ->expectsOutputToContain('zichtbaar_overgenomen: 2')
        ->expectsOutputToContain('aanbod_van_leden_bron: 1')
        ->expectsOutputToContain('Samenvoegen afgerond')
        ->assertSuccessful();

    expect(Vereniging::query()->whereKey(SamenvoegenGroeiBloeiNop::BRON_ID)->exists())->toBeFalse()
        ->and(Vereniging::query()->whereKey(SamenvoegenGroeiBloeiNop::DOEL_ID)->exists())->toBeTrue()
        ->and(DB::table('vereniging_user')->where('vereniging_id', SamenvoegenGroeiBloeiNop::BRON_ID)->count())->toBe(0)
        ->and(DB::table('vereniging_user')->where('vereniging_id', SamenvoegenGroeiBloeiNop::DOEL_ID)->count())->toBe(3)
        ->and(DB::table('vereniging_user')->where('vereniging_id', SamenvoegenGroeiBloeiNop::DOEL_ID)->where('user_id', SamenvoegenGroeiBloeiNop::LID_ID)->exists())->toBeTrue()
        ->and((int) DB::table('vereniging_user')->where('vereniging_id', SamenvoegenGroeiBloeiNop::DOEL_ID)->where('user_id', SamenvoegenGroeiBloeiNop::LID_ID)->value('zichtbaar'))->toBe(1)
        ->and((int) DB::table('vereniging_user')->where('vereniging_id', SamenvoegenGroeiBloeiNop::DOEL_ID)->where('user_id', $alOpDoel->id)->value('zichtbaar'))->toBe(1)
        ->and(DB::table('vereniging_user')->where('vereniging_id', SamenvoegenGroeiBloeiNop::DOEL_ID)->where('user_id', $alleenBron->id)->exists())->toBeTrue()
        ->and(Aanbod::query()->where('user_id', $alleenBron->id)->count())->toBe(1);
});

test('apply is idempotent als id 7 al weg is', function () {
    groeiBloeiFixture(metLid78OpBron: false, metLid78OpDoel: true);
    Vereniging::query()->whereKey(SamenvoegenGroeiBloeiNop::BRON_ID)->delete();

    $this->artisan('gp:samenvoegen-vereniging-nop-emmeloord', ['--apply' => true])
        ->expectsOutputToContain('Al samengevoegd')
        ->assertSuccessful();

    expect(Vereniging::query()->whereKey(SamenvoegenGroeiBloeiNop::DOEL_ID)->exists())->toBeTrue()
        ->and(DB::table('vereniging_user')->where('vereniging_id', SamenvoegenGroeiBloeiNop::DOEL_ID)->where('user_id', SamenvoegenGroeiBloeiNop::LID_ID)->exists())->toBeTrue();
});

test('command weigert bij onverwachte plaats', function () {
    groeiBloeiFixture();
    Vereniging::query()->whereKey(SamenvoegenGroeiBloeiNop::BRON_ID)->update(['plaats' => 'Urk']);

    $this->artisan('gp:samenvoegen-vereniging-nop-emmeloord', ['--apply' => true])
        ->expectsOutputToContain('onverwachte plaats')
        ->assertFailed();

    expect(Vereniging::query()->whereKey(SamenvoegenGroeiBloeiNop::BRON_ID)->exists())->toBeTrue();
});

test('command weigert als lid 78 nergens hangt', function () {
    groeiBloeiFixture(metLid78OpBron: false, metLid78OpDoel: false);

    $this->artisan('gp:samenvoegen-vereniging-nop-emmeloord')
        ->expectsOutputToContain('hangt niet aan id')
        ->assertFailed();
});

test('deploy samenvoegen-vereniging-nop-emmeloord endpoint dry-run en apply', function () {
    config(['stekjes.deploy_token' => 'test-token', 'stekjes.deploy_endpoint_enabled' => true]);
    groeiBloeiFixture();

    $this->postJson('/deploy/samenvoegen-vereniging-nop-emmeloord', ['apply' => false], [
        'Authorization' => 'Bearer test-token',
    ])->assertOk()
        ->assertJsonPath('ok', true)
        ->assertJsonPath('apply', false)
        ->assertJsonStructure(['output']);

    expect(Vereniging::query()->whereKey(SamenvoegenGroeiBloeiNop::BRON_ID)->exists())->toBeTrue();

    $this->postJson('/deploy/samenvoegen-vereniging-nop-emmeloord', ['apply' => true], [
        'Authorization' => 'Bearer test-token',
    ])->assertOk()
        ->assertJsonPath('apply', true);

    expect(Vereniging::query()->whereKey(SamenvoegenGroeiBloeiNop::BRON_ID)->exists())->toBeFalse()
        ->and(DB::table('vereniging_user')->where('vereniging_id', SamenvoegenGroeiBloeiNop::DOEL_ID)->where('user_id', SamenvoegenGroeiBloeiNop::LID_ID)->exists())->toBeTrue();

    $this->postJson('/deploy/samenvoegen-vereniging-nop-emmeloord')->assertForbidden();
});

test('alle POST /deploy-routes staan in de CSRF-uitzonderingen', function () {
    $bron = file_get_contents(base_path('bootstrap/app.php'));
    expect($bron)->toContain("'deploy/samenvoegen-vereniging-nop-emmeloord'");

    $deployPost = collect(Route::getRoutes())
        ->filter(fn ($route) => in_array('POST', $route->methods(), true)
            && str_starts_with($route->uri(), 'deploy/'))
        ->map(fn ($route) => $route->uri())
        ->unique()
        ->values();

    expect($deployPost)->not->toBeEmpty();
    foreach ($deployPost as $uri) {
        expect($bron)->toContain("'".$uri."'");
    }
});
