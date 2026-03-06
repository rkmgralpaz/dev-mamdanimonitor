<?php

/**
 * ============================================================================
 * STATEMENTS LIST - Con filtros y búsqueda
 * ============================================================================
 * 
 * Este partial muestra los posts de tipo 'statements' únicamente
 * 
 * Funcionalidad:
 * - Filtrado por taxonomía 'filter-type-st' o 'filter-risk-st' (via ?filter=slug)
 * - Búsqueda FULLTEXT en todos los campos indexados (via ?search=término)
 * - La búsqueda usa el índice creado en search-indexing.php
 * - Solo busca en posts de tipo 'statements'
 * 
 * ============================================================================
 */

$base_url = get_home_url();

// Obtener el filtro actual desde la URL
$current_filter = isset($_GET['filter']) && $_GET['filter'] !== 'all' ? sanitize_text_field($_GET['filter']) : '';
$search_term = isset($_GET['search']) ? sanitize_text_field($_GET['search']) : '';

$pn = isset($_GET['pn']) ? $_GET['pn'] : 1;
$pn = $pn ?: 1;
$action = isset($_GET['action']) ? $_GET['action'] : '';
$posts_per_page = 24;

$args = array(
    'post_type'      => 'statements',
    'posts_per_page' => $posts_per_page,
    'paged'          => $pn,
    'meta_key'       => 'date',          // nombre del custom field
    'orderby'        => 'meta_value',
    'order'          => 'DESC',
    'meta_type'      => 'DATE',          // MUY importante
);

// Si hay un filtro activo, agregar tax_query
if ($current_filter) {
    $args['tax_query'] = array(
        array(
            //'taxonomy' => 'filter-type-st',
            'taxonomy' => 'filter-risk-st',
            'field' => 'slug',
            'terms' => $current_filter,
        )
    );
}

$search_mode = 'fulltext';

// Si hay término de búsqueda, usar búsqueda FULLTEXT
// Solo busca en statements, no en otros post types
if ($search_term) {
    global $wpdb;

    /* 

    //--- ORIGINAL KAREN SIN LIKE NI ORDEN POR FECHA ---//
    
    // Búsqueda FULLTEXT con relevancia (MySQL MATCH AGAINST)
    $search_query = $wpdb->prepare("
        SELECT DISTINCT p.ID, MATCH(pm.meta_value) AGAINST(%s IN NATURAL LANGUAGE MODE) as relevance
        FROM {$wpdb->posts} p
        INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
        WHERE p.post_type = 'statements'
        AND p.post_status = 'publish'
        AND pm.meta_key = '_searchable_content'
        AND MATCH(pm.meta_value) AGAINST(%s IN NATURAL LANGUAGE MODE)
        ORDER BY relevance DESC
    ", $search_term, $search_term); 
    */


    /* 

    //--- NATURAL LANGUAGE + ORDENAR POR FECHA ---//
    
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
            AND pm_date.meta_key = %s
        WHERE p.post_type = 'statements'
        AND p.post_status = 'publish'
        AND MATCH(pm.meta_value) AGAINST(%s IN NATURAL LANGUAGE MODE)
        ORDER BY
            pm_date.meta_value IS NULL,
            CAST(pm_date.meta_value AS UNSIGNED) DESC,
            relevance DESC
    ", $search_term, 'date', $search_term); 

    */

    // 

    //--- NATURAL LANGUAGE + LIKE + ORDENAR POR FECHA ---//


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

    /* 
    
    // versión donde pagina el query de la búsqueda (revisar opción a futuro si se pone lento el search)
    
    $pn = max(1, (int) $pn);
    $posts_per_page = max(1, (int) $posts_per_page);
    $offset = ($pn - 1) * $posts_per_page;
    $like   = '%' . $wpdb->esc_like($search_term) . '%';

    if ($pn === 1) { 

        // Query principal
        // FULLTEXT solo en página 1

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
            LIMIT %d OFFSET %d
        ",
            $search_term,
            $search_term,
            $like,
            $posts_per_page,
            $offset
        );

    }else {

        $search_query = $wpdb->prepare("
            SELECT DISTINCT
                p.ID,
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
            AND pm.meta_value LIKE %s
            ORDER BY
                pm_date.meta_value IS NULL,
                CAST(pm_date.meta_value AS UNSIGNED) DESC
            LIMIT %d OFFSET %d
        ",
            $like,
            $posts_per_page,
            $offset
        );

    } 
        
    */

    //--- ---//

    $search_results = $wpdb->get_results($search_query);

    if (!empty($search_results)) {
        $post_ids = wp_list_pluck($search_results, 'ID');
        $args['post__in'] = $post_ids;
        $args['orderby'] = 'post__in'; // Mantener el orden por relevancia
    } else {
        // No hay resultados, forzar query vacía
        $args['post__in'] = array(0);
    }
}

