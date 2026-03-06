<?php
$post     = $args['post'] ?? get_post();
$is_fetch = $args['is_fetch'] ?? false;

$single_classes = 'single-new-yorkers single-new-yorkers__holder';
if (!$is_fetch):
    $single_classes .= ' single-new-yorkers--no-hash';
endif;

$new_yorkers_rewrite_slug = 'new-yorkers';
$post_type_object = get_post_type_object($new_yorkers_rewrite_slug);

if ($post_type_object && isset($post_type_object->rewrite['slug'])) {
    $new_yorkers_rewrite_slug = $post_type_object->rewrite['slug'];
}

// si $post_id no viene definido desde new-yorkers, usamos el id del post
if (!isset($post_id)):
    $post_id = get_the_ID();
endif;

$manual_order_context = get_manual_order_context($post_id, 'new-yorkers');
$testimonials = get_field('testimonials', $post_id);
$testimonials_type = !empty($testimonials) ? $testimonials[0]['acf_fc_layout'] : '';
if($testimonials_type == 'image' && empty($testimonials[0]['image'])):
    $testimonials_type = 'text';
endif;

if (!$is_fetch): 

    // este es el overlay y contenedores extras que aparecen en la versión default (sin el hash)

    $article_z_index = 9999999;
    
?>

    <div class="page-ny-overlay page-ny-overlay__default">

        <div class="page-ny-overlay__controls">
            <?php
            echo get_button([
                'href'   => "/{$new_yorkers_rewrite_slug}/",
                'class' => 'page-ny-overlay__back-btn btn--secondary btn--puffy btn--icon-after btn--icon-only',
                'icon'  => 'close',
                'aria-label' => 'Close',
            ]);
            ?>
            <div class="page-ny-overlay__sub-controls">
                <?php
                echo get_button([
                    'href' => $manual_order_context['next_permalink'],
                    'class' => 'page-ny-overlay__next-btn btn--frosted btn--puffy btn--icon-after btn--icon-only btn--unhoverable',
                    'icon'  => 'chevron-up',
                    'aria-label' => 'Next',
                ]);
                ?>
                <div class="page-ny-overlay__number font-label-md"><?= ($manual_order_context['index']+1); ?></div>
                <?php
                echo get_button([
                    'href' => $manual_order_context['prev_permalink'],
                    'class' => 'page-ny-overlay__prev-btn btn--frosted btn--puffy btn--icon-after btn--icon-only btn--unhoverable',
                    'icon'  => 'chevron-down',
                    'aria-label' => 'Previous',
                ]);
                ?>
            </div>
            <?php
            echo get_button([
                'tag'   => 'button',
                'class' => 'page-ny-overlay__share-btn btn--frosted btn--puffy btn--icon-after btn--icon-only',
                'icon'  => 'share',
                'aria-label' => 'Share',
            ]);
            ?>
            <div class="page-ny-overlay__share-options">
                <?php
                    echo get_button([
                        'tag'   => 'button',
                        'class' => 'page-ny-overlay__copy-link-btn btn--frosted btn--puffy btn--icon-after btn--icon-only',
                        'icon'  => 'link',
                        'aria-label' => 'Copy link',
                    ]);     
                    echo get_button([
                        'href' => '#',
                        'class' => 'btn--frosted btn--puffy btn--icon-after btn--icon-only',
                        'icon'  => 'social-facebook',
                        'aria-label' => 'Facebook',
                    ]);
                    echo get_button([
                        'href' => '#',
                        'class' => 'btn--frosted btn--puffy btn--icon-after btn--icon-only',
                        'icon'  => 'social-linkedin',
                        'aria-label' => 'LikedIn',
                    ]);
                    echo get_button([
                        'href' => '#',
                        'class' => 'btn--frosted btn--puffy btn--icon-after btn--icon-only',
                        'icon'  => 'social-twitter',
                        'aria-label' => 'X',
                    ]);
                ?>
            </div>
        </div>

    </div>

    <div class="ny-default-content theme theme--1 <?= $testimonials_type == 'text' ? 'theme--mode-bright' : 'theme--mode-light'; ?>">

