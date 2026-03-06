<?php
$embed = !empty($block['code']) ? restore_script_tags_from_shortcodes($block['code']) : '';
$remove_pt = !empty($block['remove_pt']) && in_array('remove_pt', (array)$block['remove_pt']);
$embed_class = $remove_pt ? 'block-embed-code--remove-pt' : '';
?>

<div class="module block-embed-code <?php echo esc_attr($embed_class); ?> theme theme--1 theme--mode-light">

    <div class="block-embed-code__container">
        <?php if (!empty($embed)) : ?>
            <?php echo do_shortcode($embed); ?>
        <?php endif; ?>
    </div>

</div>