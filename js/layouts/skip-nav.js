/**
 * Skip Navigation & Accessibility Module
 * 
 * Handles skip-to-content and open-main-nav buttons
 */


export const startModule = (block) => {

    const skipToContentBtn = document.getElementById('skip-to-content-btn');
    const openMainNavBtn = document.getElementById('open-main-nav-btn');
    const mainContent = document.getElementById('main-content');
    const mainNav = document.querySelector('.header') || document.querySelector('nav');

    /**
     * Skip to main content
     */
    const skipToContent = () => {

        if (mainContent) {
            mainContent.setAttribute('tabindex', '-1');
            mainContent.focus();
            mainContent.scrollIntoView({ behavior: 'smooth', block: 'start' });

            // Remove tabindex after focus to maintain normal tab flow
            setTimeout(() => {
                mainContent.removeAttribute('tabindex');
            }, 100);
        }
    };

    /**
     * Open main navigation
     */
    const openMainNav = () => {
        if (mainNav) {
            // Try to find and trigger hamburger menu button
            const hamburger = mainNav.querySelector('.nav__hamburger') ||
                mainNav.querySelector('[aria-label*="menu" i]') ||
                mainNav.querySelector('button');

            if (hamburger) {
                hamburger.click();
                hamburger.focus();
            } else {
                // If no hamburger, just focus the first link in nav
                const firstLink = mainNav.querySelector('a');
                if (firstLink) {
                    firstLink.focus();
                    mainNav.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        }
    };

    // Event listeners
    if (skipToContentBtn) {
        skipToContentBtn.addEventListener('click', skipToContent);

        // Also allow Enter key when focused
        skipToContentBtn.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                skipToContent();
            }
        });
    }

    if (openMainNavBtn) {
        openMainNavBtn.addEventListener('click', openMainNav);

        // Also allow Enter key when focused
        openMainNavBtn.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openMainNav();
            }
        });
    }

    // Cleanup
    block.destroyModule = () => {
        if (skipToContentBtn) {
            skipToContentBtn.removeEventListener('click', skipToContent);
        }
        if (openMainNavBtn) {
            openMainNavBtn.removeEventListener('click', openMainNav);
        }
    };
};

