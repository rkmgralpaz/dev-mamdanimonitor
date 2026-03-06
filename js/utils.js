//version 1.1.7 (Javascript ES6)
//
//------------------//
//--- SET STYLES ---//
//------------------//
HTMLElement.prototype.setStyles = function(obj){ 
    for (let k in obj){
        this.style[k] = typeof obj[k] == 'number' && k != 'opacity' ? obj[k]+'px' : obj[k];
    }
}
HTMLElement.prototype.setStyle = HTMLElement.prototype.setStyles;
SVGElement.prototype.setStyles = function(obj){ 
    for (let k in obj){
        this.style[k] = typeof obj[k] == 'number' && k != 'opacity' ? obj[k]+'px' : obj[k];
    }
}
SVGElement.prototype.setStyle = SVGElement.prototype.setStyles;
//-------------//
//--- UTILS ---//
//-------------//
const utils = {
    setStyles: function(elements, styles){
        let el = typeof elements === "string" ? document.querySelectorAll(elements) : elements;
        if( el instanceof NodeList ){
            el.forEach((e) => e.setStyles(styles));
        }else if (el instanceof HTMLCollection) {
            for (let i = el.length-1; i >= 0; i--) {
                el[i].setStyles(styles);
            }
        }else if(!!el){
            el.setStyles(styles);
        }
    },
    remove: function(elements){
        let el = typeof elements === "string" ? document.querySelectorAll(elements) : elements;
        if( el instanceof NodeList ){
            el.forEach((e) => e.remove());
        }else if (el instanceof HTMLCollection) {
            for (let i = el.length-1; i >= 0; i--) {
                el[i].parentNode.removeChild(el[i]);
            }
        }else if(!!el){
            el.remove();
        }
    },
    addClass: function(elements,classes){
        let el = typeof elements === "string" ? document.querySelectorAll(elements) : elements;
        if(classes instanceof Array){
            if( el instanceof NodeList || el instanceof HTMLCollection){
                for (let i = 0; i < el.length; i++) {
                    el[i].classList.add(...classes);
                }
            }else if(!!el){
                el.classList.add(...classes);
            }
        }else{
            if( el instanceof NodeList || el instanceof HTMLCollection){
                for (let i = 0; i < el.length; i++) {
                    el[i].classList.add(classes);
                }
            }else if(!!el){
                el.classList.add(classes);
            }
        }
    },
    removeClass: function(elements,classes){
        let el = typeof elements === "string" ? document.querySelectorAll(elements) : elements;
        if(classes instanceof Array){
            if( el instanceof NodeList || el instanceof HTMLCollection){
                for (let i = 0; i < el.length; i++) {
                    el[i].classList.remove(...classes);
                }
            }else if(!!el){
                el.classList.remove(...classes);
            }
        }else{
            if( el instanceof NodeList || el instanceof HTMLCollection){
                for (let i = 0; i < el.length; i++) {
                    el[i].classList.remove(classes);
                }
            }else if(!!el){
                el.classList.remove(classes);
            }
        }
    },
    linkify: (str, _settings) => {
        let settings = {
            mailto: true,
            url: true,
            target: '',
        }
        utils.extend(settings, _settings);
        let result = str;
        if(settings.url){
            // http://, https://, ftp://
            let urlPattern = /\b(?:https?|ftp):\/\/[a-z0-9-+&@#\/%?=~_|!:,.;]*[a-z0-9-+&@#\/%=~_|]/gim;
            // www. sans http:// or https://
            let pseudoUrlPattern = /(^|[^\/])(www\.[\S]+(\b|$))/gim;
            result = result
            .replace(urlPattern, '<a href="$&" target="'+settings.target+'">$&</a>')
            .replace(pseudoUrlPattern, '$1<a href="http://$2" target="'+settings.target+'" >$2</a>');
        }
        if(settings.mailto){
            // Email addresses
            let emailAddressPattern = /[\w.]+@[a-zA-Z_-]+?(?:\.[a-zA-Z]{2,6})+/gim;
            result = result.replace(emailAddressPattern, '<a href="mailto:$&">$&</a>');
        }
        return result;  
    },
    parsePseudoTags: (str) => {
        let tags = ['a','div','span','b','i','strong','em','br','u','hr','sup','sub'];
        let result = str;
        tags.forEach((el) => {
            result = result.split('[/'+el+']').join('</'+el+'>').split('['+el+' ').join('<'+el+' ').split('['+el+']').join('<'+el+'>').split('"] ').join('"]').split("'] ").join("']").split('"]').join('">').split("']").join("'>");
        });
        return result;
    },
    validateEmail: (str) => {
        var re = /\S+@\S+\.\S+/;
        return re.test(str);
    },
    getTransitionPropeties: function(element, forceTimeAsMillisecondsNumber){
        const el = typeof element === "string" ? document.querySelector(element) : element;
        const result = {};
        if(!!el){
            const computedStyle = window.getComputedStyle(el);
            result.transitionDuration = computedStyle.getPropertyValue('transition-duration');
            result.transitionDelay = computedStyle.getPropertyValue('transition-delay');
            result.transitionProperty = computedStyle.getPropertyValue('transition-property');
            result.transitionTimingFunction = computedStyle.getPropertyValue('transition-timing-function');
        }
        if(result.transitionDuration && forceTimeAsMillisecondsNumber){
            result.transitionDuration = result.transitionDuration.indexOf('ms') !== -1 ? Number(result.transitionDuration.replace(/[^\d.]/g, '')) : Number(result.transitionDuration.replace(/[^\d.]/g, '')) * 1000; 
        }
        if(result.transitionDelay && forceTimeAsMillisecondsNumber){
            result.transitionDelay = result.transitionDelay.indexOf('ms') !== -1 ? Number(result.transitionDelay.replace(/[^\d.]/g, '')) : Number(result.transitionDelay.replace(/[^\d.]/g, '')) * 1000; 
        }
        return result;
    },
    hitTest: function(el1, el2){
        //--- beta ---//
        let result = false;
        if(!!el1 && !!el2){
            let docElem = document.documentElement;
            let box1 = el1.getBoundingClientRect();
            let top1 = box1.top + window.scrollY - docElem.clientTop;
            let left1 = box1.left + window.scrollX - docElem.clientLeft;
            let size1 = utils.getSize(el1);
            let box2 = el2.getBoundingClientRect();
            let top2 = box2.top + window.scrollY - docElem.clientTop;
            let left2 = box2.left + window.scrollX - docElem.clientLeft;
            let size2 = utils.getSize(el2);
            let hitX =  (left1 <= left2 && left1 + size1.outerWidth >= left2) || (left2 <= left1 && left2 + size2.outerWidth >= left1);
            let hitY =  (top1 <= top2 && top1 + size1.outerHeight >= top2) || (top2 <= top1 && top2 + size2.outerHeight >= top1);
            result = hitX && hitY;
        }
        return result;
    },
    documentSize: function(){
        const body = document.body;
        const html = document.documentElement;
        const width = Math.max(body.scrollWidth, body.offsetWidth, html.clientWidth, html.scrollWidth, html.offsetWidth);
        const height = Math.max(body.scrollHeight, body.offsetHeight, html.clientHeight, html.scrollHeight, html.offsetHeight);
        return {width:width,height:height}
    },
    getOuterWidth: function(el, exclude){
        let width, style, paddingLeft, paddingRight, marginLeft, marginRight, borderLeft, borderRight;
        width = el.clientWidth;
        style = getComputedStyle(el);
        paddingLeft = parseFloat(style.paddingLeft);
        paddingRight = parseFloat(style.paddingRight);
        marginLeft = parseFloat(style.marginLeft);
        marginRight = parseFloat(style.marginRight);
        borderLeft = parseFloat(style.getPropertyValue('border-left-width'));
        borderRight = parseFloat(style.getPropertyValue('border-right-width'));
        if(!exclude){
            width += borderLeft + borderRight + marginLeft + marginRight;
        }else if(typeof exclude === 'string'){
            let c1 = String(exclude).toLowerCase() == 'padding';
            let c2 = String(exclude).toLowerCase() == 'margin';
            let c3 = String(exclude).toLowerCase() == 'border';
            if(c1){
                width += borderLeft + borderRight + marginLeft + marginRight - paddingLeft - paddingRight;
            }else if(c2){
                width += borderLeft + borderRight;
            }else if(c3){
                width += marginLeft + marginRight - paddingLeft - paddingRight;
            }
        }else if(exclude instanceof Array){
            width = width-paddingLeft-paddingRight;
            let propList = [
                {name: 'paddingleft', value: paddingLeft},
                {name: 'paddingright', value: paddingRight},
                {name: 'marginleft', value: marginLeft},
                {name: 'marginright', value: marginRight},
                {name: 'borderleft', value: borderLeft},
                {name: 'borderright', value: borderRight}
            ];
            propList.forEach((p) => {
                let hit = true;
                exclude.forEach((e) => {
                    if(String(e).toLowerCase().replace('-','') == p.name){
                        hit = false
                        return false;
                    }
                });
                if(hit){
                    width += p.value;
                }
            });
        }
        return width;
    },
    outerWidth: function(elements,exclude) {
        let el = typeof elements === "string" ? document.querySelectorAll(elements) : elements;
        let width;
        if( el instanceof NodeList || el instanceof HTMLCollection){
            width = [];
            for (let i = 0; i < el.length; i++) {
                width.push(utils.getOuterWidth(el[i], exclude));
            }
        }else if(!!el){
            width = utils.getOuterWidth(el, exclude);
        }
        return width;
    },
    getOuterHeight: function(el, exclude){
        let height, style, paddingTop, paddingBottom, marginTop, marginBottom, borderTop, borderBottom;
        height = el.clientHeight;
        style = getComputedStyle(el);
        paddingTop = parseFloat(style.paddingTop);
        paddingBottom = parseFloat(style.paddingBottom);
        marginTop = parseFloat(style.marginTop);
        marginBottom = parseFloat(style.marginBottom);
        borderTop = parseFloat(style.getPropertyValue('border-top-width'));
        borderBottom = parseFloat(style.getPropertyValue('border-bottom-width'));
        if(!exclude){
            height += borderTop + borderBottom + marginTop + marginBottom;
        }else if(typeof exclude === 'string'){
            let c1 = String(exclude).toLowerCase() == 'padding';
            let c2 = String(exclude).toLowerCase() == 'margin';
            let c3 = String(exclude).toLowerCase() == 'border';
            if(c1){
                height += borderTop + borderBottom + marginTop + marginBottom - paddingTop - paddingBottom;
            }else if(c2){
                height += borderTop + borderBottom;
            }else if(c3){
                height += marginTop + marginBottom - paddingTop - paddingBottom;
            }
        }else if(exclude instanceof Array){
            height = height-paddingTop-paddingBottom;
            let propList = [
                {name: 'paddingtop', value: paddingTop},
                {name: 'paddingbottom', value: paddingBottom},
                {name: 'margintop', value: marginTop},
                {name: 'marginbottom', value: marginBottom},
                {name: 'bordertop', value: borderTop},
                {name: 'borderbottom', value: borderBottom}
            ];
            propList.forEach((p) => {
                let hit = true;
                exclude.forEach((e) => {
                    if(String(e).toLowerCase().replace('-','') == p.name){
                        hit = false
                        return false;
                    }
                });
                if(hit){
                    height += p.value;
                }
            });
        }
        return height;
    },
    outerHeight: function(elements, exclude) {
        let el = typeof elements === "string" ? document.querySelectorAll(elements) : elements;
        let height;
        if( el instanceof NodeList || el instanceof HTMLCollection){
            height = [];
            for (let i = 0; i < el.length; i++) {
                height.push(utils.getOuterHeight(el[i], exclude));
            }
        }else if(!!el){
            height = utils.getOuterHeight(el, exclude);
        }
        return height;
    },
    getSize: function(el){
        let width = el.clientWidth;
        let height = el.clientHeight;
        let style = getComputedStyle(el);
        let paddingTop = parseFloat(style.paddingTop);
        let paddingBottom = parseFloat(style.paddingBottom);
        let paddingLeft = parseFloat(style.paddingLeft);
        let paddingRight = parseFloat(style.paddingRight);
        let marginTop = parseFloat(style.marginTop);
        let marginBottom = parseFloat(style.marginBottom);
        let marginLeft = parseFloat(style.marginLeft);
        let marginRight = parseFloat(style.marginRight);
        let borderLeft = parseFloat(style.getPropertyValue('border-left-width'));
        let borderRight = parseFloat(style.getPropertyValue('border-right-width'));
        let borderTop = parseFloat(style.getPropertyValue('border-top-width'));
        let borderBottom = parseFloat(style.getPropertyValue('border-bottom-width'));
        return {
            width: width-paddingLeft-paddingRight,
            height: height-paddingTop-paddingBottom, 
            innerWidth: width,
            innerHeight: height,
            outerWidth: width+borderLeft+borderRight+marginLeft+marginRight,
            outerHeight: height+borderTop+borderBottom+marginTop+marginBottom, 
            paddingTop: paddingTop,
            paddingBottom: paddingBottom,
            paddingLeft: paddingLeft,
            paddingRight: paddingRight,
            marginTop: marginTop,
            marginBottom: marginBottom,
            marginLeft: marginLeft,
            marginRight: marginRight,
            borderLeft: borderLeft,
            borderRight: borderRight,
            borderTop: borderTop,
            borderBottom: borderBottom
        }
    },
    size: function(elements) {
        let el = typeof elements === "string" ? document.querySelectorAll(elements) : elements;
        if( el instanceof NodeList || el instanceof HTMLCollection){
            let size = [];
            for (let i = 0; i < el.length; i++) {
                size.push(utils.getSize(el[i]));
            }
        }else if(!!el){
            size = utils.getSize(el);
        }
        return size;
    },
    getTranslateXY: function(element) {
        const style = window.getComputedStyle(element)
        const matrix = new DOMMatrixReadOnly(style.transform)
        return {
            translateX: matrix.m41,
            translateY: matrix.m42
        }
    },
    position: function(el, offset) {
        if(!el) return false;
        let result = {};
        if(offset){
            const box = el.getBoundingClientRect();
            result = {
                top: box.top + window.scrollY,
                left: box.left + window.scrollX
            }
        }else{
            const {top, left} = el.getBoundingClientRect();
            const {marginTop, marginLeft} = getComputedStyle(el);
            result = {
                top: top - parseInt(marginTop, 10),
                left: left - parseInt(marginLeft, 10)
            }
        }
        return result;
    },
    scrollTo: function(target, params) {
        if(!target || !params) return false;
        const top = Math.round(Number(params.top) || 0);
        const left = Math.round(Number(params.left) || 0);
        const behavior = params.behavior || 'smooth';
        const complete = params.complete && typeof params.complete === 'function' ? params.complete : function(){};
        window.utilsEventScrollTmp123 = ()=>{
            const scrollTop =  window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;    
            const scrollLeft =  window.pageXOffset || document.documentElement.scrollLeft || document.body.scrollLeft || 0;
            if(scrollTop == top && scrollLeft == left){
                complete();
                window.removeEventListener('scroll', utilsEventScrollTmp123);
                delete window.utilsEventScrollTmp123;
            }
        }
        target.addEventListener('scroll', utilsEventScrollTmp123);
        target.scrollTo({
            top: top,
            left: left,
            behavior: behavior,
        });
    },
    extend: function(out) {
        out = out || {};
        for (var i = 1; i < arguments.length; i++) {
            if (!arguments[i]){
                continue;
            }
            for (var key in arguments[i]) {
                if (arguments[i].hasOwnProperty(key)){
                    out[key] = arguments[i][key];
                }
            }
        }
        return out;
    },
    deepExtend: function(out) {
        out = out || {};
        for (let i = 1; i < arguments.length; i++) {
            let obj = arguments[i];
            if (!obj){
                continue;
            } 
            for (let key in obj) {
                if (obj.hasOwnProperty(key)) {
                    if (typeof obj[key] === "object" && obj[key] !== null) {
                        if (obj[key] instanceof Array){
                            out[key] = obj[key].slice(0);
                        }else{
                            out[key] = utils.deepExtend(out[key], obj[key]);
                        }
                    }else{
                        out[key] = obj[key];
                    }
                }
            }
        }
        return out;
    },
    hex2rgb: function(c){
        let color = String(c);
        if(color[0] != '#' && color.length != 4 && color.length != 7) return false;
        if(color.length == 4){
            color = color[1]+color[1]+color[2]+color[2]+color[3]+color[3];
        }
        return `rgb(${color.match(/\w\w/g).map(x=>+`0x${x}`)})`;
    },
    rgb2hex: function(c){
        return '#'+(String(c).match(/\d+/g).map(x=>(+x).toString(16).padStart(2,0)).join``).substring(0,6);
    },
    copyTextToClipboard: (text) => {
        if (!navigator.clipboard) {
            utils.fallbackCopyTextToClipboard(text);
            return;
        }
        navigator.clipboard.writeText(text).then(function() {
            console.log('Async: Copying to clipboard was successful!');
        }, function(err) {
            console.error('Async: Could not copy text: ', err);
        });
    },
    fallbackCopyTextToClipboard: (text) => {
        var textArea = document.createElement("textarea");
        textArea.value = text;
        // Avoid scrolling to bottom
        textArea.style.top = "0";
        textArea.style.left = "0";
        textArea.style.position = "fixed";
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        try {
            var successful = document.execCommand('copy');
            var msg = successful ? 'successful' : 'unsuccessful';
            console.log('Fallback: Copying text command was ' + msg);
        } catch (err) {
            console.error('Fallback: Oops, unable to copy', err);
        }
        document.body.removeChild(textArea);
    },
    getEmbedVideo: (url) => {
        let videoId, embedUrl;
        // Expresiones regulares mejoradas
        const youtubeRegex = /(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|shorts\/|.*[?&]v=))([\w-]+)/;
        const vimeoRegex = /(?:vimeo\.com\/(?:.*\/)?|player\.vimeo\.com\/video\/)(\d+)/;
        if (youtubeRegex.test(url)) {
            videoId = url.match(youtubeRegex)[1];
            embedUrl = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
        } else if (vimeoRegex.test(url)) {
            videoId = url.match(vimeoRegex)[1];
            embedUrl = `https://player.vimeo.com/video/${videoId}?autoplay=1`;
        } else {
            return "URL no válida";
        }
        return `<iframe src="${embedUrl}" width="640" height="360" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>`;
        //
        /* 
        // Ejemplo de uso
        console.log(generateEmbed("https://www.youtube.com/watch?v=dQw4w9WgXcQ")); // YouTube normal
        console.log(generateEmbed("https://youtu.be/dQw4w9WgXcQ")); // YouTube short URL
        console.log(generateEmbed("https://vimeo.com/123456789")); // Vimeo simple
        console.log(generateEmbed("https://vimeo.com/user12345/video/987654321")); // Vimeo con username
        console.log(generateEmbed("https://player.vimeo.com/video/987654321")); // Vimeo embebido
        */
    },
    swipe: (elements, options) => {
        let el = typeof elements === "string" ? document.querySelectorAll(elements) : elements;
        if( el instanceof NodeList ){
            el.forEach((e) => addSwipeEvents(e,options));
        }else if (el instanceof HTMLCollection) {
            for (let i = el.length-1; i >= 0; i--) {
                addSwipeEvents(el[i],options);
            }
        }else if(!!el){
            addSwipeEvents(el,options);
        }
    },
    halfCssTime: (value) => {
        const match = value.trim().match(/^([\d.]+)(ms|s)$/);
        if (!match) return value;
        const number = parseFloat(match[1]);
        const unit = match[2];
        return (number / 2) + unit;
    }
}


