<?php
/**
 * Pattern: Newsletter band — switches to MailPoet form when active.
 *
 * @package veleura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","backgroundColor":"black","textColor":"white","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"96px","bottom":"96px"}}}} -->
<div class="wp-block-group alignfull has-black-background has-white-color has-text-color has-background" style="padding-top:96px;padding-bottom:96px">

	<!-- wp:heading {"level":2,"textAlign":"center","style":{"typography":{"fontSize":"32px"}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="font-size:32px"><?php esc_html_e( 'Join the VELEURA List', 'veleura' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"14px"},"color":{"text":"rgba(255,255,255,0.7)"}}} -->
	<p class="has-text-align-center" style="color:rgba(255,255,255,0.7);font-size:14px"><?php esc_html_e( 'Be first to hear about launches, restocks and considered skincare guidance. Unsubscribe anytime.', 'veleura' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:html -->
	<div style="max-width:480px;margin:32px auto 0;">
		<?php
		if ( shortcode_exists( 'mailpoet' ) ) {
			echo do_shortcode( '[mailpoet_form id="1"]' );
		} else {
			echo '<p style="text-align:center;font-size:12px;color:rgba(255,255,255,0.6);">' . esc_html__( 'Connect a newsletter plugin (e.g. MailPoet) to activate this form — its form replaces this note automatically.', 'veleura' ) . '</p>';
		}
		?>
	</div>
	<!-- /wp:html -->

</div>
<!-- /wp:group -->
