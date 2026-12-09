<?php
/**
 * Pattern: Product philosophy — four numbered pillars.
 *
 * @package veleura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$veleura_philosophy_defaults = array(
	__( 'Formulas built on well-studied, purposeful ingredients.', 'veleura' ),
	__( 'Transparent information, clearly approved by our team.', 'veleura' ),
	__( 'Quality at every step, from sourcing to packaging.', 'veleura' ),
	__( 'Made available across Pakistan with care.', 'veleura' ),
);
?>
<!-- wp:group {"align":"full","backgroundColor":"white","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"96px","bottom":"96px"}}}} -->
<div class="wp-block-group alignfull has-white-background" style="padding-top:96px;padding-bottom:96px">

	<!-- wp:heading {"level":2,"textAlign":"center","style":{"typography":{"fontSize":"32px"},"spacing":{"margin":{"bottom":"48px"}}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:48px;font-size:32px"><?php esc_html_e( 'Our Product Philosophy', 'veleura' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":"20px"}}} -->
	<div class="wp-block-columns">
		<?php foreach ( $veleura_philosophy_defaults as $veleura_i => $veleura_item ) : ?>
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"style":{"border":{"radius":"24px","width":"1px"},"spacing":{"padding":{"top":"28px","bottom":"28px","left":"28px","right":"28px"}},"backgroundColor":"grey-50"}} -->
			<div class="wp-block-group has-grey-50-background has-background" style="border-width:1px;border-radius:24px;padding:28px">
				<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px","fontWeight":"700"},"color":{"text":"#a6a6a6"}}} -->
				<p style="color:#a6a6a6;font-size:13px;font-weight:700"><?php echo esc_html( sprintf( '%02d', $veleura_i + 1 ) ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"fontSize":"14px","fontWeight":"600"},"spacing":{"margin":{"top":"12px"}}}} -->
				<p style="margin-top:12px;font-size:14px;font-weight:600"><?php echo esc_html( $veleura_item ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->

</div>
<!-- /wp:group -->
