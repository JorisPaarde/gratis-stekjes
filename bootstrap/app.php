<?php

use App\Http\Middleware\AdminAuth;
use App\Http\Middleware\CanonicalHostRedirect;
use App\Http\Middleware\CaptureConversionContext;
use App\Http\Middleware\NoIndexHeader;
use App\Http\Middleware\RecordPageView;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\ShareErrorsFromSessionWhenPresent;
use App\Http\Middleware\StartSessionWhenNeeded;
use App\Http\Middleware\StatsAuth;
use App\Http\Middleware\StripIndexPhpRedirect;
use App\Http\Middleware\UpdateLastSeen;
use App\Http\Middleware\VerifyCsrfTokenWhenSession;
use App\Support\ThrottleMessage;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function (): void {
            // Sessieloze telemetry (sendBeacon); zie routes/beacon.php.
            Route::middleware('beacon')
                ->group(base_path('routes/beacon.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(StripIndexPhpRedirect::class);
        $middleware->append(CanonicalHostRedirect::class);
        $middleware->append(NoIndexHeader::class);
        $middleware->append(SecurityHeaders::class);
        $middleware->web(replace: [
            StartSession::class => StartSessionWhenNeeded::class,
            ShareErrorsFromSession::class => ShareErrorsFromSessionWhenPresent::class,
            ValidateCsrfToken::class => VerifyCsrfTokenWhenSession::class,
        ]);
        // Beacon: cookies (gp_flow) wél, StartSession/CSRF/ShareErrors níet.
        $middleware->group('beacon', [
            EncryptCookies::class,
            AddQueuedCookiesToResponse::class,
            SubstituteBindings::class,
        ]);
        $middleware->appendToGroup('web', CaptureConversionContext::class);
        $middleware->appendToGroup('web', RecordPageView::class);
        $middleware->appendToGroup('web', UpdateLastSeen::class);
        $middleware->trustProxies(at: '*');
        $middleware->validateCsrfTokens(except: [
            'deploy/run',
            'deploy/stats-lezer',
            'deploy/normaliseer-locaties',
            'deploy/samenvoegen-vereniging-nop-emmeloord',
            'deploy/steden-aanbod',
            'deploy/postcode-herinnering-lijst',
            'deploy/activatie-herinnering',
            'deploy/onbevestigd-verwijderen',
            'deploy/ledenupdate-mail',
            'deploy/import-struikroven-agenda',
            'deploy/import-meerbomen-uitdeeldagen',
            'deploy/import',
            'deploy/import/init',
            'deploy/import/chunk',
            'api/internal/post-logs',
            // Brevo-webhook (server-naar-server, geen sessie/CSRF); beveiligd met token in het pad.
            'webhooks/brevo/*',
            'meet/event',
        ]);
        $middleware->alias([
            'admin' => AdminAuth::class,
            'stats' => StatsAuth::class,
        ]);
        // Beheer-check vóór route-model binding: anders geeft /beheer/gebruikers/{id} een 404 voor
        // een niet-bestaand ID en een redirect voor een bestaand ID, en verraadt dat welke ID's bestaan.
        $middleware->prependToPriorityList(before: SubstituteBindings::class, prepend: AdminAuth::class);
        $middleware->prependToPriorityList(before: SubstituteBindings::class, prepend: StatsAuth::class);
        $middleware->redirectGuestsTo(fn () => route('account.inloggen'));
        $middleware->redirectUsersTo(fn () => route('account.index'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (TooManyRequestsHttpException $e, Request $request) {
            $retry = (int) ($e->getHeaders()['Retry-After'] ?? 60);
            $message = ThrottleMessage::forSeconds($retry);

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 429, $e->getHeaders());
            }

            return response()
                ->view('errors.429', ['exception' => new TooManyRequestsHttpException($retry, $message)], 429)
                ->withHeaders($e->getHeaders());
        });
    })->create();
