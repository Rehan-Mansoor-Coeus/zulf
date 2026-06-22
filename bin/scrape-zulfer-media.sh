#!/bin/bash
# Scrape images from zulferaaz.shop Shopify CDN for theme assets
set -e
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
THEME="$ROOT/wp-content/themes/zulf-e-raaz"
OUT="$THEME/assets/images/scraped"
BASE="https://cdn.shopify.com/s/files/1/0769/7311/3444/files"
mkdir -p "$OUT" "$THEME/assets/videos"

declare -A IMGS=(
  [insta-1]="logoofours_57.png?v=1773290977"
  [insta-2]="logo_of_ours_56.png?v=1773291328"
  [insta-3]="WhatsApp_Image_2026-03-12_at_10.42.02_AM.jpg?v=1773294551"
  [insta-4]="71GWZeGNRDL._SL1500.jpg?v=1773294939"
  [insta-5]="51f86cXDMJL._AC_SL1200.jpg?v=1773294075"
  [insta-6]="WhatsApp_Image_2026-03-12_at_10.50.42_AM.jpg?v=1773294689"
  [insta-7]="61fY84YLvWL._SL1500.jpg?v=1773294961"
  [insta-8]="logo_of_ours_51.png?v=1773170813"
  [hero]="01_13.png?v=1773613097"
  [banner]="01_15.png?v=1773613568"
)

for name in "${!IMGS[@]}"; do
  ext="${IMGS[$name]##*.}"
  ext="${ext%%\?*}"
  curl -sL "$BASE/${IMGS[$name]}" -o "$OUT/${name}.${ext}"
  echo "Downloaded ${name}.${ext}"
done

curl -sL "https://zulferaaz.shop/cdn/shop/videos/c/vp/5ee3a9a974954a12ba2c4231c5b1fcb9/5ee3a9a974954a12ba2c4231c5b1fcb9.SD-480p-1.5Mbps-77240373.mp4?v=0" \
  -o "$THEME/assets/videos/hero.mp4"
curl -sL "https://zulferaaz.shop/cdn/shop/files/preview_images/5ee3a9a974954a12ba2c4231c5b1fcb9.thumbnail.0000000000_small.jpg?v=1772741963" \
  -o "$OUT/hero-poster.jpg"
echo "Downloaded hero.mp4 and hero-poster.jpg"

echo "YouTube IDs (embed on homepage): FzahiGLp8d0 U0lRUMxCw9g iSOctS_1qyg 7PBOipHAwNw"
