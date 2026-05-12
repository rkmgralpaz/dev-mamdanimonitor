<?php

/**
 * Search General — motor unificado de búsqueda
 */


//
//------------------------ 1. Limpieza de texto ------------------------//
//

function smr_remove_stopwords($text) {
    $stopwords = ['the', 'and', 'of', 'or', 'a', 'an', 'in', 'to', 'is', 'it'];
    $words = explode(' ', strtolower($text));
    $filtered = array_filter($words, function($w) use ($stopwords) {
        return !in_array($w, $stopwords, true);
    });
    return implode(' ', $filtered);
}

function smr_normalize($text) {
    $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = preg_replace('/[\'"’‘“”„‟`´\x{00A0}\x{200B}]/u', '', $text);
    $text = preg_replace('/[&%$#@!¡?¿*+\-=|<>{}()\[\]\/\\\\^~]/u', ' ', $text);
    $text = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text);
    $text = strtolower($text);
    $text = preg_replace('/\s+/', ' ', $text);
    return trim($text);
}

function smr_clean_for_index($text) {
    $text = strip_tags($text);
    $text = remove_accents($text);
    $text = smr_normalize($text);
    $text = smr_remove_stopwords($text);
    return $text;
}


//
//------------------------ 2. CPT oculto "metapages" ------------------------//
//

function smr_register_metapages_cpt() {
    register_post_type('metapages', [
        'label' => 'Metapages',
        'public' => false,
        'show_ui' => false,
        'show_in_menu' => false,
        'show_in_nav_menus' => false,
        'show_in_admin_bar' => false,
        'exclude_from_search' => true,
        'publicly_queryable' => false,
        'has_archive' => false,
        'rewrite' => false,
        'supports' => ['title', 'custom-fields'],
    ]);
}
add_action('init', 'smr_register_metapages_cpt');

function smr_get_landing_definitions() {
    return [
        'landing-personnel' => [
            'title' => 'Personnel',
            'permalink' => home_url('/personnel/'),
        ],
        'landing-policies-programs' => [
            'title' => 'Policies & Programs',
            'permalink' => home_url('/policies-programs/'),
        ],
        'landing-statements' => [
            'title' => 'Statements',
            'permalink' => home_url('/statements/'),
        ],
        'landing-timeline' => [
            'title' => 'Timeline',
            'permalink' => home_url('/timeline/'),
        ],
        'new-yorkers-archive' => [
            'title' => 'New Yorkers in their own words',
            'permalink' => home_url('/new-yorkers-in-their-own-words/'),
        ],
    ];
}

function smr_ensure_metapage_mirrors() {
    $created = 0;
    foreach (smr_get_landing_definitions() as $slug => $def) {
        $existing = get_posts([
            'post_type' => 'metapages',
            'meta_key' => 'smr_landing_slug',
            'meta_value' => $slug,
            'posts_per_page' => 1,
            'post_status' => 'any',
            'fields' => 'ids',
        ]);
        if (empty($existing)) {
            $id = wp_insert_post([
                'post_type' => 'metapages',
                'post_status' => 'publish',
                'post_title' => $def['title'],
            ]);
            if ($id && !is_wp_error($id)) {
                update_post_meta($id, 'smr_landing_slug', $slug);
                update_post_meta($id, 'smr_landing_permalink', $def['permalink']);
                $created++;
            }
        } else {
            $existing_id = (int)$existing[0];
            $current = get_post($existing_id);
            if ($current && $current->post_title !== $def['title']) {
                wp_update_post([
                    'ID' => $existing_id,
                    'post_title' => $def['title'],
                ]);
            }
            update_post_meta($existing_id, 'smr_landing_permalink', $def['permalink']);
        }
    }
    return $created;
}

function smr_get_metapage_id_for_landing($slug) {
    $found = get_posts([
        'post_type' => 'metapages',
        'meta_key' => 'smr_landing_slug',
        'meta_value' => $slug,
        'posts_per_page' => 1,
        'post_status' => 'any',
        'fields' => 'ids',
    ]);
    return !empty($found) ? (int)$found[0] : 0;
}


