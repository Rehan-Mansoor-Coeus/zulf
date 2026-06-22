<?php
$hero_video = ZER_URI . '/assets/videos/hero.mp4';
$hero_poster = ZER_URI . '/assets/images/scraped/hero-poster.jpg';
$line_one    = zer_get_option( 'hero_headline', 'Everyday' );
$line_two    = zer_get_option( 'hero_tagline', 'Care' );
?>
<section class="sh-hero-fluid" id="zer-hero">
	<div class="sh-hero-media" aria-hidden="true">
		<video
			class="sh-hero-video"
			autoplay
			muted
			loop
			playsinline
			preload="auto"
			poster="<?php echo esc_url( $hero_poster ); ?>"
		>
			<source src="<?php echo esc_url( $hero_video ); ?>" type="video/mp4">
		</video>
	</div>
	<div class="zer-container sh-hero-fluid-inner">
		<h1 class="sh-hero-fluid-title">
			<em><?php echo esc_html( $line_one ); ?></em><br>
			<?php echo esc_html( $line_two ); ?>
		</h1>
	</div>
</section>
