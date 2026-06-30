<span
    class="cat_ico js_video_link cursor-pointer relative box-border hover:border border-main h-20 w-20 flex center group"
    title="Смотреть видео о товаре на Youtube" video="{{ $item->video }}">
    <img class="blur-xs" src="{{ $item->images[0]->image->sm }}">
    <img class="transition-all group-hover:grayscale absolute center" src="{{ asset('assets/img/youtube_ico.png') }}">
</span>
