<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="utf-8">
</head>

<body>

<h2>Запрос "Уникальное предложение для дилера" отправлен из формы на странице "Дилерам"</h2>

<p>
    <b>Имя пользоаптеля:</b> {{ $request->name }}
    <br>
    <b>Email:</b> {{ $request->email }}
</p>

</body>

</html>
