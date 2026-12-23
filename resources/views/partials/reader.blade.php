<div class="reader">
    <div class="reader-header">
        @unless($standalone)<a href="{{ route('home') }}" title="{{ __('Bibliothek') }}">@include('partials.icon', ['name' => 'back']) <span class="reader-word">{{ __('Bibliothek') }}</span></a>@else<span></span>@endunless
        <b>{{ $book->title }} <span class="reader-author">{{ __('von :name', ['name' => $book->owner->first_name]) }}</span></b>
        <span class="reader-actions">
            @unless($standalone)@include('partials.session-clock')@endunless
            <button id="reader-fullscreen" title="{{ __('Vollbild') }}" aria-label="{{ __('Vollbild') }}">@include('partials.icon', ['name' => 'fullscreen'])</button>
            @if(! $standalone && ($canSubmit ?? false))
                @php($at = $book->submitted_at?->format('d.m.Y H:i'))
                <form method="post" action="{{ route('books.submit', $book) }}" class="reader-submit"
                      onsubmit="return confirm(@js($at ? __('Abgabe zurücknehmen? Deine Lehrkraft sieht dann wieder, dass du noch arbeitest.') : __('Buch jetzt abgeben? Deine Lehrkraft sieht dann, dass du fertig bist. Du kannst danach trotzdem weiterarbeiten.')))">
                    @csrf
                    <input type="hidden" name="done" value="{{ $at ? 0 : 1 }}">
                    <button class="{{ $at ? 'submitted' : '' }}" title="{{ $at ? __('Abgegeben am :datum. Antippen, um die Abgabe zurückzunehmen.', ['datum' => $at]) : __('Abgeben') }}">{{ $at ? '📬' : '✅' }} <span class="reader-word">{{ $at ? __('Abgegeben') : __('Abgeben') }}</span></button>
                </form>
            @endif
            @if(! $standalone && ($canReturn ?? false))
                <button type="button" class="reader-return" data-return="{{ route('books.return', $book) }}" data-name="{{ $book->owner->first_name }}" title="{{ __('Zurückgeben') }}">↩️ <span class="reader-word">{{ __('Zurückgeben') }}</span></button>
            @endif
            @if($canEdit)<a href="{{ route('books.edit', $book) }}" title="{{ __('Bearbeiten') }}">✏️ <span class="reader-word">{{ __('Bearbeiten') }}</span></a>@endif
        </span>
    </div>
    @if(! $standalone && ($canSubmit ?? false) && $book->isReturned())
        <div class="reader-returned" role="status">
            ↩️ <b>{{ __(':name hat dein Buch zurückgegeben.', ['name' => $book->returnedBy?->displayName() ?? __('Deine Lehrkraft')]) }}</b>
            @if($book->return_note)<span>„{{ $book->return_note }}“</span>@endif
        </div>
    @endif
    <div class="reader-stage" id="reader-stage"></div>
    <div class="reader-footer">
        <button class="page-turn" id="reader-prev" aria-label="{{ __('Zurück') }}">@include('partials.icon', ['name' => 'back'])</button>
        <span id="reader-counter"></span>
        <button class="page-turn" id="reader-next" aria-label="{{ __('Weiter') }}">@include('partials.icon', ['name' => 'next'])</button>
    </div>
</div>
