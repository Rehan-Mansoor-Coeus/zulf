<?php $ingredients = zer_get_ingredients(); ?>
<section class="zer-ingredients" id="zer-ingredients">
	<div class="zer-container">
		<div class="zer-section-header zer-text-center">
			<span class="zer-section-label"><?php esc_html_e( 'Pure Ingredients', 'zulf-e-raaz' ); ?></span>
			<h2><?php esc_html_e( 'Nature\'s Finest for Your Hair', 'zulf-e-raaz' ); ?></h2>
			<p><?php esc_html_e( 'Each ingredient is carefully selected for its proven hair care benefits.', 'zulf-e-raaz' ); ?></p>
		</div>
		<div class="zer-ingredients-grid">
			<?php foreach ( $ingredients as $i => $ingredient ) : ?>
				<button type="button" class="zer-ingredient-card" data-ingredient='<?php echo esc_attr( wp_json_encode( $ingredient ) ); ?>' aria-label="<?php echo esc_attr( sprintf( __( 'Learn about %s', 'zulf-e-raaz' ), $ingredient['name'] ) ); ?>">
					<span class="zer-ingredient-icon"><?php echo esc_html( $ingredient['icon'] ?? '🌿' ); ?></span>
					<h3><?php echo esc_html( $ingredient['name'] ); ?></h3>
					<span class="zer-ingredient-learn"><?php esc_html_e( 'Learn More', 'zulf-e-raaz' ); ?> →</span>
				</button>
			<?php endforeach; ?>
		</div>
	</div>
</section>
