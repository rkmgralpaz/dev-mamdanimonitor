<?php
add_action('acf/input/admin_footer', function () { ?>
<script type="text/javascript">
(function($){
    if (typeof acf === 'undefined') return;

    // Per-field request token to prevent stale async overwrites
    const reqTokenByField = new WeakMap();

    function normalizeUrl(url){
        if (!url) return '';
        return String(url).trim();
    }

    function detectPlatform(url){
        const u = url.toLowerCase();
        if (u.includes('youtube.com') || u.includes('youtu.be')) return 'youtube';
        if (u.includes('vimeo.com')) return 'vimeo';
        if (u.includes('dailymotion.com') || u.includes('dai.ly')) return 'dailymotion';
        return 'unknown';
    }

    function isYouTubeShort(url){
        try {
            const u = new URL(url, window.location.origin);
            const host = u.hostname.replace(/^www\./,'').toLowerCase();
            const path = u.pathname || '';

            // Primary: explicit shorts path
            if (host.includes('youtube.com') && path.includes('/shorts/')) return true;

            // Secondary: youtu.be/<id> with no "/watch" etc.
            // Many Shorts share links are youtu.be/<id> with or without params,
            // but we only treat it as Shorts if the ORIGINAL url clearly indicates Shorts.
            // If you want to treat all youtu.be links as Shorts, toggle the next line to true.
            return false;
        } catch(e){
            return (url.indexOf('/shorts/') !== -1);
        }
    }

    function extractYouTubeId(url){
        try{
            const u = new URL(url, window.location.origin);
            const host = u.hostname.replace(/^www\./,'').toLowerCase();

            if (host === 'youtu.be') {
                const id = (u.pathname || '').replace('/','').trim();
                return id ? id.substring(0, 11) : '';
            }

            if (host.includes('youtube.com')) {
                if ((u.pathname || '').includes('/shorts/')) {
                    const parts = u.pathname.split('/shorts/');
                    if (parts[1]) return parts[1].split('/')[0].substring(0, 11);
                }
                const v = u.searchParams.get('v');
                if (v) return v.substring(0, 11);
            }
        } catch(e){}

        // Fallback regex
        const m = String(url).match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|shorts\/))([^?&#/\s]{11})/i);
        return m && m[1] ? m[1] : '';
    }

    function extractVimeoId(url){
        const m = String(url).match(/vimeo\.com\/(\d+)/i);
        return m && m[1] ? m[1] : '';
    }

    $(document).on('blur change keyup', '.flex-media-gallery [data-name="video_url"] input[type="url"], .flex-testimonials [data-name="video_url"] input[type="url"]', function () {
        const $this = $(this);
        const $parent = $this.closest('.acf-fields');
        const url = $this.val();
        const platform = detectPlatform(url);
        const $poster = $parent.find('[data-name="poster_default"] input[type="text"]');
        const $aspect_ratio = $parent.find('[data-name="aspect_ratio"] input[type="text"]');
        const $plattform = $parent.find('[data-name="plattform"] input[type="text"]');
        if(platform != 'unknown'){
            let poster;
            let aspectRatio;
            //
            // --- YouTube Shorts: hard force 9:16 and skip oEmbed to prevent overwrite ---
            if (platform === 'youtube' && isYouTubeShort(url)) {
                const id = extractYouTubeId(url);
                if (id) {
                    poster = 'https://img.youtube.com/vi/' + id + '/maxresdefault.jpg';
                }
                aspectRatio = '9:16';
            }else if (platform === 'youtube') {
                const id = extractYouTubeId(url);
                if (id) {
                    poster = 'https://img.youtube.com/vi/' + id + '/maxresdefault.jpg';
                }
                aspectRatio = '16:9';

                const watchUrl = 'https://www.youtube.com/watch?v=' + id;

                fetch('https://www.youtube.com/oembed?url=' + encodeURIComponent(watchUrl) + '&format=json')
                    .then(r => r.json())
                    .then(data => {
                        if (data && data.thumbnail_url){
                            poster = data.thumbnail_url;
                            $poster.val(poster);
                        }
                        if (data && data.width && data.height) {
                            const ratio = data.width / data.height;
                            // Very simple buckets; adjust if you need more
                            let label = '1:1';
                            if (ratio > 1.6) label = '16:9';
                            if (ratio < 0.9) label = '9:16';
                            aspectRatio = label;
                            $aspect_ratio.val(aspectRatio);
                        }
                    })
                    .catch(() => {});

            }else if (platform === 'vimeo') {
                fetch('https://vimeo.com/api/oembed.json?url=' + encodeURIComponent(url))
                    .then(r => r.json())
                    .then(data => {
                        if (data && data.thumbnail_url){
                            poster = data.thumbnail_url;
                            $poster.val(poster);
                        }
                        if (data && data.width && data.height) {
                            const ratio = data.width / data.height;
                            let label = '1:1';
                            if (ratio > 1.6) label = '16:9';
                            if (ratio < 0.9) label = '9:16';
                            aspectRatio = label;
                            $aspect_ratio.val(aspectRatio);
                        }
                    })
                    .catch(() => {});
            }else if (platform === 'dailymotion') {
                // Dailymotion thumbnails are accessible by ID, but URL formats vary.
                // We'll do a lightweight oEmbed attempt first.
                fetch('https://www.dailymotion.com/services/oembed?format=json&url=' + encodeURIComponent(url))
                    .then(r => r.json())
                    .then(data => {
                        if (data && data.thumbnail_url){
                            poster = data.thumbnail_url;
                            $poster.val(poster);
                        }
                        if (data && data.width && data.height) {
                            const ratio = data.width / data.height;
                            let label = '1:1';
                            if (ratio > 1.6) label = '16:9';
                            if (ratio < 0.9) label = '9:16';
                            aspectRatio = label;
                            $aspect_ratio.val(aspectRatio);
                        }
                    })
                    .catch(() => {});
            }
            //
            //
            $poster.val(poster);
            $aspect_ratio.val(aspectRatio);
            $plattform.val(platform);
        }else{
            $poster.val('');
            $aspect_ratio.val('');
            $plattform.val('');
        }
    });

})(jQuery);
</script>
<?php });
