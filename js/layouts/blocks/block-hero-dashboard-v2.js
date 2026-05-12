const startModule = (block) => {
    startPersonnelTicker(block);
    startNewsSlider(block);
    setupBoxStretch(block);
};

function setupBoxStretch(block) {
    const dashboard = block.classList.contains('dashboard-v3') ? block : block.querySelector('.dashboard-v3');
    if (!dashboard) return;
    const boxes = dashboard.querySelector('.dashboard-v3__boxes');
    if (!boxes) return;

    const styles = getComputedStyle(dashboard);
    const minBoxHeight = parseFloat(styles.getPropertyValue('--v3-min-box-height')) || 540;
    const bottomGap = parseFloat(styles.getPropertyValue('--v3-bottom-gap')) || 40;
    const stretchMinVw = parseFloat(styles.getPropertyValue('--v3-stretch-min-vw')) || 1200;

    let raf = null;

    function compute() {
        raf = null;
        if (window.innerWidth < stretchMinVw) {
            dashboard.style.removeProperty('--v3-box-height');
            return;
        }
        const rect = boxes.getBoundingClientRect();
        const boxesAbsoluteTop = rect.top + window.scrollY;
        const target = window.innerHeight - boxesAbsoluteTop - bottomGap;
        if (target > minBoxHeight) {
            dashboard.style.setProperty('--v3-box-height', `${Math.round(target)}px`);
        } else {
            dashboard.style.removeProperty('--v3-box-height');
        }
    }

    function schedule() {
        if (raf) return;
        raf = requestAnimationFrame(compute);
    }

    schedule();
    window.addEventListener('resize', schedule);

    const ro = new ResizeObserver(schedule);
    const intro = dashboard.querySelector('.dashboard-v3__intro');
    if (intro) ro.observe(intro);

    return () => {
        window.removeEventListener('resize', schedule);
        ro.disconnect();
        if (raf) cancelAnimationFrame(raf);
        dashboard.style.removeProperty('--v3-box-height');
    };
}

function startPersonnelTicker(block) {
    const boxElement = block.querySelector('.dashboard-v3__box--personnel');
    if (!boxElement) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (reducedMotion.matches) {
        boxElement.classList.add('reduce-motion');
        return false;
    }

    const list = boxElement.querySelector('.personnel-ticker-list');
    const middleContainer = boxElement.querySelector('.personnel-ticker-list-holder');
    if (!list || !middleContainer || list.children.length === 0) return;

    const intervalDuration = 3000;
    const transitionDuration = 600;
    const activeSlotIndex = 4;
    let intervalId = null;
    let isPaused = false;
    let isAnimating = false;
    let pendingTransitionHandler = null;

    function ensureBuffer() {
        const originals = Array.from(list.children);
        if (originals.length === 0) return;
        const minTotal = Math.max(originals.length * 3, 20);
        while (list.children.length < minTotal) {
            originals.forEach(item => {
                if (list.children.length < minTotal) {
                    list.appendChild(item.cloneNode(true));
                }
            });
        }
    }

    function markActive(slotIndex) {
        const items = Array.from(list.children);
        items.forEach((item, i) => {
            item.classList.toggle('active', i === slotIndex);
        });
    }

    function finalizeStep(firstItem) {
        list.style.transition = 'none';
        list.appendChild(firstItem);
        list.style.transform = 'translateY(0)';
        void list.offsetHeight;
        list.style.transition = `transform ${transitionDuration}ms ease-in-out`;
        isAnimating = false;
    }

    function step() {
        if (isPaused || isAnimating) return;
        const firstItem = list.firstElementChild;
        if (!firstItem) return;
        isAnimating = true;
        const stepHeight = firstItem.offsetHeight;

        markActive(activeSlotIndex + 1);

        list.style.transition = `transform ${transitionDuration}ms ease-in-out`;
        list.style.transform = `translateY(-${stepHeight}px)`;

        const handler = (event) => {
            if (event.target !== list || event.propertyName !== 'transform') return;
            list.removeEventListener('transitionend', handler);
            pendingTransitionHandler = null;
            finalizeStep(firstItem);
        };
        pendingTransitionHandler = handler;
        list.addEventListener('transitionend', handler);
    }

    function init() {
        ensureBuffer();
        list.style.transform = 'translateY(0)';
        markActive(activeSlotIndex);
    }

    function startAnimation() {
        if (intervalId) return;
        intervalId = setInterval(step, intervalDuration);
    }

    function stopAnimation() {
        if (intervalId) {
            clearInterval(intervalId);
            intervalId = null;
        }
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                isPaused = false;
                startAnimation();
            } else {
                isPaused = true;
                stopAnimation();
            }
        });
    }, { threshold: 0.1 });

    observer.observe(boxElement);

    init();
    startAnimation();

    return () => {
        stopAnimation();
        observer.disconnect();
        if (pendingTransitionHandler) {
            list.removeEventListener('transitionend', pendingTransitionHandler);
        }
    };
}

