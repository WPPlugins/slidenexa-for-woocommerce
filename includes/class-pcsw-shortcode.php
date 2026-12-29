<?php
/**
 * Shortcode functionality.
 *
 * @package SlideNexa_For_WooCommerce
 */

namespace PCSW;

defined( 'ABSPATH' ) || exit;

class Shortcode {

    public function init() {
        add_shortcode(
            'pcsw_product_slider',
            array( $this, 'render_product_slider' )
        );

        add_shortcode(
            'pcsw_category_slider',
            array( $this, 'render_category_slider' )
        );
    }

    public function render_product_slider( $atts ) {

        /*
         * Load saved product slider configuration when an ID is provided.
         */
        if ( isset( $atts['id'] ) ) {

            $config = $this->get_saved_slider(
                $atts['id'],
                'product'
            );

            if ( false === $config ) {
                return '';
            }

            $atts = $config;

        }

        $orderby_was_set = isset( $atts['orderby'] );

        $atts = shortcode_atts(
            array(
                'source'                => 'latest',
                'limit'                 => 8,
                'category'              => '',
                'ids'                   => '',
                'exclude_ids'           => '',
                'orderby'               => 'date',
                'title'                 => '',
            ),
            $atts,
            'pcsw_product_slider'
        );

        $product_query = new Product_Query();
        $source  = sanitize_key( $atts['source'] );
        $orderby = sanitize_key( $atts['orderby'] );

        if (
            in_array( $source, array( 'ids', 'products', 'category' ), true ) &&
            ! $orderby_was_set
        ) {
            $orderby = '';
        }

        $products = $product_query->get_products(
            array(
                'source'        => $source,
                'limit'         => absint( $atts['limit'] ),
                'category'      => $atts['category'],
                'ids'           => $atts['ids'],
                'exclude_ids'   => $atts['exclude_ids'],
                'orderby'       => $orderby,
            )
        );

        if ( empty( $products ) ) {
            return '';
        }

        wp_enqueue_style(
            'pcsw-swiper',
            PCSW_URL . 'assets/swiper/swiper-bundle.min.css',
            array(),
            '14.0.0'
        );

        wp_enqueue_style(
            'pcsw-slider',
            PCSW_URL . 'public/css/pcsw-slider.css',
            array( 'pcsw-swiper' ),
            PCSW_VERSION
        );

        wp_enqueue_script(
            'pcsw-swiper',
            PCSW_URL . 'assets/swiper/swiper-bundle.min.js',
            array(),
            '14.0.0',
            true
        );

        wp_enqueue_script(
            'pcsw-slider',
            PCSW_URL . 'public/js/pcsw-slider.js',
            array( 
                'pcsw-swiper',
                'wc-add-to-cart',
            ),
            PCSW_VERSION,
            true
        );

        /*
        * Sanitize the optional slider title.
        */
        $title = sanitize_text_field( $atts['title'] );

        $slider_settings = array(
         
            // Slider behavior
            'navigation'        => true,
            
            // Product appearance
            'show_image'            => true,
            'show_title'            => true,
            'show_price'            => true,
            'show_rating'           => true,
            'show_sale_badge'       => true,
            'sale_badge_position'   => 'top-left',

            // Product card border
            'show_border'   => true,
            'border_color'  => '#dddddd',
            'border_width'  => 1,

            // Navigation colors
            'arrow_background_color'=> '#333333',
            'arrow_color'           => '#ffffff',
            
        );

        ob_start();

        include PCSW_PATH . 'templates/pcsw-product-slider.php';

        return ob_get_clean();
    }

    public function render_category_slider( $atts ) {

        /*
         * Load saved category slider configuration when an ID is provided.
         */
        if ( isset( $atts['id'] ) ) {

            $config = $this->get_saved_slider(
                $atts['id'],
                'category'
            );

            if ( false === $config ) {
                return '';
            }

            $atts = $config;

        }

        $atts = shortcode_atts(
            array(
                'source'            => 'all',
                'limit'             => 8,
                'parent'            => '',
                'categories'        => '',
                'exclude_categories'=> '',
                'hide_empty'        => 'true',
                'orderby'           => 'name',
                'title'             => '',
            ),
            $atts,
            'pcsw_category_slider'
        );

        $category_query = new Category_Query();

        $hide_empty = filter_var(
            $atts['hide_empty'],
            FILTER_VALIDATE_BOOLEAN
        );

        $source = sanitize_key( $atts['source'] );

        if ( ! in_array( $source, array( 'all', 'parent', 'specific' ), true ) ) {
            $source = 'all';
        }

        if ( 'specific' === $source && empty( $atts['categories'] ) ) {
            return '';
        }

        $categories = $category_query->get_categories(
            array(
                'limit'                 => absint( $atts['limit'] ),
                'parent'                => 'parent' === $source ? 0 : '',
                'categories'            => 'specific' === $source ? $atts['categories'] : array(),
                'exclude_categories' => in_array(
                    $source,
                    array( 'all', 'parent' ),
                    true
                ) ? $atts['exclude_categories'] : array(),
                'hide_empty'            => $hide_empty,
                'orderby'               => sanitize_key( $atts['orderby'] ),
            )
        );

        if ( empty( $categories ) || is_wp_error( $categories ) ) {
            return '';
        }

        wp_enqueue_style(
            'pcsw-swiper',
            PCSW_URL . 'assets/swiper/swiper-bundle.min.css',
            array(),
            '14.0.0'
        );

        wp_enqueue_style(
            'pcsw-slider',
            PCSW_URL . 'public/css/pcsw-slider.css',
            array( 'pcsw-swiper' ),
            PCSW_VERSION
        );

        wp_enqueue_script(
            'pcsw-swiper',
            PCSW_URL . 'assets/swiper/swiper-bundle.min.js',
            array(),
            '14.0.0',
            true
        );

        wp_enqueue_script(
            'pcsw-slider',
            PCSW_URL . 'public/js/pcsw-slider.js',
            array( 'pcsw-swiper' ),
            PCSW_VERSION,
            true
        );

        /*
         * Sanitize the optional slider title.
         */
        $title = sanitize_text_field( $atts['title'] );

        $slider_settings = array(

            // Slider Navigation
            'navigation'=> true,
            
            // Category Appearance
            'show_image' => true,
            'show_count' => false,
            'show_description' => false,

            // Category Card Border
            'show_border'  => true,
            'border_color' => '#dddddd',
            'border_width' => 1,

            // Navigation Colors
            'arrow_background_color' => '#333333',
            'arrow_color' => '#ffffff',
            
        );

        ob_start();

        include PCSW_PATH . 'templates/pcsw-category-slider.php';

        return ob_get_clean();
    }


    private function get_saved_slider( $slider_id, $expected_type ) {

        $slider_id = absint( $slider_id );

        if ( ! $slider_id ) {
            return false;
        }

        $slider = get_post( $slider_id );

        if (
            ! $slider ||
            'pcsw_slider' !== $slider->post_type ||
            'publish' !== $slider->post_status
        ) {
            return false;
        }

        $saved_type = get_post_meta(
            $slider_id,
            '_pcsw_slider_type',
            true
        );

        if ( $expected_type !== $saved_type ) {
            return false;
        }

        $config = get_post_meta(
            $slider_id,
            '_pcsw_slider_config',
            true
        );

        if ( ! is_array( $config ) || empty( $config ) ) {
            return false;
        }

        return $config;
    }

}