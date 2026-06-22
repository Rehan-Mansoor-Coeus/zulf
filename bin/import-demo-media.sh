#!/bin/bash
# Import demo images and attach to WooCommerce products
set -e
THEME="/var/www/html/zulf-e-raaz"
LIVE="/var/www/html/zulferaaz"
WP="php /tmp/wp-cli.phar --path=$LIVE"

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

# Copy assets to live theme
cp -r "$THEME/assets/images" "$THEME/assets/videos" "$LIVE/wp-content/themes/zulf-e-raaz/assets/"

# Import hero image
HERO_ID=$($WP media import "$THEME/assets/images/demo/hero.jpg" --title="Hero Banner" --porcelain 2>/dev/null | tail -1)
$WP option patch update zer_theme_options hero_image "http://192.168.10.13:8080/wp-content/uploads/$(date +%Y)/$(date +%m)/$(basename $(readlink -f $LIVE/wp-content/uploads/$(find $LIVE/wp-content/uploads -name hero.jpg 2>/dev/null | head -1) 2>/dev/null) 2>/dev/null)" 2>/dev/null || true

# Import and attach product images
for PID in "${!PRODUCTS[@]}"; do
  IMG="${PRODUCTS[$PID]}"
  FILE="$THEME/assets/images/demo/$IMG"
  if [ ! -f "$FILE" ]; then continue; fi
  ATTACH_ID=$($WP media import "$FILE" --post_id=$PID --featured_image --porcelain 2>/dev/null | tail -1)
  if [ -n "$ATTACH_ID" ]; then
    $WP post meta update "$PID" _thumbnail_id "$ATTACH_ID" 2>/dev/null || true
    echo "Product $PID -> attachment $ATTACH_ID"
  fi
done

# Set hero image URL in theme options
HERO_URL="http://192.168.10.13:8080/wp-content/themes/zulf-e-raaz/assets/images/demo/hero.jpg"
$WP eval "
\$opts = get_option('zer_theme_options', array());
\$opts['hero_image'] = '$HERO_URL';
update_option('zer_theme_options', \$opts);
echo 'Hero set';
"

rm -f "$LIVE/.cache-home.html"
echo "Done. Homepage cache cleared."
