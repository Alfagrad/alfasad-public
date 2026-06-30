@policy('segment', user())
    <button id="price-segments-modal-trigger"
            class="modal-trigger color-main hover p-sm">
        {{ profile()->segment_partners->first()?->name ?? 'Текущий' }}
    </button>

    <x-modal.modal trigger="price-segments-modal-trigger"
                   class="h-fit">
        <x-profile.price-segment></x-profile.price-segment>
    </x-modal.modal>

    <script>
        window.addEventListener('partner-segment-selected', e => {
            document.getElementById('price-segments-modal-trigger').innerText = e.detail.name
        });
    </script>
@endpolicy
