{{-- Symbole für Reiter, Lesezeichen und Startbildschirm; mit eigenem Logo der Schule steht überall dieses
     Icons for tab, bookmarks and home screen; if the school has its own logo it is used everywhere --}}
@php($ownLogo = \App\Support\Branding::hasLogo())
<link rel="icon" href="{{ \App\Support\Branding::logoUrl() }}">
<link rel="apple-touch-icon" href="{{ $ownLogo ? \App\Support\Branding::logoUrl() : asset('apple-touch-icon.png') }}">
<meta name="theme-color" content="{{ \App\Support\Branding::colour('brand_header_color') }}">
