# Sahelia – WooCommerce shop for Tunisia

[![CI](https://github.com/sirine2907/woocommerce-local-shop/actions/workflows/ci.yml/badge.svg)](https://github.com/sirine2907/woocommerce-local-shop/actions/workflows/ci.yml)

An online skincare shop for a small business in Sousse, Tunisia, built on WordPress and WooCommerce with a custom child theme and a custom plugin. It is set up for how people actually buy online in Tunisia:

- prices in dinars,
- cash on delivery,
- a delivery price for each of the 24 governorates,
- a phone number the courier can call,
- the whole site in French and in Arabic (right to left).

"Sahelia" is a demo brand. The products, contact details and bank account in the demo data are made up.

![Home page](docs/screenshots/home.jpg)

| Shop | Product |
| --- | --- |
| ![Shop](docs/screenshots/shop.png) | ![Product](docs/screenshots/product.png) |

| Checkout: phone check | Order received |
| --- | --- |
| ![Checkout refusing a wrong phone number](docs/screenshots/checkout-phone-check.png) | ![Order received](docs/screenshots/order-received.png) |

| Arabic home (phone) | Arabic checkout | Product (phone) |
| --- | --- | --- |
| ![Arabic home page on a phone](docs/screenshots/home-arabic-mobile.jpg) | ![Arabic checkout](docs/screenshots/checkout-arabic.png) | ![Product page on a phone](docs/screenshots/product-mobile.png) |

## Features

**Selling in Tunisia**
- Prices in TND with three decimals (`54,000 TND`, `د.ت` on the Arabic site), selling and delivery limited to Tunisia.
- The 24 governorates as a required checkout field (WooCommerce has none for Tunisia), grouped into five delivery zones with their own price, and free delivery from 150 TND.
- Phone-first checkout: the phone number is required, shown right after the name, checked to be a real Tunisian number (8 digits, valid operator prefix, with or without `+216`/`00216`) and saved as `+216 22 123 456`.
- Cash on delivery by default, bank transfer as a second option.
- Order emails in the shop colours.

**Bilingual site**
- French by default, Arabic under `/ar/`, with a FR / عربي switch in the header.
- Arabic pages load a mirrored stylesheet (built with rtlcss) and the IBM Plex Sans Arabic font. Letter-spacing is turned off in Arabic because it breaks the joins between letters.
- Products, categories, pages, menus, payment and delivery labels, and checkout errors are all translated.

**Design**
- Custom child theme of Astra: PHP templates, SCSS, vanilla JS. Astra's own CSS and JS are not loaded.
- Editorial layout with a giant wordmark, pastel product tiles and a three-column product page (gallery, picture, buy box).
- Styled cart and checkout blocks, My account and order received pages.

**Legal and trust**
- Terms of sale, legal notice, privacy policy and delivery & returns pages in both languages. They follow Tunisian law: the 10-working-day withdrawal right of loi n° 2000-83 and loi organique n° 2004-63 on personal data.
- The checkout links to the terms and the privacy policy.
- A short cookie notice. The shop only sets the cookies it needs (cart, language), so this is information, not a consent wall.
- Phone, WhatsApp and email are settings in WooCommerce > Settings > General, not hard-coded.

**SEO, speed and accessibility**
- Meta descriptions, Open Graph tags (WhatsApp and Facebook previews), product structured data (price, stock, rating) and store structured data on the home page.
- Canonical and hreflang links (WordPress + Polylang) and the WordPress sitemap.
- The SEO code steps aside if Rank Math or Yoast is installed later.
- No scripts in the `<head>`. jQuery and the WooCommerce scripts load at the end of the page, and the unused gallery, zoom and lightbox scripts are not loaded.
- Self-hosted, preloaded fonts. The first-screen photos load first, the rest load lazily.
- Colour contrast passes WCAG AA, with a skip link, labelled controls and tap targets of at least 24 px.

## Quality

| Check | How |
| --- | --- |
| Coding standards | PHPCS with the WordPress standards and PHP 8.2 compatibility, on every push |
| Unit tests | PHPUnit: phone parsing and formatting, and the check that every governorate has exactly one delivery price |
| Compiled CSS | CI rebuilds the SCSS and fails if the committed CSS is out of date |
| End-to-end | Orders placed in French and Arabic in a real browser (Playwright): wrong phone refused, right phone accepted and saved in the `+216` format |

Lighthouse, mobile, on the local PHP server without a page cache:

| Page | Performance | Accessibility | Best practices | SEO |
| --- | --- | --- | --- | --- |
| Home | 86 | 100 | 100 | 100 |
| Product | 90 | 100 | 100 | 100 |
| Home (Arabic) | 80 | 100 | 100 | 100 |

The local server answers in about 0.8 s because it has no page cache. On real hosting with a page cache, performance goes up from there. The checkout is lower (about 45): WooCommerce's checkout block loads around 1 MB of JavaScript, and that page is not indexed anyway.

## Stack

- WordPress 7.1, WooCommerce 11.3 (HPOS orders, cart and checkout blocks)
- Astra as parent theme, `shop-child` as child theme
- `shop-extras` plugin for the shop logic, so it survives a theme change
- Polylang (free) for French + Arabic
- PHP 8.2+, MariaDB / MySQL
- Sass + rtlcss, PHPCS, PHPUnit, GitHub Actions

## How the code is split

```
wp-content/
  themes/shop-child/          how the shop looks
    assets/scss/              styles, compiled to assets/css/main.css and main-rtl.css
    assets/js/main.js         menu, cart count, product pictures, cookie notice
    assets/img/photos/        home page photos (see CREDITS.md)
    inc/                      setup, template helpers, WooCommerce tweaks
    template-parts/           home sections, product tile, product detail
    woocommerce/              WooCommerce template overrides
    languages/                fr_FR and ar translations
  plugins/shop-extras/        how the shop works
    includes/phone.php        Tunisian phone numbers (no WordPress calls, unit tested)
    includes/governorates.php the 24 governorates as WooCommerce states
    includes/delivery-zones.php  delivery zones and rates
    includes/checkout.php     phone-first checkout and validation
    includes/store-contact.php   phone / WhatsApp / email settings, [shop_contact]
    includes/seo.php          meta tags and structured data
    includes/multilingual.php WooCommerce + Polylang glue
    includes/product-fields.php  benefits, how to use, ingredients, card colour
tests/                        PHPUnit tests for the plugin
scripts/seed/                 demo data: settings, products, pages, menus, zones
docs/                         brief and screenshots
```

Only the theme and plugin live in this repo. WordPress itself is installed in a git-ignored `.local/` folder.

## Run it locally

You need PHP 8.2+, MariaDB or MySQL, Node 20+ and Composer.

```bash
# 1. Get WordPress into .local/wp and create an empty database, then from .local/wp:
php ../wp-cli.phar config create --dbname=woo_local_shop --dbuser=root --dbhost=127.0.0.1
php ../wp-cli.phar core install --url=http://localhost:8081 --title="Local Shop" \
  --admin_user=admin --admin_password=admin --admin_email=admin@example.test
php ../wp-cli.phar rewrite structure '/%postname%/'
php ../wp-cli.phar plugin install woocommerce polylang --activate
php ../wp-cli.phar theme install astra
php ../wp-cli.phar language core install fr_FR ar
php ../wp-cli.phar language plugin install woocommerce polylang fr_FR ar

# 2. From the repo root: link the theme and plugin into WordPress (Windows junctions shown)
mklink /J .local\wp\wp-content\themes\shop-child wp-content\themes\shop-child
mklink /J .local\wp\wp-content\plugins\shop-extras wp-content\plugins\shop-extras
php .local/wp-cli.phar --path=.local/wp theme activate shop-child
php .local/wp-cli.phar --path=.local/wp plugin activate shop-extras

# 3. Build the CSS
cd wp-content/themes/shop-child && npm install && npm run build

# 4. From .local/wp: store settings and demo data (safe to run again)
php ../wp-cli.phar eval-file ../../scripts/seed/seed-demo.php

# 5. Serve it
php ../wp-cli.phar server --host=localhost --port=8081
```

The seed sets up everything a fresh install needs:
- the currency, Tunisia-only selling and the payment methods,
- the delivery zones and the email colours,
- French product and category URLs (`/produit/`, `/categorie/`),
- the products in both languages, the legal pages and the menus.

The admin login above is for a local install only. In Git Bash, prefix the `rewrite structure` command with `MSYS_NO_PATHCONV=1`, otherwise Git Bash turns `/%postname%/` into a Windows path.

## Checks

```bash
composer install
composer lint     # PHPCS, WordPress standards
composer test     # PHPUnit
```

## Translations

- Theme texts use the `shop-child` domain and plugin texts use `shop-extras`.
- The site tagline is translated in Polylang (Languages > Translations).

To change a text:

```bash
php ../wp-cli.phar i18n make-pot <theme or plugin folder> <folder>/languages/<domain>.pot
php ../wp-cli.phar i18n update-po <folder>/languages/<domain>.pot <folder>/languages
# edit the .po files (Poedit works), then
php ../wp-cli.phar i18n make-mo <folder>/languages
php ../wp-cli.phar i18n make-php <folder>/languages
```

## Before going live with a real shop

The code is finished. These steps depend on the business and the hosting:

- [ ] Real shop name, logo, photos and products. Photos keep their file names in `assets/img/photos/`.
- [ ] Real phone, WhatsApp and email in WooCommerce > Settings > General. Real bank account in Payments > Bank transfer.
- [ ] Real delivery rates in WooCommerce > Shipping. The demo rates are 7 to 12 TND.
- [ ] Company details (tax ID / RNE, host) in the legal notice. Have the legal pages checked by a lawyer.
- [ ] Hosting with PHP 8.2+, HTTPS and a page cache (LiteSpeed Cache or WP Rocket).
- [ ] SMTP for order emails, daily backups (UpdraftPlus) and uptime monitoring.
- [ ] Search Console with the sitemap at `/wp-sitemap.xml`.

## Known limits of free Polylang

The paid "Polylang for WooCommerce" fixes both of these:

- A product added to the bag in one language keeps that language's name if the visitor switches language.
- Stock is not synced between the French and Arabic copies of a product after an order. The demo products do not track stock quantities.
