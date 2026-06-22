#!/bin/bash
# Import demo images and attach to WooCommerce products (standalone site)
set -e
ROOT="/var/www/html/zulf-e-raaz"
THEME="$ROOT/wp-content/themes/zulf-e-raaz"
WP="php /tmp/wp-cli.phar --path=$ROOT"

declare -A PRODUCTS=(
  [15]="product-oil.jpg"
  [16]="product-shampoo.jpg"
  [17]="product-serum.jpg"
  [18]="product-accessory.jpg"
  [19]="product-comb.jpg"
  [20]="product-mask.jpg"
  [21]="product-conditioner.jpg"
  [22]="product-bundle.jpg"
)

rm -f "$ROOT/.cache-home.html"
echo "Done. Site root: $ROOT"
