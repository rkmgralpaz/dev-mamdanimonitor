<?php

//---------------------------------------//
//--- SAVE/DELETE CIVIC RECORD COPIES ---//
//

function get_allowed_sources_civic_records(){
    return ['statements','policies-programs','personnel'];
}

//--- save/update post ---//

add_action('acf/save_post', 'save_civic_record');
function save_civic_record( $post_id ) {

    if ( !$post_id ) return;

    $allowed_sources = get_allowed_sources_civic_records();
    if ( get_post_type($post_id) !== 'statements' 
      && get_post_type($post_id) !== 'policies-programs'
      && get_post_type($post_id) !== 'personnel') {
        return;
    }

    $post = get_post($post_id);

    $post_title    = $post->post_title;
    $post_slug     = $post->post_name;
    $post_password = $post->post_password;
    $post_date     = $post->post_date;
    $post_date_gmt = $post->post_date_gmt;

    // BUSCAMOS si ya existe un civic-record vinculado
    $args = [
        'post_type'   => 'civic-record',
        'numberposts' => 1,
        'post_status' => ['publish','future','draft','trash','auto-draft','private','pending','inherit'],
        'meta_query' => [
            [
                'key' => 'id',
                'value' => $post_id,
                'compare' => '=',
            ]
        ]
    ];

    $query = get_posts($args);

    if (count($query)) {

        // === ACTUALIZAR
        $linked_id = $query[0]->ID;

        $updated_post = [
            'ID'           => $linked_id,
            'post_title'   => $post_title,
            'post_name'    => $post_slug,
            'post_status'  => get_post_status($post_id),
            'post_password'=> $post_password,
            'post_date'    => $post_date,
            'post_date_gmt' => $post_date_gmt
        ];

        wp_update_post($updated_post);
        $datetime_formated = str_replace([' ','-',':'],'',get_post_meta($post_id, 'date', true));
        if(get_post_type($post_id) !== 'policies-programs'):
            $datetime_formated .= '000000';
        endif;
        update_field('date', $datetime_formated, $linked_id);

    } else {

        // === CREAR
        $linked_id = wp_insert_post([
            'post_type'     => 'civic-record',
            'post_title'    => $post_title,
            'post_name'     => $post_slug,
            'post_status'   => get_post_status($post_id),
            'post_password' => $post_password,
            'comment_status'=> 'closed',
            'ping_status'   => 'closed',
        ]);

        update_post_meta($linked_id, 'id', $post_id);
        $datetime_formated = str_replace([' ','-',':'],'',get_post_meta($post_id, 'date', true));
        if(get_post_type($post_id) !== 'policies-programs'):
            $datetime_formated .= '000000';
        endif;
        update_field('date', $datetime_formated, $linked_id);
    }
}

//--- trash post ---//

add_action('wp_trash_post', 'trash_civic_record');
function trash_civic_record( $post_id ) {

    $allowed_sources = get_allowed_sources_civic_records();
    if (!in_array(get_post_type($post_id), $allowed_sources)) return;

    $post = get_post($post_id);
    $post_title    = $post->post_title;
    $post_slug     = $post->post_name;
    $post_password = $post->post_password;

    $args = [
        'post_type'   => 'civic-record',
        'numberposts' => 1,
        'post_status' => ['publish','draft','private','pending','inherit','trash'],
        'meta_query' => [
            [
                'key'   => 'id',
                'value' => $post_id,
                'compare' => '='
            ]
        ]
    ];

    $query = get_posts($args);

    foreach ($query as $q_post) {
        $updated_post = [
            'ID' => $q_post->ID,
            'post_title' => $post_title,
            'post_name'  => $post_slug,
            'post_status'=> 'trash',
            'post_password'=> $post_password,
        ];
        wp_update_post($updated_post);
    }
}

//--- untrash post ---//

