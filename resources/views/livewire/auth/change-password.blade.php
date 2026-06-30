<div x-data="{ show: false }" class="reset-password">

    <div x-show="!show" x-transition:enter.duration.500ms class="link">
        <div @click="show=true" class="link">Сменить пароль</div>
    </div>

    <form x-show="show" x-cloak x-transition:enter.duration.500ms
        class="w-full space-y-2 border border-stone p-sm-square" wire:submit="update">

        <x-form.password></x-form.password>

        <div class="grid-x-2">
            <x-form.submit></x-form.submit>
            <div @click="show=false" class="btn-soft">Скрыть</div>
        </div>

        <x-text_messages></x-text_messages>

    </form>

</div>
