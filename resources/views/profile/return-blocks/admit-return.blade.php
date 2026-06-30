@extends('layouts.wide')

@section('content')

<div class="page grid-area-e">

    <div class="container">

        <div class="cabinet-page">

            @include('profile.menu')

            <livewire:return-products-select-confirm />
        </div>
    </div>
</div>

@endsection

@if (session('note'))
<x-modal :show="true">
    {!! session('note') !!}
</x-modal>
@endif

@section('scripts')
