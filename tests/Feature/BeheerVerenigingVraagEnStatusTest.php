<?php

declare(strict_types=1);

use App\Models\MailLog;
use App\Models\User;
use App\Models\Vereniging;
use App\Notifications\VerenigingGoedgekeurd;
use App\Notifications\VerenigingVerborgen;
use App\Notifications\VerenigingVraag;
use App\Services\VerenigingModeratie;
use Illuminate\Support\Facades\Notification;

function vraagStatusAdmin(string $email = 'vraag-admin@example.com'): User
{
    config(['stekjes.admin_dashboard_emails' => [$email]]);

    return User::factory()->create([
        'name' => 'Beheerder',
        'email' => $email,
        'email_verified_at' => now(),
    ]);
}

function vraagStatusMaker(string $email = 'vraag-maker@example.com'): User
{
    return User::factory()->create([
        'name' => 'Aanmaker',
        'email' => $email,
        'email_verified_at' => now(),
        'locatie_label' => '2011',
        'lat' => 52.381,
        'lon' => 4.637,
    ]);
}

function vraagStatusPending(User $maker, string $naam = 'Volkstuin Vraag'): Vereniging
{
    return Vereniging::query()->create([
        'slug' => 'volkstuin-vraag-'.uniqid(),
        'naam' => $naam,
        'plaats' => 'Haarlem',
        'type' => 'volkstuin',
        'status' => Vereniging::STATUS_PENDING,
        'created_by' => $maker->id,
    ]);
}

test('vraag stellen met standaardtekst mailt aanmaker en toont badge', function () {
    Notification::fake();
    $admin = vraagStatusAdmin();
    $maker = vraagStatusMaker();
    $v = vraagStatusPending($maker);

    $this->actingAs($admin)
        ->post(route('beheer.verenigingen.vraag', $v), [])
        ->assertRedirect(route('beheer.verenigingen'))
        ->assertSessionHas('status');

    $v->refresh();
    expect($v->vraag_tekst)->toBe(VerenigingModeratie::DEFAULT_VRAAG)
        ->and($v->vraag_mailed_at)->not->toBeNull();

    Notification::assertSentTo($maker, VerenigingVraag::class, function (VerenigingVraag $n) use ($v) {
        $mail = $n->toMail((object) []);
        $lines = collect($mail->introLines)->implode(' ');

        return $n->vereniging->is($v)
            && $n->vraag === VerenigingModeratie::DEFAULT_VRAAG
            && str_contains($lines, VerenigingModeratie::DEFAULT_VRAAG)
            && str_contains($lines, 'Ik heb')
            && ! preg_match('/\b[Ww]e\b/', $lines)
            && ! preg_match('/\b[Ww]ij\b/', $lines)
            && str_contains((string) $mail->salutation, (string) config('site.maker'));
    });

    expect(MailLog::query()->where('type', 'VerenigingVraag')->where('user_id', $maker->id)->value('status'))
        ->toBe('ok');

    $this->actingAs($admin)
        ->get(route('beheer.verenigingen'))
        ->assertOk()
        ->assertSee('Vraag stellen', false)
        ->assertSee('Vraag verstuurd', false)
        ->assertSee(VerenigingModeratie::DEFAULT_VRAAG, false);
});

test('vraag stellen met aangepaste tekst slaat die op', function () {
    Notification::fake();
    $admin = vraagStatusAdmin('vraag-admin2@example.com');
    $maker = vraagStatusMaker('vraag-maker2@example.com');
    $v = vraagStatusPending($maker, 'Tuinpark Eigen Vraag');
    $vraag = 'Kun je kort vertellen hoe jullie stekjes delen?';

    $this->actingAs($admin)
        ->post(route('beheer.verenigingen.vraag', $v), ['vraag' => $vraag])
        ->assertRedirect(route('beheer.verenigingen'));

    expect($v->fresh()->vraag_tekst)->toBe($vraag);
    Notification::assertSentTo($maker, VerenigingVraag::class, fn (VerenigingVraag $n) => $n->vraag === $vraag);
});

test('vraag stellen zonder aanmaker faalt netjes', function () {
    Notification::fake();
    $admin = vraagStatusAdmin('vraag-admin3@example.com');
    $v = Vereniging::query()->create([
        'slug' => 'zonder-maker-vraag',
        'naam' => 'Zonder Maker',
        'plaats' => 'Utrecht',
        'type' => 'tuinvereniging',
        'status' => Vereniging::STATUS_PENDING,
        'created_by' => null,
    ]);

    $this->actingAs($admin)
        ->post(route('beheer.verenigingen.vraag', $v))
        ->assertRedirect(route('beheer.verenigingen'))
        ->assertSessionHasErrors('vereniging');

    Notification::assertNothingSent();
    expect($v->fresh()->vraag_mailed_at)->toBeNull();

    $html = $this->actingAs($admin)->get(route('beheer.verenigingen'))->assertOk()->getContent();
    expect($html)->toContain('Vraag stellen niet mogelijk')
        ->and($html)->not->toContain('action="'.route('beheer.verenigingen.vraag', $v).'"');
});

test('vraag stellen is alleen voor beheerders', function () {
    $maker = vraagStatusMaker('vraag-maker4@example.com');
    $v = vraagStatusPending($maker, 'Geen Beheer');

    $this->actingAs($maker)
        ->post(route('beheer.verenigingen.vraag', $v), ['vraag' => 'Test?'])
        ->assertRedirect(route('beheer.login'));
});