add_action('untrash_post', 'untrash_civic_record');
function untrash_civic_record($post_id){

    $allowed_sources = get_allowed_sources_civic_records();
    if (!in_array(get_post_type($post_id), $allowed_sources)) return;

    $post = get_post($post_id);
    $post_title    = $post->post_title;
    $post_slug     = $post->post_name;
    $previous_status = get_post_meta($post_id, '_previous_post_status', true);

    $args = [
        'post_type'   => 'civic-record',
        'numberposts' => 1,
        'post_status' => ['trash','trashed','publish','draft','private','pending','inherit'],
        'meta_query' => [
            [
                'key' => 'id',
                'value' => $post_id,
                'compare' => '='
            ]
        ]
    ];

    $query = get_posts($args);

    foreach ($query as $q_post) {

        $status_to_restore = $previous_status ?: 'draft';

        wp_update_post([
            'ID'          => $q_post->ID,
            'post_title'  => $post_title,
            'post_name'   => $post_slug,
            'post_status' => $status_to_restore,
        ]);
    }

    delete_post_meta($post_id, '_previous_post_status');
}

//--- delete post ---//

add_action('before_delete_post', 'delete_civic_record');
function delete_civic_record($post_id){

    $allowed_sources = get_allowed_sources_civic_records();
    if (!in_array(get_post_type($post_id), $allowed_sources)) return;

    $args = [
        'post_type'   => 'civic-record',
        'numberposts' => 1,
        'post_status' => ['trash'],
        'meta_query' => [
            [
                'key'   => 'id',
                'value' => $post_id,
                'compare'=> '='
            ]
        ]
    ];

    $query = get_posts($args);

    foreach($query as $q_post){
        wp_delete_post($q_post->ID, true);
    }
}

//
//--- SAVE/DELETE CIVIC RECORD COPIES ---//
//---------------------------------------//


