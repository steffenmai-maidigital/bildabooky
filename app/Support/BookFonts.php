<?php

namespace App\Support;

/**
 * Schriften für die Datei zum Mitnehmen: Sie läuft ohne Server, deshalb stecken die
 * Buchschriften, die das Buch wirklich benutzt, als data-URI in der Datei.
 * Quelle ist public/css/fonts.css, damit die Angaben nur an einer Stelle stehen.
 *
 * Fonts for the take-away file: it works without a server, so the book fonts the
 * book actually uses are embedded in the file as data URIs.
 * The source is public/css/fonts.css so that the declarations exist only once.
 */
class BookFonts
{
    /** Schrift im Buch → Name in fonts.css (auch Werte vor Standard 10) / font in the book → name in fonts.css (also values from before standard 10) */
    private const FAMILIES = [
        'rounded' => 'BDB Rounded', 'rund' => 'BDB Rounded',
        'sans'    => 'BDB Sans',
        'serif'   => 'BDB Serif',
        'hand'    => 'BDB Hand',
        'heavy'   => 'BDB Heavy', 'dick' => 'BDB Heavy',
    ];

    public static function embedded(iterable $pages): string
    {
        $used = [];
        foreach ($pages as $page) {
            foreach ($page->elementList() as $element) {
                if (($element['type'] ?? '') === 'text') {
                    $family = self::FAMILIES[(string) ($element['font'] ?? 'rounded')] ?? 'BDB Rounded';
                    // „Klar“ und „Dick“ haben eine Datei für alle Stärken / "Klar" and "Dick" have one file for all weights
                    $used[$family][! empty($element['bold'])] = true;
                }
            }
        }

        $css = '';
        preg_match_all('/@font-face\s*{[^}]*}/', (string) file_get_contents(public_path('css/fonts.css')), $faces);
        foreach ($faces[0] as $face) {
            if (! preg_match('/font-family:\s*"([^"]+)"/', $face, $family) || ! isset($used[$family[1]])
                || ! preg_match('~url\(\.\./(fonts/[a-z0-9-]+\.woff2)\)~', $face, $file)) {
                continue;
            }
            $weight = str_contains($face, 'font-weight: 600 900') ? 1 : (str_contains($face, 'font-weight: 400;') ? 0 : null);
            $path = public_path($file[1]);
            if (($weight !== null && ! isset($used[$family[1]][$weight])) || ! is_file($path)) {
                continue;
            }
            $css .= str_replace($file[0], 'url(data:font/woff2;base64,' . base64_encode((string) file_get_contents($path)) . ')', $face) . "\n";
        }

        return $css;
    }
}
