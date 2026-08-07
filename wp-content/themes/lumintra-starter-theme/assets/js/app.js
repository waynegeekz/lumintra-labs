document.addEventListener('click', (event) => {
	const button = event.target.closest('.calendly-booking-button a');

	if (!button) {
		return;
	}

	event.preventDefault();

	if (typeof window.Calendly === 'undefined') {
		console.error('Calendly is not loaded.');
		return;
	}

	window.Calendly.initPopupWidget({
		url: 'https://calendly.com/cwayne-comendador/lumintra-consultation-meeting',
	});
});