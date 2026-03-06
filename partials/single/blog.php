<?php
$post_id = get_the_ID();
?>

<article class="js-module page-single-blog">

    <header class="single-blog__header theme theme--1 theme--mode-bright">
        <div class="single-blog__header-inner">

            <?php
            echo get_button([
                'href'   => get_post_type_archive_link('blog'),
                'class'  => 'btn--plain btn--icon-before',
                'icon'   => 'arrow-left',
                'text'   => 'Back to all posts',
            ]);
            ?>

            <div class="single-blog__center">

                <?php
                $terms = wp_get_post_terms($post_id, 'blog-topic');
                if (!empty($terms) && !is_wp_error($terms)):
                ?>
                    <div>
                        <?php
                        $term_names = array_map(function ($term) {
                            return $term->name;
                        }, $terms);
                        get_template_part('partials/components/component-labels', null, ['terms' => $term_names]);
                        ?>
                    </div>
                <?php endif; ?>

                <?php
                $title = get_the_title($post_id);
                if (!empty($title)):
                ?>
                    <h1 class="single-blog__title font-heading-xl theme__text--highlight"><?= esc_html($title); ?></h1>
                <?php endif; ?>

                <?php
                $author = get_field('author', $post_id);
                $date = get_field('date', $post_id);
                ?>
                <div class="single-blog__meta font-body-md">
                    <?php if (!empty($author)): ?>
                        <span class="single-blog__author theme__text--default"><?= esc_html($author); ?></span>
                    <?php endif; ?>
                    <?php if (!empty($date)): ?>
                        <span class="single-blog__date theme__text--secondary"><?= esc_html($date); ?></span>
                    <?php endif; ?>
                </div>

            </div>

        </div>
    </header>

    <div class="single-blog__body">
        <?php
        $content = get_field('post-content', $post_id);
        if (!empty($content)):
        ?>
            <div class="single-blog__content font-body-lg-loose theme__text--default">
                <?= $content; ?>
            </div>
        <?php endif; ?>

        <?php
        echo get_button([
            'href'   => get_post_type_archive_link('blog'),
            'class'  => 'btn--plain btn--icon-before',
            'icon'   => 'arrow-left',
            'text'   => 'Back to all posts',
        ]);
        ?>
    </div>

</article>