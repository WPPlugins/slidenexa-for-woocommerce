<?php
/**
 * Slider builder functionality.
 *
 * @package SlideNexa_For_WooCommerce
 */

namespace PCSW;

defined( 'ABSPATH' ) || exit;

/**
 * Slider Builder class.
 */
class Slider_Builder {

	/**
	 * Initialize builder hooks.
	 *
	 * @return void
	 */
	public function init() {

		add_action(
			'edit_form_after_title',
			array( $this, 'render_slider_builder' )
		);
	}

	/**
	 * Render the slider builder inside the native WordPress editor.
	 *
	 * @param WP_Post $post Current slider post.
	 * @return void
	 */
	public function render_slider_builder( $post ) {

		if ( 'pcsw_slider' !== $post->post_type ) {
			return;
		}

		// Get the saved slider type.
		$slider_type = get_post_meta(
			$post->ID,
			'_pcsw_slider_type',
			true
		);

		if ( ! in_array( $slider_type, array( 'product', 'category' ), true ) ) {
			$slider_type = 'product';
		}

		// Get the saved slider configuration.
		$config = get_post_meta(
			$post->ID,
			'_pcsw_slider_config',
			true
		);

		if ( ! is_array( $config ) ) {
			$config = array();
		}

		?>
		<input type="hidden" id="pcsw-slider-type" name="pcsw_slider_type" 
			value="<?php echo esc_attr( $slider_type ); ?>"/>

		<?php wp_nonce_field( 'pcsw_save_slider', 'pcsw_save_slider_nonce' ); ?>

		<div class="pcsw-slider-builder">

			<nav class="nav-tab-wrapper pcsw-tab-wrapper"
				role="tablist" 	
				aria-label="
					<?php
						esc_attr_e(
							'Slider Type',
							'slidenexa-for-woocommerce'
						);
					?>
				"
			>

				<button 
					type="button" 
					class="nav-tab <?php echo 'product' === $slider_type ? 'nav-tab-active' : ''; ?>" 
					role="tab" 
					aria-selected="<?php echo 'product' === $slider_type ? 'true' : 'false'; ?>" 
					aria-controls="pcsw-product-settings"
					data-slider-tab="product"
				>
				
					<span class="dashicons dashicons-products" aria-hidden="true"></span>
						
					<?php
					esc_html_e(
						'Product Slider',
						'slidenexa-for-woocommerce'
					);
					?>
				</button>

				<button 
					type="button" 
					class="nav-tab <?php echo 'category' === $slider_type ? 'nav-tab-active' : ''; ?>" 
					role="tab" 
					aria-selected="<?php echo 'category' === $slider_type ? 'true' : 'false'; ?>"
					aria-controls="pcsw-category-settings" 
					data-slider-tab="category"
				>
					<span class="dashicons dashicons-category" aria-hidden="true"></span>

					<?php
						esc_html_e(
							'Category Slider',
							'slidenexa-for-woocommerce'
						);
					?>
				</button>

			</nav>

			<div id="pcsw-tab-content">
				
				<!-- PRODUCT SETTINGS -->

				<div 
					id="pcsw-product-settings" 
					role="tabpanel" 
					class="<?php echo 'product' !== $slider_type ? 'pcsw-is-hidden' : ''; ?>"
				>
					<div class="pcsw-section-heading">

						<span class="pcsw-section-heading-icon dashicons dashicons-products" aria-hidden="true"></span>

						<div class="pcsw-section-heading-content">

							<h2>
								<?php
								esc_html_e(
									'Product Slider Settings',
									'slidenexa-for-woocommerce'
								);
								?>
							</h2>

							<p>
								<?php
								esc_html_e(
									'Configure the product-specific settings for this slider.',
									'slidenexa-for-woocommerce'
								);
								?>
							</p>

						</div>

					</div>

					<div class="pcsw-settings-grid pcsw-product-settings-grid">

						<!-- PRODUCT SELECTION -->
						<div class="pcsw-settings-panel">
							
							<div class="pcsw-section-sub-heading">

								<span 
									class="pcsw-section-sub-heading-icon dashicons dashicons-search"  aria-hidden="true">
								</span>

								<div class="pcsw-section-sub-heading-content">

									<h3>
										<?php
										esc_html_e(
											'Product Selection',
											'slidenexa-for-woocommerce'
										);
										?>
									</h3>

									<p>
										<?php
										esc_html_e(
											'Select and filter the products shown in this slider.',
											'slidenexa-for-woocommerce'
										);
										?>
									</p>
								</div>
							</div>

							<table class="form-table pcsw-table" role="presentation">

								<tr class="pcsw-product-selection">
									<th scope="row">
										<label for="pcsw-product-source">
											<?php
												esc_html_e(
													'Product Source',
													'slidenexa-for-woocommerce'
												);
											?>
										</label>
									</th>

									<td>

										<select id="pcsw-product-source" name="pcsw_product_source"
										>
											<option value="latest"
												<?php
													selected(
														$config['source'] ?? 'latest',
														'latest'
													);
												?>
											>
												<?php
													esc_html_e(
														'Latest',
														'slidenexa-for-woocommerce'
													);
												?>
											</option>

											<option value="featured"
												<?php
													selected(
														$config['source'] ?? 'latest',
														'featured'
													);
												?>
											>
												<?php
													esc_html_e(
														'Featured',
														'slidenexa-for-woocommerce'
													);
												?>
											</option>

											<option value="sale"
												<?php
													selected(
														$config['source'] ?? 'latest',
														'sale'
													);
												?>
											>
												<?php
													esc_html_e(
														'Sale',
														'slidenexa-for-woocommerce'
													);
												?>
											</option>

											<option value="best_selling"
												<?php
													selected(
														$config['source'] ?? 'latest',
														'best_selling'
													);
												?>
											>
												<?php
													esc_html_e(
														'Best Selling',
														'slidenexa-for-woocommerce'
													);
												?>
											</option>

											<option value="top_rated"
												<?php
													selected(
														$config['source'] ?? 'latest',
														'top_rated'
													);
												?>
											>
												<?php
													esc_html_e(
														'Top Rated',
														'slidenexa-for-woocommerce'
													);
												?>
											</option>

											<option value="category"
												<?php
													selected(
														$config['source'] ?? 'latest',
														'category'
													);
												?>
											>
												<?php
													esc_html_e(
														'Products from Category',
														'slidenexa-for-woocommerce'
													);
												?>
											</option>

											<option value="ids"
												<?php
													selected(
														$config['source'] ?? 'latest',
														'ids'
													);
												?>
											>
												<?php
													esc_html_e(
														'Specific Products',
														'slidenexa-for-woocommerce'
													);
												?>
											</option>
										</select>

									</td>
								</tr>

								<tr id="pcsw-product-orderby-field" class="pcsw-product-selection">
									<th scope="row">
										<label for="pcsw-product-orderby">
											<?php
												esc_html_e(
													'Order By',
													'slidenexa-for-woocommerce'
												);
											?>
											
										</label>
									</th>
									<td>
										<select
											id="pcsw-product-orderby"
											name="pcsw_product_orderby"
										>
											<option value="date"
												<?php
													selected(
														$config['orderby'] ?? 'date',
														'date'
													);
												?>
											>	
												<?php
													esc_html_e(
														'Date (Newest First)',
														'slidenexa-for-woocommerce'
													);
												?>
											</option>
											
											<option value="date_asc"
												<?php
													selected(
														$config['orderby'] ?? 'date',
														'date_asc'
													);
												?>
											>
												<?php
													esc_html_e(
														'Date (Oldest First)',
														'slidenexa-for-woocommerce'
													);
												?>
											</option>
											
											<option value="title"
												<?php
													selected(
														$config['orderby'] ?? 'date',
														'title'
													);
												?>
											>
												<?php
													esc_html_e(
														'Name (A–Z)',
														'slidenexa-for-woocommerce'
													);
												?>
											</option>

											<option value="title_desc"
												<?php
													selected(
														$config['orderby'] ?? 'date',
														'title_desc'
													);
												?>
											>
												<?php
													esc_html_e(
														'Name (Z–A)',
														'slidenexa-for-woocommerce'
													);
												?>
											</option>
											
											<option value="price"
												<?php
													selected(
														$config['orderby'] ?? 'date',
														'price'
													);
												?>
											>
												<?php
													esc_html_e(
														'Price (Low to High)',
														'slidenexa-for-woocommerce'
													);
												?>
											</option>
											
											<option value="price_desc"
												<?php
													selected(
														$config['orderby'] ?? 'date',
														'price_desc'
													);
												?>
											>
												<?php
													esc_html_e(
														'Price (High to Low)',
														'slidenexa-for-woocommerce'
													);
												?>
											</option>
											
											<option value="random"
												<?php
													selected(
														$config['orderby'] ?? 'date',
														'random'
													);
												?>
											>
												<?php
													esc_html_e(
														'Random',
														'slidenexa-for-woocommerce'
													);
												?>
											</option>
										</select>
									</td>
								</tr>

								<tr id="pcsw-product-limit-field" class="pcsw-product-selection">

									<th scope="row">
										<label for="pcsw-product-limit">
											<?php
											esc_html_e(
												'Number of Products',
												'slidenexa-for-woocommerce'
											);
											?>
										</label>
									</th>

									<td>

										<input
											type="number"
											id="pcsw-product-limit"
											name="pcsw_product_limit"
											value="<?php echo esc_attr( $config['limit'] ?? 8 ); ?>"
											min="1"
											max="50"
											step="1"
											class="small-text"
										/>

									</td>

								</tr>

								<tr
									id="pcsw-product-category-field"
									class="pcsw-product-selection pcsw-is-hidden"
								>

									<th scope="row">
										<label for="pcsw-product-category">
											<?php
											esc_html_e(
												'Category',
												'slidenexa-for-woocommerce'
											);
											?>
										</label>
									</th>

									<td>

										<select
											id="pcsw-product-category"
											name="pcsw_product_category[]"
											class="wc-enhanced-select"
											multiple="multiple"
											style="width: 100%;"
											data-placeholder="<?php esc_attr_e( 'Search categories...', 'slidenexa-for-woocommerce' ); ?>"
											data-allow_clear="true"
										>

											<?php
											$categories = get_terms(
												array(
													'taxonomy'   => 'product_cat',
													'hide_empty' => false,
												)
											);

											if ( ! is_wp_error( $categories ) ) {

												$selected_categories = isset(
													$config['category']
												) &&
													is_array( $config['category'] )
													? array_map(
														'absint',
														$config['category']
													)
														: array();

												foreach ( $categories as $category ) {
													?>
													<option 
												value="<?php echo esc_attr( $category->term_id ); ?>"
														<?php
															selected(
																in_array(
																	$category->term_id,
																	$selected_categories,
																	true
																)
															);
														?>
													>
														<?php echo esc_html( $category->name ); ?>
													</option>
													<?php
												}
											}
											?>
										</select>										

									</td>

								</tr>

								<tr
									id="pcsw-product-ids-field"
									class="pcsw-product-selection pcsw-is-hidden"
								>

									<th scope="row">
										<label for="pcsw-product-ids">
											<?php
											esc_html_e(
												'Specific Products',
												'slidenexa-for-woocommerce'
											);
											?>
										</label>
									</th>

									<td>

										<?php
											$selected_product_ids =
												isset( $config['ids'] ) &&
												is_array( $config['ids'] )
												? array_map(
													'absint',
													$config['ids']
												)
												: array();
										?>

										<select
											id="pcsw-product-ids"
											name="pcsw_product_ids[]"
											class="wc-product-search"
											multiple="multiple"
											style="width:100%;"
											data-placeholder="<?php esc_attr_e( 'Search products...', 'slidenexa-for-woocommerce' ); ?>"
											data-action="woocommerce_json_search_products"
											data-allow_clear="true"
										>

										<?php
										foreach ( $selected_product_ids as $product_id ) {
											$product = wc_get_product( $product_id );
											if ( ! $product ) {
												continue;
											}
											?>
												<option
													value="
														<?php
															echo esc_attr( $product_id );
														?>
													"
													selected="selected"
												>
													<?php
														echo esc_html( $product->get_name() );
													?>
												</option>
											<?php
										}
										?>

										</select>

									</td>

								</tr>

								<tr
									id="pcsw-product-exclude-ids-field"
									class="pcsw-product-selection"	
								>

									<th scope="row">
										<label for="pcsw-product-exclude-ids">
											<?php
											esc_html_e(
												'Exclude Products',
												'slidenexa-for-woocommerce'
											);
											?>
										</label>
									</th>

									<td>

										<?php
											$exclude_ids =
												isset( $config['exclude_ids'] ) &&
												is_array( $config['exclude_ids'] )
												? array_map( 'absint', $config['exclude_ids'] )
												: array();
										?>

										<select
											id="pcsw-product-exclude-ids"
											name="pcsw_product_exclude_ids[]"
											class="wc-product-search"
											multiple="multiple"
											style="width:100%;"
											data-placeholder="<?php esc_attr_e( 'Search products...', 'slidenexa-for-woocommerce' ); ?>"
											data-action="woocommerce_json_search_products"
											data-allow_clear="true"
										>

											<?php
											foreach ( $exclude_ids as $product_id ) {
												$product = wc_get_product( $product_id );

												if ( ! $product ) {
													continue;
												}

												?>
												<option
													value="
													<?php
														echo esc_attr( $product_id );
													?>
													"
													selected="selected"
												>
													<?php
														echo esc_html( $product->get_name() );
													?>
												</option>
												<?php
											}
											?>

										</select>

									</td>

								</tr>

							</table>
						</div>
						
					</div>
				</div>

				<!-- CATEGORY SETTINGS -->

				<div 
					id="pcsw-category-settings" 
					role="tabpanel" 
					class="<?php echo 'category' !== $slider_type ? 'pcsw-is-hidden' : ''; ?>"
				>
					
					<div class="pcsw-section-heading">

						<span class="pcsw-section-heading-icon dashicons dashicons-category" aria-hidden="true"></span>

						<div class="pcsw-section-heading-content">

							<h2>
								<?php esc_html_e( 'Category Slider Settings', 'slidenexa-for-woocommerce' ); ?>
							</h2>

							<p>
								<?php
								esc_html_e(
									'Configure the category-specific settings for this slider.',
									'slidenexa-for-woocommerce'
								);
								?>
							</p>
						</div>
					</div>

					<div class="pcsw-settings-grid pcsw-category-settings-grid">

						<!-- CATEGORY SELECTION -->
						<div class="pcsw-settings-panel">

							<div class="pcsw-section-sub-heading">

								<span 
								class="pcsw-section-sub-heading-icon dashicons dashicons-search"  aria-hidden="true"></span>

								<div class="pcsw-section-sub-heading-content">

									<h3>
										<?php
										esc_html_e(
											'Category Selection',
											'slidenexa-for-woocommerce'
										);
										?>
									</h3>
									<p>
										<?php
										esc_html_e(
											'Select the category shown in this slider.',
											'slidenexa-for-woocommerce'
										);
										?>
									</p>
								</div>
							</div>

							<table class="form-table pcsw-table" role="presentation">

								<tr class="pcsw-category-selection">
									<th scope="row">
										<label for="pcsw-category-source">
											<?php esc_html_e( 'Category Source', 'slidenexa-for-woocommerce' ); ?>
										</label>
									</th>

									<td>
										<select
											id="pcsw-category-source"
											name="pcsw_category_source"
										>
											<option value="all"
												<?php
													selected(
														$config['source'] ?? 'all',
														'all'
													);
												?>
											>
												<?php
													esc_html_e(
														'All',
														'slidenexa-for-woocommerce'
													);
												?>
											</option>

											<option value="parent"
												<?php
													selected(
														$config['source'] ?? 'all',
														'parent'
													);
												?>
											>
												<?php
													esc_html_e(
														'Main/Parent Categories',
														'slidenexa-for-woocommerce'
													);
												?>
											</option>

											<option value="specific"
												<?php
													selected(
														$config['source'] ?? 'all',
														'specific'
													);
												?>
											>
												<?php
													esc_html_e(
														'Specific Categories',
														'slidenexa-for-woocommerce'
													);
												?>
											</option>
										</select>
										
									</td>
								</tr>

								<tr 
									id="pcsw-category-orderby-field"
									class="pcsw-category-selection"

								>
									<th scope="row">
										<label for="pcsw-category-orderby">
											<?php
												esc_html_e(
													'Order By',
													'slidenexa-for-woocommerce'
												);
											?>
										</label>
									</th>
									<td>
										<select
											id="pcsw-category-orderby"
											name="pcsw_category_orderby"
										>
											<option value="name"
												<?php
													selected(
														$config['orderby'] ?? 'name',
														'name'
													);
												?>
											>
												<?php
													esc_html_e(
														'Name (A-Z)',
														'slidenexa-for-woocommerce'
													);
												?>
											</option>
											<option value="name_desc"
												<?php
													selected(
														$config['orderby'] ?? 'name',
														'name_desc'
													);
												?>
											>
												<?php
													esc_html_e(
														'Name (Z-A)',
														'slidenexa-for-woocommerce'
													);
												?>
											</option>
											<option value="count"
												<?php
													selected( $config['orderby'] ?? 'name', 'count' );
												?>
											>
												<?php
													esc_html_e(
														'Product Count (High to Low)',
														'slidenexa-for-woocommerce'
													);
												?>
											</option>
											<option value="count_asc"
												<?php
													selected(
														$config['orderby'] ?? 'name',
														'count_asc'
													);
												?>
											>
											<?php
												esc_html_e(
													'Product Count (Low to High)',
													'slidenexa-for-woocommerce'
												);
											?>
											</option>
											<option value="id"
												<?php
													selected( $config['orderby'] ?? 'name', 'id' );
												?>
											>
											<?php
												esc_html_e(
													'Category ID',
													'slidenexa-for-woocommerce'
												);
											?>
											</option>
											<option value="random"
												<?php
													selected( $config['orderby'] ?? 'name', 'random' );
												?>
											>
												<?php
													esc_html_e(
														'Random',
														'slidenexa-for-woocommerce'
													);
												?>
											</option>
										</select>

									</td>
								</tr>

								<tr 
									id="pcsw-category-limit-field"
									class="pcsw-category-selection"
								>
									<th scope="row">
										<label for="pcsw-category-limit">
											<?php esc_html_e( 'Number of Categories', 'slidenexa-for-woocommerce' ); ?>
										</label>
									</th>

									<td>
										<input
											type="number"
											id="pcsw-category-limit"
											name="pcsw_category_limit"
											value="<?php echo esc_attr( $config['limit'] ?? 8 ); ?>"
											min="1"
											max="50"
											class="small-text"
										/>
									</td>
								</tr>

								<tr 
									id="pcsw-category-specific-field"
									class="pcsw-category-selection pcsw-is-hidden"
								>
									<th scope="row">
										<label for="pcsw-category-specific">
											<?php esc_html_e( 'Specific Categories', 'slidenexa-for-woocommerce' ); ?>
										</label>
									</th>

									<td>

										<?php
											$included_categories =
											isset( $config['categories'] )
											? $this->sanitize_id_array( $config['categories'] )
											: array();
										?>

										<select
											id="pcsw-category-specific"
											name="pcsw_category_specific[]"
											class="wc-enhanced-select"
											multiple="multiple"
											style="width:100%;"
											data-placeholder="<?php esc_attr_e( 'Search categories...', 'slidenexa-for-woocommerce' ); ?>"
											data-allow_clear="true"
										>
											<?php
											$categories = get_terms(
												array(
													'taxonomy'   => 'product_cat',
													'hide_empty' => false,
												)
											);

											if ( ! is_wp_error( $categories ) ) {

												foreach ( $categories as $category ) {
													?>
													<option value="<?php echo esc_attr( $category->term_id ); ?>"

														<?php
															selected(
																in_array(
																	(int) $category->term_id,
																	$included_categories,
																	true
																)
															);
														?>
														>
														<?php echo esc_html( $category->name ); ?>
													</option>
													<?php
												}
											}
											?>
										</select>
										
									</td>
								</tr>

								<tr
									id="pcsw-category-exclude-field"
									class="pcsw-category-selection"
								>

									<th scope="row">
										<label for="pcsw-category-exclude">
											<?php
											esc_html_e(
												'Exclude Categories',
												'slidenexa-for-woocommerce'
											);
											?>
										</label>
									</th>

									<td>

										<?php
											$excluded_categories =
											isset( $config['exclude_categories'] )
											? $this->sanitize_id_array( $config['exclude_categories'] )
											: array();
										?>

										<select
											id="pcsw-category-exclude"
											name="pcsw_category_exclude[]"
											class="wc-enhanced-select"
											multiple="multiple"
											style="width:100%;"
											data-placeholder="<?php esc_attr_e( 'Search categories...', 'slidenexa-for-woocommerce' ); ?>"
											data-allow_clear="true"
										>
											<?php
											$categories = get_terms(
												array(
													'taxonomy'   => 'product_cat',
													'hide_empty' => false,
												)
											);

											if ( ! is_wp_error( $categories ) ) {

												foreach ( $categories as $category ) {
													?>
													<option 
														value="
																<?php
																echo esc_attr( $category->term_id );
																?>
															"

														<?php
															selected(
																in_array(
																	(int) $category->term_id,
																	$excluded_categories,
																	true
																)
															);
														?>
														>
														<?php echo esc_html( $category->name ); ?>
													</option>
													<?php
												}
											}
											?>
										</select>

									</td>

								</tr>

							</table>

							<div class="pcsw-section-sub-heading pcsw-section-sub-heading-category-filtering">

								<span 
								class="pcsw-section-sub-heading-icon dashicons dashicons-filter" aria-hidden="true"></span>

								<div class="pcsw-section-sub-heading-content">

									<h3>
										<?php
										esc_html_e(
											'Category Filtering',
											'slidenexa-for-woocommerce'
										);
										?>
									</h3>

									<p>
										<?php
											esc_html_e(
												'Filter the category shown in this slider.',
												'slidenexa-for-woocommerce'
											);
										?>
									</p>
								</div>

							</div>

							<table class="form-table pcsw-table" role="presentation">

								<tr class="pcsw-category-filtering">
									<th scope="row">
										<?php
											esc_html_e( 'Hide Empty Categories', 'slidenexa-for-woocommerce' );
										?>
									</th>

									<td>
										<label for="pcsw-category-hide-empty">
											<input
												type="checkbox"
												id="pcsw-category-hide-empty"
												name="pcsw_category_hide_empty"
												value="1"
												<?php
													checked( $config['hide_empty'] ?? true );
												?>
											/>
											
										</label>
									</td>
								</tr>

							</table>

						</div>

						
					</div>

				</div>

			</div>

		</div>

	
		<?php
	}

	/**
	 * Sanitize an array of IDs.
	 *
	 * @param mixed $ids IDs to sanitize.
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
