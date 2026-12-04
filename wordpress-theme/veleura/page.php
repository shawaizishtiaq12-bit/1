<?php
/**
 * Shop / archive page wrapper.
 *
 * @package veleura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="page-hero">
	<div class="wrap">
		<h1><?php echo esc_html( woocommerce_page_title( false ) ?: get_the_title() ); ?></h1>
	</div>
</section>

<div class="wrap">
	<?php woocommerce_content(); ?>
</div>

<?php get_footer(); ?>
