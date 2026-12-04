<?php
/**
 * Header: sticky black bar, mega-menu nav, cart/account icons, mobile drawer
 * with social shortcuts at the bottom.
 *
 * @package veleura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'veleura' ); ?></a>

<header class="site-header">
	<div class="wrap header-inner">
		<button type="button" class="menu-toggle" id="veleura-menu-toggle" aria-label="<?php esc_attr_e( 'Open menu', 'veleura' ); ?>">&#9776;</button>

		<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				VELEURA
			<?php endif; ?>
		</a>

		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'veleura' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 2,
				) );
			}
			?>
		</nav>

		<div class="header-actions">
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<a class="icon-link" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'Cart', 'veleura' ); ?>">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l1.5 13h-15L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>
					<?php $count = veleura_cart_count(); ?>
					<?php if ( $count > 0 ) : ?><span class="cart-count"><?php echo esc_html( $count ); ?></span><?php endif; ?>
				</a>
			<?php endif; ?>
			<?php if ( get_option( 'woocommerce_myaccount_page' ) ) : ?>
				<a class="icon-link" href="<?php echo esc_url( get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) ); ?>" aria-label="<?php esc_attr_e( 'Account', 'veleura' ); ?>">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/></svg>
				</a>
			<?php endif; ?>
		</div>
	</div>
</header>

<!-- Mobile menu drawer -->
<div class="mobile-menu" id="veleura-mobile-menu" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'veleura' ); ?>">
	<div class="backdrop" data-veleura-close></div>
	<div class="panel">
		<div class="panel-head">
			<span class="site-logo" style="font-size:18px;">VELEURA</span>
			<button type="button" class="menu-toggle" data-veleura-close aria-label="<?php esc_attr_e( 'Close menu', 'veleura' ); ?>">&times;</button>
		</div>
		<nav aria-label="<?php esc_attr_e( 'Mobile', 'veleura' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 2,
				) );
			}
			?>
			<div style="border-top:1px solid rgba(255,255,255,0.1); margin:12px 0;"></div>
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<a href="<?php echo esc_url( get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) ); ?>"><?php esc_html_e( 'Account', 'veleura' ); ?></a>
			<?php endif; ?>
			<a href="<?php echo esc_url( home_url( '/faqs/' ) ); ?>"><?php esc_html_e( 'FAQs', 'veleura' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/shipping-returns/' ) ); ?>"><?php esc_html_e( 'Shipping & Returns', 'veleura' ); ?></a>
		</nav>
		<div class="social-block">
			<p class="label"><?php esc_html_e( 'Follow Us', 'veleura' ); ?></p>
			<?php veleura_social_links( 'light' ); ?>
		</div>
	</div>
</div>
