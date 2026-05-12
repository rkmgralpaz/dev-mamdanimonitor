<?php

extract($args);

$variant = isset($args['variant']) ? $args['variant'] : '';
$variant_class = $variant === 'outlined' ? ' component-label--outlined' : '';

if(isset($args['link']) && !empty($args['link'])):
    echo "<a href='{$args['link']}' class='component-label{$variant_class} font-label-sm'>{$args['text']}</a>";
else:
    echo "<div class='component-label{$variant_class} font-label-sm'>{$args['text']}</div>";
endif;

?>