import {initOverlay} from '../../globals.js';
const startModule = (block)=>{
    //
    block.classList.add('loaded');
    //
    const scroller = block.querySelector('.block-timeline__scroller');
    const items = block.querySelectorAll('.block-timeline__item');
    if(!items.length || !scroller) return false;
    const btnLeft = block.querySelector('.block-timeline__btn-left');
    if(!!btnLeft){
        btnLeft.addEventListener('click', e => {
            scroller.scrollBy({
                left: -(window.innerWidth/4*3),
                behavior: 'smooth'
            });
        });
    }
    const btnRight = block.querySelector('.block-timeline__btn-right');
    if(!!btnRight){
        btnRight.addEventListener('click', e => {
            scroller.scrollBy({
                left: window.innerWidth/4*3,
                behavior: 'smooth'
            });
        });
    }
    if(!!btnLeft && !!btnRight){
        const scrollControl = () => {
            if(scroller.scrollLeft <= 0){
                btnLeft.disabled = true;
            }else{
                btnLeft.disabled = false;
            }
            if(scroller.scrollLeft + scroller.clientWidth >= scroller.scrollWidth){
                btnRight.disabled = true;
            }else{
                btnRight.disabled = false;
            }
        }
        scrollControl();
        scroller.addEventListener('scroll',scrollControl);
        window.addEventListener('resize',scrollControl);
    }
    //

    scroller.addEventListener('click', e => {
        // Buscamos si el click fue en un <a> o dentro de uno
        const el = e.target.closest('a');
        // Si existe el elemento y está dentro de nuestro scroller
        if (el && scroller.contains(el)) {
            e.preventDefault();
            const href = el.getAttribute('href').split('/timeline/').join('/timeline/#/');
            // Redirigir
            window.location.href = href;
        }
    });

}

export {startModule};