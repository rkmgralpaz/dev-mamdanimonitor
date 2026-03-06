<?php

/**
 * ============================================================================
 * PERSONNEL LIST - Con filtros y búsqueda
 * ============================================================================
 * 
 * Este partial muestra los posts de tipo 'personnel' únicamente
 * 
 * Funcionalidad:
 * - Filtrado por taxonomía 'filter-type' o 'filter-risk-per' (via ?filter=slug)
 * - Búsqueda FULLTEXT en todos los campos indexados (via ?search=término)
 * - La búsqueda usa el índice creado en search-indexing.php
 * - Solo busca en posts de tipo 'personnel'
 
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
    'post_type'      => 'personnel',
    'posts_per_page' => $posts_per_page,
    'paged'          => $pn,
    'meta_key'       => 'date',          // nombre del custom field
    'orderby'        => 'meta_value',
    'order'          => 'DESC',
    'meta_type'      => 'DATE',          // MUY importante
); 
*/

/* $args = array(
    'post_type'      => 'personnel',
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
    'post_type'      => 'personnel',
    'posts_per_page' => $posts_per_page,
    'paged'          => $pn,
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
        'title'            => 'ASC'
    ),
);

// Si hay un filtro activo, agregar tax_query
if ($current_filter) {
    $args['tax_query'] = array(
        array(
            //'taxonomy' => 'filter-type',
            'taxonomy' => 'filter-risk-per',
            'field' => 'slug',
            'terms' => $current_filter,
        )
    );
}

// Si hay término de búsqueda, usar búsqueda FULLTEXT
// Solo busca en personnel, no en otros post types
if ($search_term) {
    global $wpdb;

    /* 

    //--- ORIGINAL KAREN SIN LIKE NI ORDEN POR FECHA ---//

    // Búsqueda FULLTEXT con relevancia (MySQL MATCH AGAINST)
    $search_query = $wpdb->prepare("
        SELECT DISTINCT p.ID, MATCH(pm.meta_value) AGAINST(%s IN NATURAL LANGUAGE MODE) as relevance
        FROM {$wpdb->posts} p
        INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
        WHERE p.post_type = 'personnel'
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
        WHERE p.post_type = 'personnel'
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
            WHERE p.post_type = 'personnel'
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
            WHERE p.post_type = 'personnel'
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

$personnel_query = new WP_Query($args);

// Guardar en global para que el template padre pueda verificar
global $personnel_has_posts;
$personnel_has_posts = $personnel_query->have_posts();

if ($personnel_query->have_posts()) :
    while ($personnel_query->have_posts()) : $personnel_query->the_post();
        $cta = get_field('cta');
        $appointed_date = get_field('date');
        $role = get_field('role');
        $department = get_field('department');
        $id = get_the_ID();

        // Get filter-type terms
        //$filter_terms = get_the_terms($id, 'filter-type');
        $filter_terms = get_the_terms($id, 'filter-risk-per');
        $terms_array = array();
        $term_slugs_array = array();
        if ($filter_terms && !is_wp_error($filter_terms)) {
            foreach ($filter_terms as $term) {
                $terms_array[] = $term->name;
                $term_slugs_array[] = $term->slug;
            }
        }

        $add_media = get_field('add_media',$id);
        $media = get_field('media',$id);
        $data_image = '';
        if($add_media && !empty($media['media_gallery'])):
            foreach($media['media_gallery'] as $med):
                if($med['acf_fc_layout'] == 'image' && !empty($med['image'])):
                    $data_image = $med['image']['sizes']['medium'];
                    break;
                endif;
            endforeach;
        endif;
?>
        <div class="personnel-item" data-animate="fade-up" data-mnp="<?= $personnel_query->max_num_pages; ?>">
            <h2 class="personnel-item__title font-display-md font-uppercase theme__text--secondary">
                <a href="<?php the_permalink(); ?>" data-image="<?= $data_image ?>">
                    <?php the_title(); ?>
                </a>
            </h2>

            <div class="personnel-item__meta">
                <?php if ($appointed_date): ?>
                    <div class="personnel-item__date font-label-md theme__text--highlight">
                        APPOINTED ON / <?php echo esc_html(date('M j, Y', strtotime($appointed_date))); ?>
                    </div>
                <?php endif; ?>
                <?php if ($role || $department): ?>
                    <div class="personnel-item__role font-label-md theme__text--highlight">
                        <?php
                        $role_parts = array_filter([$role, $department]);
                        echo esc_html(implode(', ', $role_parts));
                        ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($terms_array)): ?>
                    <div class="personnel-item__labels">
                        <?php get_template_part('partials/components/component-labels', null, ['terms' => $terms_array, 'term_slugs' => $term_slugs_array, 'link' => $base_url.'personnel/?filter=']); ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($cta): ?>
                <div class="personnel-item__cta">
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
                echo 'No personnel found for this filter';
            } else {
                echo 'No personnel found';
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