document.addEventListener("DOMContentLoaded", function () {
    const slider = document.querySelector('.slider');
    const slides = document.querySelectorAll('.slide');
    const prevButton = document.querySelector('.nav-button.left');
    const nextButton = document.querySelector('.nav-button.right');
    let currentIndex = 0;

    function showSlide(index) {
        if (index < 0) {
            index = slides.length - 1;
        } else if (index >= slides.length) {
            index = 0;
        }
        slider.style.transform = `translateX(-${index * 1200}px)`;
        currentIndex = index;
    }

    function autoSlide() {
        showSlide(currentIndex + 1);
    }

    const slideInterval = setInterval(autoSlide, 5000);

    prevButton.addEventListener('click', () => {
        showSlide(currentIndex - 1);
    });

    slider.addEventListener('mouseenter', () => {
        clearInterval(slideInterval);
    });

    slider.addEventListener('mouseleave', () => {
        setInterval(autoSlide, 5000);
    });

    nextButton.addEventListener('click', () => {
        showSlide(currentIndex + 1);
    });
});
