<?php get_header(); ?>

<style>
	.page-not-found{
		width: 100vw;
		height: 100vh;
		display: flex;
		align-items: center;
		justify-content: center;
	}
</style>

<div class="page-not-found theme theme-blue theme--mode-neutral">

<?php

$header_args = [
	'layout'                => 'layout--centered',
	'title'                 => '404',
	'heading_tag'           => 'h1',
	'title_style'           => 'caps-large',
	'blurb'                 => 'Page not found.',
];
get_template_part('partials/components/component', 'header', $header_args);

?>

<script>
	setTimeout(() => {
		window.location = '<?= get_home_url('/'); ?>';
	}, 3000);
</script>

</div>


<?php get_footer(); ?>