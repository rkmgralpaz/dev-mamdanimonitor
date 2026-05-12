<?php

add_action('wp_ajax_archive_print_policies', 'archive_print_policies_handler');
add_action('wp_ajax_nopriv_archive_print_policies', 'archive_print_policies_handler');

function archive_print_policies_handler()
{
    global $wpdb;

    $search_term   = isset($_POST['search']) ? sanitize_text_field(wp_unslash($_POST['search'])) : '';
    $filter        = isset($_POST['filter']) ? sanitize_text_field(wp_unslash($_POST['filter'])) : '';
    $archive_title = isset($_POST['archive_title']) ? sanitize_text_field(wp_unslash($_POST['archive_title'])) : '';

    if (empty($archive_title)) {
        $archive_title = 'Policies & Programs';
    }

    $args = array(
        'post_type'      => 'policies-programs',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'meta_query'     => array(
            'date_clause' => array(
                'key'  => 'date',
                'type' => 'DATE',
            ),
        ),
        'orderby' => array(
            'date_clause'      => 'DESC',
            'last_name_clause' => 'ASC',
            'title'            => 'ASC',
        ),
    );

    if (!empty($filter) && $filter !== 'all') {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'filter-risk-pol',
                'field'    => 'slug',
                'terms'    => $filter,
            ),
        );
    }

    if (!empty($search_term)) {
        $like = '%' . $wpdb->esc_like($search_term) . '%';

        $search_query = $wpdb->prepare("
            SELECT DISTINCT
                p.ID,
                MATCH(pm.meta_value) AGAINST(%s IN NATURAL LANGUAGE MODE) AS relevance,
                pm_date.meta_value AS acf_date,
                pm_last_name.meta_value AS last_name
            FROM {$wpdb->posts} p

            INNER JOIN {$wpdb->postmeta} pm
                ON p.ID = pm.post_id
                AND pm.meta_key = '_searchable_content'

            LEFT JOIN {$wpdb->postmeta} pm_date
                ON p.ID = pm_date.post_id
                AND pm_date.meta_key = 'date'

            LEFT JOIN {$wpdb->postmeta} pm_last_name
                ON p.ID = pm_last_name.post_id
                AND pm_last_name.meta_key = 'last_name'

            WHERE p.post_type = 'policies-programs'
            AND p.post_status = 'publish'
            AND (
                MATCH(pm.meta_value) AGAINST(%s IN NATURAL LANGUAGE MODE)
                OR pm.meta_value LIKE %s
            )

            ORDER BY
                pm_date.meta_value IS NULL,
                CAST(pm_date.meta_value AS UNSIGNED) DESC,
                pm_last_name.meta_value IS NULL,
                pm_last_name.meta_value ASC,
                p.post_title ASC,
                relevance DESC
        ", $search_term, $search_term, $like);

        $search_results = $wpdb->get_results($search_query);

        if (!empty($search_results)) {
            $post_ids = wp_list_pluck($search_results, 'ID');
            $args['post__in'] = $post_ids;
            $args['orderby']  = 'post__in';
            unset($args['meta_query']);
        } else {
            $args['post__in'] = array(0);
        }
    }

    $query = new WP_Query($args);
    $count = $query->found_posts;

    $subtitle_parts = array();
    if (!empty($search_term)) {
        $subtitle_parts[] = 'Search results for: "' . esc_html($search_term) . '"';
    }
    if (!empty($filter) && $filter !== 'all') {
        $term_obj  = get_term_by('slug', $filter, 'filter-risk-pol');
        $term_name = ($term_obj && !is_wp_error($term_obj)) ? $term_obj->name : $filter;
        $subtitle_parts[] = 'Filtered by: ' . esc_html($term_name);
    }
    if (empty($subtitle_parts)) {
        $subtitle_parts[] = 'All policies & programs';
    }
    $subtitle_parts[] = $count . ' ' . _n('result', 'results', $count);
    $subtitle_text = implode(' &middot; ', $subtitle_parts);

    ob_start();
    ?>
    <?php if ($query->have_posts()): ?>
        <ul class="archive-print-output__list">
            <?php while ($query->have_posts()): $query->the_post();
                $post_id  = get_the_ID();
                $title    = get_the_title($post_id);
                $date_raw = get_field('date', $post_id);
                $blurb    = get_field('blurb', $post_id);
                $impact   = get_field('small_blurb', $post_id);

                $date_display = '';
                if (!empty($date_raw)) {
                    $ts = strtotime($date_raw);
                    if ($ts) {
                        $date_display = date('M j, Y', $ts);
                    }
                }
            ?>
                <li class="archive-print-output__item">
                    <?php if (!empty($date_display)): ?>
                        <div class="archive-print-output__item-meta">
                            <span><?php echo esc_html($date_display); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($title)): ?>
                        <div class="archive-print-output__item-title"><?php echo esc_html($title); ?></div>
                    <?php endif; ?>

                    <?php if (!empty($blurb)): ?>
                        <div class="archive-print-output__item-section">
                            <div class="archive-print-output__item-section-label">Policy Description</div>
                            <div class="archive-print-output__item-section-text"><?php echo wp_kses_post($blurb); ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($impact)): ?>
                        <div class="archive-print-output__item-section">
                            <div class="archive-print-output__item-section-label">Impact</div>
                            <div class="archive-print-output__item-section-text"><?php echo wp_kses_post($impact); ?></div>
                        </div>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= 4; $i++):
                        $column = get_field('text_' . $i, $post_id);
                        $col_title = !empty($column['title']) ? $column['title'] : '';
                        $col_text  = !empty($column['text']) ? $column['text'] : '';
                        if (empty($col_title) && empty($col_text)) continue;
                    ?>
                        <div class="archive-print-output__item-section">
                            <?php if (!empty($col_title)): ?>
                                <div class="archive-print-output__item-section-label"><?php echo esc_html($col_title); ?></div>
                            <?php endif; ?>
                            <?php if (!empty($col_text)): ?>
                                <div class="archive-print-output__item-section-text"><?php echo wp_kses_post($col_text); ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endfor; ?>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p class="archive-print-output__empty">No policies &amp; programs match the current filters.</p>
    <?php endif;
    wp_reset_postdata();

    echo ob_get_clean();
    wp_die();
}
