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

    const statementsList = block.querySelector('.statements-list');
    const items = [];
    block.querySelectorAll('.statement-item').forEach(el => {
        items.push(el);
    });

    statementsList.addEventListener('click', e => {

        // Buscamos si el click fue en un <a> o dentro de uno
        const el = e.target.closest('a');

        if(el.classList.contains('component-label')){
            return false;
        }

        // Ignorar el botón clear search
        if (e.target.closest('.archive-list__clear-search')) {
            return;
        }

        // Si existe el elemento y está dentro de nuestro scroller
        if (el && statementsList.contains(el)) {
            e.preventDefault();
            let href;
            if (filter) {
                href = el.getAttribute('href').split('/statements/').join(`/statements/?${filter}#/`);
            } else {
                href = el.getAttribute('href').split('/statements/').join('/statements/#/');
            }
            href = href.split('#/#/').join('#/');
            window.location = href;
        }
    });

    /* 
    
    block.querySelectorAll('.statement-item__permalink').forEach(el => {
        let href;
        if(filter){
            href = el.getAttribute('href').split('/statements/').join(`/statements/?${filter}#/`);
        }else{
            href = el.getAttribute('href').split('/statements/').join('/statements/#/');
        }
        href = href.split('#/#/').join('#/');
        const btn = el.querySelector('.btn');
        el.addEventListener('click', e => {
            e.preventDefault();
            //
            window.location = href;
        });
        if(!!btn){
            el.addEventListener('mouseover', e => {
                btn.classList.add('hover')
            });
            el.addEventListener('mouseleave', e => {
                btn.classList.remove('hover')
            });
        }
    }); 
    
    */
    //inicializa el contenido overlay, hashchange, etc
    initOverlay({
        onOpen: (event) => {
            event.container.classList.add('theme--2');
        }
    });
    //
    //evita que se seleccione mal el filtro actual
    window.addEventListener('load', syncArchiveFiltersFromURL);
    // Back / Forward cache
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) {
            syncArchiveFiltersFromURL();
        }
    });

    //

    const loadMoreBtn = block.querySelector('.statement-list__load-more-btn');
    if (!loadMoreBtn || !statementsList) return false;
    const maxNumPages = 2;//Number(items[0].dataset.mnp);
    let page = 1;
    let loading = false;

    loadMoreBtn.addEventListener('click', () => {
        if (loading) return;
        loading = true;

        page++;
       
        loadMoreBtn.querySelector('.btn__text').textContent = 'Loading';

        const params = new URLSearchParams();
        params.append('action', 'load_statements');
        params.append('pn', page);

        let ajaxurl = String(window.location.origin + window.location.pathname);
        if(ajaxurl.indexOf('?') !== -1){
            ajaxurl += '&action=load_statements&pn='+page;
        }else{
            ajaxurl += '?action=load_statements&pn='+page;
        }

        fetch(ajaxurl, {
            method: 'GET',
            credentials: 'same-origin',
            //body: params
        })
            .then(response => {
                
                if (!response.ok) {
                    throw new Error('Error en la red');
                }
                // Usamos .text() en lugar de .json()
                return response.text();
            })
            .then(html => {
                if (html) {
                    
                    //document.getElementById('tu-contenedor').innerHTML = html;

                    statementsList.insertAdjacentHTML('beforeend', html);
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