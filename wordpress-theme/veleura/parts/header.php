<?php
/**
 * Header template part (block markup rendered via pattern-style PHP include).
 * Black sticky bar: logo, navigation with dropdowns, account/cart icons.
 *
 * @package veleura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"tagName":"header","className":"site-header","layout":{"type":"constrained"}} -->
<header class="wp-block-group site-header">
	<!-- wp:group {"className":"header-bar","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap"}} -->
	<div class="wp-block-group header-bar">
		<!-- wp:site-title {"level":0} /-->

		<!-- wp:navigation {"overlayBackgroundColor":"black","overlayTextColor":"white","className":"header-nav","ariaLabel":"<?php esc_attr_e( 'Primary', 'veleura' ); ?>"} -->
			<!-- wp:navigation-link {"label":"Home","url":"/","label/"} /-->
		<!-- /wp:navigation -->

		<!-- wp:group {"className":"header-icons","layout":{"type":"flex"}} -->
		<div class="wp-block-group header-icons">
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
			<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'Cart', 'veleura' ); ?>">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l1.5 13h-15L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>
				<?php $count = veleura_cart_count(); ?>
				<?php if ( $count > 0 ) : ?><span class="cart-count"><?php echo esc_html( $count ); ?></span><?php endif; ?>
			</a>
			<?php endif; ?>
			<?php if ( get_option( 'woocommerce_myaccount_page_id' ) ) : ?>
			<a href="<?php echo esc_url( get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) ); ?>" aria-label="<?php esc_attr_e( 'Account', 'veleura' ); ?>">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/></svg>
			</a>
			<?php endif; ?>
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</header>
<!-- /wp:group -->
