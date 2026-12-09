<?php
/**
 * Pattern: Brand story — editorial split with replaceable image.
 *
 * @package veleura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","backgroundColor":"grey-50","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"96px","bottom":"96px"}}}} -->
<div class="wp-block-group alignfull has-grey-50-background has-background" style="padding-top:96px;padding-bottom:96px">

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"64px"}}}} -->
	<div class="wp-block-columns">

		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px","fontWeight":"600","letterSpacing":"0.18em","textTransform":"uppercase"}}} -->
			<p style="font-size:12px;font-weight:600;letter-spacing:0.18em;text-transform:uppercase"><?php esc_html_e( 'Our Story', 'veleura' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"32px"},"spacing":{"margin":{"top":"12px"}}}} -->
			<h2 class="wp-block-heading" style="margin-top:12px;font-size:32px"><?php esc_html_e( 'The VELEURA Story', 'veleura' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"14px"},"color":{"text":"#666666"},"spacing":{"margin":{"top":"16px"}}}} -->
			<p style="color:#666666;font-size:14px;margin-top:16px"><?php esc_html_e( 'VELEURA began with a simple belief: skincare should feel considered, calm and genuine. Replace this text with your own brand story under the editor.', 'veleura' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"28px"}}}} -->
			<div class="wp-block-buttons" style="margin-top:28px">
				<!-- wp:button {"className":"is-style-veleura-secondary"} -->
				<div class="wp-block-button is-style-veleura-secondary"><a class="wp-block-button__link wp-element-button" href="/about"><?php esc_html_e( 'About Us', 'veleura' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:image {"style":{"border":{"radius":"32px"}}} -->
			<figure class="wp-block-image has-custom-border">
				<img src="" alt="<?php esc_attr_e( 'Brand story image — replaceable', 'veleura' ); ?>" style="aspect-ratio:5/4;object-fit:cover;background:#f0f0f0;"/>
			</figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

</div>
<!-- /wp:group -->
