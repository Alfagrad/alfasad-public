@foreach ($deliveries as $delivery)
    <div class="input-element">
        <label>
            <input type="radio"
                   value="{{ $delivery->id }}"
                   name="delivery_id"
                   class="rememberable"
                   required>
            {{ $delivery->text }}
        </label>
    </div>
@endforeach
