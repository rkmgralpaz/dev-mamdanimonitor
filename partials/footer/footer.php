<?php

/**
 * Footer
 */

$site_logo = get_template_directory() . '/assets/site-logo/logo-footer.svg';

// Get menu repeaters
$menu_1 = [];
if (have_rows('website_options_menu_1', 'option')) {
    while (have_rows('website_options_menu_1', 'option')) {
        the_row();
        $link = get_sub_field('link');
        if ($link) {
            $menu_1[] = [
                'url' => $link['url'],
                'label' => $link['title'],
                'target' => $link['target']
            ];
        }
    }
}

$menu_2 = [];
if (have_rows('website_options_menu_2', 'option')) {
    while (have_rows('website_options_menu_2', 'option')) {
        the_row();
        $link = get_sub_field('link');
        if ($link) {
            $menu_2[] = [
                'url' => $link['url'],
                'label' => $link['title'],
                'target' => $link['target']
            ];
        }
    }
}

$menu_3 = [];
if (have_rows('website_options_menu_3', 'option')) {
    while (have_rows('website_options_menu_3', 'option')) {
        the_row();
        $link = get_sub_field('link');
        if ($link) {
            $menu_3[] = [
                'url' => $link['url'],
                'label' => $link['title'],
                'target' => $link['target']
            ];
        }
    }
}

// Get details and copy
$details = get_field('website_options_details', 'option');
$copy = get_field('website_options_copy', 'option');

// Get social links
$social = get_field('website_options_social', 'option');
$social_networks = [
    'facebook' => 'social-facebook',
    'instagram' => 'social-instagram',
    'linkedin' => 'social-linkedin',
    'twitter' => 'social-twitter',
    'youtube' => 'social-youtube',
    'tiktok' => 'social-tiktok'
];

// Get additional class from args
$footer_class = isset($args['footer_class']) ? $args['footer_class'] : '';
?>

<footer class="footer theme theme--1 theme--mode-light <?php echo esc_attr($footer_class); ?>">
    <div class="footer__container">

        <div class="footer__top">

            <!-- Logo and Details Column -->
            <div class="footer__column footer__column--details">
                <?php if (file_exists($site_logo)): ?>
                    <div class="footer__logo">
                        <?php echo file_get_contents($site_logo); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($details)): ?>
                    <div class="footer__details font-body-lg theme__text--default">
                        <?php echo $details; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Menus Column -->
            <div class="footer__menus">

                <!-- Menu 1 -->
                <?php if (!empty($menu_1)): ?>
                    <div class="footer__menu-column">
                        <?php foreach ($menu_1 as $item): ?>
                            <?php
                            echo get_button([
                                'href' => $item['url'],
                                'text' => $item['label'],
                                'target' => $item['target'],
                                'class' => 'btn--plain'
                            ]);
                            ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Menu 2 -->
                <?php if (!empty($menu_2)): ?>
                    <div class="footer__menu-column">
                        <?php foreach ($menu_2 as $item): ?>
                            <?php
                            echo get_button([
                                'href' => $item['url'],
                                'text' => $item['label'],
                                'target' => $item['target'],
                                'class' => 'btn--plain'
                            ]);
                            ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Menu 3 -->
                <?php if (!empty($menu_3)): ?>
                    <div class="footer__menu-column">
                        <?php foreach ($menu_3 as $item): ?>
                            <?php
                            echo get_button([
                                'href' => $item['url'],
                                'text' => $item['label'],
                                'target' => $item['target'],
                                'class' => 'btn--plain'
                            ]);
                            ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </div>

        </div>

        <div class="footer__bottom">

            <!-- Copyright -->
            <div class="footer__copy font-body-md theme__text--default">
                <?php if (!empty($copy)): ?>
                    <?php echo $copy; ?>
                <?php endif; ?>
            </div>

            <!-- Social Links -->
            <?php if (!empty($social)): ?>
                <div class="footer__social">
                    <?php foreach ($social_networks as $network => $icon_name): ?>
                        <?php if (!empty($social[$network])): ?>
                            <a href="<?php echo esc_url($social[$network]); ?>"
                                class="footer__social-link"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="<?php echo esc_attr(ucfirst($network)); ?>">
                                <?php
                                $icon_path = get_template_directory() . '/assets/general-icons/' . $icon_name . '.svg';
                                if (file_exists($icon_path)) {
                                    echo file_get_contents($icon_path);
                                }
                                ?>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>

    </div>
</footer>