@extends('layouts.wide')

@section('content')
<div class="page grid-area-e">

    <div class="container">

        <article>

            <div class="brad-crumbs">
                <a href="{{ route('home.index') }}">Главная</a>
                &raquo;
                <span>{{ $title }}</span>
            </div>

            <h1>{{ $title }}</h1>

            <div class="mb-4 flex flex-wrap gap-4">
                <div>
                    <p><span style="color: #000000;">Общество с ограниченной ответственностью
                            &laquo;Альфасад&raquo;<br></span>(ООО
                        &laquo;Альфасад&raquo;)<span style="color: #000000;"><br></span></p>
                    <p>
                    <p>
                        <strong style="box-sizing: border-box; border: 0px; margin: 0px; outline: 0px; padding: 0px; vertical-align: baseline;">
                            <span style="color: #993300;">Реквизиты:<br></span></strong><img src="/storage/red_round.png"
                            width="10"
                            height="10">&nbsp;&nbsp;
                        <span style="color: #000000;">BY 48 PJCB 3012 0544 6810 0000 0933<br></span>
                        <span style="color: #000000;"><img style="color: #444444;"
                                src="/storage/red_round.png"
                                width="10"
                                height="10"><span style="color: #444444;">&nbsp;&nbsp;</span>в ОАО &laquo;Приорбанк&raquo; г.
                            Минск<br></span><img src="/storage/red_round.png"
                            width="10"
                            height="10">&nbsp; код банка PJCBBY2X (текущий, белорусские рубли)<span
                            style="color: #000000;"><br></span>
                    </p>
                    <p><img src="/storage/red_round.png"
                            width="10"
                            height="10">&nbsp; ОКПО 501196345000<br><img src="/storage/red_round.png"
                            width="10"
                            height="10">&nbsp; GLN 4812561900004<br><img src="/storage/red_round.png"
                            width="10"
                            height="10">&nbsp; GLN пункта разгрузки 4812561900011<br><img src="/storage/red_round.png"
                            width="10"
                            height="10">&nbsp; УНП 192987077</p>
                    <p><strong>Наименование EDI-провайдера:</strong><br>ООО &laquo;Современные технологии торговли&raquo;</p>
                    <p><strong>Директор:</strong><br>Лях Виталий Александрович, действующий на основании Устава</p>
                    <p><strong>Юридический адрес:</strong><br>220015, г. Минск, ул. Пономаренко, 41, ком. 206</p>
                    <p><strong>Почтовый адрес:</strong><br>220015, г. Минск, ул. Пономаренко, 41, ком. 206</p>
                    <p><strong>Офис:</strong><br><span style="color: #000000;">Республика Беларусь, г.Минск,&nbsp;</span><span
                            style="box-sizing: border-box; border: 0px; margin: 0px; outline: 0px; padding: 0px; vertical-align: baseline;">ул.
                            Рогачевская, 14<br></span><span style="color: #000000;"><span style="color: #000000;">(Примечание:
                                фактический
                                адрес в Яндекс и Google картах определять как ул. Основателей, 27)</span></span></p>
                    <p><strong><span style="color: #800000;"><a style="color: #800000;"
                                    href="/storage/route_schema_2022_2.pdf"
                                    target="_blank"
                                    rel="noopener noreferrer">Скачать схему проезда</a></span></strong></p>
                    <p><span style="color: #800000;"><img src="/storage/route_schema_2022_2.jpg"
                                alt=""
                                width="800"
                                height="564"></span></p>
                    <p><span style="color: #000000;"><span
                                style="box-sizing: border-box; border: 0px; margin: 0px; outline: 0px; padding: 0px; vertical-align: baseline;">Координаты
                                для навигатора:</span>&nbsp;<span style="color: #800000;"><a
                                    style="box-sizing: border-box; background: 0px 0px; color: #800000; border: 0px; margin: 0px; outline: 0px; padding: 0px; vertical-align: baseline; transition: all 700ms;"
                                    href="https://www.google.by/maps/place/%D0%9E%D0%9E%D0%9E+%D0%90%D0%BB%D1%8C%D1%84%D0%B0%D1%81%D1%82%D0%BE%D0%BA/@53.9444444,27.7311446,674m/data=!3m1!1e3!4m13!1m7!3m6!1s0x0:0x0!2zNTPCsDU2JzQwLjAiTiAyN8KwNDQnMDAuMCJF!3b1!8m2!3d53.9444444!4d27.7333333!3m4!1s0x0:0x70af653367064500!8m2!3d53.944452!4d27.7332526"
                                    target="_blank"
                                    rel="noopener noreferrer">53&deg;56&prime;40&Prime;N,
                                    27&deg;44&prime;E</a>&nbsp;</span>&nbsp;<span
                                style="box-sizing: border-box; border: 0px; margin: 0px; outline: 0px; padding: 0px; vertical-align: baseline;">или</span>&nbsp;<span
                                style="color: #800000;"><a
                                    style="box-sizing: border-box; background: 0px 0px; color: #800000; border: 0px; margin: 0px; outline: 0px; padding: 0px; vertical-align: baseline; transition: all 700ms;"
                                    href="https://www.google.by/maps/place/%D0%9E%D0%9E%D0%9E+%D0%90%D0%BB%D1%8C%D1%84%D0%B0%D1%81%D1%82%D0%BE%D0%BA/@53.9444444,27.7311446,674m/data=!3m1!1e3!4m13!1m7!3m6!1s0x0:0x0!2zNTPCsDU2JzQwLjAiTiAyN8KwNDQnMDAuMCJF!3b1!8m2!3d53.9444444!4d27.7333333!3m4!1s0x0:0x70af653367064500!8m2!3d53.944452!4d27.7332526"
                                    target="_blank"
                                    rel="noopener noreferrer">53.944446, 27.733403</a></span></span></p>
                    <p>Тел: <a href="tel:+375173886288">+375 (17) 388-62-88</a></p>
                    <p>Тел: +375 (29) 122-66-77</p>
                    <p><span style="color: #000000;">Факс: +375 (17) 388-61-88</span></p>
                    <p><span style="color: #000000;">E-mail:&nbsp;<span style="color: #800000;"><a
                                    style="box-sizing: border-box; background: 0px 0px; color: #800000; border: 0px; margin: 0px; outline: 0px; padding: 0px; vertical-align: baseline; transition: all 700ms;"
                                    href="mailto:alfagrad@alfagrad.com">alfagrad@alfagrad.com</a></span></span></p>
                    <p><span style="color: #000000;"><strong
                                style="box-sizing: border-box; border: 0px; margin: 0px; outline: 0px; padding: 0px; vertical-align: baseline;">Отдел
                                оптовых продаж:<br></strong></span>Моб. телефоны:&nbsp;<a href="tel:+375291262626">+375 (29)
                            126-26-26</a>,&nbsp;<a href="tel:+375295638228">+375 (29) 563-82-28</a>,&nbsp;<a
                            href="tel:+375297884896">+375
                            (29) 788-48-96</a></p>
                    <p><span style="color: #000000;"><strong
                                style="box-sizing: border-box; border: 0px; margin: 0px; outline: 0px; padding: 0px; vertical-align: baseline;">Отдел
                                бухгалтерии:<br></strong></span>Моб. телефон:&nbsp;<a href="tel:+375255003335">+375 (25)
                            500-33-35</a></p>
                    <p><span style="color: #000000;"><strong
                                style="box-sizing: border-box; border: 0px; margin: 0px; outline: 0px; padding: 0px; vertical-align: baseline;">Склад:<br></strong></span><span
                            style="color: #000000;">Республика Беларусь, г.Минск,&nbsp;<span
                                style="box-sizing: border-box; border: 0px; margin: 0px; outline: 0px; padding: 0px; vertical-align: baseline;">ул.
                                Рогачевская, 14/14</span></span></p>
                    <p><span style="color: #000000;"><strong
                                style="box-sizing: border-box; border: 0px; margin: 0px; outline: 0px; padding: 0px; vertical-align: baseline;">Отдел
                                по работе с рекламациями:<br></strong></span><span style="color: #000000;">Республика Беларусь,
                            г.Минск,&nbsp;<span
                                style="box-sizing: border-box; border: 0px; margin: 0px; outline: 0px; padding: 0px; vertical-align: baseline;">ул.
                                Рогачевская, 14/14</span></span></p>
                    <p>Тел: <a href="tel:+375333251154">+375 (33) 325-11-54</a>&nbsp;&nbsp;<img style="vertical-align: middle;"
                            src="/storage/pages/June2020/IERiHPtI5LGRytkJZ8Dg.png"
                            width="55"
                            height="20"></p>
                    <p>Тел:&nbsp;<a href="tel:+375291262626">+375 (29) 126-26-26</a> внутренний номер 28</p>
                    <p style="vertical-align: middle;">skype.sklad2@alfastok.by&nbsp;<img style="vertical-align: middle;"
                            src="/storage/pages/June2020/v61zhdEdYm5n1wb96MoD.png"
                            width="20"
                            height="20">
                    </p>
                    <p><span style="color: #000000;"><strong
                                style="box-sizing: border-box; border: 0px; margin: 0px; outline: 0px; padding: 0px; vertical-align: baseline;">Адреса
                                и контактные телефоны сервисных центров можно посмотреть в разделе "<a
                                    href="https://alfastok.by/pages/addresses"
                                    target="_blank"
                                    rel="noopener noreferrer">Адреса СЦ</a>"</strong></span>&nbsp;</p>
                </div>
                <div class="flex flex-col">
                    <span style="color: #000000;">Сервисный чат-бот: подскажет и поможет 24/7</span>
                    <a href="https://t.me/Alefservise_bot"
                        target="_blank"
                        title="lefservice-bot"
                        class="center flex w-fit mb-2 my-0 mx-auto">
                            <img 
                                class="mt-2" 
                                style="width: 150px" 
                                src="{{ asset('/storage/marketing/qr-code-sm-alefservice-bot.jpg') }}" 
                                alt="alefservice-bot">
                    </a>
                    <span style="text-align: center; color: #251c86;"><b>@Alefservise_bot</b></span>
                </div>
            </div>
            <div>
                @if (cookieConsentManager()->accepted())
                @include('includes.maps.private-contacts')
                @else
                <x-profile.cookie-consent-declined-stub path='includes.maps.private-contacts' />
                @endif
            </div>

        </article>

    </div>

</div>
@endsection