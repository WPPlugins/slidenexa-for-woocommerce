<?php
/**
 * WooCommerce product query.
 *
 * @package SlideNexa_For_WooCommerce
 */

namespace PCSW;

defined( 'ABSPATH' ) || exit;

/**
 * Product Query
 */
class Product_Query {

	/**
	 * Get products for the slider.
	 *
	 * @param array $args Query arguments.
	 * @return array
	 */
	public function get_products( $args = array() ) {

		$defaults = array(
			'source'        => 'latest',
			'limit'         => 8,
			'category'      => array(),
			'ids'           => array(),
			'exclude_ids'   => array(),
			'orderby'       => '',
			'order'         => 'DESC',
		);

		$args = wp_parse_args( $args, $defaults );

		$source  = sanitize_key( $args['source'] );
		$limit   = absint( $args['limit'] );
		$orderby = sanitize_key( $args['orderby'] );
		if (
			in_array( $source, array( 'ids', 'products', 'category' ), true ) &&
			empty( $orderby )
		) {
			$orderby = 'menu_order_title';
		}

		if ( $limit < 1 ) {
			$limit = 8;
		}

		$query_args = array(
			'status'       => 'publish',
			'stock_status' => 'instock',
			'limit'        => $limit,
			'return'       => 'objects',
			'orderby'      => 'date',
			'order'        => 'DESC',
		);

		if ( in_array( $source, array( 'ids', 'products' ), true ) ) {
			$query_args['limit'] = -1;
		}

		$tax_query = WC()->query->get_tax_query();

		if ( ! empty( $tax_query ) ) {
			$query_args['tax_query'] = $tax_query;
		}

		switch ( $source ) {
			case 'featured':
				$query_args['featured'] = true;
				break;

			case 'sale':
				$sale_ids = wc_get_product_ids_on_sale();

				if ( empty( $sale_ids ) ) {
					return array();
				}

				$exclude_ids = $this->normalize_product_ids(
					$args['exclude_ids'] ?? array()
				);

				if ( ! empty( $exclude_ids ) ) {
					$sale_ids = array_values(
						array_diff( $sale_ids, $exclude_ids )
					);
				}

				if ( empty( $sale_ids ) ) {
					return array();
				}

				$query_args['include'] = $sale_ids;
				break;

			case 'products':
			case 'ids':
				$ids = $this->normalize_product_ids( $args['ids'] ?? array() );

				if ( empty( $ids ) ) {
					return array();
				}

				$exclude_ids = $this->normalize_product_ids(
					$args['exclude_ids'] ?? array()
				);

				if ( ! empty( $exclude_ids ) ) {
					$ids = array_values(
						array_diff( $ids, $exclude_ids )
					);
				}

				if ( empty( $ids ) ) {
					return array();
				}

				$query_args['include'] = $ids;
				$query_args['orderby'] = 'include';
				break;

			case 'latest':
			default:
				break;
		}

		$categories = $this->normalize_product_ids(
			$args['category'] ?? array()
		);

		if ( 'category' === $source && empty( $categories ) ) {
			return array();
		}

		if ( 'category' === $source && ! empty( $categories ) ) {

			$category_ids = array();

			foreach ( $categories as $category_id ) {

				$category = get_term(
					$category_id,
					'product_cat'
				);

				if ( ! $category || is_wp_error( $category )  ) {
					continue;
				}

				$category_ids[] = $category->term_id;

				$children = get_term_children(
					$category->term_id,
					'product_cat'
				);

				if ( ! is_wp_error( $children ) ) {
					$category_ids = array_merge(
						$category_ids,
						$children
					);
				}
			}

			$category_ids = array_unique(
				array_map( 'absint', $category_ids )
			);

			if ( empty( $category_ids ) ) {
				return array();
			}

			$query_args['tax_query'][] = array(
				'taxonomy'         => 'product_cat',
				'field'            => 'term_id',
				'terms'            => $category_ids,
				'operator'         => 'IN',
				'include_children' => false,
			);

		}

		if ( ! empty( $args['exclude_ids'] ) ) {
			$exclude_ids = $this->normalize_product_ids(
				$args['exclude_ids']
			);

			if ( ! empty( $exclude_ids ) ) {
				$query_args['exclude'] = $exclude_ids;
			}
		}

		if ( 'best_selling' === $source ) {

			$query_args['meta_key'] = 'total_sales';
			$query_args['orderby']  = 'meta_value_num';
			$query_args['order']    = 'DESC';

		} elseif ( 'top_rated' === $source ) {

			$query_args['meta_key'] = '_wc_average_rating';
			$query_args['orderby']  = 'meta_value_num';
			$query_args['order']    = 'DESC';

			} else {

				switch ( $orderby ) {
				case 'date':
					$query_args['orderby'] = 'date';
					$query_args['order']   = 'DESC';
					break;

				case 'date_asc':
					$query_args['orderby'] = 'date';
					$query_args['order']   = 'ASC';
					break;

				case 'title':
					$query_args['orderby'] = 'title';
					$query_args['order']   = 'ASC';
					break;

				case 'title_desc':
					$query_args['orderby'] = 'title';
					$query_args['order']   = 'DESC';
					break;

				case 'price':
					$query_args['orderby'] = 'price';
					$query_args['order']   = 'ASC';
					break;

				case 'price_desc':
					$query_args['orderby'] = 'price';
					$query_args['order']   = 'DESC';
					break;

				case 'random':
					$query_args['orderby'] = 'rand';
					break;

				case 'post__in':
					$query_args['orderby'] = 'post__in';
					break;

				case 'menu_order_title':
					$query_args['orderby'] = 'menu_order title';
					$query_args['order']   = 'ASC';
					break;

				default:
					$query_args['orderby'] = 'date';
					$query_args['order']   = 'DESC';
					break;
			}
		}

		/*
		 * Explicit product IDs should only validate the supplied products.
		 * They should never be replaced by unrelated products.
		 */
		if ( in_array( $source, array( 'ids', 'products' ), true ) ) {

			if ( 'price' === $orderby ) {
				add_filter(
					'posts_clauses',
					array( $this, 'order_by_price_asc_post_clauses' )
				);
			} elseif ( 'price_desc' === $orderby ) {
				add_filter(
					'posts_clauses',
					array( $this, 'order_by_price_desc_post_clauses' )
				);
			}

			$products = wc_get_products( $query_args );

			if ( 'price' === $orderby ) {
                remove_filter(
                    'posts_clauses',
                    array( $this, 'order_by_price_asc_post_clauses' )
                );
            } elseif ( 'price_desc' === $orderby ) {
                remove_filter(
                    'posts_clauses',
                    array( $this, 'order_by_price_desc_post_clauses' )
                );
            }

            return array_values(
                array_filter(
                    $products,
                    array( $this, 'is_valid_slider_product' )
                )
            );
        }

        /*
         * Query products in batches until the requested number of
         * valid products has been collected.
         */
        $valid_products = array();
        $offset         = 0;
        $batch_size     = max( $limit, 8 );

        do {
            $query_args['limit']  = $batch_size;
            $query_args['offset'] = $offset;

            if ( 'price' === $orderby ) {
				add_filter(
					'posts_clauses',
					array( $this, 'order_by_price_asc_post_clauses' )
				);
        	} elseif ( 'price_desc' === $orderby ) {
				add_filter(
					'posts_clauses',
					array( $this, 'order_by_price_desc_post_clauses' )
				);
        	}

        	$products = wc_get_products( $query_args );

			if ( 'price' === $orderby ) {
				remove_filter(
					'posts_clauses',
					array( $this, 'order_by_price_asc_post_clauses' )
				);
			} elseif ( 'price_desc' === $orderby ) {
				remove_filter(
					'posts_clauses',
					array( $this, 'order_by_price_desc_post_clauses' )
				);
			}

            if ( empty( $products ) ) {
                break;
            }

            foreach ( $products as $product ) {
                if ( ! $this->is_valid_slider_product( $product ) ) {
                    continue;
                }

                $valid_products[] = $product;

                if ( count( $valid_products ) >= $limit ) {
                    break;
                }
            }

            $offset += $batch_size;

            /*
             * If fewer products than the requested batch size were returned,
             * there are no more products to check.
             */
            if ( count( $products ) < $batch_size ) {
                break;
            }

        } while ( count( $valid_products ) < $limit );

        return $valid_products;
    }

