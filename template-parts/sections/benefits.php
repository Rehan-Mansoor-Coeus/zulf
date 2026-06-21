<?php $benefits = zer_get_default_benefits(); ?>
<section class="zer-benefits" id="zer-benefits">
	<div class="zer-container">
		<div class="zer-section-header zer-text-center">
			<span class="zer-section-label"><?php esc_html_e( 'Why Choose Us', 'zulf-e-raaz' ); ?></span>
			<h2><?php esc_html_e( 'Transform Your Hair Naturally', 'zulf-e-raaz' ); ?></h2>
			<p><?php esc_html_e( 'Our Ayurvedic formulas deliver visible results backed by centuries of natural wisdom.', 'zulf-e-raaz' ); ?></p>
		</div>
		<div class="zer-benefits-grid">
			<?php foreach ( $benefits as $i => $benefit ) : ?>
				<div class="zer-benefit-card" data-aos="fade-up" data-aos-delay="<?php echo esc_attr( $i * 100 ); ?>">
					<span class="zer-benefit-icon"><?php echo esc_html( $benefit['icon'] ); ?></span>
					<h3><?php echo esc_html( $benefit['title'] ); ?></h3>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
