<?php extract($args); ?>

<div class="component-labels">
    <?php foreach ($args['terms'] as $j => $term): ?>
        <?php get_template_part('partials/components/component-label', null, [
            'text' => $term,
            'link' => isset($args['link']) ? $args['link'].$args['term_slugs'][$j] : '',
            'variant' => $args['variant'] ?? '',
        ]); ?>
    <?php endforeach; ?>
</div>