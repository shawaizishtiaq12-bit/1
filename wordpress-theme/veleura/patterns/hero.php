<?php
/**
 * Pattern: Hero — headline, subheading, two pill CTAs.
 *
 * @package veleura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","backgroundColor":"white","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"96px","bottom":"96px"}}}} -->
<div class="wp-block-group alignfull has-white-background has-white-color has-text-color has-background" style="padding-top:96px;padding-bottom:96px">
	<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"12px","fontWeight":"600","letterSpacing":"0.22em","textTransform":"uppercase"}}} -->
	<p class="has-text-align-center" style="font-size:12px;font-weight:600;letter-spacing:0.22em;text-transform:uppercase"><?php esc_html_e( 'VELEURA · Premium Skincare', 'veleura' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":1,"textAlign":"center","style":{"typography":{"fontSize":"54px","fontWeight":"800","lineHeight":"1.2"},"spacing":{"margin":{"top":"16px","bottom":"20px"}}}} -->
	<h1 class="wp-block-heading has-text-align-center" style="margin-top:16px;margin-bottom:20px;font-size:54px;font-weight:800;line-height:1.2"><?php esc_html_e( 'Refined Skincare, Made for Pakistan', 'veleura' ); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"15px"},"color":{"text":"#666666"}}} -->
	<p class="has-text-align-center" style="color:#666666;font-size:15px"><?php esc_html_e( 'Seven considered formulas — toners and serums that bring quiet, effective care to your daily routine.', 'veleura' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"32px"}}}} -->
	<div class="wp-block-buttons" style="margin-top:32px">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/shop"><?php esc_html_e( 'Shop Now', 'veleura' ); ?></a></div>
		<!-- /wp:button -->
		<!-- wp:button {"className":"is-style-veleura-secondary"} -->
		<div class="wp-block-button is-style-veleura-secondary"><a class="wp-block-button__link wp-element-button" href="/bundles"><?php esc_html_e( 'Discover Bundles', 'veleura' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
