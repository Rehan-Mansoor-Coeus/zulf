<?php $steps = zer_get_how_it_works_steps(); ?>
<section class="zer-how-it-works" id="zer-how-it-works">
	<div class="zer-container">
		<div class="zer-section-header zer-text-center">
			<span class="zer-section-label"><?php esc_html_e( 'Simple Routine', 'zulf-e-raaz' ); ?></span>
			<h2><?php esc_html_e( 'How It Works', 'zulf-e-raaz' ); ?></h2>
		</div>
		<div class="zer-steps-timeline">
			<?php foreach ( $steps as $i => $step ) : ?>
				<div class="zer-step" data-step="<?php echo esc_attr( $step['step'] ); ?>">
					<div class="zer-step-number"><?php echo esc_html( $step['step'] ); ?></div>
					<div class="zer-step-content">
						<h3><?php echo esc_html( $step['title'] ); ?></h3>
						<p><?php echo esc_html( $step['desc'] ); ?></p>
					</div>
					<?php if ( $i < count( $steps ) - 1 ) : ?>
						<div class="zer-step-connector"></div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
