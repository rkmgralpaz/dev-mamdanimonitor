<?php get_header(); ?>

<?php

while (have_posts()) : the_post();

    include 'partials/blocks/block-hero-dashboard-v2.php';

    include 'partials/global-modules.php';

endwhile;


?>

<?php get_footer(); ?>