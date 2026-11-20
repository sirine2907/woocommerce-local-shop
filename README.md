# woocommerce-local-shop

An online shop for a local business in Sousse, Tunisia, built on WordPress and WooCommerce with a custom child theme. Prices are in TND, delivery is cash on delivery to Tunisia only, and the plan is French + Arabic (RTL).

The project brief, stack and architecture are in [docs/](docs/).

## Stack

- WordPress + WooCommerce
- Astra as the parent theme, `shop-child` as the child theme (PHP templates, SCSS, vanilla JS)
- MariaDB
- PHPCS with the WordPress coding standards

## Folder layout

```
wp-content/
  themes/shop-child/    child theme
    assets/scss/        styles (compiled to assets/css/main.css)
    assets/js/          front-end scripts
    template-parts/     reusable template pieces
    woocommerce/        WooCommerce template overrides
  plugins/              custom plugin (delivery zones, governorates)
docs/                   brief, wireframes
```

Only the theme and plugin code live in this repo. WordPress itself is installed in a git-ignored `.local/` folder.

## Run it locally

You need PHP 8.2+, MariaDB (or MySQL), Node and Composer.

```bash
# 1. get WordPress into .local/wp, create a database, then
php .local/wp-cli.phar config create --dbname=woo_local_shop --dbuser=root --dbhost=127.0.0.1
php .local/wp-cli.phar core install --url=http://localhost:8081 --title="Local Shop" \
  --admin_user=admin --admin_password=admin --admin_email=admin@example.test
php .local/wp-cli.phar plugin install woocommerce --activate
php .local/wp-cli.phar theme install astra

# 2. link the child theme into WordPress (Windows junction shown)
mklink /J .local\wp\wp-content\themes\shop-child wp-content\themes\shop-child
php .local/wp-cli.phar theme activate shop-child

# 3. build the CSS
cd wp-content/themes/shop-child && npm install && npm run build

# 4. serve it
php .local/wp-cli.phar server --host=localhost --port=8081 --path=.local/wp
```

The admin login above is for a local install only.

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
- [ ] French + Arabic with Polylang
- [ ] Performance, SEO and accessibility pass
