@props(['title' => 'Выберите соглашение:'])

<x-form.group :$title
              {{ $attributes->class('agreements') }}>

    @foreach ($agreements as $agreement)
        <x-form.radio name="agreement"
                      value="{{ $agreement->uuid }}"
                      :checked="$attributes->get('checked') == $agreement->uuid">

            {{ $agreement->full_name }}

        </x-form.radio>
    @endforeach

</x-form.group>

{{-- @foreach ($agreements as $agreement)
     <div {{ $attributes->class('') }}>

         <x-form.radio name="agreement"
                       value="{{ $agreement->uuid }}"
                       :checked="$attributes->get('checked') == $agreement->uuid">

             {{ $agreement->full_name }}

         </x-form.radio>

     </div>
 @endforeach --}}
