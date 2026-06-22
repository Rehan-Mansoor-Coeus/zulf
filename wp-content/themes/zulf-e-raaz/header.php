<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php get_template_part( 'template-parts/sections/announcement-bar' ); ?>

<header class="zer-header" id="zer-header">
	<div class="zer-container zer-header-inner">
		<button class="zer-mobile-toggle" id="zer-mobile-toggle" aria-label="<?php esc_attr_e( 'Menu', 'zulf-e-raaz' ); ?>" aria-expanded="false">
			<?php echo zer_svg_icon( 'menu' ); ?>
		</button>

		<div class="zer-logo">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="zer-logo-text">
					<span class="zer-logo-main zer-logo-ur" lang="ur" dir="rtl"><?php echo esc_html( zer_brand_name_ur() ); ?></span>
					<span class="zer-logo-tagline zer-logo-tagline-ur" lang="ur" dir="rtl"><?php echo esc_html( zer_brand_tagline_ur() ); ?></span>
				</a>
			<?php endif; ?>
		</div>

		<nav class="zer-nav" id="zer-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'zulf-e-raaz' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'zer-menu',
				'fallback_cb'    => 'zer_fallback_menu',
			) );
			?>
		</nav>

		<div class="zer-header-actions">
			<button class="zer-header-icon zer-search-toggle" aria-label="<?php esc_attr_e( 'Search', 'zulf-e-raaz' ); ?>">
				<?php echo zer_svg_icon( 'search' ); ?>
			</button>
			<a href="<?php echo esc_url( zer_wishlist_page_url() ); ?>" class="zer-header-icon zer-wishlist-link" aria-label="<?php esc_attr_e( 'Wishlist', 'zulf-e-raaz' ); ?>">
				<?php echo zer_svg_icon( 'heart' ); ?>
				<span class="zer-wishlist-count"><?php echo esc_html( zer_wishlist_count() ); ?></span>
			</a>
			<a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url() ); ?>" class="zer-header-icon" aria-label="<?php esc_attr_e( 'Account', 'zulf-e-raaz' ); ?>">
				<?php echo zer_svg_icon( 'user' ); ?>
			</a>
			<a href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ) ); ?>" class="zer-header-icon zer-cart-link" aria-label="<?php esc_attr_e( 'Cart', 'zulf-e-raaz' ); ?>">
				<?php echo zer_svg_icon( 'cart' ); ?>
				<span class="zer-cart-count"><?php echo function_exists( 'WC' ) && WC()->cart ? esc_html( WC()->cart->get_cart_contents_count() ) : '0'; ?></span>
			</a>
		</div>
	</div>

	<div class="zer-search-bar" id="zer-search-bar" hidden>
		<div class="zer-container">
			<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<input type="search" name="s" placeholder="<?php esc_attr_e( 'Search products...', 'zulf-e-raaz' ); ?>" value="<?php echo get_search_query(); ?>">
				<input type="hidden" name="post_type" value="product">
				<button type="submit"><?php echo zer_svg_icon( 'search' ); ?></button>
			</form>
		</div>
	</div>
</header>
