<?php
/**
 * Product Card Template
 *
 * @package Zulf_e_Raaz
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

$permalink = $product->get_permalink();
$is_home   = is_front_page();
?>
<li <?php wc_product_class( 'zer-product-card', $product ); ?>>
	<div class="zer-product-card-inner">
		<div class="zer-product-image-wrap">
			<a href="<?php echo esc_url( $permalink ); ?>" class="zer-product-image-link">
				<?php echo $product->get_image( 'zer-product', array( 'class' => 'zer-product-img' ) ); ?>
			</a>
			<?php if ( $product->is_on_sale() ) : ?>
				<?php
				$regular = (float) $product->get_regular_price();
				$sale    = (float) $product->get_sale_price();
				if ( $regular > 0 ) :
					$percent = round( ( ( $regular - $sale ) / $regular ) * 100 );
					?>
					<span class="onsale zer-sale-badge">-<?php echo esc_html( $percent ); ?>%</span>
				<?php endif; ?>
			<?php endif; ?>
			<?php if ( ! $is_home ) : ?>
				<?php zer_product_loop_actions(); ?>
			<?php endif; ?>
		</div>

		<div class="zer-product-card-body">
			<a href="<?php echo esc_url( $permalink ); ?>" class="zer-product-title-link">
				<h2 class="woocommerce-loop-product__title"><?php echo esc_html( $product->get_name() ); ?></h2>
			</a>
			<span class="price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
			<?php if ( $is_home ) : ?>
				<a href="<?php echo esc_url( $permalink ); ?>" class="zer-btn zer-btn-sm zer-btn-outline zer-view-product">
					<?php esc_html_e( 'View Product', 'zulf-e-raaz' ); ?>
				</a>
			<?php else : ?>
				<?php woocommerce_template_loop_add_to_cart(); ?>
			<?php endif; ?>
		</div>
	</div>
</li>
