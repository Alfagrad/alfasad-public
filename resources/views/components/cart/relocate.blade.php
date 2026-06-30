@props(['title', 'carts', 'cartId', 'method', 'action' => ''])

{{-- <div class="relocate-block_ flex-x-2"> --}}

<div class="title">
    {{ $title }}
</div>

<div class="relocate-links-block space-y-1">

    @foreach ($carts as $cart)
        @if ($cart->id !== $cartId)
            <x-cart.action :$action
                           :cart="$cart->id"
                           buttonClass="bg-stone-light">{{ $cart->name }}</x-cart.action>

            {{-- <div wire:click="{{$method}}('{{$cart->id}}')" class="relocate-link">
                    {{ $cart->name }}
                </div> --}}
        @endif
    @endforeach

</div>

{{-- </div> --}}
