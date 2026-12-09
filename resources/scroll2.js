$(document).ready(function () {
	if(window.__scrollCarouselInitialized) return;
	window.__scrollCarouselInitialized = true; 
	$('body').addClass('js-enabled');
	
	const $scroll = $('#scroll');
	const $images = $scroll.find('img[id^=tar]');
	const pauseTime = 4500;
	let currentIndex = 0;
	let animationTimer = null;
	let restartTimeout = null;
	let isHovered = false;

	function scrollToImage($img) {
		const containerOffset = $scroll.offset().left;
		const imgOffset = $img.offset().left;
		const currentScroll = $scroll.scrollLeft();
		const offset = imgOffset - containerOffset - 40;
		$scroll.stop(true, false).animate({ scrollLeft: currentScroll + offset }, 500);
	}
	
	function highlightImage($img) {
		$images.removeClass('tarclicked');
		$img.addClass('tarclicked');
	}

	function showDescription($img) {
		const id = $img.attr('id');
		const rest = id.split('tar').filter(Boolean)[0];
		const $nextDesc = $('#hdesc' + rest);

		$("[id^=hdesc]").removeClass('active');
		$nextDesc.addClass('active');
	}

	function animateNext() {
		if (currentIndex >= $images.length) currentIndex = 0;
		const $img = $images.eq(currentIndex);
		highlightImage($img);
		scrollToImage($img);
		showDescription($img);
		currentIndex++;
	}

	function startAnimation() {
		stopAnimation();
		animationTimer = setInterval(() => {
			animateNext();
		}, pauseTime);
	}

	function stopAnimation() {
		if(animationTimer) {
			clearInterval(animationTimer);
			animationTimer = null;
		}
		if(restartTimeout) {
			clearTimeout(restartTimeout);
			restartTimeout = null;
		}
	}

	function scheduleRestart() {
		if(isHovered) return;
		if(restartTimeout) clearTimeout(restartTimeout);
		restartTimeout = setTimeout(startAnimation, pauseTime);
	}

	startAnimation();

	$scroll.off('mouseenter mouseleave');

	$scroll.on('mouseenter', () => {
		isHovered = true;
		stopAnimation();
	});

	$scroll.on('mouseleave', () => {
		isHovered = false;
		startAnimation();
	});

	$images.off('click');

	$images.on('click', function () {
		stopAnimation();
		currentIndex = $images.index(this);
		highlightImage($(this));
		scrollToImage($(this));
		showDescription($(this));
		scheduleRestart();
	});

	$('#scrollL').off('click');

	$('#scrollL').on('click', () => {
		stopAnimation();
		currentIndex = Math.max(0, currentIndex - 1);
		const $img = $images.eq(currentIndex);
		highlightImage($img);
		scrollToImage($img);
		showDescription($img);
		scheduleRestart();
	});

	$('#scrollR').off('click');

	$('#scrollR').on('click', () => {
		stopAnimation();
		currentIndex = Math.min($images.length - 1, currentIndex + 1);
		const $img = $images.eq(currentIndex);
		highlightImage($img);
		scrollToImage($img);
		showDescription($img);
		scheduleRestart();
	});
});
