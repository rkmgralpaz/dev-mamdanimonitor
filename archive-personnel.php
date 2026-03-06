<?php

$pn = isset($_GET['pn']) ? $_GET['pn'] : 1;
$pn = $pn ?: 1;
$action = isset($_GET['action']) ? $_GET['action'] : '';

$is_ajax = $pn > 1 && $action === 'load_personnel';

if ($is_ajax) :

    nocache_headers();

    get_template_part('partials/personnel-list');

else:

    get_header();

?>

    <div class="js-module page-personnel-archive theme theme--1 theme--mode-light">

        <div class="archive-layout">

            <!-- sidebar -->
            <?php get_template_part('partials/components/component-archive-sidebar', null, [
                'title' => 'Personnel',
                'post_type' => 'personnel'
            ]); ?>

            <!-- content -->
            <div class="archive-layout__content">

                <div class="archive-intro-desktop">
                    <?php
                    $title = get_field('title', 'landing_personnel');
                    $heading_tag = get_field('heading_tag', 'landing_personnel') ?: 'h2';
                    $intro = get_field('intro', 'landing_personnel');

                    echo process_learn_more_content(
                        $intro,
                        $title,
                        $heading_tag,
                        'font-body-lg theme__text--highlight'
                    );
                    ?>
                </div>

                <div class="personnel-list">
                    <?php get_template_part('partials/personnel-list'); ?>
                </div>

                <?php
                global $personnel_has_posts;
                if ($personnel_has_posts):
                    echo get_button(array(
                        'html_text' => 'Load More',
                        'tag' => 'button',
                        'class' => 'personnel-list__load-more-btn btn--ghost btn--puffy btn--icon-after',
                        'icon' => 'plus',
                        'data-animate' => 'fade-up',
                        'data-animate-delay' => '100',
                    ));
                endif;

                ?>

            </div>

        </div>

    </div>

<?php

    get_footer('', ['footer_class' => 'footer--surface-secondary']);

endif;

?>