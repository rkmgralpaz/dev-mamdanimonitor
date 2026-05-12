<?php
$post     = $args['post'] ?? get_post();
$is_fetch = $args['is_fetch'] ?? false;

$single_classes = 'single-personnel';
if (!$is_fetch):
    $single_classes .= ' single-personnel--no-hash theme theme--3 theme--mode-light';
endif;

// si $post_id no viene definido desde timeline, usamos el id del post
if (!isset($post_id)):
    $post_id = get_the_ID();
endif;

?>

<article
    id="post-<?= $post_id ?>"
    <?php post_class("{$single_classes}"); ?>>

    <div class="single-personnel__back-btn-wrapper">
        <?php
        //back button para la versión sin overlay (versión para share sin overlay con hashchane)
        echo get_button([
            'href'   => strpos($_SERVER['REQUEST_URI'], "/timeline/") !== false ? '/timeline/' : '/personnel/',
            'class' => 'back-btn-default btn--primary btn--icon-after btn--icon-only',
            'icon'  => 'chevron-left',
            'aria-label' => 'Back',
        ]);
        ?>
    </div>

    <header class="single-personnel__header">
        <div class="single-personnel__actions">
            <button type="button" class="single-personnel__action-btn single-personnel__action-btn--share-copy font-label-sm js-share-copy">
                <span class="single-personnel__action-text">Share</span>
                <span class="single-personnel__action-icon"><?php echo get_svg_icon('share-social'); ?></span>
            </button>
            <button type="button" class="single-personnel__action-btn single-personnel__action-btn--share-native font-label-sm js-share-native" onclick="adlShareNative(this)" aria-label="Share this page">
                <span class="single-personnel__action-text">Share</span>
                <span class="single-personnel__action-icon"><?php echo get_svg_icon('share-social'); ?></span>
            </button>
            <button type="button" class="single-personnel__action-btn single-personnel__action-btn--print js-print-btn font-label-sm">
                <span class="single-personnel__action-text">Download / Print</span>
                <span class="single-personnel__action-icon"><?php echo get_svg_icon('download'); ?></span>
            </button>
        </div>
    </header>

    <div class="single-personnel__top">

        <div class="single-personnel__meta font-body-lg">
            <?php
            $date_value = get_field('date', $post_id);
            if (!empty($date_value)):
            ?>
                <p class="single-personnel__meta-line">Appointed on <?= esc_html($date_value); ?></p>
            <?php
            endif;
            $role = get_field('role', $post_id);
            $department = get_field('department', $post_id);
            if (empty($role) && !empty($department)):
                $role = $department;
            elseif (!empty($department)):
                $role .= ', ' . $department;
            endif;
            if (!empty($role)):
            ?>
                <p class="single-personnel__meta-line"><?= esc_html($role); ?></p>
            <?php
            endif;
            ?>
        </div>

        <?php
        $name = get_the_title($post_id);
        if (!empty($name)):
        ?>
            <h1 class="single-personnel__name font-display-xl"><?= $name; ?></h1>
        <?php endif; ?>

        <?php
        $intro = get_field('blurb', $post_id);
        if (!empty($intro)):
        ?>
            <div class="single-personnel__intro font-heading-lg"><?= $intro; ?></div>
        <?php endif; ?>

        <?php

        $take_action_cta = get_field('cta', $post_id);
        if (!empty($take_action_cta)):
            echo get_button(array(
                'html_text' => esc_html($take_action_cta['title']),
                'href' => esc_url($take_action_cta['url']),
                'target' => esc_attr($take_action_cta['target']),
                'class' => 'single-personnel__cta-btn btn--primary btn--icon-after',
                'icon' => 'arrow-right',
            ));
        endif;

        ?>
    </div>

    <div class="single-personnel__body">
        <div class="single-personnel__media-wrap">

        <?php

            
            $add_media = get_field('add_media', $post_id);
            $media = get_field('media', $post_id);
            $media_gallery = isset($media) ? $media['media_gallery'] : [];
            $has_media = $add_media && isset($media_gallery) && !empty($media_gallery);
            $media_class = $has_media ? 'single-personnel__column--has-media' : '';

            $media_html = '';

            if($has_media):
                foreach($media_gallery as $j => $media_item):
                    if($media_item['acf_fc_layout'] == 'video' && $media_item['mode'] == 'file'):
                        $img = in_array('poster', $media_item['adds']) && !empty($media_item['poster']) ? $media_item['poster']['url'] : $media_item['poster_default'];
                        $aspect_ratio_class = $media_item['video_file']['width'] > $media_item['video_file']['height'] ? 'media--landscape' : 'media--portrait';
                        $aspect_ratio = $media_item['video_file']['width'] / $media_item['video_file']['height'];
                        $media_caption = '';
                        if(in_array('caption', $media_item['adds']) && !empty($media_item['media_caption'])):
                            $media_caption = "<div class='single-personnel__media-caption font-body-sm'>{$media_item['media_caption']}</div>";
                        endif;
                        $data_caption = in_array('caption', $media_item['adds']) && !empty($media_item['media_caption']) ? htmlspecialchars($media_item['media_caption'], ENT_QUOTES, 'UTF-8') : '';
                        $media_html .= "
                        <div class='single-personnel__media single-personnel__media-img single-personnel__{$aspect_ratio_class}'>
                            <button class='single-personnel__media-video-thumb' data-img-src='{$img}' data-video-src='{$media_item['video_file']['url']}' data-aspect-ratio='{$aspect_ratio}' data-autoplay='{$media_item['autoplay']}' data-cursor='open-media' data-index='{$j}' data-caption='{$data_caption}' style='aspect-ratio:{$aspect_ratio}'>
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
                            $media_caption = "<div class='single-personnel__media-caption font-body-sm'>{$media_item['media_caption']}</div>";
                        endif;
                        $data_caption = in_array('caption', $media_item['adds']) && !empty($media_item['media_caption']) ? htmlspecialchars($media_item['media_caption'], ENT_QUOTES, 'UTF-8') : '';
                        $media_html .= "
                        <div class='single-personnel__media single-personnel__media-img single-personnel__{$aspect_ratio_class}'>
                            <button class='single-personnel__media-video-thumb' data-img-src='{$img}' data-video-src='{$media_item['video_url']}' data-aspect-ratio='{$aspect_ratio}' data-autoplay='{$media_item['autoplay']}' data-cursor='open-media' data-index='{$j}' data-caption='{$data_caption}' style='aspect-ratio:{$aspect_ratio}'>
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
                            $media_caption = "<div class='single-personnel__media-caption font-body-sm'>{$media_item['media_caption']}</div>";
                        endif;
                        $data_caption = in_array('caption', $media_item['adds']) && !empty($media_item['media_caption']) ? htmlspecialchars($media_item['media_caption'], ENT_QUOTES, 'UTF-8') : '';
                        $media_html .= "
                        <div class='single-personnel__media single-personnel__media-img single-personnel__{$aspect_ratio_class}'>
                            <button class='single-personnel__media-video-thumb' data-img-src='{$img['url']}' data-img-width='{$img['width']}' data-img-height='{$img['height']}' data-aspect-ratio='{$aspect_ratio}' data-cursor='open-media'  data-index='{$j}' data-caption='{$data_caption}' style='aspect-ratio:{$aspect_ratio}'>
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
        <div class="single-personnel__content">

            <?php
            $text_html = [];

            for ($i = 1; $i <= 4; $i++):
                $column_content = get_field('text_' . $i, $post_id);
                if (!empty($column_content['title']) || !empty($column_content['text'])):
                    array_push($text_html,"
                    <div class='single-personnel__content-block'>
                        <div class='single-personnel__content-title font-label-md'>{$column_content['title']}</div>
                        <div class='single-personnel__content-text font-body-xl'>{$column_content['text']}</div>
                    </div>
                    ");
                endif;
            endfor;

            if(!empty($text_html)):
                echo implode('',$text_html);
            endif;
            ?>

        </div>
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
(function(){
    var article = document.getElementById('post-<?= $post_id ?>');
    if(!article) return;
    var shareBtn = article.querySelector('.js-share-copy');
    if(!shareBtn || shareBtn.dataset.bound) return;
    shareBtn.dataset.bound = '1';
    var feedbackTimeout;
    shareBtn.addEventListener('click', function(){
        var url = String(window.location).split('#/').join('');
        if(navigator.clipboard && navigator.clipboard.writeText){
            navigator.clipboard.writeText(url);
        }
        shareBtn.classList.add('is-copied');
        clearTimeout(feedbackTimeout);
        feedbackTimeout = setTimeout(function(){
            shareBtn.classList.remove('is-copied');
        }, 1500);
    });
})();
</script>