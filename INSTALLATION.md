# Zulf e Raaz — Installation Guide

**Standalone WordPress site** — this folder is the full website (not theme-only). Upload the entire `zulf-e-raaz` folder to your host's `public_html/` (or point the domain document root here).

## Database configuration

Edit **`wp-config.php`** in this folder (project root):

```php
define( 'DB_NAME', 'your_database_name' );
define( 'DB_USER', 'your_database_user' );
define( 'DB_PASSWORD', 'your_database_password' );
define( 'DB_HOST', 'localhost' );

define( 'WP_HOME', 'https://yourdomain.com' );
define( 'WP_SITEURL', 'https://yourdomain.com' );
```

A blank template is in `wp-config-sample.php`.

## Project structure

```
zulf-e-raaz/                 ← site root (upload this to live)
├── wp-config.php            ← database credentials HERE
├── index.php                ← WordPress
├── wp-admin/
├── wp-includes/
├── wp-content/
│   ├── plugins/             ← WooCommerce, etc.
│   ├── uploads/             ← product images
│   └── themes/zulf-e-raaz/  ← your theme (edit design here)
├── router.php               ← local PHP dev server only
└── bin/
```

## Local development

```bash
php -S 0.0.0.0:8080 -t /var/www/html/zulf-e-raaz /var/www/html/zulf-e-raaz/router.php
```

## Deploy to live hosting

1. Create MySQL database on your host
2. Export local database (`mysqldump zulf_e_raaz`) and import on live
3. Upload **entire** `zulf-e-raaz` folder to `public_html/`
4. Edit `wp-config.php` with live DB credentials and domain URL
5. Run search-replace old URL → new domain in database if needed

## Requirements

- WordPress 6.0+
- PHP 7.4+
- WooCommerce 7.0+
- MySQL 5.7+ or MariaDB 10.3+

## Recommended Plugins

| Plugin | Purpose |
|--------|---------|
| WooCommerce | E-commerce (required) |
| WooCommerce Subscriptions | Subscription products |
| WooCommerce Product Bundles | Product bundles |
| WP Rocket or LiteSpeed Cache | Performance (95+ PageSpeed) |
| ShortPixel or Imagify | WebP image conversion |
| Mailchimp for WordPress | Newsletter integration |

## Installation Steps

### 1. Upload the Site

Upload the **entire** `zulf-e-raaz` folder to your hosting `public_html/` directory.

The theme lives at `wp-content/themes/zulf-e-raaz/` — do not upload theme alone.

### 2. Activate the Theme

Go to **Appearance → Themes** and activate **Zulf e Raaz**.

### 3. Install & Activate WooCommerce

Install WooCommerce from **Plugins → Add New** and complete the setup wizard.

### 4. Import Demo Content

Go to **Zulf e Raaz → Import Demo** in the WordPress admin and click **Import Demo Content**.

This creates:
- Product categories (Hair Oils, Shampoos, Serums, Combs, Accessories)
- 8 sample products with pricing in PKR
- About Us, Contact, Wishlist, and Compare pages
- WELCOME10 discount coupon (10% off)

### 5. Configure Homepage

1. Go to **Settings → Reading**
2. Set "Your homepage displays" to **A static page**
3. Create or select a page named "Home" as the homepage
4. The theme's `front-page.php` will automatically render all homepage sections

### 6. Configure Theme Settings

Go to **Zulf e Raaz** in the admin menu and configure:

- **Announcement Bar** — shipping, COD, guarantee messages
- **Hero Banner** — headline, CTAs, hero image URL
- **Ingredients** — custom JSON for ingredient cards
- **Social Links** — Instagram, Facebook, YouTube, TikTok
- **WhatsApp** — support number and default message
- **Footer** — copyright, newsletter text, Mailchimp URL
- **Marketing** — exit popup, countdown timer, email capture
- **Brand Colors** — primary, accent, background colors

### 7. Set Up Payments

The theme includes built-in payment gateways:

- **Cash on Delivery** — enabled by default for Pakistan
- **JazzCash** — configure in WooCommerce → Settings → Payments
- **Easypaisa** — configure in WooCommerce → Settings → Payments

### 8. Configure Shipping

Shipping zones are auto-created on theme activation:
- Pakistan
- UAE
- Saudi Arabia

Add shipping methods to each zone in **WooCommerce → Settings → Shipping**.

### 9. Upload Logo

Go to **Appearance → Customize → Site Identity** and upload your brand logo.

### 10. Performance Optimization

For PageSpeed 95+ scores:

1. Install a caching plugin (WP Rocket recommended)
2. Enable WebP image conversion
3. Use a CDN for static assets
4. The theme includes critical CSS, deferred JS, lazy loading, and font preconnect

## Theme Structure

```
zulf-e-raaz/
├── wp-config.php        # Database + site URL
├── wp-content/themes/zulf-e-raaz/
│   ├── assets/css/      # critical.css, main.css, woocommerce.css
│   ├── assets/js/
│   ├── inc/             # PHP modules (WC, AJAX, SEO, payments)
│   ├── template-parts/sections/
│   ├── woocommerce/
│   └── front-page.php
└── router.php           # local dev server only
```

## Homepage Sections

1. Announcement Bar (sticky)
2. Header with mega menu
3. Hero Banner
4. Trust Badges
5. Best Seller Product (sticky CTA)
6. Benefits Grid
7. Ingredients Showcase (with modal)
8. Before & After Slider
9. How It Works Timeline
10. Product Collection (AJAX filters)
11. Video Testimonials Carousel
12. Customer Reviews
13. FAQ Accordion
14. Instagram Gallery
15. Newsletter Signup

## Product Page Features

- Gallery with zoom, slider, lightbox
- COD & Free Shipping badges
- Add to Cart, Buy Now, Wishlist
- Sticky add-to-cart bar
- Tabs: Description, Ingredients, Benefits, Reviews, FAQ
- Frequently Bought Together & Related Products

## Marketing Features

- Exit intent popup with discount code
- Timed email capture popup
- Promotion countdown timer
- Floating WhatsApp button
- Abandoned cart tracking
- Email lead capture

## SEO Schema

JSON-LD for Product, FAQ, Review, Breadcrumb, and Organization schemas.
