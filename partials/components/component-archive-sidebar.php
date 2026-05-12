<?php

/**
 * Component: Archive Sidebar
 * Sidebar reutilizable para archive statements, policies-programs y personnel
 * 
 * Parámetros requeridos:
 * @param string $args['title'] - Título del archivo (ej: "Statements", "Personnel")
 * @param string $args['post_type'] - Tipo de post para contar (ej: 'statements', 'policies-programs', 'personnel')
 */

$title = $args['title'] ?? 'Archive';
$post_type = $args['post_type'] ?? 'post';

$landing_page = 'landing_' . str_replace('-', '_', $post_type);
$page_title = get_field('page_title', $landing_page);
$title = $page_title ?: $title;
?>

<aside class="archive-layout__sidebar">

    <div class="archive-layout__sidebar-inner">
        <h1 class="archive-title font-heading-xl theme__text--default">
            <?php echo esc_html($title); ?>
        </h1>

        <div class="archive-filters">
            <?php if ($post_type === 'policies-programs'): ?>
            <!-- Toggle button para mobile -->
            <button type="button" class="archive-filters__toggle" aria-expanded="false">
                <span class="archive-filters__toggle-text font-label-md theme__text--highlight">Filter by</span>
                <span class="archive-filters__toggle-icon">
                    <span class="archive-filters__toggle-icon--plus"><?php echo get_svg_icon('plus'); ?></span>
                    <span class="archive-filters__toggle-icon--minus"><?php echo get_svg_icon('minus'); ?></span>
                </span>
            </button>
            <?php endif; ?>

            <?php if ($post_type === 'policies-programs'): ?>
            <!-- Contenedor colapsable -->
            <div class="archive-filters__collapsible">
                <div class="archive-filters__collapsible-inner">
                    <div class="archive-filters__group">
                        <div class="archive-filters__label font-label-md theme__text--highlight">Filter by</div>
                        <div class="archive-filters__options">
                            <?php
                            // Obtener todos los términos de filter-type
                            /* if($post_type == 'policies-programs'):
                                $filter_by_section = 'filter-type-pol';
                            elseif($post_type == 'statements'):
                                $filter_by_section = 'filter-type-st';
                            else:
                                $filter_by_section = 'filter-type';
                            endif; */

                            // Obtener todos los términos de filter-risk
                            if($post_type == 'policies-programs'):
                                $filter_by_section = 'filter-risk-pol';
                            elseif($post_type == 'statements'):
                                $filter_by_section = 'filter-risk-st';
                            else:
                                $filter_by_section = 'filter-risk-per';
                            endif;

                            $filter_terms = get_terms([
                                'taxonomy' => $filter_by_section,
                                'hide_empty' => true,
                            ]);

                            if (!empty($filter_terms) && !is_wp_error($filter_terms)) {
                                $filters = [];

                                // Si hay búsqueda activa, resetear filtros a "All"
                                $has_search = isset($_GET['search']) && !empty($_GET['search']);

                                // Contar total de posts del post_type
                                $total_count = wp_count_posts($post_type)->publish;

                                $filters[] = [
                                    'value' => 'all',
                                    'label' => 'All (' . $total_count . ')',
                                    'checked' => $has_search || !isset($_GET['filter']) || $_GET['filter'] === 'all'
                                ];

                                // Agregar cada término como filtro con conteo
                                foreach ($filter_terms as $term) {
                                    // Contar posts solo del post_type actual que tienen este término
                                    $term_count = new WP_Query([
                                        'post_type' => $post_type,
                                        'post_status' => 'publish',
                                        'tax_query' => [
                                            [
                                                'taxonomy' => $filter_by_section,
                                                'field' => 'term_id',
                                                'terms' => $term->term_id,
                                            ]
                                        ],
                                        'posts_per_page' => -1,
                                        'fields' => 'ids', // Solo obtener IDs para contar
                                    ]);

                                    $count = $term_count->found_posts;
                                    wp_reset_postdata();

                                    // Solo agregar si hay posts de este tipo
                                    if ($count > 0) {
                                        $filters[] = [
                                            'value' => $term->slug,
                                            'label' => $term->name . ' (' . $count . ')',
                                            'checked' => !$has_search && isset($_GET['filter']) && $_GET['filter'] === $term->slug
                                        ];
                                    }
                                }

                                // Llamar al componente de filtros
                                get_template_part('partials/components/component-filter-radios', null, [
                                    'name' => $post_type . '-filter',
                                    'filters' => $filters
                                ]);
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Búsqueda: Usa el índice FULLTEXT creado en search-indexing.php -->
            <!-- Al buscar, se limpia el filtro automáticamente (via JavaScript) -->
            <div class="archive-filters__search-actions">
                <?php get_template_part('partials/components/component-archive-search'); ?>
                <button type="button" class="archive-filters__download js-archive-print font-label-sm" data-post-type="<?php echo esc_attr($post_type); ?>" data-archive-title="<?php echo esc_attr($title); ?>">
                    <span class="archive-filters__download-text">Download / Print</span>
                    <span class="archive-filters__download-icon"><?php echo get_svg_icon('download'); ?></span>
                </button>
            </div>
        </div>

        <?php
        $intro_title = get_field('title', $landing_page);
        $intro_heading_tag = get_field('heading_tag', $landing_page) ?: 'h2';
        $intro = get_field('intro', $landing_page);

        if ($intro):
        ?>
            <div class="archive-intro">
                <div class="archive-intro__scroll">
                    <?php
                    echo process_learn_more_content(
                        $intro,
                        $intro_title,
                        $intro_heading_tag,
                        'font-body-lg theme__text--highlight'
                    );
                    ?>
                </div>
                <div class="archive-intro__fade" aria-hidden="true"></div>
            </div>
        <?php endif; ?>
    </div>

</aside>