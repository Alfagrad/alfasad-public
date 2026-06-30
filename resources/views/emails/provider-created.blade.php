<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="utf-8">
</head>

<body>

    <h2>Поставщик: {{ $request->company }} {{ !empty($request->name) ? ' (' . $request->name . ')' : '' }}</h2>

    <p>
        <b>Имя:</b> {{ $request->name }}
        <br>
        <b>Компания:</b> {{ $request->company }}
        <br>
        <b>Email:</b> {{ $request->email }}
        <br>
        <b>Телефон:</b> {{ $request->phone }}
        <br>
        <b>Комментарий:</b> {{ $request->comment }}

    </p>

</body>

</html>
