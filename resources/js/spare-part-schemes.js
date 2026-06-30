function applyZoom(selector, scale = 1) {
	if ($(window).width() <= 1260) return;

	const $img = $(selector + ' img');
	const options = {
		width: 450,
		height: 450,
		border: '3px solid #870020',
		scale: scale
	}

	$img.blowup('destroy');
	$img.blowup(options);
}

document.addEventListener('livewire:init', () => {

    Livewire.on('spares-loaded', () => {
		setTimeout(() => {
			applyZoom('.js-big-pic-scheme.active', 2);
		}, 50);
    });

	document.addEventListener('click', function (event) {
		if (event.target.classList.contains('spare-tab-element')) {

			const tabs = document.querySelectorAll('.js-big-pic-scheme');

			if(tabs.length === 2) {				
				tabs.forEach(tab => {
					if(tab.classList.contains('active')) {
						tab.classList.remove('active');
					} else {
						tab.classList.add('active');
					}
				})
			}

			applyZoom('.js-big-pic-scheme.active', 2);
		}
	});

});
