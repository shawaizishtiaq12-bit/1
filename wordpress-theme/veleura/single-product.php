<?php
/**
 * Single product page (WooCommerce).
 *
 * @package veleura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>

	<div class="wrap section-pad" style="display:grid; gap:48px; grid-template-columns:1fr;">
		<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'product-single', $post ); ?>>
			<?php
			/**
			 * WooCommerce single product hooks.
			 */
			do_action( 'woocommerce_before_single_product' );
			if ( function_exists( 'woocommerce_output_all_notices' ) ) {
				woocommerce_output_all_notices();
			}
			?>
			<div style="display:grid; gap:40px; grid-template-columns:1fr;" class="product-single-grid">
				<div>
					<?php woocommerce_show_product_images(); ?>
				</div>
				<div class="summary entry-summary">
					<?php woocommerce_output_all_notices(); ?>
					<?php do_action( 'woocommerce_single_product_summary' ); ?>
				</div>
			</div>
			<?php do_action( 'woocommerce_after_single_product' ); ?>
		</div>
	</div>

	<?php
endwhile;

get_footer();
