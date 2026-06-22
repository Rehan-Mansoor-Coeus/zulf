<?php
/**
 * Order Journey timeline — like zulferaaz.shop
 *
 * @package Zulf_e_Raaz
 */

$steps = array(
	array(
		'title' => __( 'Order Placed', 'zulf-e-raaz' ),
		'desc'  => __( 'The customer places an order and completes payment securely on our platform.', 'zulf-e-raaz' ),
		'icon'  => 'dot',
	),
	array(
		'title' => __( 'Order Preparation', 'zulf-e-raaz' ),
		'desc'  => __( 'We carefully prepare the product, ensuring it meets our quality standards.', 'zulf-e-raaz' ),
		'icon'  => 'dot',
	),
	array(
		'title' => __( 'Quality & Packaging', 'zulf-e-raaz' ),
		'desc'  => __( 'Each item is checked and packed securely to ensure safe delivery.', 'zulf-e-raaz' ),
		'icon'  => 'box',
	),
	array(
		'title' => __( 'Shipped with Tracking', 'zulf-e-raaz' ),
		'desc'  => __( 'The order is shipped through trusted courier partners, and tracking details are shared with the customer.', 'zulf-e-raaz' ),
		'icon'  => 'dot-dark',
	),
	array(
		'title' => __( 'Delivered Safely', 'zulf-e-raaz' ),
		'desc'  => __( 'The product is delivered to the customer\'s doorstep within the promised time.', 'zulf-e-raaz' ),
		'icon'  => 'dot-dark',
	),
);
?>
<section class="sh-order-journey" id="sh-order-journey">
	<div class="zer-container">
		<div class="sh-section-head sh-section-head--center">
			<h2><?php esc_html_e( 'Your Order Journey', 'zulf-e-raaz' ); ?></h2>
		</div>

		<div class="sh-journey-timeline">
			<div class="sh-journey-line" aria-hidden="true">
				<?php foreach ( $steps as $i => $step ) : ?>
					<span class="sh-journey-marker sh-journey-marker--<?php echo esc_attr( $step['icon'] ); ?>">
						<?php if ( 'box' === $step['icon'] ) : ?>
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="M3.27 6.96 12 12.01l8.73-5.05M12 22.08V12"/></svg>
						<?php endif; ?>
					</span>
				<?php endforeach; ?>
			</div>

			<div class="sh-journey-steps">
				<?php foreach ( $steps as $step ) : ?>
					<article class="sh-journey-card">
						<h3><?php echo esc_html( $step['title'] ); ?></h3>
						<p><?php echo esc_html( $step['desc'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
