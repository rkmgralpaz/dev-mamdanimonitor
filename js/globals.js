import { browserZoom, system, recurringTabKey } from './utils.js?v=015';

const doc = document;
const win = window;
const body = document.body;

window.adlShareNative = function(btn) {
    var url = String(window.location).split('#/').join('');
    var data = { title: document.title, url: url };
    if (navigator.share) {
        try {
            navigator.share(data).catch(function(err) {
                if (err && err.name === 'AbortError') return;
            });
        } catch(e) {}
        return;
    }
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url);
    }
    if (btn) {
        btn.classList.add('copied');
        clearTimeout(btn._adlT);
        btn._adlT = setTimeout(function() { btn.classList.remove('copied'); }, 1500);
    }
};

const initGlobalBehaviors = function () {

    document.body.classList.add('no-focus-style');
    setTimeout(() => {
        doc.addEventListener('mousedown', function (e) {
            document.body.classList.add('no-focus-style');
        });
        doc.addEventListener('keydown', function (e) {
            if (e.key == 'Tab') {
                body.classList.remove('no-focus-style');
            }
        });
        doc.addEventListener('keyup', function (e) {
            if (e.key == 'Tab') {
                body.classList.remove('no-focus-style');
            }
        });
    }, 500);

    if (system.safari) {
        body.classList.add('safari');
    }
    if (system.touchDevice) {
        body.classList.add('touch-device');
    }

    browserZoom.init((level) => {
        let class150 = 'browser-desktop-150-percent';
        if (level >= 133) {
            body.classList.add(class150);
        } else {
            body.classList.remove(class150);
        }
    });

    const emptyLinks = doc.querySelectorAll('a[href="#"]');
    emptyLinks.forEach(el => {
        el.addEventListener('click', (e) => {
            e.preventDefault();
            return false;
        });
    });

    const skipToContentBtn = doc.querySelector('#skip-to-content-btn');
    skipToContentBtn.addEventListener('click', (e) => {
        const mainContent = doc.querySelector('#main-content');
        const focusable = mainContent.querySelectorAll('summary, select, button, a, input[type=button], input[type=submit], input[type=radio], input[type=checkbox], .focusable');
        let elem;
        focusable.forEach(el => {
            const computedStyle = window.getComputedStyle(el);
            const display = computedStyle.getPropertyValue('display');
            const visibility = computedStyle.getPropertyValue('visibility');
            if (!elem && display != 'none' && visibility != 'hidden') {
                elem = el;
            }
        });
        win.scrollTo({
            top: 100,
            left: 0,
            behavior: 'smooth'
        });
        skipToContentBtn.blur();
        e.stopImmediatePropagation();
        setTimeout(() => {
            if (elem) elem.focus();
        }, 100);
    });

    function firstClick(){
        document.body.classList.add('has-clicked');
        document.removeEventListener('mousedown', firstClick);
    }
    document.addEventListener('mousedown', firstClick);

    scrollIntoView();
    transformExternalLinkSVGs();
    animateElementsOnView();
    initMainNav();
    initSkipNav();
    initFloatingActionBar();
    initFloatingActionBarCollisions();
    initArchiveContentOffset();
    initArchiveFiltersToggle();
    initArchiveIntroFade();
    initMobileButtonSwap();
    initArchiveSearchClear();
    initArchivePrint();
    initTextTypewriter();
    startCustomCursor();
    startDefaultSinglePages();
    startDefaultSinglePagesNY();

    // Activar fade-in del body después de que todo esté configurado
    document.body.classList.add('loaded');
}

// Typewriter Effect for Text
function initTextTypewriter() {
    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                obs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    const elements = document.querySelectorAll('[data-animate-text="typewriter"]');

    elements.forEach(el => {
        // Prepare text: Split into words
        // We need to be careful with existing HTML. 
        // For simplicity, we assume generic text or use a walker if needed.
        // Assuming the text is mostly plain text or simple inline tags for now.
        // If it contains block tags, this simple split might break layout.

        // Helper to wrap text nodes in spans
        const wrapWords = (node) => {
            if (node.nodeType === 3) { // Text node
                const text = node.nodeValue;
                if (!text.trim()) return; // Skip empty

                const words = text.split(/(\s+)/); // Split keeping spaces
                const fragment = document.createDocumentFragment();

                let wordIndex = 0;
                words.forEach(word => {
                    if (word.match(/^\s+$/)) {
                        fragment.appendChild(document.createTextNode(word));
                    } else {
                        const span = document.createElement('span');
                        span.textContent = word;
                        span.className = 'word-reveal';
                        // Add random or sequential delay if we want dynamic inline styles
                        // span.style.transitionDelay = `${wordIndex * 0.05}s`;
                        fragment.appendChild(span);
                        wordIndex++;
                    }
                });
                node.parentNode.replaceChild(fragment, node);
            } else if (node.nodeType === 1) { // Element node
                Array.from(node.childNodes).forEach(wrapWords);
            }
        };

        wrapWords(el);
        observer.observe(el);

        // Also handling load more (manual re-init might be needed or mutation observer)
    });
}

// Clear archive search
function initArchiveSearchClear() {
    const searchWrappers = document.querySelectorAll('.archive-search-wrapper');

    searchWrappers.forEach(wrapper => {
        const searchInput = wrapper.querySelector('.archive-filters__search-input');
        const clearButton = wrapper.querySelector('.js-archive-search-clear');
        const submitButton = wrapper.querySelector('.archive-search-icon--right');

        if (!searchInput) return;

        // Función para actualizar tabindex según estado
        function updateTabIndex() {
            const isTyping = wrapper.classList.contains('is-typing');

            if (clearButton && submitButton) {
                if (isTyping) {
                    // Escribiendo: submit tabulable, cruz no
                    clearButton.setAttribute('tabindex', '-1');
                    submitButton.removeAttribute('tabindex');
                } else {
                    // No escribiendo (con búsqueda guardada): cruz tabulable, submit no
                    clearButton.removeAttribute('tabindex');
                    submitButton.setAttribute('tabindex', '-1');
                }
            } else if (submitButton && !clearButton) {
                // Sin búsqueda guardada: submit siempre tabulable en focus
                submitButton.removeAttribute('tabindex');
            }
        }

        // Estado inicial
        if (clearButton && submitButton) {
            submitButton.setAttribute('tabindex', '-1');
        }

        // Al hacer focus o escribir, mostrar submit
        searchInput.addEventListener('input', function () {
            wrapper.classList.add('is-typing');
            updateTabIndex();
        });

        searchInput.addEventListener('focus', function () {
            wrapper.classList.add('is-typing');
            updateTabIndex();
        });

        // Al hacer blur, si hay texto guardado (clear button existe), quitar is-typing
        searchInput.addEventListener('blur', function () {
            if (clearButton) {
                wrapper.classList.remove('is-typing');
                updateTabIndex();
            }
        });

        // Click en clear button - usando delegación de eventos
        wrapper.addEventListener('click', function (e) {
            if (e.target.closest('.js-archive-search-clear')) {
                const url = new URL(window.location.href);
                url.searchParams.delete('search');
                window.location.href = url.toString();
            }
        });
    });
}

// Swap button classes en mobile usando data-mobile-class
function initMobileButtonSwap() {
    const buttons = document.querySelectorAll('.js-btn-mobile-swap[data-mobile-class]');
    if (!buttons.length) return;

    // Leer breakpoint desde CSS custom property
    const breakpointValue = getComputedStyle(document.documentElement)
        .getPropertyValue('--breakpoint-lg')
        .trim();

    // Crear media query igual que SCSS: max-width: calc(1120px - 1px)
    const maxWidth = parseInt(breakpointValue) - 1;
    const mediaQuery = window.matchMedia(`(max-width: ${maxWidth}px)`);

    function swapClasses(e) {
        const isMobile = e ? e.matches : mediaQuery.matches;

        buttons.forEach(button => {
            const mobileClass = button.dataset.mobileClass;
            if (!mobileClass) return;

            // Obtener clase desktop (la actual sin mobile)
            const currentClasses = button.className.split(' ');
            const btnTypeClass = currentClasses.find(c => c.startsWith('btn--') && !c.includes('icon'));

            if (isMobile) {
                // Cambiar a clase mobile
                if (btnTypeClass && !button.classList.contains(mobileClass)) {
                    button.classList.remove(btnTypeClass);
                    button.classList.add(mobileClass);
                    button.dataset.desktopClass = btnTypeClass; // guardar original
                }
            } else {
                // Restaurar clase desktop
                const desktopClass = button.dataset.desktopClass;
                if (desktopClass && button.classList.contains(mobileClass)) {
                    button.classList.remove(mobileClass);
                    button.classList.add(desktopClass);
                }
            }
        });
    }

    // Ejecutar al cargar
    swapClasses();

    // Escuchar cambios en el media query (más eficiente que resize)
    mediaQuery.addEventListener('change', swapClasses);
}

// Toggle de filtros en mobile (< 1120px)
function initArchiveFiltersToggle() {
    const filtersContainer = document.querySelector('.archive-filters');
    const toggleButton = document.querySelector('.archive-filters__toggle');

    if (!filtersContainer || !toggleButton) return;

    const isMobile = window.matchMedia('(max-width: 1119px)').matches;

    // En mobile, abrir automáticamente si hay filtros aplicados o si el usuario lo abrió previamente
    if (isMobile) {
        const hasActiveFilter = new URLSearchParams(window.location.search).has('filter');
        const wasOpened = sessionStorage.getItem('archive_filters_opened') === 'true';

        if (hasActiveFilter || wasOpened) {
            filtersContainer.classList.add('is-expanded');
            toggleButton.setAttribute('aria-expanded', 'true');
        }
    }

    toggleButton.addEventListener('click', function () {
        const isMobile = window.matchMedia('(max-width: 1119px)').matches;

        // Permitir toggle normal tanto en mobile como desktop
        const isExpanded = filtersContainer.classList.toggle('is-expanded');
        toggleButton.setAttribute('aria-expanded', isExpanded);

        // En mobile, guardar el estado
        if (isMobile) {
            sessionStorage.setItem('archive_filters_opened', isExpanded ? 'true' : 'false');
        }
    });

    // Cuando se hace click en un filtro, recordar que se abrió
    filtersContainer.addEventListener('change', function (e) {
        if (e.target.type === 'radio' && isMobile) {
            sessionStorage.setItem('archive_filters_opened', 'true');
        }
    });
}

function initArchiveIntroFade() {
    const intro = document.querySelector('.archive-intro');
    if (!intro) return;

    const scroller = intro.querySelector('.archive-intro__scroll');
    if (!scroller) return;

    const desktopMq = window.matchMedia('(min-width: 1120px)');

    const updateState = () => {
        if (!desktopMq.matches) {
            intro.classList.remove('is-scrollable', 'is-at-bottom');
            return;
        }
        const isScrollable = scroller.scrollHeight > scroller.clientHeight + 1;
        intro.classList.toggle('is-scrollable', isScrollable);

        if (!isScrollable) {
            intro.classList.remove('is-at-bottom');
            return;
        }
        const distanceFromBottom = scroller.scrollHeight - scroller.scrollTop - scroller.clientHeight;
        intro.classList.toggle('is-at-bottom', distanceFromBottom <= 4);
    };

    updateState();

    scroller.addEventListener('scroll', updateState, { passive: true });
    window.addEventListener('resize', updateState);
    desktopMq.addEventListener('change', updateState);

    const learnMore = scroller.querySelector('.content-with-learn-more');
    if (learnMore) {
        const observer = new MutationObserver(updateState);
        observer.observe(learnMore, { attributes: true, attributeFilter: ['class'] });
        learnMore.addEventListener('transitionend', updateState);
    }
}


// cambiar el svg a flecha hacia pagina externa, cuando el link tiene target _blank
function transformExternalLinkSVGs() {
    const externalLinks = document.querySelectorAll('a[target="_blank"]:not([data-preserve-icon])');

    externalLinks.forEach(link => {
        const svg = link.querySelector('.btn__icon svg:not(.svg-icon-arrow-up-right)');
        if (svg) {
            svg.outerHTML = `
            <svg class="svg-icon-arrow-up-right" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.4,16.6l8.5-8.5M16.6,7.4h-7.6M16.6,7.4v7.8" stroke="black" stroke-width="1.5" stroke-linecap="square"/>
            </svg>
            `;
        }
    });
}

