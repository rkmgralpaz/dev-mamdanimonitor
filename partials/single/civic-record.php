<?php
$post     = $args['post'] ?? get_post();
$is_fetch = $args['is_fetch'] ?? false;

$post_id = get_field('id');
$post_type = get_post_type($post_id);

if($post_type == 'statements'):
    include 'statements.php';
elseif($post_type == 'policies-programs'):
    include 'policies-programs.php';
else:
    include 'personnel.php';
endif;

?>

