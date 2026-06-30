 <div id="addresses">
     @foreach ($addresses as $address)
         @if (empty($address))
             @continue
         @endif

         <div class="input-element">
             <label>
                 <input type="radio"
                        name="address"
                        value="{{ $address }}"
                        class="rememberable"
                        required>
                 {{ $address }}
             </label>
         </div>
     @endforeach
 </div>