// Ir a un módulo en la misma página. Ejemplo de cómo insertarlo en el custom field link: module#3
const scrollIntoView = () => {
    const modules = document.querySelectorAll('.module:not([not-index])');
    modules.forEach((item, i) => {
        item.dataset.position = i + 1;
    });
    const anchors = document.querySelectorAll(`a[href*="module#"]`);
    anchors.forEach((item, i) => {
        const num = item.getAttribute('href').split('#', 2);
        const elem = document.querySelector(`[data-position="${num[1]}"]`);
        const svgElements = item.querySelectorAll('svg');
        if (svgElements.length) {
            svgElements.forEach(svg => {
                svg.outerHTML = `
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
              <path class="svg-stroke" d="M10 3.33331V16.6666M10 16.6666L15 11.6666M10 16.6666L5 11.6666" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
          </svg>`;
            });
        }
        item.addEventListener('click', function (e) {
            e.preventDefault();
            window.scrollTo({
                behavior: 'smooth',
                top: elem.getBoundingClientRect().top - document.body.getBoundingClientRect().top,
            });
        });
        item.classList.add('icon-down');
    });
};

const animateElementsOnView = () => {
    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-loaded')
                obs.unobserve(entry.target);
            } else {
            }
        })
    }, {
        rootMargin: '0px 0px -30px 0px',
    });
    doc.querySelectorAll('[data-animate]:not(.animate-loaded)').forEach((el) => {
        observer.observe(el);
    });
}

const initArchiveContentOffset = () => {
    const archiveTitle = doc.querySelector('.archive-title');
    const archiveContent = doc.querySelector('.archive-layout__content');

    if (!archiveTitle || !archiveContent) return;

    const updateOffset = () => {
        if (win.innerWidth >= 1120) {
            const titleHeight = archiveTitle.offsetHeight;
            archiveContent.style.marginTop = `${titleHeight}px`;
            archiveContent.style.minHeight = `calc(100vh - ${titleHeight}px)`;
        } else {
            archiveContent.style.marginTop = '';
            archiveContent.style.minHeight = 0;
        }
    };

    updateOffset();
    win.addEventListener('resize', updateOffset);
}


const safeURL = {
    init() {
        this.test();
        window.addEventListener("hashchange", () => this.test());
    },

    test() {
        const url = decodeURI(window.location.href);
        const hasHash = url.includes("#");
        const hasBadChars = /[<>{}\[\]\(\)]/.test(url);

        if (hasHash && hasBadChars) {
            history.replaceState({}, "", url.split("#")[0] + "#");
            return false;
        }
    },

    sanitize(str = "") {
        return str
            .replace(/<[^>]*>/g, "")  // elimina etiquetas HTML
            .replace(/[<>{}\[\]\(\)]/g, ""); // elimina caracteres peligrosos
    },
};

// Main Navigation Initialization
function initMainNav() {
    const mainNav = document.querySelector('.main-nav');

    if (!mainNav) {
        return;
    }

    const mainNavMenu = document.querySelector('.main-nav__mobile-menu');

    const hamburger = mainNav.querySelector('.main-nav__hamburger');

    const toggleMobileMenu = () => {
        const isOpen = mainNav.classList.toggle('mobile-menu-open');
        hamburger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    };

    const closeMobileMenu = () => {
        mainNav.classList.remove('mobile-menu-open');
        hamburger.setAttribute('aria-expanded', 'false');
    };

    if (hamburger) {
        hamburger.addEventListener('click', (e) => {
            toggleMobileMenu();
            e.stopPropagation();
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && mainNav.classList.contains('mobile-menu-open')) {
            closeMobileMenu();
        }
    });

    mainNavMenu.addEventListener('click', (e) => {
        e.stopPropagation();
    });
    mainNav.addEventListener('click', (e) => {
        if (mainNav.classList.contains('mobile-menu-open')) {
            closeMobileMenu();
        }
    });
    document.addEventListener('click', (e) => {
        if (!mainNav.contains(e.target) && mainNav.classList.contains('mobile-menu-open')) {
            closeMobileMenu();
        }
    });
}

// Skip Navigation Initialization
function initSkipNav() {

    const skipToContentBtn = document.getElementById('skip-to-content-btn');
    const openMainNavBtn = document.getElementById('open-main-nav-btn');
    const mainContent = document.getElementById('main-content');
    const mainNav = document.querySelector('.header') || document.querySelector('nav');

    const skipToContent = () => {
        if (mainContent) {
            mainContent.setAttribute('tabindex', '-1');
            mainContent.focus();
            mainContent.scrollIntoView({ behavior: 'smooth', block: 'start' });

            setTimeout(() => {
                mainContent.removeAttribute('tabindex');
            }, 100);
        }
    };

    const openMainNav = () => {
        if (mainNav) {
            const hamburger = mainNav.querySelector('.nav__hamburger') ||
                mainNav.querySelector('[aria-label*="menu" i]') ||
                mainNav.querySelector('button');

            if (hamburger) {
                hamburger.click();
                hamburger.focus();
            } else {
                const firstLink = mainNav.querySelector('a');
                if (firstLink) {
                    firstLink.focus();
                    mainNav.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        }
    };

    if (skipToContentBtn) {
        skipToContentBtn.addEventListener('click', skipToContent);

        skipToContentBtn.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                skipToContent();
            }
        });
    }

    if (openMainNavBtn) {
        openMainNavBtn.addEventListener('click', openMainNav);

        openMainNavBtn.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openMainNav();
            }
        });
    }
}

// ============================================================================
// Floating Action Bar - Barra flotante con Take Action y Share
// ============================================================================
function initFloatingActionBar() {
    const component = document.querySelector('.component-floating-action-bar');

    if (!component) return;

    const delay = parseInt(component.dataset.delay) || 3000;
    const shareBtn = component.querySelector('.js-share-toggle');
    const socialMenu = component.querySelector('.js-social-menu');
    const socialBtns = component.querySelectorAll('.js-social-btn');
    const copyBtn = component.querySelector('.js-copy-link');
    const copiedFeedback = component.querySelector('.js-copied-feedback');

    let isMenuOpen = false;
    let inactivityTimer = null;
    let isMouseOverMenu = false;
    const inactivityDelay = 2000; // 2 segundos de inactividad

    // Muestra el componente después del delay configurado
    function showComponent() {
        setTimeout(() => {
            component.classList.add('is-visible');
        }, delay);
    }

    // Inicia el timer de inactividad (solo si el mouse NO está sobre el menú)
    function startInactivityTimer() {
        clearInactivityTimer();
        if (!isMouseOverMenu && isMenuOpen) {
            inactivityTimer = setTimeout(() => {
                if (isMenuOpen && !isMouseOverMenu) {
                    closeMenu();
                }
            }, inactivityDelay);
        }
    }

    // Limpia el timer de inactividad
    function clearInactivityTimer() {
        if (inactivityTimer) {
            clearTimeout(inactivityTimer);
            inactivityTimer = null;
        }
    }

    // Abre el menú de redes sociales
    function openMenu() {
        isMenuOpen = true;
        shareBtn.classList.add('is-active');
        shareBtn.setAttribute('aria-expanded', 'true');
        socialMenu.classList.add('is-open');
        socialMenu.setAttribute('aria-hidden', 'false');
        startInactivityTimer();
    }

    // Cierra el menú de redes sociales
    function closeMenu() {
        isMenuOpen = false;
        shareBtn.classList.remove('is-active');
        shareBtn.setAttribute('aria-expanded', 'false');
        socialMenu.classList.remove('is-open');
        socialMenu.setAttribute('aria-hidden', 'true');
        clearInactivityTimer();
    }

    function isValidSlug(str) {
        // null, undefined, no-string
        if (!str || typeof str !== 'string') return false;

        const raw = str.trim();

        // string vacío
        if (!raw) return false;

        // hash vacío o root
        if (
            raw === '#' ||
            raw === '#/' ||
            raw === '#//'
        ) {
            return false;
        }

        // limpiar hash tipo "#/slug"
        const cleaned = raw.replace(/^#\/?/, '').trim();

        // quedó vacío después de limpiar
        if (!cleaned) return false;

        // letras minúsculas, números, guiones
        // no empieza ni termina con guión
        // no guiones dobles
        const slugRegex = /^[a-z0-9]+(?:-[a-z0-9]+)*$/;

        return slugRegex.test(cleaned);
    }

    // Toggle del menú de redes sociales
    async function toggleMenu() {
        // Detectar si es un dispositivo móvil real
        const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)
            || (navigator.maxTouchPoints && navigator.maxTouchPoints > 2);

        // Si es móvil y soporta Web Share API, usar share nativo
        if (isMobile && navigator.share) {
            try {
                await navigator.share({
                    title: document.title,
                    text: document.querySelector('meta[name="description"]')?.content || '',
                    url: window.location.href.split('#/').join('').split('#').join('')
                });
            } catch (err) {
                // Si el usuario cancela o hay error, no hacer nada
                if (err.name !== 'AbortError') {
                    console.error('Error al compartir:', err);
                }
            }
        } else {
            // En desktop o si no soporta share, usar el menú personalizado
            if (isMenuOpen) {
                closeMenu();
            } else {
                openMenu();
            }
        }
    }

    // Copia la URL al portapapeles y muestra feedback
    async function copyLinkToClipboard() {
        let url = copyBtn.dataset.url;
        if (isValidSlug(window.location.hash.split('/').join(''))) {
            url = window.location.origin + window.location.pathname + window.location.hash.split('#').join('').split('/').join('') + '/';
        }
        try {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                await navigator.clipboard.writeText(url);
                showCopiedFeedback();
            } else {
                const textarea = document.createElement('textarea');
                textarea.value = url;
                textarea.style.position = 'fixed';
                textarea.style.opacity = '0';
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);
                showCopiedFeedback();
            }

        } catch (err) {
            console.error('Error al copiar URL:', err);
        }
    }

    // Muestra el feedback "Link copied"
    function showCopiedFeedback() {
        // Cerrar el menú de redes (con animación de colapso)
        closeMenu();

        // Mostrar el feedback después de un pequeño delay
        setTimeout(() => {
            copiedFeedback.classList.add('is-visible');
        }, 150);

        // Ocultar el feedback
        setTimeout(() => {
            copiedFeedback.classList.remove('is-visible');
        }, 1000);
    }

    // Maneja el click en botones de redes sociales
    function handleSocialClick(e) {
        const network = e.currentTarget.dataset.network;

        if (!network) return;

        const width = 600;
        const height = 500;
        const left = (window.innerWidth - width) / 2;
        const top = (window.innerHeight - height) / 2;

        let url = e.currentTarget.href;
        if (isValidSlug(window.location.hash.split('/').join(''))) {
            const cleanHash = window.location.hash.split('#/').join('').split('#').join('');
            if (url.indexOf('&text=') !== -1) {
                const newURL = url.split('&text=');
                url = newURL[0] + cleanHash + '&text=' + newURL[1];
            } else {
                url += cleanHash;
            }
        }

        window.open(
            url,
            `share-${network}`,
            `width=${width},height=${height},left=${left},top=${top},scrollbars=yes`
        );

        e.preventDefault();
        setTimeout(closeMenu, 500);
    }

    // Cierra el menú al hacer click fuera
    function handleClickOutside(e) {
        if (!isMenuOpen) return;

        const isClickInside = component.contains(e.target);

        if (!isClickInside) {
            closeMenu();
        }
    }

    // Cierra el menú con tecla Escape
    function handleEscapeKey(e) {
        if (e.key === 'Escape' && isMenuOpen) {
            closeMenu();
            shareBtn.focus();
        }
    }

    // Event Listeners
    shareBtn.addEventListener('click', toggleMenu);
    copyBtn.addEventListener('click', copyLinkToClipboard);

    // Detectar cuando el mouse entra al menú de redes
    socialMenu.addEventListener('mouseenter', () => {
        isMouseOverMenu = true;
        clearInactivityTimer();
    });

    // Detectar cuando el mouse sale del menú de redes
    socialMenu.addEventListener('mouseleave', () => {
        isMouseOverMenu = false;
        startInactivityTimer();
    });

    socialBtns.forEach(btn => {
        if (btn.dataset.network) {
            btn.addEventListener('click', handleSocialClick);
        }
    });

    document.addEventListener('click', handleClickOutside);
    document.addEventListener('keydown', handleEscapeKey);

    socialMenu.addEventListener('touchstart', () => {
        clearInactivityTimer();
    }, { passive: true });

    socialMenu.addEventListener('touchend', () => {
        startInactivityTimer();
    }, { passive: true });

    window.addEventListener('scroll', () => {
        if (isMenuOpen) {
            startInactivityTimer();
        }
    }, { passive: true });

    showComponent();
}

