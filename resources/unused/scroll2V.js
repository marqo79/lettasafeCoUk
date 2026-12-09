document.body.classList.add('js-enabled');

const scroll = document.getElementById('scroll');
const images = scroll ? Array.from(scroll.querySelectorAll('img[id^="tar"]')) : [];
const pauseTime = 2000;
let currentIndex = 0;
let animationTimer = null;
let isHovered = false;

function scrollToImage(img) {
	const containerRect = scroll.getBoundingClientRect();
	const imgRect = img.getBoundingClientRect();
	const start = scroll.scrollLeft;
	const target = start + (imgRect.left - containerRect.left - 40);
	const duration = 500;

	const t0 = performance.now();
	(function step(t) {
		const p = Math.min(1, (t - t0) / duration);
		// easeInOutQuad (podobne do jQuery "swing")
		const eased = p < 0.5 ? 2 * p * p : 1 - Math.pow(-2 * p + 2, 2) / 2;
		scroll.scrollLeft = start + (target - start) * eased;
		if (p < 1) requestAnimationFrame(step);
	})(t0);
}


function highlightImage(img) {
	images.forEach(i => i.classList.remove('tarclicked'));
	img.classList.add('tarclicked');
}

function showDescription(img) {
	const id = img.id;
	const rest = id.split('tar').filter(Boolean)[0];
	const nextDesc = document.getElementById('hdesc' + rest);

	document.querySelectorAll('[id^="hdesc"]').forEach(el => {
		el.classList.remove('active');
	});
	if (nextDesc) nextDesc.classList.add('active');
}

function animateNext() {
	if (currentIndex >= images.length) {
		currentIndex = 0; // reset to beginning
	}
	const img = images[currentIndex];
	highlightImage(img);
	scrollToImage(img);
	showDescription(img);
	currentIndex++;
}

function startAnimation() {
	stopAnimation();
	animationTimer = setInterval(() => {
		animateNext();
	}, pauseTime);
}

function stopAnimation() {
	clearInterval(animationTimer);
}

// Start on load
startAnimation();

// Pause/resume based on hover over #scroll
scroll.addEventListener('mouseenter', () => {
	isHovered = true;
	stopAnimation();
});

scroll.addEventListener('mouseleave', () => {
	isHovered = false;
	startAnimation();
});

// Click on image to jump and show
images.forEach((img, index) => {
	img.addEventListener('click', function () {
		stopAnimation();
		currentIndex = index;
		highlightImage(img);
		scrollToImage(img);
		showDescription(img);

		// Resume only if not hovering
		if (!isHovered) {
			setTimeout(startAnimation, pauseTime);
		}
	});
});

// Scroll Left / Right Buttons
document.getElementById('scrollL').addEventListener('click', () => {
	stopAnimation();
	currentIndex = Math.max(0, currentIndex - 1);
	const img = images[currentIndex];
	highlightImage(img);
	scrollToImage(img);
	showDescription(img);
	if (!isHovered) setTimeout(startAnimation, pauseTime);
});

document.getElementById('scrollR').addEventListener('click', () => {
	stopAnimation();
	currentIndex = Math.min(images.length - 1, currentIndex + 1);
	const img = images[currentIndex];
	highlightImage(img);
	scrollToImage(img);
	showDescription(img);
	if (!isHovered) setTimeout(startAnimation, pauseTime);
});