function addSwipeEvents(element, options = {}) {
	let startX = 0, startY = 0;
	let currentX = 0;
	let isDragging = false;
	let hasMovedHorizontally = false;
	let timeout;
	let startTime = 0;
	
	// Configuración con valores por defecto
	const config = {
		threshold: options.threshold || 50,  // Distancia mínima para swipe
		verticalLimit: options.verticalLimit || 30,    // Máximo desplazamiento en Y
		onSwipeLeft: options.onSwipeLeft || null,        // Callback opcional
		onSwipeRight: options.onSwipeRight || null,      // Callback opcional
		transitionDuration: options.transitionDuration || 300,  // Duración el ms de la transición para volver a la posición original
		allowedTime: options.allowedTime || 300         // tiempo permitido entre el touchStart y el touchEnd
	};

	element.addEventListener("touchstart", (e) => {
		clearTimeout(timeout);
		startX = e.touches[0].clientX;
		startY = e.touches[0].clientY;
		currentX = element.getBoundingClientRect().left;
		isDragging = true;
		hasMovedHorizontally = false;
		element.style.transition = ""; // Desactiva la transición para el drag
		startTime = new Date().getTime(); // record time when finger first makes contact with surface
		if(options.stopPropagation){
			e.stopPropagation();
		}
	});

	element.addEventListener("touchmove", (e) => {
		if (!isDragging) return;

		let deltaX = e.touches[0].clientX - startX;
		let deltaY = e.touches[0].clientY - startY;

		// Si el movimiento vertical es mayor al límite, cancelar el drag
		if (Math.abs(deltaY) > config.verticalLimit) {
			isDragging = false;
			return;
		}

		// Si el movimiento en X es predominante, activar el drag
		if (Math.abs(deltaX) > Math.abs(deltaY)) {
			hasMovedHorizontally = true;
			if(!options.preventDrag){
				element.style.transform = `translateX(${currentX + deltaX}px)`;
			}
			e.preventDefault(); // Evita el scroll solo si estamos arrastrando horizontalmente
		}
		if(options.preventScrolling){
			e.preventDefault(); // Evita el scroll siempre
		}
		if(options.stopPropagation){
			e.stopPropagation();
		}
	});

	element.addEventListener("touchend", (e) => {
		if (!hasMovedHorizontally) return; // No hacer nada si no hubo movimiento significativo en X
		isDragging = false;
		let endX = e.changedTouches[0].clientX;
		let deltaX = endX - startX;
		let elapsedTime = new Date().getTime() - startTime // get time elapsed		
		let swipeAvailable = elapsedTime <= config.allowedTime && Math.abs(deltaX) > config.threshold; // Detectar swipe left o right si supera el umbral y el tiempo
		if (swipeAvailable && deltaX > 0 && typeof config.onSwipeRight === "function") {
			config.onSwipeRight(element);	
		} else if (swipeAvailable && deltaX < 0 && typeof config.onSwipeLeft === "function") {
			config.onSwipeLeft(element);
		}
		// Volver a la posición original
		element.style.transition = `transform ${config.transitionDuration}ms ease-out`;
		element.style.transform = "translateX(0)";
		if(options.stopPropagation){
			e.stopPropagation();
		}
	});
}
//--------------------//
//--- BROWSER ZOOM ---//
//--------------------//
const browserZoom = {
    init: (onChange, includeTouchDevices) => {
        if(browserZoom.started) return false;
        const touch = navigator.userAgent.match(/(iPad|iPhone|iPod)/) || 'ontouchstart' in window || window.ontouchstart;
        if(!includeTouchDevices && touch) return false;
        //
        browserZoom.started = true;
        if( typeof onChange === 'function'){
            browserZoom.onChange = onChange;
        }else{
            browserZoom.onChange = () => {};
        }
        //
        let ratio;
        if(Boolean(window.localStorage.getItem('devicePixelRatio'))){
            ratio = Number(window.localStorage.getItem('devicePixelRatio'));
        }else{
            ratio = window.devicePixelRatio;
            window.localStorage.setItem('devicePixelRatio',window.devicePixelRatio)
        }
        const safari = navigator.userAgent.search("Safari") >= 0 && navigator.userAgent.search("Chrome") < 0;
        const firefox = navigator.userAgent.match(/firefox|fxios/i);
        //
        const ffoxFix = (value) => {
            let result = value;
            if(value > 70 && value < 87){
                result = 80;
            }else if(value >= 87 && value < 97){
                result = 90;
            }else if(value > 105 && value < 117){
                result = 110;
            }else if(value >= 117 && value < 124){
                result = 120;
            }else if(value > 128 && value < 137){
                result = 133;
            }else if(value > 145 && value < 155){
                result = 150;
            }else if(value > 165 && value < 173){
                result = 170;
            }else if(value > 231 && value < 255){
                result = 240;
            }else if(value > 297 && value < 312){
                result = 300;
            }else if(value > 370 && value < 405){
                result = 400;
            }else if(value > 450){
                result = 500;
            }
            return result;
        }
        const pageZoom = () => {
            let zoom = 0;
            if(touch){
                zoom = window.visualViewport.scale * 100;
            }else if(safari){
                zoom = Math.round((window.outerWidth / window.innerWidth)*100);
            }else{
                zoom = Math.round((window.devicePixelRatio * 100) / ratio);
            }
            if(firefox && !touch){
                zoom = ffoxFix(zoom);
            }
            return zoom;
        }
        browserZoom.getLevel = () => {
            return browserZoom.level;
        }
        let browserZoomLevel = pageZoom();
        browserZoom.prevLevel = -1;
        browserZoom.level = browserZoomLevel;
        browserZoom.onChange(browserZoomLevel);
        if(touch){
            let move = false;
            window.addEventListener('touchmove', () => {
                move = true;
                browserZoomLevel = pageZoom();
                if(browserZoom.prevLevel != browserZoomLevel){
                    browserZoom.level = browserZoomLevel;
                    browserZoom.prevLevel = browserZoomLevel;
                    browserZoom.onChange(browserZoomLevel);
                }
            });
            window.addEventListener('touchend', () => {
                if(move){
                    move = false;
                    browserZoomLevel = pageZoom();
                }
                if(browserZoom.prevLevel != browserZoomLevel && move){
                    browserZoom.level = browserZoomLevel;
                    browserZoom.prevLevel = browserZoomLevel;
                    browserZoom.onChange(browserZoomLevel);
                }
            });
            setTimeout(()=>{
                window.dispatchEvent(new Event('touchmove'));
            },87);
        }else{
            window.addEventListener('resize', () => {
                browserZoomLevel = pageZoom();
                if(browserZoom.prevLevel != browserZoomLevel){
                    browserZoom.level = browserZoomLevel;
                    browserZoom.prevLevel = browserZoomLevel;
                    browserZoom.onChange(browserZoomLevel);
                }
            });
        }
    }
}
//-----------------------//
//--- IMAGE PRELOADER ---//
//-----------------------//
function ImagePreloader(_images, params){
    let images;
    if(typeof _images === "string"){
        images = [_images];
    }else{
        images = _images;
    }
    if(!Array.isArray(images)) return false;
    let sources = [];
    let total = 0;
    let completed = 0;
    let loaded = 0;
    let percent = 0;
    let errors = 0;
    
    let i = 0;
    let src = '';
    this.getData = ()=>{
        let result = {
            total: total,
            loaded: loaded,
            errors: errors,
            completed: completed,
            percent: percent,
            sources: sources,
        }
        if(total == 1){
            result.src = sources[0].src
        }
        return result;
    }
    const loadImage = ()=>{
        const src = String(sources[i].src);
        const srcL = src.toLowerCase();
        let img = new Image();
        let n = i;
        img.onload = function(){
            completed ++;
            test(n,true);
        }
        img.onerror = function(){
            completed ++;
            test(n,false);
        }
        img.src = src;
        i++;
    }
    const test = (n, success)=>{
        if(sources[n].statusNumber != 0) return false;
        sources[n].loaded = success;
        if(success){
            loaded++;
            sources[n].status = 'loaded';
            sources[n].statusNumber = 1;
        }else{
            errors++;
            sources[n].status = 'error';
            sources[n].statusNumber = -1;
        }
        percent = 100/total*completed;
        if(!params) return false;
        let evt = params.onprogress || params.onProgress;
        if(evt && typeof evt === 'function'){
            evt(this.getData());
        }
        if(!success){
            let evt = params.onerror || params.onError;
            if(evt && typeof evt === 'function'){
                evt(this.getData());
            }
        }
        if(total > 0 && total == completed){
            let evt = params.oncomplete || params.onComplete;
            if(evt && typeof evt === 'function'){
                evt(this.getData());
            }
        }else if(i<total){
            loadImage();
        }
    }
    images.forEach((el,index)=>{
        const src = String(el);
        const srcL = src.toLowerCase();
        if(srcL != '' && (srcL.indexOf('.jpg') !== -1 || srcL.indexOf('.webp') !== -1 || srcL.indexOf('.png') !== -1 || srcL.indexOf('.jpeg') !== -1 || srcL.indexOf('.gif') !== -1 || srcL.indexOf('.svg') !== -1)){
            sources.push({src:src,index:index,loaded:false,status:'loading',statusNumber:0});
        }
    });
    total = sources.length;
    if(total == 0){
        console.log('ImagePreloader error: has not sources to load.');
        let evt = params.onerror || params.onError;
        if(evt && typeof evt === 'function'){
            evt(this.getData());
        }
        evt = params.oncomplete || params.onComplete;
        if(evt && typeof evt === 'function'){
            evt(this.getData());
        }
    }else{
        loadImage();
    }
    return this;
}
//-------------------------//
//--- RECURRING TAB KEY ---//
//-------------------------//
const recurringTabKey = {
    obj: [],
    initialized: false,
    docKeyDown: null,
    docKeyUp: null,
    keyPressed: {},
    
    addGroup: function(name, $_firstSelector, $_lastSelector) {
        let exist = -1;
        let $firstSelector, $lastSelector, $tmpSelector, list;
        
        // Determinar si es una lista o selectores individuales
        if ($_firstSelector instanceof Array) {
            list = $_firstSelector;
        } else {
            $firstSelector = typeof $_firstSelector === "string" 
                ? document.querySelector($_firstSelector) 
                : $_firstSelector;
            $lastSelector = typeof $_lastSelector === "string" 
                ? document.querySelector($_lastSelector) 
                : $_lastSelector;
        }
        
        // Validación básica
        if (!name || (!$firstSelector && !list)) {
            console.warn('recurringTabKey: nombre o selector requerido');
            return false;
        }
        
        // Auto-detectar elementos focusables si solo se pasa el primero
        if (!$lastSelector && !list && $firstSelector) {
            $tmpSelector = $firstSelector.querySelectorAll(
                'a[href], button:not([disabled]), input:not([disabled]), textarea:not([disabled]), select:not([disabled]), details, [tabindex]:not([tabindex="-1"])'
            );
            if ($tmpSelector.length > 0) {
                $firstSelector = $tmpSelector[0];
                $lastSelector = $tmpSelector[$tmpSelector.length - 1];
            } else {
                console.warn('recurringTabKey: no se encontraron elementos focusables');
                return false;
            }
        }
        
        // Inicializar si es necesario
        if (!recurringTabKey.initialized) {
            recurringTabKey.init();
        }
        
        // Buscar si ya existe el grupo
        for (let i = 0; i < recurringTabKey.obj.length; i++) {
            if (name === recurringTabKey.obj[i]['name']) {
                exist = i;
                break;
            }
        }
        
        // Actualizar o crear grupo
        if (exist > -1 && list) {
            recurringTabKey.obj[exist].list = list;
            recurringTabKey.obj[exist].firstSelector = null;
            recurringTabKey.obj[exist].lastSelector = null;
        } else if (exist > -1) {
            recurringTabKey.obj[exist].firstSelector = $firstSelector;
            recurringTabKey.obj[exist].lastSelector = $lastSelector;
            recurringTabKey.obj[exist].list = null;
        } else if (list) {
            recurringTabKey.obj.push({ name: name, list: list, firstSelector: null, lastSelector: null });
        } else {
            recurringTabKey.obj.push({ name: name, firstSelector: $firstSelector, lastSelector: $lastSelector, list: null });
        }
        
        return true;
    },
    
    removeGroup: function(name) {
        for (let i = recurringTabKey.obj.length - 1; i >= 0; i--) {
            if (name === recurringTabKey.obj[i]['name']) {
                recurringTabKey.obj.splice(i, 1);
            }
        }
        
        // Limpiar eventos si no quedan grupos
        if (recurringTabKey.obj.length === 0) {
            recurringTabKey.clearEvents();
        }
    },
    
    removeAllGroups: function() {
        recurringTabKey.obj = [];
        recurringTabKey.clearEvents();
    },
    
    clearEvents: function() {
        if (recurringTabKey.docKeyDown) {
            document.removeEventListener('keydown', recurringTabKey.docKeyDown, true);
            recurringTabKey.docKeyDown = null;
        }
        if (recurringTabKey.docKeyUp) {
            document.removeEventListener('keyup', recurringTabKey.docKeyUp, true);
            recurringTabKey.docKeyUp = null;
        }
        recurringTabKey.initialized = false;
        recurringTabKey.keyPressed = {};
    },
    
    init: function() {
        recurringTabKey.keyPressed = {};
        recurringTabKey.initialized = true;
        
        recurringTabKey.docKeyDown = (e) => {
            recurringTabKey.keyPressed[e.key.toLowerCase()] = true;
            
            // Solo procesar si es Tab
            if (!recurringTabKey.keyPressed.tab) {
                return;
            }
            
            const focused = document.activeElement;
            const isShiftTab = recurringTabKey.keyPressed.shift;
            
            // Procesar solo el último grupo añadido (el más reciente tiene prioridad)
            for (let i = recurringTabKey.obj.length - 1; i >= 0; i--) {
                const group = recurringTabKey.obj[i];
                
                if (group.list && group.list.length > 0) {
                    // Modo lista: buscar el elemento actual
                    const currentIndex = group.list.indexOf(focused);
                    
                    if (currentIndex !== -1) {
                        e.preventDefault();
                        
                        let nextIndex;
                        if (isShiftTab) {
                            nextIndex = currentIndex - 1;
                            if (nextIndex < 0) {
                                nextIndex = group.list.length - 1;
                            }
                        } else {
                            nextIndex = currentIndex + 1;
                            if (nextIndex >= group.list.length) {
                                nextIndex = 0;
                            }
                        }
                        
                        group.list[nextIndex].focus();
                        return; // Salir después de procesar
                    }
                } else if (group.firstSelector && group.lastSelector) {
                    // Modo selector: verificar si estamos en primero o último
                    if (!isShiftTab && focused === group.lastSelector) {
                        e.preventDefault();
                        group.firstSelector.focus();
                        return;
                    } else if (isShiftTab && focused === group.firstSelector) {
                        e.preventDefault();
                        group.lastSelector.focus();
                        return;
                    }
                }
            }
        };
        
        recurringTabKey.docKeyUp = (e) => {
            recurringTabKey.keyPressed[e.key.toLowerCase()] = false;
        };
        
        document.addEventListener('keydown', recurringTabKey.docKeyDown, true);
        document.addEventListener('keyup', recurringTabKey.docKeyUp, true);
    },
    
    // Método helper para enfocar el primer elemento de un grupo
    focusFirst: function(name) {
        const group = recurringTabKey.obj.find(g => g.name === name);
        if (group) {
            if (group.list && group.list.length > 0) {
                group.list[0].focus();
            } else if (group.firstSelector) {
                group.firstSelector.focus();
            }
        }
    }
};


