<?php
/**
 * Pattern: Shop by concern — four image cards with labels.
 *
 * @package veleura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$veleura_concerns = array(
	__( 'Hydration', 'veleura' ),
	__( 'Oil & Blemishes', 'veleura' ),
	__( 'Radiance', 'veleura' ),
	__( 'Even Tone', 'veleura' ),
);
?>
<!-- wp:group {"align":"full","backgroundColor":"grey-50","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"96px","bottom":"96px"}}}} -->
<div class="wp-block-group alignfull has-grey-50-background has-background" style="padding-top:96px;padding-bottom:96px">

	<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"12px","fontWeight":"600","letterSpacing":"0.18em","textTransform":"uppercase"}}} -->
	<p class="has-text-align-center" style="font-size:12px;font-weight:600;letter-spacing:0.18em;text-transform:uppercase"><?php esc_html_e( 'Find Your Focus', 'veleura' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":2,"textAlign":"center","style":{"typography":{"fontSize":"32px"},"spacing":{"margin":{"bottom":"48px"}}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:48px;font-size:32px"><?php esc_html_e( 'Shop by Skincare Concern', 'veleura' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":"20px"}}} -->
	<div class="wp-block-columns">
		<?php foreach ( $veleura_concerns as $veleura_label ) : ?>
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:image -->
			<figure class="wp-block-image">
				<a href="/shop">
					<img src="" alt="<?php echo esc_attr( sprintf( '%s — replaceable image', $veleura_label ) ); ?>" style="aspect-ratio:4/5;object-fit:cover;background:#f0f0f0;border-radius:24px;"/>
					<figcaption style="text-align:center;margin-top:12px;font-size:13px;font-weight:600;"><?php echo esc_html( $veleura_label ); ?></figcaption>
				</a>
			</figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->

</div>
<!-- /wp:group -->
