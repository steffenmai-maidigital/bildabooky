@extends('layouts.app')
@section('title', __('Bestätigungscode'))
@section('own-messages', '1')
@section('content')
    <div class="login-box">
        <div class="login-shelf board one" aria-hidden="true"><span class="book-look of-school" style="background:#fff3d6"><span class="shelf-sign">🔐</span></span></div>
        <div class="panel">
            <h1>{{ __('Bestätigung') }}</h1>
            <p class="login-lead">{{ __('Gib den 6-stelligen Code aus deiner Authenticator-App ein. Ohne Handy geht auch einer deiner Wiederherstellungscodes.') }}</p>
            @if(session('ok'))<div class="flash ok" role="status">{{ session('ok') }}</div>@endif
            @if(session('notice'))<div class="flash info">{{ session('notice') }}</div>@endif
            @if($errors->any())
                <div class="flash err" role="alert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
            @endif
            <form method="post" action="{{ route('login.code') }}">
                @csrf
                <label for="code">{{ __('Code') }}</label>
                <input type="text" id="code" name="code" inputmode="numeric" maxlength="20" autocomplete="one-time-code" autofocus required class="code-field">
                <div class="actions"><button class="primary">{{ __('Bestätigen') }}</button></div>
            </form>
            <p class="login-back"><a href="{{ route('login') }}">{{ __('Abbrechen') }}</a></p>
        </div>
    </div>
@endsection
