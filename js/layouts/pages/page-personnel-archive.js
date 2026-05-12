import { initOverlay } from '../../globals.js?v=015';
const startModule = (block) => {
    //
    block.classList.add('loaded');
    //
    let filter = '';
    let params = String(window.location).split('?');
    if (params[1]) {
        filter = params[1]
    }

    const personnelList = block.querySelector('.personnel-list');
    const items = [];
    block.querySelectorAll('.personnel-item').forEach(el => {
        items.push(el);
    });

    const ua = navigator.userAgent.toLowerCase();
    const touchDevice = (/iphone/.test(ua)) || (/ipad/.test(ua)) || (/android/.test(ua));
    document.body.insertAdjacentHTML('beforeend',`
        <div id="personnel__mouseover-image" class="personnel__mouseover-image">
        <div class="mouseover-image__img"></div>
        </div>
    `);    
    const mouseoverImage = document.getElementById('personnel__mouseover-image');
    const mouseoverImageImg = mouseoverImage.firstElementChild;
    let mouseX = 0;
    let mouseY = 0;
    function mouseoverImagePosition() {
        mouseoverImage.style.top = `${mouseY}px`;
        mouseoverImage.style.left = `${mouseX}px`;
    }
    document.addEventListener('mousemove',e => {
        mouseY = e.pageY - window.scrollY;
        mouseX = e.pageX;
        mouseoverImagePosition();
    });
    window.addEventListener('scroll',e => {
        mouseoverImagePosition();
        mouseoverImage.classList.remove('personnel__mouseover-image--visible');
    });

    
    personnelList.addEventListener('mouseover', e => {
        // Buscamos si el click fue en un <a> o dentro de uno
        const el = e.target.closest('a');

        if(!el || el.classList.contains('component-label')){
            return false;
        }

        // Ignorar el botón clear search
        if (e.target.closest('.archive-list__clear-search')) {
            return;
        }

        // Si existe el elemento y está dentro de nuestro scroller
        if (el && personnelList.contains(el) && el.dataset.image != '') {
            if(el.classList.contains('loaded')){
                mouseoverImageImg.style.backgroundImage = `url(${el.dataset.image})`;
                mouseoverImageImg.classList.add('mouseover-image__img--loaded');
            }else{
                let img = new Image();
                img.onload = () => {
                    el.classList.add('loaded');
                    mouseoverImageImg.style.backgroundImage = `url(${el.dataset.image})`;
                    mouseoverImageImg.classList.add('mouseover-image__img--loaded');
                }
                img.src = el.dataset.image
            }
            mouseoverImage.classList.add('personnel__mouseover-image--visible');
            el.style.cursor = 'none';
        }
    });
    personnelList.addEventListener('mouseout', e => {
        // Buscamos si el click fue en un <a> o dentro de uno
        const el = e.target.closest('a');

        if(!el || el.classList.contains('component-label')){
            return false;
        }

        // Ignorar el botón clear search
        if (e.target.closest('.archive-list__clear-search')) {
            return;
        }

        // Si existe el elemento y está dentro de nuestro scroller
        if (el && personnelList.contains(el)) {
            mouseoverImage.classList.remove('personnel__mouseover-image--visible');
            mouseoverImageImg.classList.remove('mouseover-image__img--loaded');
            el.removeAttribute('style');
            mouseoverImageImg.removeAttribute('style');
        }
    });

    personnelList.addEventListener('click', e => {
        // Buscamos si el click fue en un <a> o dentro de uno
        const el = e.target.closest('a');

        if(!el || el.classList.contains('component-label')){
            return false;
        }

        // Ignorar el botón clear search
        if (e.target.closest('.archive-list__clear-search')) {
            return;
        }

        // Si existe el elemento y está dentro de nuestro scroller
        if (el && personnelList.contains(el)) {
            e.preventDefault();
            let href;
            if (filter) {
                href = el.getAttribute('href').split('/personnel/').join(`/personnel/?${filter}#/`);
            } else {
                href = el.getAttribute('href').split('/personnel/').join('/personnel/#/');
            }
            href = href.split('#/#/').join('#/');
            window.location = href;
        }
    });

    /* 
    block.querySelectorAll('.personnel-item a').forEach(el => {
        let href;
        if(filter){
            href = el.getAttribute('href').split('/personnel/').join(`/personnel/?${filter}#/`);
        }else{
            href = el.getAttribute('href').split('/personnel/').join('/personnel/#/');
        }
        href = href.split('#/#/').join('#/');
        el.addEventListener('click', e => {
            e.preventDefault();
            //
            window.location = href;
        });
    }); 
    */
    //inicializa el contenido overlay, hashchange, etc
    initOverlay({
        onOpen: (event) => {
            event.container.classList.add('theme--3');
        }
    });
    //
    //
    //evita que se seleccione mal el filtro actual
    window.addEventListener('load', syncArchiveFiltersFromURL);
    // Back / Forward cache
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) {
            syncArchiveFiltersFromURL();
        }
    });

    const loadMoreBtn = block.querySelector('.personnel-list__load-more-btn');
    if (!loadMoreBtn || !personnelList) return false;
    const maxNumPages = Number(items[0].dataset.mnp);
    let page = 1;
    let loading = false;
    loadMoreBtn.addEventListener('click', () => {
        if (loading) return;
        loading = true;

        page++;

        loadMoreBtn.querySelector('.btn__text').textContent = 'Loading';

        const params = new URLSearchParams();
        params.append('action', 'load_personnel');
        params.append('pn', page);

        let ajaxurl = String(window.location.origin + window.location.pathname);
        if(ajaxurl.indexOf('?') !== -1){
            ajaxurl += '&action=load_personnel&pn='+page;
        }else{
            ajaxurl += '?action=load_personnel&pn='+page;
        }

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
                    personnelList.insertAdjacentHTML('beforeend', html);
                    block.querySelectorAll('[data-animate]:not(.animate-loaded)').forEach((el) => {
                        observer.observe(el);
                        items.push(el);
                    });
                    /* window.scrollBy({
                        top: items[0].clientHeight, // Suma el alto de 1 item a la posición actual
                        behavior: 'smooth'
                    }); */
                    loadMoreBtn.querySelector('.btn__text').textContent = 'Load More';
                }
            })
            .catch(error => console.error('Have a problem:', error))
            .finally(() => {
                loading = false;
                if (maxNumPages == page) {
                    loadMoreBtn.remove();
                }
            });
    });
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

    if (maxNumPages < 2) {
        loadMoreBtn.remove();
    }
}

function syncArchiveFiltersFromURL() {
    const params = new URLSearchParams(window.location.search);
    const filter = params.get('filter') || 'all';
    // busca todos los radios de filtros (cualquier post_type)
    document.querySelectorAll('.archive-filters input[type="radio"]').forEach(input => {
        input.checked = (input.value === filter);
    });
}

export { startModule };