@extends('layouts.app')
@section('title', __('Anmelden'))
@section('own-messages', '1')
@section('content')
    <div class="login-box">
        {{-- Drei Bücher auf einem Regalbrett, das mittlere trägt das Logo der Schule; daneben schläft Cara
             Three books on a shelf board, the middle one carries the school's logo; Cara sleeps next to them --}}
        <div class="login-shelf board">
            <span class="book-look" style="background:#cfe8fb" aria-hidden="true"><img src="{{ asset('img/emoji/1f994.svg') }}" alt=""></span>
            <span class="book-look of-school"><img src="{{ \App\Support\Branding::logoUrl() }}" alt=""></span>
            <span class="book-look" style="background:#ffe08a" aria-hidden="true"><img src="{{ asset('img/emoji/1f680.svg') }}" alt=""></span>
            @if(\App\Support\Companion::enabled())
                {{-- Cara erzählt nach Antippen von freier Software / after a tap Cara tells about free software --}}
                @include('partials.companion', ['companionMode' => 'login'])
            @endif
        </div>
    <div class="panel">
        <h1>BilDaBooky</h1>
        <p class="login-lead">{{ __('Schreib, mal und sprich deine eigenen Bücher.') }}</p>
        @if(session('ok'))<div class="flash ok" role="status">{{ session('ok') }}</div>@endif
        @if(session('notice'))<div class="flash info">{{ session('notice') }}</div>@endif
        @if($errors->any())
            <div class="flash err" role="alert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        @endif
        @if(session('no_session'))
            <div class="locked-notice" role="alert">
                <span aria-hidden="true">🔒</span>
                <div><b>{{ __('Für deine Klasse ist keine Sitzung freigegeben.') }}</b>
                    {{ __('Frag deine Lehrkraft – sie schaltet die Anmeldung frei, wenn es losgeht.') }}</div>
            </div>
        @endif
        @if(session('ask_teacher'))
            {{-- bei jeder abgewiesenen Anmeldung gleich, damit niemand daraus Namen ablesen kann (AuthController::refused)

                 the same for every refused sign-in so that nobody can read names from it (AuthController::refused) --}}
            <div class="locked-notice">
                <span aria-hidden="true">🔒</span>
                <div><b>{{ __('Ist deine Klasse schon freigegeben?') }}</b>
                    {{ __('Frag deine Lehrkraft – sie schaltet die Anmeldung frei, wenn es losgeht.') }}</div>
            </div>
        @endif
        @if($directory ?? false)
            <p class="hint" style="margin-top:0">{{ __('Kinder melden sich mit ihrem BilDaBooky-Namen an, Lehrkräfte und Admins auch mit ihrem Schulkonto.') }}</p>
        @endif
        <form method="post" action="{{ route('login') }}">
            @csrf
            <label for="username">🙂 {{ __('Benutzername') }}</label>
            <input type="text" id="username" name="username" value="{{ old('username') }}" autofocus required
                   autocomplete="username" autocapitalize="none" autocorrect="off" spellcheck="false">
            <label for="password">🔑 {{ __('Passwort') }}</label>
            <input type="password" id="password" name="password" required autocomplete="current-password">
            <div class="actions"><button class="primary">{{ __('Los geht’s') }}</button></div>
        </form>
    </div>
        @if(config('bildabooky.demo'))
            <div class="demo-accounts">
                <h2>{{ __('Demo: So kommst du hinein') }}</h2>
                <dl>
                    <dt>{{ __('Lehrkräfte') }}</dt>
                    <dd><span><code>sommer</code> / <code>sommer123</code></span> {{ __('oder') }} <span><code>winter</code> / <code>winter123</code></span></dd>
                    <dt>{{ __('Schüler') }}</dt>
                    <dd><span><code>mia</code> / <code>mia</code></span> {{ __('oder') }} <span><code>ben</code> / <code>ben</code></span></dd>
                </dl>
                <p class="hint">{{ __('Kinder kommen erst hinein, wenn eine Lehrkraft unter „Klassen“ die Anmeldung ihrer Klasse freischaltet.') }}</p>
            </div>
        @endif
        @if($legalLinks = \App\Support\LegalPages::links())
            <p class="login-legal">
                @foreach($legalLinks as $type => $r)
                    <a href="{{ $r['url'] }}" @if($r['external']) target="_blank" rel="noopener" @endif>{{ $type === 'imprint' ? '⚖️' : '🔒' }} {{ $r['title'] }}</a>
                @endforeach
            </p>
        @endif
    </div>
@endsection
