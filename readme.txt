=== Elementary Dynamic Image – Custom Field Image for FSE ===
Contributors: elementaryagency
Tags: block, custom-fields, dynamic-image, fse, post-meta
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Display high-resolution dynamic images from custom post meta fields in Full Site Editing (FSE) templates and Query Loops.

== Description ==

**IMPORTANT — Discontinued & Moved to Elementary Blocks:** Standalone development of **Elementary Dynamic Image** has ended. Active development continues in **[Elementary Blocks](https://wordpress.org/plugins/elementary-blocks/)** ([GitHub Repository](https://github.com/elementary-agency/elementary-blocks)).

To migrate without losing existing blocks, deactivate Elementary Dynamic Image first, then install and activate Elementary Blocks — your existing elementary/dynamic-image blocks are recognized automatically.

**Elementary Dynamic Image** is a lightweight, zero-dependency dynamic block designed for Full Site Editing (FSE) templates, Custom Post Types (CPTs), and Query Loops.

It enables site builders and agencies to create clean, fast product catalogs, portfolios, and structured directory pages using native post meta fields—without relying on heavy e-commerce or page-builder plugins.

= Key Features =

* **Independent & Lightweight:** Reads directly from standard post meta (`get_post_meta`). Works out of the box with native custom fields or any custom field manager.
* **Automatic Value Detection:** Resolves Attachment IDs, structured image arrays, or local Media Library URLs automatically.
* **Aspect Ratio & Fit Controls:** Choose from `Original (Auto)`, `1:1`, `4:5`, `3:4`, `4:3`, or `16:9` ratios with `Cover` or `Contain` image fitting.
* **Resolution & LCP Control:** Select image resolution (`Full`, `Large`, `Medium Large`, `Medium`) and toggle between `Lazy` loading for galleries or `Eager` (`fetchpriority="high"`) loading for hero visuals.
* **Block API v3 & Query Loop Ready:** Full support for the iframe Site Editor, Query Loop `postId` context, spacing, borders, border-radius, shadows, and wide/full alignments.
* **Silent Fallback:** Renders nothing if a custom field is empty, keeping multi-image grid templates clean when items have varying image counts.

= Source Code =

The unminified source code is publicly available on GitHub:
https://github.com/elementary-agency/elementary-dynamic-image

== Installation ==

1. Upload the `elementary-dynamic-image` folder to the `/wp-content/plugins/` directory, or install the plugin ZIP directly through the Plugins screen.
2. Activate **Elementary Dynamic Image – Custom Field Image for FSE** through the Plugins menu.
3. Open the Site Editor or block editor, add the **Elementary Dynamic Image** block, and enter your custom field meta key in the block settings sidebar.

== Frequently Asked Questions ==

= Does this plugin require a third-party custom fields plugin? =
No. It reads directly from native post meta, so it works with built-in custom fields as well as any custom meta box plugin that stores Media Library attachment IDs or local URLs.

= What happens if a post does not have an image in the specified meta key? =
The block outputs nothing on the front end, preventing empty boxes or broken image icons in your template layout.

= Does it work inside Query Loops? =
Yes. The block inherits `postId` context automatically, rendering the corresponding meta image for each item in a Query Loop.

== Changelog ==

= 1.0.1 =
* Discontinued standalone plugin: active development has moved to Elementary Blocks (https://wordpress.org/plugins/elementary-blocks/).
* Added migration guidance and Plugins screen notice directing users to Elementary Blocks (https://github.com/elementary-agency/elementary-blocks).

= 1.0.0 =
* Initial public release.

== Upgrade Notice ==

= 1.0.1 =
Standalone development has ended. Active development continues as Elementary Blocks (https://wordpress.org/plugins/elementary-blocks/).
