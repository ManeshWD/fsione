document.addEventListener('DOMContentLoaded', function () {

	const menuOverlay = document.querySelector('.menu-overlay');
	const openBtn = document.querySelector('.header-menu-toggle');
	const closeBtn = document.querySelector('.menu-close');

	if (!menuOverlay || !openBtn || !closeBtn) return;

	openBtn.addEventListener('click', function () {
		menuOverlay.classList.add('active');
		document.body.classList.add('menu-open');
	});

	closeBtn.addEventListener('click', function () {
		menuOverlay.classList.remove('active');
		document.body.classList.remove('menu-open');
	});

	// Mobile Menu Accordion
	const menuItemsWithChildren = document.querySelectorAll('.menu-item-has-children > a');

	menuItemsWithChildren.forEach(item => {
		item.addEventListener('click', function (e) {
			// Only prevent default on mobile/tablet (overlay menu)
			if (window.innerWidth <= 1024) {
				e.preventDefault();
				const parent = this.parentElement;
				parent.classList.toggle('active');
			}
		});
	});

});

// Scroll Entrance Animations - Performant using Intersection Observer
document.addEventListener('DOMContentLoaded', function () {

	// Select all sections that should animate on scroll
	const animatedSections = document.querySelectorAll('section');

	// Create Intersection Observer with optimized settings
	const observerOptions = {
		root: null,
		rootMargin: '0px 0px -50px 0px', // Trigger 50px before section enters viewport
		threshold: 0.1 // Trigger when 10% of section is visible
	};

	const observer = new IntersectionObserver(function (entries) {
		entries.forEach(entry => {
			if (entry.isIntersecting) {
				entry.target.classList.add('section-visible');
				// Stop observing after animation triggers (performance optimization)
				observer.unobserve(entry.target);
			}
		});
	}, observerOptions);

	// Observe all sections
	animatedSections.forEach(section => {
		section.classList.add('section-animate');
		observer.observe(section);
	});

});
