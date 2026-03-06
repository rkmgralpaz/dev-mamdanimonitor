// ============================================
// API LOADERS
// ============================================
const APILoaders = {
    youtubeLoaded: false,
    youtubeLoading: false,
    youtubeCallbacks: [],
    
    vimeoLoaded: false,
    vimeoLoading: false,
    vimeoCallbacks: [],
    
    loadYouTubeAPI() {
        return new Promise((resolve) => {
            // Already loaded
            if (window.YT && window.YT.Player) {
                this.youtubeLoaded = true;
                resolve();
                return;
            }
            
            // Currently loading, add to queue
            if (this.youtubeLoading) {
                this.youtubeCallbacks.push(resolve);
                return;
            }
            
            // Start loading
            this.youtubeLoading = true;
            this.youtubeCallbacks.push(resolve);
            
            const tag = document.createElement('script');
            tag.src = "https://www.youtube.com/iframe_api";
            
            window.onYouTubeIframeAPIReady = () => {
                this.youtubeLoaded = true;
                this.youtubeLoading = false;
                this.youtubeCallbacks.forEach(cb => cb());
                this.youtubeCallbacks = [];
            };
            
            document.head.appendChild(tag);
        });
    },
    
    loadVimeoAPI() {
        return new Promise((resolve) => {
            // Already loaded
            if (window.Vimeo && window.Vimeo.Player) {
                this.vimeoLoaded = true;
                resolve();
                return;
            }
            
            // Currently loading, add to queue
            if (this.vimeoLoading) {
                this.vimeoCallbacks.push(resolve);
                return;
            }
            
            // Start loading
            this.vimeoLoading = true;
            this.vimeoCallbacks.push(resolve);
            
            const script = document.createElement('script');
            script.src = "https://player.vimeo.com/api/player.js";
            script.onload = () => {
                this.vimeoLoaded = true;
                this.vimeoLoading = false;
                this.vimeoCallbacks.forEach(cb => cb());
                this.vimeoCallbacks = [];
            };
            
            document.head.appendChild(script);
        });
    }
};