//
//------------------------ 3. Mapping chips / archives ------------------------//
//

function smr_get_chip_config() {
    return [
        'personnel' => [
            'label' => 'Personnel',
            'cpts' => ['personnel'],
            'archive_url' => home_url('/personnel/'),
        ],
        'statements' => [
            'label' => 'Statements',
            'cpts' => ['statements'],
            'archive_url' => home_url('/statements/'),
        ],
        'policies-programs' => [
            'label' => 'Policies & Programs',
            'cpts' => ['policies-programs'],
            'archive_url' => home_url('/policies-programs/'),
        ],
        'blog' => [
            'label' => 'Latest from ADL',
            'cpts' => ['blog'],
            'archive_url' => home_url('/blog/'),
        ],
        'pages' => [
            'label' => 'Pages',
            'cpts' => ['page', 'metapages', 'new-yorkers', 'timeline'],
            'archive_url' => '',
        ],
    ];
}

function smr_get_indexable_cpts() {
    return ['blog', 'personnel', 'statements', 'policies-programs', 'timeline', 'new-yorkers', 'page'];
}

function smr_get_cpt_label($cpt) {
    $labels = [
        'personnel' => 'Personnel',
        'statements' => 'Statement',
        'policies-programs' => 'Policies & Programs',
        'blog' => 'Latest from ADL',
        'timeline' => 'Timeline',
        'new-yorkers' => 'New Yorkers',
        'page' => 'Page',
        'metapages' => 'Page',
    ];
    return $labels[$cpt] ?? ucwords(str_replace('-', ' ', $cpt));
}


//
//------------------------ 4. Recorrido recursivo de ACF ------------------------//
//

function smr_flatten_acf_text($value) {
    if (is_string($value)) {
        return $value . ' ';
    }
    if (is_numeric($value)) {
        return (string)$value . ' ';
    }
    if (is_array($value)) {
        $out = '';
        foreach ($value as $item) {
            $out .= smr_flatten_acf_text($item);
        }
        return $out;
    }
    return '';
}

function smr_get_taxonomy_terms_text($post_id, $taxonomies) {
    $out = '';
    foreach ($taxonomies as $tax) {
        $terms = wp_get_post_terms($post_id, $tax, ['fields' => 'names']);
        if (!is_wp_error($terms) && !empty($terms)) {
            $out .= implode(' ', $terms) . ' ';
        }
    }
    return $out;
}

function smr_strip_new_yorkers_video_layouts($fields) {
    if (!empty($fields['testimonials']) && is_array($fields['testimonials'])) {
        $fields['testimonials'] = array_values(array_filter($fields['testimonials'], function($item) {
            return !(is_array($item) && isset($item['acf_fc_layout']) && $item['acf_fc_layout'] === 'video');
        }));
    }
    return $fields;
}

function smr_get_taxonomies_for_cpt($cpt) {
    $map = [
        'blog' => ['blog-topic'],
        'personnel' => ['filter-risk-per'],
        'statements' => ['filter-risk-st'],
        'policies-programs' => ['filter-risk-pol'],
        'new-yorkers' => ['filter-type-ny'],
    ];
    return $map[$cpt] ?? [];
}


//
//------------------------ 5. Indexación de posts/pages ------------------------//
//

function smr_should_index_post($post_id) {
    $post_type = get_post_type($post_id);
    if (!in_array($post_type, smr_get_indexable_cpts(), true)) return false;

    if ($post_type === 'page') {
        $front_id = (int)get_option('page_on_front');
        if ($front_id && (int)$post_id === $front_id) return false;
        if (basename(get_page_template_slug($post_id)) === 'page-home.php') return false;
    }

    if (get_post_status($post_id) !== 'publish') return false;

    return true;
}

