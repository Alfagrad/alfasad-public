@props([
    'title' => null,
    'key' => null,
    'required' => false,
    'paddings' => 'p-4 bg-stone-lightest',
    'bg' => 'bg-stone-lightest',
])

@php
    /** Находим в классах и перезаписываем по-умолчанию */
    $paddings = ($filtered = $filter(['p-'])) ? $filtered : $paddings;
    $bg = ($filtered = $filter(['p-'])) ? $filtered : $bg;
@endphp

<div
     {{ $attributes->class([
         'form-group relative space-y-2 ' . $paddings . ' ' . $bg,
         'bg-error-lightest' => $errors->has('uuid'),
         $bg => !$errors->has('uuid'),
     ]) }}>

    @if ($title)
        <div class="text-lg font-bold text-main">{{ $title }} {!! !$required ? '' : '<span>*</span>' !!}</div>
    @endif

    {{ $slot }}

    @if ($key)
        @error($key)
            <div class="msg-error">{{ $message }}</div>
        @enderror
    @endif

</div>
