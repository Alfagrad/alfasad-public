@if ($flashWindows->isNotEmpty())
    @foreach($flashWindows as $flashWindow)
        @if ($flashWindow->type ?? '')
            <div id="flash-window-{{ $flashWindow->id }}"
                 class="flash-class hidden opacity-0 fixed top-5 right-5 bg-white text-black p-4 border-l-8 border-main shadow-xl w-80 z-50 transition-opacity duration-300 transform transition-transform"
                 style="box-shadow: 5px 10px 50px rgba(0, 0, 0, 0.3), -5px 0 10px rgba(0, 0, 0, 0.1);"
                 data-id="{{ $flashWindow->id }}"
                 data-is-timer="{{ $flashWindow->is_timer ? '1' : '0' }}"
                 @if ($flashWindow->is_timer)
                     data-time-left="{{ $flashWindow->time_left }}"
                @endif>

                <div class="relative">
                    <p class="text-lg font-semibold pr-10" style="line-height: 1.2rem">{{ $flashWindow->title }}</p>

                    <button onclick="closeFlashWindow({{ $flashWindow->id }})"
                            class="absolute top-0 right-0 text-main text-2xl font-bold p-2" style="top:-25px;right: -17px;">
                        &times;
                    </button>
                </div>

                <p class="text-sm mt-2">{!! $flashWindow->content !!}</p>
                @if ($flashWindow->is_timer)
                    <p id="countdown-{{ $flashWindow->id }}" class="text-sm mt-2 text-gray-300"></p>
                @endif
            </div>
        @endif
    @endforeach
@endif
@vite('resources/js/flash-window.js')
