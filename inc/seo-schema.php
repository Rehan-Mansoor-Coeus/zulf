<?php
/**
 * SEO Schema Markup
 *
 * @package Zulf_e_Raaz
 */

defined( 'ABSPATH' ) || exit;

function zer_output_schema() {
	if ( function_exists( 'is_product' ) && is_product() ) {
		zer_product_schema();
	}

	if ( is_front_page() ) {
		zer_faq_schema();
		zer_organization_schema();
	}

	if ( function_exists( 'is_woocommerce' ) && ( is_shop() || is_product_category() ) ) {
		zer_breadcrumb_schema();
	}
}
add_action( 'wp_head', 'zer_output_schema', 99 );

function zer_product_schema() {
	$product = wc_get_product( get_queried_object_id() );
	if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
		return;
	}

	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Product',
		'name'        => $product->get_name(),
		'description' => wp_strip_all_tags( $product->get_short_description() ?: $product->get_description() ),
		'sku'         => $product->get_sku(),
		'image'       => wp_get_attachment_url( $product->get_image_id() ),
		'brand'       => array(
			'@type' => 'Brand',
			'name'  => 'Zulf e Raaz',
		),
		'offers'      => array(
			'@type'         => 'Offer',
			'url'           => get_permalink(),
			'priceCurrency' => get_woocommerce_currency(),
			'price'         => $product->get_price(),
			'availability'  => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
		),
	);

	if ( $product->get_average_rating() > 0 ) {
		$schema['aggregateRating'] = array(
			'@type'       => 'AggregateRating',
			'ratingValue' => $product->get_average_rating(),
			'reviewCount' => $product->get_review_count(),
		);
	}

	$reviews = get_comments( array(
		'post_id' => $product->get_id(),
		'status'  => 'approve',
		'type'    => 'review',
		'number'  => 5,
	) );

	if ( $reviews ) {
		$schema['review'] = array();
		foreach ( $reviews as $review ) {
			$rating = get_comment_meta( $review->comment_ID, 'rating', true );
			$schema['review'][] = array(
				'@type'         => 'Review',
				'author'        => array( '@type' => 'Person', 'name' => $review->comment_author ),
				'datePublished' => $review->comment_date,
				'reviewBody'    => $review->comment_content,
				'reviewRating'  => array(
					'@type'       => 'Rating',
					'ratingValue' => $rating ?: 5,
				),
			);
		}
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}

function zer_faq_schema() {
	$faqs = zer_get_default_faqs();
	$items = array();

	foreach ( $faqs as $faq ) {
		$items[] = array(
			'@type'          => 'Question',
			'name'           => $faq['question'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $faq['answer'],
			),
		);
	}

	$schema = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => $items,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}

function zer_breadcrumb_schema() {
	$items = array(
		array(
			'@type'    => 'ListItem',
			'position' => 1,
			'name'     => 'Home',
			'item'     => home_url( '/' ),
		),
	);

	if ( is_product_category() ) {
		$term = get_queried_object();
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => 2,
			'name'     => $term->name,
			'item'     => get_term_link( $term ),
		);
	} elseif ( is_shop() ) {
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => 2,
			'name'     => 'Shop',
			'item'     => wc_get_page_permalink( 'shop' ),
		);
	}

	$schema = array(
		'@context'        => 'https://schema.org',
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $items,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}

function zer_organization_schema() {
	$schema = array(
		'@context' => 'https://schema.org',
		'@type'    => 'Organization',
		'name'     => get_bloginfo( 'name' ),
		'url'      => home_url( '/' ),
		'logo'     => get_site_icon_url() ?: ZER_URI . '/assets/images/logo.svg',
		'sameAs'   => array_values( array_filter( array(
			zer_whatsapp_url(),
			zer_get_option( 'social_instagram' ),
			zer_get_option( 'social_facebook' ),
			zer_get_option( 'social_tiktok' ),
			zer_get_option( 'social_youtube' ),
		) ) ),
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}

function zer_get_default_faqs() {
	return array(
		array(
			'question' => __( 'How often should I use it?', 'zulf-e-raaz' ),
			'answer'   => __( 'For best results, apply our hair oil 2-3 times per week. Leave overnight and wash with our sulfate-free shampoo the next morning.', 'zulf-e-raaz' ),
		),
		array(
			'question' => __( 'Is it suitable for men?', 'zulf-e-raaz' ),
			'answer'   => __( 'Yes! Our products are formulated for all genders and work effectively on all hair types including thinning and receding hairlines.', 'zulf-e-raaz' ),
		),
		array(
			'question' => __( 'Is it suitable for women?', 'zulf-e-raaz' ),
			'answer'   => __( 'Absolutely. Our Ayurvedic formulas are gentle yet effective for women experiencing hair fall, dryness, or lack of shine.', 'zulf-e-raaz' ),
		),
		array(
			'question' => __( 'Does it help with hair fall?', 'zulf-e-raaz' ),
			'answer'   => __( 'Yes. Our herbal hair oils contain Amla, Rosemary, and Black Seed Oil — clinically proven ingredients that strengthen follicles and reduce hair fall.', 'zulf-e-raaz' ),
		),
		array(
			'question' => __( 'Is COD available?', 'zulf-e-raaz' ),
			'answer'   => __( 'Yes, Cash on Delivery is available nationwide across Pakistan. Pay when your order arrives at your doorstep.', 'zulf-e-raaz' ),
		),
	);
}
