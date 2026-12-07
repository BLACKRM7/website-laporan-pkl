document.addEventListener('DOMContentLoaded', function () {
    window.scrollTo({ top: 0, behavior: 'smooth' });

    const cards = document.querySelectorAll('.card, .member, .info');

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        cards.forEach((item) => observer.observe(item));
    }

    document.querySelectorAll('[data-slider]').forEach((slider) => {
        const slides = Array.from(slider.querySelectorAll('.slide'));
        const dots = Array.from(slider.querySelectorAll('.dot'));
        const previousButton = slider.querySelector('[data-prev]');
        const nextButton = slider.querySelector('[data-next]');
        let currentIndex = 0;
        let autoplay;

        const showSlide = (index) => {
            currentIndex = (index + slides.length) % slides.length;

            slides.forEach((slide, slideIndex) => {
                slide.classList.toggle('active', slideIndex === currentIndex);
            });

            dots.forEach((dot, dotIndex) => {
                dot.classList.toggle('active', dotIndex === currentIndex);
            });
        };

        const startAutoplay = () => {
            window.clearInterval(autoplay);
            autoplay = window.setInterval(() => showSlide(currentIndex + 1), 4000);
        };

        previousButton?.addEventListener('click', () => {
            showSlide(currentIndex - 1);
            startAutoplay();
        });

        nextButton?.addEventListener('click', () => {
            showSlide(currentIndex + 1);
            startAutoplay();
        });

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                showSlide(index);
                startAutoplay();
            });
        });

        slider.addEventListener('mouseenter', () => window.clearInterval(autoplay));
        slider.addEventListener('mouseleave', startAutoplay);

        showSlide(0);
        startAutoplay();
    });
});
