export const startModule = (el) => {
    const list = el.querySelector('.js-ticker-list');
    const items = el.querySelectorAll('.js-ticker-item');
    const container = el.querySelector('.personnel-ticker-container');

    if (!list || items.length === 0 || !container) return;

    const containerHeight = container.offsetHeight;

    // Read timing from CSS variables
    const style = getComputedStyle(el);
    const transitionDuration = parseInt(style.getPropertyValue('--ticker-duration')) || 500;
    const scrollInterval = parseInt(style.getPropertyValue('--ticker-interval')) || 4000;

    // Clone items for infinite effect
    // We clone all items to ensure we have enough context for centering
    const originalCount = items.length;

    // Append a copy to the end
    items.forEach(item => {
        const clone = item.cloneNode(true);
        clone.classList.remove('active');
        list.appendChild(clone);
    });

    // Prepend a copy to the start for better reverse/initial context
    const itemsArray = Array.from(items);
    [...itemsArray].reverse().forEach(item => {
        const clone = item.cloneNode(true);
        clone.classList.remove('active');
        list.insertBefore(clone, list.firstChild);
    });

    const allItems = list.querySelectorAll('.js-ticker-item');

    // start at the first "original" item (index = originalCount)
    let currentIndex = originalCount;

    const updateActiveItem = (animate = true) => {
        if (animate) {
            list.style.transition = `transform ${transitionDuration}ms ease`;
            container.style.transition = `height ${transitionDuration}ms ease, top ${transitionDuration}ms ease`;
        } else {
            list.style.transition = 'none';
            container.style.transition = 'none';
        }

        // Remove active class from all
        allItems.forEach(item => item.classList.remove('active'));

        // Target item
        const activeItem = allItems[currentIndex];
        activeItem.classList.add('active');

        // Check if this is the simple variant (--mask) or complex variant (--calculated)
        const isCalculatedVariant = el.classList.contains('page-personnel-ticker--calculated');

        if (isCalculatedVariant) {
            // === VARIANT 2: Complex positioning logic ===
            const rawLineHeight = style.getPropertyValue('--ticker-line-height');
            const lineHeight = rawLineHeight.includes('px') ? parseFloat(rawLineHeight) : 30;
            const gap = parseFloat(style.getPropertyValue('--ticker-gap')) || 7;

            // Get previous, active, and next items
            const prevItem = allItems[currentIndex - 1];
            const nextItem = allItems[currentIndex + 1];

            // Calculate how many lines each item occupies
            const getLineCount = (item) => {
                if (!item) return 0;
                const itemHeight = item.offsetHeight;
                return Math.round(itemHeight / lineHeight);
            };

            const prevLines = getLineCount(prevItem);
            const activeLines = getLineCount(activeItem);
            const nextLines = getLineCount(nextItem);

            // Calculate optimal height to avoid cuts
            const maxPrevLines = Math.min(prevLines, 2);
            const availableForNext = Math.max(0, 5 - maxPrevLines - activeLines);
            const maxNextLines = Math.min(nextLines, availableForNext);

            // Calculate the precise height needed
            const totalLines = maxPrevLines + activeLines + maxNextLines;
            const gapsBetweenItems = (maxPrevLines > 0 ? 1 : 0) + (maxNextLines > 0 ? 1 : 0);
            const calculatedHeight = (totalLines * lineHeight) + (gapsBetweenItems * gap);

            // Adjust container height
            const baseHeight = (5 * lineHeight) + (4 * gap); // 178px default
            const finalHeight = Math.abs(calculatedHeight - baseHeight) > 1 ? calculatedHeight : baseHeight;
            container.style.height = `${finalHeight}px`;

            // Position the container so active item's top is at Y=90px of the wrapper
            const prevHeight = maxPrevLines * lineHeight + (maxPrevLines > 0 ? gap : 0);
            const targetYPosition = 80;
            const containerTop = targetYPosition - prevHeight;

            container.style.top = `${containerTop}px`;

            // Transform the list to align the active item
            const offset = -activeItem.offsetTop + prevHeight;
            list.style.transform = `translateY(${offset}px)`;

        } else {
            // === VARIANT 1: Simple centering logic ===
            // Just center the active item in the container
            const itemTop = activeItem.offsetTop;
            const itemHeight = activeItem.offsetHeight;
            const itemCenter = itemTop + (itemHeight / 2);
            const containerCenter = container.offsetHeight / 2;

            const offset = containerCenter - itemCenter;
            list.style.transform = `translateY(${offset}px)`;
        }

        // Handle Infinite Loop Reset
        if (currentIndex >= originalCount * 2) {
            // Reached the end of the first clone group
            setTimeout(() => {
                currentIndex = originalCount;
                updateActiveItem(false);
            }, transitionDuration);
        } else if (currentIndex < originalCount) {
            // In case of backward scroll (not used here but good for robustness)
            setTimeout(() => {
                currentIndex = originalCount * 2 - 1;
                updateActiveItem(false);
            }, transitionDuration);
        }
    };

    // Initial position
    updateActiveItem(false);
    el.classList.add('is-ready');

    let animationInterval;

    const startAnimation = () => {
        animationInterval = setInterval(() => {
            currentIndex++;
            updateActiveItem(true);
        }, scrollInterval);
    };

    const stopAnimation = () => {
        clearInterval(animationInterval);
    };

    // Intersection Observer will play/pause
    el.pauseModule = () => {
        stopAnimation();
    };

    el.playModule = () => {
        stopAnimation();
        startAnimation();
    };

    // Initial start
    startAnimation();
};