add_action('admin_head', function(){
    ?>

<style type="text/css">

/* #menu-posts-civic-record ul li:not(.wp-first-item){ */
#menu-posts-civic-record ul{
    display: none;
}
.reorder-list{
    --bg-color: white;
    --text-color: #1d2327;
    --border-color: lightgray;
    --active-bg-color: #2271b1;
    --active-color: white;
    --disabled-bg-color: lightgray;
    --disabled-border-color: lightgray;
    --disabled-color: white;
    --item-padding: 10px;

    width: 100%;
    /*max-width: 1024px;*/
    
    -webkit-user-select: none !important;    
    user-select: none !important;

}
.reorder-tools,
.reorder-list-label{
    display: flex;
    gap: 40px;
    justify-content: space-between;
    align-items: center;
}
.reorder-tools{
    gap: 10px;
}
.reorder-tools-btn{
    cursor: pointer;
    text-decoration: underline;
    span{
        letter-spacing: -0.2em;
        font-size: 0.8em;
    }
}
.reorder-list-ul{
    position: relative;
    width: 100%;
    &.loaded{
        .reorder-list-li{
            /* transition: all 0.3s ease; */
        }
    }
}
.reorder-list-li{
    cursor: grabbing;
    user-select: none;
    margin: 0;
    position: relative;
    padding: 2px 0;
    &.dragged{
        .reorder-list-li-btn{
            border-color: var(--disabled-border-color);
            background-color: var(--disabled-bg-color);
            color: var(--disabled-color);
        }
    }
    .item-date{
        opacity: 0.5;
    }
}
.reorder-list-li-btn{
    padding: var(--item-padding);
    border: solid 1px var(--border-color);
    background-color: var(--bg-color);
    color: var(--text-color);
    pointer-events: none;
    transition: box-shadow 0.5s;
    display: flex;
    justify-content: space-between;
    gap: 40px;
}
.reorder-tools-btn.sort-revert-btn{
    display: none;
    &.visible{
        display: inherit;
    }
}
@media(width <= 850px){
    .reorder-fieldset{
        display: none;
    }
}
.reorder-fieldset{
    position: fixed;
    /* left: calc(100vw - 260px - 160px); */
    right: 301px;
    /* position: sticky; */
    bottom: 38px;
    width: 260px;
    margin-right: 0;
    margin-left: auto;
    transform: translateX(calc(100% + 22px));
    .reorder-fieldset-title{
        border: 1px solid #dcdcde;
        border-bottom: none;
        background: #fff;
        padding: 10px;
    }
    .reorder-fieldset-holder{
        border: 1px solid #dcdcde;
        background: #f6f7f7;
        display: flex;
        flex-direction: column;
        gap: 10px;
        padding: 10px;
    }
    input::placeholder{
        color: lightgray;
        opacity: 1;
    }
    .button{
        user-select: none;
        width: fit-content;
        align-self: flex-end;
    }
    
    #scroll-range {
        margin-top: 5px;
        -webkit-appearance: none;
        appearance: none;
        background: transparent; /* importante */
    }
    #scroll-range:disabled{
        filter: grayscale(1);
        opacity: 0.5;
    }
    #scroll-range:disabled::-webkit-slider-thumb {
        cursor: default;
        background: #bdbdbd;
    }
    #scroll-range:disabled::-moz-range-thumb {
        cursor: default;
        background: #bdbdbd;
    }

    /* --- TRACK (línea) --- */
    #scroll-range::-webkit-slider-runnable-track {
        height: 6px;
        background: #ddd;
        border-radius: 3px;
    }
    #scroll-range::-moz-range-track {
        height: 6px;
        background: #ddd;
        border-radius: 3px;
    }

    /* --- THUMB (círculo) --- */
    #scroll-range::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        height: 8px;
        width: 24px;
        background: #2271b1; /* color del thumb */
        border-radius: 4px;
        cursor: pointer;
        margin-top: -1px; /* centra el thumb */
        transition: height 0.15s, margin-top 0.15s, border-radius 0.15s;
    }
    #scroll-range::-moz-range-thumb {
        height: 8px;
        width: 24px;
        background: #2271b1;
        border-radius: 4px;
        cursor: pointer;
        transition: height 0.15s, margin-top 0.15s, border-radius 0.15s;
    }

    #scroll-range:not([disabled]):hover::-webkit-slider-thumb {
        height: 14px;
        border-radius: 8px;
        margin-top: -3px;
    }
    #scroll-range:not([disabled]):hover::-moz-range-thumb {
        height: 14px;
        border-radius: 8px;
        margin-top: -3px;
    }

}
body:not(.dragging-elem){
    .reorder-list-li{
        cursor: grab;
        &.highlight{
            .reorder-list-li-btn{
                transition: box-shadow 0.5s;
                position: relative;
                z-index: 1;
                box-shadow: 0 0 5px blue;
                border-color: var(--active-bg-color);
            }
        }
    }
}
body:not(.dragging-elem):not(.highlight-running){
    .reorder-list-li{
        &:hover{
            .reorder-list-li-btn{
                border-color: var(--active-bg-color);
                background-color: var(--active-bg-color);
                color: var(--active-color);
            }
        }
    }
}
.reorder-list-dragged{
    position: absolute;
    transform: translateX(0) translateY(0);
    z-index: 3;
    cursor: crosshair;
    user-select: none;
    width: max-content;
    box-shadow: 0 0 20px rgba(black,0.5);
    pointer-events: none;
    overflow: hidden;
    width: 0;
    height: 0;
    .reorder-list-li-btn{
        border: solid 1px var(--border-color);
        border-color: var(--active-bg-color);
        background-color: var(--active-bg-color);
        color: var(--active-color);
        display: flex;
        justify-content: space-between;
        gap: 40px;
    }
}
body.dragging-elem{
    .reorder-list-dragged{
        width: auto;
        height: auto;
        transition: transform 0.2s ease-out;
        transform: translateX(20px) translateY(18px);
        opacity: 0.9;
        display: block;   
    }
    /* .reorder-list-li:not(.dragged){ */
    .reorder-list-li{
        &.hover{
            /* 
            padding-top: 8px;
            margin-top: 8px; 
            */
            &:after{
                content: '';
                position: absolute;
                left: 0;
                top: 0;
                width: calc(100% + 10px);
                height: 0;
                border: dashed 1px var(--active-bg-color);
                transform: translateY(-1px) translateX(-7px);
                /* z-index: 10; */
            }
        }
    }
    &.mouse-at-bottom{
        .reorder-list-li{
            &:last-child{
                &:after{
                    content: '';
                    position: absolute;
                    left: 0;
                    top: 44px;
                    width: 100%;
                    height: 0;
                    border: dashed 1px var(--active-bg-color);
                    width: calc(100% + 10px);
                    transform: translateX(-7px);
                }
            }
        }
    }
}

</style>

