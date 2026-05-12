	</main>

	<?php include get_template_directory() . '/partials/footer/footer.php'; ?>

	<?php include get_template_directory() . '/partials/components/floating-action-bar.php'; ?>

	<?php include get_template_directory() . '/partials/components/component-search-modal.php'; ?>

	<!-- Overlay GLOBAL -->
	<div class="page-side-content-overlay" aria-hidden="true">
		<div class="page-side-content-overlay__container theme theme--02 theme--mode-light">
			<div class="page-side-content-overlay__content"></div>
			<div class="page-side-content-overlay__preloader page-side-content-overlay__preloader--hidden"></div>
			<?php
			echo get_button([
				'tag'   => 'button',
				'class' => 'page-side-content-overlay__back-btn btn--primary btn--icon-after btn--icon-only',
				'icon'  => 'chevron-right',
				'aria-label' => 'Close',
			]);
			?>
		</div>
	</div>

	<!-- Overlay Gallery GLOBAL -->
	<div
	id="page-side-content-gallery-modal"
	class="page-side-content-gallery-modal theme theme--mode-light"
	role="dialog"
	aria-modal="true"
	aria-hidden="true"
	>
		<div class="page-side-content-gallery-modal__container">
			<div class="page-side-content-gallery-modal__buttons">
				<?php
					echo get_button([
						'tag'   => 'button',
						'class' => 'page-side-content-gallery-modal__close-btn btn--primary btn--icon-after btn--icon-only',
						'icon'  => 'close',
						'aria-label' => 'Close',
					]);
				?>
				<div class="page-side-content-gallery-modal__num font-label-md"></div>
				
				<?php
					echo get_button([
						'tag'   => 'button',
						'class' => 'page-side-content-gallery-modal__prev-btn btn--ghost btn--icon-after btn--icon-only',
						'icon'  => 'arrow-left',
						'aria-label' => 'Previous',
					]);
					echo get_button([
						'tag'   => 'button',
						'class' => 'page-side-content-gallery-modal__next-btn btn--ghost btn--icon-after btn--icon-only',
						'icon'  => 'arrow-right',
						'aria-label' => 'Next',
					]);
				?>
				
			</div>
			<div class="page-side-content-gallery-modal__content">
				<div class="content__block">
					<div class="content__media"></div>
					<div class="content__caption">
						<div class="content__caption-text font-body-md"></div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<?php if(is_post_type_archive('new-yorkers') && !is_singular('new-yorkers')): ?>
	<!-- NY Overlay GLOBAL -->
	<div class="page-ny-overlay" aria-hidden="true">
		<div class="page-ny-overlay__container">
			<div class="page-ny-overlay__content theme theme--1 theme--mode-light"></div>
			<div class="page-ny-overlay__preloader page-ny-overlay__preloader--hidden"></div>
			<div class="page-ny-overlay__controls theme theme--1 theme--mode-light">
			<?php
			echo get_button([
				'tag'   => 'button',
				'class' => 'page-ny-overlay__back-btn btn--secondary btn--puffy btn--icon-after btn--icon-only',
				'icon'  => 'close',
				'aria-label' => 'Close',
			]);
			?>
			<div class="page-ny-overlay__sub-controls">
				<?php
				echo get_button([
					'tag'   => 'button',
					'class' => 'page-ny-overlay__next-btn btn--frosted btn--puffy btn--icon-after btn--icon-only btn--unhoverable',
					'icon'  => 'chevron-up',
					'aria-label' => 'Next',
				]);
				?>
				<div class="page-ny-overlay__number font-label-md">5</div>
				<?php
				echo get_button([
					'tag'   => 'button',
					'class' => 'page-ny-overlay__prev-btn btn--frosted btn--puffy btn--icon-after btn--icon-only btn--unhoverable',
					'icon'  => 'chevron-down',
					'aria-label' => 'Previous',
				]);
				?>
			</div>
			<?php
			echo get_button([
				'tag'   => 'button',
				'class' => 'page-ny-overlay__share-btn btn--frosted btn--puffy btn--icon-after btn--icon-only',
				'icon'  => 'share',
				'aria-label' => 'Share',
			]);
			?>
			<div class="page-ny-overlay__share-options">
                <?php
                    echo get_button([
                        'tag'   => 'button',
                        'class' => 'page-ny-overlay__copy-link-btn btn--frosted btn--puffy btn--icon-after btn--icon-only',
                        'icon'  => 'link',
                        'aria-label' => 'Copy link',
                    ]);     
                    echo get_button([
                        'href' => '#',
                        'class' => 'btn--frosted btn--puffy btn--icon-after btn--icon-only',
                        'icon'  => 'social-facebook',
                        'aria-label' => 'Facebook',
                    ]);
                    echo get_button([
                        'href' => '#',
                        'class' => 'btn--frosted btn--puffy btn--icon-after btn--icon-only',
                        'icon'  => 'social-linkedin',
                        'aria-label' => 'LikedIn',
                    ]);
                    echo get_button([
                        'href' => '#',
                        'class' => 'btn--frosted btn--puffy btn--icon-after btn--icon-only',
                        'icon'  => 'social-twitter',
                        'aria-label' => 'X',
                    ]);
                ?>
            </div>
			</div>
		</div>
	</div>
	<?php endif; ?>

	<div id="global-tooltip" aria-hidden="true">
		<div class="tooltip-inner font-label-sm"></div>
	</div>

	<?php wp_footer(); ?>
	</body>

	</html>