// ============================================
// UNIVERSAL VIDEO PLAYER CLASS
// ============================================
export default class UniversalVideoPlayer {
    constructor(container) {
        this.container = container;
        this.player = null;
        this.playerType = null; // 'youtube', 'vimeo', 'html5'
        this.isPlaying = false;
        this.isMuted = false;
        this.duration = 0;
        this.currentTime = 0;
        this.volume = 1;
        this.updateInterval = null;
        this.holder = null;
        this.videoTitle = 'title';
        this.videoSubs = [];
        this.videoPoster = '';
        this.showSubs = false;
        
        this.elements = {};

        this.icons = {
            play: `
            <svg class="svg-icon-play-2" width="24" height="24" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 24 24">
                <path class='svg__stroke' d="M7.8,21h8.4c1.7,0,2.5,0,3.2-.3.6-.3,1-.7,1.3-1.3.3-.6.3-1.5.3-3.2V7.8c0-1.7,0-2.5-.3-3.2-.3-.6-.7-1-1.3-1.3-.6-.3-1.5-.3-3.2-.3H7.8c-1.7,0-2.5,0-3.2.3-.6.3-1,.7-1.3,1.3-.3.6-.3,1.5-.3,3.2v8.4c0,1.7,0,2.5.3,3.2.3.6.7,1,1.3,1.3.6.3,1.5.3,3.2.3ZM9.8,15.6v-7.2l6,3.6-6,3.6Z" stroke="#F8F7F6" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none" />
            </svg>
            `,
            pause: `
            <svg class="svg-icon-pause-2" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path class='svg__stroke' d="M9.5 15V9M14.5 15V9M7.8 21H16.2C17.8802 21 18.7202 21 19.362 20.673C19.9265 20.3854 20.3854 19.9265 20.673 19.362C21 18.7202 21 17.8802 21 16.2V7.8C21 6.11984 21 5.27976 20.673 4.63803C20.3854 4.07354 19.9265 3.6146 19.362 3.32698C18.7202 3 17.8802 3 16.2 3H7.8C6.11984 3 5.27976 3 4.63803 3.32698C4.07354 3.6146 3.6146 4.07354 3.32698 4.63803C3 5.27976 3 6.11984 3 7.8V16.2C3 17.8802 3 18.7202 3.32698 19.362C3.6146 19.9265 4.07354 20.3854 4.63803 20.673C5.27976 21 6.11984 21 7.8 21Z" stroke="#F8F7F6" stroke-width="1.5" stroke-linecap="square"/>
            </svg>
            `,
            mute: `
            <svg class="svg-icon-mute-2" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
              <path class='svg__stroke' d="M22 8.99993L16 14.9999M16 8.99993L22 14.9999M9.63432 4.36561L6.46863 7.5313C6.29568 7.70425 6.2092 7.79073 6.10828 7.85257C6.01881 7.9074 5.92127 7.9478 5.81923 7.9723C5.70414 7.99993 5.58185 7.99993 5.33726 7.99993H3.6C3.03995 7.99993 2.75992 7.99993 2.54601 8.10892C2.35785 8.20479 2.20487 8.35777 2.10899 8.54594C2 8.75985 2 9.03987 2 9.59993V14.3999C2 14.96 2 15.24 2.10899 15.4539C2.20487 15.6421 2.35785 15.7951 2.54601 15.8909C2.75992 15.9999 3.03995 15.9999 3.6 15.9999H5.33726C5.58185 15.9999 5.70414 15.9999 5.81923 16.0276C5.92127 16.0521 6.01881 16.0925 6.10828 16.1473C6.2092 16.2091 6.29568 16.2956 6.46863 16.4686L9.63431 19.6342C10.0627 20.0626 10.2769 20.2768 10.4608 20.2913C10.6203 20.3038 10.7763 20.2392 10.8802 20.1175C11 19.9773 11 19.6744 11 19.0686V4.9313C11 4.32548 11 4.02257 10.8802 3.88231C10.7763 3.76061 10.6203 3.69602 10.4608 3.70858C10.2769 3.72305 10.0627 3.93724 9.63432 4.36561Z" stroke="#F8F7F6" stroke-width="1.5" stroke-linecap="square"/>
            </svg>
            `,
            unmute: `
            <svg class="svg-icon-unmute" width="24" height="24" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 24 24">
                <path class="svg__stroke" d="M9.6,4.4l-3.2,3.2c-.2.2-.3.3-.4.3,0,0-.2,0-.3.1-.1,0-.2,0-.5,0h-1.7c-.6,0-.8,0-1.1.1-.2,0-.3.2-.4.4-.1.2-.1.5-.1,1.1v4.8c0,.6,0,.8.1,1.1,0,.2.2.3.4.4.2.1.5.1,1.1.1h1.7c.2,0,.4,0,.5,0,.1,0,.2,0,.3.1.1,0,.2.1.4.3l3.2,3.2c.4.4.6.6.8.7.2,0,.3,0,.4-.2.1-.1.1-.4.1-1V4.9c0-.6,0-.9-.1-1-.1-.1-.3-.2-.4-.2-.2,0-.4.2-.8.7ZM17.1,9v6M21.6,6.5v11.1" fill="none" stroke="#000" stroke-linecap="round" stroke-width="1.5" />
            </svg>
            `,
            captions: `
            <svg class="svg-icon-captions" width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path class="svg__fill" d="M7.5,17.9c-.8,0-1.6-.2-2.2-.7s-1.2-1.2-1.5-2.1c-.4-.9-.6-1.9-.6-3.1s.2-2.3.6-3.1.9-1.6,1.5-2.1,1.4-.7,2.2-.7,1,0,1.4.3c.4.2.8.4,1.2.8.3.3.6.8.9,1.2s.4,1,.5,1.6h-1.4c0-.4-.2-.7-.3-1s-.3-.5-.6-.7c-.2-.2-.5-.4-.7-.5-.3-.1-.6-.2-.9-.2-.6,0-1.1.2-1.5.5-.4.4-.8.9-1,1.5-.2.7-.4,1.4-.4,2.3s.1,1.7.4,2.3.6,1.1,1,1.5.9.5,1.5.5.6,0,.9-.2c.3-.1.5-.3.7-.5s.4-.4.6-.7.3-.6.3-1h1.4c0,.6-.2,1.1-.5,1.6-.2.5-.5.9-.9,1.2s-.7.6-1.2.8c-.4.2-.9.3-1.4.3Z"/>
                <path class="svg__fill" d="M16.9,17.9c-.8,0-1.6-.2-2.2-.7s-1.2-1.2-1.5-2.1c-.4-.9-.6-1.9-.6-3.1s.2-2.3.6-3.1.9-1.6,1.5-2.1,1.4-.7,2.2-.7,1,0,1.4.3c.4.2.8.4,1.2.8.3.3.6.8.9,1.2s.4,1,.5,1.6h-1.4c0-.4-.2-.7-.3-1s-.3-.5-.6-.7c-.2-.2-.5-.4-.7-.5-.3-.1-.6-.2-.9-.2-.6,0-1.1.2-1.5.5-.4.4-.8.9-1,1.5-.2.7-.4,1.4-.4,2.3s.1,1.7.4,2.3.6,1.1,1,1.5.9.5,1.5.5.6,0,.9-.2c.3-.1.5-.3.7-.5s.4-.4.6-.7.3-.6.3-1h1.4c0,.6-.2,1.1-.5,1.6-.2.5-.5.9-.9,1.2s-.7.6-1.2.8c-.4.2-.9.3-1.4.3Z"/>
            </svg>
            `,
            captionsOff: `
            <svg class="svg-icon-captions-off" width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path class="svg__fill" d="M20.4,15.6c.2-.5.4-1,.5-1.6h-1.4c0,.4-.2.7-.3,1-.2.3-.3.5-.6.7s-.5.4-.7.5c-.1,0-.2,0-.3,0l-3.4-3.5c0-.3,0-.5,0-.8,0-.9.1-1.7.4-2.3.2-.7.6-1.2,1-1.5.4-.3.9-.5,1.5-.5s.6,0,.9.2c.3.1.5.3.7.5.2.2.4.5.6.7.2.3.3.6.3,1h1.4c0-.6-.2-1.2-.5-1.6-.2-.5-.5-.9-.9-1.2-.3-.3-.7-.6-1.2-.8-.4-.2-.9-.3-1.4-.3-.8,0-1.6.2-2.2.7-.7.5-1.2,1.2-1.5,2.1-.3.7-.5,1.5-.5,2.5L4.4,3l-1.1,1,2.4,2.4c-.2,0-.3.2-.5.3-.7.5-1.2,1.2-1.5,2.1-.4.9-.6,1.9-.6,3.1s.2,2.2.6,3.1c.4.9.9,1.6,1.5,2.1.7.5,1.4.7,2.2.7s1,0,1.4-.3c.4-.2.8-.5,1.2-.8.3-.3.6-.8.9-1.2.2-.5.4-1,.5-1.6h-1.4c0,.4-.2.7-.3,1-.2.3-.3.5-.6.7-.2.2-.5.4-.7.5-.3.1-.6.2-.9.2-.6,0-1.1-.2-1.5-.5-.4-.3-.8-.8-1-1.5-.2-.6-.4-1.4-.4-2.3s.1-1.7.4-2.3c.2-.7.6-1.2,1-1.5.3-.2.6-.4,1-.5l12.8,13.1,1.1-1-2.2-2.2c.3-.2.6-.4.9-.7.3-.3.6-.8.9-1.2Z"/>
            </svg>
            `
        };
    }

