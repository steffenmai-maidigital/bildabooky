<?php

namespace App\Http\Middleware;

use App\Support\Directory;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Gesperrte Konten (Benutzer → „Konto aktiv“ aus) verlieren ihre laufende
 * Sitzung bei der nächsten Anfrage, nicht erst bei der nächsten Anmeldung
 * (Standard 09). Das Konto wird je Anfrage aus der Datenbank gelesen. Die
 * Anmeldung mit einem Schulkonto endet spätestens nach Directory::SESSION_HOURS.
 *
 * Locked accounts (Users → “Account active” off) lose their running session
 * with the next request, not only at the next sign-in (standard 09). The
 * account is read from the database on every request. A sign-in with a school
 * account ends after Directory::SESSION_HOURS at the latest.
 */
class EnsureActiveAccount
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if ($user && ! $user->active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $text = __('Dieses Konto ist gesperrt. Frag den Admin.');

            return $request->expectsJson()
                ? response()->json(['message' => $text], 401)
                : redirect()->route('login')->with('sign_in_problem', 'locked')->withErrors(['username' => $text]);
        }

        // Verzeichniskonto: Anmeldung gilt höchstens 10 Stunden, dann fragt die App das
        // Verzeichnis neu. Sitzungen von vor dem Update zählen ab jetzt.
        // Directory account: a sign-in is valid for 10 hours at most, then the app asks the
        // directory again. Sessions from before the update count from now on.
        if ($user && ! $user->isLocal()) {
            $since = (int) $request->session()->get('signed_in_at');
            if (! $since) {
                $request->session()->put('signed_in_at', now()->timestamp);
            } elseif (Directory::sessionOver($request, $since)) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                $text = __('Deine Anmeldung ist nach :hours Stunden abgelaufen. Melde dich neu an.', ['hours' => Directory::SESSION_HOURS]);

                return $request->expectsJson()
                    ? response()->json(['message' => $text], 401)
                    : redirect()->guest(route('login'))->withErrors(['username' => $text]);
            }
        }

        return $next($request);
    }
}
