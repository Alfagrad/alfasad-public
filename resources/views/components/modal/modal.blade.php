@props(['modal' => 'modal', 'trigger'])

<div class="{{ $modal }} fixed inset-0 z-50 hidden h-screen w-screen"
     data-modal-trigger="{{ $trigger }}">

    <div class="center c-pointer h-full w-full"
         data-modal-wrapper>

        <div {{ $attributes->class('cursor-auto bg-white p-lg-square') }}
             data-modal-content>
            <x-modal.close></x-modal.close>
            {{ $slot }}
        </div>

    </div>

</div>
