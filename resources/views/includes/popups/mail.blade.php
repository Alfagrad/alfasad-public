@props(['mails' => 'headerButtons'])

<div x-data="{ show: false }">

    @foreach ($feedbacks::$mails() as $button)
        <div @click="$dispatch('feedback-show', {type:'{{ $button }}'})" class="header_phone-element">
            <div class="header_phone-line flex-x-2">
                <div class="header_phone-ico">
                    @include('svg.' . $button->icon())
                </div>
                <div class="{{ $button->css() }}">{{ $button->title() }}</div>
            </div>
        </div>
    @endforeach


</div>
