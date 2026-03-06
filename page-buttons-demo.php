<?php get_header(); ?>

<?php while (have_posts()) : the_post(); ?>

	<div class="theme theme--1 theme--mode-light">
		<div class="demo max-width">

			<div>
				<div class="demo__fonts">
					<div class="font-label-xs">Font Label</div>
					<div class="font-label-sm">Font Label</div>
					<div class="font-label-md">Font Label</div>
					<div class="font-label-lg">Font Label</div>
				</div>

				<div class="demo__fonts">
					<div class="font-body-xs">Font Body</div>
					<div class="font-body-sm">Font Body</div>
					<div class="font-body-md">Font Body</div>
					<div class="font-body-lg">Font Body</div>
					<div class="font-body-xl">Font Body</div>
				</div>

				<div class="demo__fonts">
					<div class="font-display-xs">Font Display</div>
					<div class="font-display-sm">Font Display</div>
					<div class="font-display-md">Font Display</div>
					<div class="font-display-lg">Font Display</div>
					<div class="font-display-xl">Font Display</div>
				</div>


				<div class="demo__fonts">
					<div class="font-heading-xs">Font Heading</div>
					<div class="font-heading-sm">Font Heading</div>
					<div class="font-heading-md">Font Heading</div>
					<div class="font-heading-lg">Font Heading</div>
					<div class="font-heading-xl">Font Heading</div>
					<div class="font-heading-2xl">Font Heading</div>
				</div>
			</div>


			<div>
				<div class="demo__details">
					<?php
					echo get_button(array(
						'html_text' => 'Beautiful CTA',
						'href' => '#',
						'target' => 'self',
						'class' => 'btn--primary btn--icon-after disabled',
						'icon' => 'bookmark',
					));
					?>
					<?php
					echo get_button(array(
						'href' => '#',
						'target' => 'self',
						'class' => 'btn--primary btn--icon-after btn--icon-only',
						'icon' => 'chevron-right',
						'style' => '--icon-offset-x: 1px',
					));
					?>
					<?php
					echo get_button(array(
						'html_text' => 'Beautiful CTA',
						'href' => '#',
						'target' => 'self',
						'class' => 'btn--primary btn--puffy btn--icon-after',
						'icon' => 'chevron-right',
					));
					?>

					<?php
					echo get_button(array(
						'href' => '#',
						'target' => 'self',
						'class' => 'btn--primary btn--puffy btn--icon-after btn--icon-only',
						'icon' => 'chevron-right',
						'style' => '--icon-offset-x: 1px',
					));
					?>

				</div>

				<div class="demo__details">
					<?php
					echo get_button(array(
						'html_text' => 'Beautiful CTA',
						'href' => '#',
						'target' => 'self',
						'class' => 'btn--secondary btn--icon-after disabled',
						'icon' => 'chevron-right',
					));
					?>
					<?php
					echo get_button(array(
						'href' => '#',
						'target' => 'self',
						'class' => 'btn--secondary btn--icon-after btn--icon-only',
						'icon' => 'chevron-right',
						'style' => '--icon-offset-x: 1px',
					));
					?>
					<?php
					echo get_button(array(
						'html_text' => 'Beautiful CTA',
						'href' => '#',
						'target' => 'self',
						'class' => 'btn--secondary btn--puffy btn--icon-after',
						'icon' => 'chevron-right',
					));
					?>

					<?php
					echo get_button(array(
						'href' => '#',
						'target' => 'self',
						'class' => 'btn--secondary btn--puffy btn--icon-after btn--icon-only',
						'icon' => 'chevron-right',
						'style' => '--icon-offset-x: 1px',
					));
					?>

				</div>

				<div class="demo__details">
					<?php
					echo get_button(array(
						'html_text' => 'Beautiful CTA',
						'href' => '#',
						'target' => 'self',
						'class' => 'btn--ghost btn--icon-after disabled',
						'icon' => 'chevron-right',
					));
					?>
					<?php
					echo get_button(array(
						'href' => '#',
						'target' => 'self',
						'class' => 'btn--ghost btn--icon-after btn--icon-only',
						'icon' => 'chevron-right',
						'style' => '--icon-offset-x: 1px',
					));
					?>
					<?php
					echo get_button(array(
						'html_text' => 'Beautiful CTA',
						'href' => '#',
						'target' => 'self',
						'class' => 'btn--ghost btn--puffy btn--icon-after',
						'icon' => 'chevron-right',
					));
					?>

					<?php
					echo get_button(array(
						'href' => '#',
						'target' => 'self',
						'class' => 'btn--ghost btn--puffy btn--icon-after btn--icon-only',
						'icon' => 'chevron-right',
						'style' => '--icon-offset-x: 1px',
					));
					?>

				</div>

				<div class="demo__details">
					<?php
					echo get_button(array(
						'html_text' => 'Beautiful CTA',
						'href' => '#',
						'target' => 'self',
						'class' => 'btn--subtle btn--icon-after disabled',
						'icon' => 'chevron-right',
					));
					?>
					<?php
					echo get_button(array(
						'href' => '#',
						'target' => 'self',
						'class' => 'btn--subtle btn--icon-after btn--icon-only',
						'icon' => 'chevron-right',
						'style' => '--icon-offset-x: 1px',
					));
					?>
					<?php
					echo get_button(array(
						'html_text' => 'Beautiful CTA',
						'href' => '#',
						'target' => 'self',
						'class' => 'btn--subtle btn--puffy btn--icon-after',
						'icon' => 'chevron-right',
					));
					?>

					<?php
					echo get_button(array(
						'href' => '#',
						'target' => 'self',
						'class' => 'btn--subtle btn--puffy btn--icon-after btn--icon-only',
						'icon' => 'chevron-right',
						'style' => '--icon-offset-x: 1px',
					));
					?>

				</div>

				<div class="demo__details">
					<?php
					echo get_button(array(
						'html_text' => 'Beautiful CTA',
						'href' => '#',
						'target' => 'self',
						'class' => 'btn--plain btn--icon-after',
						'icon' => 'chevron-right',
					));
					?>

					<?php
					echo get_button(array(
						'html_text' => 'Beautiful CTA',
						'href' => '#',
						'target' => 'self',
						'class' => 'btn--plain btn--puffy btn--icon-after',
						'icon' => 'chevron-right',
					));
					?>
				</div>
			</div>



		</div>
	</div>




<?php endwhile; ?>


<?php get_footer(); ?>