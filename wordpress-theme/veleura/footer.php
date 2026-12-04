<?php
/**
 * Footer: four-column grid with social icons in the brand column.
 *
 * @package veleura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="site-footer">
	<div class="wrap footer-grid">
		<div class="footer-about">
			<span class="site-logo" style="font-size:18px;">VELEURA</span>
			<p><?php esc_html_e( 'Premium skincare, considered for Pakistan. Toners, serums and curated sets for a refined daily routine.', 'veleura' ); ?></p>
			<div style="padding-top:8px;">
				<?php veleura_social_links( 'light' ); ?>
			</div>
		</div>

		<div>
			<h3><?php esc_html_e( 'Shop', 'veleura' ); ?></h3>
			<?php
			if ( has_nav_menu( 'footer_shop' ) ) {
				wp_nav_menu( array( 'theme_location' => 'footer_shop', 'container' => false, 'depth' => 1 ) );
			} else {
				echo '<ul>';
				if ( class_exists( 'WooCommerce' ) ) {
					echo '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Shop All', 'veleura' ) . '</a></li>';
				}
				echo '<li><a href="' . esc_url( home_url( '/bundles/' ) ) . '">' . esc_html__( 'Bundles', 'veleura' ) . '</a></li>';
				echo '</ul>';
			}
			?>
		</div>

		<div>
			<h3><?php esc_html_e( 'Support', 'veleura' ); ?></h3>
			<?php
			if ( has_nav_menu( 'footer_support' ) ) {
				wp_nav_menu( array( 'theme_location' => 'footer_support', 'container' => false, 'depth' => 1 ) );
			} else {
				echo '<ul>';
				echo '<li><a href="' . esc_url( home_url( '/contact/' ) ) . '">' . esc_html__( 'Contact Us', 'veleura' ) . '</a></li>';
				echo '<li><a href="' . esc_url( home_url( '/faqs/' ) ) . '">' . esc_html__( 'FAQs', 'veleura' ) . '</a></li>';
				echo '<li><a href="' . esc_url( home_url( '/shipping-returns/' ) ) . '">' . esc_html__( 'Shipping & Returns', 'veleura' ) . '</a></li>';
				echo '</ul>';
			}
			?>
		</div>

		<div>
			<h3><?php esc_html_e( 'Company', 'veleura' ); ?></h3>
			<?php
			if ( has_nav_menu( 'footer_company' ) ) {
				wp_nav_menu( array( 'theme_location' => 'footer_company', 'container' => false, 'depth' => 1 ) );
			} else {
				echo '<ul>';
				echo '<li><a href="' . esc_url( home_url( '/about/' ) ) . '">' . esc_html__( 'About Us', 'veleura' ) . '</a></li>';
				echo '<li><a href="' . esc_url( home_url( '/privacy-policy/' ) ) . '">' . esc_html__( 'Privacy Policy', 'veleura' ) . '</a></li>';
				echo '<li><a href="' . esc_url( home_url( '/terms/' ) ) . '">' . esc_html__( 'Terms & Conditions', 'veleura' ) . '</a></li>';
				echo '</ul>';
			}
			?>
		</div>
	</div>

	<div style="border-top:1px solid rgba(255,255,255,0.1);">
		<div class="wrap footer-bottom">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> VELEURA. <?php esc_html_e( 'All rights reserved.', 'veleura' ); ?></p>
			<p><?php esc_html_e( 'Delivering across Pakistan · Prices in Pakistani Rupees', 'veleura' ); ?></p>
		</div>
	</div>
</footer>

<script>
(function () {
	var menu = document.getElementById('veleura-mobile-menu');
	var toggle = document.getElementById('veleura-menu-toggle');
	if (!menu || !toggle) return;
	function open() { menu.classList.add('open'); document.body.style.overflow = 'hidden'; }
	function close() { menu.classList.remove('open'); document.body.style.overflow = ''; }
	toggle.addEventListener('click', open);
	menu.querySelectorAll('[data-veleura-close]').forEach(function (el) {
		el.addEventListener('click', close);
	});
	menu.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', close); });
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
})();
</script>

<?php wp_footer(); ?>
</body>
</html>
