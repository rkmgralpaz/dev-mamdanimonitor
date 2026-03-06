<?php

$pn = isset($_GET['pn']) ? $_GET['pn'] : 1;
$pn = $pn ?: 1;
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($pn > 1 && $action == 'load_policies'):

    get_template_part('partials/policies-programs-list');

else:

    get_header();

?>

    <div class="js-module page-policies-archive theme theme--1 theme--mode-light">

        <div class="archive-layout">

            <!-- sidebar -->
            <?php get_template_part('partials/components/component-archive-sidebar', null, [
                'title' => 'Policies & Programs',
                'post_type' => 'policies-programs'
            ]); ?>

            <!-- content -->
            <div class="archive-layout__content">

                <div class="archive-intro-desktop">
                    <?php
                    $title = get_field('title', 'landing_policies_programs');
                    $heading_tag = get_field('heading_tag', 'landing_policies_programs') ?: 'h2';
                    $intro = get_field('intro', 'landing_policies_programs');

                    echo process_learn_more_content(
                        $intro,
                        $title,
                        $heading_tag,
                        'font-body-lg theme__text--highlight'
                    );
                    ?>
                </div>

                <div class="policies-list">
                    <?php get_template_part('partials/policies-programs-list'); ?>
                </div>

                <?php
                global $policies_has_posts;
                if ($policies_has_posts):
                    echo get_button(array(
                        'html_text' => 'Load More',
                        'tag' => 'button',
                        'class' => 'policies-list__load-more-btn btn--ghost btn--puffy btn--icon-after',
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