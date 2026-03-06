<?php 

extract($args); 

if(isset($args['link']) && !empty($args['link'])):
    echo "<a href='{$args['link']}' class='component-label font-label-sm'>{$args['text']}</a>";
else:
    echo "<div class='component-label font-label-sm'>{$args['text']}</div>";
endif;

?>