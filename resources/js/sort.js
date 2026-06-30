import axios from "axios";
import ItemsSortedEvent from "./events/ItemsSortedEvent";
import preloader from "./imports/preloader";
import queryString from "./imports/queryString";

const request = e => {
    const requestAxios = axios.create()
    const params = queryString.merge(e.detail)
    const url = queryString.url(params)
    const items = document.getElementById('items')
    const loader = preloader()
    const trigger = document.querySelector('.catalog-lines-section_item-sort-block')
    trigger.appendChild(loader)

    const fadeOut = new Promise(resolve => {
        items.style.transition = 'opacity 0.3s';
        items.style.opacity = 0;
        items.addEventListener('transitionend', function handler() {
            items.removeEventListener('transitionend', handler);
            resolve();
        });
    });

    const loadData = requestAxios.get(url);

    Promise.all([fadeOut, loadData]).then(([_, response]) => {
        items.innerHTML = response.data;
        items.style.opacity = 1;
        trigger.removeChild(loader)
        queryString.replace(url)
    });

}

window.addEventListener(ItemsSortedEvent.name, request);
