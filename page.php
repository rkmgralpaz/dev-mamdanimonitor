<?php get_header(); ?>

<?php

while (have_posts()) : the_post();

	include 'partials/global-modules.php';


endwhile;


?>


<?php
// Apply footer--surface-secondary class for specific pages
$footer_args = [];
$post_slug = get_post_field('post_name', get_the_ID());
if (in_array($post_slug, ['policies-programs', 'nyc-tipline', 'nyc-climate', 'take-action'])) {
	$footer_args = ['footer_class' => 'footer--surface-secondary'];
}
get_footer('', $footer_args);
?>