<?php $boxes = get_field('dashboard_v2_boxes'); 

function crop_by_words($string, $word_limit, $append = '...') {
    // Split the string into an array of words using spaces as delimiters.
    $words = explode(' ', $string);
    
    // Check if the total number of words exceeds the limit.
    if (count($words) > $word_limit) {
        // Slice the array to keep only the desired number of words.
        $cropped_words = array_slice($words, 0, $word_limit);
        
        // Join the cropped words back into a string, adding an optional suffix.
        return implode(' ', $cropped_words) . $append;
    } else {
        // If the string is already within the limit, return the original string.
        return $string;
    }
}

?>

<div class="js-module module block-hero-dashboard-v2 dashboard-v2">
    <div class="dashboard-v2__column">
        <div class="dashboard-v2__prevent-fade-in-displacement"></div>
        <h1 class="dashboard-v2__column-title font-heading-lg" data-animate="fade-up" data-animate-delay="100">
            <?= get_field('dashboard_title'); ?>
        </h1>
        <div class="dashboard-v2__column-text font-body-lg" data-animate="fade-up" data-animate-delay="200">
            <?= get_field('dashboard_intro'); ?>
        </div>
    </div>
    <div class="dashboard-v2__boxes dashboard-v2__boxes--equal-height">

        <div class="dashboard-v2__boxes-col">
            
            <div class="dashboard-v2__box-sq dashboard-v2__box--1" data-animate="fade-up" data-animate-delay="100">
                <div class="dashboard-v2__box-holder dashboard-v2__box--personnel theme theme--1 theme--mode-light">
                    <div class="dashboard-v2__box-content-top">
                        <h2 class="dashboard-v2__box-label font-label-md">Personnel</h2>
                        <?php
                        echo get_button(array(
                            'href' => $boxes['personnel']['link'] ?? '',
                            'target' => '',
                            'class' => 'dashboard-v2__box-cta-btn dashboard-v2-box-link btn--unhoverable btn--secondary btn--icon-after btn--icon-only',
                            'icon' => 'chevron-right',
                            'aria-label' => 'Go to Personnel',
                        ));
                        ?>
                    </div>
                      
                    <div class="dashboard-v2__box-content-middle">
                        
                        <?php
                        $args = array(
                            'post_type'      => 'personnel',
                            'posts_per_page' => $boxes['personnel']['number_of_posts'],
                            'paged'          => 1,
                            'meta_query'     => array(
                                'relation' => 'OR',
                                array(
                                    'key'     => 'date',
                                    'compare' => 'EXISTS',
                                ),
                                array(
                                    'key'     => 'date',
                                    'compare' => 'NOT EXISTS',
                                ),
                            ),
                            'orderby'        => array(
                                'meta_value_num' => 'DESC',  // 1° por ACF date
                                'date'           => 'DESC',  // 2° por fecha WP
                                'title'          => 'ASC',   // 3° por título alfabético
                            ),
                            'meta_key'       => 'date',
                        );
                        $personnel_query = get_posts($args);
                        
                        if (!empty($personnel_query)) : 
                        
                        ?>
                            <div class="personnel-ticker-list-holder">
                                <ul class="personnel-ticker-list">
                                    <?php 
                                    foreach($personnel_query as $item):
                                        $terms = get_the_terms($item->ID, 'filter-risk-per');
                                        $risk_slug = '';
                                        if ($terms && !is_wp_error($terms)):
                                            $term = array_shift($terms);
                                            $risk_slug = $term->slug;
                                        endif;
                                    ?>
                                        <li class="personnel-ticker-item js-ticker-item" data-risk="<?= esc_attr($risk_slug); ?>">
                                            <span class="personnel-ticker-item__title font-display-xs"><?= $item->post_title; ?></span>
                                            <?php if ($risk_slug) : ?>
                                                <span class="personnel-ticker-item__dot risk-dot--<?= esc_attr($risk_slug); ?>"></span>
                                            <?php endif; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php 
                        endif; 
                        ?>

                    </div> 
                    <div class="dashboard-v2__box-content-bottom">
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
            </div>
            
            <div class="dashboard-v2__box-sq dashboard-v2__box--2" data-animate="fade-up" data-animate-delay="100">
                <div class="dashboard-v2__box-holder dashboard-v2__box--policies theme theme--1 theme--mode-bright">
                    <div class="dashboard-v2__box-content-top">
                        <h2 class="dashboard-v2__box-label font-label-md">Policies & Programs <span>What we Expect</span></h2>
                        <?php
                        shuffle($boxes['policies_programs']['posts']);
                        echo get_button(array(
                            'href' => get_permalink($boxes['policies_programs']['posts'][0]) ?? '',
                            'target' => '',
                            'class' => 'dashboard-v2__box-cta-btn dashboard-v2-box-link btn--unhoverable btn--secondary btn--icon-after btn--icon-only',
                            'icon' => 'chevron-right',
                            'aria-label' => 'Go to Policies & Programs',
                        ));
                        ?>
                    </div>
                    <div class="dashboard-v2__box-content-bottom">
                        <div class="dashboard-v2__box-date font-label-md"><?= get_field('date', $boxes['policies_programs']['posts'][0]); ?></div>
                        <div class="dashboard-v2__box-text font-heading-md">
                            <?= crop_by_words(get_field('blurb', $boxes['policies_programs']['posts'][0]), 21, '...') ?>
                        </div>
                        <!-- <div class="dashboard-v2__box-tag font-label-md theme theme--4 theme--mode-light">Positive</div> -->
                        <?php
                            $terms = get_the_terms($boxes['policies_programs']['posts'][0], 'filter-risk-pol');
                            if (!empty($terms) && !is_wp_error($terms)):
                                if($terms[0]->slug == 'negative'):
                                    echo "<div class='dashboard-v2__box-tag font-label-md theme theme--3 theme--mode-dark'>{$terms[0]->name}</div>";
                                else:
                                    echo "<div class='dashboard-v2__box-tag font-label-md theme theme--4 theme--mode-light'>{$terms[0]->name}</div>";
                                endif;
                            endif;
                        ?>
                    </div>    
                </div>
            </div>

            <a href="<?= $boxes['news']['link'] ?>" aria-label="Lstest from ADL" class="dashboard-v2__marquee-wrapper" data-animate="fade-up" data-animate-delay="100">
                <div class="dashboard-v2__marquee">
                    <div class="dashboard-v2__marquee-dot"></div>
                    <div class="dashboard-v2__marquee-container font-label-md">
                        <div class="dashboard-v2__marquee-track dashboard-v2__marquee-track--paused">
                            <?php
                            $marquee_html = '';
                            if($boxes['news']['mode'] == 'manual'):
                                foreach ($boxes['news']['marquee'] as $i => $item):
                                    $marquee_html .= '<span class="dashboard-v2__marquee-item">' . $item['announcement'] . '</span>';
                                endforeach;
                            else:
                                $args = array(
                                    'post_type'      => 'blog',
                                    'posts_per_page' => $boxes['news']['number_of_posts'],
                                    'paged'          => 1,
                                    'meta_query'     => array(
                                        'relation' => 'OR',
                                        array(
                                            'key'     => 'date',
                                            'compare' => 'EXISTS',
                                        ),
                                        array(
                                            'key'     => 'date',
                                            'compare' => 'NOT EXISTS',
                                        ),
                                    ),
                                    'orderby'        => array(
                                        'meta_value_num' => 'DESC',  // 1° por ACF date
                                        'date'           => 'DESC',  // 2° por fecha WP
                                        'title'          => 'ASC',   // 3° por título alfabético
                                    ),
                                    'meta_key'       => 'date',
                                );
                                $post_news = get_posts($args);
                                foreach ($post_news as $i => $item):
                                    $marquee_post_title = $item->post_title;
                                    $marquee_post_date = get_field('date', $item->ID);
                                    $marquee_html .= "<span class='dashboard-v2__marquee-item'>{$marquee_post_date} - {$marquee_post_title}</span>";
                                endforeach;
                            endif;
                            ?>
                            <div class="dashboard-v2__marquee-content">
                                <?= $marquee_html; ?>
                            </div>
                            <div class="dashboard-v2__marquee-content" aria-hidden="true">
                                <?= $marquee_html; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="dashboard-v2__boxes-col">
            <div class="dashboard-v2__box-rect dashboard-v2__box--3" data-animate="fade-up"  data-animate-delay="100">
                <div class="dashboard-v2__box-holder dashboard-v2__box--new-yorkers theme theme--1 theme--mode-light">
                        
                    <?php
                    if($boxes['new_yorkers']['mode'] == 'both'):
                        $ny_options = ['single','multiple'];
                        shuffle($ny_options);
                        $ny_mode = $ny_options[0];
                    else:
                        $ny_mode = $boxes['new_yorkers']['mode'];
                    endif;

                    if($ny_mode == 'single'):
                    ?>

                    <div class="dashboard-v2__box-content-video">
                        <?php
                            if($boxes['new_yorkers']['single']['media']['type'] == 'image' && !empty($boxes['new_yorkers']['single']['media']['image'])):
                                echo "<img src='{$boxes['new_yorkers']['single']['media']['image']['url']}' width='100%' height='100%' alt=''>";
                            elseif($boxes['new_yorkers']['single']['media']['type'] == 'video' && !empty($boxes['new_yorkers']['single']['media']['video'])):
                                echo "<video src='{$boxes['new_yorkers']['single']['media']['video']['url']}' width='100%' height='100%' autoplay muted loop playsinline  webkit-playsinline preload='metadata'></video>";
                            endif;
                        ?>
                    </div>
                    <div class="dashboard-v2__box-content-top">
                        <h2 class="dashboard-v2__box-label font-label-md">NEW YORKERS <span>IN THEIR OWN WORDS</span></h2>
                        <?php
                        echo get_button(array(
                            'href' => $boxes['new_yorkers']['link'] ?? '',
                            'target' => '',
                            'class' => 'dashboard-v2__box-cta-btn dashboard-v2-box-link btn--unhoverable btn--primary btn--icon-after btn--icon-only',
                            'icon' => 'chevron-right',
                            'aria-label' => 'Go to New Yorkers in their own words',
                        ));
                        ?>
                    </div>
                    <div class="dashboard-v2__box-content-bottom">
                        <div class="font-heading-md">
                        <?= $boxes['new_yorkers']['single']['quote'] ?>
                        </div>
                        <div class="font-label-md">
                            <?= $boxes['new_yorkers']['single']['name_info'] ?>
                        </div>
                    </div>  
                    
                    <?php
                    else:
                    ?>

                    <div class="dashboard-v2__box-media-multiple">
                        <?php
                            $ny_media_html = '';
                            for($i=3;$i>0;$i--):
                                $ny_media_html .= "<div class='dashboard-v2__box-media-multiple-{$i}'>";
                                if($boxes['new_yorkers']['multiple']["media_{$i}"]['type'] == 'video' && !empty($boxes['new_yorkers']['multiple']["media_{$i}"]['video'])):
                                    $ny_media_html .= "<video src='{$boxes['new_yorkers']['multiple']["media_{$i}"]['video']['url']}' autoplay muted loop playsinline  webkit-playsinline preload='metadata'></video>";
                                elseif(!empty($boxes['new_yorkers']['multiple']["media_{$i}"]['image'])):
                                    $ny_media_html .= "<img src='{$boxes['new_yorkers']['multiple']["media_{$i}"]['image']['sizes']['large']}' width='{$boxes['new_yorkers']['multiple']["media_{$i}"]['image']['sizes']['large-width']}' height='{$boxes['new_yorkers']['multiple']["media_{$i}"]['image']['sizes']['large-height']}' loading='lazy' alt=''/>";
                                endif;
                                $ny_media_html .= '</div>';
                            endfor;
                            echo $ny_media_html;
                        ?>
                    </div>
                    <div class="dashboard-v2__box-content-top multiple">
                        <h2 class="dashboard-v2__box-label font-label-md">NEW YORKERS <span>IN THEIR OWN WORDS</span></h2>
                        <?php
                        echo get_button(array(
                            'href' => $boxes['new_yorkers']['link'] ?? '',
                            'target' => '',
                            'class' => 'dashboard-v2__box-cta-btn dashboard-v2-box-link btn--unhoverable btn--primary btn--icon-after btn--icon-only',
                            'icon' => 'chevron-right',
                            'aria-label' => 'Go to New Yorkers in their own words',
                        ));
                        ?>
                    </div>
                    <div class="dashboard-v2__box-content-bottom multiple">
                        <div class="font-body-md">
                        <?= $boxes['new_yorkers']['multiple']['blurb'] ?>
                        </div>
                    </div>  
                    <?php
                    endif;
                    ?>
                    
                </div>
            </div>
        </div>

    </div>
</div>

<?php


// Limpiar todas las variables que hero-dashboard pueda haber creado
unset($boxes, $box, $n, $item, $i, $area, $areas_html, $post, $latest_posts, $text);
unset($block, $block_id, $block_name, $block_path, $block_data, $block_index);

?>