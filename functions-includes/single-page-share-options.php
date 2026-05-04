<?php

function get_single_page_share_buttons(){

    $html = '<div class="single-page-share-options"><span class="font-label-md">Share on</span>';

    $current_url = is_post_type_archive() ? get_post_type_archive_link(get_post_type()) : get_permalink();
    $page_title = urlencode(get_the_title());

    // URLs de compartir para cada red social
    // Share URLs for each social network
    $share_urls = array(
        'twitter' => "https://twitter.com/intent/tweet?url={$current_url}&text={$page_title}",
        'linkedin' => "https://www.linkedin.com/sharing/share-offsite/?url={$current_url}",
        'facebook' => "https://www.facebook.com/sharer/sharer.php?u={$current_url}",
    );

    //Twitter / X
    $html .= get_button(array(
        'href' => $share_urls['twitter'],
        'target' => '_blank',
        'class' => 'btn--unhoverable btn--ghost js-social-btn btn--icon-only btn--icon-fill',
        'icon' => 'social-twitter',
        'aria-label' => 'Share on Twitter',
        'data-network' => 'twitter',
        'data-preserve-icon' => 'true',
        'rel' => 'noopener noreferrer',
    ));

    //LinkedIn
    $html .= get_button(array(
        'href' => $share_urls['linkedin'],
        'target' => '_blank',
        'class' => 'btn--unhoverable btn--ghost js-social-btn btn--icon-only btn--icon-fill',
        'icon' => 'social-linkedin',
        'aria-label' => 'Share on LinkedIn',
        'data-network' => 'linkedin',
        'data-preserve-icon' => 'true',
        'rel' => 'noopener noreferrer',
    ));

    //Facebook
    $html .= get_button(array(
        'href' => $share_urls['facebook'],
        'target' => '_blank',
        'class' => 'btn--unhoverable btn--ghost js-social-btn btn--icon-only btn--icon-fill',
        'icon' => 'social-facebook',
        'aria-label' => 'Share on Facebook',
        'data-network' => 'facebook',
        'data-preserve-icon' => 'true',
        'rel' => 'noopener noreferrer',
    ));

    //Copy Link
    $html .= get_button(array(
        'tag' => 'button',
        'class' => 'btn--unhoverable btn--ghost js-copy-link btn--icon-only',
        'icon' => 'link',
        'aria-label' => 'Copy link to clipboard',
        'data-url' => $current_url,
    ));

    //Print (visible solo en /timeline/ via CSS body.post-type-archive-timeline)
    $html .= get_button(array(
        'tag' => 'button',
        'class' => 'btn--unhoverable btn--ghost js-print-btn btn--icon-only',
        'icon' => 'print',
        'aria-label' => 'Print this page',
    ));

    $html .= '</div>';

    return $html;
}