const initFloatingActionBarCollisions = () => {
    const fixedElement = document.querySelector('.component-floating-action-bar');
    if (!fixedElement) return false;

    // Obtener el valor de la variable CSS desde el elemento específico
    function getCSSVariableAsRGB(element, variableName) {
        const colorValue = getComputedStyle(element)
            .getPropertyValue(variableName)
            .trim();

        const tempDiv = document.createElement('div');
        tempDiv.style.color = colorValue;
        document.body.appendChild(tempDiv);
        const rgbColor = getComputedStyle(tempDiv).color;
        document.body.removeChild(tempDiv);

        return rgbColor;
    }

    // Obtener el porcentaje mínimo de colisión
    function getCSSVariable(element, variableName) {
        return getComputedStyle(element)
            .getPropertyValue(variableName)
            .trim();
    }

    // Calcular el área de intersección entre dos rectángulos
    function getIntersectionArea(rect1, rect2) {
        const xOverlap = Math.max(0, Math.min(rect1.right, rect2.right) - Math.max(rect1.left, rect2.left));
        const yOverlap = Math.max(0, Math.min(rect1.bottom, rect2.bottom) - Math.max(rect1.top, rect2.top));
        return xOverlap * yOverlap;
    }

    // Obtener configuración para ambos colores
    const targetColor1 = getCSSVariableAsRGB(fixedElement, '--target-color-1');
    const minCollisionPercent1 = parseFloat(getCSSVariable(fixedElement, '--min-collision-percent-1')) || 0;

    const targetColor2 = getCSSVariableAsRGB(fixedElement, '--target-color-2');
    const minCollisionPercent2 = parseFloat(getCSSVariable(fixedElement, '--min-collision-percent-2')) || 0;

    //console.log('Target color 1:', targetColor1, '- Min:', minCollisionPercent1 + '%');
    //console.log('Target color 2:', targetColor2, '- Min:', minCollisionPercent2 + '%');

    // Encontrar elementos con cada color específico
    const targets1 = [];
    const targets2 = [];

    document.querySelectorAll('.js-module:not(.component-floating-action-bar)').forEach(module => {
        const moduleBgColor = window.getComputedStyle(module).backgroundColor;

        // Verificar color 1
        if (moduleBgColor === targetColor1) {
            targets1.push(module);
        }
        // Verificar color 2
        if (moduleBgColor === targetColor2) {
            targets2.push(module);
        }

        // Buscar en descendientes
        const allDescendants = module.querySelectorAll('*');
        allDescendants.forEach(child => {
            const childBgColor = window.getComputedStyle(child).backgroundColor;

            if (childBgColor === targetColor1) {
                targets1.push(child);
            }
            if (childBgColor === targetColor2) {
                targets2.push(child);
            }
        });
    });

    //console.log('Elementos con color 1:', targets1.length);
    //console.log('Elementos con color 2:', targets2.length);

    // Función para calcular colisión con un conjunto de targets
    function calculateCollisionPercent(fixedRect, targets) {
        const fixedArea = fixedRect.width * fixedRect.height;
        let totalIntersectionArea = 0;

        targets.forEach(el => {
            const elemRect = el.getBoundingClientRect();
            const intersectionArea = getIntersectionArea(fixedRect, elemRect);
            totalIntersectionArea += intersectionArea;
        });

        return (totalIntersectionArea / fixedArea) * 100;
    }

    // Función para verificar colisiones
    function checkCollision() {
        const fixedRect = fixedElement.getBoundingClientRect();

        // Calcular colisión con color 1
        const collisionPercent1 = calculateCollisionPercent(fixedRect, targets1);

        // Calcular colisión con color 2
        const collisionPercent2 = calculateCollisionPercent(fixedRect, targets2);

        // Debug
        if (collisionPercent1 > 0) {
            //console.log('Colisión color 1:', collisionPercent1.toFixed(2) + '%');
        }
        if (collisionPercent2 > 0) {
            //console.log('Colisión color 2:', collisionPercent2.toFixed(2) + '%');
        }

        // Aplicar/remover clase 1
        if (collisionPercent1 >= minCollisionPercent1) {
            fixedElement.classList.add('colliding-1');
        } else {
            fixedElement.classList.remove('colliding-1');
        }

        // Aplicar/remover clase 2
        if (collisionPercent2 >= minCollisionPercent2) {
            fixedElement.classList.add('colliding-2');
        } else {
            fixedElement.classList.remove('colliding-2');
        }
    }

    // Usar requestAnimationFrame para optimizar performance
    let ticking = false;

    function onScroll() {
        if (!ticking) {
            requestAnimationFrame(() => {
                checkCollision();
                ticking = false;
            });
            ticking = true;
        }
    }

    // Escuchar el evento scroll
    window.addEventListener('scroll', onScroll, { passive: true });

    // Ejecutar check inicial
    requestAnimationFrame(() => {
        checkCollision();
    });
}

const initArchiveFilters = () => {
    const filterRadios = document.querySelectorAll('.component-filter-radio__input');
    if (!filterRadios.length) return;

    const radiosArray = Array.from(filterRadios);

    const applyFilter = (selectedValue) => {
        const currentURL = new URL(window.location.href);
        currentURL.searchParams.delete('search');

        if (selectedValue === 'all') {
            currentURL.searchParams.delete('filter');
        } else {
            currentURL.searchParams.set('filter', selectedValue);
        }

        window.location.href = currentURL.toString();
    };

    filterRadios.forEach((radio, index) => {
        radio.addEventListener('keydown', function (e) {
            const key = e.key;

            if (key === ' ' || key === 'Enter') {
                e.preventDefault();
                this.checked = true;
                applyFilter(this.value);
                return;
            }

            if (key === 'ArrowDown' || key === 'ArrowRight') {
                e.preventDefault();
                const nextIndex = (index + 1) % radiosArray.length;
                radiosArray[nextIndex].focus();
            } else if (key === 'ArrowUp' || key === 'ArrowLeft') {
                e.preventDefault();
                const prevIndex = (index - 1 + radiosArray.length) % radiosArray.length;
                radiosArray[prevIndex].focus();
            }
        });

        radio.addEventListener('change', function (e) {
            applyFilter(this.value);
        });
    });
};

const initArchiveSearch = () => {
    const searchForms = document.querySelectorAll('.archive-search-form');
    if (!searchForms.length) return;

    searchForms.forEach(form => {
        form.addEventListener('submit', function (e) {
            const searchInput = this.querySelector('input[name="search"]');
            if (searchInput && searchInput.value.trim() !== '') {
                const filterInput = this.querySelector('input[name="filter"]');
                if (filterInput) {
                    filterInput.remove();
                }
            }
        });
    });
};

const initLearnMoreToggles = () => {
    const learnMoreToggles = document.querySelectorAll('.js-learn-more-toggle');
    if (!learnMoreToggles.length) return;

    learnMoreToggles.forEach(toggle => {
        const originalIconHTML = toggle.querySelector('.btn__icon').innerHTML;

        toggle.addEventListener('click', function (e) {
            e.preventDefault();
            const wrapper = this.closest('.content-with-learn-more');
            const iconDiv = this.querySelector('.btn__icon');

            wrapper.classList.toggle('is-expanded');

            if (wrapper.classList.contains('is-expanded')) {
                this.querySelector('.btn__text').textContent = 'Read Less';
                if (iconDiv) {
                    iconDiv.innerHTML = '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.33333 8H12.6667" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
                }
            } else {
                this.querySelector('.btn__text').textContent = 'Read More';
                if (iconDiv) {
                    iconDiv.innerHTML = originalIconHTML;
                }
            }
        });
    });
};

