const startModule = (block) => {
    const mediaContainer = block;
    const image = mediaContainer.querySelector('.component-media__image img');
    const video = mediaContainer.querySelector('.component-media__video-player');
    const videoContainer = mediaContainer.querySelector('.component-media__video[data-video-url]');

    // Fade in para imágenes
    if (image) {
        const loadImage = () => {
            image.classList.add('is-loaded');
        };

        if (image.complete && image.naturalHeight !== 0) {
            loadImage();
        } else {
            image.addEventListener('load', loadImage);
            setTimeout(() => {
                if (!image.classList.contains('is-loaded')) {
                    loadImage();
                }
            }, 100);
        }
    }

    // Fade in para videos MP4
    if (video) {
        video.addEventListener('loadeddata', () => {
            video.classList.add('is-loaded');
        });
        if (video.readyState >= 2) {
            video.classList.add('is-loaded');
        }
    }

    // Lazy load de iframes (YouTube/Vimeo) con Intersection Observer
    if (videoContainer) {
        const videoUrl = videoContainer.dataset.videoUrl;
        const autoplay = videoContainer.dataset.autoplay === '1';
        const muted = videoContainer.dataset.muted === '1';
        const loop = videoContainer.dataset.loop === '1';
        const controls = videoContainer.dataset.controls === '1';

        const detectVideoType = (url) => {
            if (url.includes('youtube.com') || url.includes('youtu.be')) return 'youtube';
            if (url.includes('vimeo.com')) return 'vimeo';
            return 'direct';
        };

        const getYouTubeId = (url) => {
            const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
            const match = url.match(regExp);
            return (match && match[2].length === 11) ? match[2] : null;
        };

        const getVimeoId = (url) => {
            const regExp = /vimeo.*\/(\d+)/i;
            const match = url.match(regExp);
            return match ? match[1] : null;
        };

        const loadIframe = () => {
            const iframe = videoContainer.querySelector('iframe');
            if (iframe) return;

            const videoType = detectVideoType(videoUrl);
            let embedUrl = '';

            if (videoType === 'youtube') {
                const videoId = getYouTubeId(videoUrl);
                if (videoId) {
                    embedUrl = `https://www.youtube.com/embed/${videoId}?`;
                    embedUrl += autoplay ? 'autoplay=1&' : '';
                    embedUrl += muted ? 'mute=1&' : '';
                    embedUrl += loop ? `loop=1&playlist=${videoId}&` : '';
                    embedUrl += controls ? 'controls=1&' : 'controls=0&';
                    embedUrl += 'playsinline=1&rel=0&modestbranding=1';
                }
            } else if (videoType === 'vimeo') {
                const videoId = getVimeoId(videoUrl);
                if (videoId) {
                    embedUrl = `https://player.vimeo.com/video/${videoId}?`;
                    embedUrl += autoplay ? 'autoplay=1&' : '';
                    embedUrl += muted ? 'muted=1&' : '';
                    embedUrl += loop ? 'loop=1&' : '';
                    embedUrl += controls ? 'controls=1&' : 'controls=0&';
                    embedUrl += 'playsinline=1';
                }
            }

            if (embedUrl) {
                const embedContainer = videoContainer.querySelector('.component-media__video-embed');
                const cover = videoContainer.querySelector('.component-media__video-cover');
                const newIframe = document.createElement('iframe');
                newIframe.src = embedUrl;
                newIframe.frameBorder = '0';
                newIframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
                newIframe.allowFullscreen = true;
                embedContainer.appendChild(newIframe);

                newIframe.addEventListener('load', () => {
                    newIframe.classList.add('is-loaded');
                    if (cover) {
                        cover.style.display = 'none';
                    }
                });

                setTimeout(() => {
                    if (!newIframe.classList.contains('is-loaded')) {
                        newIframe.classList.add('is-loaded');
                        if (cover) {
                            cover.style.display = 'none';
                        }
                    }
                }, 1500);
            }
        };

        // Intersection Observer para lazy loading
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    loadIframe();
                    observer.unobserve(entry.target);
                }
            });
        }, {
            rootMargin: '200px'
        });

        observer.observe(videoContainer);
    }
};

export { startModule };
