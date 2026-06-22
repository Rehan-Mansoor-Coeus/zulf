<footer class="zer-footer">
	<div class="zer-container">
		<div class="zer-footer-grid">
			<div class="zer-footer-brand">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="zer-footer-logo">
					<span class="zer-footer-logo-ur" lang="ur" dir="rtl"><?php echo esc_html( zer_brand_name_ur() ); ?></span>
				</a>
				<p><?php echo esc_html( zer_get_option( 'footer_text', 'Premium Ayurvedic hair care for stronger, healthier hair.' ) ); ?></p>
				<div class="zer-footer-social">
					<?php foreach ( zer_get_social_links() as $network => $social ) : ?>
						<a href="<?php echo esc_url( $social['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $social['label'] ); ?>" class="zer-social-link zer-social-<?php echo esc_attr( $network ); ?>">
							<?php echo esc_html( $social['label'] ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="zer-footer-col">
				<h4><?php esc_html_e( 'Shop', 'zulf-e-raaz' ); ?></h4>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'zer-footer-menu',
					'fallback_cb'    => 'zer_footer_fallback',
				) );
				?>
			</div>

			<div class="zer-footer-col">
				<h4><?php esc_html_e( 'Support', 'zulf-e-raaz' ); ?></h4>
				<ul class="zer-footer-menu">
					<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact Us', 'zulf-e-raaz' ); ?></a></li>
					<li><a href="#"><?php esc_html_e( 'Shipping Policy', 'zulf-e-raaz' ); ?></a></li>
					<li><a href="#"><?php esc_html_e( 'Return Policy', 'zulf-e-raaz' ); ?></a></li>
					<li><a href="#"><?php esc_html_e( 'Privacy Policy', 'zulf-e-raaz' ); ?></a></li>
				</ul>
			</div>

			<div class="zer-footer-col">
				<h4><?php esc_html_e( 'Payment Methods', 'zulf-e-raaz' ); ?></h4>
				<div class="zer-footer-payments">
					<span><?php esc_html_e( 'Cash on Delivery', 'zulf-e-raaz' ); ?></span>
					<span>JazzCash</span>
					<span>Easypaisa</span>
				</div>
				<p class="zer-footer-shipping"><?php esc_html_e( 'Shipping to: Pakistan, UAE, Saudi Arabia & International', 'zulf-e-raaz' ); ?></p>
			</div>
		</div>

		<div class="zer-footer-bottom">
			<p><?php echo esc_html( zer_get_option( 'footer_copyright', '© ' . date( 'Y' ) . ' Zulf e Raaz. All rights reserved.' ) ); ?></p>
			<div class="zer-footer-trust">
				<span><?php esc_html_e( '10,000+ Happy Customers', 'zulf-e-raaz' ); ?></span>
				<span><?php esc_html_e( 'Nationwide Delivery', 'zulf-e-raaz' ); ?></span>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
