import { initOverlay } from '../../globals.js?v=015';
const startModule = (block) => {
    //
    block.classList.add('loaded');

    //inicializa el contenido overlay, hashchange, etc

    const footer = document.querySelector('.footer');

    const items = [];//acá se van a ir agregando los nuevos items con el load more
    block.querySelectorAll('.block-timeline__item').forEach(el => {
        items.push(el);
    });
    let hasOverlayTheme = false;// variable para prevenir cuando entras directo a un single con hash sin que se haya cargado en la lista con el Load More btn
    initOverlay({
        onOpen: (event) => {
            const currentURL = String(window.location).split('#/').join('').replace(/^https?:/, '');
            let currentTheme = '';
            items.forEach(el => {
                const itemHref = (el.getAttribute('href') || '').replace(/^https?:/, '');
                if (itemHref === currentURL) {
                    currentTheme = el.dataset.theme;
                    hasOverlayTheme = true;
                    return false;
                }
            });
            const themes = ['theme--1', 'theme--2', 'theme--3', 'theme--4'];
            event.container.classList.remove(...themes);
            if (currentTheme) {
                event.container.classList.add(currentTheme);
            }
        },
        onLoad: (event) => {
            //
            //prevenir cuando entras directo a un single con hash sin que se haya cargado en la lista con el Load More btn
            if(!hasOverlayTheme){
                const themes = ['theme--1', 'theme--2', 'theme--3', 'theme--4'];
                event.container.classList.remove(...themes);
                let currentTheme;
                if(!!event.container.querySelector('.single-personnel')){
                    currentTheme = 'theme--3';
                }else if(!!event.container.querySelector('.single-statement')){
                    currentTheme = 'theme--2';
                }else if(!!event.container.querySelector('.single-policies')){
                    currentTheme = 'theme--4';
                }
                if (currentTheme) {
                    event.container.classList.add(currentTheme);
                    hasOverlayTheme = true;
                }
            }
        }
    });

    const header = block.querySelector('.page-timeline-archive__header');
    const scroller = block.querySelector('.block-timeline__scroller');

    if (header && scroller) {

        let rafID = null;

        const scrollerVerticalCenter = () => {
            rafID = null;

            let space;

            if (window.innerWidth < 700) {
                space = 50;
            } else {
                const offset = 0; // compensación botones flotantes
                const bbox = header.getBoundingClientRect();
                const ptop = parseInt(getComputedStyle(block).paddingTop, 10) || 0;

                space = Math.max(
                    40,
                    (window.innerHeight - (ptop + bbox.height + scroller.clientHeight + offset)) / 2
                );
            }

            header.style.marginBottom = `${space}px`;
        };

        const onResize = () => {
            if (rafID !== null) return;
            rafID = requestAnimationFrame(scrollerVerticalCenter);
        };

        window.addEventListener('resize', onResize, { passive: true });

        // Primera ejecución
        scrollerVerticalCenter();
    }


    //

    const maxNumPages = Number(items[0].dataset.mnp);
    const loadMoreBtn = block.querySelector('.block-timeline__load-more-btn');
    if(!loadMoreBtn) return false;
    let page = 1;
    let loading = false;
    loadMoreBtn.addEventListener('click', () => {
        if (loading) return;
        loading = true;

        page++;

        loadMoreBtn.querySelector('.btn__text').textContent = 'Loading';

        const params = new URLSearchParams();
        params.append('action', 'load_timeline');
        params.append('pn', page);

        let ajaxurl = String(window.location.origin + window.location.pathname);
        console.log(ajaxurl);
        if(ajaxurl.indexOf('?') !== -1){
            ajaxurl += '&action=load_timeline&pn='+page;
        }else{
            ajaxurl += '?action=load_timeline&pn='+page;
        }
        console.log(ajaxurl);

        fetch(ajaxurl, {
            method: 'GET',
            credentials: 'same-origin',
            //body: params
        })
        .then(response => {
            // 
            if (!response.ok) {
                throw new Error('Error en la red');
            }
            // Usamos .text() en lugar de .json()
            return response.text(); 
        })
        .then(html => {
            if (html) {
                
                //document.getElementById('tu-contenedor').innerHTML = html;
                loadMoreBtn.parentNode.insertAdjacentHTML('beforebegin', html); 
                block.querySelectorAll('[data-animate]:not(.animate-loaded)').forEach((el) => {
                    observer.observe(el);
                    items.push(el);
                });
                /* const evento = new Event('scroll');
                scroller.dispatchEvent(evento); */
                scroller.scrollBy({
                    left: items[0].clientWidth*2, // Suma el ancho de 2 items a la posición actual
                    behavior: 'smooth'
                });
                loadMoreBtn.querySelector('.btn__text').textContent = 'Load More';
            }
        })
        .catch(error => console.error('Hubo un problema:', error))
        .finally(() => {
            loading = false;
            if(maxNumPages == page){
                loadMoreBtn.parentNode.remove();
            }
        });
    });
    const observer = new IntersectionObserver((entries,obs) => {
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

    if(maxNumPages < 2){
        loadMoreBtn.remove();
    }


    //

    const controls = block.querySelector('.block-timeline__controls');
    if(!!controls){
        const controlsBtn = controls.querySelectorAll('button');
        const observerControls = new IntersectionObserver((entries,obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    controls.classList.add('block-timeline__controls--hide');
                    controlsBtn.forEach(el => {
                        el.setAttribute('inert', '');
                    });
                } else {
                    controls.classList.remove('block-timeline__controls--hide');
                    controlsBtn.forEach(el => {
                        el.removeAttribute('inert', '');
                    });
                }
            })
        }, {
            rootMargin: '0px 0px -30px 0px',
        });
        observerControls.observe(footer);
    }
}

export { startModule };