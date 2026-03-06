<?php
// Block: Related Blog

$palette_raw = !empty($block['color_palette']) ? $block['color_palette'] : 'theme--1';
$palette_parts = explode(';', $palette_raw);
$palette = $palette_parts[0];

if (strpos($palette, '-bright') !== false) {
    $mode = 'theme--mode-bright';
    $palette = str_replace('-bright', '', $palette);
} elseif (strpos($palette, '-dark') !== false) {
    $mode = 'theme--mode-dark';
    $palette = str_replace('-dark', '', $palette);
} else {
    $mode = 'theme--mode-light';
}

$title = !empty($block['title']) ? $block['title'] : 'You may also like';
$items = !empty($block['items']) ? $block['items'] : array();
$heading_tag = !empty($block['heading_tag']) ? $block['heading_tag'] : 'h2';

// Detectar si viene de global_modules o de single
$is_global_module = isset($block_data) && isset($block_data['block']);

// Si es módulo global, procesar los campos relacionados
if ($is_global_module && isset($block_data['block'])) {
    $acf_block = $block_data['block'];
    $mode = !empty($acf_block['related_posts_mode']) ? $acf_block['related_posts_mode'] : 'auto';
    $posts_count = !empty($acf_block['related_posts_count']) ? (int)$acf_block['related_posts_count'] : 5;
    
    $related_posts = [];
    
    if ($mode === 'manual') {
        // Posts seleccionados manualmente
        $manual_posts = !empty($acf_block['related_posts_manual']) ? $acf_block['related_posts_manual'] : array();
        if (!empty($manual_posts)) {
            $related_posts = array_slice($manual_posts, 0, $posts_count);
        }
    } else {
        // Auto: orden cronológico (más recientes primero)
        $related_query = new WP_Query([
            'post_type'      => 'blog',
            'posts_per_page' => $posts_count,
            'meta_key'       => 'date',
            'orderby'        => 'meta_value',
            'order'          => 'DESC' // Chronological order: most recent first
        ]);
        
        if ($related_query->have_posts()) {
            $related_posts = $related_query->posts;
        }
        wp_reset_postdata();
    }
    
    // Usar los posts procesados
    if (!empty($related_posts)) {
        $items = $related_posts;
    }
}

if (empty($items)) {
    return;
}

// Generate unique ID for carousel accessibility
$carousel_id = 'related-blog-' . uniqid();
?>

