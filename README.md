# API-commerce
Boostore.pro — Management Scripts
==================================
# Boostore.pro AI Manager v2 — API Import / Export Web Interface

These PHP scripts provide a web interface and a unified workflow for importing (**downloading**) and exporting (**uploading**) data from a **Boostore.pro** site through the **Commerce API**. They can be placed in any folder name on a PHP 7.4+ server with cURL (OpenServer, XAMPP, Apache, Nginx + PHP-FPM, etc.).

The web interface is the control center at `index.php` in the script folder. All paths below are relative to that folder (it may be named anything).

## Available Sections

| Section | Web interface route | API resource | What can be read and written |
|---|---|---|---|
| Blog articles | `system/blog.php` | `/blog/articles` | Articles, multilingual versions, categories, tags, HTML content, meta tags, status, dates, images |
| Blog catalog categories | `system/blog_categories.php` | `/blog/categories` | Category slug, titles, parent/language, visibility, access, position, text, SEO, image and display settings |
| Site pages | `system/pages.php` | `/pages` | Pages, HTML content, SEO, status, visibility, schema, dates, blocks binding |
| Blocks / menus | `system/blocks.php` | `/blocks` | Header/footer blocks, menus, HTML/script content, position, visibility, devices, access |
| Products | `system/products.php` | `/products` | Products, prices, stock, SKU, images, attributes, variations, categories, producer, descriptions, SEO, status |
| Shop categories | `system/shop_categories.php` | `/products/categories` | Product categories, hierarchy, images, text, SEO |
| Producers | `system/shop_producers_categories.php` | `/products/producers` | Brands/producers, hierarchy, images, text, SEO |
| Collections | `system/shop_collections_categories.php` | `/products/collections` | Product collections/groups, hierarchy, images, text, SEO |
| Reviews and comments | `system/comments.php` | `/comments` | Reviews/comments by page/product type, rating, text, author, visibility |
| Site CSS style | `system/styles.php` | `/styles` | Single `style.css` file from “Design editor → CSS styles” |
| All data | `system/sync.php?site=<domain>` | all of the above | Batch download/upload of every selected section, including CSS |

Orders are also available directly through the Commerce API (`/orders`, `/orders/{id}`, `/crm_orders/{id}`); see the API documentation for order fields.

## What the Web Interface Does

- **Download (Import):** fetches data from the API and saves it locally.
- **Upload (Export):** reads local files and sends them back to the API to create or update records.
- **Batch operations:** sends multiple records per request (up to 3000 new / 5000 updates per request, depending on the section).
- **Dry run:** shows what would be sent without making API requests.
- **Reference-language fixes:** can synchronize selected fields between language versions of the same item.
- **Full sync (“All data”):** downloads or uploads all selected sections in one action.
- **Debug mode:** add `&debug=1` to a section URL to print debug information.

## Local File Structure and Naming

```text
index.php                         — control center (site selection, sections, AI instructions, All data)
_setting_*.inc                    — per-section settings and API keys for each site
_active_site.inc                  — currently selected domain
<domain>/<section>/               — downloaded HTML files for regular sections
<domain>/style.css                — downloaded site CSS style (single file)
system/                           — section scripts, core, templates, assets
```

- Regular records are saved as one HTML file: `{id}-{name}-{language}.html` (for example `123-my-product-ru.html`, `456-ua.html`).
- Comments use the comment template: `{id}-page-{page_id}-p{parent_id}.html`.
- The CSS style is a single plain CSS file: `<domain>/style.css`.

An HTML record contains:
- `<meta name="..." content="...">` tags for all record fields;
- content sections after the `<!-- CONTENT SEPARATOR BELOW -->` markers for multi-section text (for example product tabs or article body).

To delete a record during upload, add `<meta name="delete" content="true">` and specify its `id`.

## Site CSS Style (`style.css`)

The CSS section works like other sections, but with a single CSS file instead of HTML records.

