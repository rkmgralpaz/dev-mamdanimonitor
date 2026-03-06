const startModule = (block) => {
    const mediaContainer = block.querySelector('.block-banner-vertical__media-background');
    if (!mediaContainer) return;

    const videoUrl = mediaContainer.dataset.videoUrl;

    const detectVideoType = (url) => {
        if (url.includes('youtube.com') || url.includes('youtu.be')) {
            return 'youtube';
        } else if (url.includes('vimeo.com')) {
            return 'vimeo';
        }
        return 'direct';
    };

    const getYouTubeId = (url) => {
        const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|&v=)([^#&?]*).*/;
        const match = url.match(regExp);
        return (match && match[2].length === 11) ? match[2] : null;
    };

    const getVimeoId = (url) => {
        const regExp = /vimeo.*\/(\d+)/i;
        const match = url.match(regExp);
        return match ? match[1] : null;
    };

    const createIframe = (src) => {
        const iframe = document.createElement('iframe');
        iframe.src = src;
        iframe.className = 'block-banner-vertical__bg-video';
        iframe.setAttribute('frameborder', '0');
        iframe.setAttribute('allow', 'autoplay; fullscreen; picture-in-picture');
        iframe.setAttribute('allowfullscreen', '');

        mediaContainer.innerHTML = '';
        mediaContainer.appendChild(iframe);

        const overlay = block.querySelector('.block-banner-vertical__overlay');
        if (overlay) {
            mediaContainer.appendChild(overlay);
        }

        setTimeout(() => {
            iframe.classList.add('is-loaded');
        }, 600);
    };

    const loadYouTube = () => {
        const videoId = getYouTubeId(videoUrl);
        if (!videoId) return;

        const embedUrl = `https://www.youtube.com/embed/${videoId}?` + new URLSearchParams({
            autoplay: '1',
            mute: '1',
            loop: '1',
            playlist: videoId,
            controls: '0',
            showinfo: '0',
            rel: '0',
            iv_load_policy: '3',
            modestbranding: '1',
            playsinline: '1',
            enablejsapi: '1',
            vq: 'hd1080',
            hd: '1'
        });

        createIframe(embedUrl);
    };

    const loadVimeo = () => {
        const videoId = getVimeoId(videoUrl);
        if (!videoId) return;

        const embedUrl = `https://player.vimeo.com/video/${videoId}?` + new URLSearchParams({
            autoplay: '1',
            loop: '1',
            muted: '1',
            background: '1',
            controls: '0',
            playsinline: '1'
        });

        createIframe(embedUrl);
    };

    const loadVideo = () => {
        const videoType = detectVideoType(videoUrl);

        switch (videoType) {
            case 'youtube':
                loadYouTube();
                break;
            case 'vimeo':
                loadVimeo();
                break;
        }
    };

    const bgImage = mediaContainer.querySelector('.block-banner-vertical__bg-image');
    const bgVideo = mediaContainer.querySelector('.block-banner-vertical__bg-video');

    if (bgImage) {
        if (bgImage.complete) {
            setTimeout(() => bgImage.classList.add('is-loaded'), 100);
        } else {
            bgImage.addEventListener('load', () => {
                bgImage.classList.add('is-loaded');
            });
        }
    }

    if (bgVideo && bgVideo.tagName === 'VIDEO') {
        bgVideo.addEventListener('loadeddata', () => {
            bgVideo.classList.add('is-loaded');
        });
        if (bgVideo.readyState >= 2) {
            setTimeout(() => bgVideo.classList.add('is-loaded'), 100);
        }
    }

    if (videoUrl) {
        loadVideo();
    }
};

export { startModule };