function smr_index_post($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (wp_is_post_revision($post_id)) return;
    if (!smr_should_index_post($post_id)) return;

    $post_type = get_post_type($post_id);

    $title_raw = get_the_title($post_id);

    $content_raw = '';
    if (function_exists('get_fields')) {
        $fields = get_fields($post_id);
        if ($fields) {
            if ($post_type === 'new-yorkers') {
                $fields = smr_strip_new_yorkers_video_layouts($fields);
            }
            $content_raw .= smr_flatten_acf_text($fields);
        }
    }

    if ($post_type === 'page') {
        $native = get_post_field('post_content', $post_id);
        if ($native) $content_raw .= ' ' . $native;
    } elseif ($post_type === 'blog') {
        $native = get_post_field('post_content', $post_id);
        if ($native) $content_raw .= ' ' . $native;
    }

    $tax_text = smr_get_taxonomy_terms_text($post_id, smr_get_taxonomies_for_cpt($post_type));
    if ($tax_text) $content_raw .= ' ' . $tax_text;

    $date_field = function_exists('get_field') ? get_field('date', $post_id) : '';
    if ($date_field) {
        $ts = strtotime($date_field);
        if ($ts) $content_raw .= ' ' . date('F j Y', $ts);
    }

    update_post_meta($post_id, 'smr_index_title', smr_clean_for_index($title_raw));
    update_post_meta($post_id, 'smr_index_content', smr_clean_for_index($content_raw));
}

function smr_on_save_post($post_id) {
    smr_index_post($post_id);
}
add_action('save_post', 'smr_on_save_post', 30);

function smr_on_acf_save_post($post_id) {
    if (is_numeric($post_id)) {
        smr_index_post($post_id);
        return;
    }
    smr_maybe_index_landing_from_request();
}
add_action('acf/save_post', 'smr_on_acf_save_post', 30);


//
//------------------------ 6. Indexación de landings Option Page → metapages ------------------------//
//

function smr_maybe_index_landing_from_request() {
    if (!isset($_GET['page'])) return;
    $page = sanitize_key($_GET['page']);
    if (!array_key_exists($page, smr_get_landing_definitions())) return;
    smr_index_landing($page);
}

function smr_landing_slug_to_acf($slug) {
    return str_replace('-', '_', $slug);
}

function smr_index_landing($landing_slug) {
    $defs = smr_get_landing_definitions();
    if (!isset($defs[$landing_slug])) return;

    smr_ensure_metapage_mirrors();

    $mirror_id = smr_get_metapage_id_for_landing($landing_slug);
    if (!$mirror_id) return;

    $acf_slug = smr_landing_slug_to_acf($landing_slug);

    $title_raw = '';
    $content_raw = '';

    if (function_exists('get_field')) {
        $page_title = get_field('page_title', $acf_slug);
        if (!$page_title) $page_title = get_field('title', $acf_slug);
        if ($page_title) $title_raw .= $page_title . ' ';

        if ($landing_slug === 'new-yorkers-archive') {
            $intro = get_field('intro', $acf_slug);
            if ($intro) $content_raw .= ' ' . $intro;
        } else {
            $fields = get_fields($acf_slug);
            if ($fields) $content_raw .= smr_flatten_acf_text($fields);
        }
    }

    if (!$title_raw) $title_raw = $defs[$landing_slug]['title'];

    update_post_meta($mirror_id, 'smr_index_title', smr_clean_for_index($title_raw));
    update_post_meta($mirror_id, 'smr_index_content', smr_clean_for_index($content_raw));
    update_post_meta($mirror_id, 'smr_landing_permalink', $defs[$landing_slug]['permalink']);
}


//
//------------------------ 7. Motor de búsqueda con relevancia ------------------------//
//

function smr_get_listing_excluded_cpts() {
    return ['timeline'];
}