<?php

endif;

// el <article> es el contenido puro sin contenedores extra que consume por fetch la versión con hash
if($testimonials_type == 'video'):
    $video_poster = in_array('poster', $testimonials[0]['adds']) && !empty($testimonials[0]['poster']) ? $testimonials[0]['poster']['url'] : $testimonials[0]['poster_default'];
    if($testimonials[0]['mode'] == 'file' && in_array('poster', $testimonials[0]['adds']) && empty($testimonials[0]['poster'])):
        $video_poster = '';
    endif;
    $testimonials_video = [
        'mode' => $testimonials[0]['mode'],
        'url' => $testimonials[0]['video_url'] ?? '',
        'file' => !empty($testimonials[0]['video_file']) ? $testimonials[0]['video_file']['url'] : ['url' => ''],
        'poster' => $video_poster,
        'plattform' => $testimonials[0]['plattform'],
        'aspect_ratio' => $testimonials[0]['aspect_ratio'],
        'subs' => in_array('subs', $testimonials[0]['adds']) && !empty($testimonials[0]['subs']) ? subs_to_json($testimonials[0]['subs']) : '',
    ];
else:
    $testimonials_video = [
        'mode' => '',
        'url' => '',
        'file' => '',
        'poster' => '',
        'plattform' => '',
        'aspect_ratio' => '',
    ];
endif;

$title = get_the_title($post_id);        
$secondary_information = get_field('secondary_information', $post_id);

?>

<article
    id="post-<?= $post_id ?>"
    <?php post_class("{$single_classes}"); ?> 
    data-index="<?= $manual_order_context['index']; ?>"
    data-next="<?= $manual_order_context['next_permalink']; ?>" 
    data-prev="<?= $manual_order_context['prev_permalink']; ?>" 
    data-type="<?= $testimonials_type ?>" 
    data-video-mode="<?= $testimonials_video['mode'] ?>",
    data-video-url="<?= $testimonials_video['url'] ?>",
    data-video-file="<?= $testimonials_video['file'] ?>",
    data-video-poster="<?= $testimonials_video['poster'] ?>",
    data-video-plattform="<?= $testimonials_video['plattform'] ?>",
    data-video-aspect-ratio="<?= $testimonials_video['aspect_ratio'] ?>",
    data-video-title="<?= htmlspecialchars("<div>{$title}</div>{$secondary_information}", ENT_QUOTES, 'UTF-8') ?>"
    data-video-subs="<?= $testimonials_type == 'video' ? htmlspecialchars($testimonials_video['subs'], ENT_QUOTES, 'UTF-8') : ''; ?>"
    data-cpt-slug="<?= $new_yorkers_rewrite_slug; ?>"
    >

    <?php

        if($testimonials_type == 'text'):

            echo "
            <div class='single-new-yorkers__content-type-text'>
                <div class='content-type-text__secondary-info font-label-md'>
                    <div class='content-type-text__name'>{$title}</div>
                    {$secondary_information}
                </div>
                <div class='content-type-text__text font-body-xl'>
                    {$testimonials[0]['text']}
                </div>
            </div>
            ";

        elseif($testimonials_type == 'image'):
            echo "
            <div class='single-new-yorkers__content-type-image'>
                <div class='content-type-image__left-column'>
                    <img src='{$testimonials[0]['image']['url']}' width='{$testimonials[0]['image']['width']}' height='{$testimonials[0]['image']['height']}' />
                </div>
                <div class='content-type-image__right-column'>
                    <div class='content-type-text__secondary-info font-label-md'>
                        <div class='content-type-text__name'>{$title}</div>
                        {$secondary_information}
                    </div>
                    <div class='content-type-text__text font-body-xl'>
                        {$testimonials[0]['text']}
                    </div>
                </div>
            </div>
            ";
        elseif($testimonials_type == 'video'):
            
        endif;
        
    ?>

</article>

<?php 
// cierre del overlay y contenedores extras que aparecen en la versión default (sin el hash)
if (!$is_fetch): 

?>

</div>

<?php endif; ?>