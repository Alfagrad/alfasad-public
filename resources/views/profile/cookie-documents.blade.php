@extends('layouts.wide')

@section('content')
    <div class="page grid-area-e">

        <div class="container">

            <article>

                <div class="brad-crumbs">
                    <a href="{{ route('home.index') }}">Главная</a>
                    &raquo;
                    <span>Защита персональных данных в ООО "Альфасад"</span>
                </div>

                <h1>Защита персональных данных в ООО "Альфасад"</h1>

                <div>
                    <a href="/storage/docs/Политика_обработки_персональных_данных.pdf"
                       title="Политика обработки персональных данных"
                       target="_blank">Политика обработки персональных данных</a>
                </div>
                <div>
                    <a href="/storage/docs/ПОЛИТИКА_видеонаблюдения.pdf"
                       title="Политика видеонаблюдения"
                       target="_blank">Политика видеонаблюдения</a>
                </div>
                <div>
                    <a href="/storage/docs/ПОЛИТИКА_cookie.pdf"
                       title="Политика cookie-файлов"
                       target="_blank">Политика cookie-файлов</a>
                </div>

            </article>

        </div>

    </div>
@endsection
