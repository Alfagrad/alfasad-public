<span class='center col-span-1'>
    @if (!$slot->isEmpty())
        <x-dynamic-component :component="$slot" class='hover-opacity center' />
    @endif
</span>
