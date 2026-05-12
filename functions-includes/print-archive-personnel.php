<?php

add_action('wp_ajax_archive_print_personnel', 'archive_print_personnel_handler');
add_action('wp_ajax_nopriv_archive_print_personnel', 'archive_print_personnel_handler');

function archive_print_personnel_handler()
{
    $search_term   = isset($_POST['search']) ? sanitize_text_field(wp_unslash($_POST['search'])) : '';
    $filter        = isset($_POST['filter']) ? sanitize_text_field(wp_unslash($_POST['filter'])) : '';
    $archive_title = isset($_POST['archive_title']) ? sanitize_text_field(wp_unslash($_POST['archive_title'])) : '';

    if ($archive_title === '') {
        $archive_title = 'Personnel';
    }

    $args = array(
        'post_type'      => 'personnel',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'meta_query'     => array(
            'date_clause' => array(
                'key'  => 'date',
                'type' => 'DATE',
            ),
            'last_name_clause' => array(
                'key'  => 'last_name',
                'type' => 'CHAR',
            ),
        ),
        'orderby' => array(
            'date_clause'      => 'DESC',
            'last_name_clause' => 'ASC',
            'title'            => 'ASC',
        ),
    );

    if ($filter !== '' && $filter !== 'all') {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'filter-risk-per',
                'field'    => 'slug',
                'terms'    => $filter,
            ),
        );
    }

    if ($search_term !== '') {
        global $wpdb;

        $like = '%' . $wpdb->esc_like($search_term) . '%';

        $search_query = $wpdb->prepare(
            "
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
            WHERE p.post_type = 'personnel'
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
            ",
            $search_term,
            $search_term,
            $like
        );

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

    $personnel_query = new WP_Query($args);
    $found = (int) $personnel_query->found_posts;

    $subtitle_parts = array();

    if ($search_term !== '') {
        $subtitle_parts[] = 'Search results for: "' . esc_html($search_term) . '"';
    }

    if ($filter !== '' && $filter !== 'all') {
        $term_obj = get_term_by('slug', $filter, 'filter-risk-per');
        $term_name = ($term_obj && !is_wp_error($term_obj)) ? $term_obj->name : $filter;
        $subtitle_parts[] = 'Filtered by: ' . esc_html($term_name);
    }

    if (empty($subtitle_parts)) {
        $subtitle_parts[] = 'All personnel';
    }

    $subtitle_parts[] = $found . ' ' . _n('result', 'results', $found);
    $subtitle = implode(' &middot; ', $subtitle_parts);

    ob_start();
    ?>
    <?php if ($personnel_query->have_posts()): ?>
        <ul class="archive-print-output__list">
            <?php while ($personnel_query->have_posts()): $personnel_query->the_post();
                $pid            = get_the_ID();
                $name           = get_the_title($pid);
                $appointed_date = get_field('date', $pid);
                $role           = get_field('role', $pid);
                $department     = get_field('department', $pid);
                $blurb          = get_field('blurb', $pid);

                $meta_lines = array();
                if (!empty($appointed_date)) {
                    $ts = strtotime($appointed_date);
                    $formatted_date = $ts ? date('M j, Y', $ts) : $appointed_date;
                    $meta_lines[] = 'Appointed on ' . $formatted_date;
                }

                $role_label = '';
                if (empty($role) && !empty($department)) {
                    $role_label = $department;
                } elseif (!empty($role) && !empty($department)) {
                    $role_label = $role . ', ' . $department;
                } elseif (!empty($role)) {
                    $role_label = $role;
                }
                if (!empty($role_label)) {
                    $meta_lines[] = $role_label;
                }
            ?>
                <li class="archive-print-output__item">
                    <?php if (!empty($meta_lines)): ?>
                        <div class="archive-print-output__item-meta">
                            <?php foreach ($meta_lines as $line): ?>
                                <span><?php echo esc_html($line); ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($name)): ?>
                        <div class="archive-print-output__item-name"><?php echo esc_html($name); ?></div>
                    <?php endif; ?>

                    <?php if (!empty($blurb)): ?>
                        <div class="archive-print-output__item-blurb"><?php echo wp_kses_post($blurb); ?></div>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= 4; $i++):
                        $column = get_field('text_' . $i, $pid);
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
            <?php endwhile;
            wp_reset_postdata(); ?>
        </ul>
    <?php else: ?>
        <p class="archive-print-output__empty">No personnel found.</p>
    <?php endif; ?>
    <?php

    echo ob_get_clean();
    wp_die();
}
