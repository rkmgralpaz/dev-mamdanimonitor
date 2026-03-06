<?php get_header(); ?>

<?php
while (have_posts()) :
    the_post();
    get_template_part('partials/single/blog');
endwhile;
?>

<?php

$show_related = get_field('show_related_posts');
echo "<!-- DEBUG: show_related = " . var_export($show_related, true) . " -->";

if ($show_related) {
    $mode = get_field('related_posts_mode');
    echo "<!-- DEBUG: mode = " . var_export($mode, true) . " -->";

    $related_posts = [];
    $current_post_id = get_the_ID();
    echo "<!-- DEBUG: current_post_id = " . $current_post_id . " -->";

    if ($mode === 'manual') {
        // Manually selected posts - exclude current post
        $manual_posts = get_field('related_posts_manual');
        if (!empty($manual_posts)) {
            $related_posts = array_filter($manual_posts, function ($post) use ($current_post_id) {
                return $post->ID !== $current_post_id;
            });
        }
    } else {
        // Auto-generated: get posts from same taxonomy
        $terms = wp_get_post_terms($current_post_id, 'blog-topic', ['fields' => 'ids']);
        echo "<!-- DEBUG: terms found = " . var_export($terms, true) . " -->";

        if (!empty($terms) && !is_wp_error($terms)) {
            $related_query = new WP_Query([
                'post_type'      => 'blog',
                'posts_per_page' => 5,
                'post__not_in'   => [$current_post_id],
                'tax_query'      => [[
                    'taxonomy' => 'blog-topic',
                    'field'    => 'term_id',
                    'terms'    => $terms,
                ]],
                'meta_key'       => 'date',
                'orderby'        => 'meta_value',
                'order'          => 'DESC'
            ]);

            echo "<!-- DEBUG: taxonomy query found = " . $related_query->found_posts . " posts -->";

            if ($related_query->have_posts()) {
                $related_posts = $related_query->posts;
            }
            wp_reset_postdata();
        }

        // Fallback: if no related posts found by taxonomy, get recent posts
        if (empty($related_posts)) {
            echo "<!-- DEBUG: Using fallback query -->";

            $fallback_query = new WP_Query([
                'post_type'      => 'blog',
                'posts_per_page' => 5,
                'post__not_in'   => [$current_post_id],
                'meta_key'       => 'date',
                'orderby'        => 'meta_value',
                'order'          => 'DESC'
            ]);

            echo "<!-- DEBUG: fallback query found = " . $fallback_query->found_posts . " posts -->";

            if ($fallback_query->have_posts()) {
                $related_posts = $fallback_query->posts;
            }
            wp_reset_postdata();
        }
    }

    echo "<!-- DEBUG: related_posts count = " . count($related_posts) . " -->";

    if (!empty($related_posts)) {
        echo "<!-- DEBUG: Rendering related blog block -->";

        // Render related blog block
        $title = 'You may also like';
        if ($mode === 'manual') {
            $custom_title = get_field('title');
            if (!empty($custom_title)) {
                $title = $custom_title;
            }
        }

        $block = [
            'title'       => $title,
            'heading_tag' => 'h2',
            'items'       => $related_posts
        ];
        include(locate_template('partials/blocks/block-related-blog.php'));
    } else {
        echo "<!-- DEBUG: No related posts to show -->";
    }
} else {
    echo "<!-- DEBUG: show_related is FALSE or empty -->";
}
?>

<?php
get_footer('', ['footer_class' => 'footer--surface-secondary']);
