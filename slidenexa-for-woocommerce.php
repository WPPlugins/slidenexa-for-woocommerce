<?php
/**
 * Plugin Name: SlideNexa for WooCommerce
 * Description: Display WooCommerce products and categories in a responsive slider.
 * Version:     0.1.0
 * Author:      Horendra
 * Text Domain: slidenexa-for-woocommerce
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * @package SlideNexa_For_WooCommerce
 */

defined( 'ABSPATH' ) || exit;

/**
 * Plugin constants.
 */
define( 'PCSW_VERSION', '0.1.0' );
define( 'PCSW_FILE', __FILE__ );
define( 'PCSW_PATH', plugin_dir_path( __FILE__ ) );
define( 'PCSW_URL', plugin_dir_url( __FILE__ ) );

/**
 * Initialize the plugin.
 */
function pcsw_init() {

	// Check whether WooCommerce is active.
	if ( ! class_exists( 'WooCommerce' ) ) {
		add_action( 'admin_notices', 'pcsw_woocommerce_missing_notice' );
		return;
	}

	require_once PCSW_PATH . 'includes/class-pcsw-plugin.php';

	$plugin = new PCSW\Plugin();
	$plugin->init();
}
add_action( 'plugins_loaded', 'pcsw_init' );

/**
 * Display an admin notice when WooCommerce is inactive.
 *
 * @return void
 */
function pcsw_woocommerce_missing_notice() {
	?>
	<div class="notice notice-error">
		<p>
			<?php
			esc_html_e(
				'SlideNexa for WooCommerce requires WooCommerce to be installed and activated.',
				'slidenexa-for-woocommerce'
			);
			?>
		</p>
	</div>
	<?php
}