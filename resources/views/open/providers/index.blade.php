@extends('layouts.open')

@section('content')
    <main class="providers">
       <div class="providers__header">
           <h1 class="providers__header-title">РАЗВИВАЙТЕСЬ ВМЕСТЕ С НАМИ</h1>
           <div class="providers__header-link">
                <div class="providers__header-link-wrapper">
                    <img class="providers__header-link-img" src="{{ asset('/assets/new/icons/providers-finger-up.png') }}" alt="up">
                    <p class="providers__header-link-text">ВСЕ ДЛЯ ДАЧИ, СТРОЙКИ,САДА-НИКУДА ХОДИТЬ НЕ НАДО!</p>
                    <a class="providers__header-link-button" href="{{ route('providers.create') }}" title="Стать поставщиком">Стать поставщиком&nbsp;<span>→</span></a>
                </div>
           </div>
       </div>
       <div class="providers__description">
           <div class="providers__description-wrapper">
                <div class="providers__description-row">
                    <div class="providers__description-item">
                         <h4 class="providers__description-item-title bright">РАБОТАЙТЕ С НАМИ И ПОЛУЧАЙТЕ СВОИ ДЕНЬГИ ВОВРЕМЯ</h4>
                         <p class="providers__description-item-text bright">Мы понимаем, как важно для поставщиков получать оплату за свой товар в срок, поэтому мы всегда выплачиваем деньги вовремя и в оговоренные сроки. Это позволяет нашим партнерам не беспокоиться о финансовых вопросах и сосредоточиться на развитии своего бизнеса.</p>
                    </div>
                    <div class="providers__description-item">
                         <h4 class="providers__description-item-title">ОБСЛУЖИВАНИЕ И РЕМОНТ - ЭТО НАША ЗАДАЧА</h4>
                         <p class="providers__description-item-text">Мы не только поставляем товары, но и обеспечиваем их гарантийное и послегарантийное обслуживание. Более 40 сервисных центров готовы помочь в случае необходимости, что повышает уровень доверия к нашим товарам и удобство для наших партнеров.</p>
                    </div>
                </div>
                <div class="providers__description-row">
                    <div class="providers__description-item">
                         <h4 class="providers__description-item-title bright">РАЗВИВАЙТЕ СВОЙ БИЗНЕС ВМЕСТЕ С НАМИ!</h4>
                         <p class="providers__description-item-text bright">Мы готовы предложить нашим партнерам совместные маркетинговые активности, которые помогут продвинуть их продукцию на рынке. Кроме того, мы имеем большой опыт и компетенции в области продажи маркетинга, которые мы готовы поделиться со своими партнерами. Сотрудничество с нами открывает новые возможности для роста и развития бизнеса.</p>
                    </div>
                    <div class="providers__description-item">
                         <h4 class="providers__description-item-title">ПРИСОЕДИНЯЙТЕСЬ К НАШЕЙ БОЛЬШОЙ СЕМЬЕ</h4>
                         <p class="providers__description-item-text">Мы имеем широкую сеть более 1500 дилеров, которая охватывает миллионы клиентов по всей Беларуси. Сотрудничество с нами позволит поставщикам расширить свой рынок сбыта и получить доступ к новым клиентам.</p>
                    </div>
                </div>
           </div>
       </div>
       <div class="providers__statistic">
            <div class="providers__statistic-wrapper">
                <h2 class="providers__statistic-title">О НАС В ЦИФРАХ</h2>
                <div class="providers__statistic-items">
                    <div class="providers__statistic-items-row">
                        <div class="providers__statistic-item">
                            <div class="providers__statistic-item-number">115+</div>
                            <p class="providers__statistic-item-text">Поставщиков и з китая россии и европы</p>
                        </div>
    
                        <div class="providers__statistic-item">
                            <div class="providers__statistic-item-number">20000+</div>
                            <p class="providers__statistic-item-text">Наименований на складе</p>
                        </div>
                    </div>
                    <div class="providers__statistic-items-row">
                        <div class="providers__statistic-item">
                            <div class="providers__statistic-item-number">40+</div>
                            <p class="providers__statistic-item-text">Сервисных центров по всей стране</p>
                        </div>

                        <div class="providers__statistic-item">
                            <div class="providers__statistic-item-number">1500+</div>
                            <p class="providers__statistic-item-text">Дилеров постоянная клиентская база</p>
                        </div>
                    </div>
                    <div class="providers__statistic-items-row">
                        <div class="providers__statistic-item">
                            <div class="providers__statistic-item-number">150+</div>
                            <p class="providers__statistic-item-text">Населенных пунктов с доставкой товара по территории РБ</p>
                        </div>

                        <div class="providers__statistic-item">
                            <div class="providers__statistic-item-number">100+</div>
                            <p class="providers__statistic-item-text">Сотрудников</p>
                        </div>
                    </div>
                </div>
            </div>
       </div>
       <div class="providers__offer">
            <div class="providers__offer-wrapper">
                <div class="providers__offer-row">
                    <h5 class="providers__offer-row-subtitle">СОТРУДНИЧАЯ С НАМИ, ПОСТАВЩИКИ ОБЕСПЕЧИВАЮТ СЕБЕ ПОСТОЯННОЕ РАЗВИТИЕ И РОСТ КОЛИЧЕСТВА ОТГРУЗОК</h5>
                    <div class="providers__offer-row-item">
                        <h4 class="providers__offer-row-title">МЫ ПРЕДЛАГАЕМ</h4>
                        <ul class="providers__offer-row-list">
                            <li class="providers__offer-row-list-item">Представление ваших брендов в разных точках сбыта (offline и online)</li>
                            <li class="providers__offer-row-list-item">Продвижение ваших брендов в РБ</li>
                            <li class="providers__offer-row-list-item">Хранение закупленного товара на собственном складе</li>
                            <li class="providers__offer-row-list-item">Доставка заказов во все регионы Беларуси за счет   налаженной логистики</li>
                            <li class="providers__offer-row-list-item">Расширение ассортимента и вывод новых категорий, чтобы закрыть все потребности нашего рынка</li>
                        </ul>
                    </div>
                </div>
                <div class="providers__offer-row">
                    <div class="providers__offer-row-item">
                        <h4 class="providers__offer-row-title bright">ВЫ ПОЛУЧАЕТЕ</h4>
                        <ul class="providers__offer-row-list">
                            <li class="providers__offer-row-list-item bright">Надёжного партнёра (более 20 лет на рынке)</li>
                            <li class="providers__offer-row-list-item bright">Работу с личными менеджерами по ассортименту и по поставкам</li>
                            <li class="providers__offer-row-list-item bright">Платёжеспособного партнёра (у нас высокий рейтинг Sinosure и это один из наших принципов: за поставленное мы всегда платим вовремя и в полном объёме)</li>
                            <li class="providers__offer-row-list-item bright">Эксперта в своей области (мы всегда знаем что хочет наш клиент и поставляем именно то, что он хочет)</li>
                            <li class="providers__offer-row-list-item bright">Крупного партнёра на рынке Беларуси</li>
                            <li class="providers__offer-row-list-item bright">Одну из лучших товаропроводящих сетей (лучшая логистика, управление товарными запасами, поставки In-time и тд.)</li>
                            <li class="providers__offer-row-list-item bright">Обратную связь по качеству и характеристикам нашим поставщикам и сервисное сопровождение конечных потребителей</li>
                            <li class="providers__offer-row-list-item bright">Возможности. Вы можете быть уверены, что со временем наше сотрудничество будет расширяться как по ассортименту, так и по объему</li>
                        </ul>
                    </div>
                </div>
            </div>
       </div>
       <div class="providers__assortment">
            <div class="providers__assortment-wrapper">
                <h4 class="providers__assortment-title">НАШИ КЛИЕНТЫ ЖДУТ ВАШИ ТОВАРЫ</h4>
                <div class="providers__assortment-slider swiper">
                    <div class="providers__assortment-items swiper-wrapper">
                        <div class="providers__assortment-items-row swiper-slide">
                            <div class="providers__assortment-item">
                                <img src="{{ asset('assets/new/img/providers-slider/providers-assortment-1.jpg') }}" alt="slide">
                                <a href="{{ route('catalogue.index', 2202) }}" target="_blank">
                                    <p class="providers__assortment-item-title">
                                        <span>ПНЕВМООБОРУДОВАНИЕ</span>
                                    </p>
                                </a>
                            </div>
                            <div class="providers__assortment-item">
                                <img src="{{ asset('assets/new/img/providers-slider/providers-assortment-2.jpg') }}" alt="slide">
                                <a href="{{ route('catalogue.index', 7024) }}" target="_blank">
                                    <p class="providers__assortment-item-title">
                                        <span>СТРОИТЕЛЬНОЕ ОБОРУДОВАНИЕ</span>
                                    </p>
                                </a>
                            </div>
                        </div>
                        <div class="providers__assortment-items-row swiper-slide">
                            <div class="providers__assortment-item">
                                <img src="{{ asset('assets/new/img/providers-slider/providers-assortment-3.jpg') }}" alt="slide">
                                <a href="{{ route('catalogue.index', 4667) }}" target="_blank">
                                    <p class="providers__assortment-item-title">
                                        <span>СВАРОЧНОЕ ОБОРУДОВАНИЕ</span>
                                    </p>
                                </a>
                            </div>
                            <div class="providers__assortment-item">
                                <img src="{{ asset('assets/new/img/providers-slider/providers-assortment-4.jpg') }}" alt="slide">
                                <a href="{{ route('catalogue.index', 6032) }}" target="_blank">
                                    <p class="providers__assortment-item-title">
                                        <span>ЭЛЕКТРОИНСТРУМЕНТ</span>
                                    </p>
                                </a>
                            </div>
                        </div>
                        <div class="providers__assortment-items-row swiper-slide">
                            <div class="providers__assortment-item">
                                <img src="{{ asset('assets/new/img/providers-slider/providers-assortment-5.jpg') }}" alt="slide">
                                <a href="{{ route('catalogue.index', 4585) }}" target="_blank">
                                    <p class="providers__assortment-item-title">
                                        <span>САДОВАЯ ТЕХНИКА</span>
                                    </p>
                                </a>
                            </div>
                            <div class="providers__assortment-item">
                                <img src="{{ asset('assets/new/img/providers-slider/providers-assortment-6.jpg') }}" alt="slide">
                                 <a href="{{ route('catalogue.index', 31191) }}" target="_blank">
                                     <p class="providers__assortment-item-title">
                                         <span>ТОВАРЫ&nbsp;ДЛЯ&nbsp;СЕЛЬСКОГО ХОЗЯЙСТВА</span>
                                     </p>
                                 </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
       </div>
    </main>
@endsection

@vite(['resources/js/providers_page_swiper_slider.js'])