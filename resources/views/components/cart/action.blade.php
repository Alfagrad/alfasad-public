@props(['cart' => null, 'buttonClass' => ''])

<form {{ $attributes }}
      method="POST">
    @csrf
    @if ($cart)
        <input type="hidden"
               name='cart'
               value="{{ $cart }}">
    @endif
    <button @class(array_merge((array) $buttonClass, [
            'relocate-link hover-opacity w-full text-left p-sm',
        ]))
            type="submit">{{ $slot }}</button>
</form>
