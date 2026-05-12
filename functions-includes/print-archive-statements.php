<?php

add_action('wp_ajax_archive_print_statements', 'handle_archive_print_statements');
add_action('wp_ajax_nopriv_archive_print_statements', 'handle_archive_print_statements');

function handle_archive_print_statements()
{
    $search_term   = isset($_POST['search']) ? sanitize_text_field(wp_unslash($_POST['search'])) : '';
    $filter_slug   = isset($_POST['filter']) ? sanitize_text_field(wp_unslash($_POST['filter'])) : '';
    $archive_title = isset($_POST['archive_title']) ? sanitize_text_field(wp_unslash($_POST['archive_title'])) : '';

    if (empty($archive_title)) {
        $archive_title = 'Statements';
    }

    if ($filter_slug === 'all') {
        $filter_slug = '';
    }

    $args = array(
        'post_type'      => 'statements',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'meta_key'       => 'date',
        'orderby'        => 'meta_value',
        'order'          => 'DESC',
        'meta_type'      => 'DATE',
    );

    if (!empty($filter_slug)) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'filter-risk-st',
                'field'    => 'slug',
                'terms'    => $filter_slug,
            ),
        );
    }

    if (!empty($search_term)) {
        global $wpdb;

        $like = '%' . $wpdb->esc_like($search_term) . '%';
        $search_query = $wpdb->prepare("
            SELECT DISTINCT
                p.ID,
                MATCH(pm.meta_value) AGAINST(%s IN NATURAL LANGUAGE MODE) AS relevance,
                pm_date.meta_value AS acf_date
            FROM {$wpdb->posts} p
            INNER JOIN {$wpdb->postmeta} pm
                ON p.ID = pm.post_id
                AND pm.meta_key = '_searchable_content'
            LEFT JOIN {$wpdb->postmeta} pm_date
                ON p.ID = pm_date.post_id
                AND pm_date.meta_key = 'date'
            WHERE p.post_type = 'statements'
            AND p.post_status = 'publish'
            AND (
                MATCH(pm.meta_value) AGAINST(%s IN NATURAL LANGUAGE MODE)
                OR pm.meta_value LIKE %s
            )
            ORDER BY
                pm_date.meta_value IS NULL,
                CAST(pm_date.meta_value AS UNSIGNED) DESC,
                relevance DESC
        ", $search_term, $search_term, $like);

        $search_results = $wpdb->get_results($search_query);

        if (!empty($search_results)) {
            $post_ids = wp_list_pluck($search_results, 'ID');
            $args['post__in'] = $post_ids;
            $args['orderby']  = 'post__in';
            unset($args['meta_key'], $args['meta_type'], $args['order']);
        } else {
            $args['post__in'] = array(0);
        }
    }

    $query = new WP_Query($args);
    $count = (int) $query->found_posts;

    $subtitle_parts = array();

    if (!empty($search_term)) {
        $subtitle_parts[] = 'Search results for: "' . esc_html($search_term) . '"';
    }

    if (!empty($filter_slug)) {
        $term_obj  = get_term_by('slug', $filter_slug, 'filter-risk-st');
        $term_name = ($term_obj && !is_wp_error($term_obj)) ? $term_obj->name : $filter_slug;
        $subtitle_parts[] = 'Filtered by: ' . esc_html($term_name);
    }

    if (empty($subtitle_parts)) {
        $subtitle_parts[] = 'All statements';
    }

    $subtitle_parts[] = $count . ' ' . ($count === 1 ? 'result' : 'results');
    $subtitle = implode(' &middot; ', $subtitle_parts);

    $allowed_tags = wp_kses_allowed_html('post');
    unset($allowed_tags['a']);

    ob_start();
    ?>
    <?php if ($query->have_posts()) : ?>
        <ul class="archive-print-output__list">
            <?php while ($query->have_posts()) : $query->the_post();
                $post_id       = get_the_ID();
                $date          = get_field('date', $post_id);
                $author        = get_field('author', $post_id);
                $blurb         = get_field('blurb', $post_id);
                $blurb_extract = get_field('blurb_extract', $post_id);
                $small_blurb   = get_field('small_blurb', $post_id);

                $statement_text = !empty($blurb) ? $blurb : $blurb_extract;

                $date_display = '';
                if (!empty($date)) {
                    $ts = strtotime($date);
                    $date_display = $ts ? date('M j, Y', $ts) : $date;
                }
            ?>
                <li class="archive-print-output__item">
                    <?php if (!empty($date_display) || !empty($author)) : ?>
                        <div class="archive-print-output__item-meta">
                            <?php if (!empty($date_display)) : ?>
                                <span><?php echo esc_html($date_display); ?></span>
                            <?php endif; ?>
                            <?php if (!empty($author)) : ?>
                                <span><?php echo esc_html($author); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($statement_text)) : ?>
                        <div class="archive-print-output__item-title"><?php echo wp_kses($statement_text, $allowed_tags); ?></div>
                    <?php endif; ?>

                    <?php if (!empty($small_blurb)) : ?>
                        <div class="archive-print-output__item-blurb"><?php echo wp_kses($small_blurb, $allowed_tags); ?></div>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= 4; $i++):
                        $column = get_field('text_' . $i, $post_id);
                        $col_title = !empty($column['title']) ? $column['title'] : '';
                        $col_text  = !empty($column['text']) ? $column['text'] : '';
                        if (empty($col_title) && empty($col_text)) continue;
                    ?>
                        <div class="archive-print-output__item-section">
                            <?php if (!empty($col_title)) : ?>
                                <div class="archive-print-output__item-section-label"><?php echo esc_html($col_title); ?></div>
                            <?php endif; ?>
                            <?php if (!empty($col_text)) : ?>
                                <div class="archive-print-output__item-section-text"><?php echo wp_kses($col_text, $allowed_tags); ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endfor; ?>
                </li>
            <?php endwhile;
            wp_reset_postdata(); ?>
        </ul>
    <?php else : ?>
        <p class="archive-print-output__empty">No statements found.</p>
    <?php endif; ?>
    <?php

    $html = ob_get_clean();

    echo $html;
    wp_die();
}
