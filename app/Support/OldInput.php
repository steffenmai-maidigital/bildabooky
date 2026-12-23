<?php

namespace App\Support;

/**
 * Haken nach einem Formularfehler: Der Browser schickt nur gesetzte Haken mit.
 * `old($name, $gespeichert)` setzte einen eben entfernten Haken deshalb still
 * wieder auf den gespeicherten Stand – und das nächste Speichern übernähme ihn.
 *
 * Tick boxes after a form error: the browser only sends ticked boxes. So
 * `old($name, $saved)` would silently put a box that was just unticked back to
 * the saved state – and the next save would keep it.
 */
class OldInput
{
    /**
     * Ist der Haken gesetzt? Nach einem Fehler so, wie abgeschickt, sonst der gespeicherte Stand
     *
     * Is the box ticked? After an error as submitted, otherwise the saved state
     */
    public static function checked(string $name, bool $saved): bool
    {
        return session()->hasOldInput() ? (bool) old($name) : $saved;
    }

    /**
     * Dasselbe für eine Liste von Haken (name[]): die gesetzten Werte
     *
     * The same for a list of boxes (name[]): the ticked values
     */
    public static function list(string $name, array $saved): array
    {
        return array_map('intval', session()->hasOldInput() ? (array) old($name, []) : $saved);
    }
}
