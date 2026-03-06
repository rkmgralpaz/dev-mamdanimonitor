<?php

$pn = isset($_GET['pn']) ? $_GET['pn'] : 1;
$pn = $pn ?: 1;
$posts_per_page = 24;

$args = array(
    'post_type'      => 'new-yorkers',
    'posts_per_page' => $posts_per_page,
    'paged'          => $pn,
    'orderby'        => 'date',
    'order'          => 'DESC',
);

$new_yorkers_query = new WP_Query($args);

// Guardar en global para que el template padre pueda verificar
global $new_yorkers_has_posts;
$new_yorkers_has_posts = $new_yorkers_query->have_posts();

if ($new_yorkers_query->have_posts()) :
    while ($new_yorkers_query->have_posts()) : $new_yorkers_query->the_post();
        $post_id = get_the_ID();
        $name = get_field('name', $post_id);
        $secondary_information = get_field('secondary_information', $post_id);
        $testimonials = get_field('testimonials', $post_id);
?>

        <div class="new-yorkers-item" data-animate="fade-up" data-mnp="<?= $new_yorkers_query->max_num_pages; ?>">

            <?php if (!empty($testimonials)): ?>
                <div class="new-yorkers-item__testimonials"  data-animate="fade-up">
                    <?php
                    
                    $valid_combinations = [
                        ["theme" => "theme--1", "mode" => "theme--mode-bright"],
                        ["theme" => "theme--3", "mode" => "theme--mode-light"],
                        ["theme" => "theme--4", "mode" => "theme--mode-light"],
                        ["theme" => "theme--1", "mode" => "theme--mode-dark"],
                        ["theme" => "theme--2", "mode" => "theme--mode-light"],
                        ["theme" => "theme--1", "mode" => "theme--mode-bright"],
                        ["theme" => "theme--4", "mode" => "theme--mode-light"],
                    ];
                    $theme_num = random_int(0, count($valid_combinations));
                    
                    foreach ($testimonials as $testimonial):
                        $layout = $testimonial['acf_fc_layout'] ?? '';

                        if ($layout == 'video'):
                            get_template_part('partials/new-yorkers/testimonial-video', null, [
                                'testimonial' => $testimonial,
                                'name' => $name,
                                'secondary_information' => $secondary_information,
                                'post_id' => $post_id
                            ]);
                        elseif ($layout == 'image'):
                            get_template_part('partials/new-yorkers/testimonial-image', null, [
                                'testimonial' => $testimonial,
                                'name' => $name,
                                'secondary_information' => $secondary_information,
                                'post_id' => $post_id,
                                'theme'=> $valid_combinations[$theme_num],
                                'cursor' => $valid_combinations[$theme_num]['theme'] == 'theme--1' && $valid_combinations[$theme_num]['mode'] == 'theme--mode-bright' ? 'dark' : 'light'
                            ]);
                        elseif ($layout == 'text'):
                            get_template_part('partials/new-yorkers/testimonial-text', null, [
                                'testimonial' => $testimonial,
                                'name' => $name,
                                'secondary_information' => $secondary_information,
                                'post_id' => $post_id,
                                'theme'=> $valid_combinations[$theme_num],
                                'cursor' => $valid_combinations[$theme_num]['theme'] == 'theme--1' && $valid_combinations[$theme_num]['mode'] == 'theme--mode-bright' ? 'dark' : 'light'
                            ]);
                            $theme_num ++;
                            if($theme_num >= count($valid_combinations)):
                                $theme_num = 0;
                            endif;
                        endif;
                    endforeach;
                    ?>
                </div>
            <?php endif; ?>

        </div>

    <?php
    endwhile;
    wp_reset_postdata();
else:
    ?>
    <div class="new-yorkers-list__empty">
        <p class="font-body-lg theme__text--highlight">No New Yorkers found.</p>
    </div>
<?php
endif;
?>