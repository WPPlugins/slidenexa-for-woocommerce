
			document.addEventListener(
				'DOMContentLoaded',
				function() {

					// Slider

					const sliderTabs =
						document.querySelectorAll(
							'[data-slider-tab]'
						);

					const sliderType =
						document.getElementById(
							'pcsw-slider-type'
						);

					// Products

					const productSettings =
						document.getElementById(
							'pcsw-product-settings'
					);

					const productSource = document.getElementById(
						'pcsw-product-source'
					);

					const productLimitField =
						document.getElementById(
							'pcsw-product-limit-field'
						);

					const productOrderbyField =
						document.getElementById(
							'pcsw-product-orderby-field'
						);

					const categoryField = document.getElementById(
						'pcsw-product-category-field'
					);

					const idsField = document.getElementById(
						'pcsw-product-ids-field'
					);

					const excludeIdsField = document.getElementById(
						'pcsw-product-exclude-ids-field'
					);

					// Categories

					const categorySettings =
						document.getElementById(
							'pcsw-category-settings'
						);

					const categorySource =
						document.getElementById(
							'pcsw-category-source'
						);

					const categoryOrderbyField =
						document.getElementById(
							'pcsw-category-orderby-field'
						);

					const categoryLimitField =
						document.getElementById(
							'pcsw-category-limit-field'
						);

					const categorySpecificField =
						document.getElementById(
							'pcsw-category-specific-field'
						);

					const categoryExcludeField =
						document.getElementById(
							'pcsw-category-exclude-field'
						);

					function toggleVisibility( element, isVisible ) {

						element.classList.toggle(
							'pcsw-is-hidden',
							! isVisible
						);

					}

					// Slider

					function updateSliderType( selectedType ) {

						sliderType.value = selectedType;

						if ( 'category' === selectedType ) {

							toggleVisibility( productSettings, false );
							toggleVisibility( categorySettings, true );

						} else {

							toggleVisibility( productSettings, true );
							toggleVisibility( categorySettings, false );

						}

						sliderTabs.forEach(
							function( tab ) {

								const isActive =
									tab.dataset.sliderTab === selectedType;

								tab.classList.toggle(
									'nav-tab-active',
									isActive
								);

								tab.setAttribute(
									'aria-selected',
									isActive ? 'true' : 'false'
								);

							}
						);

						if ( 'category' === selectedType ) {

							updateCategoryFields();

						} else {

							updateProductFields();

						}
					}

					// Products

					function updateProductFields() {

						const value = productSource.value;

						toggleVisibility(
							categoryField,
							'category' === value
						);

						toggleVisibility(
							idsField,
							'ids' === value
						);

						toggleVisibility(
							excludeIdsField,
							'ids' !== value
						);

						toggleVisibility(
							productLimitField,
							'ids' !== value
						);

						toggleVisibility(
							productOrderbyField,
							! (
								'best_selling' === value ||
								'top_rated' === value ||
								'ids' === value
							)
						);
					}

					// Categories

					function updateCategoryFields() {

						const value = categorySource.value;

						toggleVisibility(
							categoryLimitField,
							'specific' !== value
						);

						toggleVisibility(
							categorySpecificField,
							'specific' === value
						);

						toggleVisibility(
							categoryExcludeField,
							'specific' !== value
						);

						toggleVisibility(
							categoryOrderbyField,
							'specific' !== value
						);

					}

					// Slider

					sliderTabs.forEach(
						function( tab ) {

							tab.addEventListener(
								'click',
								function() {

									updateSliderType(
										tab.dataset.sliderTab
									);

								}
							);

						}
					);

					// Products

					productSource.addEventListener(
						'change',
						updateProductFields
					);

					// Categories

					categorySource.addEventListener(
						'change',
						updateCategoryFields
					);

					// Slider
					updateSliderType( sliderType.value || 'product' );
					
				}
			);