<?php
/**
 * Slider saving functionality.
 *
 * @package SlideNexa_For_WooCommerce
 */

namespace PCSW;

defined( 'ABSPATH' ) || exit;

/**
 * Slider Saver class.
 */
class Slider_Saver {

	/**
	 * Initialize slider saving hooks.
	 *
	 * @return void
	 */
	public function init() {

		add_action(
			'save_post_pcsw_slider',
			array( $this, 'save_slider' ),
			10,
			3
		);

	}

		/**
	 * Save slider configuration when a slider post is saved.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post object.
	 * @param bool    $update  Whether this is an existing post being updated.
	 * @return void
	 */
	public function save_slider( $post_id, $post, $update ) {

		// Ignore autosaves.
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		// Ignore revisions.
		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}

		// Verify the post type.
		if ( ! $post || 'pcsw_slider' !== $post->post_type ) {
			return;
		}

		// Verify user permissions.
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		/**
		 * Verify the slider builder nonce.
		 *
		 */
		if (
		    ! isset( $_POST['pcsw_save_slider_nonce'] ) ||
		    ! wp_verify_nonce(
		        sanitize_text_field(
		            wp_unslash( $_POST['pcsw_save_slider_nonce'] )
		        ),
		        'pcsw_save_slider'
		    )
		) {
		    return;
		}

		// Determine the slider type.
		$slider_type = isset( $_POST['pcsw_slider_type'] )
			? sanitize_key( wp_unslash( $_POST['pcsw_slider_type'] ) )
			: 'product';

		if ( ! in_array( $slider_type, array( 'product', 'category' ), true ) ) {
			$slider_type = 'product';
		}

		// Build and save the configuration.
		$config = $this->get_slider_config_from_request( $slider_type );

		update_post_meta(
			$post_id,
			'_pcsw_slider_type',
			$slider_type
		);

