=== SlideNexa for WooCommerce ===
Contributors: Horendra
Tags: woocommerce, product slider, category slider, carousel, ecommerce
Requires at least: 6.0
Requires PHP: 7.4
Tested up to: 7.2
Stable tag: 0.1.0
Text Domain: slidenexa-for-woocommerce
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Display WooCommerce products and product categories in responsive sliders.

== Description ==

SlideNexa for WooCommerce allows you to display WooCommerce products and product categories in responsive sliders using simple shortcodes.

The plugin provides separate shortcodes for product and category sliders, with options for product sources, category selection, filtering, ordering, and slider headings. Both sliders include a responsive layout and navigation controls.

Product sliders also provide product-type-specific actions and AJAX add-to-cart support for eligible simple products.

The responsive layout displays 2 slides on mobile, 3 slides at tablet widths, and 4 slides at desktop widths. The tablet breakpoint starts at 768px and the desktop breakpoint starts at 1024px.

== Requirements ==

* WordPress 6.0 or later
* PHP 7.4 or later
* WooCommerce

== Installation ==

1. Install and activate WooCommerce.
2. Upload the plugin to the `/wp-content/plugins/` directory.
3. Activate the plugin through the 'Plugins' menu in WordPress.
4. Add one of the plugin shortcodes to a page, post, or supported widget/block area.

== Product Slider ==

Use the following shortcode to display WooCommerce products:

[pcsw_product_slider]

=== Product Sources ===

The `source` attribute controls which products are displayed.

Supported sources:

* latest - Display the latest published products.
* featured - Display featured products.
* sale - Display products currently on sale.
* ids - Display specific products using product IDs.
* products - Alias for `ids`; also displays specific products using product IDs.
* category - Display products from one or more product categories, including their child categories.
* best_selling - Display products ordered by total sales.
* top_rated - Display products ordered by average rating.

Example:

[pcsw_product_slider source="featured" limit="8"]

Example:

[pcsw_product_slider source="sale" limit="8"]

=== Product Selection ===

Use `ids` with the `ids` attribute to select specific products.

[pcsw_product_slider source="ids" ids="12,15,20"]

The `products` source can also be used with product IDs:

[pcsw_product_slider source="products" ids="12,15,20"]

Use `exclude_ids` to exclude specific product IDs.

[pcsw_product_slider source="latest" limit="8" exclude_ids="12,15"]

Product IDs can also be excluded from sale and other supported product queries.

=== Product Categories ===

Use the `category` attribute with the `category` source to display products from one or more product categories using their category IDs.

[pcsw_product_slider source="category" category="12"]

Multiple category IDs can be provided:

[pcsw_product_slider source="category" category="12,15,20"]

Child categories of the selected categories are also included.

=== Product Ordering ===

The `orderby` attribute supports the following values:

* date - Newest products first.
* date_asc - Oldest products first.
* title - Product title in ascending order.
* title_desc - Product title in descending order.
* price - Lowest price first.
* price_desc - Highest price first.
* random - Random order.
* post__in - Preserve the supplied product ID order.
* menu_order_title - Product menu order followed by title.

For best_selling, products are ordered by total sales.

For top_rated, products are ordered by average rating.

Example:

[pcsw_product_slider source="latest" orderby="price" limit="8"]

For `ids`, `products`, and `category` sources, if `orderby` is omitted, the slider uses menu order followed by title.

=== Product Actions ===

The product slider provides different actions based on the WooCommerce product type.

* Simple products - Add to Cart when purchasable and in stock.
* Variable products - Select Options.
* Grouped products - View Products.
* External products - Buy Product.

Simple products use AJAX add-to-cart functionality. The button displays loading and added-to-cart states, and a success notification is displayed after the product is added.

== Product Slider Attributes ==

| Attribute     | Default  | Description                                                |
| ------------- | -------- | ---------------------------------------------------------- |
| `source`      | `latest` | Product source.                                            |
| `limit`       | `8`      | Maximum number of products.                                |
| `category`    | empty    | Product category id(s), used with the `category` source. |
| `ids`         | empty    | Product ID(s), used with the `ids` or `products` source.   |
| `exclude_ids` | empty    | Product ID(s) to exclude.                                  |
| `orderby`     | `date`   | Product ordering method.                                   |
| `title`       | empty    | Optional slider heading.                                   |

=== Product Slider Example ===

[pcsw_product_slider source="featured" limit="8"]

== Category Slider ==

Use the following shortcode to display WooCommerce product categories:

[pcsw_category_slider]

=== Category Selection ===

The `source` attribute controls which categories are displayed.

Supported sources:

* all - Display all product categories.
* parent - Display top-level product categories.
* specific - Display selected product categories using category IDs.

Use `categories` with the `specific` source to select categories by ID.

[pcsw_category_slider source="specific" categories="52,37,41"]

Use `exclude_categories` to exclude specific category IDs.

[pcsw_category_slider exclude_categories="12,15"]

=== Empty Categories ===

The `hide_empty` attribute controls whether categories without products are displayed.

Hide empty categories:

[pcsw_category_slider hide_empty="true"]

Show empty categories:

[pcsw_category_slider hide_empty="false"]

=== Category Ordering ===

The `orderby` attribute supports:

* name - Category name in ascending order.
* name_desc - Category name in descending order.
* count - Categories ordered by product count, highest first.
* count_asc - Categories ordered by product count, lowest first.
* id - Category ID in ascending order.
* random - Random order.

Example:

[pcsw_category_slider orderby="count" limit="8"]

== Category Slider Attributes ==

| Attribute            | Default | Description                                      |
| -------------------- | ------- | ------------------------------------------------ |
| `source`             | `all`   | Category source: `all`, `parent`, or `specific`. |
| `limit`              | `8`     | Maximum number of categories.                    |
| `categories`         | empty   | Category ID(s) to include with `specific`.       |
| `exclude_categories` | empty   | Category ID(s) to exclude.                       |
| `hide_empty`         | `true`  | Whether to display categories without products.  |
| `orderby`            | `name`  | Category ordering method.                        |
| `title`              | empty   | Optional slider heading.                         |

=== Category Slider Example ===

[pcsw_category_slider
    source="all"
    limit="8"
    hide_empty="true"
    orderby="name"
]

== Changelog ==

= 0.1.0 =

* Initial plugin release.
* Added responsive WooCommerce product slider.
* Added responsive WooCommerce product category slider.
* Added product source selection.
* Added product category filtering.
* Added product and category ordering options.
* Added product and category exclusion options.
* Added responsive slider layout with fixed slide settings.
* Added previous and next navigation controls.
* Added product-type-specific actions.
* Added AJAX add-to-cart support for eligible simple products.