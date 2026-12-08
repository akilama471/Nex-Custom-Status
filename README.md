# NexCustomStatus

A free, open-source, and lightweight WooCommerce plugin to add **Discontinued** and **Coming Soon** stock statuses with custom messages, catalog visibility controls, and optional Redis/Memcached object-cache optimization.

## Purpose

Instead of deleting discontinued products (which breaks SEO) or labeling upcoming items as generic "Out of Stock", **NexCustomStatus** provides a clean, bloat-free way to:
- Mark products as **Discontinued** or **Coming Soon** directly in WooCommerce's native stock status dropdown.
- Automatically block Add-to-Cart and purchasing for those statuses.
- Display global or per-product custom messages on single product pages.
- Optionally hide Discontinued products from catalog and search queries (using Redis/Memcached when available).

## Author & Contributors

- **Author:** H.G Akila Madhushanka
- **Author URI:** [https://github.com/akilama471](https://github.com/akilama471)
- **Portfolio:** [https://akilama471.github.io](https://akilama471.github.io)
- **Email:** developer.akila5@gmail.com
- **Contributors:** `akilama471`, `nextgenware`

> **Why this plugin was created:** To provide a free and open-source alternative with premium/pro-level features that anyone can use without paying for expensive pro plugins.

## Plugin File Structure

```text
nex-custom-status/
├── .gitignore
├── nex-custom-status.php                 # Main plugin bootstrap, header, HPOS compatibility
├── readme.txt                            # WordPress.org plugin readme
├── README.md                             # GitHub documentation
└── includes/
    ├── class-nexcs-stock-status.php      # Custom stock statuses, purchasable filter, catalog query & object cache
    └── class-nexcs-admin-settings.php    # Nextgenware menu, Settings & Developer tabs, Plugins page links
```

## License

GPL-3.0-or-later — see [https://www.gnu.org/licenses/gpl-3.0.html](https://www.gnu.org/licenses/gpl-3.0.html).
