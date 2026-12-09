document.querySelectorAll('.moreindex').forEach(el => {
	el.addEventListener('click', function () {
		// document.querySelectorAll('.tBodyOrd').forEach(e => e.style.display = 'none');
		document.querySelectorAll('.contentOrd').forEach(e => {
			e.style.order = '7';
			e.style.height = 'auto';
		});
		this.style.display = 'none';
	});
});
