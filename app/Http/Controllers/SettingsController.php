<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Support\Branding;
use App\Support\License;
use App\Support\LegalPages;
use App\Support\SummerHoliday;
use App\Support\SvgLogo;
use App\Support\Directory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Admin: Schule, Domain, Farben und Logo anpassen / Admin: customise school, domain, colours and logo */
class SettingsController extends Controller
{
    /** Felder mit Gruppen des Schulverzeichnisses / Fields with groups of the school directory */
    private const GROUP_KEYS = ['ldap_group_admin', 'ldap_group_teacher', 'mfa_required_groups'];

    public function show()
    {
        return view('manage.settings', [
            'defaults'  => Branding::DEFAULTS,
            'directory' => Directory::settings(),
            'summer'    => [
                'enabled' => SummerHoliday::enabled(),
                'date'    => SummerHoliday::date(),
                'options' => SummerHoliday::options(),
                'preview' => SummerHoliday::preview(),
                'last'    => SummerHoliday::last(),
            ],
        ]);
    }

    /**
     * Alles oder nichts: Passt eine Angabe nicht, wird nichts gespeichert, und das
     * Formular zeigt die Eingaben mit dem Fehler (ValidationException). Nur das
     * Passwort des Servicekontos kommt nie zurück (dontFlash in bootstrap/app.php).
     *
     * All or nothing: if one entry does not fit, nothing is saved and the form
     * shows the entries with the error (ValidationException). Only the password of
     * the service account never comes back (dontFlash in bootstrap/app.php).
     */
    public function update(Request $request)
    {
        if ($request->filled('ldap_bind_password')) {
            // merkt nur, DASS eins eingegeben war – das Formular bittet dann, es zu wiederholen
            // only remembers THAT one was entered – the form then asks to repeat it
            $request->merge(['ldap_bind_password_again' => '1']);
        }
        $hex = ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'];
        $data = $request->validate([
            'brand_company_name'     => ['required', 'string', 'max:80'],
            'brand_footer_text'      => ['nullable', 'string', 'max:200'],
            'domain'                 => ['nullable', 'string', 'max:200', 'regex:#^https?://[a-z0-9.-]+(:\d+)?/?$#i'],
            'brand_accent_color'     => $hex,
            'brand_header_color'     => $hex,
            'brand_background_color' => $hex,
            'license_company'        => ['nullable', 'string', 'max:150'],
            'license_key'            => ['nullable', 'string', 'max:20'],
            'summer_date'            => ['nullable', 'date_format:Y-m-d'],
            'imprint_type'           => ['nullable', 'in:text,link'],
            'imprint_text'           => ['nullable', 'string', 'max:' . LegalPages::MAX],
            'imprint_url'            => ['nullable', 'string', 'max:500', 'regex:#^https?://[^\s<>"]+$#i'],
            'privacy_type'           => ['nullable', 'in:text,link'],
            'privacy_text'           => ['nullable', 'string', 'max:' . LegalPages::MAX],
            'privacy_url'            => ['nullable', 'string', 'max:500', 'regex:#^https?://[^\s<>"]+$#i'],
            'ldap_group_admin'       => ['nullable', 'string', 'max:500'],
            'ldap_group_teacher'     => ['nullable', 'string', 'max:500'],
            'mfa_admin'              => ['required', 'in:required,optional,off'],
            'mfa_teacher'            => ['required', 'in:required,optional,off'],
            'mfa_required_groups'    => ['nullable', 'string', 'max:4000'],
        ] + Directory::rules(), [
            'ldap_user_filter.regex' => __('Der Benutzerfilter muss ein vollständiger LDAP-Filter in Klammern sein, z. B. (objectClass=person).'),
            'domain.regex'           => __('Bitte nur die Adresse angeben, z. B. https://buecher.meine-schule.de'),
            'imprint_url.regex'      => __('Bitte eine vollständige Adresse angeben, z. B. https://www.meine-schule.de/impressum'),
            'privacy_url.regex'      => __('Bitte eine vollständige Adresse angeben, z. B. https://www.meine-schule.de/impressum'),
        ]);

        // Lizenzschlüssel nur nach Schema akzeptieren (1|2 + 8x Kundennr. +
        // JJMMTT Supportende + 5-stellige Anzahl) — reine Anzeige, wie in CrewGate
        // Accept licence keys only according to the scheme (1|2 + 8x customer no. +
        // YYMMDD end of support + 5-digit count) — display only, as in CrewGate
        if (filled($data['license_key'] ?? null) && ! License::parse($data['license_key'])) {
            throw ValidationException::withMessages([
                'license_key' => __('Der Lizenzschlüssel entspricht nicht dem Schema: Stelle 1 = 1 (Standard) oder 2 (Enterprise), Stellen 2–9 Kundennummer (Buchstaben/Zahlen), Stellen 10–15 Support-Ende als JJMMTT, Stellen 16–20 Lizenzanzahl.'),
            ]);
        }

        // Sommerferienmodus: Datum Pflicht, nicht in der Vergangenheit;
        // beim Einschalten muss die endgültige Löschung bestätigt werden
        // Summer holiday mode: date mandatory, not in the past;
        // when switching on, the permanent deletion must be confirmed
        $summerOn = $request->boolean('summer_enabled');
        if ($summerOn) {
            if (empty($data['summer_date'])) {
                throw ValidationException::withMessages(['summer_date' => __('Bitte das Datum der Durchführung angeben.')]);
            }
            $new = ! SummerHoliday::enabled() || SummerHoliday::date()?->toDateString() !== $data['summer_date'];
            // frühestens morgen — damit ein versehentliches „heute“ nie sofort löscht
            // tomorrow at the earliest — so that an accidental “today” never deletes immediately
            if ($new && \Illuminate\Support\Carbon::parse($data['summer_date'])->lte(today())) {
                throw ValidationException::withMessages(['summer_date' => __('Bitte ein Datum ab morgen wählen.')]);
            }
            if ($new && ! $request->boolean('summer_confirmed')) {
                throw ValidationException::withMessages(['summer_confirmed' => __('Bitte bestätige, dass am gewählten Tag alle Schülerkonten mit ihren Büchern endgültig gelöscht werden.')]);
            }
        }

        // Schulverzeichnis einschalten geht nur mit Server und Suchbasis
        // Switching on the school directory only works with a server and search base
        if ($request->boolean('ldap_enabled') && (blank($data['ldap_host'] ?? null) || blank($data['ldap_base_dn'] ?? null))) {
            throw ValidationException::withMessages(['ldap_host' => __('Zum Einschalten der Anmeldung über das Schulverzeichnis bitte Server und Suchbasis eintragen.')]);
        }
        // … und nur mit Gruppe der Lehrkräfte: sonst käme jedes Konto des Verzeichnisses hinein (auch Schülerkonten)
        // … and only with a teachers group: otherwise every account of the directory would get in (pupil accounts too)
        if ($request->boolean('ldap_enabled') && blank($data['ldap_group_teacher'] ?? null)) {
            throw ValidationException::withMessages(['ldap_group_teacher' => __('Bitte die Gruppe der Lehrkräfte angeben.')]);
        }

        // Schutz vor dem Aussperren: eine neue Domain muss man bereits benutzen
        // oder ausdrücklich bestätigen (Notausgang: php artisan bildabooky:clear-domain)
        // Protection against locking yourself out: a new domain must already be in use
        // or be confirmed explicitly (emergency exit: php artisan bildabooky:clear-domain)
        $domain = filled($data['domain'] ?? null) ? rtrim(strtolower($data['domain']), '/') : null;
        if ($domain && $domain !== Branding::domain()
            && parse_url($domain, PHP_URL_HOST) !== $request->getHost()
            && ! $request->boolean('domain_confirmed')) {
            throw ValidationException::withMessages(['domain' => __('Du rufst BilDaBooky gerade nicht über :domain auf. Bitte bestätige, dass die Adresse stimmt.', ['domain' => $domain])]);
        }

        // Impressum und Datenschutz: einschalten geht nur mit Inhalt
        // Imprint and privacy policy: can only be switched on with content
        foreach (LegalPages::TYPES as $type) {
            $typeChoice = ($data[$type . '_type'] ?? 'text') === 'link' ? 'link' : 'text';
            $field = $type . ($typeChoice === 'link' ? '_url' : '_text');
            $content = trim((string) ($data[$field] ?? ''));
            if ($request->boolean($type . '_enabled') && $content === '') {
                throw ValidationException::withMessages([$field => $typeChoice === 'link'
                    ? __(':seite: Bitte die Adresse der Seite angeben oder die Seite ausschalten.', ['seite' => LegalPages::title($type)])
                    : __(':seite: Bitte einen Text eingeben oder die Seite ausschalten.', ['seite' => LegalPages::title($type)])]);
            }
        }

        $directory = $request->only(Directory::KEYS) + ['ldap_enabled' => $request->boolean('ldap_enabled'), 'ldap_certificate' => $request->boolean('ldap_certificate')];
        // Fragt das Verzeichnis und läuft deshalb vor der Transaktion: Antwortet es nicht, wartet
        // nur, wer gerade speichert – nicht jedes Kind, das an seinem Buch arbeitet
        // Asks the directory and therefore runs before the transaction: if it does not answer, only
        // the person saving waits – not every child working on a book
        $data = array_merge($data, $this->resolveGroups($data, $directory));
        try {
            DB::transaction(fn () => $this->saveAll($request, $data, $directory, $domain, $summerOn));
        } finally {
            Setting::clearCache();   // nach einem Abbruch keine zurückgerollten Werte behalten / keep no rolled-back values after an abort
        }

        $warning = null;
        $accent = Branding::colour('brand_accent_color');
        if (Branding::contrast($accent, Branding::colour('brand_background_color')) < 1.8) {
            $warning = __('Die Akzentfarbe hebt sich kaum vom Hintergrund ab. Knöpfe sind dann schlecht zu erkennen.');
        }

        return redirect()->route('settings')->with('ok', __('Einstellungen gespeichert.'))->with('notice', $warning);
    }

