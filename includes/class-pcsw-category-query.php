<?php
/**
 * WooCommerce product category query.
 *
 * @package SlideNexa_For_WooCommerce
 */

namespace PCSW;

defined( 'ABSPATH' ) || exit;

/**
 * Category Query.
 */
class Category_Query {

	/**
	 * Get product categories.
	 *
	 * @param array $args Query arguments.
	 * @return array
	 */
	public function get_categories( $args = array() ) {

		$defaults = array(
			'limit'              => 8,
			'parent'             => '',
			'categories'         => '',
			'exclude_categories' => '',
			'hide_empty'         => true,
			'orderby'            => 'name',
			'order'              => 'ASC',
		);

		$args = wp_parse_args( $args, $defaults );

		$limit = absint( $args['limit'] );

		if ( $limit < 1 ) {
			$limit = 8;
		}

		$query_args = array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => (bool) $args['hide_empty'],
			'pad_counts' => false,
			'number'     => $limit,
		);

		/*
		 * Parent category filtering.
		 *
		 * Empty parent means:
		 * show both parent and child categories.
		 */
		if ( '' !== $args['parent'] ) {
			$query_args['parent'] = absint( $args['parent'] );
		}

		/*
		 * Specific category filtering.
		 */
		if ( ! empty( $args['categories'] ) ) {

			$categories = wp_parse_id_list( $args['categories'] );

			if ( ! empty( $categories ) ) {
				$query_args['include'] = $categories;
			}
		}

		/*
		 * Exclude specific categories by ID.
		 */
		if ( ! empty( $args['exclude_categories'] ) ) {

			$exclude_categories = array_values(
				array_unique(
					array_filter(
						array_map(
							'absint',
							(array) $args['exclude_categories']
						)
					)
				)
			);

			if ( ! empty( $exclude_categories ) ) {
				$query_args['exclude'] = $exclude_categories;
			}
		}

		/*
		* Category ordering.
		 */
		switch ( $args['orderby'] ) {

			case 'name':
				$query_args['orderby'] = 'name';
				$query_args['order']   = 'ASC';
				break;

			case 'name_desc':
				$query_args['orderby'] = 'name';
				$query_args['order']   = 'DESC';
				break;

			case 'count':
				$query_args['orderby'] = 'count';
				$query_args['order']   = 'DESC';
				break;

			case 'count_asc':
				$query_args['orderby'] = 'count';
				$query_args['order']   = 'ASC';
				break;

			case 'id':
				$query_args['orderby'] = 'term_id';
				$query_args['order']   = 'ASC';
				break;

			case 'random':
				$query_args['orderby'] = 'rand';
				break;

			default:
				$query_args['orderby'] = 'name';
				$query_args['order']   = 'ASC';
				break;
		}

		$categories = get_terms( $query_args );

		if ( is_wp_error( $categories ) ) {
			return array();
		}

		return $categories;
	}
}
