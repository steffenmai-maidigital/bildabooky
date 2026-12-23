{{-- Rolle: Lehrkraft oder Schüler; „Admin“ ist ein Zusatz-Haken für Lehrkräfte (intern Rolle admin)

     Role: teacher or pupil; “Admin” is an extra tick box for teachers (internally role admin) --}}
@php($roles = $actor->isAdmin()
    ? [\App\Models\User::TEACHER => \App\Models\User::ROLES['teacher'], \App\Models\User::PUPIL => \App\Models\User::ROLES['pupil']]
    : [\App\Models\User::PUPIL => \App\Models\User::ROLES['pupil']])
@php($currentRole = old('role', $user?->role === 'admin' ? 'teacher' : ($user?->role ?? 'pupil')))
@php($isAdmin = \App\Support\OldInput::checked('admin', (bool) $user?->isAdmin()))
<div class="row">
    <div><label for="first_name">{{ __('Vorname') }}</label><input type="text" id="first_name" name="first_name" value="{{ old('first_name', $user?->first_name) }}" required maxlength="60"></div>
    <div><label for="last_name">{{ __('Nachname') }}</label><input type="text" id="last_name" name="last_name" value="{{ old('last_name', $user?->last_name) }}" maxlength="60"></div>
</div>
<div class="row">
    <div><label for="username">{{ __('Benutzername') }}</label><input type="text" id="username" name="username" value="{{ old('username', $user?->username) }}" maxlength="40"
            pattern="[a-z0-9._\-]+" autocapitalize="none" placeholder="{{ $user ? '' : __('leer = automatisch') }}"></div>
    <div><label for="role">{{ __('Rolle') }}</label>
        <select id="role" name="role" onchange="this.form.querySelector('.teacher-only')?.toggleAttribute('hidden', this.value === 'pupil')">
            @foreach($roles as $k => $v)<option value="{{ $k }}" @selected($currentRole === $k)>{{ __($v) }}</option>@endforeach
        </select></div>
    <div><label for="school_class_id">{{ __('Klasse') }}</label>
        <select id="school_class_id" name="school_class_id"><option value="">—</option>
            @foreach($classes as $c)<option value="{{ $c->id }}" @selected(old('school_class_id', $user?->school_class_id) == $c->id)>{{ $c->name }}</option>@endforeach
        </select></div>
</div>
@if($actor->isAdmin())
    <div class="teacher-only" @if($currentRole !== 'teacher') hidden @endif>
        <label class="check admin-tick"><input type="checkbox" name="admin" value="1" @checked($isAdmin)>
            <span><b>🔑 {{ __('Zusätzlich Admin') }}</b>
            <small>{{ __('Darf Benutzer, Klassen, Fächer und Einstellungen pflegen. Bücher der Kinder, Klassenbücher und Aufgaben sieht auch ein Admin nur in den Klassen, in denen er unterrichtet.') }}</small></span></label>
        @if($user && $actor->canLock($user))
            {{-- Konto aktiv: nur Admins, nur Lehrkräfte und Admins, nie das eigene Konto (UserController::update)

                 Account active: admins only, only teachers and admins, never one's own account (UserController::update) --}}
            <input type="hidden" name="active" value="0">
            <label class="check explained"><input type="checkbox" name="active" value="1" @checked(\App\Support\OldInput::checked('active', (bool) $user->active))>
                <span><b>{{ __('Konto aktiv') }}</b>
                <small>{{ __('Ohne Haken ist das Konto gesperrt: keine Anmeldung, eine laufende Sitzung endet bei der nächsten Aktion. Bücher und Klassen bleiben erhalten.') }}</small></span></label>
        @endif
        <label for="mfa_policy">{{ __('Zwei-Faktor-Anmeldung (Ausnahme für diese Person)') }}</label>
        <select id="mfa_policy" name="mfa_policy" style="max-width:320px">
            <option value="" @selected(! old('mfa_policy', $user?->mfa_policy))>{{ __('wie Gruppe') }}</option>
            @foreach(\App\Support\Mfa::LEVELS as $level => $levelLabel)
                <option value="{{ $level }}" @selected(old('mfa_policy', $user?->mfa_policy) === $level)>{{ __($levelLabel) }}</option>
            @endforeach
        </select>
        <p class="label" id="led-classes-label">{{ __('Unterrichtet in diesen Klassen') }}</p>
        <p class="hint" style="margin-top:0">{{ __('Nur hier gibt es Zugriff auf Bücher: Lehrkräfte und Admins sehen ausschließlich die Bücher der Klassen, in denen sie unterrichten. Eigene Bücher einer Lehrkraft sehen nur sie selbst und die Admins.') }}</p>
        <div class="row" role="group" aria-labelledby="led-classes-label">
            @php($led = \App\Support\OldInput::list('led_classes', $user?->ledClasses->pluck('id')->all() ?? []))
            @foreach($classes as $c)
                <label class="check auto"><input type="checkbox" name="led_classes[]" value="{{ $c->id }}" @checked(in_array($c->id, $led))> {{ $c->name }}</label>
            @endforeach
        </div>
    </div>
@endif
@if(! $user || $user->isLocal())
<div class="row">
    <div><label for="new-password">{{ $user ? __('Neues Passwort (leer = unverändert)') : __('Passwort (leer = automatisch)') }}</label>
        <input type="text" id="new-password" name="password" autocomplete="new-password" maxlength="200"></div>
</div>
<label class="check"><input type="checkbox" name="card" value="1" @checked(\App\Support\OldInput::checked('card', (bool) $user?->hasCard()))>
    {{ __('Anmeldekarte hinterlegen (Passwort verschlüsselt speichern, Karte jederzeit neu druckbar)') }}</label>
<p class="hint">{{ __('Neue Lehrkräfte und Admins müssen ihr Passwort bei der ersten Anmeldung ändern.') }}</p>
@endif
