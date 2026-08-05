# DigitalSpyders OpenGraph Plus

Magento 2 module providing professional, manual control over Open Graph and Twitter Card metadata for product pages, category pages, and CMS pages. Designed for Hyva storefronts.

## Features

- Admin-editable Open Graph and Twitter Card fields for products, categories, and CMS pages
- Image upload and selection from media gallery
- Frontend tag rendering with proper escaping and absolute URLs
- Suppression of Magento core Open Graph output (no duplicate tags)
- Store-view-aware fallback behavior
- Configurable defaults and validation rules (soft warning or strict mode)
- CLI audit command for entities missing OG data
- Hyva-compatible (no jQuery, Knockout, or RequireJS)

## Requirements

- Magento 2.4.6+
- PHP 8.3+
- Hyva theme (optional but recommended)

## Installation

### Step 1: Add the repository

Since this is a private package, add the GitHub repository to your Magento project's `composer.json`:

```bash
composer config repositories.opengraph-plus vcs https://github.com/digitalspyders/magento2-opengraph-plus
```

### Step 2: Configure GitHub authentication

Generate a Personal Access Token (PAT) at https://github.com/settings/tokens with `repo` scope, then:

```bash
composer config github-oauth.github.com <your-token>
```

### Step 3: Install the module

```bash
composer require digitalspyders/module-opengraph-plus:^1.0
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento setup:static-content:deploy -f
bin/magento cache:flush
```

## Configuration

Navigate to **Stores > Configuration > Digital Spyders > OpenGraph Plus**.

### Available settings

| Setting | Description | Default |
|---------|-------------|---------|
| Enabled | Global module output toggle | Yes |
| Manual-only mode | Only render tags when manual data exists | No |
| Suppress core OG | Disable Magento's native Open Graph output | Yes |
| Default site name | Fallback `og:site_name` value | Store name |
| Default Twitter card type | Fallback `twitter:card` value | `summary_large_image` |
| Fallback title pattern | Pattern using `{{entity_name}}` and `{{store_name}}` | `{{entity_name}}` |
| Fallback description pattern | Pattern for description fallback | (empty) |
| Fallback image | Default OG image when none is set | (none) |
| Validation mode | `soft` (warnings only) or `strict` (blocks save) | `soft` |
| Title max length | Character limit for titles | 60 |
| Description max length | Character limit for descriptions | 160 |
| Image target width | Recommended image width in pixels | 1200 |
| Image target height | Recommended image height in pixels | 630 |
| Image max filesize (KB) | Maximum recommended image file size | 1024 |

## Usage

### Editing OG metadata

1. Open a product, category, or CMS page in the admin.
2. Expand the **OpenGraph / Social Sharing** section.
3. Set title, description, image, and Twitter Card fields.
4. Save the entity.

### Fallback order

When manual data is missing, the module resolves values in this order:

1. Manual entity value (store-view specific, then default scope)
2. Entity default (product name, category name, CMS page title)
3. Module configuration default (pattern + fallback image)
4. Magento/store fallback (canonical URL, store name)

### CLI audit

List entities missing OG metadata:

```bash
bin/magento opengraph:audit
```

## How core Open Graph output is suppressed

The module overrides the `catalog_product_opengraph` layout handle to remove Magento's native `opengraph.general` and `opengraph.currency` blocks (including the copy shipped by the Hyva default theme), then injects its own head block under `head.additional`. This ensures a single source of truth for social metadata.

Suppression can be toggled via **Stores > Configuration > Digital Spyders > OpenGraph Plus > Suppress core OG**.

## Store view support

Manual OG values are stored per store view. The resolution chain checks the current store view first, then falls back to the default scope (`store_id = 0`), then to entity defaults, then to module configuration.

## License

Proprietary. Copyright (c) 2026 Digital Spyders. All rights reserved.