    async init(videoData) {
        this.destroy();
        
        const { type, id, url, title, poster, subs } = videoData;
        this.playerType = type;
        this.videoTitle = title;
        this.videoPoster = poster;
        this.videoSubs = subs;

        // Create UI
        this.createUI();

        // Initialize appropriate player
        switch(type) {
            case 'youtube':
                await this.initYouTube(id);
                break;
            case 'vimeo':
                await this.initVimeo(id);
                break;
            case 'html5':
                this.initHTML5(url);
                break;
        }

        this.attachControlEvents();
    }

    createUI() {
        this.container.innerHTML = `
            <div class="video-player-wrapper">
                <div class="video-poster" id="video-poster"></div>
                <div class="video-holder" id="video-holder"></div>
                <div class="video-subs"></div>
                <div class="video-controls">
                    <div class="progress-bar" id="progress-bar">
                        <div class="progress-bar-fill" id="progress-fill"></div>
                    </div>
                    <div class="controls-row">
                        <div class="video-title font-label-sm">
                            ${this.videoTitle}
                        </div>
                        <div class="controls-col">
                            <button id="play-pause-btn" class="control-btn btn btn--frosted btn--puffy btn--icon-after btn--icon-only btn--unhoverable" aria-label="Play/Pause">
                                <div class="btn__holder">
                                    <div class="btn__icon">
                                        ${this.icons.play}
                                    </div>
                                </div>
                            </button>
                            <span class="time-display" id="time-display">0:00 / 0:00</span>
                            <div class="volume-control">
                                <button id="mute-btn" class="control-btn mute-btn btn btn--frosted btn--puffy btn--icon-after btn--icon-only btn--unhoverable" aria-label="Mute">
                                    <div class="btn__holder">
                                        <div class="btn__icon">
                                            ${this.icons.mute}
                                        </div>
                                    </div>
                                </button>
                                <input type="range" class="volume-slider" id="volume-slider" min="0" max="100" value="100">
                            </div>
                            <button id="captions-btn" class="captions-btn control-btn btn btn--frosted btn--puffy btn--icon-after btn--icon-only btn--unhoverable" aria-label="Closed Captions">
                                <div class="btn__holder">
                                    <div class="btn__icon">
                                        ${this.icons.captions}
                                    </div>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        this.elements = {
            poster: document.getElementById('video-poster'),
            holder: document.getElementById('video-holder'),
            playPauseBtn: document.getElementById('play-pause-btn'),
            playPauseBtnIcon: document.querySelector('#play-pause-btn .btn__icon'),
            muteBtn: document.getElementById('mute-btn'),
            muteBtnIcon: document.querySelector('#mute-btn .btn__icon'),
            subsBtn: document.getElementById('captions-btn'),
            subsBtnIcon: document.querySelector('#captions-btn .btn__icon'),
            timeDisplay: document.getElementById('time-display'),
            progressBar: document.getElementById('progress-bar'),
            progressFill: document.getElementById('progress-fill'),
            volumeSlider: document.getElementById('volume-slider'),
            controls: this.container.querySelector('.video-controls'),
            subs: this.container.querySelector('.video-subs'),
        };
    }

    // ============================================
    // YOUTUBE PLAYER
    // ============================================
    async initYouTube(videoId) {
        // Ensure YouTube API is loaded
        await APILoaders.loadYouTubeAPI();
        
        return new Promise((resolve) => {
            this.elements.holder.innerHTML = '<div id="yt-player"></div>';
            if(!document.body.classList.contains('has-clicked')){
                this.elements.poster.style.backgroundImage = `url(${this.videoPoster})`;
            }
            this.player = new YT.Player('yt-player', {
                videoId: videoId,
                playerVars: {
                    controls: 0,
                    modestbranding: 1,
                    rel: 0,
                    playsinline: 1,
                    autoplay: 1,
                    mute: (/iP(ad|hone|od)/.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1)),
                    /* playlist: videoId,
                    loop: 1 */
                },
                events: {
                    onReady: (e) => {
                        
                        if(this.videoSubs.length){
                            this.elements.subsBtn.classList.add('show');

                            if(localStorage.getItem('adlVideoCaptions') == 'true'){
                                requestAnimationFrame(() => {
                                    this.elements.subsBtn.click();
                                });
                            }
                        }
                        
                        this.elements.holder.onclick = () => {
                            this.elements.playPauseBtn.click();
                        }

                        if((/iP(ad|hone|od)/.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1))){
                            setTimeout(() => {
                                this.elements.muteBtn.click();
                            }, 150);
                        }
                        
                        this.duration = this.player.getDuration();
                        this.startUpdateLoop();
                        resolve();
                    },
                    onStateChange: (e) => {
                        this.isPlaying = (e.data === YT.PlayerState.PLAYING);
                        this.updatePlayPauseButton();
                        if (this.isPlaying) {
                            this.startUpdateLoop();
                            this.elements.holder.style.opacity = 1;
                        } else {
                            this.stopUpdateLoop();
                        }
                    }
                }
            });
        });
    }

    // ============================================
    // VIMEO PLAYER
    // ============================================
    async initVimeo(videoId) {
        // Ensure Vimeo API is loaded
        await APILoaders.loadVimeoAPI();
        
        return new Promise((resolve) => {
            this.elements.holder.innerHTML = `<div id="vimeo-player"></div>`;
            if(!document.body.classList.contains('has-clicked')){
                this.elements.poster.style.backgroundImage = `url(${this.videoPoster})`;
            }
            this.player = new Vimeo.Player('vimeo-player', {
                id: videoId,
                controls: false,
                autoplay: window.location.hash,
                loop: true
            });

            this.player.ready().then(() => {

                if(this.videoSubs.length){
                    this.elements.subsBtn.classList.add('show');
                    if(localStorage.getItem('adlVideoCaptions') == 'true'){
                        requestAnimationFrame(() => {
                            this.elements.subsBtn.click();
                        });
                    }
                }

                this.elements.holder.onclick = () => {
                    this.elements.playPauseBtn.click();
                }

                this.player.getDuration().then(duration => {
                    this.duration = duration;
                });

                this.player.on('play', () => {
                    this.isPlaying = true;
                    this.updatePlayPauseButton();
                    this.startUpdateLoop();
                    this.elements.holder.style.opacity = 1;
                });

                this.player.on('pause', () => {
                    this.isPlaying = false;
                    this.updatePlayPauseButton();
                    this.stopUpdateLoop();
                });

                this.player.on('ended', () => {
                    this.isPlaying = false;
                    this.updatePlayPauseButton();
                    this.stopUpdateLoop();
                });

                this.startUpdateLoop();
                resolve();
            });
        });
    }

    // ============================================
    // HTML5 VIDEO PLAYER
    // ============================================
    initHTML5(videoUrl) {

        if(this.videoSubs.length){
            this.elements.subsBtn.classList.add('show');
            if(localStorage.getItem('adlVideoCaptions') == 'true'){
                requestAnimationFrame(() => {
                    this.elements.subsBtn.click();
                });
            }
        }
        
        this.elements.holder.innerHTML = `
            <video id="html5-player" playsinline autoplay loop>
                <source src="${videoUrl}" type="video/mp4">
            </video>
        `;
        if(!document.body.classList.contains('has-clicked')){
            this.elements.poster.style.backgroundImage = `url(${this.videoPoster})`;
        }

        this.player = document.getElementById('html5-player');
        this.elements.holder.onclick = () => {
            this.elements.playPauseBtn.click();
        }

        this.player.addEventListener('loadedmetadata', () => {
            this.duration = this.player.duration;
        });

        this.player.addEventListener('play', () => {
            this.isPlaying = true;
            this.updatePlayPauseButton();
            this.startUpdateLoop();
            this.elements.holder.style.opacity = 1;
        });

        this.player.addEventListener('pause', () => {
            this.isPlaying = false;
            this.updatePlayPauseButton();
            this.stopUpdateLoop();
        });

        this.player.addEventListener('ended', () => {
            this.isPlaying = false;
            this.updatePlayPauseButton();
            this.stopUpdateLoop();
        });

        this.player.addEventListener('timeupdate', () => {
            this.currentTime = this.player.currentTime;
        });
    }

    // ============================================
    // UNIFIED CONTROLS
    // ============================================
    async play() {
        switch(this.playerType) {
            case 'youtube':
                this.player.playVideo();
                break;
            case 'vimeo':
                await this.player.play();
                break;
            case 'html5':
                await this.player.play();
                break;
        }
    }

    async pause() {
        switch(this.playerType) {
            case 'youtube':
                this.player.pauseVideo();
                break;
            case 'vimeo':
                await this.player.pause();
                break;
            case 'html5':
                this.player.pause();
                break;
        }
    }

    async seekTo(seconds) {
        switch(this.playerType) {
            case 'youtube':
                this.player.seekTo(seconds, true);
                break;
            case 'vimeo':
                await this.player.setCurrentTime(seconds);
                break;
            case 'html5':
                this.player.currentTime = seconds;
                break;
        }
    }

    async setVolume(volume) {
        this.volume = volume;
        switch(this.playerType) {
            case 'youtube':
                this.player.setVolume(volume * 100);
                break;
            case 'vimeo':
                await this.player.setVolume(volume);
                break;
            case 'html5':
                this.player.volume = volume;
                break;
        }
    }

    async mute() {
        switch(this.playerType) {
            case 'youtube':
                this.player.mute();
                break;
            case 'vimeo':
                await this.player.setVolume(0);
                break;
            case 'html5':
                this.player.muted = true;
                break;
        }
        this.isMuted = true;
        this.elements.muteBtnIcon.innerHTML = this.icons.unmute;
    }

    async unmute() {
        switch(this.playerType) {
            case 'youtube':
                this.player.unMute();
                break;
            case 'vimeo':
                await this.player.setVolume(this.volume);
                break;
            case 'html5':
                this.player.muted = false;
                break;
        }
        this.isMuted = false;
        this.elements.muteBtnIcon.innerHTML = this.icons.mute;
    }

    async getCurrentTime() {
        switch(this.playerType) {
            case 'youtube':
                return this.player.getCurrentTime();
            case 'vimeo':
                return await this.player.getCurrentTime();
            case 'html5':
                return this.player.currentTime;
        }
    }

    // ============================================
    // UI UPDATES
    // ============================================
    updatePlayPauseButton() {
        this.elements.playPauseBtnIcon.innerHTML = this.isPlaying ? this.icons.pause : this.icons.play;
    }

    formatTime(seconds) {
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins}:${secs.toString().padStart(2, '0')}`;
    }

