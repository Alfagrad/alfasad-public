<div {{ $attributes->merge(['class' => 'w-full']) }}>

    <label class="dropdown-trigger block lg:hidden">
        <input type="checkbox" class="hidden">
        {{ $trigger }}
    </label>

    <div class="dropdown-block hidden bg-white lg:flex w-full {{ $dropdownClass ?? '' }}">

        {{ $slot }}

    </div>

</div>
