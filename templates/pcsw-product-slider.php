<?php
/**
 * Product slider template.
 *
 * @package SlideNexa_For_WooCommerce
 */

defined( 'ABSPATH' ) || exit;
?>

<?php if ( ! empty( $title ) ) : ?>

    <h2 class="pcsw-product-slider__heading">
        <?php echo esc_html( $title ); ?>
    </h2>

<?php endif; ?>

<div
    class="pcsw-product-slider swiper"  
    style="
        visibility: hidden; 
        --pcsw-arrow-background-color: <?php 
            echo esc_attr( $slider_settings['arrow_background_color'] ); 
        ?>;
        --pcsw-arrow-color: <?php 
            echo esc_attr( $slider_settings['arrow_color'] ); 
        ?>;
    "

>

    <div class="pcsw-product-slider__items swiper-wrapper">

        <?php foreach ( $products as $pcsw_product ) : ?>

            <div class="pcsw-product-slider__item swiper-slide">

                <article
                    class="pcsw-product-card"
                    style="
                        border: <?php
                            echo ! empty( $slider_settings['show_border'] )
                                ? esc_attr( absint( $slider_settings['border_width'] ?? 1 ) ) . 'px solid ' .
                                    esc_attr( sanitize_hex_color( $slider_settings['border_color'] ?? '#dddddd' ) ?: '#dddddd' )
                                : 'none';
                        ?>;
                    "
                >

                    <a
                        href="<?php echo esc_url( $pcsw_product->get_permalink() ); ?>"
                        class="pcsw-product-card__link"
                    >

                        <?php if ( $slider_settings['show_image'] ) : ?>

                            <div class="pcsw-product-card__image">

                                <?php if ( $slider_settings['show_sale_badge'] && $pcsw_product->is_on_sale() ) : ?>

                                    <span 
                                    class="pcsw-product-card__sale-badge pcsw-product-card__sale-badge--<?php echo esc_attr( $slider_settings['sale_badge_position'] ); ?>"
                                    >
                                        <?php esc_html_e( 'Sale', 'slidenexa-for-woocommerce' ); ?>
                                    </span>

                                <?php endif; ?>

                                <?php echo wp_kses_post( $pcsw_product->get_image( 'woocommerce_thumbnail' ) ); ?>

                            </div>

                        <?php endif; ?>

                        <div class="pcsw-product-card__content">

                            <?php if ( ! empty( $slider_settings['show_title'] ) ) : ?>
                                <h3 class="pcsw-product-card__title">
                                    <?php echo esc_html( $pcsw_product->get_name() ); ?>
                                </h3>
                            <?php endif; ?>

                            <?php if ( $slider_settings['show_rating'] && $pcsw_product->get_rating_count() > 0 ) : ?>

                                <div class="pcsw-product-card__rating">

                                    <div class="woocommerce pcsw-product-card__star_rating">

                                        <?php
                                        $pcsw_average_rating = $pcsw_product->get_average_rating();
                                        $pcsw_rating_count   = $pcsw_product->get_rating_count();

                                        if ( $pcsw_average_rating > 0 ) {
                                            echo wp_kses_post(wc_get_rating_html( $pcsw_average_rating ));
                                        }
                                        ?>

                                    </div>

                                    <span class="pcsw-product-card__rating_average">
                                        <?php echo '(' . esc_html( $pcsw_rating_count ) . ')'; ?>
                                    </span>

                                </div>

                            <?php endif; ?>

                            <?php if ( $pcsw_product->get_price_html() ) : ?>

                                <?php if ( $slider_settings['show_price'] ) : ?>

                                    <div class="pcsw-product-card__price">
                                        <?php echo wp_kses_post( $pcsw_product->get_price_html() ); ?>
                                    </div>

                                <?php endif; ?>

                            <?php endif; ?>

                        </div>

                    </a>


                    <div class="pcsw-product-card__actions">

                        <?php if ( $pcsw_product->is_type( 'simple' ) ) : ?>

                            <?php if ( $pcsw_product->is_purchasable() && $pcsw_product->is_in_stock() ) : ?>

                                <a
                                    href="<?php echo esc_url( $pcsw_product->add_to_cart_url() ); ?>"
                                    class="pcsw-product-card__add-to-cart pcsw-add-to-cart"
                                    data-product-id="<?php echo esc_attr( $pcsw_product->get_id() ); ?>"
                                >
                                    <?php esc_html_e( 'Add to Cart', 'slidenexa-for-woocommerce' ); ?>
                                </a>

                            <?php else : ?>

                                <span class="pcsw-product-card__out-of-stock">
                                    <?php esc_html_e( 'Out of Stock', 'slidenexa-for-woocommerce' ); ?>
                                </span>

                            <?php endif; ?>


                        <?php elseif ( $pcsw_product->is_type( 'variable' ) ) : ?>

                            <?php if ( $pcsw_product->is_in_stock() ) : ?>

                                <a
                                    href="<?php echo esc_url( $pcsw_product->get_permalink() ); ?>"
                                    class="pcsw-product-card__add-to-cart"
                                >
                                    <?php esc_html_e( 'Select Options', 'slidenexa-for-woocommerce' ); ?>
                                </a>

                            <?php else : ?>

                                <span class="pcsw-product-card__out-of-stock">
                                    <?php esc_html_e( 'Out of Stock', 'slidenexa-for-woocommerce' ); ?>
                                </span>

                            <?php endif; ?>


                        <?php elseif ( $pcsw_product->is_type( 'grouped' ) ) : ?>

                            <?php if ( $pcsw_product->is_in_stock() ) : ?>

                                <a
                                    href="<?php echo esc_url( $pcsw_product->get_permalink() ); ?>"
                                    class="pcsw-product-card__add-to-cart"
                                >
                                    <?php esc_html_e( 'View Products', 'slidenexa-for-woocommerce' ); ?>
                                </a>

                            <?php else : ?>

                                <span class="pcsw-product-card__out-of-stock">
                                    <?php esc_html_e( 'Out of Stock', 'slidenexa-for-woocommerce' ); ?>
                                </span>

                            <?php endif; ?>


                        <?php elseif ( $pcsw_product->is_type( 'external' ) ) : ?>

                            <a
                                href="<?php echo esc_url( $pcsw_product->get_product_url() ); ?>"
                                class="pcsw-product-card__add-to-cart"
                                target="_blank"
                                rel="nofollow noopener"
                            >
                                <?php esc_html_e( 'Buy Product', 'slidenexa-for-woocommerce' ); ?>
                            </a>

                        <?php endif; ?>

                    </div>

                </article>

            </div>

        <?php endforeach; ?>

    </div>

    <?php if ( $slider_settings['navigation'] ) : ?>

        <div class="swiper-button-prev" aria-label="Previous slide"></div>
        <div class="swiper-button-next" aria-label="Next slide"></div>

    <?php endif; ?>

</div>