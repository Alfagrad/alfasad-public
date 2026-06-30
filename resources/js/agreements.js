window.addEventListener('agreement-updated', event => {
    document.getElementById('agreements-modal-trigger').innerHTML = event.detail[1].name
});