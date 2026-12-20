<?php

declare(strict_types=1);

use App\Http\Controllers\Account\AanbodController;
use App\Http\Controllers\Account\AanbodVerlengenController;
use App\Http\Controllers\Account\ConversationController;
use App\Http\Controllers\Account\DeleteAccountController;
use App\Http\Controllers\Account\EmailChangeController;
use App\Http\Controllers\Account\ErvaringController as AccountErvaringController;
use App\Http\Controllers\Account\ExportController;
use App\Http\Controllers\Account\InboxController;
use App\Http\Controllers\Account\PasswordController;
use App\Http\Controllers\Account\PostcodeHerinneringController;
use App\Http\Controllers\Account\ProfileController;
use App\Http\Controllers\Account\StartConversationController;
use App\Http\Controllers\Account\VerenigingController;
use App\Http\Controllers\Account\WelcomeController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\ActivatieHerinneringController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\Api\DeelplekkenController as ApiDeelplekkenController;
use App\Http\Controllers\Api\NuTeStekkenController as ApiNuTeStekkenController;
use App\Http\Controllers\Api\PartnersController as ApiPartnersController;
use App\Http\Controllers\Api\PlantensoortenController as ApiPlantensoortenController;
use App\Http\Controllers\Api\PostLogMintController as ApiPostLogMintController;
use App\Http\Controllers\Api\ZoekenController as ApiZoekenController;
use App\Http\Controllers\AudienceLandingController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\BackupCronController;
use App\Http\Controllers\Beheer\DashboardController as BeheerDashboardController;
use App\Http\Controllers\Beheer\DeelplekkenController as BeheerDeelplekkenController;
use App\Http\Controllers\Beheer\ErvaringController as BeheerErvaringController;
use App\Http\Controllers\Beheer\FeedbackController as BeheerFeedbackController;
use App\Http\Controllers\Beheer\GebruikersController as BeheerGebruikersController;
use App\Http\Controllers\Beheer\LoginController as BeheerLoginController;
use App\Http\Controllers\Beheer\PostLogController as BeheerPostLogController;
use App\Http\Controllers\Beheer\StatistiekenController as BeheerStatistiekenController;
use App\Http\Controllers\Beheer\VerenigingenController as BeheerVerenigingenController;
use App\Http\Controllers\BerichtmailController;
use App\Http\Controllers\BrevoWebhookController;
use App\Http\Controllers\ContentPageController;
use App\Http\Controllers\CronController;
use App\Http\Controllers\DeelplekkenController;
use App\Http\Controllers\DeployActivatieHerinneringController;
use App\Http\Controllers\DeployController;
use App\Http\Controllers\DeployImportController;
use App\Http\Controllers\DeployImportMeerbomenUitdeeldagenController;
use App\Http\Controllers\DeployImportStruikrovenAgendaController;
use App\Http\Controllers\DeployLedenupdateMailController;
use App\Http\Controllers\DeployNormaliseerLocatiesController;
use App\Http\Controllers\DeployOnbevestigdVerwijderenController;
use App\Http\Controllers\DeployPostcodeHerinneringController;
use App\Http\Controllers\DeploySamenvoegenVerenigingNopEmmeloordController;
use App\Http\Controllers\DeployStatsLezerController;
use App\Http\Controllers\DeployStedenAanbodController;
use App\Http\Controllers\ErvaringController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\GaWordLidController;
use App\Http\Controllers\GratisPlantenController;
use App\Http\Controllers\InitiatiefController;
use App\Http\Controllers\InvasieveSoortenController;
use App\Http\Controllers\Media\AanbodFotoController;
use App\Http\Controllers\MeedoenController;
use App\Http\Controllers\OrganisatieController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PartnersController;
use App\Http\Controllers\ShortLinkController;
use App\Http\Controllers\StektipsController;
use App\Http\Controllers\VoorOrganisatiesController;
use App\Http\Controllers\ZoekenController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/ervaringen', [ErvaringController::class, 'index'])->name('ervaringen.index');
Route::get('/ervaringen/{ervaring}/foto', [ErvaringController::class, 'photo'])
    ->whereNumber('ervaring')
    ->name('ervaringen.foto');
