<?php
/**
 * Pattern: Product cards row — manual curation for any page.
 *
 * @package veleura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","backgroundColor":"white","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"64px","bottom":"64px"}}}} -->
<div class="wp-block-group alignfull has-white-background" style="padding-top:64px;padding-bottom:64px">

	<!-- wp:heading {"level":2,"textAlign":"center","style":{"typography":{"fontSize":"32px"},"spacing":{"margin":{"bottom":"40px"}}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:40px;font-size:32px"><?php esc_html_e( 'Handpicked For You', 'veleura' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:woocommerce/product-new {"columns":4,"rows":1} /-->

</div>
<!-- /wp:group -->