test('verbergen stuurt standaardmail zonder reden', function () {
    Notification::fake();
    $admin = vraagStatusAdmin('hide-admin@example.com');
    $maker = vraagStatusMaker('hide-maker@example.com');
    $v = vraagStatusPending($maker, 'Verberg Standaard');

    $this->actingAs($admin)
        ->post(route('beheer.verenigingen.status', $v), ['status' => 'hidden'])
        ->assertRedirect(route('beheer.verenigingen'));

    expect($v->fresh()->status)->toBe(Vereniging::STATUS_HIDDEN);
    Notification::assertSentTo($maker, VerenigingVerborgen::class, function (VerenigingVerborgen $n) use ($v) {
        $mail = $n->toMail((object) []);
        $lines = collect($mail->introLines)->implode(' ');

        return $n->vereniging->is($v)
            && $n->reden === null
            && str_contains($lines, 'online niet kunnen vinden')
            && str_contains($lines, 'Gratis planten')
            && str_contains($lines, 'beantwoord deze mail')
            && str_contains($lines, 'Ik heb')
            && ! preg_match('/\b[Ww]e\b/', $lines)
            && ! preg_match('/\b[Ww]ij\b/', $lines)
            && ! preg_match('/\b[Oo]ns\b/', $lines);
    });
});

test('verbergen met reden neemt die op en sluit vriendelijk af', function () {
    Notification::fake();
    $admin = vraagStatusAdmin('hide-admin2@example.com');
    $maker = vraagStatusMaker('hide-maker2@example.com');
    $v = vraagStatusPending($maker, 'Verberg Met Reden');
    $reden = 'Ik zie vooral een sportvereniging, geen link met planten delen.';

    $this->actingAs($admin)
        ->post(route('beheer.verenigingen.status', $v), [
            'status' => 'hidden',
            'reden' => $reden,
        ])
        ->assertRedirect(route('beheer.verenigingen'));

    Notification::assertSentTo($maker, VerenigingVerborgen::class, function (VerenigingVerborgen $n) use ($reden) {
        $mail = $n->toMail((object) []);
        $lines = collect($mail->introLines)->implode(' ');

        return $n->reden === $reden
            && str_contains($lines, $reden)
            && str_contains($lines, 'beantwoord deze mail')
            && str_contains($lines, 'Dan kijk ik er opnieuw naar');
    });
});

test('gelijke status of geen aanmaker stuurt geen verborgen-mail', function () {
    Notification::fake();
    $admin = vraagStatusAdmin('hide-admin3@example.com');
    $maker = vraagStatusMaker('hide-maker3@example.com');
    $v = vraagStatusPending($maker, 'Al Verborgen');
    $v->update(['status' => Vereniging::STATUS_HIDDEN]);

    $this->actingAs($admin)
        ->post(route('beheer.verenigingen.status', $v), ['status' => 'hidden'])
        ->assertRedirect(route('beheer.verenigingen'));
    Notification::assertNothingSent();

    $zonder = Vereniging::query()->create([
        'slug' => 'hide-zonder-maker',
        'naam' => 'Zonder Maker Hide',
        'plaats' => 'Leiden',
        'type' => 'anders',
        'status' => Vereniging::STATUS_PENDING,
        'created_by' => null,
    ]);
    $this->actingAs($admin)
        ->post(route('beheer.verenigingen.status', $zonder), ['status' => 'hidden'])
        ->assertRedirect(route('beheer.verenigingen'));
    Notification::assertNothingSent();
    expect($zonder->fresh()->status)->toBe(Vereniging::STATUS_HIDDEN);
});

test('goedkeuren via service mailt eenmaal; artisan set-status gebruikt dezelfde flow', function () {
    Notification::fake();
    $maker = vraagStatusMaker('artisan-maker@example.com');
    $v = vraagStatusPending($maker, 'Artisan Goedkeuren');

    $this->artisan('verenigingen:set-status', [
        'id' => $v->id,
        'status' => 'goedgekeurd',
    ])->assertSuccessful();

    expect($v->fresh()->status)->toBe(Vereniging::STATUS_APPROVED)
        ->and($v->fresh()->approval_mailed_at)->not->toBeNull();
    Notification::assertSentTo($maker, VerenigingGoedgekeurd::class);

    Notification::fake();
    $this->artisan('verenigingen:set-status', [
        'id' => $v->id,
        'status' => 'goedgekeurd',
    ])->assertSuccessful();
    Notification::assertNothingSent();

    Notification::fake();
    $this->artisan('verenigingen:set-status', [
        'id' => $v->id,
        'status' => 'verborgen',
        '--reden' => 'Tijdelijk offline gezet.',
    ])->assertSuccessful();
    expect($v->fresh()->status)->toBe(Vereniging::STATUS_HIDDEN);
    Notification::assertSentTo($maker, VerenigingVerborgen::class, fn (VerenigingVerborgen $n) => $n->reden === 'Tijdelijk offline gezet.');
});

test('beheer pagina toont vraag- en verberg-formulieren', function () {
    $admin = vraagStatusAdmin('ui-admin@example.com');
    $maker = vraagStatusMaker('ui-maker@example.com');
    $v = vraagStatusPending($maker, 'UI Formulieren');
    $v->forceFill([
        'vraag_tekst' => VerenigingModeratie::DEFAULT_VRAAG,
        'vraag_mailed_at' => now(),
    ])->save();

    $this->actingAs($admin)
        ->get(route('beheer.verenigingen'))
        ->assertOk()
        ->assertSee('Vraag stellen', false)
        ->assertSee('Vraag verstuurd', false)
        ->assertSee('Verbergen', false)
        ->assertSee('Reden (optioneel, komt in de mail)', false)
        ->assertSee(route('beheer.verenigingen.vraag', $v), false);
});
