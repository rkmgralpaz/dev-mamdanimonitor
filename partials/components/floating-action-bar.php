<?php

/**
 * Component: Floating Action Bar
 * 
 * Barra flotante con botones Take Action y Share
 * Floating bar with Take Action and Share buttons
 */

// Obtener configuración del botón Take Action desde ACF
// Get Take Action button configuration from ACF
$floating_buttons = get_field('floating_buttons_default', 'options');
$floating_buttons_additional_sets = get_field('floating_buttons_additional_sets', 'options');


$button_2 = $floating_buttons['button_1'];
$button_1 = $floating_buttons['button_2'];
$has_button_2 = $button_2 && !empty($button_2['title']) && !empty($button_2['url']);
$has_button_1 = $button_1 && !empty($button_1['title']) && !empty($button_1['url']);
$has_share = $floating_buttons['share_options'];

//detecta si la página machea con algun floating_buttons_additional_sets 
if(!empty($floating_buttons_additional_sets)):
    $post_type = get_post_type();
    $current_post_id = get_the_ID();
    $hit = 0;
    foreach($floating_buttons_additional_sets as $f_set):
        $has_btn_1 = !empty($f_set['button_1']);
        $has_btn_2 = !empty($f_set['button_2']);
        if($has_btn_1 || $has_btn_2):
            if(!empty($f_set['groups']['sections'])):
                //$hit = 0;
                foreach($f_set['groups']['sections'] as $sec):
                    if($post_type == $sec):
                        $hit = 1;
                        break;
                    endif;
                endforeach;
            endif;
            if(!$hit && !empty($f_set['groups']['pages']) && in_array($current_post_id, $f_set['groups']['pages'])):
                $hit = 1;
            endif;
        endif;
        if($hit):
            break;
        endif;
    endforeach;
    if($hit):
        $button_2 = $f_set['button_1'];
        $button_1 = $f_set['button_2'];
        $has_button_2 = $button_2 && !empty($f_set['button_1']['title']) && !empty($f_set['button_1']['url']);
        $has_button_1 = $button_1 && !empty($f_set['button_2']['title']) && !empty($f_set['button_2']['url']);
        $has_share = $f_set['share_options'];
    endif;
endif;

//echo get_post_type();

// Si no hay al menos el botón Take Action o Share, no renderizar el componente
// If there's no Take Action or Share button, don't render the component
/* if (!$has_button_2) {
    return;
} */

// Preparar datos para compartir en redes sociales
// Prepare data for social sharing
$current_url = is_post_type_archive() ? get_post_type_archive_link(get_post_type()) : get_permalink();
$page_title = urlencode(get_the_title());

// URLs de compartir para cada red social
// Share URLs for each social network
$share_urls = array(
    'twitter' => "https://twitter.com/intent/tweet?url={$current_url}&text={$page_title}",
    'linkedin' => "https://www.linkedin.com/sharing/share-offsite/?url={$current_url}",
    'facebook' => "https://www.facebook.com/sharer/sharer.php?u={$current_url}",
);
?>

<aside class="component-floating-action-bar js-module theme theme--1 theme--mode-light" data-delay="500" aria-label="Floating action buttons">
    <div class="floating-action-bar">

        <?php if ($has_button_2) : ?>
            <!-- Botón Take Action usando get_button -->
            <?php
            echo get_button(array(
                'html_text' => esc_html($button_2['title']),
                'href' => esc_url($button_2['url']),
                'target' => $button_2['target'] ?: '_self',
                'class' => 'btn--primary btn--puffy floating-action-bar__take-action btn--scramble',
                'data-text' => esc_html($button_2['title']),
            ));
            ?>
        <?php endif; ?>

        <?php if ($has_button_1) : ?>
            <!-- Botón Donate usando get_button -->
            <?php
            echo get_button(array(
                'html_text' => esc_html($button_1['title']),
                'href' => esc_url($button_1['url']),
                'target' => $button_1['target'] ?: '_self',
                'class' => 'btn--primary btn--puffy floating-action-bar__donate btn--scramble',
                'data-text' => esc_html($button_1['title']),
            ));
            ?>
        <?php endif; ?>

        <?php 

        $share_classes = $has_share ? '' : 'floating-action-bar__share-wrapper--hide'; 
        
        ?>

        <!-- Botón Share -->
        <div class="floating-action-bar__share-wrapper <?= $share_classes; ?>">
            <?php
            echo get_button(array(
                'html_text' => 'SHARE',
                'class' => 'btn--primary btn--puffy btn--scramble floating-action-bar__share-btn js-share-toggle',
                'tag' => 'button',
                'aria-expanded' => 'false',
                'aria-label' => 'Share this page',
                'data-text' => 'SHARE',
            ));
            ?>

            <!-- Mini botones de redes sociales -->
            <div class="floating-action-bar__social-menu js-social-menu" aria-hidden="true">

                <!-- Twitter / X -->
                <?php
                echo get_button(array(
                    'href' => $share_urls['twitter'],
                    'target' => '_blank',
                    'class' => 'btn--ghost floating-action-bar__social-btn js-social-btn btn--icon-only btn--icon-fill',
                    'icon' => 'social-twitter',
                    'aria-label' => 'Share on Twitter',
                    'data-network' => 'twitter',
                    'data-preserve-icon' => 'true',
                    'rel' => 'noopener noreferrer',
                ));
                ?>

                <!-- LinkedIn -->
                <?php
                echo get_button(array(
                    'href' => $share_urls['linkedin'],
                    'target' => '_blank',
                    'class' => 'btn--ghost floating-action-bar__social-btn js-social-btn btn--icon-only btn--icon-fill',
                    'icon' => 'social-linkedin',
                    'aria-label' => 'Share on LinkedIn',
                    'data-network' => 'linkedin',
                    'data-preserve-icon' => 'true',
                    'rel' => 'noopener noreferrer',
                ));
                ?>

                <!-- Facebook -->
                <?php
                echo get_button(array(
                    'href' => $share_urls['facebook'],
                    'target' => '_blank',
                    'class' => 'btn--ghost floating-action-bar__social-btn js-social-btn btn--icon-only btn--icon-fill',
                    'icon' => 'social-facebook',
                    'aria-label' => 'Share on Facebook',
                    'data-network' => 'facebook',
                    'data-preserve-icon' => 'true',
                    'rel' => 'noopener noreferrer',
                ));
                ?>

                <!-- Copy Link -->
                <?php
                echo get_button(array(
                    'tag' => 'button',
                    'class' => 'btn--ghost floating-action-bar__social-btn js-copy-link btn--icon-only',
                    'icon' => 'link',
                    'aria-label' => 'Copy link to clipboard',
                    'data-url' => $current_url,
                ));
                ?>
            </div>

            <!-- Feedback "Link copied" -->
            <div class="floating-action-bar__copied-feedback js-copied-feedback font-body-sm" role="status" aria-live="polite">
                Link copied!
            </div>
        </div>
    </div>
</aside>