		update_post_meta(
			$post_id,
			'_pcsw_slider_config',
			$config
		);
	}

	/**
	 * Build slider configuration from the submitted form.
	 *
	 * @param string $slider_type Slider type.
	 * @return array
	 */
	private function get_slider_config_from_request( $slider_type ) {

		$config = array();

		if ( ! check_admin_referer( 'pcsw_save_slider', 'pcsw_save_slider_nonce', false ) ) {
		    return;
		}

		/*
		 * Product slider settings.
		 */
		if ( 'product' === $slider_type ) {

			$config['source'] = isset( $_POST['pcsw_product_source'] )
			    ? sanitize_key( wp_unslash( $_POST['pcsw_product_source'] ) )
			    : 'latest';

			if (
			    ! in_array(
			        $config['source'],
			        array(
			            'latest',
			            'featured',
			            'sale',
			            'best_selling',
			            'top_rated',
			            'category',
			            'ids',
			            'products',
			        ),
			        true
			    )
			) {
			    $config['source'] = 'latest';
			}

			if (
				in_array(
					$config['source'],
					array( 'latest', 'featured', 'sale', 'category' ),
					true
				)
			){
				$product_orderby = isset( $_POST['pcsw_product_orderby'] )
				    ? sanitize_key( wp_unslash( $_POST['pcsw_product_orderby'] ) )
				    : 'date';

				$config['orderby'] = in_array(
				    $product_orderby,
				    array(
				        'date',
				        'date_asc',
				        'title',
				        'title_desc',
				        'price',
				        'price_desc',
				        'random',
				    ),
				    true
				) ? $product_orderby : 'date';
			} else{
				unset( $config['orderby'] );
			}

			if (
				in_array(
					$config['source'],
					array( 'latest', 'featured', 'sale', 'best_selling', 'top_rated', 'category' ),
					true
				)
			){
				$product_limit = isset( $_POST['pcsw_product_limit'] )
				? absint( 
					wp_unslash( $_POST['pcsw_product_limit'] )
				)
				: 8;

				$config['limit'] = min( 50, max( 1, $product_limit ) );

			} else{
				unset( $config['limit'] );
			}

			if ( 'category' === $config['source'] ) {

			    $categories = isset( $_POST['pcsw_product_category'] )
			        && is_array( $_POST['pcsw_product_category'] )
			        ? array_map(
			            'absint',
			            wp_unslash( $_POST['pcsw_product_category'] )
			        )
			        : array();

			    $categories = array_values(
			        array_unique(
			            array_filter( $categories )
			        )
			    );

			    if ( ! empty( $categories ) ) {
			        $config['category'] = $categories;
			    } else {
			        unset( $config['category'] );
			    }

			} else {
			    unset( $config['category'] );
			}
			
			if ( in_array( $config['source'], array( 'ids', 'products' ), true ) ) {

			    $ids = isset( $_POST['pcsw_product_ids'] )
			        && is_array( $_POST['pcsw_product_ids'] )
			        ? array_map(
			            'absint',
			            wp_unslash( $_POST['pcsw_product_ids'] )
			        )
			        : array();

			    $ids = array_values(
			        array_unique(
			            array_filter( $ids )
			        )
			    );

			    if ( ! empty( $ids ) ) {
			        $config['ids'] = $ids;
			    } else {
			        unset( $config['ids'] );
			    }

			} else {
			    unset( $config['ids'] );
			}

			if (
			    in_array(
			        $config['source'],
			        array( 'latest', 'featured', 'sale', 'best_selling', 'top_rated', 'category' ),
			        true
			    )
			) {

			    $exclude_ids = isset( $_POST['pcsw_product_exclude_ids'] )
			        && is_array( $_POST['pcsw_product_exclude_ids'] )
			        ? array_map(
			            'absint',
			            wp_unslash( $_POST['pcsw_product_exclude_ids'] )
			        )
			        : array();

			    $exclude_ids = array_values(
			        array_unique(
			            array_filter( $exclude_ids )
			        )
			    );

			    if ( ! empty( $exclude_ids ) ) {
			        $config['exclude_ids'] = $exclude_ids;
			    } else {
			        unset( $config['exclude_ids'] );
			    }

			} else {
			    unset( $config['exclude_ids'] );
			}
			
		}

		/*
		 * Category slider settings.
		 */
		if ( 'category' === $slider_type ) {

			$config['source'] = isset( $_POST['pcsw_category_source'] )
			    ? sanitize_key( wp_unslash( $_POST['pcsw_category_source'] ) )
			    : 'all';

			if (
			    ! in_array(
			        $config['source'],
			        array(
			            'all',
			            'parent',
			            'specific',
			        ),
			        true
			    )
			) {
			    $config['source'] = 'all';
			}

			if (
				in_array(
					$config['source'],
					array( 'all', 'parent' ),
					true
				)
			){
				$category_orderby = isset( $_POST['pcsw_category_orderby'] )
				    ? sanitize_key( wp_unslash( $_POST['pcsw_category_orderby'] ) )
				    : 'name';

				$config['orderby'] = in_array(
				    $category_orderby,
				    array(
				        'name',
				        'name_desc',
				        'count',
				        'count_asc',
				        'id',
				        'random',
				    ),
				    true
				) ? $category_orderby : 'name';
			} else{
				unset( $config['orderby'] );
			}
			
			if (
				in_array(
					$config['source'],
					array( 'all', 'parent' ),
					true
				)
			){
				$category_limit = isset( $_POST['pcsw_category_limit'] )
					? absint( 
						wp_unslash($_POST['pcsw_category_limit'] )
					)
					: 8;

				$config['limit'] = min( 50, max( 1, $category_limit ) );
			} else{
				unset( $config['limit'] );
			}

			if ( 'specific' === $config['source'] ) {

			    $category = isset( $_POST['pcsw_category_specific'] )
			        && is_array( $_POST['pcsw_category_specific'] )
			        ? array_map(
			            'absint',
			            wp_unslash( $_POST['pcsw_category_specific'] )
			        )
			        : array();

			    $category = array_values(
			        array_unique(
			            array_filter( $category )
			        )
			    );

			    if ( ! empty( $category ) ) {
			        $config['categories'] = $category;
			    } else {
			        unset( $config['categories'] );
			    }

			} else {
			    unset( $config['categories'] );
			}

			if (
			    in_array(
			        $config['source'],
			        array( 'all', 'parent' ),
			        true
			    )
			) {

			    $exclude = isset( $_POST['pcsw_category_exclude'] )
			        && is_array( $_POST['pcsw_category_exclude'] )
			        ? array_map(
			            'absint',
			            wp_unslash( $_POST['pcsw_category_exclude'] )
			        )
			        : array();

			    $exclude = array_values(
			        array_unique(
			            array_filter( $exclude )
			        )
			    );

			    if ( ! empty( $exclude ) ) {
			        $config['exclude_categories'] = $exclude;
			    } else {
			        unset( $config['exclude_categories'] );
			    }

			} else {
			    unset( $config['exclude_categories'] );
			}

			$config['hide_empty'] = isset( $_POST['pcsw_category_hide_empty'] );

		}

		return $config;
	}

	/**
	 * Sanitize an array of IDs.
	 *
	 * @param mixed $ids IDs.
	 * @return array
	 */
	private function sanitize_id_array( $ids ) {

		if ( ! is_array( $ids ) ) {
			return array();
		}

		return array_values(
			array_unique(
				array_filter( array_map( 'absint', $ids ) )
			)
		);
	}

}
