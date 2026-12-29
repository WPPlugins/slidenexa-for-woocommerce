<?php
/**
 * Slider post type.
 *
 * @package SlideNexa_For_WooCommerce
 */

namespace PCSW;

defined( 'ABSPATH' ) || exit;

/**
 * Slider post type class.
 */
class Slider_Post_Type {

	/**
	 * Initialize slider post type.
	 *
	 * @return void
	 */
	public function init() {

		add_action( 'init', array( $this, 'register_post_type' ) );
		add_filter( 'post_updated_messages', array( $this, 'custom_updated_messages' ));
	}

	/**
	 * Register slider post type.
	 *
	 * @return void
	 */
	public function register_post_type() {

		register_post_type(
			'pcsw_slider',
			array(
				'labels' => array(
					'name'               => __( 'SlideNexa for WooCommerce', 'slidenexa-for-woocommerce' ),
					'menu_name'			 => __( 'SlideNexa for Woo', 'slidenexa-for-woocommerce' ),
					'singular_name'      => __( 'Slider', 'slidenexa-for-woocommerce' ),
					'add_new'            => __( 'Add New', 'slidenexa-for-woocommerce' ),
					'add_new_item'       => __( 'Add New Slider', 'slidenexa-for-woocommerce' ),
					'edit_item'          => __( 'Edit Slider', 'slidenexa-for-woocommerce' ),
					'new_item'           => __( 'New Slider', 'slidenexa-for-woocommerce' ),
					'view_item'          => __( 'View Slider', 'slidenexa-for-woocommerce' ),
					'search_items'       => __( 'Search Sliders', 'slidenexa-for-woocommerce' ),
					'not_found'          => __( 'No sliders found.', 'slidenexa-for-woocommerce' ),
					'not_found_in_trash' => __( 'No sliders found in Trash.', 'slidenexa-for-woocommerce' ),
					'all_items'          => __( 'All Sliders', 'slidenexa-for-woocommerce' ),
				),

				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_admin_bar'   => false,
				'show_in_nav_menus'   => false,
				'exclude_from_search' => true,
				'publicly_queryable'  => false,

				'supports' => array(
									'title',
								),

				'capability_type' => 'post',
				'map_meta_cap'    => true,

				'menu_icon' => 'dashicons-slides',

				'show_in_rest' => true,
			)
		);
	}

	public function custom_updated_messages( $messages ) {

	    $messages['pcsw_slider'] = array(
	        0  => '',
	        1  => __( 'Slider updated.', 'slidenexa-for-woocommerce' ),
	        2  => __( 'Custom field updated.', 'slidenexa-for-woocommerce' ),
	        3  => __( 'Custom field deleted.', 'slidenexa-for-woocommerce' ),
	        4  => __( 'Slider saved.', 'slidenexa-for-woocommerce' ),
	        5  => '',
	        6  => __( 'Slider published.', 'slidenexa-for-woocommerce' ),
	        7  => __( 'Slider saved.', 'slidenexa-for-woocommerce' ),
	        8  => __( 'Slider submitted.', 'slidenexa-for-woocommerce' ),
	        9  => __( 'Slider scheduled.', 'slidenexa-for-woocommerce' ),
	        10 => __( 'Slider draft updated.', 'slidenexa-for-woocommerce' ),
	    );

    	return $messages;
	}

}