function startNewsSlider(block) {
    const newsBox = block.querySelector('.dashboard-v3__box--news[data-news-variant="slider"]');
    if (!newsBox) return;

    const slides = Array.from(newsBox.querySelectorAll('.dashboard-v3__slide'));
    const buttons = Array.from(newsBox.querySelectorAll('.js-news-num'));
    const controls = newsBox.querySelector('.js-news-controls');
    const pagination = newsBox.querySelector('.js-news-pagination');
    const progress = newsBox.querySelector('.js-news-progress');
    const pauseBtn = newsBox.querySelector('.js-news-pause');
    if (slides.length <= 1 || !controls || !pagination || !progress) return;

    const total = slides.length;
    const intervalDuration = 5000;
    let currentIndex = 0;
    let isPaused = false;
    let isInView = true;

    controls.style.setProperty('--news-progress-duration', `${intervalDuration}ms`);

    function positionProgress(index) {
        const num = buttons[index];
        if (!num) return;
        pagination.insertBefore(progress, num.nextSibling);
    }

    function restartProgress() {
        controls.classList.remove('is-running');
        void progress.offsetWidth;
        if (!isPaused && isInView) controls.classList.add('is-running');
    }

    function applySlide(i) {
        slides.forEach(s => s.classList.remove('is-active'));
        buttons.forEach(b => b.classList.remove('is-active'));
        slides[i].classList.add('is-active');
        if (buttons[i]) buttons[i].classList.add('is-active');
        currentIndex = i;
        positionProgress(i);
        restartProgress();
    }

    function show(index) {
        const i = ((index % total) + total) % total;
        if (i === currentIndex && progress.parentNode) return applySlide(i);

        progress.classList.add('is-transitioning');
        controls.classList.remove('is-running');

        setTimeout(() => {
            applySlide(i);
            progress.classList.remove('is-transitioning');
        }, 150);
    }

    function next() { show(currentIndex + 1); }

    progress.addEventListener('animationend', (e) => {
        if (e.animationName !== 'dashboard-v3-news-progress') return;
        if (isPaused || !isInView) return;
        next();
    });

    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            const idx = parseInt(btn.dataset.index, 10);
            if (Number.isNaN(idx)) return;
            show(idx);
        });
    });

    if (pauseBtn) {
        pauseBtn.addEventListener('click', () => {
            isPaused = !isPaused;
            pauseBtn.classList.toggle('is-paused', isPaused);
            pauseBtn.setAttribute('aria-label', isPaused ? 'Reanudar slider' : 'Pausar slider');
            controls.classList.toggle('is-paused', isPaused);
        });
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            isInView = entry.isIntersecting;
            if (isInView && !isPaused) controls.classList.add('is-running');
            else controls.classList.remove('is-running');
        });
    }, { threshold: 0.1 });

    observer.observe(newsBox);

    show(0);
}

export { startModule };
