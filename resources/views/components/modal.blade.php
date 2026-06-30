@props(['show' => false, 'open' => null, 'openBtn' => null])

<div x-data="{ show: {{ $show ? 'true' : 'false' }} }">

    @if (!empty($open) || !empty($openBtn))
        @if (!empty($open))
            {{ $open }}
        @else
            <div @click="show=true" class="cursor-pointer hover:opacity-80">{{ $openBtn }} </div>
        @endif
    @endif

    <div x-show="show" x-cloak class="fixed left-0 top-0 w-full h-screen z-50 bg-black bg-opacity-70">

        <div class="w-full h-full center">

            <div x-show="show" x-transition @click.away="show=false"
                class="w-11/12 max-w-lg h-auto max-h-[95vh] bg-white relative">

                <div @click="show=false"
                    class="absolute -top-4 -right-10 text-5xl text-white font-semibold cursor-pointer">
                    ×
                </div>

                <div class="center">
                    <img class="w-52 py-4" src="{{ asset('assets/img/logo.jpg') }}" alt="Alfastok logo">
                </div>

                <div class="text-2xl font-semibold text-center py-4 -mx-1 bg-main text-white rounded">
                    {{ $title ?? '' }}
                </div>

                <div class="p-5 box-border overflow-y-auto max-h-[calc(90vh-160px)]">

                    {{ $slot }}

                </div>
            </div>

        </div>
    </div>

</div>
