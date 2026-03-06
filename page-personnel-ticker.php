<?php
/**
 * Template Name: Personnel Ticker
 */

get_header();

// Fetch the last 10 'Personnel' posts
$args = array(
    'post_type'      => 'personnel',
    'posts_per_page' => 30,
    'orderby'        => 'date',
    'order'          => 'DESC',
);

$personnel_query = new WP_Query($args);
?>

<div class="page-personnel-ticker-showcase">
    
    <!-- Variant 1: Simple version with Fade (Mask) -->
    <section class="ticker-showcase-item">
        <h2 class="font-label-md">Variant 1: Fade Mask</h2>
        
        <!-- Box Container -->
        <div class="personnel-ticker-box" data-animate="fade-up">
            <div class="js-module page-personnel-ticker page-personnel-ticker--mask theme theme--1 theme--mode-light">
                <!-- Header with title and button -->
                <div class="personnel-ticker-header">
                    <div class="font-label-md theme__text--highlight">PERSONNEL</div>
                    <?php
                    echo get_button(array(
                        'href' => '#',
                        'target' => 'self',
                        'class' => 'btn--secondary btn--icon-after btn--icon-only',
                        'icon' => 'chevron-right',
                        'style' => '--icon-offset-x: 1px',
                    ));
                    ?>
                </div>

                <div class="personnel-ticker-container">
                    <?php if ($personnel_query->have_posts()) : ?>
                        <ul class="personnel-ticker-list js-ticker-list">
                            <?php while ($personnel_query->have_posts()) : $personnel_query->the_post(); 
                                $id = get_the_ID();
                                $terms = get_the_terms($id, 'filter-risk-per');
                                $risk_slug = '';
                                
                                if ($terms && !is_wp_error($terms)) {
                                    $term = array_shift($terms);
                                    $risk_slug = $term->slug;
                                }
                            ?>
                                <li class="personnel-ticker-item js-ticker-item" data-risk="<?= esc_attr($risk_slug); ?>">
                                    <span class="personnel-ticker-item__title font-display-xs"><?= get_the_title(); ?></span>
                                    <?php if ($risk_slug) : ?>
                                        <span class="personnel-ticker-item__dot risk-dot--<?= esc_attr($risk_slug); ?>"></span>
                                    <?php endif; ?>
                                </li>
                            <?php endwhile; wp_reset_postdata(); ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <!-- Legend -->
                <div class="personnel-ticker-legend">
                    <div class="legend-item">
                        <span class="legend-dot risk-dot--concerning"></span>
                        <span class="legend-label font-label-md">CONCERNING</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot risk-dot--no-relevant-record"></span>
                        <span class="legend-label font-label-md">NO RELEVANT RECORD</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot risk-dot--positive"></span>
                        <span class="legend-label font-label-md">POSITIVE</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Variant 2: Calculated height for 3 rows -->
    <section class="ticker-showcase-item">
        <h2 class="font-label-md">Variant 2: Calculated Height (3 Posts)</h2>
        
        <!-- Box Container -->
        <div class="personnel-ticker-box" data-animate="fade-up">
            <div class="js-module page-personnel-ticker page-personnel-ticker--calculated theme theme--1 theme--mode-light">
                <!-- Header with title and button -->
                <div class="personnel-ticker-header">
                    <div class="font-label-md theme__text--highlight">PERSONNEL</div>
                    <?php
                    echo get_button(array(
                        'href' => '#',
                        'target' => 'self',
                        'class' => 'btn--secondary btn--icon-after btn--icon-only',
                        'icon' => 'chevron-right',
                        'style' => '--icon-offset-x: 1px',
                    ));
                    ?>
                </div>

                <div class="personnel-ticker-wrapper js-ticker-wrapper">
                    <div class="personnel-ticker-container">
                        <?php 
                        // Re-run the query or just use the same items if we hadn't reset.
                        // Let's re-run for simplicity in the demo.
                        $personnel_query->query($args);
                        if ($personnel_query->have_posts()) : ?>
                            <ul class="personnel-ticker-list js-ticker-list">
                                <?php while ($personnel_query->have_posts()) : $personnel_query->the_post(); 
                                    $id = get_the_ID();
                                    $terms = get_the_terms($id, 'filter-risk-per');
                                    $risk_slug = '';
                                    
                                    if ($terms && !is_wp_error($terms)) {
                                        $term = array_shift($terms);
                                        $risk_slug = $term->slug;
                                    }
                                ?>
                                    <li class="personnel-ticker-item js-ticker-item" data-risk="<?= esc_attr($risk_slug); ?>">
                                        <span class="personnel-ticker-item__title font-display-xs"><?= get_the_title(); ?></span>
                                        <?php if ($risk_slug) : ?>
                                            <span class="personnel-ticker-item__dot risk-dot--<?= esc_attr($risk_slug); ?>"></span>
                                        <?php endif; ?>
                                    </li>
                                <?php endwhile; wp_reset_postdata(); ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Legend -->
                <div class="personnel-ticker-legend">
                    <div class="legend-item">
                        <span class="legend-dot risk-dot--concerning"></span>
                        <span class="legend-label font-label-md">CONCERNING</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot risk-dot--no-relevant-record"></span>
                        <span class="legend-label font-label-md">NO RELEVANT RECORD</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot risk-dot--positive"></span>
                        <span class="legend-label font-label-md">POSITIVE</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>
