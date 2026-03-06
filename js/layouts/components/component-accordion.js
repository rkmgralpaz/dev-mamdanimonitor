const startModule = (block) => {
    console.log('Accordion module iniciado', block);
    block.classList.add('loaded');
    //
    const accordion = block;
    const exclusiveMode = accordion.dataset.exclusive === 'true';
    const buttons = accordion.querySelectorAll('.component-accordion__button');
    console.log('Botones encontrados:', buttons.length);
    //
    buttons.forEach(button => {
        const panelId = button.getAttribute('aria-controls');
        const panel = document.getElementById(panelId);
        const iconBtn = button.querySelectorAll('.btn');
        let running = false;
        //
        if (!!iconBtn) {
            button.addEventListener('mouseenter', () => {
                iconBtn.forEach(elem => {
                    elem.classList.add('hover');
                });
            });
            button.addEventListener('mouseleave', () => {
                iconBtn.forEach(elem => {
                    elem.classList.remove('hover');
                });
            });
        }
        //
        button.addEventListener('click', () => {
            console.log('Click en botón de accordion');
            const isExpanded = button.getAttribute('aria-expanded') === 'true';
            if (running) return false;
            running = true;
            //
            if (exclusiveMode) {
                buttons.forEach(otherBtn => {
                    const otherPanel = document.getElementById(otherBtn.getAttribute('aria-controls'));
                    if (otherBtn !== button && otherBtn.getAttribute('aria-expanded') === 'true') {
                        otherPanel.style.height = otherPanel.scrollHeight + 'px';
                        requestAnimationFrame(() => {
                            otherPanel.style.height = '0px';
                        });
                        otherPanel.addEventListener('transitionend', function handler() {
                            otherPanel.hidden = true;
                            otherPanel.removeEventListener('transitionend', handler);
                        });
                        otherBtn.setAttribute('aria-expanded', 'false');
                    }
                });
            }
            //
            if (isExpanded) {
                panel.style.height = panel.scrollHeight + 'px';
                requestAnimationFrame(() => {
                    panel.style.height = '0px';
                });
                panel.addEventListener('transitionend', function handler() {
                    panel.hidden = true;
                    running = false;
                    panel.removeEventListener('transitionend', handler);
                });
                button.setAttribute('aria-expanded', 'false');
            } else {
                panel.hidden = false;
                const height = panel.scrollHeight;
                panel.style.height = '0px';
                requestAnimationFrame(() => {
                    panel.style.height = height + 'px';
                });
                panel.addEventListener('transitionend', function handler() {
                    panel.style.height = 'auto';
                    running = false;
                    panel.removeEventListener('transitionend', handler);
                });
                button.setAttribute('aria-expanded', 'true');
            }
        });
    });
};

export { startModule };
