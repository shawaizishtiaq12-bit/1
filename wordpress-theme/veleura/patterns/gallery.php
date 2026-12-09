<?php
/**
 * Pattern: Image gallery — six replaceable square slots.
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
	<p class="has-text-align-center" style="font-size:12px;font-weight:600;letter-spacing:0.18em;text-transform:uppercase"><?php esc_html_e( '@veleura.pk', 'veleura' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":2,"textAlign":"center","style":{"typography":{"fontSize":"32px"},"spacing":{"margin":{"bottom":"48px"}}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:48px;font-size:32px"><?php esc_html_e( 'Follow Our Visual Journal', 'veleura' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:gallery {"columns":3,"imageCrop":true,"style":{"spacing":{"blockGap":"12px"}}} -->
	<figure class="wp-block-gallery has-nested-images columns-3 is-cropped">
		<?php for ( $veleura_g = 0; $veleura_g < 6; $veleura_g++ ) : ?>
		<!-- wp:image {"style":{"border":{"radius":"16px"}}} -->
		<figure class="wp-block-image has-custom-border">
			<img src="" alt="<?php esc_attr_e( 'Gallery image slot — replace', 'veleura' ); ?>" style="aspect-ratio:1;object-fit:cover;background:#f0f0f0;"/>
		</figure>
		<!-- /wp:image -->
		<?php endfor; ?>
	</figure>
	<!-- /wp:gallery -->

</div>
<!-- /wp:group -->
