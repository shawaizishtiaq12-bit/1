<?php
/**
 * Pattern: Testimonials — pulls approved WooCommerce reviews.
 *
 * @package veleura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","backgroundColor":"white","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"96px","bottom":"96px"}}}} -->
<div class="wp-block-group alignfull has-white-background" style="padding-top:96px;padding-bottom:96px">

	<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"12px","fontWeight":"600","letterSpacing":"0.18em","textTransform":"uppercase"}}} -->
	<p class="has-text-align-center" style="font-size:12px;font-weight:600;letter-spacing:0.18em;text-transform:uppercase"><?php esc_html_e( 'Real Experiences', 'veleura' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":2,"textAlign":"center","style":{"typography":{"fontSize":"32px"},"spacing":{"margin":{"bottom":"48px"}}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:48px;font-size:32px"><?php esc_html_e( 'Customer Reviews', 'veleura' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:woocommerce/reviews-by-product /-->

</div>
<!-- /wp:group -->
