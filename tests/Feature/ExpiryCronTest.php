<?php

declare(strict_types=1);

use App\Mail\AanbodExpiryReminderMail;
use App\Models\Aanbod;
use App\Models\GeocodeCache;
use App\Models\User;
use App\Services\AanbodExpiryService;
use App\Notifications\VerifyEmailReminderDay7Dutch;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

beforeEach(function () {
    config(['stekjes.cron_token' => 'test-cron-token']);
});

test('cron weigert zonder geldige token', function () {
    $this->get('/cron')->assertForbidden();
    $this->withHeader('X-Cron-Token', 'wrong')->get('/cron')->assertForbidden();
});

test('cron stuurt herinnering en purge geocode-cache', function () {
    Mail::fake();

    $user = User::factory()->create([
        'email' => 'owner@example.com',
        'active' => true,
    ]);
    Aanbod::query()->create([
        'user_id' => $user->id,
        'type' => 'uitdelen',
        'tekst' => 'Bessenstekjes voor de buurt',
        'visible' => true,
        'expires_at' => now()->addDays(5),
        'expiry_reminder_sent_at' => null,
    ]);

    GeocodeCache::query()->create([
        'query_key' => 'oud',
        'lat' => 52.1,
        'lon' => 5.1,
        'label' => 'Oud',
        'cached_at' => now()->subDays(120),
    ]);
    GeocodeCache::query()->create([
        'query_key' => 'nieuw',
        'lat' => 52.2,
        'lon' => 5.2,
        'label' => 'Nieuw',
        'cached_at' => now(),
    ]);

    $this->withHeader('X-Cron-Token', 'test-cron-token')
        ->getJson('/cron')
        ->assertOk()
        ->assertJsonPath('ok', true)
        ->assertJsonPath('jobs.expiry_reminders.sent', 1)
        ->assertJsonPath('jobs.verification_reminders.enabled', false)
        ->assertJsonPath('jobs.activation_reminders.enabled', false)
        ->assertJsonPath('jobs.unverified_deletions.enabled', false)
        ->assertJsonPath('jobs.unverified_deletions.sent', 0)
        ->assertJsonPath('jobs.unverified_deletions.purged', 0)
        ->assertJsonPath('jobs.unverified_deletions.onbevestigd_actief', 0)
        ->assertJsonPath('jobs.unverified_deletions.op_dag_7', 0)
        ->assertJsonPath('jobs.unverified_deletions.op_dag_14', 0)
        ->assertJsonPath('jobs.unverified_deletions.op_dag_20_of_ouder', 0)
        ->assertJsonPath('jobs.unverified_deletions.notice_in_termijn', 0)
        ->assertJsonPath('jobs.purge_geocode_cache.deleted', 1)
        ->assertJsonPath('jobs.purge_mail_log.deleted', 0);

    Mail::assertSent(AanbodExpiryReminderMail::class);
    expect(Aanbod::query()->first()->renew_token)->not->toBeNull();
    expect(GeocodeCache::query()->where('query_key', 'oud')->exists())->toBeFalse();
    expect(GeocodeCache::query()->where('query_key', 'nieuw')->exists())->toBeTrue();
});

test('cron-run voor onbevestigde accounts logt voorraad ná versturen', function () {
    Mail::fake();
    Notification::fake();
    Config::set('stekjes.unverified_deletion.enabled', true);

    $klaar = User::factory()->unverified()->create([
        'email' => 'cron-dag7@example.test',
        'active' => true,
        'created_at' => now()->subDays(8),
        'verification_reminder_sent_at' => now()->subDays(7),
    ]);

    $this->withHeader('X-Cron-Token', 'test-cron-token')
        ->getJson('/cron')
        ->assertOk()
        ->assertJsonPath('ok', true)
        ->assertJsonPath('jobs.unverified_deletions.enabled', true)
        ->assertJsonPath('jobs.unverified_deletions.dry_run', false)
        ->assertJsonPath('jobs.unverified_deletions.sent_dag7', 1)
        ->assertJsonPath('jobs.unverified_deletions.sent', 0)
        ->assertJsonPath('jobs.unverified_deletions.purged', 0)
        ->assertJsonPath('jobs.unverified_deletions.onbevestigd_actief', 1)
        ->assertJsonPath('jobs.unverified_deletions.op_dag_7', 1)
        ->assertJsonPath('jobs.unverified_deletions.eligible_herinnering_dag7', 0)
        ->assertJsonPath('jobs.unverified_deletions.notice_in_termijn', 0);

    Notification::assertSentTo($klaar, VerifyEmailReminderDay7Dutch::class);
    expect($klaar->fresh()->verification_reminder_day7_sent_at)->not->toBeNull();
});

test('eenklik verlengen via token werkt eenmalig', function () {
    $service = app(AanbodExpiryService::class);
    $user = User::factory()->create();
    $token = $service->makeRenewToken();

    $aanbod = Aanbod::query()->create([
        'user_id' => $user->id,
        'type' => 'ophalen',
        'tekst' => 'Zoek tomaten',
        'visible' => true,
        'expires_at' => now()->addDays(3),
        'renew_token' => $token,
        'renew_token_expires' => now()->addDays(7),
        'expiry_reminder_sent_at' => now(),
    ]);

    $this->get(route('account.aanbod-verlengen', ['token' => $token]))
        ->assertOk()
        ->assertSee('Aanbod verlengd', false);

    $aanbod->refresh();
    expect($aanbod->renew_token)->toBeNull();
    expect($aanbod->expires_at->greaterThan(now()->addDays(50)))->toBeTrue();

    $this->get(route('account.aanbod-verlengen', ['token' => $token]))
        ->assertOk()
        ->assertSee('Verlengen mislukt', false);
});
