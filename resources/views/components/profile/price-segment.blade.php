@if (user()->isCan('segment', user()))

    @props([])

    <x-form.group {{ $attributes->merge(['class' => 'price-serments h-full']) }}
                  title="Выберите сегмент:"
                  key="uuid"
                  {{-- class='' --}}
                  id="price-segments">

        <form action="{{ route('profile.segment') }}"
              method="post"
              class='space-y-2'>

            @csrf

            <x-form.radio name="uuid"
                          value=""
                          :checked="profile()->price_segment_selected_uuid == ''">
                Текущий
            </x-form.radio>

            @foreach ($segments as $segment)
                <x-form.radio name="uuid"
                              value="{{ $segment->uuid }}"
                              :checked="profile()->priceSegmentSelectedUuid() == $segment->uuid">
                    {{ $segment->name }}
                </x-form.radio>
            @endforeach

        </form>

    </x-form.group>

    @vite(['resources/js/price_segments.js'])

@endif
