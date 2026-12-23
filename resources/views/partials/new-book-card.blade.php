{{-- Ein leeres Buch steht schon im Regal: antippen legt ein neues an
     An empty book is already on the shelf: tapping it creates a new one --}}
<button type="button" class="book-card new-card" data-new-book data-subject="{{ $subject }}">
    <span class="cover-wrap"><span class="cover"><span class="blank-book"><i>@include('partials.icon', ['name' => 'plus'])</i></span></span></span>
    <b>{{ __('Neues Buch') }}</b>
</button>
