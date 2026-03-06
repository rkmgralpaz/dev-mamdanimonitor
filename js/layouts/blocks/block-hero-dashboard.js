import { startGlobalTooltip } from '../../globals.js?v=015';
const startModule = (block) => {
    startPolices(block);
    startDotGrid(block);
    startMarquee(block);
    startStatements(block);
    startGlobalTooltip();

    const touchDevice = isTouchDevice();

    block.querySelectorAll('.dashboard__box').forEach(el => {
        if (touchDevice) {
            el.classList.add('dashboard__box--touch');
        }
        const btn = el.querySelector('.dashboard__box-cta-btn');
        el.addEventListener('click', e => {
            hideGlobalTooltip();
            const href = btn.getAttribute('href');
            const target = btn.getAttribute('target');
            if (target == '_blank') {
                window.open(href, '_blank');
            } else {
                window.location = href;
            }
        });
        btn.addEventListener('click', e => {
            e.preventDefault();
        });
    });

    if (touchDevice) {
        block.querySelectorAll('.click-areas__area').forEach(el => {
            el.style.display = 'none';
        });
    }
}
const isTouchDevice = () => {
    const ua = navigator.userAgent;
    const platform = navigator.platform;
    const maxTouchPoints = navigator.maxTouchPoints || 0;
    const isIphone = /iPhone/.test(ua);
    const isIpad =
        /iPad/.test(ua) ||
        (platform === 'MacIntel' && maxTouchPoints > 1);
    const isAndroid = /Android/.test(ua);
    const isIOS = isIphone || isIpad;
    return isIOS || isAndroid;
}
const startStatements = (block) => {
    let intervalTime = parseInt(window.getComputedStyle(block.querySelector('.dashboard__box--statements')).getPropertyValue('--slider-interval-duration'));
    if (intervalTime < 50) {
        intervalTime = intervalTime * 1000;
    }
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const slides = block.querySelectorAll('.dashboard__statements-slide');
    const quoteIcon = block.querySelector('.dashboard__statements-icon');
    const pauseBtn = block.querySelector('.dashboard__statements-pause-btn');
    let timeout;
    let paused = false;
    let n = 0;
    function changeSlide() {
        n++;
        if (n >= slides.length) {
            n = 0;
        }
        slides.forEach(el => {
            el.classList.remove('dashboard__statements-slide--visible', 'dashboard__statements-slide--fade-in');
        });
        quoteIcon.classList.remove('dashboard__statements-icon--visible');
        slides[n].classList.add('dashboard__statements-slide--visible');
        timeout = setTimeout(() => {
            quoteIcon.classList.add('dashboard__statements-icon--visible');
            slides[n].classList.add('dashboard__statements-slide--fade-in');
            if (slides.length > 1 && !prefersReducedMotion) {
                timeout = setTimeout(changeSlide, intervalTime);
            }
        }, 200);
    }
    if (slides.length < 2 || prefersReducedMotion) {
        pauseBtn.remove();
        block.classList.add('dashboard__statements--single-slide');
        changeSlide();
    } else {
        pauseBtn.addEventListener('click', e => {
            e.stopPropagation();
            clearTimeout(timeout);
            paused = !paused;
            if (paused) {
                pauseBtn.classList.add('dashboard__statements-pause-btn--paused');
            } else {
                pauseBtn.classList.remove('dashboard__statements-pause-btn--paused');
                changeSlide();
            }
        });
        timeout = setTimeout(() => {
            quoteIcon.classList.add('dashboard__statements-icon--visible');
            slides[0].classList.add('dashboard__statements-slide--fade-in');
            timeout = setTimeout(changeSlide, intervalTime);
        }, 100);
    }
}
const startPolices = (block) => {
    let n = -1;
    const progressBars = block.querySelectorAll('.dashboard__polices-progress');
    const buttons = block.querySelectorAll('.dashboard__polices-controls-nums button');
    const texts = block.querySelectorAll('.dashboard__polices_text');
    const bigNum = block.querySelector('.dashboard__polices-large-num');
    const pauseBtn = block.querySelector('.dashboard__polices-controls-pause-btn');
    const total = progressBars.length;
    let slidesTimeout;
    let firstRun = false;
    let isPaused = false;
    let isOutOfViewport = false;
    let isRunInMobile = false;
    // 
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    //si hay reduced motion, inicia pausado
    if (prefersReducedMotion && pauseBtn) {
        isPaused = true;
        pauseBtn.classList.add('dashboard__polices-controls-pause-btn--paused');
    }
    progressBars.forEach((el, i) => {
        el.firstElementChild.addEventListener("transitionend", (e) => {
            if (e.target === el.firstElementChild && !isPaused && !isOutOfViewport) {
                changeSlide();
            }
        });
        buttons[i].addEventListener('click', e => {
            changeSlide(Number(buttons[i].dataset.index), true);
            e.stopPropagation();
        });
    });
    function changeSlide(index, isManual = false) {
        clearTimeout(slidesTimeout);
        n = typeof index === 'number' ? index : n + 1;
        if (n >= total) n = 0;
        if (n < 0) n = total - 1;
        progressBars.forEach((el, i) => {
            el.classList.remove('dashboard__polices-progress--visible');
            el.firstElementChild.classList.remove('polices-progress__bar--animate');
            buttons[i].classList.remove('selected');
            texts[i].style.display = 'none';
            texts[i].style.opacity = 0;
            texts[i].classList.remove('dashboard__polices_text--animate');
            bigNum.classList.remove('dashboard__polices_large-num--animate');
            bigNum.style.opacity = 0;
            bigNum.style.transform = 'scale(0.9)';
            if (isManual) {
                el.firstElementChild.style.transition = 'none';
                el.firstElementChild.offsetHeight;
                el.firstElementChild.style.transition = '';
            }
        });
        buttons[n].classList.add('selected');
        texts[n].style.display = 'block';
        //
        //
        slidesTimeout = setTimeout(() => {
            progressBars[n].classList.add('dashboard__polices-progress--visible');
            // solo animar si no está pausado y está en viewport
            if (!isPaused && !isOutOfViewport) {
                progressBars[n].firstElementChild.classList.add('polices-progress__bar--animate');
            }
            texts[n].classList.add('dashboard__polices_text--animate');
            texts[n].style.opacity = 1;
            bigNum.textContent = n + 1;
            bigNum.classList.add('dashboard__polices_large-num--animate');
            bigNum.style.transform = 'scale(1)';
            bigNum.style.opacity = 1;
        }, firstRun ? 500 : 50);
        firstRun = true;
    }
    //
    changeSlide();
    // pausa
    if (pauseBtn) {
        pauseBtn.addEventListener('click', e => {
            isPaused = !isPaused;
            pauseBtn.classList.toggle('dashboard__polices-controls-pause-btn--paused');
            if (isPaused) {
                // pausa animación
                clearTimeout(slidesTimeout);
                const currentWidth = progressBars[n].firstElementChild.clientWidth + 'px';
                progressBars[n].firstElementChild.classList.remove('polices-progress__bar--animate');
                progressBars[n].firstElementChild.style.width = currentWidth;
            } else if (!isOutOfViewport) {
                // reanudar animación
                progressBars[n].firstElementChild.removeAttribute('style');
                progressBars[n].firstElementChild.classList.add('polices-progress__bar--animate');
            }
            e.stopPropagation();
        });
        // Intersection observer (si no hay reduced motion)
        if (!prefersReducedMotion) {
            const dashboardBox = pauseBtn.closest('.dashboard__box');
            if (dashboardBox) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        isOutOfViewport = !entry.isIntersecting;
                        if (!entry.isIntersecting) {
                            // sale del viewport: pausar
                            clearTimeout(slidesTimeout);
                            const currentWidth = progressBars[n].firstElementChild.clientWidth + 'px';
                            progressBars[n].firstElementChild.classList.remove('polices-progress__bar--animate');
                            progressBars[n].firstElementChild.style.width = currentWidth;
                        } else {
                            // entra al viewport: reanudar solo si no está pausado manualmente
                            if (!isPaused) {
                                progressBars[n].firstElementChild.removeAttribute('style');
                                progressBars[n].firstElementChild.classList.add('polices-progress__bar--animate');
                            }
                            if(!isRunInMobile){
                                isRunInMobile = true;
                                changeSlide(0);
                            }
                        }
                    });
                }, {
                    threshold: 0.1 // visible con 10% del elemento visible
                });
                observer.observe(dashboardBox);
            }
        }
    }
}
const startMarquee = (block) => {
    //
    const marquee = block.querySelector('.dashboard__marquee');
    if (!!marquee) {
        const marqueeTrack = marquee.querySelector('.dashboard__marquee-track');
        /* const marqueeContainer = marquee.querySelector('.dashboard__marquee-container');
        const setMarqueeContainerWidth = () => {
            marqueeContainer.style.width = (marquee.clientWidth - 28)+'px';
        }
        window.addEventListener('resize', setMarqueeContainerWidth);
        setMarqueeContainerWidth(); */

        //prefers-reduced-motion para accesibilidad
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        function handleReducedMotion(e) {
            if (e.matches) {
                marqueeTrack.classList.add('dashboard__marquee-track--paused');
            } else {
                marqueeTrack.classList.remove('dashboard__marquee-track--paused');
            }
        }
        reducedMotion.addEventListener('change', handleReducedMotion);
        handleReducedMotion(reducedMotion);

        // Inicia automáticamente si no hay reduced motion
        if (!reducedMotion.matches) {
            marqueeTrack.classList.remove('dashboard__marquee-track--paused');
        }
        //
        const marqueeContent = marquee.querySelectorAll('.dashboard__marquee-content');
        // Velocidad en píxeles por segundo (ajusta este valor para cambiar la velocidad)
        const speed = 50; // píxeles por segundo
        // Función para calcular y aplicar la duración de la animación
        function setAnimationDuration() {
            const contentWidth = marqueeContent[0].offsetWidth;
            const duration = contentWidth / speed;
            marqueeContent.forEach(el => {
                el.style.animationDuration = `${duration}s`;
            });
        }
        // Calcular duración al cargar
        setAnimationDuration();
        // Recalcular si cambia el tamaño de la ventana
        window.addEventListener('resize', setAnimationDuration);
    }
}
const startDotGrid = (block) => {

    /* ================= CONTROLES ================= */
    const GUIDE_SPEED = 1.2;        // 0.8 lento | 1 normal | 1.2 rápido
    const GUIDE_INTERVAL = 5000;     // ms
    const DISABLE_AFTER_FIRST_INTERACTION = true;

    /* ================= SETUP ================= */
    const grid = block.querySelector(".dashboard__dot-grid");
    const cs = getComputedStyle(grid);

    const rings = parseInt(cs.getPropertyValue("--rings"));
    const pointsBase = parseInt(cs.getPropertyValue("--points-base"));
    const range = parseFloat(cs.getPropertyValue("--range"));
    const marginRaw = cs.getPropertyValue("--margin").trim();
    const scaleRange = parseFloat(cs.getPropertyValue("--scale-range"));

    const [baseR, baseG, baseB] = cs.getPropertyValue("--color-base").split(",").map(Number);
    const [hoverR, hoverG, hoverB] = cs.getPropertyValue("--color-hover").split(",").map(Number);

    const dots = [];

    /* ================= MARGEN ================= */
    const marginPercent = marginRaw.includes("px")
        ? (parseFloat(marginRaw) / grid.offsetWidth) * 100
        : parseFloat(marginRaw);

    const maxRadius = 50 - marginPercent;

    /* ================= DOTS ================= */
    for (let ring = 0; ring <= rings; ring++) {
        const radius = (ring / rings) * maxRadius;
        const count = ring === 0 ? 1 : Math.round(pointsBase * ring * 1.2);

        for (let i = 0; i < count; i++) {
            const angle = (i / count) * Math.PI * 2;
            const d = document.createElement("div");
            d.className = "dot";

            d.style.left = `${50 + Math.cos(angle) * radius}%`;
            d.style.top = `${50 + Math.sin(angle) * radius}%`;

            d._x = Math.cos(angle) * ring;
            d._y = Math.sin(angle) * ring;

            d._baseScale = 0.5;
            d._scale = 0.5;
            d._targetScale = 0.5;
            d._targetColor = `rgb(${baseR},${baseG},${baseB})`;
            d._glow = 0;

            dots.push(d);
            grid.appendChild(d);
        }
    }

    /* ================= HOVER ================= */
    function applyHover(mx, my) {
        for (const d of dots) {
            const dist = Math.hypot(mx - d._x, my - d._y);
            if (dist <= range) {
                const t = 1 - dist / range;
                d._targetScale = d._baseScale * (1 + t * (scaleRange - 1));
                d._targetColor = `rgb(${hoverR * t + baseR * (1 - t)},${hoverG * t + baseG * (1 - t)},${hoverB * t + baseB * (1 - t)})`;
                d._glow = t;
            } else {
                d._targetScale = d._baseScale;
                d._targetColor = `rgb(${baseR},${baseG},${baseB})`;
                d._glow = 0;
            }
        }
    }

    function resetDots() {
        dots.forEach(d => {
            d._targetScale = d._baseScale;
            d._targetColor = `rgb(${baseR},${baseG},${baseB})`;
            d._glow = 0;
        });
    }

    /* ================= VIEWPORT ================= */
    let inViewport = false;
    new IntersectionObserver(e => inViewport = e[0].isIntersecting, { threshold: 0.35 })
        .observe(grid);

    /* ================= USER ================= */
    let mouseInside = false;
    let permanentlyDisabled = false;

    grid.addEventListener("mouseenter", () => {
        mouseInside = true;
        guideActive = false;
        resetDots();
        if (DISABLE_AFTER_FIRST_INTERACTION) permanentlyDisabled = true;
    });

    grid.addEventListener("mousemove", e => {
        const r = grid.getBoundingClientRect();
        applyHover(
            ((e.clientX - r.left) / r.width - 0.5) * rings * 2,
            ((e.clientY - r.top) / r.height - 0.5) * rings * 2
        );
    });

    grid.addEventListener("mouseleave", () => {
        mouseInside = false;
        resetDots();
    });

    /* ================= GESTOS ================= */
    let guideActive = false;
    let guideStart = 0;
    const baseDuration = 3000;

    let pathFn = null;
    let lastGesture = -1;

    function pickGesture() {
        let g;
        do {
            g = Math.floor(Math.random() * 4);
        } while (g === lastGesture);
        lastGesture = g;
        return g;
    }

    function startSequence() {
        if (!inViewport || mouseInside || guideActive || permanentlyDisabled) return;

        const r = rings * 1.3;
        const diag = Math.random() > 0.5 ? 1 : -1;

        const edgeStart = diag > 0 ? { x: -r, y: -r } : { x: -r, y: r };
        const edgeEnd = diag > 0 ? { x: r, y: r } : { x: r, y: -r };

        const center = { x: 0, y: 0 };
        const nearCenter = {
            x: (Math.random() - 0.5) * rings * 0.25,
            y: (Math.random() - 0.5) * rings * 0.25
        };

        const gesture = pickGesture();

        /* ---------- GESTOS ---------- */
        if (gesture === 0) {
            // borde → centro → borde
            pathFn = (t) => {
                const k = Math.sin(Math.PI * t);
                return {
                    x: edgeStart.x * (1 - t) + edgeEnd.x * t,
                    y: edgeStart.y * (1 - t) + edgeEnd.y * t + k * rings * 0.6
                };
            };
        }

        else if (gesture === 1) {
            // centro → borde
            pathFn = (t) => ({
                x: center.x * (1 - t) + edgeEnd.x * t,
                y: center.y * (1 - t) + edgeEnd.y * t
            });
        }

        else if (gesture === 2) {
            // centro → rulo → borde
            const cx = nearCenter.x;
            const cy = nearCenter.y;
            const radius = rings * 0.45;
            const turns = 0.8 + Math.random() * 0.6;
            const dir = Math.random() > 0.5 ? 1 : -1;

            pathFn = (t) => {
                const theta = dir * turns * Math.PI * 2 * t;
                const env = Math.sin(Math.PI * t);
                return {
                    x: cx + Math.cos(theta) * radius * env + edgeEnd.x * t * 0.2,
                    y: cy + Math.sin(theta) * radius * env + edgeEnd.y * t * 0.2
                };
            };
        }

        else {
            // borde → rulo → borde
            const cx = (Math.random() - 0.5) * rings * 0.3;
            const cy = (Math.random() - 0.5) * rings * 0.3;
            const radius = rings * 0.4;
            const turns = 0.7 + Math.random() * 0.5;
            const dir = Math.random() > 0.5 ? 1 : -1;

            pathFn = (t) => {
                const theta = dir * turns * Math.PI * 2 * t;
                const env = Math.sin(Math.PI * t);
                return {
                    x: edgeStart.x * (1 - t) + edgeEnd.x * t + Math.cos(theta) * radius * env,
                    y: edgeStart.y * (1 - t) + edgeEnd.y * t + Math.sin(theta) * radius * env
                };
            };
        }

        guideActive = true;
        guideStart = performance.now();
    }

    setTimeout(startSequence, 900);
    setInterval(startSequence, GUIDE_INTERVAL);

    /* ================= LOOP ================= */
    function animate() {

        if (guideActive && inViewport && !mouseInside && !permanentlyDisabled) {

            const duration = baseDuration / GUIDE_SPEED;
            const t = (performance.now() - guideStart) / duration;

            if (t >= 1) {
                guideActive = false;
                resetDots();
            } else {
                const p = pathFn(t);
                applyHover(p.x, p.y);
            }
        }

        dots.forEach(d => {
            d._scale += (d._targetScale - d._scale) * 0.15;
            d.style.setProperty("--dotScale", d._scale);
            d.style.color = d._targetColor;
            d.style.setProperty("--glow", d._glow);
        });

        requestAnimationFrame(animate);
    }

    animate();

    //

    /* 
    grid.querySelectorAll('.click-areas__area').forEach(el => {
        el.addEventListener('click', e => {
            e.preventDefault();
            alert(el.dataset.name);
        });
    }); 
    */

    (() => {

        //distribuye tooltip areas

        const items = [...grid.querySelectorAll('.click-areas__area:not(.center)')];
        if (!items.length) return;

        const cs = getComputedStyle(grid.firstElementChild);

        const radiusPercent = parseFloat(cs.getPropertyValue('--radius')) || 50;
        const edgePaddingPx = parseFloat(cs.getPropertyValue('--edge-padding')) || 0;

        const gridSize = grid.offsetWidth; // asumimos cuadrado
        const itemSize = items[0].offsetWidth;

        // mitad del item + padding → convertido a %
        const edgeOffsetPercent =
            ((itemSize / 2) + edgePaddingPx) / gridSize * 100;

        const effectiveRadius = radiusPercent - edgeOffsetPercent;

        const total = items.length;
        const step = (Math.PI * 2) / total;

        items.forEach((el, i) => {

            const angle = i * step - Math.PI / 2;

            const x = 50 + Math.cos(angle) * effectiveRadius;
            const y = 50 + Math.sin(angle) * effectiveRadius;

            el.style.left = `${x}%`;
            el.style.top = `${y}%`;
            el.style.transform = 'translate(-50%, -50%)';
        });

    })();

};

export { startModule };