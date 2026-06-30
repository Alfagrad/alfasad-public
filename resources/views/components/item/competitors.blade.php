<x-form.group title="Аналоги:"
              class="my-4">

    <div class="grid auto-cols-auto grid-cols-[auto_auto_auto_auto_auto] gap-2 bg-stone-lightest">
        <div class="font-bold">Бренд</div>
        <div class="font-bold">Модель</div>
        <div class="font-bold">Комментарий</div>
        <div class="font-bold">Мин.</div>
        <div class="font-bold">Опт.</div>
        <hr class="col-span-5 border-main">
        @foreach ($competitors as $competitor)
            <div class="">{{ $competitor->brand }}</div>
            <div class="text-main">{{ $competitor->model }}</div>
            <div class="">{{ $competitor->comment }}</div>
            <div class="text-secondary">{{ $competitor->min_price }}</div>
            <div class="text-main">{{ $competitor->opt_price }}</div>
        @endforeach
    </div>

</x-form.group>
