<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'BilDaBooky') · BilDaBooky</title>
    @include('partials.head-icons')
    <link rel="preload" as="font" type="font/woff2" href="{{ asset('fonts/ui.woff2') }}" crossorigin>
    <link rel="preload" as="font" type="font/woff2" href="{{ asset('fonts/ui-heading.woff2') }}" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}?v={{ config('version.build') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ config('version.build') }}">
    <link rel="stylesheet" href="{{ asset('css/book.css') }}?v={{ config('version.build') }}">
    <style>{!! \App\Support\Branding::css() !!}</style>
    <meta name="symbol-base" content="{{ rtrim(asset(''), '/') }}">
    <script src="{{ asset('js/symbols.js') }}?v={{ config('version.build') }}" defer></script>
    <script>window.BDB_TEXTS = @json((object) \App\Support\Lang::forJs());</script>
    @hasSection('fullscreen')
    @else
    <script>
        // Hell/Dunkel (Standard 03): gespeicherte Wahl, sonst Systemeinstellung.
        // Light/dark (Standard 03): saved choice, otherwise the system setting.
        // Editor und Leseansicht (Vollbild, Abschnitt „fullscreen“) bleiben immer hell.
        // Editor and reading view (full screen, section "fullscreen") always stay light.
        (function () {
            var t = null; try { t = localStorage.getItem('theme'); } catch (e) {}
            document.documentElement.dataset.theme = t || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        })();
    </script>
    @endif
    @stack('head')
</head>
<body class="@yield('body-class')">
@php($u = auth()->user())
@hasSection('fullscreen')
    @yield('fullscreen')
@else
@if(config('bildabooky.test_system'))<div class="test-banner">TESTSYSTEM</div>@endif
<header class="top">
    <a class="brand" href="{{ route('home') }}" title="{{ \App\Support\Branding::school() }}">
        <img src="{{ \App\Support\Branding::logoUrl() }}" alt="">
        <span>{{ \App\Support\Branding::school() }}<small>BilDaBooky</small></span>
    </a>
    @if($u)
        <nav>
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">📚 {{ __('Bibliothek') }}</a>
            @if($u->canLead())
                <a href="{{ route('classes.index') }}" class="{{ request()->routeIs('classes.*') ? 'active' : '' }}">🏫 {{ __('Klassen') }}</a>
                <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">👥 {{ __('Benutzer') }}</a>
            @endif
            @if($u->isAdmin())
                <a href="{{ route('settings') }}" class="{{ request()->routeIs('settings') ? 'active' : '' }}">🎨 {{ __('Einstellungen') }}</a>
            @endif
            <a href="{{ route('account') }}" class="{{ request()->routeIs('account') ? 'active' : '' }}">🔑 {{ __('Konto') }}</a>
        </nav>
    @else
        <nav></nav>
    @endif
    {{-- Am Rechner nebeneinander, darunter (Tablet, Telefon) hinter dem Knopf mit dem Anfangsbuchstaben
         Side by side on a computer, below that (tablet, phone) behind the button with the initial --}}
    <div class="who {{ $u ? '' : 'guest' }}">
        @if($u)
            @include('partials.session-clock')
            <button type="button" class="who-toggle" id="who-toggle" aria-expanded="false" aria-controls="who-menu" aria-label="{{ __('Menü von :name', ['name' => $u->displayName()]) }}">{{ mb_strtoupper(mb_substr($u->first_name ?: $u->displayName(), 0, 1)) }}</button>
        @endif
        <div class="who-menu" id="who-menu">
            @if($u)<span class="name">{{ $u->displayName() }}</span>@endif
            @include('partials.language')
            <button type="button" class="theme small" id="theme-toggle" title="{{ __('Hell/Dunkel umschalten') }}" aria-label="{{ __('Hell/Dunkel umschalten') }}">◐ <span class="theme-word">{{ __('Hell/Dunkel umschalten') }}</span></button>
            @if($u)
                <form method="post" action="{{ route('logout') }}" class="inline-form">@csrf<button class="small">🚪 {{ __('Abmelden') }}</button></form>
            @endif
        </div>
    </div>
</header>
@if($u && \App\Support\SummerHoliday::isSoon())
    @php($summerDate = \App\Support\SummerHoliday::date()->format('d.m.Y'))
    <div class="summer-banner">☀️
        @if($u->isPupil())
            {{ __('Am :datum beginnt die Sommerpause: Dann werden alle Bücher gelöscht. Nimm deine Bücher vorher mit nach Hause – beim Buch auf „⋯“ und „Als Datei mitnehmen“ tippen.', ['datum' => $summerDate]) }}
        @else
            {{ __('Sommerferienmodus: Am :datum werden alle Schülerkonten mit ihren Büchern endgültig gelöscht.', ['datum' => $summerDate]) }}
        @endif
    </div>
@endif
<main>
    @hasSection('own-messages')
    @else
    @if(session('ok'))<div class="flash ok" role="status">{{ session('ok') }}</div>@endif
    @if(session('notice'))<div class="flash info">{{ session('notice') }}</div>@endif
    @if($errors->any())
        <div class="flash err" role="alert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif
    @endif
    @yield('content')
