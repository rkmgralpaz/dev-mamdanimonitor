<?php
$post     = $args['post'] ?? get_post();
$is_fetch = $args['is_fetch'] ?? false;

$single_classes = 'single-statements';
if (!$is_fetch):
    $single_classes .= ' single-statements--no-hash theme theme--2 theme--mode-light';
endif;

// si $post_id no viene definido desde civic-record, usamos el id del post
if (!isset($post_id)):
    $post_id = get_the_ID();
endif;

?>

<article
    id="post-<?= $post_id ?>"
    <?php post_class("{$single_classes}"); ?>>

    <div class="single-statements__back-btn-wrapper">
        <?php
        //back button para la versión sin overlay (versión para share sin overlay con hashchane)
        echo get_button([
            'href'   => strpos($_SERVER['REQUEST_URI'], "/civic-record/") !== false ? '/civic-record/' : '/statements/',
            'class' => 'back-btn-default btn--primary btn--icon-after btn--icon-only',
            'icon'  => 'chevron-left',
            'aria-label' => 'Back',
        ]);
        ?>
    </div>

    <header class="single-statements__header">
        <div class="single-statements__labels">
            <?php
            //$terms = wp_get_post_terms($post_id, 'filter-type-st');
            $terms = wp_get_post_terms($post_id, 'filter-risk-st');
            if (!empty($terms) && !is_wp_error($terms)) {
                $term_names = array_map(function ($term) {
                    return $term->name;
                }, $terms);
                get_template_part('partials/components/component-labels', null, ['terms' => $term_names]);
            }
            ?>
        </div>
    </header>

    <div class="single-statements__top">
        <div class="single-statements__quote-icon">
            <svg xmlns="http://www.w3.org/2000/svg" version="1.1" width="85" height="66" viewBox="0 0 85 66">
                <path class="path-1" d="M38.9,0v28.9c0,3.7,0,6.4-.9,10.1-4,16.8-21.1,27.5-37.9,27v-14.7c3.7-.8,7.5-1.6,10.8-3.9,4.4-3.1,6.3-8.8,6.1-14H0V.3L.3,0h38.7Z" fill="currentColor"></path>
                <path class="path-2" d="M84.3,0v28.9c0,3.7,0,6.4-.9,10.1-4,16.8-21.1,27.5-37.9,27v-14.7c3.7-.8,7.5-1.6,10.8-3.9,4.4-3.1,6.3-8.8,6.1-14h-17V.3L45.6,0h38.7Z" fill="currentColor"></path>
            </svg>
        </div>

        <div class="single-statements__date font-label-md">
            <?php
            $date = get_field('date', $post_id);
            $author = get_field('author', $post_id);
            if (!empty($author)):
                $date .= '<br>' . $author;
            endif;
            echo $date;
            ?>
        </div>

        <?php
        $statement = get_field('blurb', $post_id);
        if (!empty($statement)):
        ?>
            <div class="single-statements__statement font-heading-xl"><?= $statement; ?></div>
        <?php endif; ?>

        <?php
        $context = get_field('small_blurb', $post_id);
        if (!empty($context)):
        ?>
            <div class="single-statements__context theme__text--secondary font-body-md"><?= $context; ?></div>
        <?php endif; ?>

        <?php

        $take_action_cta = get_field('cta', $post_id);
        if (!empty($take_action_cta)):
            echo get_button(array(
                'html_text' => esc_html($take_action_cta['title']),
                'href' => esc_url($take_action_cta['url']),
                'target' => esc_attr($take_action_cta['target']),
                'class' => 'single-statements__cta-btn btn--ghost btn--icon-after',
                'icon' => 'arrow-right',
            ));
        endif;

        ?>
    </div>

    <div class="single-statements__columns">
        <div class="single-statements__column single-statements__column--1">
            <?php

            $add_media = get_field('add_media', $post_id);
            $media = get_field('media', $post_id);
            $media_gallery = isset($media) ? $media['media_gallery'] : [];
            $has_media = $add_media && isset($media_gallery) && !empty($media_gallery);
            $media_class = $has_media ? 'single-statements__column--has-media' : '';

            $media_html = '';

            if($has_media):
                foreach($media_gallery as $j => $media_item):
                    if($media_item['acf_fc_layout'] == 'video' && $media_item['mode'] == 'file'):
                        $img = in_array('poster', $media_item['adds']) && !empty($media_item['poster']) ? $media_item['poster']['url'] : $media_item['poster_default'];
                        $aspect_ratio_class = $media_item['video_file']['width'] > $media_item['video_file']['height'] ? 'media--landscape' : 'media--portrait';
                        $aspect_ratio = $media_item['video_file']['width'] / $media_item['video_file']['height'];
                        $media_caption = '';
                        if(in_array('caption', $media_item['adds']) && !empty($media_item['media_caption'])):
                            $media_caption = "<div class='single-statements__media-caption font-body-sm'>{$media_item['media_caption']}</div>";
                        endif;
                        $data_caption = in_array('caption', $media_item['adds']) && !empty($media_item['media_caption']) ? htmlspecialchars($media_item['media_caption'], ENT_QUOTES, 'UTF-8') : '';
                        $media_html .= "
                        <div class='single-statements__media single-statements__media-img single-statements__{$aspect_ratio_class}'>
                            <button class='single-statements__media-video-thumb' data-img-src='{$img}' data-video-src='{$media_item['video_file']['url']}' data-aspect-ratio='{$aspect_ratio}' data-autoplay='{$media_item['autoplay']}' data-cursor='open-media' data-index='{$j}' data-caption='{$data_caption}' style='aspect-ratio:{$aspect_ratio}'>
                                <img src='{$img}' width='100%' height='100%' alt='' draggable='false'/>
                            </button>
                            {$media_caption}
                        </div>
                        ";
                    elseif($media_item['acf_fc_layout'] == 'video'):
                        $img = in_array('poster', $media_item['adds']) && !empty($media_item['poster']) ? $media_item['poster']['url'] : $media_item['poster_default'];
                        $aspect_ratio_arr = explode(':',$media_item['aspect_ratio']);
                        $aspect_ratio_class = (int)$aspect_ratio_arr[0] > (int)$aspect_ratio_arr[1] ? 'media--landscape' : 'media--portrait';
                        $aspect_ratio = (int)$aspect_ratio_arr[0] / (int)$aspect_ratio_arr[1];
                        $media_caption = '';
                        if(in_array('caption', $media_item['adds']) && !empty($media_item['media_caption'])):
                            $media_caption = "<div class='single-statements__media-caption font-body-sm'>{$media_item['media_caption']}</div>";
                        endif;
                        $data_caption = in_array('caption', $media_item['adds']) && !empty($media_item['media_caption']) ? htmlspecialchars($media_item['media_caption'], ENT_QUOTES, 'UTF-8') : '';
                        $media_html .= "
                        <div class='single-statements__media single-statements__media-img single-statements__{$aspect_ratio_class}'>
                            <button class='single-statements__media-video-thumb' data-img-src='{$img}' data-video-src='{$media_item['video_url']}' data-aspect-ratio='{$aspect_ratio}' data-autoplay='{$media_item['autoplay']}' data-cursor='open-media' data-index='{$j}' data-caption='{$data_caption}' style='aspect-ratio:{$aspect_ratio}'>
                                <img src='{$img}' width='100%' height='100%' alt='' draggable='false'/>
                            </button>
                            {$media_caption}
                        </div>
                        ";
                    elseif($media_item['acf_fc_layout'] == 'image' && !empty($media_item['image'])):
                        $img = $media_item['image'];
                        $aspect_ratio_class = $img['width'] > $img['height'] ? 'media--landscape' : 'media--portrait';
                        $aspect_ratio = $img['width'] / $img['height'];
                        $media_caption = '';
                        if(in_array('caption', $media_item['adds']) && !empty($media_item['media_caption'])):
                            $media_caption = "<div class='single-statements__media-caption font-body-sm'>{$media_item['media_caption']}</div>";
                        endif;
                        $data_caption = in_array('caption', $media_item['adds']) && !empty($media_item['media_caption']) ? htmlspecialchars($media_item['media_caption'], ENT_QUOTES, 'UTF-8') : '';
                        $media_html .= "
                        <div class='single-statements__media single-statements__media-img single-statements__{$aspect_ratio_class}'>
                            <button class='single-statements__media-video-thumb' data-img-src='{$img['url']}' data-img-width='{$img['width']}' data-img-height='{$img['height']}' data-aspect-ratio='{$aspect_ratio}' data-cursor='open-media'  data-index='{$j}' data-caption='{$data_caption}' style='aspect-ratio:{$aspect_ratio}'>
                                <img src='{$img['url']}' width='100%' height='100%'  alt='' draggable='false' />
                            </button>
                            {$media_caption}
                        </div>
                        ";
                    endif;
                endforeach;

                echo $media_html;
            endif;
            
            ?>
        </div>
        <div class="single-statements__column single-statements__column--2">

            <?php
            $share_buttons = get_single_page_share_buttons();
            $text_html = [];
            for ($i = 1; $i <= 4; $i++):
                $column_content = get_field('text_' . $i, $post_id);
                if (!empty($column_content['title']) || !empty($column_content['text'])):
                    array_push($text_html,"
                    <div class='single-statements__column-block'>
                        <div class='single-statements__column-title font-label-md'>{$column_content['title']}</div>
                        <div class='single-statements__column-text font-body-lg-loose'>{$column_content['text']}</div>
                        <!--share-->
                    </div>
                    ");
                endif;
            endfor;
            if(!empty($text_html)):
                $last_index = array_key_last($text_html);
                $text_html[$last_index] = str_replace('<!--share-->',$share_buttons,$text_html[$last_index]);
                echo implode('',$text_html);
            endif;
            //
            ?>

        </div>
    </div>

</article>