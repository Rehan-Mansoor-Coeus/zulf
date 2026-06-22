<?php
if ( zer_get_option( 'announcement_enable', '1' ) !== '1' ) {
	return;
}
$messages = array_filter( array(
	zer_get_option( 'announcement_1', 'Nationwide Delivery — Rs. 250' ),
	zer_get_option( 'announcement_2', 'Cash On Delivery Available' ),
	zer_get_option( 'announcement_3', '30-Day Satisfaction Guarantee' ),
) );
if ( empty( $messages ) ) {
	return;
}
?>
<div class="zer-announcement-bar" id="zer-announcement">
	<div class="zer-announcement-track">
		<?php foreach ( $messages as $msg ) : ?>
			<span class="zer-announcement-item">
				<?php echo zer_svg_icon( 'check' ); ?>
				<?php echo esc_html( $msg ); ?>
			</span>
		<?php endforeach; ?>
		<?php foreach ( $messages as $msg ) : ?>
			<span class="zer-announcement-item" aria-hidden="true">
				<?php echo zer_svg_icon( 'check' ); ?>
				<?php echo esc_html( $msg ); ?>
			</span>
		<?php endforeach; ?>
	</div>
</div>