</main>
@if($u && $u->showsCompanion())
    @include('partials.companion')
@endif
<footer class="bottom">
    @if(\App\Support\Branding::footerText())<div>{{ \App\Support\Branding::footerText() }}</div>@endif
    <div>
        BilDaBooky {{ \App\Support\License::edition() }} {{ config('version.number') }}
        {{-- Standard 03: „freie Software“ verlinkt auf SOURCE_URL, sonst auf GITHUB_URL / links to SOURCE_URL, otherwise GITHUB_URL --}}
        @php($sourceUrl = config('bildabooky.source_url') ?: config('bildabooky.github'))
        · @if($sourceUrl)<a href="{{ $sourceUrl }}" rel="noopener">{{ __('freie Software (AGPL-3.0)') }}</a>@else{{ __('freie Software (AGPL-3.0)') }}@endif
        · {{ __('alle Daten bleiben auf dem Schulserver') }}
        @if($u) · <a href="{{ route('help') }}">❓ {{ __('Hilfe') }}</a>@endif
        @foreach(\App\Support\LegalPages::links() as $r)
            · <a href="{{ $r['url'] }}" @if($r['external']) target="_blank" rel="noopener" @endif>{{ $r['title'] }}</a>
        @endforeach
    </div>
    <div class="maker">
        <a href="https://www.mai-digital.de" target="_blank" rel="noopener">
            <img src="{{ asset('img/mai-digital.svg') }}" alt="" width="22" height="22">
            <span>Steffen Mai · www.mai-digital.de</span>
        </a>
    </div>
</footer>
@endif
<script>
    // Aufklappmenüs schließen, wenn man daneben tippt
    // Close drop-down menus when tapping outside them
    // (nur Menüs, deren .menu direkt darin liegt — nicht ganze Bereiche mit Buchkarten)
    // (only menus whose .menu sits directly inside — not whole sections with book cards)
    document.addEventListener('click', (e) => document.querySelectorAll('details[open]').forEach((d) => {
        if (d.querySelector(':scope > .menu') && !d.contains(e.target)) d.open = false;
    }));
    // Menü mit Sprache, Hell/Dunkel und Abmelden (Tablet, Telefon): öffnen, daneben tippen oder Escape schließt
    // Menu with language, light/dark and sign-out (tablet, phone): open; tapping outside or Escape closes it
    (function () {
        const button = document.getElementById('who-toggle'), menu = document.getElementById('who-menu');
        if (!button || !menu) return;
        const set = (open) => { menu.classList.toggle('open', open); button.setAttribute('aria-expanded', open ? 'true' : 'false'); };
        button.addEventListener('click', () => set(!menu.classList.contains('open')));
        document.addEventListener('click', (e) => { if (!e.target.closest('.who')) set(false); });
        document.addEventListener('keydown', (e) => {
            if (e.key !== 'Escape') return;
            if (menu.classList.contains('open')) { set(false); button.focus(); }
            // offene Buchmenüs ebenso / open book menus as well
            document.querySelectorAll('details[open]').forEach((d) => {
                if (d.querySelector(':scope > .menu')) { const inside = d.contains(document.activeElement); d.open = false; if (inside) d.querySelector('summary').focus(); }
            });
        });
    })();
</script>
<script>
    // Doppelt angetippt: ein Formular nur einmal abschicken (sonst zwei Bücher oder die Klassenliste doppelt).
    // Formulare mit data-again (z. B. Download, die Seite bleibt offen) gehen nach 5 Sekunden wieder.
    // Tapped twice: submit a form only once (otherwise two books or the class list twice).
    // Forms with data-again (e.g. a download, the page stays open) work again after 5 seconds.
    document.addEventListener('submit', (e) => {
        const f = e.target;
        if (e.defaultPrevented || f.method === 'get' || f.method === 'dialog') return;
        if (f.dataset.sent) { e.preventDefault(); return; }
        f.dataset.sent = '1';
        setTimeout(() => { delete f.dataset.sent; }, f.hasAttribute('data-again') ? 5000 : 180000);
    });
    // Zurück-Taste: die Seite kommt aus dem Zwischenspeicher, das Formular soll wieder gehen
    // back button: the page comes from the cache, the form should work again
    window.addEventListener('pageshow', () => document.querySelectorAll('form[data-sent]').forEach((f) => { delete f.dataset.sent; }));
    @auth
    // Entwürfe anderer Konten in diesem Tab verwerfen (editor.js) / discard drafts of other accounts in this tab (editor.js)
    try {
        Object.keys(sessionStorage).forEach((k) => { if (k.startsWith('bdb-draft-') && !k.startsWith('bdb-draft-{{ auth()->id() }}-')) sessionStorage.removeItem(k); });
    } catch (e) { /* kein Speicher / no storage */ }
    @endauth
</script>
<script>
    (function () {
        var button = document.getElementById('theme-toggle');
        if (button) button.addEventListener('click', function () {
            var next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
            document.documentElement.dataset.theme = next;
            try { localStorage.setItem('theme', next); } catch (e) {}
        });
    })();
</script>
@stack('scripts')
</body>
</html>
