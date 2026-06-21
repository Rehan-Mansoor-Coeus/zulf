<?php $faqs = zer_get_default_faqs(); ?>
<section class="zer-faq-section" id="zer-faq">
	<div class="zer-container">
		<div class="zer-section-header zer-text-center">
			<span class="zer-section-label"><?php esc_html_e( 'FAQ', 'zulf-e-raaz' ); ?></span>
			<h2><?php esc_html_e( 'Frequently Asked Questions', 'zulf-e-raaz' ); ?></h2>
		</div>
		<div class="zer-faq-accordion zer-faq-home">
			<?php foreach ( $faqs as $i => $faq ) : ?>
				<div class="zer-faq-item">
					<button class="zer-faq-question" aria-expanded="false" data-faq="<?php echo esc_attr( $i ); ?>">
						<span><?php echo esc_html( $faq['question'] ); ?></span>
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
					</button>
					<div class="zer-faq-answer" hidden>
						<p><?php echo esc_html( $faq['answer'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