const initOverlay = (params = {}) => {

    const sideOverlay = document.querySelector('.page-side-content-overlay');
    const sideContainer = document.querySelector('.page-side-content-overlay__container');
    const sideContent = document.querySelector('.page-side-content-overlay__content');
    const sidePreloader = document.querySelector('.page-side-content-overlay__preloader');
    const sideBackBtn = document.querySelector('.page-side-content-overlay__back-btn');
    let prevFocusedElement;
    let keyActive = false;

    if (!sideOverlay || !sideContainer || !sideContent || !sidePreloader) return;

    let activeRequest = null;

    /**
     * Sanitiza hash (#/slug)
     */
    const get_safe_hash = () => {
        const raw = window.location.hash || '';

        // Overlay cerrado → "#", "" o cualquier cosa sin "#/"
        if (!raw.startsWith('#/')) return null;

        let decoded;
        try {
            decoded = decodeURIComponent(raw.slice(2));
        } catch {
            return null;
        }

        decoded = decoded.trim().toLowerCase();

        // whitelist estricta
        if (!/^[a-z0-9/_-]+$/.test(decoded)) return null;

        return decoded;
    };

    /**
     * Fetch del contenido
     */
    const loadOverlayContent = async (slug) => {

        if (!slug) return;

        if (activeRequest) activeRequest.abort();
        activeRequest = new AbortController();

        sideContainer.setAttribute('aria-busy', 'true');
        //sideContent.innerHTML = '<div class="page-side-content-overlay__loader"></div>';
        sideContent.innerHTML = '';

        sideContent.classList.remove('page-side-content-overlay__content--loaded');
        sidePreloader.classList.remove('page-side-content-overlay__preloader--hidden');


        const backButtonDefault = sideContainer.querySelector('.single-statements__back-btn-wrapper a.btn');
        if (!!backButtonDefault) {
            backButtonDefault.remove();
        }

        sideOverlay.removeAttribute('aria-hidden');

        const basePath = window.location.pathname.replace(/\/$/, '');

        try {
            const res = await fetch(
                `${basePath}/${slug}/?mode=fetch`,
                {
                    signal: activeRequest.signal,
                    credentials: 'same-origin',
                    headers: {
                        'X-Requested-With': 'fetch',
                        'Accept': 'text/html'
                    }
                }
            );

            if (!res.ok) throw new Error('Fetch failed');

            const html = await res.text();

            sideContent.innerHTML = html;
            sideContainer.scrollTop = 0;
            sideContent.classList.add('page-side-content-overlay__content--loaded');
            sidePreloader.classList.add('page-side-content-overlay__preloader--hidden');

            if (params.onLoad) {
                params.onLoad({ overlay: sideOverlay, container: sideContainer, hash: slug });
            }

            requestAnimationFrame(() => {
                if (!keyActive) {
                    sideContainer.focus();
                    sideContainer.blur();
                }
                
                trapFocusInModal(sideOverlay);

                //
                sideContainer.querySelectorAll('.single-statements__media, .single-personnel__media, .single-policies__media, .single-new-yorkers__testimonial--video').forEach(el => {
                    const img = el.querySelector('img');
                    if (!!img) {
                        const image = new Image();
                        image.onload = () => {
                            el.classList.add('loaded');
                        }
                        image.src = img.getAttribute('src');
                    } else {
                        el.classList.add('loaded');
                    }
                });
                //
                const mediaData = [];
                sideContainer.querySelectorAll('.single-statements__media button, .single-personnel__media button, .single-policies__media button, .single-new-yorkers__testimonial--video button').forEach(el => {
                    const typeVideo = el.dataset.videoSrc != undefined;
                    if (typeVideo) {
                        mediaData.push({
                            type: 'video',
                            video: el.dataset.videoSrc,
                            poster: el.dataset.imgSrc,
                            aspectRatio: el.dataset.aspectRatio,
                            caption: el.dataset.caption ? el.dataset.caption : '',
                            autoplay: el.dataset.autoplay,
                        });
                    } else {
                        mediaData.push({
                            type: 'image',
                            image: el.dataset.imgSrc,
                            width: el.dataset.imgWidth,
                            height: el.dataset.imgHeight,
                            aspectRatio: el.dataset.aspectRatio,
                            caption: el.dataset.caption ? el.dataset.caption : '',
                            autoplay: false,
                        })
                    }
                    el.addEventListener('click', e => {
                        loadModalMediaGallery(mediaData, Number(el.dataset.index));
                    });
                });
                ;
                let copyTimeout;
                let copyLinkBtn = sideContainer.querySelector('.js-copy-link');
                if (copyLinkBtn) {
                    copyLinkBtn.addEventListener('click', e => {
                        navigator.clipboard.writeText(window.location.href);
                        copyLinkBtn.classList.add('copied');
                        clearTimeout(copyTimeout);
                        copyTimeout = setTimeout(() => {
                            copyLinkBtn.classList.remove('copied');
                        }, 1000);
                    });
                }

                //Print btn (solo activo en timeline overlay)
                let printBtn = sideContainer.querySelector('.js-print-btn');
                if (printBtn) {
                    const article = sideContent.querySelector('article');

                    //Helper: extraer título del post (truncado si es muy largo)
                    const getPostTitleForPrint = (maxChars) => {
                        const candidates = [
                            article ? article.querySelector('.single-personnel__name') : null,
                            article ? article.querySelector('.single-policies__title') : null,
                            article ? article.querySelector('.single-statements__statement') : null,
                        ];
                        let title = '';
                        for (let i = 0; i < candidates.length; i++) {
                            if (candidates[i] && candidates[i].textContent.trim()) {
                                title = candidates[i].textContent.trim().replace(/\s+/g, ' ');
                                break;
                            }
                        }
                        if (!title) {
                            const hash = String(window.location.hash || '');
                            const slugMatch = hash.match(/#\/?([^\/?#]+)/);
                            title = slugMatch && slugMatch[1] ? slugMatch[1].replace(/-/g, ' ') : 'Mamdani Monitor';
                        }
                        if (maxChars && title.length > maxChars) {
                            title = title.slice(0, maxChars - 1).trimEnd() + '…';
                        }
                        return title;
                    };

                    //Inyectar logo print-only al inicio del article (se oculta en pantalla via CSS)
                    if (article && !article.querySelector('.print-only-logo')) {
                        const logoUrl = (typeof themeVars !== 'undefined' && themeVars.themeUrl)
                            ? themeVars.themeUrl + '/assets/site-logo/logo-header.svg'
                            : '/wp-content/themes/adl-monitor/assets/site-logo/logo-header.svg';
                        const logoWrap = document.createElement('div');
                        logoWrap.className = 'print-only-logo';
                        logoWrap.innerHTML = '<img src="' + logoUrl + '" alt="Mamdani Monitor" />';
                        article.insertBefore(logoWrap, article.firstChild);
                    }

                    printBtn.addEventListener('click', e => {
                        //Cambiar document.title temporalmente para que el PDF descargado tome ese nombre
                        const originalTitle = document.title;
                        const postTitleLong = getPostTitleForPrint(80);
                        let siteName = 'Mamdani Monitor';
                        const sep = originalTitle.match(/\s[–-]\s(.+)/);
                        if (sep && sep[1]) {
                            siteName = sep[1].trim();
                        }
                        document.title = postTitleLong + ' - ' + siteName;

                        const restoreTitle = () => {
                            document.title = originalTitle;
                            window.removeEventListener('afterprint', restoreTitle);
                        };
                        window.addEventListener('afterprint', restoreTitle);
                        //Safety net por si afterprint no dispara (Safari)
                        setTimeout(restoreTitle, 5000);
                        window.print();
                    });
                }

                recurringTabKey.removeAllGroups();
                //define el elemento anterior para volver a hacerle focus al cerrar
                prevFocusedElement = document.activeElement;
                //aplica recurringTabKey a los elementos internos del overlay 
                let elements = Array.from(sideContainer.querySelectorAll('button, a:not(.btn), a.js-social-btn'));
                recurringTabKey.addGroup('overlay', elements);
                //hace focus en el backbtn
                sideBackBtn.focus();

            });

        } catch (err) {
            if (err.name === 'AbortError') return;

            console.error(err);
            sideContent.innerHTML =
                '<p class="overlay-error">Error loading content</p>';
        } finally {
            sideContainer.removeAttribute('aria-busy');
        }
    };

    /**
     * Abre / cierra overlay según el hash
     */
    const handleHashChange = () => {

        const safe_hash = get_safe_hash();

        if (safe_hash) {
            // OPEN
            const scrollY = window.scrollY || window.pageYOffset || 0;
            document.body.style.setProperty('--scroll-lock-top', `-${scrollY}px`);
            document.body.dataset.scrollLockY = scrollY;
            document.body.classList.add('page-side-content-overlay--visible');
            document.body.dataset.overlaySlug = safe_hash;

            // Animate back button after overlay transition completes (0.6s)
            if (sideBackBtn) {
                setTimeout(() => {
                    sideBackBtn.classList.add('rotate');
                }, 600);
            }

            if (params.onOpen) {
                params.onOpen({ overlay: sideOverlay, container: sideContainer, hash: safe_hash });
            }

            loadOverlayContent(safe_hash);

        } else {

            releaseFocusFromModal();

            // CLOSE
            const savedY = parseInt(document.body.dataset.scrollLockY || 0, 10);
            const prevBehavior = document.documentElement.style.scrollBehavior;
            document.documentElement.style.scrollBehavior = 'auto';
            document.body.classList.remove('page-side-content-overlay--visible');
            document.body.style.removeProperty('--scroll-lock-top');
            delete document.body.dataset.scrollLockY;
            window.scrollTo(0, savedY);
            document.documentElement.style.scrollBehavior = prevBehavior;
            delete document.body.dataset.overlaySlug;

            // Remove rotation from back button
            if (sideBackBtn) {
                sideBackBtn.classList.remove('rotate');
            }

            if (activeRequest) {
                activeRequest.abort();
                activeRequest = null;
            }

            if (params.onClose) {
                params.onClose();
            }

            //vuelve el focus al elemento anterior
            if (!!prevFocusedElement) {
                prevFocusedElement.focus();
            }else{
                let a = document.querySelectorAll('.statements-list a, .personnel-list a, .policies-list a, .block-timeline__content a');
                if(a.length){
                    a[0].focus();
                }
            }
            prevFocusedElement = undefined;//elimina instancia del elemento anterior

            sideContent.innerHTML = '';

            const modalMediaGalleryContentMedia = document.querySelector('.page-side-content-gallery-modal__content .content__media');
            if (!!modalMediaGalleryContentMedia) {
                modalMediaGalleryContentMedia.innerHTML = '';
            }
            document.body.classList.remove('page-side-content-gallery-modal--visible');

            sideOverlay.setAttribute('aria-hidden', true);

        }
    };

    /**
     * Cerrar overlay
     * 👉 solo cambiamos el hash
     */
    const closeOverlay = (e) => {
        if (e) e.preventDefault();
        window.location.hash = '#/';
    };

    if (sideBackBtn) {
        sideBackBtn.addEventListener('click', closeOverlay);
    }

    sideOverlay.addEventListener('click', closeOverlay);

    sideContainer.addEventListener('click', e => {
        e.stopPropagation();
    });

    window.addEventListener('hashchange', handleHashChange);

    document.addEventListener('keyup', e => {
        const isOverlay = document.body.classList.contains('page-side-content-overlay--visible');
        if (e.key == 'Escape' && isOverlay) {
            const galleryCloseButton = document.querySelector('.page-side-content-gallery-modal__close-btn');
            if (document.body.classList.contains('page-side-content-gallery-modal--visible') && !!galleryCloseButton) {
                galleryCloseButton.click();
            } else {
                closeOverlay();
            }
        } /* else if (e.key == 'Tab' && isOverlay && !sideContainer.contains(document.activeElement)) {
            //sideBackBtn.focus();
        } */
        keyActive = true;
    });
    document.addEventListener('mousedown', e => {
        keyActive = false;
    });

    // init
    handleHashChange();
};

const startGlobalTooltip = () => {


    const tooltip = document.getElementById('global-tooltip');
    if (!tooltip) return;

    const inner = tooltip.querySelector('.tooltip-inner');

    let active = false;
    const OFFSET_X = 5;
    const OFFSET_Y = 24;
    const PAD = 1;//8;

    function show(target) {
        const html = target.getAttribute('data-tooltip-html');
        const text = target.getAttribute('data-tooltip');
        if (target.getAttribute('data-tooltip-inline')) {

        }

        inner.innerHTML = html || text || '';
        if (target.getAttribute('data-tooltip-inline')) {
            tooltip.classList.add('is-inline');
        } else {
            tooltip.classList.remove('is-inline');
        }
        tooltip.classList.add('is-visible');
        tooltip.setAttribute('aria-hidden', 'false');
        active = true;
    }

    function hide() {
        tooltip.classList.remove('is-visible');
        tooltip.setAttribute('aria-hidden', 'true');
        active = false;
    }

    window.hideGlobalTooltip = () => {
        hide();
    }
    window.showGlobalTooltip = (param, inline = null) => {
        let text, html;
        let isInline = inline;
        if (typeof param === 'string') {
            text = param;
        } else if (!!param) {
            html = target.getAttribute('data-tooltip-html');
            text = target.getAttribute('data-tooltip');
        }
        inner.innerHTML = html || text || '';
        tooltip.classList.add('is-visible');
        if (isInline || target.getAttribute('data-tooltip-inline')) {
            tooltip.classList.add('is-inline');
        } else {
            tooltip.classList.remove('is-inline');
        }
        tooltip.setAttribute('aria-hidden', 'false');
        active = true;
    }

    function move(e) {
        if (!active) return;

        const tt = tooltip.getBoundingClientRect();
        const vw = window.innerWidth;
        const vh = window.innerHeight;

        let x = e.clientX + OFFSET_X;
        let y = e.clientY + OFFSET_Y;

        // flip horizontal
        if (x + tt.width > vw) {
            //x = e.clientX - tt.width - OFFSET_X;
        }

        // flip vertical
        if (y + tt.height > vh) {
            //y = e.clientY - tt.height - OFFSET_Y;
        }

        // clamp
        x = Math.max(PAD, Math.min(vw - tt.width - PAD, x));
        y = Math.max(PAD, Math.min(vh - tt.height - PAD, y));

        tooltip.style.left = `${x}px`;
        tooltip.style.top = `${y}px`;
    }

    document.addEventListener('mouseenter', e => {
        if (!e.target.closest) return;
        const target = e.target.closest('.has-tooltip');
        if (!target) return;
        show(target);
    }, true);

    document.addEventListener('mousemove', move);

    document.addEventListener('mouseout', e => {
        if (!active) return;
        if (!e.relatedTarget || !e.relatedTarget.closest('[data-tooltip],[data-tooltip-html]')) {
            hide();
        }
    });
};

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

const startScrambleTextFX = () => {
    if (isTouchDevice()) return false;
    const chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    function getRandomIndexes(length, ratio = 0.5, min = 4) {
        // palabras cortas → anima todo
        if (length <= min) {
            return Array.from({ length }, (_, i) => i);
        }
        const count = Math.max(min, Math.round(length * ratio));
        // usa set para evitar colisiones
        const indexes = new Set();
        // genera indices unicos aleatorios
        while (indexes.size < count) {
            indexes.add(Math.floor(Math.random() * length));
        }
        return Array.from(indexes).sort((a, b) => a - b);
    }
    function scrambleText(el, duration = 500, interval = 16.66) {
        const original = el.dataset.text;
        if (!original) return;
        const startTime = performance.now();
        // genera nuevos indices en cada hover
        const activeIndexes = getRandomIndexes(original.length, 0.5, 3);
        // targets y direcciones
        const targets = {};
        const directions = {}; // true = forward (A->Z), false = reverse (Z->A)
        activeIndexes.forEach(i => {
            const char = original[i].toUpperCase();
            const targetIndex = chars.indexOf(char);
            if (targetIndex !== -1) {
                targets[i] = targetIndex;
                // primera mitad del alfabeto (A-M) → anima desde Z
                // segunda mitad (N-Z) → anima desde A
                directions[i] = targetIndex >= 13;
            }
        });
        const timer = setInterval(() => {
            const elapsed = performance.now() - startTime;
            const progress = Math.min(elapsed / duration, 1);
            if (progress >= 1) {
                clearInterval(timer);
                el.textContent = original;
                return;
            }
            el.textContent = original.split("").map((char, i) => {
                // anima indices seleccionados
                if (!targets.hasOwnProperty(i)) return char;
                const target = targets[i];
                const isForward = directions[i];
                if (isForward) {
                    // A->B->C->...->target
                    const step = Math.floor(progress * (target + 1));
                    return chars[Math.min(step, target)];
                } else {
                    // Z->Y->X->...->target
                    const step = Math.floor(progress * (26 - target));
                    const currentIndex = Math.max(25 - step, target);
                    return chars[currentIndex];
                }
            }).join("");
        }, interval);
    }

    //delega mouseover desde el document
    /* document.addEventListener("pointerenter", e => {
        if (!e.target || !e.target.closest) return;  
        const btn = e.target.closest(".btn--scramble");
        if (!btn) return;
        scrambleText(btn, 300, 30);
    },true); */

    document.querySelectorAll('.btn--scramble:not(.btn)').forEach(el => {
        el.addEventListener('mouseenter', e => {
            scrambleText(el, 300, 30);
        });
    });
    document.querySelectorAll('.btn--scramble.btn').forEach(el => {
        const text = el.querySelector('.btn__text');
        text.dataset.text = el.dataset.text;
        el.addEventListener('mouseenter', e => {
            scrambleText(text, 300, 30);
        });
    });
};

function getDeviceType() {
  const ua = navigator.userAgent;
  const isIPad = /iPad/.test(ua) || 
    (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);

  const isIPhone = /iPhone/.test(ua);
  const isIPod = /iPod/.test(ua);

  const isAndroid = /Android/.test(ua);
  const isAndroidPhone = isAndroid && /Mobile/.test(ua);
  const isAndroidTablet = isAndroid && !/Mobile/.test(ua);

  if (isIPad) return 'ipad';
  if (isIPhone) return 'iphone';
  if (isIPod) return 'ipod';
  if (isAndroidPhone) return 'android-phone';
  if (isAndroidTablet) return 'android-tablet';

  return 'desktop';
}

const startCustomCursor = () => {

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const canHover = window.matchMedia('(hover: hover)').matches;
    const desktopDevice = getDeviceType() == 'desktop';

    if (prefersReducedMotion || !canHover || !desktopDevice) return;

    let cursorEl = document.getElementById('custom-cursor');
    if (!cursorEl) {
        cursorEl = document.createElement('div');
        cursorEl.id = 'custom-cursor';
        cursorEl.className = 'custom-cursor';
        document.body.appendChild(cursorEl);
    }

    const createCursor = (iconUrl) => {
        return `
            <div style="display: flex; flex-direction: column; align-items: center;">
                <img src="${iconUrl}" alt="" style="display: block;">
            </div>
        `;
    };

    const createTextCursor = (text) => {
        const arrow = `<svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.33 8H12.67M9 4.5L12.67 8L9 11.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="square" stroke-linejoin="miter"/></svg>`;
        return `
            <div class="custom-cursor__text">
                <span>${text}</span>
                ${arrow}
            </div>
        `;
    };

    const themeUrl = (typeof themeVars !== 'undefined' && themeVars.themeUrl)
        ? themeVars.themeUrl
        : '/wp-content/themes/adl-monitor';

    const CURSORS = {
        'open-media': createCursor(`${themeUrl}/assets/cursors/expand.svg`),
        'play-video': createCursor(`${themeUrl}/assets/cursors/play.svg`),
        'view-more': createCursor(`${themeUrl}/assets/cursors/view-more.svg`),
        'view-more-dark': createCursor(`${themeUrl}/assets/cursors/view-more-dark.svg`),
        'read-our-analysis': createTextCursor('Read our analysis'),
        'learn-more': createTextCursor('Learn more')
    };

    let isCursorActive = false;
    let lastMouseX = 0;
    let lastMouseY = 0;

    // Track mouse position
    document.addEventListener('mousemove', (e) => {
        lastMouseX = e.clientX;
        lastMouseY = e.clientY;

        if (!isCursorActive) return;

        requestAnimationFrame(() => {
            cursorEl.style.transform =
                `translate(${e.clientX}px, ${e.clientY}px) translate(-50%, -50%)`;
        });
    });

    const updateCursorState = () => {
        // Find element under current mouse position
        const element = document.elementFromPoint(lastMouseX, lastMouseY);
        const target = element ? element.closest('[data-cursor]') : null;

        if (!!target) {
            //
            const key = target.dataset.cursor;
            //
            if (CURSORS[key]) {
                // If cursor needs to be shown or updated
                if (cursorEl.innerHTML !== CURSORS[key] || cursorEl.style.display === 'none') {
                    // Update position immediately just in case
                    cursorEl.style.transform = `translate(${lastMouseX}px, ${lastMouseY}px) translate(-50%, -50%)`;

                    cursorEl.innerHTML = CURSORS[key];
                    cursorEl.style.display = 'block';
                    document.body.classList.add('cursor-active');
                    isCursorActive = true;
                }
                return;
            }
        }

        // If we reach here, we are not over a valid target, hide cursor if it was active
        if (isCursorActive) {
            cursorEl.style.display = 'none';
            document.body.classList.remove('cursor-active');
            isCursorActive = false;
        }
    };

    document.addEventListener('mouseover', (e) => {
        const target = e.target.closest('[data-cursor]');
        if (!target) return;

        const key = target.dataset.cursor;
        if (!CURSORS[key]) return;

        // Actualizar posición inmediatamente al entrar para evitar saltos
        cursorEl.style.transform = `translate(${e.clientX}px, ${e.clientY}px) translate(-50%, -50%)`;

        cursorEl.innerHTML = CURSORS[key];
        cursorEl.style.display = 'block';
        document.body.classList.add('cursor-active');
        isCursorActive = true;
    });

    document.addEventListener('mouseout', (e) => {
        const target = e.target.closest('[data-cursor]');
        if (!target) return;

        cursorEl.style.display = 'none';
        document.body.classList.remove('cursor-active');
        isCursorActive = false;
    });

    // Handle scroll to update cursor state
    let isScrolling = false;
    window.addEventListener('scroll', () => {
        if (!isScrolling) {
            window.requestAnimationFrame(() => {
                updateCursorState();
                isScrolling = false;
            });
            isScrolling = true;
        }
    }, { passive: true });
};


let gallery_abort_controller = null;
const loadModalMediaGallery = (data, index) => {

    // LIMPIEZA TOTAL ANTES DE VOLVER A BIND
    if (gallery_abort_controller) {
        gallery_abort_controller.abort();
    }
    gallery_abort_controller = new AbortController();
    const { signal } = gallery_abort_controller;

    const overlayContainer = document.querySelector('.page-side-content-overlay__container');
    const modalMediaGallery = document.querySelector('.page-side-content-gallery-modal');
    const container = modalMediaGallery.querySelector('.page-side-content-gallery-modal__container');
    const content = modalMediaGallery.querySelector('.page-side-content-gallery-modal__content');
    const contentMedia = modalMediaGallery.querySelector('.content__media');
    const contentBlock = modalMediaGallery.querySelector('.content__block');
    const caption = modalMediaGallery.querySelector('.content__caption');
    const captionText = modalMediaGallery.querySelector('.content__caption-text');
    const prevBtn = modalMediaGallery.querySelector('.page-side-content-gallery-modal__prev-btn');
    const nextBtn = modalMediaGallery.querySelector('.page-side-content-gallery-modal__next-btn');
    const closeBtn = modalMediaGallery.querySelector('.page-side-content-gallery-modal__close-btn');
    const num = modalMediaGallery.querySelector('.page-side-content-gallery-modal__num');

    let currentIndex = index;

    const resize = () => {
        const media = modalMediaGallery.querySelector('.media__element');
        if (!media || !captionText) return;
        const rect = media.getBoundingClientRect();
        /* 
        const padding = Math.min(180,Math.round((content.clientWidth - rect.width) / 2));
        captionText.style.padding = `0 ${padding}px`; 
        */
        let percent = 0;
        if (window.innerWidth >= 768) {
            percent = Math.min(45, (100 / content.clientWidth * (content.clientWidth - rect.width)) / 2);
        }
        captionText.style.padding = `0 ${percent}%`;
    }

    let loading = false;

    const addMedia = (i, image, isVideo, autoplay = false) => {
        loading = false;
        let playButtonHTML = '';
        let background = `background-image:url(${image})`;
        if (isVideo && autoplay) {
            background = "background-color:black";
            playButtonHTML = '<span class="font-body-md">Loading...</span>';
        } else if (isVideo && !autoplay) {
            playButtonHTML = `
            <button class="media__play-btn btn btn--primary btn--puffy btn--icon-after btn--icon-only btn--icon-fill">
                <div class="btn__holder">
                    <div class="btn__icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <polygon points="18.8 12 9.2 17.5 9.2 6.5 18.8 12"/>
                        </svg>
                    </div>
                </div>
            </button>
            `;
        }
        contentMedia.innerHTML = `
            <div class="media__wrapper">
                <div class="media__element" style="aspect-ratio:${data[i].aspectRatio}; ${background}">
                    ${playButtonHTML}
                </div>
            </div>
        `;
        if (isVideo && autoplay) {
            embedVideo(
                data[i].video,
                contentMedia.querySelector('.media__element'),
                {
                    autoplay: true,
                    muted: false
                }
            );
        } else if (isVideo) {
            contentMedia.querySelector('.media__play-btn').addEventListener('click', e => {
                embedVideo(
                    data[i].video,
                    contentMedia.querySelector('.media__element'),
                    {
                        autoplay: true,
                        muted: false
                    }
                );
            });
        }
        captionText.innerHTML = data[i].caption;
        requestAnimationFrame(() => {
            resize();
            requestAnimationFrame(() => {
                resize();
                contentBlock.classList.add('loaded');
            });
        });

        if (data.length > 1) {
            prevBtn.classList.remove('page-side-content-gallery-modal__prev-btn--hide');
            nextBtn.classList.remove('page-side-content-gallery-modal__next-btn--hide');
            num.textContent = (i + 1) + '/' + data.length;
        } else {
            prevBtn.classList.add('page-side-content-gallery-modal__prev-btn--hide');
            nextBtn.classList.add('page-side-content-gallery-modal__next-btn--hide');
            num.textContent = '';
        }
    }

    const changeMedia = (i) => {
        loading = true;
        contentBlock.classList.remove('loaded');
        contentMedia.innerHTML = '';
        currentIndex = i;
        let image;
        const isVideo = data[i].type == 'video';
        if (isVideo) {
            image = data[i].poster;
        } else {
            image = data[i].image;
        }
        addMedia(i, image, isVideo, data[i].autoplay);
        /*
        if(isVideo){
            image = data[i].poster;
        }else{
            image = data[i].image;
        } 
        if(image != ''){
            const imageObj = new Image();
            imageObj.onload = () => {
                addMedia(i, image, isVideo);
            }
            imageObj.src = image;
        }else{
            addMedia(i, image, isVideo);
        } 
        */
    };

    // todos los listeners usan el MISMO signal

    prevBtn.addEventListener('click', () => {
        if (loading) return false;
        currentIndex = (currentIndex - 1 + data.length) % data.length;
        changeMedia(currentIndex);
        recurringTabKey.removeAllGroups();
        requestAnimationFrame(() => {
            let elements = Array.from(modalMediaGallery.querySelectorAll('button, a'));
            recurringTabKey.addGroup('galleryModal', elements);
            prevBtn.focus();
        });
    }, { signal });

    nextBtn.addEventListener('click', () => {
        if (loading) return false;
        currentIndex = (currentIndex + 1) % data.length;
        changeMedia(currentIndex);
        recurringTabKey.removeAllGroups();
        requestAnimationFrame(() => {
            let elements = Array.from(modalMediaGallery.querySelectorAll('button, a'));
            recurringTabKey.addGroup('galleryModal', elements);
            nextBtn.focus();
        });
    }, { signal });

    closeBtn.addEventListener('click', () => {
        contentMedia.innerHTML = '';
        document.body.classList.remove('page-side-content-gallery-modal--visible');
        recurringTabKey.removeAllGroups();
        requestAnimationFrame(() => {
            const sideContainer = document.querySelector('.page-side-content-overlay__container');
            if (!!sideContainer && document.body.classList.contains('page-side-content-overlay--visible')) {
                //define el elemento anterior para volver a hacerle focus al cerrar
                //aplica recurringTabKey a los elementos internos del overlay 
                let elements = Array.from(sideContainer.querySelectorAll('button, a:not(.btn)'));
                recurringTabKey.addGroup('overlay', elements);
                //hace focus en el backbtn
                sideContainer.querySelector('.page-side-content-overlay__back-btn').focus();
            }
        });
    }, { signal });

    modalMediaGallery.addEventListener('click', () => {
        contentMedia.innerHTML = '';
        document.body.classList.remove('page-side-content-gallery-modal--visible');
    }, { signal });

    container.addEventListener('click', e => {
        e.stopPropagation();
    }, { signal });

    if (!!container && !!modalMediaGallery) {
        //aplica el mismo theme del overlay content
        for (let n = 1; n <= 4; n++) {
            modalMediaGallery.classList.remove('theme--' + n);
            if (overlayContainer.classList.contains('theme--' + n)) {
                modalMediaGallery.classList.add('theme--' + n);
            }
        }
    }

    window.addEventListener('resize', () => {
        resize();
    }, { signal });
    changeMedia(index);
    resize();

    document.body.classList.add('page-side-content-gallery-modal--visible');

    recurringTabKey.removeAllGroups();
    requestAnimationFrame(() => {
        let elements = Array.from(modalMediaGallery.querySelectorAll('button,a'));
        recurringTabKey.addGroup('galleryModal', elements);
        elements[0].focus();
    });

};


function embedVideo(url, container, options = {}) {
    const target =
        typeof container === 'string'
            ? document.querySelector(container)
            : container;

    if (!target || !url) return null;

    const { platform, videoId } = detectVideoPlatform(url);
    //if (!platform || !videoId) return null;

    const autoplay = options.autoplay ? 1 : 0;
    const muted = options.muted ? 1 : 0;

    if (!platform) {

        target.innerHTML = `
            <video width="100%" height="100%" autoplay>
                <source src="${url}" type="video/mp4">
            </video>
        `;

    } else {

        let embedUrl = '';

        switch (platform) {
            case 'youtube':
            case 'youtube_short':
                embedUrl = `https://www.youtube.com/embed/${videoId}?rel=0&autoplay=${autoplay}&mute=${muted}&playsinline=1`;
                break;

            case 'vimeo':
                embedUrl = `https://player.vimeo.com/video/${videoId}?autoplay=${autoplay}&muted=${muted}&playsinline=1`;
                break;

            case 'dailymotion':
                embedUrl = `https://www.dailymotion.com/embed/video/${videoId}?autoplay=${autoplay}&mute=${muted}&playsinline=1`;
                break;
        }

        target.innerHTML = `

            <iframe
                src="${embedUrl}"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowfullscreen
                loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin"
            ></iframe>
            
        `;

    }

    return { platform, videoId };
}

function detectVideoPlatform(url) {
    if (!url || typeof url !== 'string') {
        return { platform: null, videoId: null };
    }

    url = url.trim();

    // -------------------------
    // YOUTUBE SHORTS (PRIMERO)
    // -------------------------
    let match = url.match(
        /(?:https?:\/\/)?(?:www\.)?youtube\.com\/shorts\/([^?&/]+)/i
    );

    if (match) {
        return {
            platform: 'youtube_short',
            videoId: match[1],
        };
    }

    // -------------------------
    // YOUTUBE NORMAL
    // -------------------------
    match = url.match(
        /(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/watch\?v=|youtu\.be\/)([^?&/]+)/i
    );

    if (match) {
        return {
            platform: 'youtube',
            videoId: match[1],
        };
    }

    // -------------------------
    // VIMEO
    // -------------------------
    match = url.match(
        /(?:https?:\/\/)?(?:www\.)?vimeo\.com\/(?:video\/)?(\d+)/i
    );

    if (match) {
        return {
            platform: 'vimeo',
            videoId: match[1],
        };
    }

    // -------------------------
    // DAILYMOTION
    // -------------------------
    match = url.match(
        /(?:https?:\/\/)?(?:www\.)?dailymotion\.com\/video\/([^_/?]+)/i
    );

    if (match) {
        return {
            platform: 'dailymotion',
            videoId: match[1],
        };
    }

    return { platform: null, videoId: null };
}

const startDefaultSinglePages = () => {
    // incializa las media galleries de las single pages 
    // de policies & programs, statements, personnel y timeline
    // que entran by default (sin el hash)

    if (
        !document.body.classList.contains('type-policies-programs-single') &&
        !document.body.classList.contains('type-statements-single') &&
        !document.body.classList.contains('type-personnel-single') &&
        !document.body.classList.contains('type-timeline-single')
    ) {
        return false;
    }

    const article = document.querySelector('.main-content > article');
    const galleryModal = document.querySelector('.page-side-content-gallery-modal');
    let prevFocusedElement;

    requestAnimationFrame(() => {
        //
        document.querySelectorAll('.single-statements__media, .single-personnel__media, .single-policies__media, .single-new-yorkers__testimonial--video').forEach(el => {
            const img = el.querySelector('img');
            if (!!img) {
                const image = new Image();
                image.onload = () => {
                    el.classList.add('loaded');
                }
                image.src = img.getAttribute('src');
            } else {
                el.classList.add('loaded');
            }
        });
        //
        const mediaData = [];
        document.querySelectorAll('.single-statements__media button, .single-personnel__media button, .single-policies__media button, .single-new-yorkers__testimonial--video button').forEach(el => {
            const typeVideo = el.dataset.videoSrc != undefined;
            if (typeVideo) {
                mediaData.push({
                    type: 'video',
                    video: el.dataset.videoSrc,
                    poster: el.dataset.imgSrc,
                    aspectRatio: el.dataset.aspectRatio,
                    caption: el.dataset.caption ? el.dataset.caption : '',
                    autoplay: el.dataset.autoplay,
                });
            } else {
                mediaData.push({
                    type: 'image',
                    image: el.dataset.imgSrc,
                    width: el.dataset.imgWidth,
                    height: el.dataset.imgHeight,
                    aspectRatio: el.dataset.aspectRatio,
                    caption: el.dataset.caption ? el.dataset.caption : '',
                    autoplay: false,
                })
            }
            el.addEventListener('click', e => {
                prevFocusedElement = el;
                loadModalMediaGallery(mediaData, Number(el.dataset.index));

                //pisa el cambio de theme que aplica loadModalMediaGallery() cuando funciona con el hash
                if (!!article && !!galleryModal) {
                    for (let i = 1; i <= 4; i++) {
                        if (article.classList.contains('theme--' + i)) {
                            galleryModal.classList.add('theme--' + i);
                        }
                    }
                }
            });
        });
    });
    const galleryModalCLoseBtn = document.querySelector('.page-side-content-gallery-modal__close-btn');
    if (!!galleryModalCLoseBtn) {
        galleryModalCLoseBtn.addEventListener('click', e => {
            prevFocusedElement.focus();
            prevFocusedElement = null;
        });
    }
    document.addEventListener('keyup', e => {
        if (e.key == 'Escape' && document.body.classList.contains('page-side-content-gallery-modal--visible')) {
            galleryModal.click();
            prevFocusedElement.focus();
            prevFocusedElement = null;
        }
    });
    let copyTimeout;
    let copyLinkBtn = article.querySelector('.js-copy-link');
    if (copyLinkBtn) {
        copyLinkBtn.addEventListener('click', e => {
            navigator.clipboard.writeText(window.location.href);
            copyLinkBtn.classList.add('copied');
            clearTimeout(copyTimeout);
            copyTimeout = setTimeout(() => {
                copyLinkBtn.classList.remove('copied');
            }, 1000);
        });
    }

    let printBtn = article.querySelector('.js-print-btn');
    if (printBtn) {
        printBtn.addEventListener('click', e => {
            window.print();
        });
    }
}

const initOverlayNY = (params = {}) => {

    const nyOverlay = document.querySelector('.page-ny-overlay');
    const nyContainer = document.querySelector('.page-ny-overlay__container');
    const nyContent = document.querySelector('.page-ny-overlay__content');
    const nyPreloader = document.querySelector('.page-ny-overlay__preloader');
    const nyBackBtn = document.querySelector('.page-ny-overlay__back-btn');
    const nyNumber = document.querySelector('.page-ny-overlay__number');
    const nyNextBtn = document.querySelector('.page-ny-overlay__next-btn');
    const nyPrevBtn = document.querySelector('.page-ny-overlay__prev-btn');
    const nySubControls = document.querySelector('.page-ny-overlay__sub-controls');
    const nyShareOptions = document.querySelector('.page-ny-overlay__share-options');
    let prevFocusedElement;
    let keyActive = false;
    let nextLink;
    let prevLink;
    let prevType;

    if (!nyOverlay || !nyContainer || !nyContent || !nyPreloader) return;

    let activeRequest = null;

    function insertHash(url) {
        const parts = url.split('/');
        const index = parts[parts.length - 1] === '' ? parts.length - 2 : parts.length - 1;
        parts.splice(index, 0, '#');
        return parts.join('/');
    }

    nyNextBtn.addEventListener('click', e => {
        if(!nextLink || nextLink == '') return false;
        let url = nextLink;
        if(window.location.hash){
            url = insertHash(nextLink);
        }
        window.location = url;
    });
    nyPrevBtn.addEventListener('click', e => {
        if(!prevLink || prevLink == '') return false;
        let url = prevLink;
        if(window.location.hash){
            url = insertHash(prevLink);
        }
        window.location = url;
    });
    let prevMobileStatus = -1;
    function resizeControls(force, is_video){
        const isMobile = window.innerWidth < 1024;
        if(prevMobileStatus == isMobile && !force) return false;
        const isVideo = !!document.querySelector('.page-ny-overlay__container--type-video') || is_video;
        //if(prevMobileStatus == isMobile || !!document.querySelector('.page-ny-overlay__container--type-video')) return false;
        if(prevMobileStatus == isMobile && !force) return false;
        if(isMobile && !isVideo){
            nySubControls.classList.add('theme-secondary');
            nyShareOptions.classList.add('theme-secondary');
            document.querySelectorAll('.page-ny-overlay__controls a, .page-ny-overlay__controls button').forEach((el,i) => {
                if(i == 0){
                    el.classList.remove('btn--secondary');
                    el.classList.add('btn--primary');
                    el.classList.add('btn--unhoverable');
                }else{
                    el.classList.remove('btn--frosted');
                    el.classList.add('btn--secondary');
                }
                if(i >= 3){
                    el.classList.add('btn--unhoverable');
                }
            });
        }else if(isMobile && isVideo){
            nySubControls.classList.remove('theme-secondary');
            nyShareOptions.classList.remove('theme-secondary');
            document.querySelectorAll('.page-ny-overlay__controls a, .page-ny-overlay__controls button').forEach((el,i) => { 
                if(i == 0){
                    el.classList.add('btn--secondary');
                    el.classList.remove('btn--primary');
                    el.classList.remove('btn--unhoverable');
                }else{
                    el.classList.add('btn--frosted');
                    el.classList.remove('btn--secondary');
                }
                if(i >= 3){
                    el.classList.remove('btn--unhoverable');
                }
            });
        }else{
            nySubControls.classList.remove('theme-secondary');
            nyShareOptions.classList.remove('theme-secondary');
            document.querySelectorAll('.page-ny-overlay__controls a, .page-ny-overlay__controls button').forEach((el,i) => { 
                if(i == 0){
                    el.classList.add('btn--secondary');
                    el.classList.remove('btn--primary');
                    el.classList.remove('btn--unhoverable');
                }else{
                    el.classList.add('btn--frosted');
                    el.classList.remove('btn--secondary');
                }
                if(i >= 3){
                    el.classList.remove('btn--unhoverable');
                }
            });
        }

        const currrentThemeIsBlue600 = !!document.querySelector('.page-ny-overlay__content.theme--1.theme--mode-bright') && isMobile;
        if(currrentThemeIsBlue600){
            nyBackBtn.classList.add('blue-900');
        }else{
            nyBackBtn.classList.remove('blue-900')
        }

        prevMobileStatus = isMobile;
    }
    window.addEventListener('resize',resizeControls);
    resizeControls();

    document.querySelector('.page-ny-overlay__share-btn').addEventListener('click', e => {
        // Detectar si es un dispositivo móvil real
        const mobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)
            || (navigator.maxTouchPoints && navigator.maxTouchPoints > 2);

        // Si es móvil y soporta Web Share API, usar share nativo
        if (mobile && navigator.share) {
            navigator.share({
                title: document.title,
                text: document.querySelector('meta[name="description"]')?.content || '',
                url: window.location.href.split('#/').join('').split('#').join('')
            });
        }else{
            document.body.classList.toggle('page-ny-share-options--expanded');
        }
        requestAnimationFrame(() => {
            resetFocusables();
        });
        
    });
    document.querySelectorAll('.page-ny-overlay__share-options a, .page-ny-overlay__share-options button, .page-ny-overlay__controls').forEach(el => {
        el.addEventListener('click', e => {
            e.stopPropagation();
        });
    });
    document.querySelector('.page-ny-overlay__container').addEventListener('click', e => {
        document.body.classList.remove('page-ny-share-options--expanded');
        resetFocusables();
    });

    let copyTimeout;
    let copyLinkBtn = nyContainer.querySelector('.page-ny-overlay__copy-link-btn');
    copyLinkBtn.addEventListener('click', e => {
        navigator.clipboard.writeText(String(window.location).split('#/').join(''));
        copyLinkBtn.classList.add('copied');
        if(!!document.querySelector('.single-new-yorkers[data-type="video"]')){
            copyLinkBtn.classList.add('is-video');
        }
        clearTimeout(copyTimeout);
        copyTimeout = setTimeout(() => {
            copyLinkBtn.classList.remove('copied','is-video');
        },1000);
    });

    const resetFocusables = () => {
        recurringTabKey.removeAllGroups();
        //aplica recurringTabKey a los elementos internos del overlay 
        let elements = Array.from(nyContainer.querySelectorAll('button,a')).filter(a => {
            return window.getComputedStyle(a).visibility !== 'hidden';
        });
        recurringTabKey.addGroup('overlay', elements);
    }

    /**
     * Sanitiza hash (#/slug)
     */
    const get_safe_hash = () => {
        const raw = window.location.hash || '';

        // Overlay cerrado → "#", "" o cualquier cosa sin "#/"
        if (!raw.startsWith('#/')) return null;

        let decoded;
        try {
            decoded = decodeURIComponent(raw.slice(2));
        } catch {
            return null;
        }

        decoded = decoded.trim().toLowerCase();

        // whitelist estricta
        if (!/^[a-z0-9/_-]+$/.test(decoded)) return null;

        return decoded;
    };

    /**
     * Fetch del contenido
     */
    const loadOverlayContent = async (slug) => {

        if (!slug) return;

        if (activeRequest) activeRequest.abort();
        activeRequest = new AbortController();

        nyContainer.setAttribute('aria-busy', 'true');
        //nyContent.innerHTML = '<div class="page-ny-overlay__loader"></div>';
        nyContent.innerHTML = '';

        nyContent.classList.remove('page-ny-overlay__content--loaded');
        nyPreloader.classList.remove('page-ny-overlay__preloader--hidden');

        /* nyContent.firstElementChild.style.transition = 'none';
        nyContent.firstElementChild.style.opacity = 0; */


        const backButtonDefault = nyContainer.querySelector('.single-statements__back-btn-wrapper a.btn');
        if(!!backButtonDefault){
            backButtonDefault.remove();
        }

        const basePath = window.location.pathname.replace(/\/$/, '');

        try {
            const res = await fetch(
                `${basePath}/${slug}/?mode=fetch`,
                {
                    signal: activeRequest.signal,
                    credentials: 'same-origin',
                    headers: {
                        'X-Requested-With': 'fetch',
                        'Accept': 'text/html'
                    }
                }
            );

            if (!res.ok) throw new Error('Fetch failed');

            const html = await res.text();

            nyContent.innerHTML = html;
            nyContainer.scrollTop = 0;
            nyContent.classList.add('page-ny-overlay__content--loaded');
            nyPreloader.classList.add('page-ny-overlay__preloader--hidden');

            if (params.onLoad) {
                params.onLoad({ overlay: nyOverlay, container: nyContainer, hash: slug });
            }

            requestAnimationFrame(() => {
                if (!keyActive) {
                    nyContainer.focus();
                    nyContainer.blur();
                }
                const singleNy = nyContent.querySelector('.single-new-yorkers');
                nyNumber.textContent = Number(singleNy.dataset.index) + 1;
                nextLink = singleNy.dataset.next;
                prevLink = singleNy.dataset.prev;
                
                requestAnimationFrame(() => {
                    //si cambia de type y no es mobile mete delay para la transition de w y h

                    if(prevType == singleNy.dataset.type){
                        nyContent.firstElementChild.style.transition = `opacity 0.8s 0.1s`;
                    }else{
                        nyContent.firstElementChild.style.transition = `opacity 0.6s 0.4s`;
                    }
                    nyContent.firstElementChild.style.opacity = 1;
                    prevType = singleNy.dataset.type;
                    //

                    //
                    //nyContent.classList.remove('theme--1', 'theme--3');
                    nyContent.classList.remove('theme--1','theme--2','theme--3','theme--4','theme--mode-light','theme--mode-bright','theme--mode-dark');
                    if(singleNy.dataset.type == 'image'){
                        //
                        //--- usa el theme blanco
                        nyContent.classList.add('theme--1','theme--mode-light');
                        /* 
                        //--- usa el theme de la caja
                        let currentPost;
                        document.querySelectorAll('.new-yorkers-item__testimonial.new-yorkers-item__testimonial--image').forEach(el => {
                            const a = el.querySelector('a');
                            if(!!a && a.getAttribute('href').indexOf(window.location.hash.split('#').join('')) !== -1){
                                currentPost = el.querySelector('.testimonial-image-wrapper');
                            }
                        });
                        if(!!currentPost){
                            nyContent.classList.add(...[...currentPost.classList].filter(cls => cls.startsWith('theme--')));
                        }else{
                            nyContent.classList.add('theme--1','theme--mode-bright');
                        } 
                        */
                    }else if(singleNy.dataset.type == 'text'){
                        //
                        let currentPost;
                        document.querySelectorAll('.new-yorkers-item__testimonial.new-yorkers-item__testimonial--text').forEach(el => {
                            const a = el.querySelector('a');
                            if(!!a && a.getAttribute('href').indexOf(window.location.hash.split('#').join('')) !== -1){
                                currentPost = el;
                            }
                        });
                        if(!!currentPost){
                            nyContent.classList.add(...[...currentPost.classList].filter(cls => cls.startsWith('theme--')));
                        }else{
                            nyContent.classList.add('theme--1','theme--mode-bright');
                        }
                    }
                    if(singleNy.dataset.type == 'video'){
                        resizeControls(true, true);
                        //   
                        import('./ny-video-player.js?v=015')
                        .then(module => {
                            // Extraemos la clase del export default
                            const UniversalVideoPlayer = module.default;   
                            const currentPlayer = new UniversalVideoPlayer(nyContent);
                            // Inicializa el player segun segun el la plataforma (youTube, Vimeo, videoHTML)
                            const youtubeRegex = /(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|shorts\/|.*[?&]v=))([\w-]+)/;
                            const vimeoRegex = /(?:vimeo\.com\/(?:.*\/)?|player\.vimeo\.com\/video\/)(\d+)/;
                            const url = singleNy.dataset.videoMode == 'url' ? singleNy.dataset.videoUrl : singleNy.dataset.videoFile;
                            //
                            if (youtubeRegex.test(url)) {
                                currentPlayer.init({
                                    type: 'youtube',
                                    id: url.match(youtubeRegex)[1],
                                    title: singleNy.dataset.videoTitle,
                                    poster: singleNy.dataset.videoPoster,
                                    subs: singleNy.dataset.videoSubs != '' ? JSON.parse(singleNy.dataset.videoSubs) : []
                                });
                            }else if (vimeoRegex.test(url)) {
                                currentPlayer.init({
                                    type: 'vimeo',
                                    id: url.match(vimeoRegex)[1],
                                    title: singleNy.dataset.videoTitle,
                                    poster: singleNy.dataset.videoPoster,
                                    subs: singleNy.dataset.videoSubs != '' ? JSON.parse(singleNy.dataset.videoSubs) : []
                                });
                            }else{
                                currentPlayer.init({
                                    type: 'html5',
                                    url: url,
                                    title: singleNy.dataset.videoTitle,
                                    poster: singleNy.dataset.videoPoster,
                                    subs: singleNy.dataset.videoSubs != '' ? JSON.parse(singleNy.dataset.videoSubs) : []
                                });
                            }
                        })
                        .catch((err) =>{
                            console.error("Error cargando el player:", err);
                        });
                    }

                    setTimeout(() => {
                        nyContent.firstElementChild.style.transition = `opacity 0.8s 0.1s`;
                        nyContent.firstElementChild.style.opacity = 1;
                        resetFocusables();
                        let iframe = nyContent.querySelector('iframe');
                        if(!!iframe){
                            iframe.setAttribute('tabindex', -1);
                        }
                    },300)

                });

                nyContainer.classList.remove(
                    'page-ny-overlay__container--type-video', 
                    'page-ny-overlay__container--type-image', 
                    'page-ny-overlay__container--type-text',
                );
                nyContainer.classList.add(`page-ny-overlay__container--type-${singleNy.dataset.type}`);

                recurringTabKey.removeAllGroups();
                //define el elemento anterior para volver a hacerle focus al cerrar
                prevFocusedElement = document.activeElement;
                resetFocusables();
                if(!nyContainer.contains(prevFocusedElement)){
                    nyBackBtn.focus();
                }
                

            });

        } catch (err) {
            if (err.name === 'AbortError') return;

            console.error(err);
            nyContent.innerHTML =
                '<p class="overlay-error">Error loading content</p>';
        } finally {
            nyContainer.removeAttribute('aria-busy');
        }
    };

    /**
     * Abre / cierra overlay según el hash
     */
    const handleHashChange = () => {
        const safe_hash = get_safe_hash();

        if (safe_hash) {
            // OPEN
            document.body.classList.add('page-ny-overlay--visible');
            document.body.dataset.overlaySlug = safe_hash;

            // Animate back button after overlay transition completes (0.6s)
            if (nyBackBtn) {
                setTimeout(() => {
                    nyBackBtn.classList.add('rotate');
                }, 600);
            }

            if (params.onOpen) {
                params.onOpen({ overlay: nyOverlay, container: nyContainer, hash: safe_hash });
            }


            nyContent.removeAttribute('aria-hidden');

            loadOverlayContent(safe_hash);
            
            trapFocusInModal(nyOverlay);

        } else {

            releaseFocusFromModal();

            // CLOSE
            document.body.classList.remove('page-ny-overlay--visible');
            document.body.classList.remove('page-ny-share-options--expanded');
            delete document.body.dataset.overlaySlug;

            // Remove rotation from back button
            if (nyBackBtn) {
                nyBackBtn.classList.remove('rotate');
            }

            if (activeRequest) {
                activeRequest.abort();
                activeRequest = null;
            }

            if (params.onClose) {
                params.onClose();
            }

            //vuelve el focus al elemento anterior
            if (!!prevFocusedElement) {
                prevFocusedElement.focus();
            }
            prevFocusedElement = undefined;//elimina instancia del elemento anterior

            nyContent.innerHTML = '';

            nyContent.setAttribute('aria-hidden', true);

        }
    };

    /**
     * Cerrar overlay
     * 👉 solo cambiamos el hash
     */
    const closeOverlay = (e) => {
        if (e) e.preventDefault();
        window.location.hash = '#/';
    };

    if (nyBackBtn) {
        nyBackBtn.addEventListener('click', closeOverlay);
    }

    //nyOverlay.addEventListener('click', closeOverlay);
    nyOverlay.addEventListener('click', e => {
        document.body.classList.remove('page-ny-share-options--expanded');
        
        closeOverlay();
        resetFocusables();
        //releaseFocusFromModal
    });

    nyContainer.addEventListener('click', e => {
        e.stopPropagation();
    });

    window.addEventListener('hashchange', handleHashChange);

    document.addEventListener('keyup', e => {
        const isOverlay = document.body.classList.contains('page-ny-overlay--visible');
        if (isOverlay && e.key == 'Escape') {
            closeOverlay();
        }else if (isOverlay && (e.key == 'ArrowUp' || e.key == 'ArrowRight')) {
            nyNextBtn.click();
        }else if (isOverlay && (e.key == 'ArrowDown' || e.key == 'ArrowLeft')) {
            nyPrevBtn.click();
        }
        
        /* else if (e.key == 'Tab' && isOverlay && !nyContainer.contains(document.activeElement)) {
            //nyBackBtn.focus();
        } */
        keyActive = true;
    });
    document.addEventListener('mousedown', e => {
        keyActive = false;
    });

    // init
    handleHashChange();
};

