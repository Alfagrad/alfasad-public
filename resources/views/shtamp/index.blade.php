<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Поиск товаров</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { max-width: 600px; margin: auto; text-align: center; }
        .product { margin: 20px 0; }
        canvas { border: 1px solid #ddd; }
        .controls { margin-top: 10px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Поиск товаров</h1>
    <form method="GET" action="{{ route('shtamp.index') }}">
        <input type="text" name="query" placeholder="Введите ID 1C" value="{{ request('query') }}">
        <button type="submit">Поиск</button>
    </form>

    <div id="results">
        @foreach ($products as $product)
            <div class="product">
                <canvas id="canvas-{{ $product->id }}"></canvas>
                <button onclick="addWatermark({{ $product->id }}, '{{ $product->image_url }}')">Печать</button>
                <button onclick="downloadImage({{ $product->id }})">Скачать</button>
            </div>
            <script>
                // Функция для загрузки изображения на canvas
                function loadImageToCanvas(productId, imageUrl) {
                    let canvas = document.getElementById('canvas-' + productId);
                    let ctx = canvas.getContext("2d");
                    let img = new Image();
                    img.src = imageUrl;
                    img.onload = function () {
                        canvas.width = img.width;
                        canvas.height = img.height;
                        ctx.drawImage(img, 0, 0);
                    };
                }

                loadImageToCanvas({{ $product->id }}, "{{ $product->image_url }}");

                // Функция добавления штампа
                function addWatermark(productId) {
                    let canvas = document.getElementById('canvas-' + productId);
                    let ctx = canvas.getContext("2d");

                    let watermark = new Image();
                    watermark.src = '/icons/warranty-5-years.png';  // Путь к штампу

                    // Ждём, пока штамп загрузится
                    watermark.onload = function () {
                        // Загружаем изображение на canvas
                        let img = new Image();
                        img.crossOrigin = "Anonymous";  // Чтобы избежать блокировки из-за CORS
                        img.src = '/images/' + productId + '.png'; // Путь к изображению

                        img.onload = function () {
                            // Загружаем изображение на canvas
                            canvas.width = img.width;
                            canvas.height = img.height;
                            ctx.drawImage(img, 0, 0);

                            // Теперь добавляем штамп
                            let scale = 0.2;  // Можно подкорректировать масштаб
                            let w = canvas.width * scale;
                            let h = watermark.height * (w / watermark.width);
                            ctx.drawImage(watermark, canvas.width - w - 10, 10, w, h); // Наложение штампа
                        };
                    };
                }


                // Функция скачивания изображения
                function downloadImage(productId) {
                    let canvas = document.getElementById('canvas-' + productId);
                    let link = document.createElement('a');
                    link.download = 'product-' + productId + '.png';
                    link.href = canvas.toDataURL();
                    link.click();
                }
            </script>
        @endforeach
    </div>
</div>
</body>
</html>
