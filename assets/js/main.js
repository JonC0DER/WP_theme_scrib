document.addEventListener('DOMContentLoaded', () => {
    const carousel = document.querySelector('.services-carousel');

    if (!carousel) return;

    const cards = Array.from(carousel.querySelectorAll('.service-card'));
    if (cards.length <= 1) return;

    let currentIndex = 0;

    const track = document.createElement('div');
    track.className = 'services-carousel-track';

    cards.forEach(card => {
        const slide = document.createElement('div');
        slide.className = 'services-carousel-slide';
        slide.appendChild(card);
        track.appendChild(slide);
    });

    carousel.innerHTML = '';
    carousel.appendChild(track);

    const controls = document.createElement('div');
    controls.className = 'services-carousel-controls';

    const prevBtn = document.createElement('button');
    prevBtn.className = 'services-carousel-btn services-carousel-btn--prev';
    prevBtn.type = 'button';
    prevBtn.setAttribute('aria-label', 'Service précédent');
    prevBtn.textContent = '←';

    const nextBtn = document.createElement('button');
    nextBtn.className = 'services-carousel-btn services-carousel-btn--next';
    nextBtn.type = 'button';
    nextBtn.setAttribute('aria-label', 'Service suivant');
    nextBtn.textContent = '→';

    controls.appendChild(prevBtn);
    controls.appendChild(nextBtn);
    carousel.parentNode.insertBefore(controls, carousel.nextSibling);

    const getSlidesPerView = () => {
        if (window.innerWidth < 768) return 1;
        return 2;
    };

    const updateCarousel = () => {
        const slidesPerView = getSlidesPerView();
        const maxIndex = Math.max(0, cards.length - slidesPerView);

        if (currentIndex > maxIndex) {
            currentIndex = maxIndex;
        }

        if (currentIndex < 0) {
            currentIndex = 0;
        }

        const offset = (100 / slidesPerView) * currentIndex;
        track.style.transform = `translateX(-${offset}%)`;

        prevBtn.disabled = currentIndex === 0;
        nextBtn.disabled = currentIndex >= maxIndex;
    };

    prevBtn.addEventListener('click', () => {
        if (currentIndex > 0) {
            currentIndex -= 1;
            updateCarousel();
        }
    });

    nextBtn.addEventListener('click', () => {
        const maxIndex = Math.max(0, cards.length - getSlidesPerView());
        if (currentIndex < maxIndex) {
            currentIndex += 1;
            updateCarousel();
        }
    });

    let resizeTimer;

    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            updateCarousel();
        }, 100);
    });

    updateCarousel();
});