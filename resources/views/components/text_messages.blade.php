<x-text_message :messages="$this->textSuccess" class='alert-success'></x-text_message>
<x-text_message :messages="$this->textErrors" class='alert-error'></x-text_message>

@php
    $this->textSuccess = [];
    $this->textErrors = [];
@endphp
