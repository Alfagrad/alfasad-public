<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="utf-8">
</head>

<body>

    <h2>Заявка {{ $order->id }}</h2>

    <table>

        <tr style="text-align: left;">
            <td style="width: 300px; border: solid 1px #ccc; margin: 0; padding: 5px;">Наименование</td>
            <td style="width: 100px; border: solid 1px #ccc; margin: 0; padding: 5px;">Цена рачетная</td>
            <td style="width: 50px; border: solid 1px #ccc; margin: 0; padding: 5px;">Количество</td>
            <td style="width: 100px; border: solid 1px #ccc; margin: 0; padding: 5px;">Итого</td>
        </tr>

        @foreach ($order->items as $item)
            <tr>
                <td style="border: solid 1px #ccc; margin: 0; padding: 5px;">{{ $item->pivot->item_name }}</td>
                <td style="border: solid 1px #ccc; margin: 0; padding: 5px;">{{ $item->pivot->item_price }}</td>
                <td style="border: solid 1px #ccc; margin: 0; padding: 5px;">{{ $item->pivot->item_count }}</td>
                <td style="border: solid 1px #ccc; margin: 0; padding: 5px;">{{ $item->pivot->item_sum_price }}</td>
            </tr>
        @endforeach

    </table>

    <p>
        <b>Общая цена: </b> {{ number_format($order->price, 2) }} BYN.
        <br>
        <b>Общий вес: </b>{{ number_format($order->weight, 2) }} кг.
    </p>

    <p>
        <b>Оплата:</b> {{ $order->agreement?->name }}
        <br>
        <b>Доставка:</b> {{ $order->delivery?->text }}

        @if ($order->delivery_id != 1)
            <br>
            {{ $order->address }}
        @endif

    </p>

    <p>
        <b>Комментарий:</b>
        <br>
        {{ $order->comment }}
    </p>

    <h3>Информация о пользователе:</h3>

    @php($profile = $order->profile)

    <p>
        <b>Имя:</b> {{ $profile->name }}
        <br>
        <b>Емайл:</b> {{ $profile->email }}
        <br>

        @if (isset($profile->company_name))
            <b>Имя компании: </b> {{ $profile->company_name }}
            <br>
        @endif

        <b>Контакт:</b><br>
    </p>

</body>

</html>