const startDefaultSinglePagesNY = () => {
        
    // incializa las single pages new-yorkers
    // que entran by default (sin el hash)

    if(!document.body.classList.contains('type-new-yorkers-single')) return false;

    function insertHash(url) {
        const parts = url.split('/');
        const index = parts[parts.length - 1] === '' ? parts.length - 2 : parts.length - 1;
        parts.splice(index, 0, '#');
        return parts.join('/');
    }
    const nextButton = document.querySelector('.page-ny-overlay__next-btn');
    if(!!nextButton){
        nextButton.addEventListener('click', e => {
            e.preventDefault();
            window.location = insertHash(nextButton.getAttribute('href'));
        });
    }
    const prevButton = document.querySelector('.page-ny-overlay__prev-btn');
    if(!!prevButton){
        prevButton.addEventListener('click', e => {
            e.preventDefault();
            window.location = insertHash(prevButton.getAttribute('href'));
        });
    }
    const nySubControls = document.querySelector('.page-ny-overlay__sub-controls');
    const nyShareOptions = document.querySelector('.page-ny-overlay__share-options');
    let prevMobileStatus = -1;
    function resizeControls(){
        const isMobile = window.innerWidth < 1024;
        const isVideo = !!document.querySelector('.page-ny-overlay__container--type-video');
        
        //if(prevMobileStatus == isMobile || !!document.querySelector('.page-ny-overlay__container--type-video')) return false;
        if(prevMobileStatus == isMobile) return false;
        
        if(isMobile && !isVideo){
            nySubControls.classList.add('theme-secondary');
            nyShareOptions.classList.add('theme-secondary');
            document.querySelectorAll('.page-ny-overlay__controls a, .page-ny-overlay__controls button').forEach((el,i) => {
                if(i == 0){
                    el.classList.remove('btn--secondary');
                    el.classList.add('btn--primary');
                    el.classList.add('btn--unhoverable');
                }else{
                    el.classList.remove('btn--frosted');
                    el.classList.add('btn--secondary');
                }
                if(i >= 3){
                    el.classList.add('btn--unhoverable');
                }
            });
        }else if(isMobile && isVideo){
            nySubControls.classList.remove('theme-secondary');
            nyShareOptions.classList.remove('theme-secondary');
            document.querySelectorAll('.page-ny-overlay__controls a, .page-ny-overlay__controls button').forEach((el,i) => { 
                if(i == 0 || i >= 3){
                    el.classList.remove('btn--unhoverable');
                }
            });
        }else{
            nySubControls.classList.remove('theme-secondary');
            nyShareOptions.classList.remove('theme-secondary');
            document.querySelectorAll('.page-ny-overlay__controls a, .page-ny-overlay__controls button').forEach((el,i) => { 
                if(i == 0){
                    el.classList.add('btn--secondary');
                    el.classList.remove('btn--primary');
                    el.classList.remove('btn--unhoverable');
                }else{
                    el.classList.add('btn--frosted');
                    el.classList.remove('btn--secondary');
                }
                if(i >= 3){
                    el.classList.remove('btn--unhoverable');
                }
            });
        }
        prevMobileStatus = isMobile;
    }
    
    let copyTimeout;
    let copyLinkBtn = document.querySelector('.page-ny-overlay__copy-link-btn');
    copyLinkBtn.addEventListener('click', e => {
        navigator.clipboard.writeText(String(window.location).split('#/').join(''));
        copyLinkBtn.classList.add('copied');
        if(!!document.querySelector('.single-new-yorkers[data-type="video"]')){
            copyLinkBtn.classList.add('is-video');
        }
        clearTimeout(copyTimeout);
        copyTimeout = setTimeout(() => {
            copyLinkBtn.classList.remove('copied','is-video');
        },1000);
    });

    
    const singleNyVideo = document.querySelector('.single-new-yorkers[data-type="video"]');
    if(!singleNyVideo){
        window.addEventListener('resize',resizeControls);
        resizeControls();
    }else{
        resizeControls(true, true);
        //   
        import('./ny-video-player.js')
        .then(module => {
            // Extraemos la clase del export default
            const UniversalVideoPlayer = module.default;   
            const currentPlayer = new UniversalVideoPlayer(singleNyVideo);
            // Inicializa el player segun segun el la plataforma (youTube, Vimeo, videoHTML)
            const youtubeRegex = /(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|shorts\/|.*[?&]v=))([\w-]+)/;
            const vimeoRegex = /(?:vimeo\.com\/(?:.*\/)?|player\.vimeo\.com\/video\/)(\d+)/;
            const url = singleNyVideo.dataset.videoMode == 'url' ? singleNyVideo.dataset.videoUrl : singleNyVideo.dataset.videoFile;
            //
            if (youtubeRegex.test(url)) {
                currentPlayer.init({
                    type: 'youtube',
                    id: url.match(youtubeRegex)[1],
                    title: singleNyVideo.dataset.videoTitle,
                    poster: singleNyVideo.dataset.videoPoster,
                    subs: singleNyVideo.dataset.videoSubs != '' ? JSON.parse(singleNyVideo.dataset.videoSubs) : []
                });
            }else if (vimeoRegex.test(url)) {
                currentPlayer.init({
                    type: 'vimeo',
                    id: url.match(vimeoRegex)[1],
                    title: singleNyVideo.dataset.videoTitle,
                    poster: singleNyVideo.dataset.videoPoster,
                    subs: singleNyVideo.dataset.videoSubs != '' ? JSON.parse(singleNyVideo.dataset.videoSubs) : []
                });
            }else{
                currentPlayer.init({
                    type: 'html5',
                    url: url,
                    title: singleNyVideo.dataset.videoTitle,
                    poster: singleNyVideo.dataset.videoPoster,
                    subs: singleNyVideo.dataset.videoSubs != '' ? JSON.parse(singleNyVideo.dataset.videoSubs) : []
                });
            }
            setTimeout(() => {
                resetTabs();
                let iframe = document.querySelector('iframe');
                if(!!iframe){
                    iframe.setAttribute('tabindex', -1);
                }
            }, 500);
        })
    }
    

    document.querySelector('.page-ny-overlay__share-btn').addEventListener('click', e => {
        // Detectar si es un dispositivo móvil real
        const mobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)
            || (navigator.maxTouchPoints && navigator.maxTouchPoints > 2);

        // Si es móvil y soporta Web Share API, usar share nativo
        if (mobile && navigator.share) {
            navigator.share({
                title: document.title,
                text: document.querySelector('meta[name="description"]')?.content || '',
                url: window.location.href.split('#/').join('').split('#').join('')
            });
        }else{
            document.body.classList.toggle('page-ny-share-options--expanded');
        }
    });
    document.querySelectorAll('.page-ny-overlay__share-options a, .page-ny-overlay__share-options button, .page-ny-overlay__controls').forEach(el => {
        el.addEventListener('click', e => {
            e.stopPropagation();
        });
    });
    document.addEventListener('click', e => {
        document.body.classList.remove('page-ny-share-options--expanded');
    });

    function resetTabs() {
        //Deshabilitar navegación por teclado de todos los elementos
        const elementosInteractivos = 'button, a, input, select, textarea, [tabindex]:not([tabindex="-1"])';
        document.querySelectorAll(elementosInteractivos).forEach(el => {
            // Guardamos el valor original por si necesitamos restaurarlo luego
            el.dataset.oldTabindex = el.getAttribute('tabindex') || '0';
            el.setAttribute('tabindex', '-1');
        });

        //habilitar navegación por teclado de los elementos de la single page
        const controls = document.querySelectorAll('.page-ny-overlay__controls a, .page-ny-overlay__controls button, .video-controls button');
        controls.forEach(el => {
            el.removeAttribute('tabindex');
        });
    }

    setTimeout(() => {
        //Forzar el scroll al inicio
        window.scrollTo({
            top: 0,
            left: 0,
        });
        resetTabs();
        document.querySelector('.page-ny-overlay__back-btn').focus();
    }, 100);
}

