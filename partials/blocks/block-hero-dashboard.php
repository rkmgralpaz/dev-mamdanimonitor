<div class="js-module module block-hero-dashboard dashboard">
    <div class="dashboard__column">
        <div class="dashboard__prevent-fade-in-displacement"></div>
        <h1 class="dashboard__column-title font-heading-lg" data-animate="fade-up" data-animate-delay="100">
            <?= get_field('dashboard_title'); ?>
        </h1>
        <div class="dashboard__column-text font-body-lg" data-animate="fade-up" data-animate-delay="200">
            <?= get_field('dashboard_intro'); ?>
        </div>
    </div>
    <div class="dashboard__boxes dashboard__boxes--equal-height">

        <?php

        $boxes = get_field('dashboard_boxes');

        $n = 0;
        foreach ($boxes as $box):
            if ($n == 0):
                echo '<div class="dashboard__boxes-row" data-animate="fade-up" data-animate-delay="300">';
            endif;
        ?>

            <?php if ($box['acf_fc_layout'] == 'personnel'): ?>
                <div class="dashboard__box dashboard__box--personnel theme theme--1 theme--mode-light">
                    <div class="dashboard__box-container">
                        <div class="dashboard__box-content-top">
                            <h2 class="dashboard__box-label font-label-md">Personnel</h2>
                            <?php
                            echo get_button(array(
                                'href' => $box['link']['url'] ?? '',
                                'target' => $box['link']['target'] ?? '',
                                'class' => 'dashboard__box-cta-btn btn--unhoverable btn--secondary btn--icon-after btn--icon-only',
                                'icon' => 'chevron-right',
                                'aria-label' => 'Go to Personnel',
                            ));
                            ?>
                        </div>
                        <div class="dashboard__box-content-middle">
                            <!-- dot-grid -->
                            <div class="dashboard__dot-grid">
                                <div class="dot-grid__click-areas">
                                    <?php
                                    $areas_html = '';
                                    foreach ($box['areas'] as $i => $area):
                                        $area_center = $i == 0 ? 'center' : '';
                                        $areas_html .= '<div class="click-areas__area has-tooltip ' . $area_center . '" data-tooltip="' . $area['text'] . '" data-tooltip-inline="1" aria-label="' . $area['text'] . '"></div>';
                                    endforeach;
                                    echo $areas_html;
                                    ?>
                                </div>
                            </div>
                            <!-- dot-grid -->
                        </div>
                        <div class="dashboard__box-content-bottom">
                            <!-- marquee -->
                            <div class="dashboard__marquee-wrapper">
                                <div class="dashboard__marquee">
                                    <div class="dashboard__marquee-dot"></div>
                                    <div class="dashboard__marquee-container font-label-md">
                                        <div class="dashboard__marquee-track dashboard__marquee-track--paused">
                                            <?php
                                            $marquee_html = '';
                                            foreach ($box['marquee'] as $i => $item):
                                                $marquee_html .= '<span class="dashboard__marquee-item">' . $item['announcement'] . '</span>';
                                            endforeach;
                                            ?>
                                            <div class="dashboard__marquee-content">
                                                <?= $marquee_html; ?>
                                            </div>
                                            <div class="dashboard__marquee-content" aria-hidden="true">
                                                <?= $marquee_html; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- marquee -->
                        </div>
                    </div>
                </div>

            <?php elseif ($box['acf_fc_layout'] == 'policies_and_programs'): ?>

                <div class="dashboard__box dashboard__box--polices theme theme--1 theme--mode-light">
                    <div class="dashboard__box-container">
                        <div class="dashboard__box-content-top">
                            <h2 class="dashboard__box-label font-label-md">Policies & Programs <span>What we Expect</span></h2>
                            <?php
                            echo get_button(array(
                                'href' => $box['link']['url'] ?? '',
                                'target' => $box['link']['target'] ?? '',
                                'class' => 'dashboard__box-cta-btn btn--unhoverable btn--secondary btn--icon-after btn--icon-only',
                                'icon' => 'chevron-right',
                                'aria-label' => 'Go to Policies & Programs',
                            ));
                            ?>
                        </div>
                        <div class="dashboard__box-content-middle">
                            <div class="dashboard__polices-large-num font-label-md"></div>
                        </div>
                        <div class="dashboard__box-content-bottom">
                            <div class="dashboard__polices_slider font-body-lg">
                                <?php
                                $polices_text_html = '';
                                $controls_html = '';
                                foreach ($box['items'] as $i => $item):
                                    $polices_text_html .= '<div class="dashboard__polices_text">' . $item['text'] . '</div>';
                                    $controls_html .= '
                                    <button class="font-label-md" data-index="' . $i . '">' . ($i + 1) . '</button>
                                    <div class="dashboard__polices-progress"><div class="polices-progress__bar"></div></div>
                                    ';
                                endforeach;
                                echo $polices_text_html;
                                ?>
                                <div class="dashboard__polices-controls">
                                    <div class="dashboard__polices-controls-nums">
                                        <?= $controls_html; ?>
                                    </div>
                                    <button class="dashboard__polices-controls-pause-btn" aria-label="Pause Slider">
                                        <div class="polices-controls-pause-btn__icon-pause">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="12" viewBox="0 0 9 12" fill="none">
                                                <path d="M1 0V12" stroke="currentColor" stroke-width="2" />
                                                <path d="M7.31592 0V12" stroke="currentColor" stroke-width="2" />
                                            </svg>
                                        </div>
                                        <div class="polices-controls-pause-btn__icon-play">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 12 12" fill="none">
                                                <path d="M3 2.5L9.5 6L3 9.5V2.5Z" fill="currentColor" />
                                            </svg>
                                        </div>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <?php elseif ($box['acf_fc_layout'] == 'latest_from_adl'): ?>

                <div class="dashboard__box dashboard__box--latest theme theme--1 theme--mode-light">
                    <div class="dashboard__box-container">
                        <div class="dashboard__box-content-top">
                            <h2 class="dashboard__box-label font-label-md">Latest from ADL</h2>
                            <?php
                            if(empty($box['manually']['link'])):
                                $box['manually']['link'] = ['title' => '', 'url' => '', 'target' => ''];
                            endif;
                            $post_id = 0;
                            if ($box['mode'] == 'automatically'):
                                $query = new WP_Query([
                                    'post_type'      => 'blog',
                                    'posts_per_page' => 1,
                                    'meta_key'       => 'date',
                                    'orderby'        => 'meta_value_num',
                                    'order'          => 'DESC',
                                    'post_status'    => 'publish',
                                ]);
                                $last_post = $query->posts;
                                wp_reset_postdata();
                                if (isset($last_post[0])):
                                    $post_id = $last_post[0]->ID;
                                endif;
                            elseif ($box['mode'] == 'choose'):
                                $post_id = $box['blog_post'];
                            endif;
                            if ($post_id):
                                $box['manually']['link']['url'] = get_permalink($post_id);
                                $box['manually']['link']['target'] = '';
                                $box['manually']['label_date'] = get_field('author', $post_id);
                                if (!empty($box['manually']['label_date'])):
                                    $box['manually']['label_date'] .= ' / ';
                                endif;
                                $box['manually']['label_date'] .= get_field('date', $post_id);
                                $box['manually']['headline'] = get_the_title($post_id);
                                $box['manually']['blurb'] = get_field('blurb', $post_id);
                            endif;
                            echo get_button(array(
                                'href' => home_url().'/news/',//$box['manually']['link']['url'],
                                //'target' => $box['manually']['link']['target'],
                                'class' => 'dashboard__box-cta-btn btn--unhoverable btn--secondary btn--icon-after btn--icon-only',
                                'icon' => 'chevron-right',
                                'aria-label' => 'Go to latest news from ADL',
                            ));
                            ?>
                        </div>
                        <div class="dashboard__box-content-bottom font-body-lg">
                            <div class="dashboard__latest">
                                <div class="dashboard__latest-date font-label-md"><?= $box['manually']['label_date'] ?></div>
                                <div class="dashboard__latest-headline"><?= $box['manually']['headline'] ?></div>
                                <?= $box['manually']['blurb'] ?>
                            </div>
                        </div>
                    </div>
                </div>

            <?php elseif ($box['acf_fc_layout'] == 'statements'): ?>

                <div class="dashboard__box dashboard__box--statements theme theme--1 theme--mode-light">
                    <div class="dashboard__box-container">
                        <div class="dashboard__box-content-top">
                            <h2 class="dashboard__box-label font-label-md">Statements</h2>
                            <?php
                            echo get_button(array(
                                'href' => $box['link']['url'] ?? '',
                                'target' => $box['link']['target'] ?? '',
                                'class' => 'dashboard__box-cta-btn btn--unhoverable btn--secondary btn--icon-after btn--icon-only',
                                'icon' => 'chevron-right',
                                'aria-label' => 'Go to Statements',
                            ));
                            ?>
                        </div>
                        <div class="dashboard__box-content-bottom">
                            <div class="dashboard__statements-icon dashboard__statements-icon--visible">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" width="85" height="66" viewBox="0 0 85 66">
                                    <path class="path-1" d="M38.9,0v28.9c0,3.7,0,6.4-.9,10.1-4,16.8-21.1,27.5-37.9,27v-14.7c3.7-.8,7.5-1.6,10.8-3.9,4.4-3.1,6.3-8.8,6.1-14H0V.3L.3,0h38.7Z" fill="currentColor" />
                                    <path class="path-2" d="M84.3,0v28.9c0,3.7,0,6.4-.9,10.1-4,16.8-21.1,27.5-37.9,27v-14.7c3.7-.8,7.5-1.6,10.8-3.9,4.4-3.1,6.3-8.8,6.1-14h-17V.3L45.6,0h38.7Z" fill="currentColor" />
                                </svg>
                            </div>
                            <?php
                            if ($box['mode'] == 'automatically'):
                                $query = new WP_Query([
                                    'post_type'      => 'statements',
                                    'posts_per_page' => $box['number_of_posts'],
                                    'meta_key'       => 'date',
                                    'orderby'        => 'meta_value_num',
                                    'order'          => 'DESC',
                                    'post_status'    => 'publish',
                                ]);
                                $latest_posts = $query->posts;
                                wp_reset_postdata();
                                if (!empty($latest_posts)):
                                    $box['statements'] = [];
                                    foreach ($latest_posts as $post):
                                        $box['statements'][] .= $post->ID;
                                    endforeach;
                                endif;
                            endif;
                            $items_html = '';
                            foreach ($box['statements'] as $i => $item):
                                $date = get_field('date', $item);
                                $text = get_field('blurb_extract', $item);
                                if (empty($text)):
                                    $text = get_field('blurb', $item);
                                endif;
                                $extra_class = $i == 0 ? 'dashboard__statements-slide--visible' : '';
                                $items_html .= "
                            <div class='dashboard__statements-slide {$extra_class} dashboard__statements-slide--fade-up'>
                                <div class='dashboard__statements-date font-label-md'>{$date}</div>
                                <div class='dashboard__statements-quote font-heading-sm'>
                                    {$text}
                                </div>
                            </div>
                            ";
                            endforeach;
                            echo $items_html;
                            ?>
                            <button class="dashboard__statements-pause-btn" aria-label="Pause Slider">
                                <div class="statements-pause-btn__icon-pause">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="9" height="12" viewBox="0 0 9 12" fill="none">
                                        <path d="M1 0V12" stroke="currentColor" stroke-width="2" />
                                        <path d="M7.31592 0V12" stroke="currentColor" stroke-width="2" />
                                    </svg>
                                </div>
                                <div class="statements-pause-btn__icon-play">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 12 12" fill="none">
                                        <path d="M3 2.5L9.5 6L3 9.5V2.5Z" fill="currentColor" />
                                    </svg>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>

            <?php endif; ?>

        <?php
            $n++;
            if ($n == 2):
                $n = 0;
                echo '</div>';
            endif;
        endforeach;

        ?>


        <!-- <div class="dashboard__boxes-row" data-animate="fade-up" data-animate-delay="100">

            <div class="dashboard__box">
                <div class="dashboard__box-container">
                    <div class="dashboard__box-content-top">
                        box 4
                    </div>
                    <div class="dashboard__box-content-bottom">
                        <p>bottom here</p>
                    </div>
                </div>
            </div>

            <div class="dashboard__box">
                <div class="dashboard__box-container">
                    <div class="dashboard__box-content-top">
                        box 1
                    </div>
                    <div class="dashboard__box-content-bottom">
                        <p>bottom here</p>
                    </div>
                </div>
            </div>

        </div> -->

    </div>
</div>

<?php


// Limpiar todas las variables que hero-dashboard pueda haber creado
unset($boxes, $box, $n, $item, $i, $area, $areas_html, $post, $latest_posts, $text);
unset($block, $block_id, $block_name, $block_path, $block_data, $block_index);

?>