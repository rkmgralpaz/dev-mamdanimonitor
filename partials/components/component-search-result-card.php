<?php

/**
 * Tarjeta de resultado del search general.
 * Args: $post (objeto WP_Post)
 */

if (empty($post)) return;

$label = smr_get_result_label($post);
$title = smr_get_result_title($post);
$permalink = smr_get_result_permalink($post);
$secondary = smr_get_result_secondary($post);
$target = smr_get_result_link_target($post);
$target_attr = $target ? ' target="' . esc_attr($target) . '" rel="noopener noreferrer"' : '';
?>

<a class="search-result-card" href="<?php echo esc_url($permalink); ?>"<?php echo $target_attr; ?>>
    <div class="search-result-card__label font-label-md"><?php echo esc_html($label); ?></div>
    <h3 class="search-result-card__title font-heading-md"><?php echo esc_html($title); ?></h3>
    <?php if (!empty($secondary)): ?>
        <div class="search-result-card__secondary font-body-md">
            <?php foreach ($secondary as $line): ?>
                <div class="search-result-card__secondary-line"><?php echo esc_html($line); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</a>
