const startModule = (card) => {
    const button = card.querySelector('.component-blog-card__cta');

    if (!button) return;

    // Solo aplicar hover en desktop (> 1120px)
    const isDesktop = window.matchMedia('(min-width: 1120px)').matches;

    if (isDesktop) {
        card.addEventListener('mouseenter', () => {
            button.classList.add('is-hovered');
        });

        card.addEventListener('mouseleave', () => {
            button.classList.remove('is-hovered');
        });
    }
};

export { startModule };
