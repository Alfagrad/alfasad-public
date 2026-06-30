@props(['title' => null, 'model', 'type' => 'text', 'name' => null, 'required' => false])

<div class="text-left flex flex-col space-y-1">

    @if ($title)
        <div class="open_popup_field-title font-bold">{{ $title }} {!! !$required ? '' : '<span>*</span>' !!}</div>
    @endif

    <input {{ $attributes->merge(['class' => 'input']) }} type="{{ $type }}" placeholder="{{ $title }}"
        wire:model="{{ $model }}" name="{{ $name }}" {{ !$required ? '' : 'required' }}>

    @error($model)
        <span class="msg-error">{{ $message }}</span>
    @enderror

</div>