const FOCUSABLE_SELECTOR = `
  a[href],
  area[href],
  input:not([disabled]):not([type="hidden"]),
  select:not([disabled]),
  textarea:not([disabled]),
  button:not([disabled]),
  iframe,
  object,
  embed,
  [contenteditable],
  [tabindex]:not([tabindex="-1"])
`;
let disabled_focus_elements = [];
function trapFocusInModal(modal) {

    const all_focusables = document.querySelectorAll(FOCUSABLE_SELECTOR);
    const modal_focusables = modal.querySelectorAll(FOCUSABLE_SELECTOR);

    setTimeout(() => {
        all_focusables.forEach(el => {
    
            if (!modal.contains(el) && modal !== el) {
            const prev_tabindex = el.getAttribute('tabindex');
            disabled_focus_elements.push({ el, prev_tabindex });

            el.setAttribute('tabindex', '-1');
            el.setAttribute('aria-hidden', 'true');
            }
        });

        modal.removeAttribute('aria-hidden');

        // foco inicial
        if (modal_focusables.length) {
            //modal_focusables[0].focus();
        }
    },1);
    
}
function releaseFocusFromModal() {
  disabled_focus_elements.forEach(({ el, prev_tabindex }) => {
    if (prev_tabindex === null) {
      el.removeAttribute('tabindex');
    } else {
      el.setAttribute('tabindex', prev_tabindex);
    }
    el.removeAttribute('aria-hidden');
  });
  disabled_focus_elements = [];
}


