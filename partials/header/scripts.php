

    <?php
    $ga_id = get_field('google_analytics_id', 'option');
    if (get_field('google_analytics_enabled', 'option') && $ga_id != ''):
        echo "
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src='https://www.googletagmanager.com/ns.html?id={$ga_id}'
    height='0' width='0' style='display:none;visibility:hidden'></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    ";
    endif;
    ?>