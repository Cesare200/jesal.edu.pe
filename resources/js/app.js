const menu = document.querySelector('[data-mobile-menu]');
const menuTriggers = document.querySelectorAll('[data-menu-trigger]');

const setMenuOpen = (isOpen) => {
    if (!menu) {
        return;
    }

    menu.classList.toggle('hidden', !isOpen);
    menuTriggers.forEach((trigger) => {
        trigger.setAttribute('aria-expanded', String(isOpen));
    });
};

menuTriggers.forEach((trigger) => {
    trigger.addEventListener('click', () => {
        setMenuOpen(menu?.classList.contains('hidden') ?? true);
    });
});

menu?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => setMenuOpen(false));
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        setMenuOpen(false);
    }
});

document.querySelectorAll('[data-hero-carousel]').forEach((carousel) => {
    const slides = Array.from(carousel.querySelectorAll('[data-carousel-slide]'));
    const controls = carousel.querySelector('[data-carousel-controls]');
    const indicators = Array.from(carousel.querySelectorAll('[data-carousel-indicator]'));

    if (slides.length < 2 || !controls) {
        return;
    }

    controls.hidden = false;

    let activeIndex = 0;
    let isHovered = false;
    let hasFocus = false;
    let timer;

    const showSlide = (index) => {
        activeIndex = (index + slides.length) % slides.length;

        slides.forEach((slide, slideIndex) => {
            const isActive = slideIndex === activeIndex;

            slide.hidden = !isActive;
            slide.setAttribute('aria-hidden', String(!isActive));
        });

        indicators.forEach((indicator, indicatorIndex) => {
            const isActive = indicatorIndex === activeIndex;

            indicator.dataset.active = String(isActive);
            indicator.setAttribute('aria-pressed', String(isActive));
        });
    };

    const startAutoplay = () => {
        window.clearInterval(timer);

        if (
            window.matchMedia('(prefers-reduced-motion: reduce)').matches
            || isHovered
            || hasFocus
            || document.hidden
        ) {
            return;
        }

        timer = window.setInterval(() => showSlide(activeIndex + 1), 6500);
    };

    carousel.querySelector('[data-carousel-previous]')?.addEventListener('click', () => {
        showSlide(activeIndex - 1);
        startAutoplay();
    });

    carousel.querySelector('[data-carousel-next]')?.addEventListener('click', () => {
        showSlide(activeIndex + 1);
        startAutoplay();
    });

    indicators.forEach((indicator) => {
        indicator.addEventListener('click', () => {
            showSlide(Number(indicator.dataset.carouselIndicator));
            startAutoplay();
        });
    });

    carousel.addEventListener('mouseenter', () => {
        isHovered = true;
        startAutoplay();
    });

    carousel.addEventListener('mouseleave', () => {
        isHovered = false;
        startAutoplay();
    });

    carousel.addEventListener('focusin', () => {
        hasFocus = true;
        startAutoplay();
    });

    carousel.addEventListener('focusout', (event) => {
        if (!carousel.contains(event.relatedTarget)) {
            hasFocus = false;
            startAutoplay();
        }
    });

    document.addEventListener('visibilitychange', startAutoplay);

    showSlide(0);
    startAutoplay();
});
