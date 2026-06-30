<button type="submit" {{ $attributes->merge(['class' => 'btn-main']) }}>
    {{ !empty($slot->toHtml()) ? $slot : 'Сохранить' }}
    <x-form.preloader></x-form.preloader>
</button>