    /**
     * Gruppen eindeutig machen, mit den Verbindungsdaten aus dem Formular, aber ohne sie
     * schon zu speichern: Ein Name, den es im Verzeichnis genau einmal gibt, wird zum DN; gibt
     * es ihn mehrfach, kommt ein Fehler am Feld (ValidationException). Ohne Verzeichnis (aus
     * oder nicht erreichbar) bleibt die Eingabe, wie sie ist. Directory::save() läuft dazu kurz
     * in einer Transaktion, die zurückgenommen wird; ihre Werte gelten nur für die Abfrage.
     *
     * Make groups unambiguous with the connection settings from the form, but without saving
     * them yet: a name that exists exactly once in the directory becomes its DN; if it exists
     * several times, an error appears at the field (ValidationException). Without a directory
     * (off or unreachable) the entry stays as it is. For this, Directory::save() runs briefly
     * in a transaction that is rolled back; its values only apply to the query.
     */
    private function resolveGroups(array $data, array $directory): array
    {
        $groups = array_map(fn ($field) => trim((string) ($data[$field] ?? '')), array_combine(self::GROUP_KEYS, self::GROUP_KEYS));

        DB::beginTransaction();
        try {
            Directory::save($directory);
            $values = Setting::whereIn('key', Directory::KEYS)->pluck('value', 'key')->all();
        } finally {
            DB::rollBack();
            Setting::clearCache();
        }
        $resolved = Setting::withValues($values, fn () => array_map([Directory::class, 'resolveGroups'], $groups));
        if ($errors = array_filter(array_map(fn ($group) => $group['error'], $resolved))) {
            throw ValidationException::withMessages($errors);
        }

        return array_map(fn ($group) => $group['value'], $resolved);
    }

