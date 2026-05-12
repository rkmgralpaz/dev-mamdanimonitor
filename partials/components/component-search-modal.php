<?php

/**
 * Modal global de búsqueda.
 * Se abre con .js-search-modal-open (en el nav). Se cierra con X o tecla Escape.
 */
?>

<div class="search-modal js-module" id="search-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Search">

    <div class="search-modal__top">
        <?php
        echo get_button([
            'tag' => 'button',
            'class' => 'search-modal__close btn--ghost btn--icon-only js-search-modal-close',
            'icon' => 'close',
            'aria-label' => 'Close search',
        ]);
        ?>
    </div>

    <form class="search-modal__form" method="get" action="<?php echo esc_url(home_url('/')); ?>" role="search">

        <label for="search-modal-input" class="sr-only" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;">Search</label>

        <div class="search-modal__input-wrap js-search-modal-input-wrap">
            <span class="search-modal__icon" aria-hidden="true">
                <?php echo get_svg_icon('search-sm'); ?>
            </span>
            <input
                id="search-modal-input"
                class="search-modal__input font-label-md js-search-modal-input"
                type="search"
                name="s"
                placeholder="TYPE YOUR SEARCH"
                autocomplete="off"
                value="<?php echo isset($_GET['s']) ? esc_attr($_GET['s']) : ''; ?>">
            <button type="button" class="search-modal__clear js-search-modal-clear" aria-label="Clear search">
                <?php echo get_svg_icon('close'); ?>
            </button>
        </div>

        <?php
        echo get_button([
            'tag' => 'button',
            'type' => 'submit',
            'class' => 'search-modal__submit btn--primary btn--icon-only btn--puffy',
            'icon' => 'arrow-right',
            'aria-label' => 'Submit search',
        ]);
        ?>

    </form>

</div>
