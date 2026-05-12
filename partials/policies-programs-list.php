<?php

/**
 * ============================================================================
 * POLICIES & PROGRAMS LIST - Con filtros y búsqueda
 * ============================================================================
 * 
 * Este partial muestra los posts de tipo 'policies' únicamente
 * 
 * Funcionalidad:
 * - Filtrado por taxonomía 'filter-type-pol' o 'filter-risk-pol' (via ?filter=slug)
 * - Búsqueda FULLTEXT en todos los campos indexados (via ?search=término)
 * - La búsqueda usa el índice creado en search-indexing.php
 * - Solo busca en posts de tipo 'policies'
 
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

/* 
$args = array(
    'post_type'      => 'policies-programs',
    'posts_per_page' => $posts_per_page,
    'paged'          => $pn,
    'meta_key'       => 'date',          // nombre del custom field
    'orderby'        => 'meta_value',
    'order'          => 'DESC',
    'meta_type'      => 'DATE',          // MUY importante
); 
*/

/* $args = array(
    'post_type'      => 'policies-programs',
    'posts_per_page' => $posts_per_page,
    'paged'          => $pn,
    'meta_key'       => 'date',
    'orderby'        => array(
        'meta_value' => 'DESC',
        'title'      => 'ASC'
    ),
    'meta_type'      => 'DATE',
); */


$args = array(
    'post_type'      => 'policies-programs',
    'posts_per_page' => $posts_per_page,
    'paged'          => $pn,
    'meta_query'     => array(
        'date_clause' => array(
            'key'  => 'date',
            'type' => 'DATE',
        ),
       /*  'last_name_clause' => array(
            'key'  => 'last_name',
            'type' => 'CHAR',
        ), */
    ),
    'orderby' => array(
        'date_clause'      => 'DESC',
        'last_name_clause' => 'ASC',
        'title'            => 'ASC'
    ),
);

// Si hay un filtro activo, agregar tax_query
if ($current_filter) {
    $args['tax_query'] = array(
        array(
            //'taxonomy' => 'filter-type-pol',
            'taxonomy' => 'filter-risk-pol',
            'field' => 'slug',
            'terms' => $current_filter,
        )
    );
}

// Si hay término de búsqueda, usar búsqueda FULLTEXT
// Solo busca en policies, no en otros post types
if ($search_term) {
    global $wpdb;

    /* 

    //--- ORIGINAL KAREN SIN LIKE NI ORDEN POR FECHA ---//

    // Búsqueda FULLTEXT con relevancia (MySQL MATCH AGAINST)
    $search_query = $wpdb->prepare("
        SELECT DISTINCT p.ID, MATCH(pm.meta_value) AGAINST(%s IN NATURAL LANGUAGE MODE) as relevance
        FROM {$wpdb->posts} p
        INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
        WHERE p.post_type = 'policies-programs'
        AND p.post_status = 'publish'
        AND pm.meta_key = '_searchable_content'
        AND MATCH(pm.meta_value) AGAINST(%s IN NATURAL LANGUAGE MODE)
        ORDER BY relevance DESC
    ", $search_term, $search_term); 
    
    */

    //--- NATURAL LANGUAGE + LIKE + FECHA + LAST_NAME + TITLE ---//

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


    /*
    
    //--- NATURAL LANGUAGE + LIKE + ORDENAR POR FECHA + TITLE ---//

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
        WHERE p.post_type = 'policies-programs'
        AND p.post_status = 'publish'
        AND (
            MATCH(pm.meta_value) AGAINST(%s IN NATURAL LANGUAGE MODE)
            OR pm.meta_value LIKE %s
        )
        ORDER BY
            pm_date.meta_value IS NULL,
            CAST(pm_date.meta_value AS UNSIGNED) DESC,
            p.post_title ASC,
            relevance DESC
    ", $search_term, $search_term, $like);
    
    */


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
            WHERE p.post_type = 'policies-programs'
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

    } else {

        // páginas profundas: sin FULLTEXT (mucho más rápido)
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
            WHERE p.post_type = 'policies-programs'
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

$policies_query = new WP_Query($args);

// Guardar en global para que el template padre pueda verificar
global $policies_has_posts;
$policies_has_posts = $policies_query->have_posts();

if ($policies_query->have_posts()) :
    while ($policies_query->have_posts()) : $policies_query->the_post();
        $cta = get_field('cta');
        $appointed_date = get_field('date');
        
        // Get filter-type terms
        //$filter_terms = get_the_terms(get_the_ID(), 'filter-type-pol');
        $filter_terms = get_the_terms(get_the_ID(), 'filter-risk-pol');
        $terms_array = array();
        $term_slugs_array = array();
        if ($filter_terms && !is_wp_error($filter_terms)) {
            foreach ($filter_terms as $term) {
                $terms_array[] = $term->name;
                $term_slugs_array[] = $term->slug;
            }
        }
?>
        <div class="policies-item" data-animate="fade-up" data-mnp="<?= $policies_query->max_num_pages; ?>">
            <div class="policies-item__meta">
                <?php if ($appointed_date): ?>
                    <div class="policies-item__date font-body-lg theme__text--highlight">
                        <?php echo esc_html(date('M j, Y', strtotime($appointed_date))); ?>
                    </div>
                <?php endif; ?>
                <h2 class="policies-item__title font-heading-lg theme__text--secondary">
                    <a href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>
                </h2>
            </div>

            <?php if (!empty($terms_array)): ?>
                <div class="policies-item__labels">
                    <?php get_template_part('partials/components/component-labels', null, [
                        'terms' => $terms_array,
                        'term_slugs' => $term_slugs_array,
                    ]); ?>
                </div>
            <?php endif; ?>

            <?php if ($cta): ?>
                <div class="policies-item__cta">
                    <?php
                    echo get_button(array(
                        'html_text' => esc_html($cta['title']),
                        'href' => esc_url($cta['url']),
                        'target' => esc_attr($cta['target']),
                        'class' => 'btn--ghost btn--icon-after',
                        'icon' => 'arrow-right',
                    ));
                    ?>
                </div>
            <?php endif; ?>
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
                echo 'No policies found for this filter';
            } else {
                echo 'No policies found';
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