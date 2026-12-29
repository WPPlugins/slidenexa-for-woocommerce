(function () {
    'use strict';

    const sliders = document.querySelectorAll(
        '.pcsw-product-slider, .pcsw-category-slider'
    );

    sliders.forEach(function (slider) {

        const nextButton = slider.querySelector(
            '.swiper-button-next'
        );

        const prevButton = slider.querySelector(
            '.swiper-button-prev'
        );

        [nextButton, prevButton].forEach(function (button) {

            if (!button) {
                return;
            }

            button.addEventListener('click', function (event) {

                if (button.classList.contains(
                    'swiper-button-disabled'
                )) {
                    event.preventDefault();
                    event.stopPropagation();
                }

            });

        });

        const swiper = new Swiper(slider, {
            slidesPerView: 2,
            spaceBetween: 20,

            loop: false,

            watchOverflow: true,

            navigation: nextButton && prevButton
                ? {
                    nextEl: nextButton,
                    prevEl: prevButton,
                }
                : false,

            breakpoints: {
                768: {
                    slidesPerView: 3,
                },

                1024: {
                    slidesPerView: 4,
                },
            },
        });

        slider.style.visibility = 'visible';        

    });

    /*
     * AJAX add to cart for simple products.
     */
    const addToCartButtons = document.querySelectorAll(
        '.pcsw-add-to-cart'
    );

    addToCartButtons.forEach(function (button) {

        button.addEventListener('click', function (event) {

            event.preventDefault();
            event.stopPropagation();

            const productId = button.dataset.productId;

            if (!productId) {
                return;
            }

            /*
             * Prevent multiple clicks while the request is running.
             */
            if (button.classList.contains(
                'pcsw-add-to-cart--loading'
            )) {
                return;
            }

            /*
             * Store the original button text.
             */
            button.dataset.originalText = button.textContent;

            /*
             * Show loading state.
             */
            button.classList.add(
                'pcsw-add-to-cart--loading'
            );

            button.setAttribute(
                'aria-disabled',
                'true'
            );

            button.textContent = 'Adding…';

            const formData = new FormData();

            formData.append('product_id', productId);
            formData.append('quantity', '1');

            fetch(
                wc_add_to_cart_params.wc_ajax_url.replace(
                    '%%endpoint%%',
                    'add_to_cart'
                ),
                {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin',
                }
            )
                .then(function (response) {
                    return response.json();
                })
                .then(function (data) {

                    /*
                     * If WooCommerce requires another page,
                     * follow its product URL.
                     */
                    if (data.error && data.product_url) {
                        window.location.href = data.product_url;
                        return;
                    }

                    /*
                     * Update WooCommerce fragments.
                     */
                    if (data.fragments) {

                        Object.keys(data.fragments).forEach(
                            function (selector) {

                                const element = document.querySelector(
                                    selector
                                );

                                if (element) {
                                    element.outerHTML =
                                        data.fragments[selector];
                                }

                            }
                        );
                    }

                    /*
                     * Show success notification.
                     */
                    const successMessage = document.createElement(
                        'div'
                    );

                    successMessage.className =
                        'pcsw-add-to-cart-message';

                    successMessage.textContent =
                        'Product added to cart.';

                    document.body.appendChild(
                        successMessage
                    );

                    requestAnimationFrame(function () {

                        successMessage.classList.add(
                            'pcsw-add-to-cart-message--visible'
                        );

                    });

                    setTimeout(function () {

                        successMessage.classList.remove(
                            'pcsw-add-to-cart-message--visible'
                        );

                        setTimeout(function () {

                            successMessage.remove();

                        }, 300);

                    }, 3000);

                    /*
                     * Show "Added to Cart" state.
                     */
                    button.classList.remove(
                        'pcsw-add-to-cart--loading'
                    );

                    button.classList.add(
                        'pcsw-add-to-cart--added'
                    );

                    button.removeAttribute(
                        'aria-disabled'
                    );

                    button.textContent =
                        'Added to Cart';

                    /*
                     * Restore the original button state
                     * after 3 seconds.
                     */
                    setTimeout(function () {

                        button.textContent =
                            button.dataset.originalText;

                        button.classList.remove(
                            'pcsw-add-to-cart--added'
                        );

                    }, 3000);

                })
                .catch(function () {

                    /*
                     * Restore the button if the request fails.
                     */
                    button.classList.remove(
                        'pcsw-add-to-cart--loading'
                    );

                    button.classList.remove(
                        'pcsw-add-to-cart--added'
                    );

                    button.removeAttribute(
                        'aria-disabled'
                    );

                    button.textContent =
                        button.dataset.originalText;

                });

        });

    });

})();