<?php $reviews = zer_get_default_reviews(); ?>
<section class="zer-reviews" id="zer-reviews">
	<div class="zer-container">
		<div class="zer-section-header zer-text-center">
			<span class="zer-section-label"><?php esc_html_e( 'Customer Love', 'zulf-e-raaz' ); ?></span>
			<h2><?php esc_html_e( 'Backed by Real Reviews', 'zulf-e-raaz' ); ?></h2>
			<p><?php esc_html_e( 'With 10,000+ customers using our products nationwide.', 'zulf-e-raaz' ); ?></p>
		</div>
		<div class="zer-reviews-carousel" id="zer-reviews-carousel">
			<div class="zer-reviews-track">
				<?php foreach ( $reviews as $review ) : ?>
					<div class="zer-review-card">
						<div class="zer-review-stars">
							<?php for ( $i = 0; $i < 5; $i++ ) : ?>
								<span class="<?php echo $i < $review['rating'] ? 'star-filled' : 'star-empty'; ?>"><?php echo zer_svg_icon( 'star' ); ?></span>
							<?php endfor; ?>
						</div>
						<p class="zer-review-text">"<?php echo esc_html( $review['text'] ); ?>"</p>
						<div class="zer-review-author">
							<div class="zer-review-avatar"><?php echo esc_html( mb_substr( $review['name'], 0, 1 ) ); ?></div>
							<div>
								<strong><?php echo esc_html( $review['name'] ); ?></strong>
								<?php if ( $review['verified'] ) : ?>
									<span class="zer-verified-badge"><?php esc_html_e( 'Verified Purchase', 'zulf-e-raaz' ); ?></span>
								<?php endif; ?>
								<span class="zer-review-location"><?php echo esc_html( $review['location'] ); ?></span>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
