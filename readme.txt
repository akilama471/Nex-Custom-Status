=== NexCustomStatus ===
Contributors: akilama471, nextgenware
Tags: woocommerce, stock status, discontinued, coming soon, inventory
Requires at least: 6.0
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPL-3.0-or-later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Lightweight WooCommerce plugin to add Discontinued and Coming Soon stock statuses with custom messages and catalog visibility controls.

== Description ==

**NexCustomStatus** is a free, open-source, and lightweight WooCommerce plugin designed to give store owners pro-level custom stock status management without bloat or paid subscriptions.

**Purpose:**
Instead of deleting discontinued products (which hurts SEO) or marking upcoming products as regular "Out of Stock", NexCustomStatus lets you clearly label products as **Discontinued** or **Coming Soon**, disable purchasing/Add-to-Cart automatically, and display helpful custom messages to your customers.

**Key Features:**
* Adds **Discontinued** and **Coming Soon** to WooCommerce native stock statuses.
* Automatically disables Add to Cart and purchasing for Discontinued and Coming Soon products.
* Global custom messages (in **Nextgenware → NexCustomStatus**) and per-product custom message overrides.
* Optional setting to hide Discontinued products from shop catalog and search results.
* Conditional Redis/Memcached external object-cache optimization (`wp_using_ext_object_cache()`).
* WooCommerce HPOS (`custom_order_tables`) compatible.

**Author & Developer:**
* Developer: H.G Akila Madhushanka
* Portfolio: https://akilama471.github.io
* GitHub: https://github.com/akilama471
* Email: developer.akila5@gmail.com

== Installation ==

1. Upload the `nex-custom-status` folder to `/wp-content/plugins/`.
2. Activate **NexCustomStatus** through the **Plugins** menu in WordPress.
3. Configure global messages and catalog visibility under **Nextgenware → NexCustomStatus**.

== Changelog ==

= 1.0.0 =
* Initial release with Discontinued and Coming Soon stock statuses, Nextgenware admin dashboard, Developer tab, and optional external object-cache optimization.
