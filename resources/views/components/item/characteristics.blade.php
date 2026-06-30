@props(['characteristics'])

<div class="space-y-2">
    <div class="text-lg text-main">Характеристики</div>
    @foreach ($characteristics as $characteristic)
        <div class="jb flex space-x-2">
            <span class="font-bold">{{ $characteristic->name }}:</span>
            <span class="text-right text-main">{{ $characteristic->pivot->value }}</span>
        </div>
    @endforeach
</div>