function smr_relevance_search($search, $post_types = null, $page = 1, $per_page = 18) {
    global $wpdb;

    if ($post_types === null) {
        $post_types = array_merge(smr_get_indexable_cpts(), ['metapages']);
    }

    $empty = [
        'posts' => [],
        'total' => 0,
        'total_pages' => 0,
        'current_page' => max(1, $page),
        'by_type' => array_fill_keys($post_types, 0),
        'by_type_title_matches' => array_fill_keys($post_types, 0),
    ];

    $search_clean = smr_clean_for_index($search);
    if (mb_strlen($search_clean) < 1 || empty($post_types)) return $empty;

    $like = '%' . $wpdb->esc_like($search_clean) . '%';
    $page = max(1, (int)$page);
    $offset = ($page - 1) * $per_page;

    $type_placeholders = implode(', ', array_fill(0, count($post_types), '%s'));

    $score_sql = "
        CASE
            WHEN TRIM(LOWER(IFNULL(mt.meta_value, ''))) = LOWER(%s)
            THEN 1 ELSE 0
        END AS exact_title,
        FLOOR(
            (CHAR_LENGTH(IFNULL(mt.meta_value, ''))
             - CHAR_LENGTH(REPLACE(LOWER(IFNULL(mt.meta_value, '')), LOWER(%s), '')))
            / GREATEST(CHAR_LENGTH(%s), 1)
        ) * 5 AS title_score,
        FLOOR(
            (CHAR_LENGTH(IFNULL(mi.meta_value, ''))
             - CHAR_LENGTH(REPLACE(LOWER(IFNULL(mi.meta_value, '')), LOWER(%s), '')))
            / GREATEST(CHAR_LENGTH(%s), 1)
        ) * 1 AS index_score
    ";

    $sql = "
        SELECT p.ID, p.post_type, {$score_sql}
        FROM {$wpdb->posts} p
        LEFT JOIN {$wpdb->postmeta} mt
            ON mt.post_id = p.ID AND mt.meta_key = 'smr_index_title'
        LEFT JOIN {$wpdb->postmeta} mi
            ON mi.post_id = p.ID AND mi.meta_key = 'smr_index_content'
        WHERE p.post_status = 'publish'
          AND p.post_type IN ({$type_placeholders})
          AND (mt.meta_value LIKE %s OR mi.meta_value LIKE %s)
        GROUP BY p.ID
        HAVING (title_score + index_score) > 0
    ";

    $params = array_merge(
        [$search_clean, $search_clean, $search_clean, $search_clean, $search_clean],
        $post_types,
        [$like, $like]
    );

    $rows = $wpdb->get_results($wpdb->prepare($sql, ...$params));
    if (empty($rows)) return $empty;

    usort($rows, function($a, $b) {
        $a_exact = (int)$a->exact_title;
        $b_exact = (int)$b->exact_title;
        $a_title = (int)$a->title_score;
        $b_title = (int)$b->title_score;
        $a_index = (int)$a->index_score;
        $b_index = (int)$b->index_score;

        $group_a = $a_exact === 1 ? 1 : ($a_title > 0 ? 2 : 3);
        $group_b = $b_exact === 1 ? 1 : ($b_title > 0 ? 2 : 3);
        if ($group_a !== $group_b) return $group_a <=> $group_b;

        return ($b_title + $b_index) <=> ($a_title + $a_index);
    });

    $by_type = array_fill_keys($post_types, 0);
    $by_type_title_matches = array_fill_keys($post_types, 0);
    foreach ($rows as $r) {
        if (isset($by_type[$r->post_type])) $by_type[$r->post_type]++;
        if ((int)$r->exact_title === 1 || (int)$r->title_score > 0) {
            if (isset($by_type_title_matches[$r->post_type])) {
                $by_type_title_matches[$r->post_type]++;
            }
        }
    }

    $excluded = smr_get_listing_excluded_cpts();
    $listing_rows = array_values(array_filter($rows, function($r) use ($excluded) {
        return !in_array($r->post_type, $excluded, true);
    }));

    $total = count($listing_rows);

    $page_rows = array_slice($listing_rows, $offset, $per_page);
    $ids = array_column($page_rows, 'ID');

    $posts = [];
    if (!empty($ids)) {
        $raw = get_posts([
            'post__in' => $ids,
            'orderby' => 'post__in',
            'posts_per_page' => -1,
            'post_type' => $post_types,
            'post_status' => 'publish',
            'ignore_sticky_posts' => true,
        ]);
        $indexed = [];
        foreach ($raw as $p) $indexed[$p->ID] = $p;
        foreach ($ids as $id) {
            if (isset($indexed[$id])) $posts[] = $indexed[$id];
        }
    }

    return [
        'posts' => $posts,
        'total' => $total,
        'total_pages' => (int)ceil($total / $per_page),
        'current_page' => $page,
        'by_type' => $by_type,
        'by_type_title_matches' => $by_type_title_matches,
    ];
}


