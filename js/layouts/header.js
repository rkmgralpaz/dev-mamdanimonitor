const startModule = (block) => {
  const overlay = document.querySelector('.nav__overlay');
  const hamburgerButton = document.querySelector('.nav__hamburger');
  const offCanvasMenu = document.querySelector('.nav__offcanvas');
  const offCanvasCloseButton = offCanvasMenu.querySelector('.nav__offcanvas-close');

  const desktopMenuButtons = document.querySelectorAll('.nav__link--button');
  const desktopSubmenuCloseButtons = document.querySelectorAll('.nav__submenu-close');
  const submenuToggles = document.querySelectorAll('.nav__offcanvas-submenu-toggle');
  const submenuBack = document.querySelectorAll('.nav__offcanvas-submenu-back');
  const submenuCloseButtons = document.querySelectorAll('.nav__offcanvas-submenu-close');

  // === Helpers ===
  const updateOverlay = () => {
    const anyDesktopOpen = document.querySelector('.nav__submenu.is-open');
    overlay.classList.toggle('is-open', !!anyDesktopOpen);
    document.body.classList.toggle('nav-overlay-open', !!anyDesktopOpen);
  };

  const closeDesktopSubmenu = (submenu) => {
    submenu.classList.remove('is-open');
    const button = submenu.closest('.nav__item')?.querySelector('.nav__link--button');
    if (button) button.setAttribute('aria-expanded', 'false');
  };

  const closeAllDesktopSubmenus = () => {
    document.querySelectorAll('.nav__submenu.is-open').forEach(closeDesktopSubmenu);
    updateOverlay();
  };

  // === Desktop: Submenu Toggle ===
  desktopMenuButtons.forEach(button => {
    button.addEventListener('click', (e) => {
      e.preventDefault();
      const submenu = button.closest('.nav__item')?.querySelector('.nav__submenu');
      document.querySelectorAll('.nav__submenu').forEach(sm => {
        if (sm !== submenu) closeDesktopSubmenu(sm);
      });
      if (submenu) {
        const isOpen = submenu.classList.toggle('is-open');
        button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      }
      updateOverlay();
    });
  });

  // === Desktop: Close Submenu ===
  desktopSubmenuCloseButtons.forEach(close => {
    close.addEventListener('click', () => {
      const submenu = close.closest('.nav__submenu');
      if (submenu) closeDesktopSubmenu(submenu);
      updateOverlay();
    });
  });

  // === Overlay & Escape Key ===
  if (overlay) {
    overlay.addEventListener('click', closeAllDesktopSubmenus);
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeAllDesktopSubmenus();
  });

  // === Mobile: Off-canvas Menu ===
  if (hamburgerButton && offCanvasMenu) {
    hamburgerButton.addEventListener('click', () => {
      offCanvasMenu.classList.add('is-open');
      hamburgerButton.classList.add('is-active');
      document.body.classList.add('nav-mobile-open');
      hamburgerButton.setAttribute('aria-expanded', 'true');
    });
  }

  if (offCanvasCloseButton && offCanvasMenu && hamburgerButton) {
    offCanvasCloseButton.addEventListener('click', () => {
      offCanvasMenu.classList.remove('is-open');
      hamburgerButton.classList.remove('is-active');
      document.body.classList.remove('nav-mobile-open');
      hamburgerButton.setAttribute('aria-expanded', 'false');
    });
  }

  // === Mobile: Off-canvas Submenus ===
  submenuToggles.forEach(toggle => {
    toggle.addEventListener('click', () => {
      const submenu = toggle.closest('.nav__offcanvas-item')?.querySelector('.nav__offcanvas-submenu');
      if (submenu) submenu.classList.add('is-open');
    });
  });

  submenuBack.forEach(back => {
    back.addEventListener('click', () => {
      const submenu = back.closest('.nav__offcanvas-submenu');
      if (submenu) submenu.classList.remove('is-open');
    });
  });

  submenuCloseButtons.forEach(close => {
    close.addEventListener('click', () => {
      const submenu = close.closest('.nav__offcanvas-submenu');
      if (submenu) submenu.classList.remove('is-open');
      if (offCanvasMenu && hamburgerButton) {
        offCanvasMenu.classList.remove('is-open');
        hamburgerButton.classList.remove('is-active');
        document.body.classList.remove('nav-mobile-open');
        hamburgerButton.setAttribute('aria-expanded', 'false');
      }
    });
  });

  // === Additional Theme Logic ===
  const applyThemeToHeader = () => {
    const body = document.body;
    const header = document.querySelector('.header');
    if (!header) return;

    if (!body.classList.contains('page-home')) {
      header.classList.add('theme', 'theme--mode-neutral');
    }

    const firstModule = document.querySelector('.module');
    if (!firstModule) {
      const firstPage = document.querySelector('[class*="page-"]');
      const colorThemes = ['theme--red', 'theme--blue', 'theme--purple', 'theme--green', 'theme--yellow'];
      if (firstPage) {
        colorThemes.forEach(themeClass => {
          if (firstPage.classList.contains(themeClass)) {
            header.classList.add(themeClass);
          }
        });
      }
    }

    if (firstModule) {
      const colorThemes = ['theme--red', 'theme--blue', 'theme--purple', 'theme--green', 'theme--yellow'];
      colorThemes.forEach(themeClass => {
        if (firstModule.classList.contains(themeClass)) {
          header.classList.add(themeClass);
        }
      });
    }

  };

  applyThemeToHeader();
};

export { startModule };