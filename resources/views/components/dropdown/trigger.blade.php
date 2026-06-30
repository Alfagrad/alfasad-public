@props(['trigger' => null, 'arrow' => true, 'breakpoint' => 'xl'])

<div {{ $attributes->merge([]) }}>

    @if (!$slot->isEmpty())
        <div class="">
            {{ $slot }}
        </div>
    @endif

    @if ($arrow)
        <x-svg.arrow x-bind="trigger"
                     class="{{ $breakpoint }}:flex rotate-90--90 hover-scale hidden aspect-square h-1em t-transform"></x-svg.arrow>
    @endif

    @if ($trigger)
        <span x-bind="trigger"
              {{ $trigger->attributes->class([]) }}>
            {{ $trigger }}
        </span>
    @endif

</div>