//--------------//
//--- HELPER ---//
//--------------//
var helper = {
    empty: true,
    status: 0,
    clear: function(){
        if(this.holder){
            this.empty = true;
            this.holder.innerHTML = '';
        }
    },
	log: function(text, clear){
        if(!this.target){
            let pos = Number(localStorage.getItem('helper123pos'));
            let keyPressed = {};
            let changepos = () => {
                this.status = 1;
                if(pos == 2){
                    this.target.style.top = '0';
                    this.target.style.bottom = 'auto';
                    this.target.style.left = 'auto';
                    this.target.style.right = '0';
                }else if(pos == 3){
                    this.target.style.top = 'auto';
                    this.target.style.bottom = '0';
                    this.target.style.left = 'auto';
                    this.target.style.right = '0';
                }else if(pos == 4){
                    this.target.style.top = 'auto';
                    this.target.style.bottom = '0';
                    this.target.style.left = '0';
                    this.target.style.right = 'auto';
                }else if(pos == 1){
                    this.target.style.top = '0';
                    this.target.style.bottom = 'auto';
                    this.target.style.left = '0';
                    this.target.style.right = 'auto';
                }
            }
            if(isNaN(pos) || pos == 0){
                pos = 1;
                localStorage.setItem('helper123pos', 1);
                
            }
            document.body.insertAdjacentHTML('beforeend','<div id="helper-123" style="box-shadow:0 0 30px rgba(0,0,0,0.5);z-index:1000000;border-radius:3px;display:none;position:fixed;top:0px;padding: 20px 0;background:#0059ff;color:white;border: solid 1px white"><div id="helper-123-close-btn" style="line-height:0;padding:6px 3px;color:white;cursor:pointer;user-select:none;position:absolute;top:2px;right:2px;font-family:sans-serif;font-size:12px">x</div><div id="helper-123-holder" style="min-width:200px;max-width:500px;width:100%;overflow:auto;max-height:250px;padding: 0 30px"></div></div>');
            this.target = document.querySelector('#helper-123');
            this.holder = document.querySelector('#helper-123-holder');
            document.querySelector('#helper-123-close-btn').addEventListener('click', (e) => {
                e.stopImmediatePropagation();
                this.hide();
            });
            this.holder.addEventListener('scroll',function(e){
                e.preventDefault();
            });
            document.addEventListener('keydown',(e) => {
                keyPressed[e.key.toLowerCase()] = true;
            });  
            document.addEventListener('keyup',(e) => {
                if(keyPressed.shift && keyPressed.p && helper.status){
                    pos ++;
                    if(pos > 4){
                        pos = 1;
                    }
                    localStorage.setItem('helper123pos', pos);
                    changepos();
                }
                if(keyPressed.shift && keyPressed.c && helper.status){
                    helper.clear();
                }
                if(keyPressed.shift && keyPressed.h && helper.status){
                    helper.hide();
                }
                if(keyPressed.shift && keyPressed.s){
                    helper.show();
                }
                keyPressed[e.key.toLowerCase()] = false;
            });
            changepos();        
        }
        this.status = 1;
		this.target.style.display = 'block';
        if(this.empty || clear){
            this.holder.innerHTML = text;
        }else{
            this.holder.innerHTML += '<br>'+text;
            this.holder.scrollTop = 9999;
        }
        this.empty = false;
	},
	show: function(){
		if(!!this.target){
            this.target.style.display = 'block';
            this.status = 1;
        }
	},
    hide: function(){
		if(!!this.target){
            this.target.style.display = 'none';
            this.status = 0;
        }
	}
}
//--------------//
//--- SYSTEM ---//
//--------------//
const system = {
    prefersReducedMotion: window.matchMedia(`(prefers-reduced-motion: reduce)`) === true || window.matchMedia(`(prefers-reduced-motion: reduce)`).matches === true,
	touchDevice: navigator.userAgent.match(/(iPhone|iPod|iPad|Android)/) && 'ontouchstart' in window,
	ios: (()=>{
		let version = -1;
		if (/(iPhone|iPod|iPad)/i.test(navigator.userAgent)){
			version = Number(String(navigator.userAgent.split("OS ")[1]).split("_")[0]);
		}
		return version;
	})(),
    isAppleDevice: (()=>{
        /* macosPlatforms = ['Macintosh', 'MacIntel', 'MacPPC', 'Mac68K'],
        windowsPlatforms = ['Win32', 'Win64', 'Windows', 'WinCE'],
        iosPlatforms = ['iPhone', 'iPad', 'iPod'], */
        let list = ['Mac OS', 'Macintosh', 'MacIntel', 'iPhone', 'iPad', 'iPod'];
        let result = false;
        list.filter((value)=>{
            if(window.navigator.userAgent.indexOf(value) !== -1){
                result = true;
            }
        });
        return result;
    })(),
	iphone: navigator.userAgent.match(/(iPhone|iPod)/),
	ipad: navigator.userAgent.match(/(iPad)/),
	isOpera: navigator.userAgent.indexOf("Opera"),
	ieOld: navigator.userAgent.indexOf('MSIE') !== -1,
	isIE: navigator.userAgent.indexOf('Trident/') !== -1,
    webkit: navigator.userAgent.toLocaleLowerCase().indexOf('webkit') !== -1,
    safari: navigator.userAgent.search("Safari") >= 0 && navigator.userAgent.search("Chrome") < 0,
	isPhone: (Math.min(screen.width,screen.height) < 768 || navigator.userAgent.match(/(iPhone|iPod)/)) && ('ontouchstart' in window || window.ontouchstart),
	android: navigator.userAgent.toLocaleLowerCase().indexOf('android') !== -1,
    isES6: (function(){
        try{
            Function("() => {};"); return true;
        }
        catch(exception){
            return false;
        }
    })(),
}
export {utils,addSwipeEvents,browserZoom,ImagePreloader,recurringTabKey,helper,system};

