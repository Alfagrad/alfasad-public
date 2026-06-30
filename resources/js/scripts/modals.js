import Modal from "../plugins/Modal";

const modal = new Modal()

const modalCategories = new Modal({
    selector: '.modal-categories',
    options: {
        events: [
            () => document.querySelectorAll('.categories a').forEach(link => link.addEventListener('click', () => modalCategories.close()))
        ]
    }
})