    /**
     * Geprüfte Angaben speichern (läuft in einer Transaktion, nie das Netz fragen)
     *
     * Save the checked entries (runs in a transaction, never ask the network)
     */
    private function saveAll(Request $request, array $data, array $directory, ?string $domain, bool $summerOn): void
    {
        // Anmeldung über das Schulverzeichnis (Standard 09)
        // Sign-in via the school directory (Standard 09)
        Directory::save($directory);
        foreach (self::GROUP_KEYS as $field) {
            Setting::put($field, $data[$field]);
        }

        if ($request->boolean('reset_colours')) {
            foreach (array_keys(Branding::DEFAULTS) as $k) {
                Setting::forget($k);
            }
        } else {
            foreach (array_keys(Branding::DEFAULTS) as $k) {
                $v = strtolower((string) ($data[$k] ?? ''));
                $v && $v !== Branding::DEFAULTS[$k] ? Setting::put($k, $v) : Setting::forget($k);
            }
        }
        Setting::put('brand_company_name', trim($data['brand_company_name']));
        Setting::put('brand_footer_text', trim((string) ($data['brand_footer_text'] ?? '')));
        Setting::put('license_company', trim((string) ($data['license_company'] ?? '')));
        Setting::put('license_key', trim((string) ($data['license_key'] ?? '')));
        $domain ? Setting::put('domain', $domain) : Setting::forget('domain');

        Setting::put('summer_enabled', $summerOn ? '1' : '0');
        if (! empty($data['summer_date'])) {
            Setting::put('summer_date', $data['summer_date']);
        }
        foreach (['summer_class_books', 'summer_classes', 'summer_yearly'] as $k) {
            Setting::put($k, $request->boolean($k) ? '1' : '0');
        }
        Setting::put('companion_enabled', $request->boolean('companion_enabled') ? '1' : '0');

        Setting::put('session_required', $request->boolean('session_required') ? '1' : '0');
        Setting::put('mfa_admin', $data['mfa_admin']);
        Setting::put('mfa_teacher', $data['mfa_teacher']);
        Setting::put('teachers_can_join', $request->boolean('teachers_can_join') ? '1' : '0');

        foreach (LegalPages::TYPES as $type) {
            Setting::put($type . '_enabled', $request->boolean($type . '_enabled') ? '1' : '0');
            Setting::put($type . '_type', ($data[$type . '_type'] ?? 'text') === 'link' ? 'link' : 'text');
            Setting::put($type . '_text', str_replace("\r", '', (string) ($data[$type . '_text'] ?? '')));
            Setting::put($type . '_url', trim((string) ($data[$type . '_url'] ?? '')));
        }
    }

