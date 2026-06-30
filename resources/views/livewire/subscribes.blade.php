<div>
    <form class="flex-y-2 is" wire:submit="store">
        {{-- <form class="subscribes-form" method="post" action="{{ asset('profile/subscribes/save') }}"> --}}

        {{ csrf_field() }}

        <label>
            <input type="checkbox" wire:model='xlsWeekly' />
            Получать прайс лист XLS еженедельно
        </label>
        <label>
            <input type="checkbox" wire:model="news" />
            Рассылка новостей и акций
        </label>
        <label>
            <input type="checkbox" wire:model="newItems" />
            Получать уведомления о поступлении товаров
        </label>
        {{-- <label>
            <input type="checkbox" wire:model="copyOrders" />
            Получать копию заказов на E-mail
        </label> --}}

        <button type="submit" class="color-main hover p-md">Отправить</button>

    </form>
</div>
