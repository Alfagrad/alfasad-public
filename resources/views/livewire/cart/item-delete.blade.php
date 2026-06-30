<div @class(['catalogue-item catalogue-center catalogue-double'])>
    <div wire:loading>
        <x-form.preloader></x-form.preloader>
    </div>
    <div wire:loading.remove
         wire:click="delete"
         class="table-small">
        <span
              class="center h-4 w-4 rotate-45 cursor-pointer rounded-full border border-main text-xl text-main hover:opacity-80">+</span>
    </div>
</div>
