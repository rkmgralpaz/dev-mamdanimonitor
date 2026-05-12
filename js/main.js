import { safeURL, initGlobalBehaviors, initArchiveFilters, initArchiveSearch, initLearnMoreToggles } from "./globals.js?v=016";

const doc = document;
const win = window;

doc.addEventListener('DOMContentLoaded', () => {

    safeURL.init();

    window.baseURL = String(window.location).split(window.location.host)[0] + window.location.host + '/';

    document.fonts.ready.then((fontFaceSet) => {
        document.body.classList.add('fonts-loaded');

        document.body.classList.add('fadein');

        const siteVersion = win.siteVersion || '1.0.0';

        const config = {
            mainSelector: '.js-module',
            jsModules: [
                { selector: '.page-single-blog', src: './layouts/pages/page-single-blog.js?ver=' + siteVersion },
                { selector: '.page-new-yorkers-archive', src: './layouts/pages/page-new-yorkers-archive.js?ver=' + siteVersion },
                { selector: '.page-statements-archive', src: './layouts/pages/page-statements-archive.js?ver=' + siteVersion },
                { selector: '.page-policies-archive', src: './layouts/pages/page-policies-archive.js?ver=' + siteVersion },
                { selector: '.page-personnel-archive', src: './layouts/pages/page-personnel-archive.js?ver=' + siteVersion },
                { selector: '.page-timeline-archive', src: './layouts/pages/page-timeline-archive.js?ver=' + siteVersion },
                { selector: '.block-hero-dashboard', src: './layouts/blocks/block-hero-dashboard.js?ver=' + siteVersion },
                { selector: '.block-hero-dashboard-v2', src: './layouts/blocks/block-hero-dashboard-v2.js?ver=' + siteVersion },
                { selector: '.block-timeline', src: './layouts/blocks/block-timeline.js?ver=' + siteVersion },
                { selector: '.block-microbanner', src: './layouts/blocks/block-microbanner.js?ver=' + siteVersion },
                { selector: '.block-nl-subscription-banner', src: './layouts/blocks/block-nl-subscription-banner.js?ver=' + siteVersion },
                { selector: '.block-on-picture-content', src: './layouts/blocks/block-on-picture-content.js?ver=' + siteVersion },
                { selector: '.component-videos-gallery', src: './layouts/components/component-videos-gallery.js?ver=' + siteVersion },
                { selector: '.block-row-of-videos', src: './layouts/blocks/block-row-of-videos.js?ver=' + siteVersion },
                { selector: '.block-slideshow', src: './layouts/blocks/block-slideshow.js?ver=' + siteVersion },
                { selector: '.block-slideshow-with-text', src: './layouts/blocks/block-slideshow-with-text.js?ver=' + siteVersion },
                { selector: '.block-index-bar', src: './layouts/blocks/block-index-bar.js?ver=' + siteVersion },
                { selector: '.block-hero', src: './layouts/blocks/block-hero.js?ver=' + siteVersion },
                { selector: '.block-items-list', src: './layouts/blocks/block-items-list.js?ver=' + siteVersion },
                { selector: '.block-content-layout-3', src: './layouts/blocks/block-content-layout-3.js?ver=' + siteVersion },
                { selector: '.block-features-with-image', src: './layouts/blocks/block-features-with-image.js?ver=' + siteVersion },
                { selector: '.block-features-in-a-row', src: './layouts/blocks/block-features-in-a-row.js?ver=' + siteVersion },
                { selector: '.component-feature-atom', src: './layouts/components/component-feature-atom.js?ver=' + siteVersion },
                { selector: '.component-buttons', src: './layouts/components/component-buttons.js?ver=' + siteVersion },
                { selector: '.search-modal', src: './layouts/components/search-modal.js?ver=' + siteVersion },
                { selector: '.block-banner', src: './layouts/blocks/block-banner.js?ver=' + siteVersion },
                { selector: '.block-banner-w-img', src: './layouts/blocks/block-banner-w-img.js?ver=' + siteVersion },
                { selector: '.block-banner-on-picture', src: './layouts/blocks/block-banner-on-picture.js?ver=' + siteVersion },
                { selector: '.block-grid-of-cards', src: './layouts/blocks/block-grid-of-cards.js?ver=' + siteVersion },
                { selector: '.block-media', src: './layouts/blocks/block-media.js?ver=' + siteVersion },
                { selector: '.component-accordion', src: './layouts/components/component-accordion.js?ver=' + siteVersion },
                { selector: '.component-media', src: './layouts/components/component-media.js?ver=' + siteVersion },
                { selector: '.component-card-large', src: './layouts/components/component-card-large.js?ver=' + siteVersion },
                { selector: '.component-card-small', src: './layouts/components/component-card-small.js?ver=' + siteVersion },

                { selector: '.component-loading', src: './layouts/components/component-loading.js?ver=' + siteVersion },
                { selector: '.component-image-text-split', src: './layouts/components/component-image-text-split.js?ver=' + siteVersion },
                { selector: '.page-single-people', src: './layouts/pages/page-single-people.js?ver=' + siteVersion },
                { selector: '.component-custom-select', src: './layouts/components/component-custom-select.js?ver=' + siteVersion },
                { selector: '.block-past-fellows', src: './layouts/blocks/block-past-fellows.js?ver=' + siteVersion },
                { selector: '.block-related-people', src: './layouts/blocks/block-related-people.js?ver=' + siteVersion },
                { selector: '.component-people-card', src: './layouts/components/component-people-card.js?ver=' + siteVersion },
                { selector: '.page-archive-people', src: './layouts/pages/page-archive-people.js?ver=' + siteVersion },
                { selector: '.component-feature-card', src: './layouts/components/component-feature-card.js?ver=' + siteVersion },
                { selector: '.block-feature-cards-grid', src: './layouts/blocks/block-feature-cards-grid.js?ver=' + siteVersion },
                { selector: '.block-horizontal-rows-of-content', src: './blocks/block-horizontal-rows-of-content.js?ver=' + siteVersion },
                { selector: '.block-embed-code', src: './layouts/blocks/block-embed-code.js?ver=' + siteVersion },
                { selector: '.block-grid-news', src: './layouts/blocks/block-grid-news.js?ver=' + siteVersion },
                { selector: '.component-jump-menu', src: './layouts/components/component-jump-menu.js?ver=' + siteVersion },
                { selector: '.block-text-on-image', src: './layouts/blocks/block-text-on-image.js?ver=' + siteVersion },
                { selector: '.page-single-summits', src: './layouts/pages/page-single-summits.js?ver=' + siteVersion },
                { selector: '.page-single-events', src: './layouts/pages/page-single-events.js?ver=' + siteVersion },
                { selector: '.component-scroll-gallery', src: './layouts/components/component-scroll-gallery.js?ver=' + siteVersion },
                { selector: '.block-related-events', src: './layouts/blocks/block-related-events.js?ver=' + siteVersion },
                { selector: '.block-related-news', src: './layouts/blocks/block-related-news.js?ver=' + siteVersion },
                { selector: '.component-share-post', src: './layouts/components/component-share-post.js?ver=' + siteVersion },
                { selector: '.page-single-news', src: './layouts/pages/page-single-news.js?ver=' + siteVersion },

                { selector: '.block-gallery', src: './layouts/blocks/block-gallery.js?ver=' + siteVersion },

                { selector: '.page-archive-programs', src: './layouts/pages/page-archive-programs.js?ver=' + siteVersion },
                { selector: '.page-single-programs', src: './layouts/pages/page-single-programs.js?ver=' + siteVersion },

                { selector: '.component-label', src: './layouts/components/component-label.js?ver=' + siteVersion },

                { selector: '.component-news-card', src: './layouts/components/component-news-card.js?ver=' + siteVersion },
                { selector: '.page-archive-news', src: './layouts/pages/page-archive-news.js?ver=' + siteVersion },
                { selector: '.component-item-archive-list', src: './layouts/components/component-item-archive-list.js?ver=' + siteVersion },

                { selector: '.page-events-archive', src: './layouts/pages/page-events-archive.js?ver=' + siteVersion },
                { selector: '.component-event-card', src: './layouts/components/component-event-card.js?ver=' + siteVersion },
                { selector: '.component-chips', src: './layouts/components/component-chips.js?ver=' + siteVersion },
                { selector: '.component-chip', src: './layouts/components/component-chip.js?ver=' + siteVersion },
                { selector: '.component-blog-card', src: './layouts/components/component-blog-card.js?ver=' + siteVersion },


                { selector: '.block-content-layout-1', src: './layouts/blocks/block-content-layout-1.js?ver=' + siteVersion },
                { selector: '.block-content-layout-2', src: './layouts/blocks/block-content-layout-2.js?ver=' + siteVersion },

                { selector: '.block-logos', src: './layouts/blocks/block-logos.js?ver=' + siteVersion },

                { selector: '.block-accordion', src: './layouts/blocks/block-accordion.js?ver=' + siteVersion },
                { selector: '.block-banner-vertical', src: './layouts/blocks/banner-vertical.js?ver=' + siteVersion },
                { selector: '.block-multi-photo-extended', src: './layouts/blocks/block-multi-photo-extended.js?ver=' + siteVersion },
                { selector: '.block-related-blog', src: './layouts/blocks/block-related-blog.js?ver=' + siteVersion },
                { selector: '.header', src: './layouts/header.js?ver' + siteVersion },
            ]
        }

        if (!!document.querySelector(config.mainSelector)) {
            const observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    const isInit = entry.target.initialized;
                    const isPaused = entry.target.paused;
                    //if(isInit && !entry.intersectionRatio && !isPaused && entry.target.pauseModule){
                    if (isInit && !entry.isIntersecting && !isPaused && entry.target.pauseModule) {
                        //si está inicializado el modulo, está fuera del viewport, no está pausado y existe la función pauseModule dispara pauseModule();
                        entry.target.paused = true;
                        entry.target.pauseModule();
                        //}else if(isInit && entry.intersectionRatio && isPaused && entry.target.playModule){
                    } else if (isInit && entry.isIntersecting && isPaused && entry.target.playModule) {
                        //si está inicializado el modulo, está dentro del viewport, está pausado y existe la función playModule dispara playModule();
                        entry.target.paused = false;
                        entry.target.playModule();
                        //}else if(!isInit && entry.intersectionRatio > 0.3){
                    } else if (!isInit && entry.isIntersecting) {
                        //si no está inicializado y entra el 30% en el viewport tira la carga del módulo e inicializa
                        config.jsModules.forEach((el, i) => {
                            const type = el.selector.substring(0, 1);
                            //const selector = el.selector.split('#').join('').split('.').join('');
                            const selector = el.selector.substring(1, el.selector.length);
                            if ((type == '#' && entry.target.getAttribute('id') == selector) || (type == '.' && entry.target.classList.contains(selector))) {
                                //observer.unobserve(entry.target);
                                const moduleSpecifierStr = el.src;
                                import(moduleSpecifierStr)
                                    .then((namespaceObject) => {
                                        entry.target.initialized = true;
                                        namespaceObject.startModule(entry.target);//inicializa el modulo de js 
                                    });
                            }
                        });
                    }
                });
            }, {
                //rootMargin: '0px 0px -25% 0px',
                rootMargin: '0px 0px 60px 0px',
                //threshold: [0, .1, .2, .3, .4, .5, .6, .7, .8, .9, 1]
            });
            document.querySelectorAll(config.mainSelector).forEach((el) => {
                observer.observe(el);
            });


        }

        initGlobalBehaviors();
        initArchiveFilters();
        initArchiveSearch();
        initLearnMoreToggles();

    });


});
