@extends('layouts.wide')

@section('content')
    <div class="page grid-area-e">

        <div class="container">

            <div class="cabinet-page">

                @include('profile.menu')

                <h1>Подписки на рассылки</h1>

                @php
                    if (isset($note)) {
                        $disp = 'display';
                    } else {
                        $note = '';
                        $disp = 'none';
                    }
                @endphp

                <div style="color: red; margin: 10px 0 20px; display: {{ $disp }}">{{ $note }}</div>
                    <livewire:subscribes />


            </div>
        </div>
    </div>
@endsection

@section('scripts')
    @parent

    <script type="text/javascript" src="{{ asset('assets/js/new_profile.js') }}"></script>
@endsection
