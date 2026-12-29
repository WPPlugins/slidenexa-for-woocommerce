<?php
/**
 * Main plugin class.
 *
 * @package SlideNexa_For_WooCommerce
 */

namespace PCSW;

defined( 'ABSPATH' ) || exit;

/**
 * Main plugin class.
 */
class Plugin {

	/**
	 * Initialize the plugin.
	 *
	 * @return void
	 */
	public function init() {

		$this->load_dependencies();
		$this->register_hooks();
	}

	/**
	 * Load plugin dependencies.
	 *
	 * @return void
	 */
	private function load_dependencies() {

		require_once PCSW_PATH . 'includes/class-pcsw-admin.php';
		require_once PCSW_PATH . 'includes/class-pcsw-slider-builder.php';
		require_once PCSW_PATH . 'includes/class-pcsw-product-query.php';
		require_once PCSW_PATH . 'includes/class-pcsw-category-query.php';
		require_once PCSW_PATH . 'includes/class-pcsw-shortcode.php';
		require_once PCSW_PATH . 'includes/class-pcsw-slider-post-type.php';
		require_once PCSW_PATH . 'includes/class-pcsw-slider-saver.php';
	}

	/**
	 * Register plugin hooks.
	 *
	 * @return void
	 */
	private function register_hooks() {

		$admin     = new Admin();
		$builder   = new Slider_Builder();
		$shortcode = new Shortcode();
		$slider    = new Slider_Post_Type();
		$saver     = new Slider_Saver();

		$admin->init();
		$builder->init();
		$shortcode->init();
		$slider->init();
		$saver->init();
	}
}