//
//------------------------ 8. Helpers de presentación ------------------------//
//

function smr_resolve_filter_to_post_types($filter_slug) {
    $config = smr_get_chip_config();
    if ($filter_slug && isset($config[$filter_slug])) {
        return $config[$filter_slug]['cpts'];
    }
    return array_merge(smr_get_indexable_cpts(), ['metapages']);
}

function smr_compute_visible_chips($by_type) {
    $chips = [];
    foreach (smr_get_chip_config() as $slug => $cfg) {
        $count = 0;
        foreach ($cfg['cpts'] as $cpt) {
            if (isset($by_type[$cpt])) $count += $by_type[$cpt];
        }
        if ($count > 0) {
            $chips[] = [
                'slug' => $slug,
                'label' => $cfg['label'],
                'count' => $count,
            ];
        }
    }
    return $chips;
}

function smr_get_overlay_archive_paths() {
    return [
        'personnel'         => '/personnel/',
        'statements'        => '/statements/',
        'policies-programs' => '/policies-programs/',
        'new-yorkers'       => '/new-yorkers-in-their-own-words/',
    ];
}

function smr_make_virtual_anchor($title, $archive_url, $label = 'Page') {
    $obj = new stdClass();
    $obj->ID = 0;
    $obj->post_type = 'metapages';
    $obj->post_title = $title;
    $obj->post_name = '';
    $obj->_smr_virtual = true;
    $obj->_smr_virtual_url = $archive_url;
    $obj->_smr_virtual_label = $label;
    return $obj;
}

function smr_get_result_permalink($post) {
    if (!empty($post->_smr_virtual)) return $post->_smr_virtual_url;
    if ($post->post_type === 'metapages') {
        $url = get_post_meta($post->ID, 'smr_landing_permalink', true);
        return $url ?: home_url('/');
    }
    if ($post->post_type === 'blog' && function_exists('get_field')) {
        $entry_type = get_field('entry_type', $post->ID);
        if ($entry_type === 'external') {
            $external = get_field('external_url', $post->ID);
            if ($external) return $external;
        }
    }
    $overlay = smr_get_overlay_archive_paths();
    if (isset($overlay[$post->post_type])) {
        return home_url($overlay[$post->post_type] . '#/' . $post->post_name);
    }
    return get_permalink($post->ID);
}

function smr_get_result_link_target($post) {
    if (!empty($post->_smr_virtual)) return '';
    if ($post->post_type === 'blog' && function_exists('get_field')) {
        $entry_type = get_field('entry_type', $post->ID);
        if ($entry_type === 'external') {
            $external = get_field('external_url', $post->ID);
            if ($external) return '_blank';
        }
    }
    return '';
}

function smr_insert_after_first_of_type($posts, $anchor, $target_cpt) {
    foreach ($posts as $i => $p) {
        if ($p->post_type === $target_cpt) {
            return array_merge(
                array_slice($posts, 0, $i + 1),
                [$anchor],
                array_slice($posts, $i + 1)
            );
        }
    }
    array_unshift($posts, $anchor);
    return $posts;
}

