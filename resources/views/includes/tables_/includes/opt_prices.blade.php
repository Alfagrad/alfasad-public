@section('opt_prices')

    <div class="table-middle catalog-lines-section_catalog-name-price hidden break-words {{ $opt_style == 'block' ? 'md:block' : '' }} js-opt-head"
        style="display: {{ $opt_style }};">
        Цена BYN с НДС
    </div>

    <div class="table-middle catalog-lines-section_catalog-name-percent hidden break-words  {{ $purcent_style == 'block' ? 'md:block' : '' }} js-purcent-head"
        style="display: {{ $purcent_style }};">
        Наценка дилера, %
    </div>

    <div class="table-middle catalog-lines-section_catalog-name-mr hidden break-words  {{ $mr_style == 'block' ? 'md:block' : '' }} js-mr-head"
        style="display: {{ $mr_style }};">
        МРЦ BYN
    </div>

@overwrite
