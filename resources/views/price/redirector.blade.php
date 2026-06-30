@extends('layouts.open')

@section('content')
    <div class="container space-y-8 pt-8">
        <div class="text-2xl">
            <h1>Ваш прайс скачивается...</h1>
        </div>

        <p>Если скачивание не началось в течение пяти секунд, <a class='hover-opacity text-main'
               href="{{ $route }}">нажмите
                сюда</a>.</p>
    </div>
@endsection

<script>
    setTimeout(function() {
        window.location.href = "{{ $route }}";
    }, 1000);
</script>