function smr_prepend_archive_anchors($results, $by_type_override = null) {
    if ((int)$results['current_page'] !== 1) return $results;

    $cpt_archives = [
        'personnel'         => ['landing' => 'landing-personnel'],
        'statements'        => ['landing' => 'landing-statements'],
        'policies-programs' => ['landing' => 'landing-policies-programs'],
        'new-yorkers'       => [
            'virtual' => [
                'title' => 'New Yorkers In Their Own Words',
                'url'   => home_url('/new-yorkers-in-their-own-words/'),
            ],
        ],
    ];

    $type_matches = is_array($by_type_override) ? $by_type_override : ($results['by_type'] ?? []);

    $existing_landings = [];
    foreach ($results['posts'] as $post) {
        if ($post->post_type === 'metapages' && empty($post->_smr_virtual)) {
            $slug = get_post_meta($post->ID, 'smr_landing_slug', true);
            if ($slug) $existing_landings[$slug] = true;
        }
    }

    $added = 0;
    foreach ($cpt_archives as $cpt => $cfg) {
        if (empty($type_matches[$cpt])) continue;

        if (isset($cfg['landing'])) {
            $landing_slug = $cfg['landing'];
            if (isset($existing_landings[$landing_slug])) continue;
            $mirror_id = smr_get_metapage_id_for_landing($landing_slug);
            if (!$mirror_id) continue;
            $mirror = get_post($mirror_id);
            if (!$mirror) continue;
            $results['posts'] = smr_insert_after_first_of_type($results['posts'], $mirror, $cpt);
            $added++;
        } elseif (isset($cfg['virtual'])) {
            $anchor = smr_make_virtual_anchor($cfg['virtual']['title'], $cfg['virtual']['url']);
            $results['posts'] = smr_insert_after_first_of_type($results['posts'], $anchor, $cpt);
            $added++;
        }
    }

    if ($added > 0) {
        $results['by_type']['metapages'] = ($results['by_type']['metapages'] ?? 0) + $added;
    }

    return $results;
}

function smr_handle_timeline_anchor($results, $current_filter = '') {
    $results['by_type']['timeline'] = 0;
    return $results;
}

function smr_get_result_label($post) {
    if (!empty($post->_smr_virtual)) return $post->_smr_virtual_label;
    if ($post->post_type === 'metapages') {
        return 'Page';
    }
    return smr_get_cpt_label($post->post_type);
}

function smr_get_result_title($post) {
    if (!empty($post->_smr_virtual)) return $post->post_title;

    if ($post->post_type === 'metapages' && function_exists('get_field')) {
        $landing_slug = get_post_meta($post->ID, 'smr_landing_slug', true);
        if ($landing_slug) {
            $acf_slug = smr_landing_slug_to_acf($landing_slug);
            $page_title = get_field('page_title', $acf_slug);
            if (!$page_title) $page_title = get_field('title', $acf_slug);
            if ($page_title) return wp_strip_all_tags($page_title);
        }
    }

    if ($post->post_type === 'statements' && function_exists('get_field')) {
        $short = get_field('blurb_extract', $post->ID);
        if ($short) return wp_strip_all_tags($short);
    }

    return $post->post_title;
}

function smr_get_result_secondary($post) {
    if (!function_exists('get_field')) return [];
    switch ($post->post_type) {
        case 'personnel':
            $role = get_field('role', $post->ID);
            $department = get_field('department', $post->ID);
            return array_values(array_filter([$role, $department]));
        case 'statements':
        case 'policies-programs':
        case 'blog':
        case 'timeline':
            $date = get_field('date', $post->ID);
            if ($date) {
                $ts = strtotime($date);
                if ($ts) return [date('M j, Y', $ts)];
            }
            return [];
    }
    return [];
}

//
//------------------------ 9. Búsqueda nativa de WP desactivada ------------------------//
//

add_filter('posts_pre_query', function($posts, $query) {
    if (is_admin()) return $posts;
    if (!$query->is_main_query()) return $posts;
    if (!$query->is_search()) return $posts;
    return [];
}, 10, 2);


//
//------------------------ 10. Reindex en Quick Edit ------------------------//
//

add_action('save_post', function($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (wp_is_post_revision($post_id)) return;
    if (!isset($_POST['_inline_edit'])) return;
    smr_index_post($post_id);
}, 40);
