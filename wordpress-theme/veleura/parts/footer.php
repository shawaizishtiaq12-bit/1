<?php
/**
 * Footer template part: four columns + social icons + bottom bar.
 *
 * @package veleura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"tagName":"footer","className":"site-footer","layout":{"type":"constrained"}} -->
<footer class="wp-block-group site-footer">

	<!-- wp:columns {"style":{"spacing":{"padding":{"top":"64px","bottom":"64px"}}}} -->
	<div class="wp-block-columns" style="padding-top:64px;padding-bottom:64px;">

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"18px","letterSpacing":"0.22em","fontWeight":"800","textTransform":"uppercase"}}} /-->
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px"},"color":{"text":"rgba(255,255,255,0.7)"}}} -->
			<p style="color:rgba(255,255,255,0.7);font-size:13px"><?php esc_html_e( 'Premium skincare, considered for Pakistan. Toners, serums and curated sets for a refined daily routine.', 'veleura' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:html -->
			<div style="padding-top:8px;"><?php veleura_social_links( 'light' ); ?></div>
			<!-- /wp:html -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"13px"}}} -->
			<h3 style="font-size:13px"><?php esc_html_e( 'Shop', 'veleura' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px"}}} -->
			<p style="font-size:13px"><a href="<?php echo esc_url( class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Shop All', 'veleura' ); ?></a></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px"}}} -->
			<p style="font-size:13px"><a href="<?php echo esc_url( home_url( '/bundles/' ) ); ?>"><?php esc_html_e( 'Bundles', 'veleura' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"13px"}}} -->
			<h3 style="font-size:13px"><?php esc_html_e( 'Support', 'veleura' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px"}}} -->
			<p style="font-size:13px"><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact Us', 'veleura' ); ?></a></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px"}}} -->
			<p style="font-size:13px"><a href="<?php echo esc_url( home_url( '/faqs/' ) ); ?>"><?php esc_html_e( 'FAQs', 'veleura' ); ?></a></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px"}}} -->
			<p style="font-size:13px"><a href="<?php echo esc_url( home_url( '/shipping-returns/' ) ); ?>"><?php esc_html_e( 'Shipping & Returns', 'veleura' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"13px"}}} -->
			<h3 style="font-size:13px"><?php esc_html_e( 'Company', 'veleura' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px"}}} -->
			<p style="font-size:13px"><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About Us', 'veleura' ); ?></a></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px"}}} -->
			<p style="font-size:13px"><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'veleura' ); ?></a></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px"}}} -->
			<p style="font-size:13px"><a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>"><?php esc_html_e( 'Terms & Conditions', 'veleura' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

	<!-- wp:group {"className":"footer-bottom","layout":{"type":"flex","justifyContent":"space-between"},"style":{"spacing":{"padding":{"top":"24px","bottom":"24px"}}}} -->
	<div class="wp-block-group footer-bottom" style="padding-top:24px;padding-bottom:24px">
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}}} -->
		<p style="font-size:12px">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> VELEURA. <?php esc_html_e( 'All rights reserved.', 'veleura' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}}} -->
		<p style="font-size:12px"><?php esc_html_e( 'Delivering across Pakistan · Prices in Pakistani Rupees', 'veleura' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

</footer>
<!-- /wp:group -->
