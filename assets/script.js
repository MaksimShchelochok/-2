const slides = document.querySelectorAll('.slide');

if (slides.length) {
    const dots = document.querySelectorAll('.dots button');
    const pause = document.querySelector('#pause');
    let current = 0;
    let timer;

    function showSlide(index) {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            slide.hidden = i !== current;
            dots[i].setAttribute('aria-pressed', i === current);
        });
    }

    function play() {
        timer = setInterval(() => showSlide(current + 1), 6500);
        pause.textContent = 'Ⅱ';
        pause.setAttribute('aria-label', 'Остановить показ');
    }

    function stop() {
        clearInterval(timer);
        timer = null;
        pause.textContent = '▶';
        pause.setAttribute('aria-label', 'Продолжить показ');
    }

    function choose(index) {
        showSlide(index);
        if (timer) {
            clearInterval(timer);
            play();
        }
    }

    document.querySelector('#prev').onclick = () => choose(current - 1);
    document.querySelector('#next').onclick = () => choose(current + 1);
    dots.forEach((dot, i) => dot.onclick = () => choose(i));
    pause.onclick = () => timer ? stop() : play();

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) stop();
    else play();
}
