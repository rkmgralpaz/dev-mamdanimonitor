jQuery(document).ready(function($){
    
    //global actions and settings for wp-admin

    const location = String(window.location);
    const baseURL = location.split('wp-admin/')[0];
    const windowLocation = String(window.location);

    //---------------------------------------------------------//
    //--- ADD PERMALINK TO CUSTOM OPTIONS PAGES IN WP_ADMIN ---//
    //
    const getPermalinkPage = (slug = '', style = 'style="padding-left:16px"') => {
        const html = `
            <div id="edit-slug-box" class="hide-if-no-js" ${style}>
                <strong>Permalink:</strong>
                <span id="sample-permalink"><a href="${baseURL}${slug}/">${baseURL}<span id="editable-post-name">${slug}</span>/</a>
            </div>    
        `;
        return html;
    }

    if(location.indexOf('?page=civic-record') !== -1){
        const postBox = document.querySelector('h1');
        if(!!postBox){
            postBox.insertAdjacentHTML('afterend',getPermalinkPage('civic-record','style="padding-left:0px"'));
        }
    }

    if(location.indexOf('&page=landing-personnel') !== -1){
        const postBox = document.querySelector('h1');
        if(!!postBox){
            postBox.insertAdjacentHTML('afterend',getPermalinkPage('personnel','style="padding-left:0px"'));
        }
    }

    if(location.indexOf('&page=landing-statements') !== -1){
        const postBox = document.querySelector('h1');
        if(!!postBox){
            postBox.insertAdjacentHTML('afterend',getPermalinkPage('statements','style="padding-left:0px"'));
        }
    }

    if(location.indexOf('&page=blog-archive') !== -1){
        const postBox = document.querySelector('h1');
        if(!!postBox){
            postBox.insertAdjacentHTML('afterend',getPermalinkPage('news','style="padding-left:0px"'));
        }
    }

    
    
    /* 
    //examples:
    if(location.indexOf('page=misinformation-landing') !== -1){
        const title = document.querySelector('.acf-field[data-name="title"]');
        if(!!title){
            title.insertAdjacentHTML('afterend',getPermalinkPage('misinformation'));
        }
    }
    if(location.indexOf('page=timeline-page') !== -1){
        const title = document.querySelector('.acf-field[data-name="title"]');
        if(!!title){
            title.insertAdjacentHTML('afterend',getPermalinkPage('timeline'));
        }
    } 
    */
    
    //
    //--- ADD PERMALINK TO CUSTOM OPTIONS PAGES IN WP_ADMIN ---//
    //---------------------------------------------------------//

});