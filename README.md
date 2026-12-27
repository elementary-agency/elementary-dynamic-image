> [!IMPORTANT]
> **Obsolete — Continued as Elementary Blocks:** Standalone development of **Elementary Dynamic Image** has ended. Active development continues in **[Elementary Blocks](https://wordpress.org/plugins/elementary-blocks/)**.
> - **WordPress.org:** https://wordpress.org/plugins/elementary-blocks/
> - **GitHub:** https://github.com/elementary-agency/elementary-blocks (`https://github.com/elementary-agency/elementary-blocks.git`)

# Elementary Dynamic Image

Dynamic custom field image block for Full Site Editing (FSE) with aspect ratio, resolution, and Query Loop support.

Built with a zero-dependency architecture for block themes, **Elementary Dynamic Image** renders high-resolution images directly from native post meta fields—ideal for lightweight product catalogs, portfolios, and Custom Post Type (CPT) templates without heavy e-commerce overhead.

## Key Features

- **Zero Third-Party Dependency:** Reads directly from native post meta (`post_meta`). Works seamlessly with native custom fields or any custom field management tool without lock-in.
- **Smart Source Resolution:** Automatically resolves Media Library Attachment IDs, image arrays, or local attachment URLs.
- **Catalog-Ready Framing:** Built-in aspect ratio presets (`Original`, `1:1`, `4:5`, `3:4`, `4:3`, `16:9`) paired with `Cover` and `Contain` fit controls.
- **Full Site Editing & Query Loop Native:** Built on Block API v3 (`block.json`) with `postId` and `postType` context support, plus native spacing, border, radius, alignment, and shadow controls.
- **Performance & SEO Optimized:** Outputs clean responsive markup (`srcset`, `sizes`, `width`, `height`, and Media Library `alt` attributes) with configurable `Lazy` or `Eager` (`fetchpriority="high"`) loading.
- **Clean Empty State:** Silently outputs nothing on the front end when a meta field is empty—preventing broken placeholders in variable-length product galleries.

## Usage

1. Create a custom field on your post or Custom Post Type storing a Media Library image (Attachment ID or local URL).
2. Open the **Site Editor** template (e.g., *Single Product* or a *Query Loop* card) and insert the **Elementary Dynamic Image** block from the **Elementary** category.
3. Enter your **Custom Field Key (Meta Key)** in the sidebar (e.g., `gallery_img_1`) and select your preferred aspect ratio, fit mode, resolution, and loading priority.

## Directory Structure

```text
elementary-dynamic-image/
├── blocks/
│   └── dynamic-image/
│       ├── block.json
│       ├── editor.asset.php
│       ├── editor.css
│       ├── editor.js
│       └── style.css
├── elementary-dynamic-image.php
├── readme.txt
├── README.md
└── LICENSE