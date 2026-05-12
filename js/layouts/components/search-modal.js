// Search Modal: abrir/cerrar global. Trigger por .js-search-modal-open, cierre por .js-search-modal-close + Escape.

const startModule = (modal) => {
    if (!modal) return;

    const body = document.body;
    const input = modal.querySelector('.js-search-modal-input');
    const inputWrap = modal.querySelector('.js-search-modal-input-wrap');
    const clearBtn = modal.querySelector('.js-search-modal-clear');
    const openBtns = document.querySelectorAll('.js-search-modal-open');
    const closeBtns = modal.querySelectorAll('.js-search-modal-close');

    const syncClearVisibility = () => {
        if (!inputWrap || !input) return;
        inputWrap.classList.toggle('has-value', input.value.length > 0);
    };

    if (input) {
        input.addEventListener('input', syncClearVisibility);
        syncClearVisibility();
    }

    if (clearBtn && input) {
        clearBtn.addEventListener('click', (e) => {
            e.preventDefault();
            input.value = '';
            syncClearVisibility();
            input.focus();
        });
    }

    const open = () => {
        modal.classList.add('search-modal--open');
        modal.setAttribute('aria-hidden', 'false');
        body.classList.add('search-modal-open');
        setTimeout(() => { if (input) input.focus(); }, 50);
    };

    const close = () => {
        modal.classList.remove('search-modal--open');
        modal.setAttribute('aria-hidden', 'true');
        body.classList.remove('search-modal-open');
    };

    openBtns.forEach(btn => btn.addEventListener('click', (e) => {
        e.preventDefault();
        open();
    }));

    closeBtns.forEach(btn => btn.addEventListener('click', (e) => {
        e.preventDefault();
        close();
    }));

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('search-modal--open')) {
            close();
        }
    });
};

export { startModule };