1. Open **Styles (CSS)** in the web interface and specify an API key with permission to write site styles (key type 12, or full access).
2. Click **Download CSS** — the script requests `GET /styles/css` and saves `<domain>/style.css`. This is the same custom CSS edited in **Design editor → CSS styles**.
3. Edit `style.css` locally or with AI.
4. Click **Upload CSS** — the script sends the file with `PUT /styles` (`Content-Type: text/css`). Styles on the site update immediately and the cache is cleared. Upload is performed only if `style.css` exists and is not empty.
5. You can also download the local `style.css` from the interface.

API details:
- `GET /styles/css` (or `/styles?format=css`) — download ready CSS file `style-{site_id}.css`.
- `GET /styles` (alias `/design/css`) — get CSS as JSON `{code, id, css, length, updated}`.
- `PUT /styles` (also `POST`, `PATCH`, `UPDATE`) — save CSS: raw `text/css`, JSON `{"css":"..."}`, or POST field `css`.
- `DELETE /styles` — clear custom CSS.
- Only CSS is accepted (no JavaScript or HTML wrappers); embedded `data:image/...` images are allowed.
- Maximum CSS length: 655,350 characters.

CSS is included in **All data**: full download saves `<domain>/style.css`, full upload sends it if the file exists.

## Reading and Writing Data Through the API

- Base URL: `https://<domain>/api/commerce/`
- Authorization header: `Authorization: Bearer <API_KEY>` or query parameter `?consumer_secret=<API_KEY>`
- Data format: JSON (UTF-8), except downloading/uploading the CSS file.
- Methods: `GET` — read; `POST` — create (or update with `update_exists: true`); `PUT/PATCH/UPDATE` — update existing only; `DELETE` — delete.
- Bulk operations: pass an array under the resource key, e.g. `{"articles":[...]}`, `{"categories":[...]}`, `{"products":[...]}`, `{"pages":[...]}`, `{"blocks":[...]}`, `{"comments":[...]}`.
- List responses contain `page`, `per_page`, `total`, `total_pages` and the records array.
- Reading supports paging (`per_page`, `page`) and section filters: language, category ID/slug, status, dates, IDs, ordering; see the API documentation for the exact query parameters.
- The API key is created in the site admin panel: **Settings → Shop → Access to sales statistics → Commerce API KEY**.

### Key Types

| Type | Suffix | Permissions |
|---|---|---|
| 1 | `\|4\|` | Full access: read + write everything |
| 2 | `\|5\|` | Read all data only |
| 3 | `\|6\|` | Read products, categories, producers, collections |
| 4 | `\|11\|` | Read all + write products, shop categories, producers, collections |
| 5 | `\|7\|` | Read orders |
| 6 | `\|12\|` | Manage orders |
| 7 | `\|8\|` | Read all + write blog articles (`/blog/articles`) |
| 8 | `\|9\|` | Read all + write pages (`/pages`) |
| 9 | `\|10\|` | Read all + write blocks/menus (`/blocks`) |
| 10 | `\|13\|` | Read all + write reviews/comments (`/comments`) |
| 11 | `\|14\|` | Read all + write blog catalog categories (`/blog/categories`) |
| 12 | `\|15\|` | Read all + write site styles (`/styles`) |

### Main API Endpoints and Fields

