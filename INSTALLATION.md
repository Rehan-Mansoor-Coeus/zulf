# Zulf e Raaz — Installation Guide

Premium WordPress + WooCommerce theme for luxury hair care brands.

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

### 1. Upload the Theme

Copy the `zulf-e-raaz` folder to your WordPress themes directory:

```bash
cp -r zulf-e-raaz /var/www/html/yoursite/wp-content/themes/
```

Or upload via **Appearance → Themes → Add New → Upload Theme**.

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
├── assets/css/          # critical.css, main.css, woocommerce.css
├── assets/js/           # main.js, home.js, product.js, shop.js, marketing.js
├── inc/                 # PHP modules (WC, AJAX, SEO, payments)
├── template-parts/sections/  # 15 homepage sections
├── woocommerce/         # WC template overrides
└── front-page.php       # Homepage template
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