<div class="block-related-blog module theme <?php echo $palette; ?> <?php echo $mode; ?> js-module" data-animate="fade-up">

    <?php if ($is_global_module): ?>
        <?php
        // Mostrar component-header para módulo global
        get_template_part('partials/components/component', 'header', [
            'label'             => $block['label'] ?? '',
            'title'             => $block['title'] ?? '',
            'heading_tag_label' => $block['heading_tag_label'] ?? 'none',
            'heading_tag'       => $block['heading_tag'] ?? 'h2',
            'title_style'       => $block['title_style'] ?? 'style-one',
            'text_align'        => $block['text_align'] ?? 'center',
            'blurb'             => $block['blurb'] ?? '',
            'cta_1'             => $block['cta_1'] ?? '',
            'cta_2'             => $block['cta_2'] ?? ''
        ]);
        ?>
    <?php else: ?>
        <div class="block-related-blog__header">
            <?php
            echo get_dynamic_heading(
                $title,
                $heading_tag,
                'block-related-blog__title font-heading-lg theme__text--default'
            );
            ?>
        </div>
    <?php endif; ?>

    <div class="block-related-blog__carousel-wrapper" role="group" aria-label="Related articles carousel">

        <div
            class="block-related-blog__carousel js-related-blog-carousel"
            id="<?php echo esc_attr($carousel_id); ?>"
            role="region"
            aria-label="<?php echo esc_attr($title); ?>">
            <?php
            $counter = 0;
            foreach ($items as $post) :
                setup_postdata($post);
                $counter++;

                // Get taxonomies
                $taxonomies = get_object_taxonomies('blog', 'objects');
                $terms = array();

                foreach ($taxonomies as $taxonomy) {
                    if ($taxonomy->public) {
                        $post_terms = get_the_terms($post->ID, $taxonomy->name);
                        if ($post_terms && !is_wp_error($post_terms)) {
                            foreach ($post_terms as $term) {
                                $terms[] = $term->name;
                            }
                        }
                    }
                }

                // Get post data
                $entry_type = get_field('entry_type', $post->ID);
                $is_external = ($entry_type === 'external');
                $permalink = $is_external && get_field('external_url', $post->ID) ? get_field('external_url', $post->ID) : get_permalink($post->ID);
                $date = get_field('date', $post->ID) ? get_field('date', $post->ID) : get_the_date('M j, Y', $post->ID);
                $author = get_field('author', $post->ID) ? get_field('author', $post->ID) : '';
                $blurb = get_field('blurb', $post->ID) ? get_field('blurb', $post->ID) : get_the_excerpt($post->ID);
                $button_text = get_field('button_text', $post->ID) ? get_field('button_text', $post->ID) : 'Read';
                $target_attr = $is_external ? ' target="_blank" rel="noopener noreferrer"' : '';
            ?>

                <article
                    class="block-related-blog__item"
                    data-index="<?php echo $counter; ?>"
                    aria-label="Article <?php echo $counter; ?> of <?php echo count($items); ?>">
                    <a href="<?php echo esc_url($permalink); ?>" class="block-related-blog__card" <?php echo $target_attr; ?>>

                        <?php if (!empty($terms)) : ?>
                            <?php
                            get_template_part('partials/components/component', 'labels', array(
                                'terms' => $terms
                            ));
                            ?>
                        <?php endif; ?>

                        <div class="block-related-blog__content">

                            <?php if (!empty($date) || !empty($author)) : ?>
                                <div class="block-related-blog__meta font-body-md theme__text--secondary">
                                    <?php if (!empty($date)) : ?>
                                        <div class="block-related-blog__date"><?php echo esc_html($date); ?></div>
                                    <?php endif; ?>
                                    <?php if (!empty($author)) : ?>
                                        <div class="block-related-blog__author"><?php echo esc_html($author); ?></div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <h3 class="block-related-blog__card-title theme__text--highlight">
                                <?php echo esc_html(get_the_title($post->ID)); ?>
                            </h3>

                            <?php if (!empty($blurb)) : ?>
                                <div class="block-related-blog__blurb font-body-md theme__text--secondary">
                                    <?php echo esc_html($blurb); ?>
                                </div>
                            <?php endif; ?>

                        </div>

                        <?php
                        echo get_button([
                            'html_text' => $button_text,
                            'href'      => '',
                            'target'    => '',
                            'class'     => 'btn--ghost btn--icon-after block-related-blog__cta',
                            'icon'      => 'arrow-right'
                        ]);
                        ?>

                    </a>
                </article>

            <?php
            endforeach;
            wp_reset_postdata();
            ?>
        </div>

        <div class="block-related-blog__controls">
            <?php
            echo get_button([

                'tag'    => 'button',
                'class'     => '
                btn--ghost btn--icon-only
                 block-related-blog__arrow block-related-blog__arrow--prev js-related-blog-prev',
                'icon'      => 'arrow-left',
                'aria-label' => 'Previous article',
                'data_attrs' => 'aria-controls="' . esc_attr($carousel_id) . '"'
            ]);

            echo get_button([

                'tag'    => 'button',
                'class'     => 'btn--ghost btn--icon-only block-related-blog__arrow block-related-blog__arrow--next js-related-blog-next',
                'icon'      => 'arrow-right',
                'aria-label' => 'Next article',
                'data_attrs' => 'aria-controls="' . esc_attr($carousel_id) . '"'
            ]);
            ?>
        </div>

    </div>

</div>