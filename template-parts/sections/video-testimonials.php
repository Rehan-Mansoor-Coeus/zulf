<section class="zer-video-testimonials" id="zer-video-testimonials">
	<div class="zer-container">
		<div class="zer-section-header zer-text-center">
			<span class="zer-section-label"><?php esc_html_e( 'Video Reviews', 'zulf-e-raaz' ); ?></span>
			<h2><?php esc_html_e( 'Hear From Our Customers', 'zulf-e-raaz' ); ?></h2>
		</div>
		<div class="zer-video-carousel" id="zer-video-carousel">
			<button class="zer-carousel-prev" aria-label="<?php esc_attr_e( 'Previous', 'zulf-e-raaz' ); ?>">‹</button>
			<div class="zer-video-track">
				<?php
				$videos = array(
					array( 'title' => 'Sarah\'s Hair Transformation', 'duration' => '1:24' ),
					array( 'title' => 'Ali\'s Review - 3 Month Results', 'duration' => '2:05' ),
					array( 'title' => 'Fatima\'s Honest Review', 'duration' => '0:58' ),
					array( 'title' => 'Complete Hair Care Routine', 'duration' => '3:12' ),
				);
				foreach ( $videos as $video ) :
				?>
					<div class="zer-video-card">
						<div class="zer-video-thumb">
							<button class="zer-video-play" aria-label="<?php echo esc_attr( sprintf( __( 'Play %s', 'zulf-e-raaz' ), $video['title'] ) ); ?>">
								<?php echo zer_svg_icon( 'play' ); ?>
							</button>
							<span class="zer-video-duration"><?php echo esc_html( $video['duration'] ); ?></span>
						</div>
						<h4><?php echo esc_html( $video['title'] ); ?></h4>
					</div>
				<?php endforeach; ?>
			</div>
			<button class="zer-carousel-next" aria-label="<?php esc_attr_e( 'Next', 'zulf-e-raaz' ); ?>">›</button>
		</div>
	</div>
</section>
