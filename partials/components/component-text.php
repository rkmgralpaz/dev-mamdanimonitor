<?php

$args = array_merge([
    'custom_class' => '',
    'text' => '',
], $args);
extract($args);

if (empty($text)) {
    return;
}

?>

<div class="component-text <?php echo esc_attr($custom_class); ?>">
    <div class="component-text__content font-body-lg-loose theme__text--default" data-animate="fade-up">
        <?php echo $text; ?>
    </div>
</div>