Route::get('/initiatieven', PartnersController::class)->name('partners');
Route::get('/agenda', AgendaController::class)->name('agenda');
Route::get('/deelplekken', DeelplekkenController::class)->name('deelplekken');
Route::get('/deelplekken/{slug}', [DeelplekkenController::class, 'legacySlug'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('deelplekken.legacy');
Route::get('/voor-organisaties', [VoorOrganisatiesController::class, 'index'])->name('voor-organisaties');
Route::get('/voor-organisaties/aanmelden', [VoorOrganisatiesController::class, 'create'])
    ->name('voor-organisaties.aanmelden');
Route::post('/voor-organisaties/aanmelden', [VoorOrganisatiesController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('voor-organisaties.aanmelden.store');
Route::permanentRedirect('/organisaties', '/initiatieven#organisaties')->name('organisaties.index');
Route::redirect('/organisaties/plant-voor-plant', '/initiatieven#organisaties', 301);
Route::redirect('/organisaties/groei-bloei-noordoostpolderurk-noordoostpolder', '/organisaties/groei-bloei-noordoostpolderurk-emmeloord', 301);
Route::get('/organisaties/{slug}/poster', [OrganisatieController::class, 'poster'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('organisaties.poster');
Route::get('/organisaties/{slug}', [OrganisatieController::class, 'show'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('organisaties.show');
Route::redirect('/partners', '/initiatieven', 301);
Route::get('/partners/{path}', function (string $path) {
    return redirect('/initiatieven/'.$path, 301);
})->where('path', '.*');
// Stijlgids: nooit publiek op de site, alleen na beheer-login (gast → /beheer).
Route::get('/stijlgids', [PageController::class, 'stijlgids'])->middleware('admin')->name('stijlgids');
Route::get('/robots.txt', [PageController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');
Route::get('/manifest.webmanifest', [PageController::class, 'manifest'])->name('manifest');
Route::get('/app', [PageController::class, 'app'])->name('app');

Route::get('/hoe-werkt-het', [ContentPageController::class, 'hoeWerktHet'])->name('hoe-werkt-het');
Route::get('/hulpmiddelen', [ContentPageController::class, 'hulpmiddelen'])->name('hulpmiddelen');
Route::get('/over', [ContentPageController::class, 'over'])->name('over');
Route::get('/in-de-media', [ContentPageController::class, 'inDeMedia'])->name('in-de-media');
Route::get('/doe-mee', [ContentPageController::class, 'doeMee'])->name('doe-mee');

Route::get('/volkstuinen', [AudienceLandingController::class, 'volkstuinen'])->name('volkstuinen');
Route::get('/tuinverenigingen', [AudienceLandingController::class, 'tuinverenigingen'])->name('tuinverenigingen');
Route::get('/struikroven', [InitiatiefController::class, 'struikroven'])->name('struikroven');
Route::get('/stekchallenge', [InitiatiefController::class, 'stekchallenge'])->name('stekchallenge');
Route::get('/help-mee', [AudienceLandingController::class, 'helpMee'])->name('help-mee');
Route::post('/help-mee/partner', [MeedoenController::class, 'partner'])
    ->middleware('throttle:10,1')
    ->name('help-mee.partner');
Route::get('/poster', [MeedoenController::class, 'poster'])->name('poster');
Route::get('/stekjeslabels', [MeedoenController::class, 'labels'])->name('stekjeslabels');
Route::get('/natuur', [AudienceLandingController::class, 'natuur'])->name('natuur');
Route::get('/verbinding', [AudienceLandingController::class, 'verbinding'])->name('verbinding');
Route::get('/gratis-tuinplanten', [ContentPageController::class, 'gratisTuinplanten'])->name('gratis-tuinplanten');
Route::get('/gratis-zaden', [ContentPageController::class, 'gratisZaden'])->name('gratis-zaden');
Route::get('/invasieve-soorten', InvasieveSoortenController::class)->name('invasieve-soorten');
Route::get('/vermeerderen', [StektipsController::class, 'vermeerderen'])->name('vermeerderen');
Route::get('/stektips', [StektipsController::class, 'index'])->name('stektips.index');
Route::get('/stektips/artikel/{slug}', [StektipsController::class, 'artikel'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('stektips.artikel');
// Oude spelling (zonder tweede i); canonieke slug is sansevieria.
Route::redirect('/stektips/sanseveria', '/stektips/sansevieria', 301);
// 0.69.1: soortspecifieke tips losgekoppeld van genus-/cultivar-catalogus-ids.
Route::redirect('/stektips/ijzerhard', '/stektips/echt-ijzerhard', 301);
Route::redirect('/stektips/klokjesbloem', '/stektips/ruig-klokje', 301);
Route::redirect('/stektips/longkruid', '/stektips/gevlekt-longkruid', 301);
Route::redirect('/stektips/sleutelbloem', '/stektips/gulden-sleutelbloem', 301);
Route::get('/stektips/{slug}', [StektipsController::class, 'show'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('stektips.show');

Route::get('/gratis-planten', [GratisPlantenController::class, 'index'])->name('gratis-planten.index');
Route::get('/gratis-planten/{stad}', [GratisPlantenController::class, 'show'])
    ->where('stad', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('gratis-planten.show');

Route::get('/aanbod', ZoekenController::class)->name('aanbod');
Route::get('/media/aanbod-foto/{foto}/{variant?}', AanbodFotoController::class)
    ->where(['foto' => '[0-9]+', 'variant' => 'full|thumb'])
    ->middleware('throttle:120,1')
    ->name('media.aanbod-foto');
Route::get('/api/zoeken', ApiZoekenController::class)->name('api.zoeken');
Route::get('/api/partners', ApiPartnersController::class)->name('api.partners');
Route::get('/api/deelplekken', ApiDeelplekkenController::class)->name('api.deelplekken');
Route::get('/api/nu-te-stekken', ApiNuTeStekkenController::class)->name('api.nu-te-stekken');
Route::get('/api/plantensoorten', ApiPlantensoortenController::class)
    ->middleware('throttle:plantensoorten-zoek')
    ->name('api.plantensoorten');
Route::post('/api/internal/post-logs', ApiPostLogMintController::class)
    ->middleware('throttle:60,1')
    ->name('api.internal.post-logs');

Route::get('/cron', CronController::class)->name('cron');
Route::get('/cron/backup', BackupCronController::class)
    ->middleware('throttle:10,1')
    ->name('cron.backup');
Route::post('/webhooks/brevo/{token}', BrevoWebhookController::class)
    ->middleware('throttle:120,1')
    ->where('token', '[A-Za-z0-9_-]{16,128}')
    ->name('webhooks.brevo');
Route::post('/deploy/run', DeployController::class)
    ->middleware('throttle:10,1')
    ->name('deploy.run');
Route::post('/deploy/stats-lezer', DeployStatsLezerController::class)
    ->middleware('throttle:10,1')
    ->name('deploy.stats-lezer');
Route::post('/deploy/normaliseer-locaties', DeployNormaliseerLocatiesController::class)
    ->middleware('throttle:10,1')
    ->name('deploy.normaliseer-locaties');
Route::post('/deploy/samenvoegen-vereniging-nop-emmeloord', DeploySamenvoegenVerenigingNopEmmeloordController::class)
    ->middleware('throttle:10,1')
    ->name('deploy.samenvoegen-vereniging-nop-emmeloord');
Route::post('/deploy/steden-aanbod', DeployStedenAanbodController::class)
    ->middleware('throttle:10,1')
    ->name('deploy.steden-aanbod');
Route::post('/deploy/postcode-herinnering-lijst', DeployPostcodeHerinneringController::class)
    ->middleware('throttle:10,1')
    ->name('deploy.postcode-herinnering-lijst');
Route::post('/deploy/activatie-herinnering', DeployActivatieHerinneringController::class)
    ->middleware('throttle:10,1')
    ->name('deploy.activatie-herinnering');
Route::post('/deploy/onbevestigd-verwijderen', DeployOnbevestigdVerwijderenController::class)
    ->middleware('throttle:10,1')
    ->name('deploy.onbevestigd-verwijderen');
Route::post('/deploy/ledenupdate-mail', DeployLedenupdateMailController::class)
    ->middleware('throttle:30,1')
    ->name('deploy.ledenupdate-mail');
Route::post('/deploy/import-struikroven-agenda', DeployImportStruikrovenAgendaController::class)
    ->middleware('throttle:10,1')
    ->name('deploy.import-struikroven-agenda');
Route::post('/deploy/import-meerbomen-uitdeeldagen', DeployImportMeerbomenUitdeeldagenController::class)
    ->middleware('throttle:10,1')
    ->name('deploy.import-meerbomen-uitdeeldagen');
Route::post('/deploy/import/init', [DeployImportController::class, 'init'])
    ->middleware('throttle:20,1')
    ->name('deploy.import.init');
Route::post('/deploy/import/chunk', [DeployImportController::class, 'chunk'])
    ->middleware('throttle:60,1')
    ->name('deploy.import.chunk');
Route::post('/deploy/import', [DeployImportController::class, 'import'])
    ->middleware('throttle:10,1')
    ->name('deploy.import');
Route::get('/account/aanbod-verlengen', AanbodVerlengenController::class)
    ->name('account.aanbod-verlengen');

Route::get('/ga/word-lid', GaWordLidController::class)
    ->middleware('throttle:60,1')
    ->name('ga.word-lid');
Route::get('/s/{code}', ShortLinkController::class)
    ->where('code', '[2-9A-HJ-KM-NP-Za-hj-km-np-z]{4,8}')
    ->middleware('throttle:120,1')
    ->name('short.redirect');
// /meet/event staat in routes/beacon.php (sessieloze middlewaregroep).

// Oude /registreren (404 op prod; FB-tests / typefouten) → canonieke account-route.
Route::permanentRedirect('/registreren', '/account/registreren');

Route::middleware('guest')->group(function () {
    // Session lock: file-driver + lsphp-workers kunnen anders parallel flash wissen.
    Route::get('/account/registreren', [RegisterController::class, 'create'])
        ->block(10, 10)
        ->name('account.registreren');
    Route::post('/account/registreren', [RegisterController::class, 'store'])
        ->block(10, 10);

    Route::get('/account/inloggen', [LoginController::class, 'create'])->name('account.inloggen');
    Route::post('/account/inloggen', [LoginController::class, 'store']);

    Route::get('/account/wachtwoord-vergeten', [ForgotPasswordController::class, 'create'])
        ->name('account.wachtwoord.vergeten');
    Route::post('/account/wachtwoord-vergeten', [ForgotPasswordController::class, 'store']);

    Route::get('/account/wachtwoord-reset/{token}', [ResetPasswordController::class, 'create'])
        ->name('account.wachtwoord.reset');
    Route::post('/account/wachtwoord-reset', [ResetPasswordController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('account.wachtwoord.reset.store');
});

Route::get('/account/bevestiging-nodig', [VerifyEmailController::class, 'notice'])
    ->name('account.bevestiging-nodig');
Route::post('/account/bevestiging-opnieuw', [VerifyEmailController::class, 'resend'])
    ->name('account.bevestiging-opnieuw');
// Geen 'signed'-middleware: die geeft kale 403. Controller checkt hasValidSignature()
// en stuurt netjes door (belangrijk voor Facebook/Instagram in-app-browser).
Route::get('/account/bevestigen/{id}/{hash}', [VerifyEmailController::class, 'verify'])
    ->middleware(['throttle:6,1'])
    ->name('account.bevestigen');

Route::get('/account/email-bevestigen/{id}/{hash}', [EmailChangeController::class, 'confirm'])
    ->middleware(['signed', 'throttle:6,1'])
    ->name('account.email.bevestigen');

Route::post('/account/uitloggen', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('account.uitloggen');

Route::middleware(['auth', 'verified:account.bevestiging-nodig'])->group(function () {
    Route::get('/feedback', [FeedbackController::class, 'create'])->name('feedback.create');
    Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');

    Route::get('/account', [AccountController::class, 'index'])->name('account.index');

    Route::get('/account/welkom', [WelcomeController::class, 'show'])->name('account.welkom');
    Route::get('/account/welkom/cta', [WelcomeController::class, 'cta'])->name('account.welkom.cta');
    Route::get('/account/welkom/verder', [WelcomeController::class, 'continue'])->name('account.welkom.verder');

    Route::get('/account/profiel', [ProfileController::class, 'edit'])->name('account.profiel');
    Route::post('/account/profiel', [ProfileController::class, 'update']);
    Route::post('/account/postcode-herinnering/weg', [PostcodeHerinneringController::class, 'dismiss'])
        ->name('account.postcode-herinnering.weg');
    Route::get('/account/adres-zoeken', [ProfileController::class, 'adresZoeken'])
        ->middleware('throttle:30,1')
        ->name('account.adres-zoeken');
    Route::get('/account/locatie-preview', [ProfileController::class, 'locatiePreview'])
        ->middleware('throttle:30,1')
        ->name('account.locatie-preview');

    Route::get('/account/wachtwoord', [PasswordController::class, 'edit'])->name('account.wachtwoord');
    Route::post('/account/wachtwoord', [PasswordController::class, 'update']);

    Route::get('/account/email', [EmailChangeController::class, 'edit'])->name('account.email');
    Route::post('/account/email', [EmailChangeController::class, 'update']);
    Route::post('/account/email/annuleren', [EmailChangeController::class, 'cancel'])
        ->name('account.email.annuleren');

    Route::get('/aanbieden', [AanbodController::class, 'create'])->name('aanbieden');
    Route::get('/account/aanbod', [AanbodController::class, 'index'])->name('account.aanbod');
    Route::post('/account/aanbod/nieuw', [AanbodController::class, 'store'])
        ->name('account.aanbod.store');
    Route::post('/account/aanbod/{aanbod}/aantal', [AanbodController::class, 'aantal'])
        ->middleware('throttle:60,1')
        ->name('account.aanbod.aantal');
    Route::post('/account/aanbod/{aanbod}/verlengen', [AanbodController::class, 'renew'])
        ->name('account.aanbod.renew');
    Route::delete('/account/aanbod/{aanbod}', [AanbodController::class, 'destroy'])
        ->name('account.aanbod.destroy');
    Route::post('/account/aanbod/{aanbod}', [AanbodController::class, 'update'])
        ->name('account.aanbod.update');
    // Oude POST /account/aanbod (vóór /nieuw) → zelfde store-action.
    Route::post('/account/aanbod', [AanbodController::class, 'store']);

    Route::get('/account/ervaringen', [AccountErvaringController::class, 'index'])
        ->name('account.ervaringen');
    Route::get('/account/ervaringen/nieuw', [AccountErvaringController::class, 'create'])
        ->name('account.ervaringen.create');
    Route::post('/account/ervaringen/nieuw', [AccountErvaringController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('account.ervaringen.store');
    Route::delete('/account/ervaringen/{ervaring}', [AccountErvaringController::class, 'destroy'])
        ->name('account.ervaringen.destroy');
    Route::get('/account/ervaringen/{ervaring}/foto', [AccountErvaringController::class, 'photo'])
        ->whereNumber('ervaring')
        ->name('account.ervaringen.foto');

    Route::get('/account/verenigingen', [VerenigingController::class, 'index'])->name('account.verenigingen');
    Route::post('/account/verenigingen', [VerenigingController::class, 'store'])
        ->middleware('throttle:20,1')
        ->name('account.verenigingen.store');
    Route::post('/account/verenigingen/{vereniging}', [VerenigingController::class, 'update'])
        ->whereNumber('vereniging')
        ->name('account.verenigingen.update');
    Route::delete('/account/verenigingen/{vereniging}', [VerenigingController::class, 'destroy'])
        ->whereNumber('vereniging')
        ->name('account.verenigingen.destroy');

    Route::get('/account/inbox', InboxController::class)->name('account.inbox');
    Route::get('/account/bericht-starten', StartConversationController::class)
        ->name('account.bericht-starten');
    Route::get('/account/gesprek/{gesprek}', [ConversationController::class, 'show'])
        ->name('account.gesprek');
    Route::get('/account/gesprek/{gesprek}/bericht/{message}/foto/{variant?}', [ConversationController::class, 'photo'])
        ->where('variant', 'full|thumb')
        ->name('account.gesprek.foto');
    Route::post('/account/gesprek/{gesprek}', [ConversationController::class, 'store'])
        ->name('account.gesprek.store');

    Route::get('/account/export', ExportController::class)->name('account.export');
    Route::get('/account/verwijderen', [DeleteAccountController::class, 'edit'])->name('account.verwijderen');
    Route::post('/account/verwijderen', [DeleteAccountController::class, 'destroy']);
});

Route::get('/beheer', [BeheerLoginController::class, 'create'])->name('beheer.login');
Route::post('/beheer', [BeheerLoginController::class, 'store'])
    ->middleware('throttle:5,1');
Route::post('/beheer/uitloggen', [BeheerLoginController::class, 'destroy'])->name('beheer.logout');

// Stats-lezer (admin óf is_stats_viewer): alleen aggregaatstatistieken.
Route::middleware('stats')->prefix('beheer')->group(function () {
    Route::get('/statistieken', [BeheerStatistiekenController::class, 'index'])->name('beheer.statistieken');
});

Route::middleware('admin')->prefix('beheer')->group(function () {
    Route::get('/overzicht', [BeheerDashboardController::class, 'index'])->name('beheer.index');
    Route::get('/verenigingen', [BeheerDashboardController::class, 'verenigingen'])->name('beheer.verenigingen');
    Route::get('/aanmeldingen', [BeheerDashboardController::class, 'aanmeldingen'])->name('beheer.aanmeldingen');
    Route::get('/agenda', [BeheerDashboardController::class, 'agenda'])->name('beheer.agenda');
    Route::get('/kaartmarkers', [BeheerDashboardController::class, 'kaartmarkers'])->name('beheer.kaartmarkers');
    Route::get('/deelplekken', [BeheerDeelplekkenController::class, 'index'])->name('beheer.deelplekken.index');
    Route::post('/deelplekken/selectie-verwijderen', [BeheerDeelplekkenController::class, 'confirmBulkDestroy'])
        ->middleware('throttle:30,1')
        ->name('beheer.deelplekken.bulk-destroy.confirm');
    Route::post('/deelplekken/selectie-verwijderen/bevestig', [BeheerDeelplekkenController::class, 'bulkDestroy'])
        ->middleware('throttle:10,1')
        ->name('beheer.deelplekken.bulk-destroy');
    Route::get('/deelplekken/{deelplek}', [BeheerDeelplekkenController::class, 'show'])
        ->whereNumber('deelplek')
        ->name('beheer.deelplekken.show');
    Route::get('/deelplekken/{deelplek}/verwijderen', [BeheerDeelplekkenController::class, 'confirmDestroy'])
        ->whereNumber('deelplek')
        ->name('beheer.deelplekken.destroy.confirm');
    Route::post('/deelplekken/{deelplek}/verwijderen', [BeheerDeelplekkenController::class, 'destroy'])
        ->middleware('throttle:10,1')
        ->whereNumber('deelplek')
        ->name('beheer.deelplekken.destroy');
    Route::get('/meldingen', [BeheerDashboardController::class, 'meldingen'])->name('beheer.meldingen');
    Route::post('/gebruikers/herinner-onbevestigd', [BeheerGebruikersController::class, 'herinnerOnbevestigd'])
        ->name('beheer.gebruikers.herinner');
    Route::get('/gebruikers/{user}', [BeheerGebruikersController::class, 'show'])
        ->whereNumber('user')
        ->name('beheer.gebruikers.show');
    Route::post('/gebruikers/{user}/actief', [BeheerGebruikersController::class, 'toggleActief'])
        ->middleware('throttle:20,1')
        ->whereNumber('user')
        ->name('beheer.gebruikers.actief');
    Route::post('/gebruikers/{user}/naam-reset', [BeheerGebruikersController::class, 'resetNaam'])
        ->middleware('throttle:20,1')
        ->whereNumber('user')
        ->name('beheer.gebruikers.reset-naam');
    Route::post('/gebruikers/{user}/beheerder', [BeheerGebruikersController::class, 'toggleBeheerder'])
        ->middleware('throttle:20,1')
        ->whereNumber('user')
        ->name('beheer.gebruikers.beheerder');
    Route::get('/gebruikers', [BeheerGebruikersController::class, 'index'])->name('beheer.gebruikers');
    Route::post('/gebruikers/zoeken', [BeheerGebruikersController::class, 'zoek'])
        ->middleware('throttle:60,1')
        ->name('beheer.gebruikers.zoek');
    Route::get('/feedback', [BeheerFeedbackController::class, 'index'])->name('beheer.feedback');
    Route::post('/feedback/gelezen', [BeheerFeedbackController::class, 'markRead'])->name('beheer.feedback.read');
    Route::delete('/feedback/{feedback}', [BeheerFeedbackController::class, 'destroy'])
        ->whereNumber('feedback')
        ->name('beheer.feedback.destroy');
    Route::get('/ervaringen', [BeheerErvaringController::class, 'index'])->name('beheer.ervaringen');
    Route::post('/ervaringen/goedkeuren', [BeheerErvaringController::class, 'approve'])
        ->name('beheer.ervaringen.approve');
    Route::post('/ervaringen/afwijzen', [BeheerErvaringController::class, 'reject'])
        ->name('beheer.ervaringen.reject');
    Route::post('/ervaringen/verwijderen', [BeheerErvaringController::class, 'destroy'])
        ->name('beheer.ervaringen.destroy');
    Route::get('/ervaringen/{ervaring}/foto', [BeheerErvaringController::class, 'photo'])
        ->whereNumber('ervaring')
        ->name('beheer.ervaringen.foto');
    Route::post('/markers', [BeheerDashboardController::class, 'saveMarker'])->name('beheer.markers.save');
    Route::post('/markers/verwijderen', [BeheerDashboardController::class, 'deleteMarker'])->name('beheer.markers.delete');
    Route::post('/evenementen', [BeheerDashboardController::class, 'saveEvenement'])->name('beheer.evenementen.save');
    Route::post('/evenementen/verbergen', [BeheerDashboardController::class, 'hideEvenement'])->name('beheer.evenementen.hide');
    Route::post('/meldingen/afgehandeld', [BeheerDashboardController::class, 'markReportHandled'])->name('beheer.reports.handled');
    Route::post('/deelplekken/goedkeuren', [BeheerDashboardController::class, 'approveDeelplek'])
        ->name('beheer.deelplekken.approve');
    Route::post('/deelplekken/afwijzen', [BeheerDashboardController::class, 'rejectDeelplek'])
        ->name('beheer.deelplekken.reject');
    Route::post('/gebruikers/bevestiging-opnieuw', [BeheerDashboardController::class, 'resendVerification'])
        ->middleware('throttle:10,1')
        ->name('beheer.users.resend-verification');
    Route::post('/verenigingen/selectie-verwijderen', [BeheerVerenigingenController::class, 'confirmBulkDestroy'])
        ->middleware('throttle:30,1')
        ->name('beheer.verenigingen.bulk-destroy.confirm');
    Route::post('/verenigingen/selectie-verwijderen/bevestig', [BeheerVerenigingenController::class, 'bulkDestroy'])
        ->middleware('throttle:10,1')
        ->name('beheer.verenigingen.bulk-destroy');
    Route::get('/verenigingen/{vereniging}/verwijderen', [BeheerVerenigingenController::class, 'confirmDestroy'])
        ->whereNumber('vereniging')
        ->name('beheer.verenigingen.destroy.confirm');
    Route::post('/verenigingen/{vereniging}/verwijderen', [BeheerVerenigingenController::class, 'destroy'])
        ->middleware('throttle:10,1')
        ->whereNumber('vereniging')
        ->name('beheer.verenigingen.destroy');
    Route::post('/verenigingen/{vereniging}/status', [BeheerDashboardController::class, 'setVerenigingStatus'])
        ->middleware('throttle:30,1')
        ->whereNumber('vereniging')
        ->name('beheer.verenigingen.status');
    Route::post('/verenigingen/{vereniging}/vraag', [BeheerVerenigingenController::class, 'stelVraag'])
        ->middleware('throttle:30,1')
        ->whereNumber('vereniging')
        ->name('beheer.verenigingen.vraag');
    Route::post('/verenigingen/{vereniging}/naam', [BeheerVerenigingenController::class, 'updateNaam'])
        ->middleware('throttle:30,1')
        ->whereNumber('vereniging')
        ->name('beheer.verenigingen.naam');
    Route::post('/gebruikers/{user}/pionier', [BeheerDashboardController::class, 'setPionier'])
        ->middleware('throttle:10,1')
        ->whereNumber('user')
        ->name('beheer.users.pionier');
    Route::get('/gebruikers/{user}/verwijderen', [BeheerDashboardController::class, 'confirmDestroyUser'])
        ->whereNumber('user')
        ->name('beheer.users.destroy.confirm');
    Route::post('/gebruikers/{user}/verwijderen', [BeheerDashboardController::class, 'destroyUser'])
        ->middleware('throttle:10,1')
        ->whereNumber('user')
        ->name('beheer.users.destroy');

    Route::get('/posts', [BeheerPostLogController::class, 'index'])->name('beheer.posts.index');
    Route::get('/posts/nieuw', [BeheerPostLogController::class, 'create'])->name('beheer.posts.create');
    Route::post('/posts', [BeheerPostLogController::class, 'store'])
        ->middleware('throttle:30,1')
        ->name('beheer.posts.store');
    Route::get('/posts/{post}/bewerken', [BeheerPostLogController::class, 'edit'])
        ->whereNumber('post')
        ->name('beheer.posts.edit');
    Route::post('/posts/{post}', [BeheerPostLogController::class, 'update'])
        ->middleware('throttle:30,1')
        ->whereNumber('post')
        ->name('beheer.posts.update');
    Route::post('/posts/{post}/verwijderen', [BeheerPostLogController::class, 'destroy'])
        ->middleware('throttle:30,1')
        ->whereNumber('post')
        ->name('beheer.posts.destroy');
});

// Mail bij nieuwe berichten uitzetten via ondertekende link (zonder inloggen).
Route::get('/berichtmail/uit/{user}', [BerichtmailController::class, 'show'])
    ->middleware(['signed', 'throttle:20,1'])
    ->whereNumber('user')
    ->name('berichtmail.uit');
Route::post('/berichtmail/uit/{user}', [BerichtmailController::class, 'update'])
    ->middleware(['signed', 'throttle:20,1'])
    ->whereNumber('user');

// Tipmail «eerste stekje» uitzetten via ondertekende link (zonder inloggen).
// Geen 'signed'-middleware: die geeft kale 403. Controller checkt hasValidSignature().
Route::get('/activatieherinnering/uit/{user}', [ActivatieHerinneringController::class, 'show'])
    ->middleware(['throttle:20,1'])
    ->whereNumber('user')
    ->name('activatieherinnering.uit');
Route::post('/activatieherinnering/uit/{user}', [ActivatieHerinneringController::class, 'update'])
    ->middleware(['throttle:20,1'])
    ->whereNumber('user');

// Live controle of een voornaam/bijnaam al bestaat (registratie en profiel).
Route::get('/naam-check', [ProfileController::class, 'naamCheck'])
    ->middleware('throttle:40,1')
    ->name('naam-check');

// Initiatiefpagina’s: catch-all als laatste, alleen bestaande slugs (anders 404).
Route::get('/{slug}', [InitiatiefController::class, 'show'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('initiatief.show');
