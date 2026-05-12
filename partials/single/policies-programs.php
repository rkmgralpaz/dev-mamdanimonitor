<?php
$post     = $args['post'] ?? get_post();
$is_fetch = $args['is_fetch'] ?? false;

$single_classes = 'single-policies';
if (!$is_fetch):
    $single_classes .= ' single-policies--no-hash theme theme--4 theme--mode-light';
endif;

// si $post_id no viene definido desde timeline, usamos el id del post
if (!isset($post_id)):
    $post_id = get_the_ID();
endif;

?>

<article
    id="post-<?= $post_id ?>"
    <?php post_class("{$single_classes}"); ?>>

    <div class="single-policies__back-btn-wrapper">
        <?php
        //back button para la versión sin overlay (versión para share sin overlay con hashchane)
        echo get_button([
            'href'   => strpos($_SERVER['REQUEST_URI'], "/timeline/") !== false ? '/timeline/' : '/policies-programs/',
            'class' => 'back-btn-default btn--primary btn--icon-after btn--icon-only',
            'icon'  => 'chevron-left',
            'aria-label' => 'Back',
        ]);
        ?>
    </div>

    <header class="single-policies__header">
        <div class="single-policies__actions">
            <button type="button" class="single-policies__action-btn js-copy-link font-label-sm">
                <span class="single-policies__action-btn-text">Share</span>
                <span class="single-policies__action-btn-icon"><?php echo get_svg_icon('share-social'); ?></span>
            </button>
            <button type="button" class="single-policies__action-btn single-policies__action-btn--share-native js-share-native font-label-sm" onclick="adlShareNative(this)" aria-label="Share this page">
                <span class="single-policies__action-btn-text">Share</span>
                <span class="single-policies__action-btn-icon"><?php echo get_svg_icon('share'); ?></span>
            </button>
            <button type="button" class="single-policies__action-btn js-print-btn font-label-sm">
                <span class="single-policies__action-btn-text">Download / Print</span>
                <span class="single-policies__action-btn-icon"><?php echo get_svg_icon('download'); ?></span>
            </button>
        </div>
    </header>

    <div class="single-policies__top">

        <div class="single-policies__date font-body-lg">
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
        $policy_title = get_the_title($post_id);
        if (!empty($policy_title)):
        ?>
            <h1 class="single-policies__title font-heading-xl"><?= $policy_title; ?></h1>
        <?php endif; ?>

        <?php
        $policy_terms = get_the_terms($post_id, 'filter-risk-pol');
        $policy_terms_array = array();
        $policy_term_slugs_array = array();
        if ($policy_terms && !is_wp_error($policy_terms)):
            foreach ($policy_terms as $policy_term):
                $policy_terms_array[] = $policy_term->name;
                $policy_term_slugs_array[] = $policy_term->slug;
            endforeach;
        endif;
        if (!empty($policy_terms_array)):
        ?>
            <div class="single-policies__labels">
                <?php get_template_part('partials/components/component-labels', null, [
                    'terms' => $policy_terms_array,
                    'term_slugs' => $policy_term_slugs_array,
                    'variant' => 'outlined',
                ]); ?>
            </div>
        <?php endif; ?>

        <?php

        $take_action_cta = get_field('cta', $post_id);
        if (!empty($take_action_cta)):
            echo get_button(array(
                'html_text' => esc_html($take_action_cta['title']),
                'href' => esc_url($take_action_cta['url']),
                'target' => esc_attr($take_action_cta['target']),
                'class' => 'single-policies__cta-btn btn--primary btn--icon-after',
                'icon' => 'arrow-right',
            ));
        endif;

        ?>
    </div>

    <div class="single-policies__body">
        <?php
        $add_media = get_field('add_media', $post_id);
        $media = get_field('media', $post_id);
        $media_gallery = isset($media) ? $media['media_gallery'] : [];
        $has_media = $add_media && isset($media_gallery) && !empty($media_gallery);

        if ($has_media):
            echo '<div class="single-policies__media-wrapper">';
            foreach ($media_gallery as $j => $media_item):
                if ($media_item['acf_fc_layout'] == 'video' && $media_item['mode'] == 'file'):
                    $img = in_array('poster', $media_item['adds']) && !empty($media_item['poster']) ? $media_item['poster']['url'] : $media_item['poster_default'];
                    $aspect_ratio_class = $media_item['video_file']['width'] > $media_item['video_file']['height'] ? 'media--landscape' : 'media--portrait';
                    $aspect_ratio = $media_item['video_file']['width'] / $media_item['video_file']['height'];
                    $media_caption = '';
                    if (in_array('caption', $media_item['adds']) && !empty($media_item['media_caption'])):
                        $media_caption = "<div class='single-policies__media-caption font-body-sm'>{$media_item['media_caption']}</div>";
                    endif;
                    $data_caption = in_array('caption', $media_item['adds']) && !empty($media_item['media_caption']) ? htmlspecialchars($media_item['media_caption'], ENT_QUOTES, 'UTF-8') : '';
                    echo "
                    <div class='single-policies__media single-policies__media-img single-policies__{$aspect_ratio_class}'>
                        <button class='single-policies__media-video-thumb' data-img-src='{$img}' data-video-src='{$media_item['video_file']['url']}' data-aspect-ratio='{$aspect_ratio}' data-autoplay='{$media_item['autoplay']}' data-cursor='open-media' data-index='{$j}' data-caption='{$data_caption}' style='aspect-ratio:{$aspect_ratio}'>
                            <img src='{$img}' width='100%' height='100%' alt='' draggable='false'/>
                        </button>
                        {$media_caption}
                    </div>
                    ";
                elseif ($media_item['acf_fc_layout'] == 'video'):
                    $img = in_array('poster', $media_item['adds']) && !empty($media_item['poster']) ? $media_item['poster']['url'] : $media_item['poster_default'];
                    $aspect_ratio_arr = explode(':', $media_item['aspect_ratio']);
                    $aspect_ratio_class = (int)$aspect_ratio_arr[0] > (int)$aspect_ratio_arr[1] ? 'media--landscape' : 'media--portrait';
                    $aspect_ratio = (int)$aspect_ratio_arr[0] / (int)$aspect_ratio_arr[1];
                    $media_caption = '';
                    if (in_array('caption', $media_item['adds']) && !empty($media_item['media_caption'])):
                        $media_caption = "<div class='single-policies__media-caption font-body-sm'>{$media_item['media_caption']}</div>";
                    endif;
                    $data_caption = in_array('caption', $media_item['adds']) && !empty($media_item['media_caption']) ? htmlspecialchars($media_item['media_caption'], ENT_QUOTES, 'UTF-8') : '';
                    echo "
                    <div class='single-policies__media single-policies__media-img single-policies__{$aspect_ratio_class}'>
                        <button class='single-policies__media-video-thumb' data-img-src='{$img}' data-video-src='{$media_item['video_url']}' data-aspect-ratio='{$aspect_ratio}' data-autoplay='{$media_item['autoplay']}' data-cursor='open-media' data-index='{$j}' data-caption='{$data_caption}' style='aspect-ratio:{$aspect_ratio}'>
                            <img src='{$img}' width='100%' height='100%' alt='' draggable='false'/>
                        </button>
                        {$media_caption}
                    </div>
                    ";
                elseif ($media_item['acf_fc_layout'] == 'image' && !empty($media_item['image'])):
                    $img = $media_item['image'];
                    $aspect_ratio_class = $img['width'] > $img['height'] ? 'media--landscape' : 'media--portrait';
                    $aspect_ratio = $img['width'] / $img['height'];
                    $media_caption = '';
                    if (in_array('caption', $media_item['adds']) && !empty($media_item['media_caption'])):
                        $media_caption = "<div class='single-policies__media-caption font-body-sm'>{$media_item['media_caption']}</div>";
                    endif;
                    $data_caption = in_array('caption', $media_item['adds']) && !empty($media_item['media_caption']) ? htmlspecialchars($media_item['media_caption'], ENT_QUOTES, 'UTF-8') : '';
                    echo "
                    <div class='single-policies__media single-policies__media-img single-policies__{$aspect_ratio_class}'>
                        <button class='single-policies__media-video-thumb' data-img-src='{$img['url']}' data-img-width='{$img['width']}' data-img-height='{$img['height']}' data-aspect-ratio='{$aspect_ratio}' data-cursor='open-media'  data-index='{$j}' data-caption='{$data_caption}' style='aspect-ratio:{$aspect_ratio}'>
                            <img src='{$img['url']}' width='100%' height='100%'  alt='' draggable='false' />
                        </button>
                        {$media_caption}
                    </div>
                    ";
                endif;
            endforeach;
            echo '</div>';
        endif;
        ?>

        <?php
        $text_html = [];

        $policy_description = get_field('blurb', $post_id);
        if (!empty($policy_description)):
            array_push($text_html, "
                <div class='single-policies__column-block'>
                    <div class='single-policies__column-title font-label-md'>Policy Description</div>
                    <div class='single-policies__column-text font-body-xl'>{$policy_description}</div>
                </div>
            ");
        endif;
        $impact = get_field('small_blurb', $post_id);
        if (!empty($impact)):
            array_push($text_html, "
                <div class='single-policies__column-block'>
                    <div class='single-policies__column-title font-label-md'>Impact</div>
                    <div class='single-policies__column-text font-body-xl'>{$impact}</div>
                </div>
            ");
        endif;

        for ($i = 1; $i <= 4; $i++):
            $column_content = get_field('text_' . $i, $post_id);
            if (!empty($column_content['title']) || !empty($column_content['text'])):
                array_push($text_html, "
                <div class='single-policies__column-block'>
                    <div class='single-policies__column-title font-label-md'>{$column_content['title']}</div>
                    <div class='single-policies__column-text font-body-xl'>{$column_content['text']}</div>
                </div>
                ");
            endif;
        endfor;
        if (!empty($text_html)):
            echo '<div class="single-policies__text-blocks">' . implode('', $text_html) . '</div>';
        endif;
        ?>
    </div>

</article>

<script>
if(typeof window.adlShareNative !== 'function'){
    window.adlShareNative = function(btn){
        var url = String(window.location).split('#/').join('');
        var data = { title: document.title, url: url };
        if(navigator.share){
            try{
                navigator.share(data).catch(function(err){
                    if(err && err.name === 'AbortError') return;
                });
            } catch(e){}
            return;
        }
        if(navigator.clipboard && navigator.clipboard.writeText){
            navigator.clipboard.writeText(url);
        }
        if(btn){
            btn.classList.add('is-copied');
            clearTimeout(btn._adlT);
            btn._adlT = setTimeout(function(){ btn.classList.remove('is-copied'); }, 1500);
        }
    };
}
</script>