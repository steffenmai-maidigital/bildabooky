<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Sperrt die Anwendung, bis Pflichtschritte erledigt sind:
 *  - Startpasswort ändern (neue Admins/Leiter)
 *  - Zwei-Faktor einrichten, wenn für die Rolle vorgeschrieben
 *
 * Locks the application until mandatory steps are done:
 *  - change the initial password (new admins/teachers)
 *  - set up two-factor if required for the role
 *
 * Der Editor (fetch) bekommt statt der Weiterleitung den Grund als JSON.
 *
 * The editor (fetch) gets the reason as JSON instead of the redirect.
 */
class EnsurePasswordChanged
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        $reason = match (true) {
            (bool) $user?->must_change_password => __('Bitte vergib zuerst ein eigenes Passwort.'),
            $user && $user->twoFactorRequired() && ! $user->hasTwoFactor() => __('Für deine Rolle ist die Zwei-Faktor-Anmeldung vorgeschrieben. Bitte richte sie jetzt ein.'),
            default => null,
        };
        if ($reason === null) {
            return $next($request);
        }

        return $request->expectsJson()
            ? response()->json(['message' => $reason], 403)
            : redirect()->route('account')->with('notice', $reason);
    }
}
