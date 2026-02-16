// Hero Slider - Swiper.js with optimized animations
document.addEventListener('DOMContentLoaded', function () {
    // ============ HELPERS ============
    
    // Adapt mobile background images for small screens
    function adaptMobileBg() {
        document.querySelectorAll('.slide-bg').forEach(bg => {
            const mobile = bg.dataset.mobileSrc;
            if (window.innerWidth <= 768 && mobile) {
                bg.style.backgroundImage = `url('${mobile}')`;
            } else if (!window.innerWidth <= 768 && bg.dataset.originalSrc) {
                bg.style.backgroundImage = `url('${bg.dataset.originalSrc}')`;
            }
        });
    }
    
    // Store original sources for reference
    document.querySelectorAll('.slide-bg').forEach(bg => {
        const match = bg.style.backgroundImage.match(/url\(['"]?([^'"]+)['"]?\)/);
        if (match) {
            bg.dataset.originalSrc = match[1];
        }
    });
    
    adaptMobileBg();
    window.addEventListener('resize', adaptMobileBg);

    // ============ SWIPER INITIALIZATION ============
    
    const swiperElement = document.querySelector('.hero-swiper');
    if (!swiperElement) return;

    const swiper = new Swiper('.hero-swiper', {
        loop: true,
        speed: 800, // smooth transition duration
        effect: 'slide',
        autoplay: {
            delay: 6000, // 6 seconds per slide
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
            waitForTransition: true,
        },
        parallax: true,
        lazy: {
            loadPrevNext: true,
            loadPrevNextAmount: 2,
        },
        keyboard: { 
            enabled: true, 
            onlyInViewport: true 
        },
        pagination: { 
            el: '.swiper-pagination', 
            clickable: true,
            renderBullet: function (index, className) {
                return '<span class="' + className + '"></span>';
            }
        },
        navigation: { 
            nextEl: '.swiper-button-next', 
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            0: { 
                slidesPerView: 1, 
                spaceBetween: 0 
            },
            768: { 
                slidesPerView: 1, 
                spaceBetween: 0 
            },
            1024: { 
                slidesPerView: 1, 
                spaceBetween: 0 
            }
        },
        on: {
            init: function () { 
                resetAnimations();
                runEntryAnimations(this.slides[this.activeIndex]); 
            },
            slideChangeTransitionStart: function () { 
                runExitAnimations(); 
            },
            slideChangeTransitionEnd: function () { 
                resetAnimations();
                runEntryAnimations(this.slides[this.activeIndex]); 
            },
            transitionEnd: function() {
                // Ensure animations are complete
            }
        }
    });

    // ============ ANIMATION FUNCTIONS ============
    
    // Reset all animations to initial state
    function resetAnimations() {
        const allElements = document.querySelectorAll('[data-animate="stagger-up"]');
        allElements.forEach((el) => {
            el.style.animation = 'none';
            el.offsetHeight; // Trigger reflow to reset animation
            el.style.animation = '';
        });
    }

    // Enter animations (staggered)
    function runEntryAnimations(slideEl) {
        if (!slideEl) return;
        
        const elems = slideEl.querySelectorAll('[data-animate="stagger-up"]');
        elems.forEach((el, idx) => {
            // Remove any existing animation
            el.style.animation = 'none';
            el.offsetHeight; // Trigger reflow
            
            // Calculate delay based on data attribute or index
            const baseDelay = parseInt(el.dataset.delay) || 0;
            const delay = (idx * 150) + baseDelay;
            
            // Apply animation
            el.style.animation = `slideContentIn 0.7s cubic-bezier(0.34, 1.56, 0.64, 1) ${delay}ms forwards`;
        });
    }

    // Exit animations
    function runExitAnimations() {
        const allElements = document.querySelectorAll('[data-animate="stagger-up"]');
        allElements.forEach((el) => {
            el.style.animation = 'none';
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
        });
    }

    // ============ PARALLAX EFFECT ============
    
    function updateParallax() {
        document.querySelectorAll('.slide-bg').forEach(bg => {
            const parallaxStrength = Number(bg.dataset.parallax) || 12;
            const rect = bg.closest('.swiper-slide').getBoundingClientRect();
            
            // Calculate parallax based on slide position
            const viewportCenter = window.innerHeight / 2;
            const slideCenter = rect.top + rect.height / 2;
            const offset = slideCenter - viewportCenter;
            
            // Apply subtle parallax transform
            const move = offset * (parallaxStrength / 200);
            bg.style.transform = `translate3d(0, ${move}px, 0)`;
        });
    }
    
    window.addEventListener('scroll', updateParallax);
    window.addEventListener('resize', updateParallax);
    updateParallax();

    // ============ ACCESSIBILITY ============
    
    // Pause autoplay when user focuses on slide
    document.querySelectorAll('.hero-swiper .swiper-slide').forEach(sl => {
        sl.addEventListener('focusin', () => {
            swiper.autoplay.stop();
        });
        sl.addEventListener('focusout', () => {
            swiper.autoplay.start();
        });
    });
    
    // Pause on hover
    swiperElement.addEventListener('mouseenter', () => {
        swiper.autoplay.stop();
    });
    swiperElement.addEventListener('mouseleave', () => {
        swiper.autoplay.start();
    });
    
    // Mobile touch pause
    swiperElement.addEventListener('touchstart', () => {
        swiper.autoplay.stop();
    });
    swiperElement.addEventListener('touchend', () => {
        // Resume after a short delay on touch end
        setTimeout(() => swiper.autoplay.start(), 500);
    });
});
