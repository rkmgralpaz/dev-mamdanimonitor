import { startGlobalTooltip } from '../../globals.js?v=015';
const startModule = (block) => {
    
    startMarquee(block);
    startPersonnelTicker(block);
    startNewYorkers(block);
    
    const touchDevice = isTouchDevice();

    block.querySelectorAll('.dashboard-v2__box-holder').forEach(el => {
        const btn = el.querySelector('.dashboard-v2-box-link');
        el.addEventListener('click', e => {
            let href = btn.getAttribute('href');
            const target = btn.getAttribute('target');
            const testURL = href.split(window.location).join('').split('/');
            if(testURL[1] && testURL[1] != ''){
                href = href.split(testURL[1]).join('#/'+testURL[1]);
            }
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

const startMarquee = (block) => {
    //
    const marquee = block.querySelector('.dashboard-v2__marquee');
    if (!!marquee) {
        const marqueeTrack = marquee.querySelector('.dashboard-v2__marquee-track');
        /* const marqueeContainer = marquee.querySelector('.dashboard-v2__marquee-container');
        const setMarqueeContainerWidth = () => {
            marqueeContainer.style.width = (marquee.clientWidth - 28)+'px';
        }
        window.addEventListener('resize', setMarqueeContainerWidth);
        setMarqueeContainerWidth(); */

        //prefers-reduced-motion para accesibilidad
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        function handleReducedMotion(e) {
            if (e.matches) {
                marqueeTrack.classList.add('dashboard-v2__marquee-track--paused');
            } else {
                marqueeTrack.classList.remove('dashboard-v2__marquee-track--paused');
            }
        }

        // Inicia automáticamente si no hay reduced motion
        if (!reducedMotion.matches) {
            marqueeTrack.classList.remove('dashboard-v2__marquee-track--paused');
            reducedMotion.addEventListener('change', handleReducedMotion);
            handleReducedMotion(reducedMotion);
        }else{
            //activa el scroll nativo del marquee container si reducedMotion
            const container = block.querySelector('.dashboard-v2__marquee-container');
            if(!!container){
                container.classList.add('dashboard-v2__marquee-container--manual')
            }
        }
        //
        const marqueeContent = marquee.querySelectorAll('.dashboard-v2__marquee-content');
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

        if(window.innerHeight > 800){
            //previene que en pantallas medianas no aparezca al cargar la home
            block.querySelector('.dashboard-v2__marquee-wrapper').classList.add('animate-loaded');
        }
    }
}

function startPersonnelTicker(block) {


    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    // si hay reduce motion activa scroll nativo e interrumpe la animación 
    if (reducedMotion.matches) {
        const boxElement = block.querySelector('.dashboard-v2__box--personnel');
        boxElement.classList.add('reduce-motion');
        return false;
    }

    const boxElement = block.querySelector('.dashboard-v2__box--personnel');
    const list = boxElement.querySelector('.personnel-ticker-list');
    const middleContainer = boxElement.querySelector('.dashboard-v2__box-content-middle');
    const items = Array.from(boxElement.querySelectorAll('.personnel-ticker-item'));
    
    if (!list || items.length === 0) return;
    
    let currentIndex = 0;
    let intervalId = null;
    let isPaused = false;
    let resizeTimeout = null;
    let isResetting = false;
    const intervalDuration = 3000;
    const totalItems = items.length;
    
    // Función para clonar items
    function setupInfiniteLoop() {
        // Limpiar clones previos
        const existingClones = list.querySelectorAll('.cloned-item');
        existingClones.forEach(clone => clone.remove());
        
        // Clonar los primeros 3 items y agregarlos al final
        for (let i = 0; i < 3; i++) {
            const clone = items[i].cloneNode(true);
            clone.classList.add('cloned-item');
            list.appendChild(clone);
        }
        
        // Clonar los últimos 3 items y agregarlos al principio
        for (let i = totalItems - 1; i >= totalItems - 3; i--) {
            const clone = items[i].cloneNode(true);
            clone.classList.add('cloned-item');
            list.insertBefore(clone, list.firstChild);
        }
    }
    
    // Calcular offset para centrar item verticalmente
    function getItemCenterOffset(item) {
        const containerHeight = middleContainer.offsetHeight;
        const itemHeight = item.offsetHeight;
        return (containerHeight - itemHeight) / 2;
    }
    
    // Calcular posición para un índice dado
    function calculatePosition(index) {
        const allItems = Array.from(list.querySelectorAll('.personnel-ticker-item'));
        const gap = 6;
        let totalOffset = 0;
        
        // Sumar las alturas de todos los items anteriores
        for (let i = 0; i < index; i++) {
            totalOffset += allItems[i].offsetHeight + gap;
        }
        
        // Centrar el item actual
        const currentItem = allItems[index];
        const centerOffset = getItemCenterOffset(currentItem);
        
        return totalOffset - centerOffset;
    }
    
    // Posicionar en el índice inicial (teniendo en cuenta los 3 clones al principio)
    function setInitialPosition() {
        const allItems = Array.from(list.querySelectorAll('.personnel-ticker-item'));
        const initialOffset = 3; // Compensar los 3 clones al principio
        
        currentIndex = initialOffset;
        const position = calculatePosition(currentIndex);
        
        list.style.transition = 'none';
        list.style.transform = `translateY(-${position}px)`;
        
        // Marcar como activo
        allItems.forEach(item => item.classList.remove('active'));
        allItems[currentIndex].classList.add('active');
        
        requestAnimationFrame(() => {
            list.style.transition = 'transform 0.6s ease-in-out';
        });
    }
    
    // Función para animar al siguiente item
    function animateToNext() {
        if (isPaused || isResetting) return;
        
        const allItems = Array.from(list.querySelectorAll('.personnel-ticker-item'));
        
        // Remover active del item actual
        allItems.forEach(item => item.classList.remove('active'));
        
        // Incrementar índice
        currentIndex++;
        
        // Calcular posición
        const position = calculatePosition(currentIndex);
        
        // Animar el desplazamiento
        list.style.transition = 'transform 0.6s ease-in-out';
        list.style.transform = `translateY(-${position}px)`;
        
        // Marcar el siguiente item como activo
        allItems[currentIndex].classList.add('active');
        
        // Si llegamos al final (últimos clones), resetear sin que se note
        if (currentIndex >= totalItems + 3) {
            isResetting = true;
            
            // Esperar a que termine la animación actual
            setTimeout(() => {
                // Deshabilitar transiciones del dot temporalmente
                list.classList.add('no-dot-transition');
                
                // REMOVER la transición de la lista ANTES de cambiar la posición
                list.style.transition = 'none';
                
                // Resetear al primer item real (índice 3)
                currentIndex = 3;
                const resetPosition = calculatePosition(currentIndex);
                list.style.transform = `translateY(-${resetPosition}px)`;
                
                // Actualizar item activo (sin transición en el dot)
                allItems.forEach(item => item.classList.remove('active'));
                allItems[currentIndex].classList.add('active');
                
                // Esperar un frame antes de restaurar la transición
                requestAnimationFrame(() => {
                    requestAnimationFrame(() => {
                        // Restaurar transición de la lista
                        list.style.transition = 'transform 0.6s ease-in-out';
                        
                        // Esperar un poco más antes de restaurar transición del dot
                        setTimeout(() => {
                            list.classList.remove('no-dot-transition');
                            isResetting = false;
                        }, 50);
                    });
                });
            }, 600); // Duración de la animación
        }
    }
    
    // Inicializar estructura
    function init() {
        setupInfiniteLoop();
        setInitialPosition();
    }
    
    // Manejar resize
    function handleResize() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => {
            const wasAnimating = intervalId !== null;
            stopAnimation();
            
            // Recalcular posición actual sin animación
            const position = calculatePosition(currentIndex);
            list.style.transition = 'none';
            list.style.transform = `translateY(-${position}px)`;
            
            requestAnimationFrame(() => {
                list.style.transition = 'transform 0.6s ease-in-out';
                if (wasAnimating && !isPaused) {
                    startAnimation();
                }
            });
        }, 150);
    }
    
    // Iniciar la animación
    function startAnimation() {
        if (intervalId) return;
        intervalId = setInterval(animateToNext, intervalDuration);
    }
    
    // Pausar la animación
    function stopAnimation() {
        if (intervalId) {
            clearInterval(intervalId);
            intervalId = null;
        }
    }
    
    // IntersectionObserver para pausar/reanudar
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
    }, {
        threshold: 0.1
    });
    
    observer.observe(boxElement);
    
    // Event listener para resize
    window.addEventListener('resize', handleResize);
    
    // Inicializar
    init();
    startAnimation();
    
    // Retornar función de cleanup
    return () => {
        stopAnimation();
        observer.disconnect();
        window.removeEventListener('resize', handleResize);
        clearTimeout(resizeTimeout);
    };
}

const startNewYorkers = (block) => {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const box3 = block.querySelector('.dashboard-v2__box--3');
    const video = box3.querySelectorAll('video');
    const ios = /iP(ad|hone|od)/.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    if(!!video && reducedMotion.matches){
        video.forEach(el => {
            el.pause();
        });
    }else if(!!video && !reducedMotion.matches && !ios){
        // IntersectionObserver para pausar/reanudar
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    isPaused = false;
                    video.forEach(el => {
                        el.play();
                    });
                } else {
                    isPaused = true;
                    video.forEach(el => {
                        el.pause();
                    });
                }
            });
        }, {
            threshold: 0.1
        });
        observer.observe(box3);
    }
}

export { startModule };