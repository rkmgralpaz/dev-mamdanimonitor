<?php extract($args); ?>

<label class="component-filter-radio">
    <input
        type="radio"
        name="<?php echo esc_attr($args['name']); ?>"
        value="<?php echo esc_attr($args['value']); ?>"
        class="component-filter-radio__input"
        <?php echo isset($args['checked']) && $args['checked'] ? 'checked' : ''; ?>>
    <span class="component-filter-radio__label font-label-md theme__text--highlight">
        <?php echo esc_html($args['label']); ?>
    </span>
</label>