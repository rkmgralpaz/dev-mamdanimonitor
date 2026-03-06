<?php
if (!isset($args) || !is_array($args)) {
    $args = [];
}

$args = array_merge([
    'button_1' => null,
    'button_2' => null,
    'custom_class' => '',
    'align' => 'center', // left, center, right
], $args);
extract($args);

// No renderizar si no hay ningún botón
if (empty($button_1) && empty($button_2)) {
    return;
}

$align_class = $align ? 'component-cta--align-' . $align : '';
?>

<div class="component-cta <?php echo esc_attr("$align_class $custom_class"); ?>" data-animate="fade-up">
    <?php
    if (!empty($button_1)) {
        echo get_button($button_1);
    }

    if (!empty($button_2)) {
        echo get_button($button_2);
    }
    ?>
</div>