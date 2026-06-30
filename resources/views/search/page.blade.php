<x-catalogue.items :$items
                   :$category />

<x-load_more :href="$items->nextPageUrl()" />
