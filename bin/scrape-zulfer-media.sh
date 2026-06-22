#!/bin/bash
# Scrape images from zulferaaz.shop Shopify CDN for theme assets
set -e
THEME="$(cd "$(dirname "$0")/.." && pwd)"
OUT="$THEME/assets/images/scraped"
BASE="https://cdn.shopify.com/s/files/1/0769/7311/3444/files"
mkdir -p "$OUT"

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

echo "YouTube IDs (embed on homepage): FzahiGLp8d0 U0lRUMxCw9g iSOctS_1qyg 7PBOipHAwNw"
