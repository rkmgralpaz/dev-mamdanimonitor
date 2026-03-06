/**
 * Single Blog - Main Nav Theme Switch
 * Detecta cuando el main-nav deja de estar sobre el header del blog
 * y cambia su tema de bright a light
 */

const startModule = (block) => {
    const mainNav = document.querySelector('.main-nav');
    const blogHeader = document.querySelector('.single-blog__header');

    if (!mainNav || !blogHeader) return;

    const logoContainer = mainNav.querySelector('.main-nav__logo a');
    if (!logoContainer) return;

    // Obtener el path del template directory desde el DOM o construirlo
    const getTemplatePath = () => {
        // Buscar si hay algún script que tenga la ruta del tema
        const themeScripts = Array.from(document.querySelectorAll('script[src*="/themes/adl-monitor/"]'));
        if (themeScripts.length > 0) {
            const scriptSrc = themeScripts[0].src;
            return scriptSrc.substring(0, scriptSrc.indexOf('/js/'));
        }
        // Fallback: construir desde window.location
        return window.location.origin + '/app/public/wp-content/themes/adl-monitor';
    };

    const templateDir = getTemplatePath();
    const logoLight = `${templateDir}/assets/site-logo/logo-header.svg`;
    const logoBright = `${templateDir}/assets/site-logo/logo-header-white-2.svg`;

    // Cache de SVGs
    let logoLightSVG = null;
    let logoBrightSVG = null;

    // Pre-cargar ambos logos
    const preloadLogos = async () => {
        try {
            const [lightResponse, brightResponse] = await Promise.all([
                fetch(logoLight),
                fetch(logoBright)
            ]);
            logoLightSVG = await lightResponse.text();
            logoBrightSVG = await brightResponse.text();
        } catch (err) {
            console.error('Error pre-cargando logos:', err);
        }
    };

    // Cambiar logo
    const changeLogo = (useBright) => {
        if (!logoContainer) return;

        if (useBright && logoBrightSVG) {
            logoContainer.innerHTML = logoBrightSVG;
        } else if (!useBright && logoLightSVG) {
            logoContainer.innerHTML = logoLightSVG;
        }
    };

    // Observer para detectar cuando el header sale del viewport
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // El header está visible -> tema bright (blanco)
                    mainNav.classList.remove('theme--mode-light');
                    mainNav.classList.add('theme--mode-bright');
                    changeLogo(true);
                } else {
                    // El header NO está visible -> tema light (oscuro)
                    mainNav.classList.remove('theme--mode-bright');
                    mainNav.classList.add('theme--mode-light');
                    changeLogo(false);
                }
            });
        },
        {
            threshold: 0,
            rootMargin: '-80px 0px 0px 0px'
        }
    );

    // Pre-cargar logos y luego iniciar observer
    preloadLogos().then(() => {
        observer.observe(blogHeader);
    });
};

export { startModule };
