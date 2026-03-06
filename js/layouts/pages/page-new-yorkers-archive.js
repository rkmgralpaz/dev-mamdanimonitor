import { initOverlayNY } from '../../globals.js?v=015';
const startModule = (block) => {
    //

    block.classList.add('loaded');

    //

    const rewriteNYSlug = 'new-yorkers-in-their-own-words';

    const isIphone = (/iP(ad|hone|od)/.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1));
    if(isIphone){
      block.classList.add('is-iphone');
    }


    block.addEventListener('click', e => {
        const a = e.target.closest('a');

       /* if(e.target.classList.contains('new-yorkers-item__testimonial--text')){
            selecciona el theme del post clickeado;
            window.currentNyTestimonialTheme = [...e.target.classList].filter(cls => cls.startsWith('theme'));
       } */

        if(e.target.nodeName == 'A'){
            let href = e.target.getAttribute('href').split(`/${rewriteNYSlug}/`).join(`/${rewriteNYSlug}/#/`).split('#/#/').join('#/');
            e.preventDefault();
            e.stopPropagation();
            window.location = href;
            return false;
        }
        if(e.target.nodeName == 'BUTTON' || e.target.classList.contains('new-yorkers-item__testimonial--text') || e.target.classList.contains('new-yorkers-item__testimonial--image') || e.target.classList.contains('testimonial-quote-box')){
            let a = e.target.closest('.item').querySelector('a');
            let href = a.getAttribute('href').split(`/${rewriteNYSlug}/`).join(`/${rewriteNYSlug}/#/`).split('#/#/').join('#/');
            e.preventDefault();
            e.stopPropagation();
            window.location = href;
            return false;
        }

        if(e.target.classList.contains('new-yorkers-item__testimonial--text') || !!e.target.closest('.new-yorkers-item__testimonial--text') || !!e.target.querySelector('.new-yorkers-item__testimonial--text')){
            
        }
    });

    block.addEventListener('transitionend', (e) => {
        const quoteBox = e.target.closest('.testimonial-quote-box');
        if (!quoteBox) return;

        if (e.target !== quoteBox) return; // 🔥 evita hijos

        if(!e.target.closest('[data-cursor="view-more-dark"]')) return;

        //if (e.propertyName !== 'width' || quoteBox.clientWidth < 150) return;

        if (e.propertyName !== 'width') return;

        window.dispatchEvent(new Event('scroll'));
    });
    

    if(!isIphone){
      add_videos_to_observer(block);
    }

    /* 
    block.querySelectorAll('.item').forEach(el => {
        let a = el.querySelector('a');
        let item = el.querySelector('.new-yorkers-item__testimonial');
        let button = el.querySelector('button');
        let href = a.getAttribute('href').split(`/${rewriteNYSlug}/`).join(`/${rewriteNYSlug}/#/`).split('#/#/').join('#/');
        a.addEventListener('click', e => {
            e.preventDefault();
            e.stopPropagation();
            window.location = href;
        });
        if(!!button){
            button.addEventListener('click', e => {
                a.click();
            });
        }else if(!!item){
            item.addEventListener('click', e => {
                a.click();
            });
        }
    });
    block.querySelectorAll('a').forEach(el => {
        
    }); 
    */

    //inicializa el contenido overlay, hashchange, etc
    initOverlayNY({
        onOpen: (event) => {
            event.container.classList.add('theme--1');
        }
    });

}

const add_videos_to_observer = (block) => {
  

  const reduce_motion_mq = window.matchMedia("(prefers-reduced-motion: reduce)");
  let reduce_motion_active = reduce_motion_mq.matches;

  const observer = new IntersectionObserver((entries) => {
    if (reduce_motion_active) {
      entries.forEach((entry) => entry.target.pause());
      return;
    }

    if (document.fullscreenElement) return;

    entries.forEach((entry) => {
      const video = entry.target;

      if (entry.isIntersecting) {
        video.play().catch(() => {});
      } else {
        video.pause();
      }
    });
  }, {
    threshold: 0.1,
    rootMargin: "150px 0px 150px 0px",
  });

  function force_pause_all() {
    block.querySelectorAll("video").forEach((video) => video.pause());
  }

  function observe_video(video) {
    if (!(video instanceof HTMLVideoElement)) return;
    if (video.dataset.io_observed === "1") return;

    video.dataset.io_observed = "1";
    observer.observe(video);

    if (reduce_motion_active) video.pause();
  }

  // change listener
  const on_change = (e) => {
    reduce_motion_active = e.matches;
    if (reduce_motion_active) force_pause_all();
  };

  if (reduce_motion_mq.addEventListener) {
    reduce_motion_mq.addEventListener("change", on_change);
  } else {
    reduce_motion_mq.addListener(on_change);
  }

  // función pública
  return function add_videos_to_observer(container = block) {
    if (!container) return;
    container.querySelectorAll("video:not([data-io-observed='1'])").forEach(observe_video);
  };
}

export { startModule };