- **Blog articles:** `/blog/articles`, `/blog/articles/{id}`, `/blog/articles/slug/{slug}` — `title`, `slug`, `language`, `category_id`, `description`, `short_description`, `meta_title`, `tags`, `status`, `datestamp`, `image`, `images`, `update_exists`, `delete`.
- **Blog catalog categories:** `/blog/categories`, `/blog/categories/{id}`, `/blog/categories/name/{name}`, `/blog/categories/slug/{slug}` — `category_name` (slug), `category_title`, `category_title_inpage`, `category_parent_id` or `category_parent_name` + `category_lang`, `category_visible` (0 show / 1 hide), `category_access`, `category_show_tree`, `category_position`, `category_text`, `category_button`, `category_meta_d`, `category_meta_k`, `category_image`, `category_image_settings`, `resize_width`, `category_settings_comments`, `category_settings_tags`, `category_settings_rating`, `category_onpage`, `category_seemore_blog`, `category_order_by`, `category_sort_by`, `category_allow_submit_page`, `update_exists`, `delete`.
- **Site pages:** `/pages`, `/pages/{id}`, `/pages/slug/{slug}` — `title`, `slug`, `language`, `description`, `short_description`, `meta_*`, `status`, `show`, `show_tree`, `show_inlist`, `schema`, `priority`, `datestamp`, `meta_html`, `cat_tree`, `author`, `image`, `update_exists`, `delete`.
- **Blocks / menus:** `/blocks`, `/blocks/{id}`, `/blocks/slug/{slug}` — `name`, `title`, `language`, `description`, `position`, `menu_order`, `show`, `show_on_page`, `show_on_device`, `access`, `querystring_show`/`hide`, `querystrpos_show`/`hide`, `script`, `script_async`, `div`, `update_exists`, `delete`.
- **Products:** `/products`, `/products/{id}`, `/products/sku/{sku}` — `title`, `slug`, `language`, `sku`, `price`, `regular_price`, `stock_status`, `stock_quantity`, `categories`, `producer`, `images`, `attributes`, `variations`, `dimensions`, `weight`, `description`, `short_description`, `description_tab_1..4`, `meta_*`, `status`, `featured`, `new`, `promotion`, `currency`, `update_exists`, `delete`.
- **Shop categories / producers / collections:** `/products/categories`, `/products/producers`, `/products/collections` — fields similar to blog categories with prefixes `category_`, `producer_`, `collection_` (`*_name`, `*_title`, `*_parent_id`, `*_lang`, `*_visible`, `*_text`, `*_image`, etc.).
- **Reviews and comments:** `/comments`, `/comments/{id}` — `type` (`shop` / `pages`), `page_type` (`product_page`, `page`, `blog_page`, `blog_category`, `shop_category`, `shop_producer`, `shop_collection`), `page_id`, `parent_id`, `author_name`, `author_email`, `rating` (1–5), `text`, `text_good`, `text_bad`, `hide`, `id`. Example: `GET /comments?type=pages&page_type=blog_page&page_id=14093`.
- **Orders:** `/orders`, `/orders/{id}`, `/crm_orders/{id}` — see the API documentation.
- **Site styles:** `/styles` (JSON), `/styles/css` or `/styles?format=css` (CSS file), `/design/css` (alias), plus `GET/PUT/POST/PATCH/DELETE` as described above.

## Typical Workflow

1. Open `index.php` in a browser and select the site domain.
2. Open a section and configure its **Configuration**: API key, filters, folders, reference-language fixes, dates, statuses, batch limit. Save the configuration.
3. Click **Download** (optionally setting language, slug search, ID range, category, dates) — files are saved into the site folder.
4. Edit the local files (HTML records or `style.css` for CSS).
5. Click **Upload** — select files/filters/mode (`all`, `insert`, `update`) and send; use **Dry run** to test without requests.
6. For all sections at once, open **All data** (`system/sync.php?site=<domain>`): choose sections and use **Download all** or **Upload all**. Section settings (and CSS) are applied automatically; files are sent in batches.

## Useful Links

- API documentation: https://boostore.pro/en/docs/api-integration/#hotengine-CommerceAPI
- API-commerce GitHub repository: https://github.com/BooStore-pro/API-commerce
- Control center: `index.php` in the script folder
- Full synchronization: `system/sync.php?site=<domain>`
- AI instructions block: on the main page of the web interface (`index.php#ai-instructions`)

## Security Notes

- Do not publish API keys in public places; use only the minimum required key type.
- Use a protected channel when passing a key to an AI agent.
- API access is limited to the current site; mass operations respect API limits (`per_page` up to 2000, batches up to 3000/5000 records, CSS up to 655,350 characters, images up to 15 MB) and rate limits (`429` on excess).

