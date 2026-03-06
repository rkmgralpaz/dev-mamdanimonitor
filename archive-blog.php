<?php

get_header();

// Archive header content
$header_data = array(
    'label'             => '',
    'heading_tag_label' => 'p',
    'title'             => 'LATEST FROM ADL',
    'heading_tag'       => 'h1',
    'blurb'             => '',
    'text_align'        => 'center',
);

// Custom query to order by ACF date field
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
$blog_query = new WP_Query(array(
    'post_type'      => 'blog',
    'posts_per_page' => get_option('posts_per_page'),
    'paged'          => $paged,
    'meta_key'       => 'date',
    'orderby'        => 'meta_value',
    'order'          => 'DESC'
));
?>

<div class="module theme theme--1 theme--mode-light js-module archive-blog">

    <?php
    // Display header using component-header
    get_template_part('partials/components/component', 'header', $header_data);
    ?>

    <div class="archive-blog__container" data-animate="fade-up">
        <div class="archive-blog__grid">
            <?php
            if ($blog_query->have_posts()) :
                while ($blog_query->have_posts()) : $blog_query->the_post();
                    // Get taxonomies
                    $taxonomies = get_object_taxonomies('blog', 'objects');
                    $terms = array();

                    foreach ($taxonomies as $taxonomy) {
                        if ($taxonomy->public) {
                            $post_terms = get_the_terms(get_the_ID(), $taxonomy->name);
                            if ($post_terms && !is_wp_error($post_terms)) {
                                foreach ($post_terms as $term) {
                                    $terms[] = $term->name;
                                }
                            }
                        }
                    }

                    // Get post data
                    $entry_type = get_field('entry_type');
                    $is_external = ($entry_type === 'external');
                    $permalink = $is_external && get_field('external_url') ? get_field('external_url') : get_permalink();

                    $post_data = array(
                        'terms'       => $terms,
                        'date'        => get_field('date') ? get_field('date') : get_the_date('M j, Y'),
                        'author'      => get_field('author') ? get_field('author') : '',
                        'title'       => get_the_title(),
                        'blurb'       => get_field('blurb') ? get_field('blurb') : get_the_excerpt(),
                        'permalink'   => $permalink,
                        'is_external' => $is_external,
                        'button_text' => get_field('button_text') ? get_field('button_text') : 'Read',
                    );

                    get_template_part('partials/components/component', 'blog-card', $post_data);
                endwhile;

                // Pagination
                echo paginate_links(array(
                    'total'     => $blog_query->max_num_pages,
                    'current'   => $paged,
                    'mid_size'  => 2,
                    'prev_text' => __('Previous', 'adl-monitor'),
                    'next_text' => __('Next', 'adl-monitor'),
                ));

                wp_reset_postdata();

            else :
            ?>
                <p class="archive-blog__no-posts font-body-md theme__text--secondary">
                    <?php _e('No blog posts found.', 'adl-monitor'); ?>
                </p>
            <?php
            endif;
            ?>
        </div>
    </div>

</div>

<?php
// Get modules from blog-archive options page
$global_modules = get_field('global_modules', 'blog_archive');
include 'partials/global-modules.php';
?>

<?php get_footer('', ['footer_class' => 'footer--surface-secondary']); ?>