@extends('layouts.wide')

@section('content')
    <div class="page grid-area-e">

        <div class="container">

            <div class="cabinet-page">

                @include('profile.menu', ['debtMobileCanView' => $debtMobileCanView])

                <div class="info-block mt-8 grid-x-1 sm:grid-x-2">

                    <x-form.group class='h-full'>

                        <div class="text-line">
                            <strong>Имя:</strong>
                            {{ $profile->name }}
                        </div>
                        <div class="text-line">
                            <strong>Email:</strong>
                            {{ $profile->email }}
                        </div>
                        <div class="text-line">
                            <strong>Компания:</strong>
                            {{ $profile->company_name }}
                        </div>
                        <div class="text-line">
                            <strong>УНП:</strong>
                            {{ $profile->unp }}
                        </div>
                        <div class="text-line">
                            <strong>Телефон(ы):</strong>
                            {{ $profile->phone }}@if ($profile->phone_mob)
                                {{ ', ' . $profile->phone_mob }}
                            @endif
                        </div>

                        @if (isset($profile->partner) && $profile->partner->address)
                            <div class="text-line">
                                <strong>Адрес пункта продажи:</strong>
                                {{ $profile->partner->address }}
                            </div>
                        @endif

                        @if (isset($profile->partner) && $profile->partner->warehouse)
                            <div class="text-line">
                                <strong>Адрес склада:</strong>
                                {{ $profile->partner->warehouse }}
                            </div>
                        @endif

                        <livewire:auth.change_password />

                        <x-form.group title="Cookie соглашение">
                            <div id="cookie_consent_profile"
                                 class="transition-opacity duration-300">
                                <x-profile.cookie-consent class='space-y-2' />
                            </div>
                        </x-form.group>

                    </x-form.group>

                    @if (app('isClient'))
                        <x-form.group class='h-full'>
                            <x-profile.sale></x-profile.sale>

                            <x-profile.debt breakpoint='sm' :debt-mobile-can-view="$debtMobileCanView"></x-profile.debt>

                            @foreach ($profile->debts as $debt)
                                @php
                                    $now = Carbon\Carbon::now();
                                    $pay_date = Carbon\Carbon::parse($debt->pay_date);
                                    $days = $pay_date->diffInDays($now, false);
                                @endphp

                                <div class="debt-line">
                                    Реализация от
                                    {{ Carbon\Carbon::parse($debt->realization_date)->format('d.m.Y') }}
                                    на сумму
                                    {{ number_format($debt->realization_sum, 2, '.', ' ') }} руб.
                                    Срок оплаты
                                    {{ $pay_date->format('d.m.Y') }}.
                                    @if ($days > 0)
                                        <span>Просрочка {{ $days }} дн.
                                    @endif
                                    Долг
                                    {{ number_format($debt->sum, 2, '.', ' ') }} руб
                                    @if ($days > 0)
                                        </span>
                                    @endif
                                </div>
                            @endforeach
                        </x-form.group>
                        <x-profile.price-settings class="col-span-1 sm:col-span-2" />
                    @endif

                    <div class='h-full'>
                        <livewire:agreements />
                    </div>

                    <x-profile.price-segment></x-profile.price-segment>

                </div>

            </div>

        </div>

    </div>
@endsection

@section('scripts')
    @parent
@endsection
