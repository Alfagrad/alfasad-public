<x-catalogue.headers.base>

    <x-item.bulk :cart="$this->cart" :header="true"></x-item.bulk>

    <x-item.image :header="true"></x-item.image>

    <x-item.name :header="true"></x-item.name>

    <x-item.opt_price :header="true"></x-item.opt_price>
    <x-item.cart_price :cart="$this->cart" :header="true"></x-item.cart_price>

    <x-item.count :header="true"></x-item.count>

    <div class="table-small">Вес</div>

    <x-item.cart_total :cart="$this->cart" :header="true"></x-item.cart_total>

    <x-item.availability :header="true"></x-item.availability>

    <x-item.delete :header="true"></x-item.delete>

</x-catalogue.headers.base>
