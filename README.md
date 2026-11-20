# woocommerce-local-shop

An online shop for a local business in Sousse, Tunisia, built on WordPress and WooCommerce with a custom child theme. Prices are in TND, delivery is cash on delivery to Tunisia only, and the site is in French (default) and Arabic (right to left).

The project brief, stack and architecture are in [docs/](docs/).

## Stack

- WordPress + WooCommerce (cart and checkout blocks)
- Astra as the parent theme, `shop-child` as the child theme (PHP templates, SCSS, vanilla JS)
- `shop-extras` plugin: product fields, the 24 governorates, delivery zones, WooCommerce + Polylang glue
- Polylang (free) for French + Arabic
- MariaDB
- PHPCS with the WordPress coding standards

## Folder layout

```
wp-content/
  themes/shop-child/      child theme
    assets/scss/          styles, compiled to assets/css/main.css and main-rtl.css
    assets/js/            front-end scripts
    assets/fonts/         Inter Tight + IBM Plex Sans Arabic (self-hosted)
    languages/            fr_FR and ar translations
    template-parts/       reusable template pieces
    woocommerce/          WooCommerce template overrides
  plugins/shop-extras/    custom plugin
    languages/            fr_FR and ar translations
scripts/seed/             demo products, pages and menus for local work
docs/                     brief, wireframes
```

Only the theme and plugin code live in this repo. WordPress itself is installed in a git-ignored `.local/` folder.

## Run it locally

You need PHP 8.2+, MariaDB (or MySQL), Node and Composer.

```bash
# 1. get WordPress into .local/wp, create a database, then (from .local/wp)
php ../wp-cli.phar config create --dbname=woo_local_shop --dbuser=root --dbhost=127.0.0.1
php ../wp-cli.phar core install --url=http://localhost:8081 --title="Local Shop" \
  --admin_user=admin --admin_password=admin --admin_email=admin@example.test
php ../wp-cli.phar rewrite structure '/%postname%/'
php ../wp-cli.phar plugin install woocommerce polylang --activate
php ../wp-cli.phar theme install astra
php ../wp-cli.phar language core install fr_FR ar
php ../wp-cli.phar language plugin install woocommerce polylang fr_FR ar

# 2. from the repo root: link the theme and plugin into WordPress (Windows junctions shown)
mklink /J .local\wp\wp-content\themes\shop-child wp-content\themes\shop-child
mklink /J .local\wp\wp-content\plugins\shop-extras wp-content\plugins\shop-extras
php .local/wp-cli.phar --path=.local/wp theme activate shop-child
php .local/wp-cli.phar --path=.local/wp plugin activate shop-extras

# 3. from the repo root: build the CSS
cd wp-content/themes/shop-child && npm install && npm run build

# 4. back in .local/wp: demo data (languages, products in French and Arabic, pages, menus, delivery zones)
php ../wp-cli.phar eval-file ../../scripts/seed/seed-demo.php

# 5. serve it
php ../wp-cli.phar server --host=localhost --port=8081
```

The admin login above is for a local install only. In Git Bash, prefix the `rewrite structure` command with `MSYS_NO_PATHCONV=1`, otherwise Git Bash turns `/%postname%/` into a Windows path.

## Languages

- French has no prefix (`/boutique/`), Arabic lives under `/ar/` (`/ar/boutique/`). The header has a FR / عربي switch.
- Arabic pages load `main-rtl.css`, made from `main.css` by rtlcss during `npm run build`, and use IBM Plex Sans Arabic. Letter-spacing is turned off for Arabic because it breaks the joins between letters.
- Products, categories, tags and pages are translated in Polylang. Price, stock and card colour are copied between the two versions of a product. The texts (description, benefits, how to use, ingredients) are not.
- The shop page exists in French only. WooCommerce builds the product archive address from its slug, so the Arabic shop link goes to `/ar/boutique/` and its title comes from the theme translations.

To change a theme or plugin text:

```bash
php ../wp-cli.phar i18n make-pot <theme or plugin folder> <folder>/languages/<domain>.pot
# edit the .po files (Poedit works), then
php ../wp-cli.phar i18n make-mo <folder>/languages
php ../wp-cli.phar i18n make-php <folder>/languages
```

Known limits of free Polylang with WooCommerce (the paid "Polylang for WooCommerce" fixes these):

- A product added to the bag in one language keeps that language's name if the visitor switches language.
- Stock is not kept in sync after an order: WooCommerce lowers stock with a direct database query that Polylang does not see. The demo products do not track stock quantities; turn that on only with Polylang for WooCommerce or an extra sync hook.

## Checks

```bash
composer install
composer lint     # PHPCS, WordPress standards
```

The same check runs on every push through GitHub Actions.

## Status

- [x] Local WordPress + WooCommerce, TND currency, Tunisia-only selling, cash on delivery
- [x] Child theme skeleton, SCSS build, PHPCS in CI
- [x] Storefront design (home, shop, product, cart, checkout, My account, order received)
- [x] Tunisian governorates and delivery rates per zone (shop-extras plugin, edit rates in WooCommerce > Shipping)
- [x] French + Arabic with Polylang (RTL, Arabic font, translated checkout)
- [ ] Performance, SEO and accessibility pass
