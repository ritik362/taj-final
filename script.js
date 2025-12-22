 let index = 0;
    const slider = document.getElementById('slider');
    const totalCards = document.querySelectorAll('.card').length;

    function showSlide() {
        const offset = -index * 100;
        slider.style.transform = `translateX(${offset}%)`;
    }

    function nextSlide() {
        index = (index + 1) % totalCards;
        showSlide();
    }

    function prevSlide() {
        index = (index - 1 + totalCards) % totalCards;
        showSlide();
    }