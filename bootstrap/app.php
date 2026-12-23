<?php

use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsurePasswordChanged;
use App\Http\Middleware\EnsureTeacher;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Proxy-Angaben (echte Absender-IP, HTTPS) nur aus internen Netzen
        // glauben — sonst könnte jeder eine falsche IP vortäuschen.
        // Mit TRUSTED_PROXIES lässt sich das anpassen ("*" = allen vertrauen).
        // Trust proxy details (real sender IP, HTTPS) only from internal networks
        // — otherwise anyone could fake an IP.
        // TRUSTED_PROXIES can adjust this ("*" = trust everyone).
        $proxies = env('TRUSTED_PROXIES', '127.0.0.1,10.0.0.0/8,172.16.0.0/12,192.168.0.0/16,::1,fc00::/7');
        // X-Forwarded-Prefix gehört nicht dazu: Links dürfen keinen fremden Pfad bekommen
        // X-Forwarded-Prefix is not among them: links must not get a foreign path
        $middleware->trustProxies(
            at: $proxies === '*' ? '*' : array_map('trim', explode(',', $proxies)),
            headers: Request::HEADER_X_FORWARDED_FOR
                | Request::HEADER_X_FORWARDED_HOST
                | Request::HEADER_X_FORWARDED_PORT
                | Request::HEADER_X_FORWARDED_PROTO
                | Request::HEADER_X_FORWARDED_AWS_ELB,
        );

        // Sicherheits-Header und sichere Cookies für jede Antwort
        // Security headers and secure cookies for every response
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);

        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
            // Gesperrte Konten verlieren ihre Sitzung bei der nächsten Anfrage
            // Locked accounts lose their session with the next request
            \App\Http\Middleware\EnsureActiveAccount::class,
            // Passwortwechsel beendet die anderen Sitzungen der Person
            // A password change ends the person's other sessions
            \App\Http\Middleware\AuthenticateSession::class,
            // Merkt die Art einer Aktion, damit Cara danach sagt, was geschehen ist
            // Remembers the kind of an action so that Cara then says what happened
            \App\Http\Middleware\CompanionOccasion::class,
        ]);

        // Sprache vor dem Laden der Modelle aus der URL setzen — sonst erscheint
        // die 404-Seite für nicht gefundene Einträge in der falschen Sprache
        // Set the locale before route model binding — otherwise the 404 page
        // for missing records appears in the wrong language
        $middleware->prependToPriorityList(
            before: \Illuminate\Routing\Middleware\SubstituteBindings::class,
            prepend: \App\Http\Middleware\SetLocale::class,
        );

        $middleware->alias([
            'admin'            => EnsureAdmin::class,
            'teacher'          => EnsureTeacher::class,
            'password-changed' => EnsurePasswordChanged::class,
            'no-history'       => \App\Http\Middleware\NotPreviousUrl::class,
            'class-session'    => \App\Http\Middleware\EnsureClassSession::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Passwort des Servicekontos nie in die Sitzung schreiben, auch nicht bei einem Formularfehler
        // (die üblichen Passwortfelder nimmt Laravel schon aus)
        // Never write the service account's password into the session, not even on a form error
        // (Laravel already leaves out the usual password fields)
        $exceptions->dontFlash(['ldap_bind_password']);

        // Fehlernummer in jeden Protokolleintrag; dieselbe zeigt die Fehlerseite (Standard 03)
        // Error reference in every log entry; the error page shows the same one (Standard 03)
        $exceptions->context(fn () => ['reference' => \App\Support\ErrorPage::reference()]);
    })->create();
