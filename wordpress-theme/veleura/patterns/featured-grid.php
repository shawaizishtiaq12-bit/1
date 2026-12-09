<?php
/**
 * Pattern: Featured product grid — auto-fills from starred (featured) products.
 *
 * @package veleura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"96px","bottom":"96px"}}},"backgroundColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-white-background" style="padding-top:96px;padding-bottom:96px">

	<!-- wp:columns {"style":{"spacing":{"margin":{"bottom":"40px"}}}} -->
	<div class="wp-block-columns" style="margin-bottom:40px">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px","fontWeight":"600","letterSpacing":"0.18em","textTransform":"uppercase"}}} -->
			<p style="font-size:12px;font-weight:600;letter-spacing:0.18em;text-transform:uppercase"><?php esc_html_e( 'Bestsellers', 'veleura' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"32px"}}} -->
			<h2 class="wp-block-heading" style="font-size:32px"><?php esc_html_e( 'Featured Products', 'veleura' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"bottom","width":"auto"} -->
		<div class="wp-block-column" style="flex-basis:auto">
			<!-- wp:paragraph {"align":"right"} -->
			<p class="has-text-align-right"><a href="/shop"><?php esc_html_e( 'View All', 'veleura' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:shortcode -->[products limit="6" columns="3" visibility="featured"]<!-- /wp:shortcode -->

</div>
<!-- /wp:group -->