    async updateProgress() {
        const current = await this.getCurrentTime();
        this.currentTime = current;
        
        const percent = (current / this.duration) * 100;
        this.elements.progressFill.style.width = `${percent}%`;
        
        this.elements.timeDisplay.textContent = 
            `${this.formatTime(current)} / ${this.formatTime(this.duration)}`;

        this.updateSubtitle(current);
    }


    // Función unificada para actualizar subtítulos
    updateSubtitle(currentTime) {

        if(!this.showSubs || !this.videoSubs.length){
            this.elements.subs.textContent = '';
            this.elements.subs.style.display = 'none';
            this.elements.subs.removeAttribute('aria-label');
            return;
        }

        let time = currentTime * 1000;
        const activeSub = this.videoSubs.find(sub => 
            time >= sub.start && time <= sub.end
        );

        /* let activeSub = false;
        let time = currentTime * 1000;
        for(let i=0;i<this.videoSubs.length;i++){
            let sub = this.videoSubs[i];
            
            if(time * 1000 >= Number(sub.start) && time <= Number(sub.end)){
                activeSub = sub;
                break;
            }
        } */
    
        if (activeSub) {
            this.elements.subs.textContent = activeSub.text;
            this.elements.subs.style.display = 'block';
            this.elements.subs.setAttribute('aria-label', `Subtítulo: ${activeSub.text}`);
        } else {
            this.elements.subs.style.display = 'none';
            this.elements.subs.removeAttribute('aria-label');
        }
    }