//---------------------//
//--- DOCUMENTATION ---//
//---------------------//

/*

//--- SET STYLES (PROTOTYPE) ---//

element.setStyles({properties})

element.setStyles({
    width: 200,
    opacity: 0.5,
    marginTop: 30,
    backgroundColor: 'red'
});

//--- UTILS ---//

target: String (querySelectorAll), NodeList (querySelectorAll, getElementsByName), HTMLCollection (getElementsByTagName, getElementsByClassName), Element (querySelector, getElementById)
classes: String, Array
properties: Object
excludedProperties: String ('margin', 'padding', 'border') or Array ['padding-top','padding-right','padding-bottom','padding-left','margin-top','margin-right','margin-bottom','margin-left','border-top','border-right','border-bottom','border-left']
//
utils.setStyles(target, {properties})
utils.remove(target)
utils.addClass(target, classes);
utils.linkify(str, settings); -> settings = {mailto: true, url: true, target: ''} -> return HTML String
utils.parsePseudoTags(str); -> return HTML String HTML // available tags ['a','div','span','b','i','strong','em','br','u','hr','sup','sub'], 
utils.validateEmail(str); -> return HTML String 
utils.getTransitionPropeties(element, forceTimeAsMillisecondsNumber); -> return {transitionDelay, transitionDuration, transitionProperty, transitionTimingFunction}
utils.hitTest(target1, target2); return true or false
utils.position(target, offset|Boolean); return {top,left}
utils.scrollTo(target, x-coord, y-coord); or utils.scrollTo(target, {
    top: Num, // Y axis px
    left: Num, // X axis px
    behavior: String,// 'smooth' or 'instant' or 'auto'
    complete: function(){} // callback on complete
});
utils.getDocumentSize(); return {width,height}
utils.outerWidth(target, excludedProperties); return width or [width,width...] 
utils.outerHeight(target, excludedProperties); return height or [height,height...] 
utils.size(target); -> return {
    width, //Get the current computed width for the first element in the set of matched elements or set the width of every matched element.
    height, //Get the current computed height for the first element in the set of matched elements or set the height of every matched element.
    innerWidth, //Get the current computed inner width (including padding but not border) for the first element in the set of matched elements or set the inner width of every matched element.
    innerHeight, //Get the current computed inner height (including padding but not border) for the first element in the set of matched elements or set the inner height of every matched element.
    outerWidth, //Get the current computed outer width (including padding, border, and margin) for the first element in the set of matched elements or set the outer width of every matched element.
    outerHeight, //Get the current computed outer height (including padding, border, and margin) for the first element in the set of matched elements or set the outer height of every matched element.
    paddingTop,
    paddingBottom,
    paddingLeft,
    paddingRight,
    marginTop,
    marginBottom,
    marginLeft,
    marginRight,
    borderLeft,
    borderRight,
    borderTop,
    borderBottom
} or [{width, height...},{width, height...}...]
utils.extend({obj1},{obj2},{objN}...);
utils.deepExtend({obj1},{obj2},{objN}...);
utils.copyTextToClipboard(String);
utils.getEmbedVideo(url:String);
utils.swipe(element|selector, {
    threshold: 50, //required min distance traveled to be considered swipe (default 50[px])
    restraint: 30, //maximum distance allowed at the same time in perpendicular direction (default 30[px])
    allowedTime: 300, //maximum time allowed to travel that distance (default 300[ms])
    preventScrolling: false, //prevent scrolling -> can also be controlled individually from 'touchstart', 'touchmove' or 'touchend' events
    stopPropagation: false, //prevent propagation of touch events -> can also be controlled individually from 'touchstart', 'touchmove' or 'touchend' events
    transitionDuration: 300, //transition duration to return to the original position (default 300ms)
    onSwipeLeft: () => {}, // Callback (optional)
	onSwipeRight: () => {}, // Callback (optional)
});

//--- ADD SWIPE EVENTS ---//

addSwipeEvents(element|selector, {
    threshold: 50, //required min distance traveled to be considered swipe (default 50[px])
    verticalLimit: 30, //maximum distance allowed at the same time in perpendicular direction (default 30[px])
    allowedTime: 300, //maximum time allowed to travel that distance (default 300[ms])
    preventScrolling: false, //prevent scrolling -> can also be controlled individually from 'touchstart', 'touchmove' or 'touchend' events
    stopPropagation: false, //prevent propagation of touch events -> can also be controlled individually from 'touchstart', 'touchmove' or 'touchend' events
    transitionDuration: 300, //transition duration to return to the original position (default 300ms)
    onSwipeLeft: () => {}, // Callback (optional)
	onSwipeRight: () => {}, // Callback (optional)
});
//--- usage example
addSwipeEvents('#selector', {
    preventScrolling: false,
    stopPropagation: true,
    onSwipeLeft: (e)=>{
        console.log('left');
    },
    onSwipeRight: (e)=>{
        console.log('right');
    }
});

//--- BROWSER ZOOM ---//

browserZoom.init(onchange:Function,includeTouchDevices:Boolean) 
browserZoom.getLevel(); return zoom level percent
browserZoom.level; zoom level percent

//--- IMAGE PRELOADER ---//

let enqueueExample = new ImagePreloader(Array || String,{
    onProgress: (data)=>{
        
    },
    onComplete: (data)=>{
        
    }
}); 
enqueueExample.getData();// return data object
// data -> {
    total: Number,
    loaded: Number,
    errors: Number,
    completed: Number,
    percent: Number,
    src, (available only when is a single image)
    sources: {
        src: String, (image path)
        index:Number,
        loaded:Boolean,
        status:String, ('loading', 'loaded', 'error')
        statusNumber:Number (0 || 1 || -1)
    },
}

//--- RECURRING TAB KEY ---//

first_element: Elements Array or Element or String (querySelector)
last_element: Element or String (querySelector)//is ignored when first element is Array
recurringTabKey.addGroup('group_name', first_element, last_element);
recurringTabKey.addGroup('group_name', first_element);// if last is undefined find focusable childs from first_element
recurringTabKey.removeGroup('group_name');
recurringTabKey.removeAllGroups();
recurringTabKey.clearEvents();//remove key events

//--- HELPER ---//

helper.log(content, clear[true/false]); Shift + p to change position
helper.log('hola mundo');
helper.log('hola mundo', true);
helper.clear();//Shift + c 
helper.hide();//Shift + h
helper.show();//Shift + s

//--- SYSTEM ---//

return:
system.touchDevice
system.ios
system.iphone
system.ipad
system.isAppleDevice
system.isOpera
system.ieOld
system.isIE
system.webkit
system.safari
system.isPhone
system.android
system.isES6

*/