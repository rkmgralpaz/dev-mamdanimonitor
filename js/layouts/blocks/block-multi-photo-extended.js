const startModule = (block) => {
    block.classList.add('loaded');

    const imageList = [];
    const imagesForPreloadWrap = block.querySelector('.images-for-preload');
    const imagesForPreload = block.querySelectorAll('.image-for-preload');
    const images = Array.from(block.querySelectorAll('.images__image'));

    imagesForPreload.forEach(el => imageList.push(el.dataset.src));
    if (imagesForPreloadWrap) imagesForPreloadWrap.remove();

    images.forEach((slotEl, i) => {
        const innerEl = slotEl.querySelector('.image__img');
        const src = imageList[i];
        if (!src || !innerEl) return;

        const img = new Image();
        img.onload = () => {
            innerEl.style.backgroundImage = `url(${src})`;
            innerEl.classList.add('image__img--loaded');
        };
        img.src = src;
    });

    const revealOrder = [4, 1, 5, 0, 3, 2];
    const INITIAL_DELAY = 500;
    const STAGGER = 280;

    revealOrder.forEach((slotIndex, step) => {
        const slotEl = images[slotIndex];
        if (!slotEl) return;
        setTimeout(() => {
            slotEl.classList.add('images__image--visible');
        }, INITIAL_DELAY + step * STAGGER);
    });
};

export { startModule };
