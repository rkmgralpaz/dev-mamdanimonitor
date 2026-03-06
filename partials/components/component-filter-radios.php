<?php extract($args); ?>

<div class="component-filter-radios">
    <?php foreach ($args['filters'] as $filter): ?>
        <?php
        get_template_part('partials/components/component-filter-radio', null, [
            'name' => $args['name'],
            'value' => $filter['value'],
            'label' => $filter['label'],
            'checked' => isset($filter['checked']) && $filter['checked']
        ]);
        ?>
    <?php endforeach; ?>
</div>