$statements_query = new WP_Query($args);

// Guardar en global para que el template padre pueda verificar
global $statements_has_posts;
$statements_has_posts = $statements_query->have_posts();

if ($statements_query->have_posts()) :
    while ($statements_query->have_posts()) : $statements_query->the_post();
        $date = get_field('date');
        $author = get_field('author');
        $blurb_extract = get_field('blurb_extract');
        $small_blurb = get_field('small_blurb');
        $cta = get_field('cta');
        $permalink = get_permalink();

        // Get filter-type terms
        //$filter_terms = get_the_terms(get_the_ID(), 'filter-type-st');
        $filter_terms = get_the_terms(get_the_ID(), 'filter-risk-st');
        $terms_array = array();
        $term_slugs_array = array();
        $allowed_tags = wp_kses_allowed_html('post');
        unset($allowed_tags['a']);
        if ($filter_terms && !is_wp_error($filter_terms)) {
            foreach ($filter_terms as $term) {
                $terms_array[] = $term->name;
                $term_slugs_array[] = $term->slug;
            }
        }
?>
        <div class="statement-item" data-animate="fade-up" data-mnp="<?= $statements_query->max_num_pages; ?>">

            <a href="<?= $permalink; ?>" class="statement-item__permalink">

                <div class="statement-item__meta">
                    <?php if ($date): ?>
                        <div class="statement-item__date font-label-md theme__text--highlight"><?php echo esc_html($date); ?></div>
                    <?php endif; ?>

                    <?php if ($author): ?>
                        <div class="statement-item__author font-label-md theme__text--highlight"><?php echo esc_html($author); ?></div>
                    <?php endif; ?>
                </div>

                <?php if ($blurb_extract): ?>
                    <div class="statement-item__blurb-extract  font-heading-xl theme__text--secondary"><?php echo wp_kses($blurb_extract, $allowed_tags); ?></div>
                <?php endif; ?>

                <?php if ($small_blurb): ?>
                    <div class="statement-item__small-blurb font-body-md theme__text--secondary max-width-text-sm"><?php echo wp_kses($small_blurb, $allowed_tags); ?></div>
                <?php endif; ?>

                <?php if (!empty($terms_array)): ?>
                    <div class="statement-item__labels statement-item__labels--mobile">
                        <?php get_template_part('partials/components/component-labels', null, ['terms' => $terms_array, 'term_slugs' => $term_slugs_array, 'link' => $base_url.'statements/?filter=']); ?>
                    </div>
                <?php endif; ?>

            </a>

            <div class="statement-item__footer">

                <?php if ($cta): ?>
                    <div class="statement-item__cta">
                        <?php
                        echo get_button(array(
                            'html_text' => esc_html($cta['title']),
                            'href' => $cta['url'],
                            'target' => $cta['target'],
                            'class' => 'btn--ghost btn--icon-after',
                            'icon' => 'arrow-right',
                        ));
                        ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($terms_array)): ?>
                    <div class="statement-item__labels statement-item__labels--desktop">
                        <?php get_template_part('partials/components/component-labels', null, ['terms' => $terms_array, 'term_slugs' => $term_slugs_array, 'link' => $base_url.'statements/?filter=']); ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    <?php
    endwhile;
    wp_reset_postdata();
else:
    ?>

    <div class="archive-list__no-results" data-animate="fade-up">
        <p class="font-body-lg theme__text--secondary">
            <?php
            if (isset($_GET['search']) && !empty($_GET['search'])) {
                echo 'No results found for "' . esc_html($_GET['search']) . '"';
            } elseif (isset($_GET['filter']) && $_GET['filter'] !== 'all') {
                echo 'No statements found for this filter';
            } else {
                echo 'No statements found';
            }
            ?>
        </p>
        <?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
            <?php
            echo get_button(array(
                'html_text' => 'Clear search',
                'href' => esc_url(remove_query_arg('search')),
                'class' => 'btn--plain archive-list__clear-search font-label-md',
            ));
            ?>
        <?php endif; ?>
    </div>
<?php
endif;
?>