    startUpdateLoop() {
        this.stopUpdateLoop();
        this.updateInterval = setInterval(() => {
            this.updateProgress();
        }, 100);
    }

    stopUpdateLoop() {
        if (this.updateInterval) {
            clearInterval(this.updateInterval);
            this.updateInterval = null;
        }
    }

    // ============================================
    // EVENT HANDLERS
    // ============================================
    attachControlEvents() {
        // Play/Pause
        this.elements.playPauseBtn.addEventListener('click', () => {
            if (this.isPlaying) {
                this.pause();
            } else {
                this.play();
            }
        });

        // Mute/Unmute
        this.elements.muteBtn.addEventListener('click', () => {
            if (this.isMuted) {
                this.unmute();
            } else {
                this.mute();
            }
        });

        //Subs show/hide
        this.elements.subsBtn.addEventListener('click', () => {
            this.showSubs = !this.showSubs;
            if(this.showSubs){
                this.elements.subsBtnIcon.innerHTML = this.icons.captionsOff;
                localStorage.setItem('adlVideoCaptions', 'true');
            }else{
                this.elements.subsBtnIcon.innerHTML = this.icons.captions;
                localStorage.setItem('adlVideoCaptions', 'false');
            }
            this.updateSubtitle(this.duration / this.elements.progressBar.clientWidth * this.elements.progressFill.clientWidth);
        });

        // Volume slider
        this.elements.volumeSlider.addEventListener('input', (e) => {
            const volume = e.target.value / 100;
            this.setVolume(volume);
            if (this.isMuted) {
                this.unmute();
            }
        });

        // Progress bar seek
        this.elements.progressBar.addEventListener('click', (e) => {
            this.updateSubtitle(this.duration / this.elements.progressBar.clientWidth * e.offsetX);
            this.elements.progressFill.style.width = `${e.offsetX}px`;
            const rect = this.elements.progressBar.getBoundingClientRect();
            const percent = (e.clientX - rect.left) / rect.width;
            const seekTime = percent * this.duration;
            this.seekTo(seekTime);
        });

        // Show controls on touch
        let hideTimeout;
        this.container.addEventListener('touchstart', () => {
            this.elements.controls.classList.add('show');
            clearTimeout(hideTimeout);
            hideTimeout = setTimeout(() => {
                this.elements.controls.classList.remove('show');
            }, 3000);
        });
    }

    destroy() {
        this.stopUpdateLoop();
        
        if (this.player) {
            switch(this.playerType) {
                case 'youtube':
                    this.player.destroy();
                    break;
                case 'vimeo':
                    this.player.destroy();
                    break;
                case 'html5':
                    this.player.pause();
                    this.player.src = '';
                    break;
            }
            this.player = null;
        }
        
        this.container.innerHTML = '';
    }
}