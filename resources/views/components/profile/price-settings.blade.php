<div id="price-settings"
    {{ $attributes?->merge(['class' => '']) ?? '' }}>
    <x-form.group title="Ссылка на скачивание прайса:">
        <div>
            {{ route('price.direct', $profile->user->login_token) }}
            <span class='copy hover-opacity ml-2'
                  data-copy="{{ route('price.direct', $profile->user->login_token) }}"
                  title='Скопировать в буффер обмена'>&#128203;</span>
        </div>
    </x-form.group>

    <x-form.group title="Выгружать товары без остатка">
        <x-form.radio-checkbox
            name="include_logistics_stage"
            :checked="$settings->include_logistics_stage"/>
    </x-form.group>

    <x-form.group title="Использовать соглашение?">
        <x-form.radio-checkbox :checked="$settings->is_active"/>
    </x-form.group>

    <x-agreements title="Соглашение для прайса"
                  @class([
                      'transition-height overflow-hidden',
                      'hidden h-0' => !$settings->is_active,
                  ])
                  :checked="$settings->agreement_uuid"></x-agreements>

</div>

{{-- <x-form.group {{ $attributes?->merge(['class' => '']) ?? '' }}
              title="Ссылка на скачивание прайса:"
              id="price-settings">
    <div class="">
        {{ route('price.direct', $profile->user->login_token) }}
        <span class='copy hover-opacity ml-2'
              data-copy="{{ route('price.direct', $profile->user->login_token) }}"
              title='Скопировать в буффер обмена'>&#128203;</span>
    </div>

    <x-form.group title="Использовать соглашение?"
                  paddings='p-0'>
        <x-form.radio-checkbox :checked="$settings->is_active" />
    </x-form.group>

    <x-agreements title="Соглашение для прайса"
                  @class([
                      'transition-height p-0 overflow-hidden',
                      'h-0' => !$settings->is_active,
                  ])
                  :checked="$settings->agreement_uuid"></x-agreements>

</x-form.group> --}}

@vite(['resources/js/copy.js', 'resources/js/price_settings.js'])