    /**
     * Verbindung zum Schulverzeichnis mit den gespeicherten Einstellungen prüfen
     *
     * Test the connection to the school directory with the saved settings
     */
    public function testLdap()
    {
        $k = Directory::settings();
        if ($k['host'] === '' || $k['base_dn'] === '') {
            return redirect()->route('settings')->withErrors(['ldap_host' => __('Bitte zuerst Server und Suchbasis speichern.')]);
        }
        try {
            $result = (new Directory($k))->test();
        } catch (\Throwable $e) {
            return redirect()->route('settings')->withErrors(['ldap_host' => __('Verbindung fehlgeschlagen: :fehler', ['fehler' => $e->getMessage()])]);
        }

        return redirect()->route('settings')->with('ok', $result['mode'] === 'template'
            ? __('Verbindung zum Verzeichnis in Ordnung: Server erreichbar, Verschlüsselung und Zertifikat passen (:ms ms). Ohne Servicekonto lässt sich die Suchbasis erst bei einer Anmeldung prüfen – bitte einmal mit einem Verzeichniskonto anmelden.', ['ms' => $result['milliseconds']])
            : __('Verbindung zum Schulverzeichnis in Ordnung: Servicekonto angemeldet, Suchbasis lesbar (:n Einträge geprüft, :ms ms).', [
            'n' => $result['entries'], 'ms' => $result['milliseconds'],
        ]));
    }

    public function uploadLogo(Request $request)
    {
        $request->validate([
            'logo' => ['required', 'file', 'max:2048', 'mimes:png,jpg,jpeg,webp,svg', SvgLogo::rule()],
        ]);
        $file = $request->file('logo');
        $ext = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp', 'image/svg+xml' => 'svg', 'image/svg' => 'svg']
            [$file->getMimeType()] ?? null;
        if (! $ext) {
            return back()->withErrors(['logo' => __('Bitte ein Bild im Format PNG, JPG, WebP oder SVG hochladen.')]);
        }

        $dir = Branding::logoDirectory();
        @mkdir($dir, 0775, true);
        foreach (glob($dir . '/logo.*') ?: [] as $old) {
            @unlink($old);
        }
        if (! @move_uploaded_file($file->getRealPath(), "$dir/logo.$ext") && ! @copy($file->getRealPath(), "$dir/logo.$ext")) {
            return back()->withErrors(['logo' => __('Das Logo konnte nicht gespeichert werden.')]);
        }
        Setting::put('brand_logo_path', "logo.$ext");
        Setting::put('brand_logo_version', (string) time());

        return redirect()->route('settings')->with('ok', __('Logo gespeichert.'));
    }

    public function deleteLogo()
    {
        foreach (glob(Branding::logoDirectory() . '/logo.*') ?: [] as $old) {
            @unlink($old);
        }
        Setting::forget('brand_logo_path');
        return redirect()->route('settings')->with('ok', __('Logo entfernt.'));
    }

    /**
     * Logo ausliefern — öffentlich, weil es schon auf der Anmeldeseite erscheint
     *
     * Deliver the logo — public, because it already appears on the sign-in page
     */
    public function logo()
    {
        abort_unless(Branding::hasLogo(), 404);
        $path = Branding::logoDirectory() . '/' . Setting::get('brand_logo_path');
        $mime = str_ends_with($path, '.svg') ? 'image/svg+xml' : (mime_content_type($path) ?: 'image/png');
        $response = response()->file($path, [
            'Content-Type'            => $mime,
            'X-Content-Type-Options'  => 'nosniff',
            // SVG darf beim direkten Aufruf keine Skripte ausführen
            // SVG must not run scripts when opened directly
            'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'; sandbox",
        ]);
        $response->setPublic();
        $response->setMaxAge(31536000);
        return $response;
    }
}
