const startModule = (block) => {
    const carousel = block.querySelector('.js-related-blog-carousel');
    const prevBtn = block.querySelector('.js-related-blog-prev');
    const nextBtn = block.querySelector('.js-related-blog-next');
    const controls = block.querySelector('.block-related-blog__controls');
    const items = block.querySelectorAll('.block-related-blog__item');
    const currentCounter = block.querySelector('.block-related-blog__current');
    const totalCounter = block.querySelector('.block-related-blog__total');

    if (!carousel || items.length === 0) return;

    let currentIndex = 0;
    const totalItems = items.length;
    let isScrolling = false;

    // Check if carousel needs scrolling
    const checkScrollNeeded = () => {
        const hasScroll = carousel.scrollWidth > carousel.clientWidth;
        if (controls) {
            controls.style.display = hasScroll ? '' : 'none';
        }
        return hasScroll;
    };

    // Update counter display
    const updateCounter = () => {
        if (currentCounter) {
            currentCounter.textContent = currentIndex + 1;
        }
    };

    // Update button states
    const updateButtons = () => {
        if (prevBtn) {
            prevBtn.disabled = currentIndex === 0;
        }
        if (nextBtn) {
            nextBtn.disabled = currentIndex === totalItems - 1;
        }
    };

    // Scroll to specific item
    const scrollToItem = (index) => {
        if (index < 0 || index >= totalItems) return;

        isScrolling = true;
        currentIndex = index;

        const item = items[index];
        const carouselRect = carousel.getBoundingClientRect();
        const itemRect = item.getBoundingClientRect();
        const paddingLeft = parseFloat(getComputedStyle(carousel).paddingLeft);

        // Calculate the scroll position to align the item with the left padding
        const scrollLeft = carousel.scrollLeft + (itemRect.left - carouselRect.left) - paddingLeft;

        carousel.scrollTo({
            left: scrollLeft,
            behavior: 'smooth'
        });

        updateCounter();
        updateButtons();

        // Reset flag after scroll completes
        setTimeout(() => {
            isScrolling = false;
        }, 600);
    };

    // Scroll by visible width
    const scrollByPage = (direction) => {
        isScrolling = true;

        const scrollAmount = carousel.clientWidth;
        const currentScroll = carousel.scrollLeft;
        const newScroll = direction === 'next'
            ? currentScroll + scrollAmount
            : currentScroll - scrollAmount;

        carousel.scrollTo({
            left: newScroll,
            behavior: 'smooth'
        });

        // Update current index based on new position
        setTimeout(() => {
            const paddingLeft = parseFloat(getComputedStyle(carousel).paddingLeft);
            const scrollLeft = carousel.scrollLeft;

            let closestIndex = 0;
            let closestDistance = Infinity;

            items.forEach((item, index) => {
                const itemLeft = item.offsetLeft - paddingLeft;
                const distance = Math.abs(scrollLeft - itemLeft);

                if (distance < closestDistance) {
                    closestDistance = distance;
                    closestIndex = index;
                }
            });

            currentIndex = closestIndex;
            updateCounter();
            updateButtons();
            isScrolling = false;
        }, 600);
    };

    // Previous button
    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            scrollToItem(currentIndex - 1);
        });
    }

    // Next button
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            scrollToItem(currentIndex + 1);
        });
    }

    // Detect scroll position to update current index
    let scrollTimeout;
    carousel.addEventListener('scroll', () => {
        // Don't update index if we're programmatically scrolling
        if (isScrolling) return;

        clearTimeout(scrollTimeout);

        scrollTimeout = setTimeout(() => {
            // Double check we're not scrolling programmatically
            if (isScrolling) return;

            const scrollLeft = carousel.scrollLeft;
            const scrollWidth = carousel.scrollWidth;
            const clientWidth = carousel.clientWidth;
            const paddingLeft = parseFloat(getComputedStyle(carousel).paddingLeft);

            // Check if we're at the end
            const atEnd = scrollLeft + clientWidth >= scrollWidth - 5; // 5px tolerance

            // Find which item is most visible
            let closestIndex = 0;
            let closestDistance = Infinity;

            items.forEach((item, index) => {
                const itemLeft = item.offsetLeft - paddingLeft;
                const distance = Math.abs(scrollLeft - itemLeft);

                if (distance < closestDistance) {
                    closestDistance = distance;
                    closestIndex = index;
                }
            });

            // If we're at the end, force to last item
            if (atEnd) {
                closestIndex = totalItems - 1;
            }

            if (closestIndex !== currentIndex) {
                currentIndex = closestIndex;
                updateCounter();
                updateButtons();
            }
        }, 650);
    });

    // Keyboard navigation
    carousel.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
            e.preventDefault();
            scrollToItem(currentIndex - 1);
        } else if (e.key === 'ArrowRight') {
            e.preventDefault();
            scrollToItem(currentIndex + 1);
        }
    });

    // Handle window resize
    let resizeTimeout;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => {
            checkScrollNeeded();
        }, 150);
    });

    // Initialize
    checkScrollNeeded();
    updateCounter();
    updateButtons();
};

export { startModule };
