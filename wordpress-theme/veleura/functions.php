<?php
/**
 * VELEURA block theme functions.
 *
 * @package veleura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VELEURA_VERSION', '2.0.0' );

require_once get_template_directory() . '/inc-qna-editor.php';

/**
 * Block theme setup.
 */
function veleura_setup() {
	load_theme_textdomain( 'veleura', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'auto-updates' );

	// WooCommerce (works alongside Gutenberg templates).
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 600,
		'single_image_width'    => 1200,
		'product_grid'          => array( 'default_columns' => 4, 'min_columns' => 2, 'max_columns' => 6 ),
	) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	// Editor styles mirror the front-end (Montserrat + base colours).
	add_editor_style( 'assets/css/editor.css' );
}
add_action( 'after_setup_theme', 'veleura_setup' );

/**
 * Front-end assets: Montserrat + monochrome base styles that complement
 * theme.json (animations, pill buttons, placeholder shimmer, Woo overrides).
 */
function veleura_assets() {
	wp_enqueue_style( 'veleura-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'veleura-base', get_template_directory_uri() . '/assets/css/base.css', array(), VELEURA_VERSION );
}
add_action( 'wp_enqueue_scripts', 'veleura_assets' );

/**
 * Register block patterns (pre-assembled, editable sections).
 */
function veleura_register_patterns() {
	if ( ! function_exists( 'register_block_pattern_category' ) ) {
		return;
	}

	register_block_pattern_category( 'veleura', array( 'label' => __( 'VELEURA Sections', 'veleura' ) ) );

	$patterns = array(
		'veleura/hero'            => 'patterns/hero.php',
		'veleura/banner'          => 'patterns/banner.php',
		'veleura/featured-grid'   => 'patterns/featured-grid.php',
		'veleura/bundles'         => 'patterns/bundles.php',
		'veleura/brand-story'     => 'patterns/brand-story.php',
		'veleura/philosophy'      => 'patterns/philosophy.php',
		'veleura/testimonials'    => 'patterns/testimonials.php',
		'veleura/gallery'         => 'patterns/gallery.php',
		'veleura/qna'             => 'patterns/qna.php',
		'veleura/newsletter'      => 'patterns/newsletter.php',
		'veleura/concerns-grid'   => 'patterns/concerns-grid.php',
		'veleura/product-cards'   => 'patterns/product-cards.php',
	);

	foreach ( $patterns as $name => $file ) {
		$path = get_template_directory() . '/' . $file;
		if ( file_exists( $path ) ) {
			register_block_pattern( $name, require $path );
		}
	}
}
add_action( 'init', 'veleura_register_patterns' );

/**
 * Social links with inline SVG icons (WhatsApp, Instagram, Facebook, TikTok).
 * Used inside the footer/header template parts and patterns.
 *
 * @param string $variant 'light' (on dark) or 'dark' (on light).
 */
function veleura_social_links( $variant = 'light' ) {
	$links = array(
		'whatsapp'  => array( 'WhatsApp', get_theme_mod( 'veleura_whatsapp', '' ) ),
		'instagram' => array( 'Instagram', get_theme_mod( 'veleura_instagram', '' ) ),
		'facebook'  => array( 'Facebook', get_theme_mod( 'veleura_facebook', '' ) ),
		'tiktok'    => array( 'TikTok', get_theme_mod( 'veleura_tiktok', '' ) ),
	);

	$icons = array(
		'whatsapp'  => '<path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38a9.87 9.87 0 0 0 4.74 1.21h.01c5.46 0 9.9-4.45 9.9-9.91 0-2.65-1.03-5.14-2.9-7.01A9.83 9.83 0 0 0 12.04 2Zm0 18.15h-.01a8.2 8.2 0 0 1-4.19-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.2 8.2 0 0 1-1.26-4.38c0-4.54 3.7-8.23 8.25-8.23 2.2 0 4.27.86 5.82 2.42a8.18 8.18 0 0 1 2.41 5.83c0 4.54-3.7 8.22-8.23 8.22Zm4.52-6.16c-.25-.13-1.47-.72-1.69-.8-.23-.09-.4-.13-.56.12-.17.25-.64.8-.78.97-.15.17-.29.19-.54.06-.25-.12-1.05-.38-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.01-.38.11-.51.11-.11.25-.29.37-.43.12-.15.17-.25.25-.41.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.6.12.17 1.78 2.71 4.3 3.8.6.26 1.07.41 1.44.53.6.19 1.16.16 1.59.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.14-1.18-.06-.11-.22-.17-.47-.29Z"/>',
		'instagram' => '<path d="M12 2.16c3.2 0 3.58.01 4.85.07 3.25.15 4.77 1.69 4.92 4.92.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.15 3.23-1.66 4.77-4.92 4.92-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92C2.17 15.58 2.16 15.2 2.16 12s.01-3.58.07-4.85C2.38 3.92 3.9 2.38 7.15 2.23 8.42 2.17 8.8 2.16 12 2.16ZM12 0C8.74 0 8.33.01 7.05.07 2.7.27.27 2.69.07 7.05.01 8.33 0 8.74 0 12s.01 3.67.07 4.95c.2 4.36 2.62 6.78 6.98 6.98C8.33 23.99 8.74 24 12 24s3.67-.01 4.95-.07c4.35-.2 6.78-2.62 6.98-6.98.06-1.28.07-1.69.07-4.95s-.01-3.67-.07-4.95C23.73 2.7 21.31.27 16.95.07 15.67.01 15.26 0 12 0Zm0 5.84A6.16 6.16 0 1 0 18.16 12 6.16 6.16 0 0 0 12 5.84Zm0 10.15A4 4 0 1 1 16 12a4 4 0 0 1-4 3.99Zm6.4-11.85a1.44 1.44 0 1 0 1.44 1.44 1.44 1.44 0 0 0-1.44-1.44Z"/>',
		'facebook'  => '<path d="M24 12.07C24 5.4 18.63 0 12 0S0 5.4 0 12.07C0 18.1 4.39 23.09 10.13 24v-8.44H7.08v-3.49h3.05V9.41c0-3.02 1.79-4.7 4.53-4.7 1.31 0 2.68.24 2.68.24v2.97h-1.51c-1.49 0-1.96.93-1.96 1.89v2.26h3.33l-.53 3.49h-2.8V24C19.61 23.09 24 18.1 24 12.07Z"/>',
		'tiktok'    => '<path d="M16.6 5.82A4.28 4.28 0 0 1 15.54 3h-3.09v12.4a2.59 2.59 0 0 1-2.59 2.5c-1.42 0-2.6-1.16-2.6-2.6 0-1.4 1.15-2.55 2.56-2.55.28 0 .55.05.8.13V9.75a5.76 5.76 0 0 0-.8-.06c-3.17 0-5.76 2.59-5.76 5.76 0 3.16 2.59 5.74 5.76 5.74 3.16 0 5.74-2.58 5.74-5.74V9.01a7.35 7.35 0 0 0 4.3 1.38V7.3a4.3 4.3 0 0 1-3.46-1.48Z"/>',
	);

	$out = '<div class="social-links' . ( 'dark' === $variant ? ' on-light' : '' ) . '">';
	foreach ( $links as $key => $data ) {
		list( $label, $url ) = $data;
		if ( empty( $url ) ) {
			continue;
		}
		$href = $url;
		if ( 'whatsapp' === $key && 0 !== strpos( $url, 'http' ) ) {
			$href = 'https://wa.me/' . preg_replace( '/[^0-9]/', '', $url );
		}
		$out .= sprintf(
			'<a href="%1$s" target="_blank" rel="noreferrer" aria-label="%2$s"><svg viewBox="0 0 24 24" aria-hidden="true">%3$s</svg></a>',
			esc_url( $href ),
			esc_attr( $label ),
			$icons[ $key ]
		);
	}
	$out .= '</div>';

	if ( strpos( $out, '<a ' ) !== false ) {
		echo wp_kses_post( $out );
	}
}

/**
 * Customizer: social URLs (used by header/footer template parts via hook).
 */
function veleura_customizer( $wp_customize ) {
	$wp_customize->add_section( 'veleura_social', array(
		'title'    => __( 'VELEURA Social & Contact', 'veleura' ),
		'priority' => 30,
	) );

	$fields = array(
		'veleura_whatsapp'  => __( 'WhatsApp number (digits with country code)', 'veleura' ),
		'veleura_instagram' => __( 'Instagram URL', 'veleura' ),
		'veleura_facebook'  => __( 'Facebook URL', 'veleura' ),
		'veleura_tiktok'    => __( 'TikTok URL', 'veleura' ),
	);
	foreach ( $fields as $id => $label ) {
		$wp_customize->add_setting( $id, array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( $id, array(
			'label'   => $label,
			'section' => 'veleura_social',
			'type'    => 'text',
		) );
	}
}
add_action( 'customize_register', 'veleura_customizer' );

/**
 * Cart count helper for template parts.
 */
function veleura_cart_count() {
	return function_exists( 'WC' ) && null !== WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
}

/**
 * Shortcodes usable inside block templates and patterns.
 */
function veleura_register_shortcodes() {
	add_shortcode( 'veleura_cart_count', function () {
		return esc_html( (string) veleura_cart_count() );
	} );
	add_shortcode( 'veleura_social', function () {
		ob_start();
		veleura_social_links( 'light' );
		return ob_get_clean();
	} );
}
add_action( 'init', 'veleura_register_shortcodes' );

/**
 * Ensure WooCommerce pages keep working with block templates: fall back to
 * WooCommerce's own templates for cart/checkout/my account where needed.
 */
add_theme_support( 'block-template-parts' );
