<?php $badges = zer_get_trust_badges(); ?>
<section class="zer-trust-badges">
	<div class="zer-container">
		<div class="zer-trust-grid">
			<?php foreach ( $badges as $badge ) : ?>
				<div class="zer-trust-item">
					<span class="zer-trust-icon"><?php echo zer_svg_icon( 'check' ); ?></span>
					<span><?php echo esc_html( $badge ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
