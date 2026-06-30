<label class="block">
    <input type="radio"
           {{ $attributes->except(['class']) }}
           {{ $attributes['checked'] ?? false ? 'checked' : '' }}>
    {{ $slot }}
</label>
