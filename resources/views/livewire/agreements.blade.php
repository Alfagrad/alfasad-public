<x-form.group title="{{ $title }}"
              key="uuid"
              class='h-min'>
    @foreach ($this->agreements as $agreement)
        <div class="space-y-1">
            <label>
                @if($this->agreements->count() > 1)
                    <input type="radio"
                        name="agreement_uuid"
                        data-uuid="{{ $agreement->uuid }}"
                        wire:model="uuid"
                        wire:click="$set('uuid', '{{ $agreement->uuid }}')"
                        wire:loading.attr='disabled'
                        value="{{ $agreement->uuid }}">
                @endif
                {{ $agreement->full_name }}
                <span wire:loading
                      class="spinner absolute right-0 top-0 mr-2 mt-2"></span>
            </label>
        </div>
    @endforeach

    @vite(['resources/js/agreements.js'])

</x-form.group>
