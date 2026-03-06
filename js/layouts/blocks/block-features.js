import { initModuleUI } from "../../globals.js?v=015";

const startModule = (block) => {
    block.classList.add('loaded');

    const target = block;
    const header = block.querySelector('.component-header');
    const title = block.querySelector('.component-header__title');

    setTimeout(() => {
        initModuleUI({
            controlsEl: block.querySelector('.modulo-controls'),
            selectors: [
                {
                    label: 'Palette',
                    prefix: 'theme--',
                    target: target,
                    options: [
                        { value: 'blue', label: 'Blue' },
                        { value: 'red', label: 'Red' },
                        { value: 'yellow', label: 'Yellow' },
                        { value: 'green', label: 'Green' },
                        { value: 'purple', label: 'Purple' },
                    ]
                },
                {
                    label: 'Mode',
                    prefix: 'theme--mode-',
                    target: target,
                    options: [
                        { value: 'light', label: 'Light' },
                        { value: 'dark', label: 'Dark' },
                    ]
                },
                {
                    label: 'Header Layout',
                    prefix: 'layout--',
                    target: header,
                    options: [
                        { value: 'left', label: 'Left' },
                        { value: 'center', label: 'Center' },
                    ]
                },
                {
                    label: 'Title Style',
                    prefix: 'title-style--',
                    target: title,
                    options: [
                        { value: 'display', label: 'Display' },
                        { value: 'heading', label: 'Heading' },
                    ]
                },
            ]
        });
    }, 100);

};

export { startModule };
