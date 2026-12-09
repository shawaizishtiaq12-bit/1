<?php
/**
 * Pattern: Bundles — grouped products auto-fill this grid.
 *
 * @package veleura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","backgroundColor":"grey-50","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"96px","bottom":"96px"}}}} -->
<div class="wp-block-group alignfull has-grey-50-background has-background" style="padding-top:96px;padding-bottom:96px">

	<!-- wp:columns {"style":{"spacing":{"margin":{"bottom":"40px"}}}} -->
	<div class="wp-block-columns" style="margin-bottom:40px">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px","fontWeight":"600","letterSpacing":"0.18em","textTransform":"uppercase"}}} -->
			<p style="font-size:12px;font-weight:600;letter-spacing:0.18em;text-transform:uppercase"><?php esc_html_e( 'Curated Sets', 'veleura' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"32px"}}} -->
			<h2 class="wp-block-heading" style="font-size:32px"><?php esc_html_e( 'Explore Our Bundles', 'veleura' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"14px"},"color":{"text":"#666666"}}} -->
			<p style="color:#666666;font-size:14px"><?php esc_html_e( 'Complete routines, thoughtfully paired.', 'veleura' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"bottom","width":"auto"} -->
		<div class="wp-block-column" style="flex-basis:auto">
			<!-- wp:paragraph {"align":"right"} -->
			<p class="has-text-align-right"><a href="/bundles"><?php esc_html_e( 'All Bundles', 'veleura' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:shortcode -->[products limit="3" columns="3" type="grouped"]<!-- /wp:shortcode -->

</div>
<!-- /wp:group -->
