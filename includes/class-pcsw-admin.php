<?php
/**
 * Admin functionality.
 *
 * @package SlideNexa_For_WooCommerce
 */

namespace PCSW;

defined( 'ABSPATH' ) || exit;

/**
 * Admin class.
 */
class Admin {

	/**
	 * Initialize admin functionality.
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );

		add_action( 'add_meta_boxes_pcsw_slider', array( $this, 'register_shortcode_meta_box' ) );
	}

	/**
	 * Register shortcode metabox.
	 *
	 * @return void
	 */
	public function register_shortcode_meta_box() {

		add_meta_box(
			'pcsw-slider-shortcode',
			'Slider Shortcode',
			array( $this, 'render_shortcode_meta_box' ),
			'pcsw_slider',
			'side',
			'low'
		);
	}

	/**
	 * Render shortcode metabox.
	 *
	 * @param \WP_Post $post Current post object.
	 *
	 * @return void
	 */
	public function render_shortcode_meta_box( $post ) {

		$slider_type = get_post_meta(
			$post->ID,
			'_pcsw_slider_type',
			true
		);

		if ( 'product' === $slider_type ) {
			$shortcode = sprintf(
				'[pcsw_product_slider id="%d"]',
				$post->ID
			);
		} elseif ( 'category' === $slider_type ) {
			$shortcode = sprintf(
				'[pcsw_category_slider id="%d"]',
				$post->ID
			);
		} else {
			$shortcode = '';
		}
		?> 

		<?php if ( $shortcode ) : ?>

			<input
				type="text"
				class="widefat pcsw-shortcode-input"
				readonly
				value="<?php echo esc_attr( $shortcode ); ?>"
			/>

			<p>
				<button
					type="button"
					class="button button-secondary pcsw-copy-shortcode"					
				>
					<?php esc_html_e( 'Copy Shortcode', 'slidenexa-for-woocommerce' ); ?>
				</button>
			</p>

		<?php else : ?>

			<p>
				<?php
					esc_html_e(
						'Save this slider first to generate its shortcode.',
						'slidenexa-for-woocommerce'
					);
				?>
			</p>

			<?php
			endif;
	}

	/**
	 * Enqueue admin assets.
	 *
	 * @param string $hook_suffix Current admin page hook suffix.
	 * @return void
	 */
	public function enqueue_admin_assets( $hook_suffix ) {

		if ( ! in_array(
			$hook_suffix,
			array( 'post.php', 'post-new.php' ),
			true
		) ) {
			return;
		}

		$screen = get_current_screen();

		if ( ! $screen || 'pcsw_slider' !== $screen->post_type ) {
			return;
		}

		if ( class_exists( 'WooCommerce' ) ) {
			wp_enqueue_style(
				'woocommerce_admin_styles',
				WC()->plugin_url() . '/assets/css/admin.css',
				array(),
				WC_VERSION
			);

		}

		wp_enqueue_style(
			'pcsw-admin',
			PCSW_URL . 'admin/css/pcsw-admin.css',
			array( 'woocommerce_admin_styles' ),
			PCSW_VERSION
		);

		wp_enqueue_script( 'wc-enhanced-select' );

		wp_enqueue_script(
			'pcsw-slider-title-validation',
			PCSW_URL . 'admin/js/pcsw-slider-title-validation.js',
			array( 'wp-data', 'wp-edit-post' ),
			PCSW_VERSION,
			true
		);

		wp_enqueue_script(
			'pcsw-slider-builder',
			PCSW_URL . 'admin/js/pcsw-slider-builder.js',
			array(),
			PCSW_VERSION,
			true
		);

		wp_enqueue_script(
			'pcsw-shortcode',
			PCSW_URL . 'admin/js/pcsw-shortcode.js',
			array(),
			PCSW_VERSION,
			true
		);
	}
}

