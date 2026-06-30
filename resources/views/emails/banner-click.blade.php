<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Клик по баннеру</title>
</head>
<body>
    <h3>Информация о пользователе:</h3>
    <p><strong>Имя:</strong> {{ $profile->name ?? 'Не указано' }}</p>
    <p><strong>Телефон:</strong> {{ $profile->phone ?? 'Не указано' }}</p>
    <p><strong>Email:</strong> {{ $profile->email ?? 'Не указано' }}</p>
</body>
</html>
