<?php
/**
 * Homepage: hero, featured products, bundles, Q&A accordion, newsletter.
 *
 * @package veleura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="hero">
	<div class="wrap">
		<p class="eyebrow animate-fade-up"><?php esc_html_e( 'VELEURA · Premium Skincare', 'veleura' ); ?></p>
		<h1 class="animate-fade-up"><?php echo esc_html( get_theme_mod( 'veleura_hero_headline', __( 'Refined Skincare, Made for Pakistan', 'veleura' ) ) ); ?></h1>
		<p class="animate-fade-up"><?php echo esc_html( get_theme_mod( 'veleura_hero_subheading', __( 'Seven considered formulas — toners and serums that bring quiet, effective care to your daily routine.', 'veleura' ) ) ); ?></p>
		<div class="btn-row animate-fade-up">
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<a class="btn btn-primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Shop Now', 'veleura' ); ?></a>
			<?php endif; ?>
			<a class="btn btn-secondary" href="<?php echo esc_url( home_url( '/bundles/' ) ); ?>"><?php esc_html_e( 'Discover Bundles', 'veleura' ); ?></a>
		</div>
	</div>
</section>

<?php if ( class_exists( 'WooCommerce' ) ) : ?>

<section class="section-pad">
	<div class="wrap">
		<div class="section-head">
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Bestsellers', 'veleura' ); ?></p>
				<h2 class="section-title"><?php esc_html_e( 'Featured Products', 'veleura' ); ?></h2>
			</div>
			<a class="btn btn-secondary btn-sm" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'View All', 'veleura' ); ?></a>
		</div>
		<?php
		$featured = new WP_Query( array(
			'post_type'      => 'product',
			'posts_per_page' => 6,
			'tax_query'      => array( array(
				'taxonomy' => 'product_visibility',
				'field'    => 'name',
				'terms'    => 'featured',
			) ),
		) );
		if ( $featured->have_posts() ) {
			echo '<div class="product-grid">';
			while ( $featured->have_posts() ) {
				$featured->the_post();
				wc_get_template_part( 'content', 'product' );
			}
			wp_reset_postdata();
			echo '</div>';
		}
		?>
	</div>
</section>

<section class="section-pad tone-mint">
	<div class="wrap">
		<div class="section-head">
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Curated Sets', 'veleura' ); ?></p>
				<h2 class="section-title"><?php esc_html_e( 'Explore Our Bundles', 'veleura' ); ?></h2>
				<p class="section-intro"><?php esc_html_e( 'Complete routines, thoughtfully paired. Prices appear once approved.', 'veleura' ); ?></p>
			</div>
			<a class="btn btn-secondary btn-sm" href="<?php echo esc_url( home_url( '/bundles/' ) ); ?>"><?php esc_html_e( 'All Bundles', 'veleura' ); ?></a>
		</div>
		<?php
		$bundles = new WP_Query( array(
			'post_type'      => 'product',
			'posts_per_page' => 3,
			'tax_query'      => array( array(
				'taxonomy' => 'product_type',
				'field'    => 'slug',
				'terms'    => 'grouped',
			) ),
		) );
		if ( $bundles->have_posts() ) {
			echo '<div class="product-grid">';
			while ( $bundles->have_posts() ) {
				$bundles->the_post();
				wc_get_template_part( 'content', 'product' );
			}
			wp_reset_postdata();
			echo '</div>';
		}
		?>
	</div>
</section>

<?php endif; ?>

<!-- Q&A section -->
<section class="section-pad">
	<div class="wrap">
		<div style="text-align:center; margin-bottom:40px;">
			<p class="eyebrow"><?php esc_html_e( 'Good to Know', 'veleura' ); ?></p>
			<h2 class="section-title"><?php esc_html_e( 'Questions & Answers', 'veleura' ); ?></h2>
		</div>
		<div class="qna-list">
			<?php
			$qna_items = veleura_home_qna_items();
			if ( empty( $qna_items ) ) {
				echo '<p style="text-align:center;color:var(--muted);">' . esc_html__( 'Questions and answers will appear here once approved.', 'veleura' ) . '</p>';
			}
			foreach ( $qna_items as $item ) :
				?>
				<details class="qna-item">
					<summary>
						<?php echo esc_html( $item['q'] ); ?>
						<span class="plus" aria-hidden="true">+</span>
					</summary>
					<p class="answer"><?php echo esc_html( $item['a'] ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Newsletter -->
<section class="newsletter section-pad">
	<div class="wrap inner">
		<h2><?php esc_html_e( 'Join the VELEURA List', 'veleura' ); ?></h2>
		<p><?php esc_html_e( 'Be first to hear about launches, restocks and considered skincare guidance. Unsubscribe anytime.', 'veleura' ); ?></p>
		<?php
		// Replace the shortcode below with your newsletter plugin's form
		// (Mailchimp, MailPoet, etc.). It renders nothing if not present.
		if ( shortcode_exists( 'mailpoet' ) ) {
			echo do_shortcode( '[mailpoet_form id="1"]' );
		} else {
			echo '<form action="#" onsubmit="return false;"><input type="email" placeholder="' . esc_attr__( 'Your email address', 'veleura' ) . '" aria-label="' . esc_attr__( 'Email address', 'veleura' ) . '"><button class="btn btn-sm" type="submit">' . esc_html__( 'Subscribe', 'veleura' ) . '</button></form>';
			echo '<p class="consent">' . esc_html__( 'Connect a newsletter plugin (e.g. MailPoet) to activate this form — its form replaces this placeholder automatically.', 'veleura' ) . '</p>';
		}
		?>
	</div>
</section>

<?php get_footer(); ?>