function initArchivePrint() {
    const buttons = document.querySelectorAll('.js-archive-print');
    if (!buttons.length) return;

    const ajaxUrl = (typeof window.ajaxurl !== 'undefined' && window.ajaxurl)
        ? window.ajaxurl
        : '/wp-admin/admin-ajax.php';

    let isPrinting = false;
    let printContainer = null;

    function cleanup() {
        if (printContainer && printContainer.parentNode) {
            printContainer.parentNode.removeChild(printContainer);
        }
        printContainer = null;
        document.body.classList.remove('is-archive-printing');
        isPrinting = false;
    }

    window.addEventListener('afterprint', () => {
        if (isPrinting) cleanup();
    });

    buttons.forEach(btn => {
        btn.addEventListener('click', async (e) => {
            e.preventDefault();
            if (isPrinting) return;

            const postType = btn.getAttribute('data-post-type') || '';
            const archiveTitle = btn.getAttribute('data-archive-title') || '';
            if (!postType) return;

            const params = new URLSearchParams(window.location.search);
            const search = params.get('search') || '';
            const filter = params.get('filter') || '';

            const actionMap = {
                'statements': 'archive_print_statements',
                'personnel': 'archive_print_personnel',
                'policies-programs': 'archive_print_policies'
            };
            const action = actionMap[postType];
            if (!action) return;

            btn.classList.add('is-loading');
            btn.disabled = true;

            try {
                const body = new URLSearchParams();
                body.append('action', action);
                body.append('search', search);
                body.append('filter', filter);
                body.append('archive_title', archiveTitle);

                const response = await fetch(ajaxUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: body.toString()
                });

                if (!response.ok) throw new Error('Print fetch failed');
                const html = await response.text();

                printContainer = document.createElement('div');
                printContainer.className = 'archive-print-output';
                printContainer.setAttribute('data-post-type', postType);
                printContainer.innerHTML = html;
                document.body.appendChild(printContainer);

                document.body.classList.add('is-archive-printing');
                isPrinting = true;

                requestAnimationFrame(() => {
                    setTimeout(() => {
                        window.print();
                        setTimeout(() => { if (isPrinting) cleanup(); }, 1000);
                    }, 50);
                });
            } catch (err) {
                console.error('Archive print error:', err);
                cleanup();
            } finally {
                btn.classList.remove('is-loading');
                btn.disabled = false;
            }
        });
    });
}

export { startGlobalTooltip, initOverlay, initOverlayNY, initGlobalBehaviors, safeURL, initArchiveFilters, initArchiveSearch, initLearnMoreToggles };