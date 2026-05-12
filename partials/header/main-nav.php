<?php

/**
 * Main Navigation
 */

$is_single_blog = is_singular('blog');
$nav_mode = $is_single_blog ? 'theme--mode-bright' : 'theme--mode-light';
$site_logo = get_template_directory() . '/assets/site-logo/logo-header' . ($is_single_blog ? '-white-2' : '') . '.svg';

$nav_items = [];
if (have_rows('website_options_primary_menu', 'option')) {
    while (have_rows('website_options_primary_menu', 'option')) {
        the_row();
        $link = get_sub_field('link');
        if ($link) {
            $nav_items[] = [
                'url' => $link['url'],
                'label' => $link['title']
            ];
        }
    }
}

$mobile_menu_items = [];
if (have_rows('website_options_secondary_menu', 'option')) {
    while (have_rows('website_options_secondary_menu', 'option')) {
        the_row();
        $link = get_sub_field('link');
        if ($link) {
            $mobile_menu_items[] = [
                'url' => $link['url'],
                'label' => $link['title'],
                'external' => $link['target'] === '_blank'
            ];
        }
    }
}
?>

<nav class="main-nav theme theme--1 <?php echo $nav_mode; ?>" aria-label="Main navigation">

    <div class="main-nav__container">
        <div class="main-nav__left">
            <div class="main-nav__logo">
                <a href="<?php echo home_url('/'); ?>" aria-label="Go to homepage">
                    <?php
                    if (file_exists($site_logo)) {
                        echo file_get_contents($site_logo);
                    }
                    ?>
                </a>
            </div>
        </div>

        <ul class="main-nav__menu">
            <?php foreach ($nav_items as $item): ?>
                <li class="main-nav__item">
                    <a href="<?php echo esc_url($item['url']); ?>" class="font-label-sm main-nav__link">
                        <?php echo esc_html($item['label']); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="main-nav__right">
            <div class="main-nav__hamburger-container">

                <?php
                $donate_btn = get_field('donate_button','options');
                if(!empty($donate_btn)):
                    $donate_btn_icon = $donate_btn['target'] == '_blank' ? 'arrow-up-right' : 'arrow-right';
                    echo get_button(array(
                        'html_text' => $donate_btn['title'],
                        'href' => $donate_btn['url'],
                        'target' => $donate_btn['target'],
                        'class' => 'main-nav__donate-btn btn--ghost btn--icon-after',
                        'icon' => $donate_btn_icon,
                    ));
                endif;

                echo get_button([
                    'tag' => 'button',
                    'class' => 'main-nav__search-btn btn--ghost btn--icon-only js-search-modal-open',
                    'icon' => 'search-sm',
                    'aria-label' => 'Open search',
                    'aria-haspopup' => 'dialog',
                    'aria-controls' => 'search-modal',
                ]);
                ?>

                <button class="main-nav__hamburger btn--pill"
                    aria-label="Open mobile menu"
                    aria-expanded="false">
                    <span class="main-nav__hamburger-icon"></span>
                </button>

                <div class="main-nav__mobile-menu">
                    <ul class="main-nav__mobile-menu-list">
                        <?php foreach ($mobile_menu_items as $item): ?>
                            <li class="main-nav__mobile-item">
                                <a href="<?php echo esc_url($item['url']); ?>"
                                    class="main-nav__mobile-link font-label-sm"
                                    <?php echo isset($item['external']) && $item['external'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                                    <?php echo esc_html($item['label']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>