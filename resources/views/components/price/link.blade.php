@php
    $link = route('price.direct', profile()->user->login_token);
@endphp

<div>
    {{ $link }}
    <span class='copy hover-opacity ml-2'
          data-copy="{{ $link }}"
          title='Скопировать в буффер обмена'>&#128203;</span>
</div>

@vite(['resources/js/copy.js'])
