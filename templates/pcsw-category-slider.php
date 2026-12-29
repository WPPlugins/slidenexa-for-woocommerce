<?php
/**
 * Category slider template.
 *
 * @package SlideNexa_For_WooCommerce
 */

defined( 'ABSPATH' ) || exit;
?>

<?php if ( ! empty( $title ) ) : ?>

	<h2 class="pcsw-category-slider__heading">
		<?php echo esc_html( $title ); ?>
	</h2>

<?php endif; ?>

<div
	class="pcsw-category-slider swiper"
	style="
		visibility: hidden; 
		--pcsw-arrow-background-color:
		<?php
			echo esc_attr( $slider_settings['arrow_background_color'] ?? '#333333' );
		?>
		;
		--pcsw-arrow-color: 
		<?php
			echo esc_attr( $slider_settings['arrow_color'] ?? '#ffffff' );
		?>
		;
	"
>

	<div class="pcsw-category-slider__items swiper-wrapper">

		<?php foreach ( $categories as $pcsw_category ) : ?>

			<?php
			$pcsw_category_link = get_term_link( $pcsw_category );
			if ( is_wp_error( $pcsw_category_link ) ) {
				continue;
			}
			?>

			<div class="pcsw-category-slider__item swiper-slide">

				<article
					class="pcsw-category-card"
					style="border:
					<?php
						echo ! empty( $slider_settings['show_border'] )
							? esc_attr( $slider_settings['border_width'] ) . 'px solid ' .
							esc_attr( $slider_settings['border_color'] )
							: 'none';
					?>
					;"
				>
					<a
						href="<?php echo esc_url( $pcsw_category_link ); ?>"
						class="pcsw-category-card__link"
					>

						<?php if ( $slider_settings['show_image'] ) : ?>

							<div class="pcsw-category-card__image">
								<?php woocommerce_subcategory_thumbnail( $pcsw_category ); ?>
							</div>

						<?php endif; ?>

						<div class="pcsw-category-card__content">

							<h3 class="pcsw-category-card__title">
								<?php echo esc_html( $pcsw_category->name ); ?>
							</h3>

							<?php if ( $slider_settings['show_count'] ) : ?>

								<div class="pcsw-category-card__count">
									<?php
										printf(
											esc_html(
											/* translators: %s: Number of products count. */
												_n(
													'%s product',
													'%s products',
													$pcsw_category->count,
													'slidenexa-for-woocommerce'
												)
											),
											esc_html( number_format_i18n( $pcsw_category->count ) )
										);
									?>
								</div>

							<?php endif; ?>

							<?php if ( $slider_settings['show_description'] && ! empty( $pcsw_category->description ) ) : ?>

								<div class="pcsw-category-card__description">
									<?php echo wp_kses_post( $pcsw_category->description ); ?>
								</div>

							<?php endif; ?>

						</div>

					</a>

				</article>

			</div>

		<?php endforeach; ?>

	</div>

	<?php if ( $slider_settings['navigation'] ) : ?>

		<div class="swiper-button-prev" aria-label="Previous slide"></div>
		<div class="swiper-button-next" aria-label="Next slide"></div>

	<?php endif; ?>

</div>