    /**
     * Apply WooCommerce-compatible ascending price ordering.
     *
     * @param array    $clauses   WP_Query SQL clauses.
     * @param WP_Query $wp_query  Current query.
     * @return array
     */
    public function order_by_price_asc_post_clauses( $clauses ) {

        global $wpdb;

        if ( false === strpos( $clauses['join'], 'wc_product_meta_lookup' ) ) {
            $clauses['join'] .= " LEFT JOIN {$wpdb->wc_product_meta_lookup} wc_product_meta_lookup ON {$wpdb->posts}.ID = wc_product_meta_lookup.product_id ";
        }

        $clauses['orderby'] = ' wc_product_meta_lookup.min_price ASC, wc_product_meta_lookup.product_id ASC ';

        return $clauses;
    }

    /**
     * Apply WooCommerce-compatible descending price ordering.
     *
     * @param array    $clauses   WP_Query SQL clauses.
     * @param WP_Query $wp_query  Current query.
     * @return array
     */
    public function order_by_price_desc_post_clauses( $clauses ) {

        global $wpdb;

        if ( false === strpos( $clauses['join'], 'wc_product_meta_lookup' ) ) {
            $clauses['join'] .= " LEFT JOIN {$wpdb->wc_product_meta_lookup} wc_product_meta_lookup ON {$wpdb->posts}.ID = wc_product_meta_lookup.product_id ";
        }

        $clauses['orderby'] = ' wc_product_meta_lookup.max_price DESC, wc_product_meta_lookup.product_id DESC ';

        return $clauses;
    }

    /**
     * Determine whether a product is valid for the slider.
     *
     * @param WC_Product|false $product Product object.
     * @return bool
     */
    private function is_valid_slider_product( $product ) {

        if ( ! $product ) {
            return false;
        }

        /*
         * Grouped products must have at least one visible child.
         */
        if ( $product->is_type( 'grouped' ) ) {
            return ! empty( $product->get_visible_children() );
        }

        /*
         * Other product types remain valid regardless of whether
         * their price HTML is empty.
         */
        return true;
    }

    /**
     * Normalize product IDs into a sanitized array of unique integers.
     *
     * Accepts arrays and comma-separated strings for backward compatibility.
     *
     * @param mixed $ids Product IDs.
     * @return array
     */
    private function normalize_product_ids( $ids ) {

        if ( is_string( $ids ) ) {
            $ids = explode( ',', $ids );
        }

        if ( ! is_array( $ids ) ) {
            return array();
        }

        return array_values(
            array_unique(
                array_filter(
                    array_map( 'absint', $ids )
                )
            )
        );
    }
}