<script>
    jQuery(document).ready(function($){

        //----------------------------------------//
        //--- REORDER POST FOR PEOPLE IM/WM/FP ---//
        
        let sortRevertBtn;
        const highlightDuration = 1000;
        let li = []; 
        function convertListToArray(){
            li = []; 
            document.querySelectorAll('.reorder-list-li').forEach(el => {
                li.push(el.outerHTML);
            });
        }
        const fetchListFromURL = (url, params) => {
            const holder = document.querySelector('#list-holder');
            //holder.insertAdjacentHTML('beforeend','<div id="list-preloader">Loading...</div>');
            holder.innerHTML = '<div id="list-preloader">Loading...</div>';
            const preloader = document.querySelector('#list-preloader');
            //fetch list from URL and apply drag and reorder events
            fetch(url)
            .then(response => response.text())
            .then(html => {
                const holder = document.querySelector('#list-holder');
                //holder.insertAdjacentHTML('beforeend',html);
                holder.innerHTML = html;
                //
                convertListToArray();
                //
                if(!!preloader){
                    preloader.remove();
                }
                //
                const list = document.querySelector('.reorder-list-ul');
                const resetItemEvents = () => {
                    list.innerHTML = li.join('');
                    items = document.querySelectorAll('.reorder-list-li');
                    boundingClientRect = items[0].getBoundingClientRect();
                    items.forEach((el,i) => {
                        //
                        el.dataset.order = i;
                        el.dataset.num = i+1;
                        el.querySelector('.item-num').textContent = i+1;
                        el.addEventListener('mouseover', e => {
                            el.classList.add('hover');
                        })
                        el.addEventListener('mouseout', e => {
                            el.classList.remove('hover');
                        })
                        el.addEventListener('mousedown', e => {
                            document.body.classList.add('dragging-elem');
                            el.classList.add('dragged');
                            dragTarget = el;
                            itemDragged.innerHTML = el.innerHTML; 
                            //
                            //itemDraggedOffsetY = e.pageY-el.getBoundingClientRect().top-el.offsetHeight-6;
                            //itemDraggedOffsetY = e.clientY - el.getBoundingClientRect().top + el.offsetHeight - 8;
                            itemDraggedOffsetY = e.pageY - el.getBoundingClientRect().top + holder.getBoundingClientRect().top;
                        });
                        el.addEventListener("contextmenu", function(e){
                            e.preventDefault();
                        }, false);
                    });
                }
                let items;
                let boundingClientRect;
                resetItemEvents();
                const itemDragged = document.querySelector('.reorder-list-dragged');
                const publishBtn = document.querySelector('#publish');
                let dragTarget;
                let itemDraggedOffsetY = 0;
                let interval;
                let prevAutoScrollStatusY = 0;
                let discardAlert = false;
                //
                document.addEventListener('mousedown', e => {
                    if(!!dragTarget){
                        itemDragged.style.top = (e.pageY-itemDraggedOffsetY)+'px';
                        //itemDragged.style.width = (list.clientWidth-22)+'px';
                        itemDragged.style.width = list.clientWidth+'px';
                        listBCR = list.getBoundingClientRect();
                        if(e.pageY > listBCR.top+listBCR.height+window.scrollY){
                            document.body.classList.add('mouse-at-bottom');
                        }else{
                            document.body.classList.remove('mouse-at-bottom');
                        }
                    }
                });
                document.addEventListener('mousemove', e => {
                    if(!!dragTarget){
                        itemDragged.style.top = (e.pageY-itemDraggedOffsetY)+'px';
                        listBCR = list.getBoundingClientRect();
                        if(e.pageY > listBCR.top+listBCR.height+window.scrollY){
                            document.body.classList.add('mouse-at-bottom');
                        }else{
                            document.body.classList.remove('mouse-at-bottom');
                        }
                    }
                });
                const moveElement = (array, fromIndex, toIndex) => {
                    return array.reduce((acc, val, idx) => {
                        if (idx === fromIndex) {
                            return acc;
                        } else if (idx === toIndex) {
                            return acc.concat(array[fromIndex], val);
                        } else {
                            return acc.concat(val);
                        }
                    }, []);
                };
                //
                let highlightTimeout;
                function setHighlight(index){
                    clearTimeout(highlightTimeout);
                    const highlightedItem = document.querySelector('.reorder-list-li.highlight');
                    let movedElem = document.querySelector('.reorder-list-li[data-order="'+index+'"]');
                    if(!!highlightedItem){
                        highlightedItem.classList.remove('highlight');
                    }
                    if(!!movedElem){
                        document.body.classList.add('highlight-running');
                        movedElem.classList.add('highlight');
                        highlightTimeout = setTimeout(() => {
                            movedElem.classList.remove('highlight');
                            document.body.classList.remove('highlight-running');
                        }, highlightDuration);
                    }
                }
                //
                const triggerReorder = () => {
                    const hover = document.querySelector('.reorder-list-li.hover');
                    const mouseAtBottom = document.body.classList.contains('mouse-at-bottom');
                    if(!hover && !mouseAtBottom) return false;
                    if(!!dragTarget && mouseAtBottom){
                        //console.log(items[items.length-1]);
                        const indexFrom = Number(dragTarget.dataset.order); // Index of element to move
                        const indexTo = items.length-1; // New index for the element
                        if(indexFrom != indexTo){
                            li.push(1);
                            li = moveElement(li, indexFrom, indexTo+1);
                            li.pop();
                            resetItemEvents();
                            sortRevertBtn.classList.add('visible');
                            //
                            setHighlight(!!mouseAtBottom || indexFrom > indexTo ? indexTo : indexTo-1);
                        }
                    }else if(!!dragTarget && document.body.classList.contains('dragging-elem')){
                        //console.log(hover);
                        const indexFrom = Number(dragTarget.dataset.order); // Index of element to move
                        const indexTo = Number(hover.dataset.order); // New index for the element
                        if(indexFrom != indexTo){
                            li = moveElement(li, indexFrom, indexTo);
                            resetItemEvents();
                            sortRevertBtn.classList.add('visible');
                            //
                            setHighlight(indexFrom > indexTo ? indexTo : indexTo-1);
                        }
                    }
                    if(!discardAlert && !!dragTarget){
                        discardAlert = true;
                        let avoidBeforeunload = false;
                        // Event listener for the 'beforeunload' event
                        window.addEventListener('beforeunload', function (e) {
                            // Cancel the event and show alert that
                            // the unsaved changes would be lost
                            if(!avoidBeforeunload){
                                e.preventDefault();
                            }
                        });
                        if(!!publishBtn){
                            publishBtn.addEventListener('mousedown', e => {
                                avoidBeforeunload = true;
                            });
                        }
                    }
                }
                document.addEventListener('mouseup', e => {
                    triggerReorder();
                    document.body.classList.remove('dragging-elem');
                    if(!!dragTarget){
                        dragTarget.classList.remove('dragged');
                        dragTarget = null;
                    }
                    clearInterval(interval);
                });
                document.addEventListener('mouseleave', e => {
                    triggerReorder();
                    document.body.classList.remove('dragging-elem');
                    if(!!dragTarget){
                        dragTarget.classList.remove('dragged');
                        dragTarget = null;
                    }
                    clearInterval(interval);
                });
                document.addEventListener('mousemove', e => { 
                    const isDragging = document.body.classList.contains('dragging-elem');
                    if(!isDragging) return false;
                    const y = e.pageY - window.scrollY;
                    let limitTop = 50;
                    let limitBottom = window.innerHeight - 50;
                    if(prevAutoScrollStatusY != 1 && y <= limitTop){
                        //console.log('scroll at top');
                        prevAutoScrollStatusY = 1;
                        clearInterval(interval);
                        interval = setInterval(() => {
                            window.scrollTo({
                                top: window.scrollY - 1,
                                left: 0,
                                //behavior: 'smooth'
                            });
                        },16.66);
                    }else if(prevAutoScrollStatusY != 2 && y >= limitBottom){
                        //console.log('scroll at bottom');
                        prevAutoScrollStatusY = 2;
                        clearInterval(interval);
                        interval = setInterval(() => {
                            window.scrollTo({
                                top: window.scrollY + 1,
                                left: 0,
                                //behavior: 'smooth'
                            });
                        },1);
                    }else if(prevAutoScrollStatusY != 0 && y > limitTop && y < limitBottom){
                        prevAutoScrollStatusY = 0;
                        clearInterval(interval);
                    }
                });
                if(!!publishBtn && params.saveAction && typeof params.saveAction === 'function'){
                    publishBtn.addEventListener('click', e => {
                        if(!publishBtn.dataset.savePageFields){
                            e.preventDefault();
                            params.saveAction();
                            const reorderFieldSet = document.querySelector('.reorder-fieldset');
                            if(!!reorderFieldSet){
                                reorderFieldSet.style.display = 'none';
                            }
                        }
                    });
                }
                list.classList.add('loaded');
                //
                const reorderFieldSet = document.querySelector('.reorder-fieldset');
                if(!!reorderFieldSet){
                    const button = reorderFieldSet.querySelector('.button');
                    const from = reorderFieldSet.querySelector('.from');
                    const to = reorderFieldSet.querySelector('.to');
                    let timeout;
                    reorderFieldSet.querySelectorAll('input').forEach(input => {
                        input.addEventListener('focus', e => {
                            input.setAttribute('placeholder','');
                        });
                        input.addEventListener('blur', e => {
                            input.setAttribute('placeholder',input.dataset.placeholder);
                        });
                    });
                    button.addEventListener('click', e => {
                        let fromNum = Number(from.value);
                        let fromMax = Number(from.getAttribute('max'));
                        if(fromNum < 1 || fromNum > fromMax){
                            alert('Item number must be between 1 and '+fromMax+' (inclusive).');
                            return;
                        }
                        let toNum = Number(to.value);
                        let toMax = Number(to.getAttribute('max'));
                        if(toNum < 1 || toNum > toMax){
                            alert('Position number must be between 1 and '+fromMax+' (inclusive).');
                            return;
                        }
                        if(fromNum == toNum){
                            setHighlight(toNum-1);
                        }else{
                            let offset = fromNum > toNum ? [-1,-1] : [-1,0];
                            li.push(1);
                            li = moveElement(li, fromNum+offset[0], toNum+offset[1]);
                            //console.log(li)
                            li.pop();
                            resetItemEvents();
                            setHighlight(toNum-1);
                            from.value = '';
                            to.value = '';
                        }
                        sortRevertBtn.classList.add('visible');
                    });
                }
                onLoadList();
            })
            .catch(error => {
                console.error('Error loading more posts:', error);
            }); 
        }

        const saveListFromURL = (_params) => {
            let idList = [];
            document.querySelectorAll('.reorder-list-li').forEach((el) => {
                idList.push(el.dataset.id);
            });
            let url = _params.url;
            //window.open(url,'_blank');
            const label = document.querySelector('.reorder-list-label');
            if(!!label){
                label.textContent = 'Saving...';
            }
            const list = document.querySelector('.reorder-list');
            if(!!list){
                list.style.display = 'none';
            }
            setTimeout(() => {
                //parámetros para POST
                const params = new URLSearchParams();
                params.append('action', 'save');
                params.append('list', idList.join(','));
                fetch(url, {
                    method: 'POST',
                    body: params
                })
                .then(response => response.text())
                .then(html => {
                    const publishBtn = document.querySelector('#publish');
                    publishBtn.dataset.savePageFields = 1;
                    publishBtn.click();
                    //location.reload();
                }).catch(error => {
                    console.error('Error loading more posts:', error);
                    const publishBtn = document.querySelector('#publish');
                    publishBtn.dataset.savePageFields = 1;
                    publishBtn.click();
                });
            },300);
        }

        const onLoadList = () => {
            let focused = false;
            document.addEventListener('keydown', e => {
                if(e.key === 'Enter' && !!document.querySelector('.reorder-fieldset .reorder-fieldset-holder input:focus')){
                    focused = true;
                    e.preventDefault();
                    e.stopPropagation();
                    return false;
                }
            });
            document.addEventListener('keyup', e => {
                if(e.key === 'Enter' && focused){
                    document.querySelector('.reorder-fieldset .button').click();
                    focused = false;
                    let input = document.querySelector('.reorder-fieldset input:focus');
                    if(!!input){
                        input.blur();
                    }
                    e.stopPropagation();
                    e.preventDefault();
                    return false;
                }
            });
            const reorderFieldSetInput = document.querySelector('.reorder-fieldset input');
            if(!!reorderFieldSetInput){
                reorderFieldSetInput.addEventListener('blur', e => {
                    focused = false;
                });
            }
            
            const range = document.getElementById('scroll-range');

            function getMaxScroll() {
                return document.documentElement.scrollHeight - window.innerHeight;
            }

            function rangeVisibility() {
                const maxScroll = getMaxScroll();
                if(maxScroll <= 0){
                    range.disabled = true;
                    range.value = 0;
                }else{
                    range.disabled = false;
                }
            }

            // --- mover el scroll cuando se usa el range ---
            range.addEventListener('input', () => {
                const maxScroll = getMaxScroll();
                const y = (range.value / 100) * maxScroll;
                window.scrollTo({ top: y, behavior: 'auto' });
            });

            // --- actualizar el range cuando el usuario escrollea ---
            window.addEventListener('scroll', () => {
                const maxScroll = getMaxScroll();
                const percent = (window.scrollY / maxScroll) * 100;
                range.value = percent;
            });
            
            window.addEventListener('resize', rangeVisibility);

            rangeVisibility();

            const postList = document.querySelector('.reorder-list-ul');
            const sortByAzBtn = document.querySelector('.sort-by-az-btn');
            const sortByDateBtn = document.querySelector('.sort-by-date-btn');
            sortRevertBtn = document.querySelector('.sort-revert-btn');
            if(!!sortByAzBtn){
                sortByAzBtn.dataset.order = 'desc';
                sortByAzBtn.addEventListener('click', e => {
                    const order = sortByAzBtn.dataset.order == 'asc' ? 'desc' : 'asc';
                    sortListByData(postList,'title', order);
                    sortByAzBtn.dataset.order = order;
                    sortRevertBtn.classList.add('visible');
                });
            }
            if(!!sortByDateBtn){
                sortByDateBtn.dataset.order = 'desc';
                sortByDateBtn.addEventListener('click', e => {
                    const order = sortByDateBtn.dataset.order == 'asc' ? 'desc' : 'asc';
                    sortListByData(postList,'date', order);
                    sortByDateBtn.dataset.order = order;
                    sortRevertBtn.classList.add('visible');
                });
            }
            if(!!sortRevertBtn){
                sortRevertBtn.dataset.order = 'desc';
                sortRevertBtn.addEventListener('click', e => {
                    const order = sortRevertBtn.dataset.default = 'asc';
                    sortListByData(postList,'default', order);
                    sortRevertBtn.dataset.order = order;
                    sortRevertBtn.classList.remove('visible');
                });
            }

            /* console.log(getMaxScroll());
            setTimeout(() => {
                document.querySelectorAll('.reorder-list-ul li').forEach(el => {
                    if(Number(el.dataset.num) > 10){
                        el.remove();
                    }
                });
                rangeVisibility();
            }, 100); */

        }

        function normalizeValue(str) {
            return (str || "")
                .trim()
                .toLowerCase()
                .normalize("NFKD"); // quita acentos y caracteres raros
        }

        function sortListByData(list, dataKey, order = "asc") {

            const ul = typeof list === "string" ? document.querySelector(list) : list;
            if (!ul) return;

            const items = Array.from(ul.querySelectorAll("li"));

            items.sort((a, b) => {
                const valA = normalizeValue(a.dataset[dataKey]);
                const valB = normalizeValue(b.dataset[dataKey]);

                return order === "asc"
                    ? valA.localeCompare(valB)
                    : valB.localeCompare(valA);
            });

            items.forEach((li, i) => {
                li.dataset.order = i;
                li.dataset.num = i + 1;
                ul.appendChild(li);
                li.querySelector('.item-num').textContent = i + 1;
            });

            convertListToArray();
        }
            

        const baseURL = '<?= get_home_url(); ?>';
        if(String(window.location).indexOf('?page=civic-record') !== -1){
            fetchListFromURL(baseURL+'/civic-record/?action=read', {
                saveAction: () => {
                    //saveListFromURL(baseURL+'/civic-record/?action=save&list=');
                    //cambio de GET a POST (más seguro y soporta más cantidad de IDs)
                    saveListFromURL({
                        url: baseURL+'/civic-record/',
                        action: 'save',
                    });
                }
            });
        }


        //document.body.innerHTML += '<div id="helper"></div>';

        //--- REORDER POST FOR PEOPLE IM/WM/FP ---//
        //----------------------------------------//
    });
</script>

    <?php
});

?>