@props(['messages'])

@if (!empty($messages))
    <div x-data="{ show: true }" x-on:text-messages-updated.window="show=true" x-show="show" x-transition.duration.500ms
        {{ $attributes->merge(['class' => 'flex space-x-2 justify-between alert p-md']) }}>

        <ul class="">
            @forelse($messages as $message)
                <li class="">{{ $message }}</li>
            @empty
            @endforelse
        </ul>

        <div @click="show=false" class="hover">Х</div>
    </div>
@endif
