<?php
/**
 * Homepage: hero, featured products, bundles, Q&A accordion, newsletter.
 *
 * Every section is data-driven: product sections fill from WooCommerce
 * (after the product import), the Q&A section fills from the "Homepage Q&A"
 * page, and all headings are editable in Appearance → Customize →
 * VELEURA Homepage. Sections with no content yet simply don't render.
 *
 * @package veleura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$woo_active = class_exists( 'WooCommerce' );
?>

<section class="hero">
	<div class="wrap">
		<p class="eyebrow animate-fade-up"><?php esc_html_e( 'VELEURA · Premium Skincare', 'veleura' ); ?></p>
		<h1 class="animate-fade-up"><?php echo esc_html( get_theme_mod( 'veleura_hero_headline', __( 'Refined Skincare, Made for Pakistan', 'veleura' ) ) ); ?></h1>
		<p class="animate-fade-up"><?php echo esc_html( get_theme_mod( 'veleura_hero_subheading', __( 'Seven considered formulas — toners and serums that bring quiet, effective care to your daily routine.', 'veleura' ) ) ); ?></p>
		<div class="btn-row animate-fade-up">
			<?php if ( $woo_active ) : ?>
				<a class="btn btn-primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Shop Now', 'veleura' ); ?></a>
			<?php endif; ?>
			<a class="btn btn-secondary" href="<?php echo esc_url( home_url( '/bundles/' ) ); ?>"><?php esc_html_e( 'Discover Bundles', 'veleura' ); ?></a>
		</div>
	</div>
</section>

<?php if ( $woo_active ) : ?>

	<?php
	// Featured products: pulls whatever is flagged "featured" in WooCommerce.
	// Nothing featured yet (fresh import) → section is skipped entirely.
	$featured = new WP_Query( array(
		'post_type'      => 'product',
		'posts_per_page' => 6,
		'no_found_rows'  => true,
		'tax_query'      => array( array(
			'taxonomy' => 'product_visibility',
			'field'    => 'name',
			'terms'    => 'featured',
		) ),
	) );
	if ( $featured->have_posts() ) :
		?>
		<section class="section-pad">
			<div class="wrap">
				<div class="section-head">
					<div>
						<p class="eyebrow"><?php echo esc_html( get_theme_mod( 'veleura_featured_eyebrow', __( 'Bestsellers', 'veleura' ) ) ); ?></p>
						<h2 class="section-title"><?php echo esc_html( get_theme_mod( 'veleura_featured_title', __( 'Featured Products', 'veleura' ) ) ); ?></h2>
					</div>
					<a class="btn btn-secondary btn-sm" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'View All', 'veleura' ); ?></a>
				</div>
				<div class="product-grid">
					<?php
					while ( $featured->have_posts() ) {
						$featured->the_post();
						wc_get_template_part( 'content', 'product' );
					}
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; wp_reset_postdata(); ?>

	<?php
	// Bundles: pulls grouped products (the bundles in the import file).
	$bundles = new WP_Query( array(
		'post_type'      => 'product',
		'posts_per_page' => 3,
		'no_found_rows'  => true,
		'tax_query'      => array( array(
			'taxonomy' => 'product_type',
			'field'    => 'slug',
			'terms'    => 'grouped',
		) ),
	) );
	if ( $bundles->have_posts() ) :
		?>
		<section class="section-pad tone-mint">
			<div class="wrap">
				<div class="section-head">
					<div>
						<p class="eyebrow"><?php esc_html_e( 'Curated Sets', 'veleura' ); ?></p>
						<h2 class="section-title"><?php echo esc_html( get_theme_mod( 'veleura_bundles_title', __( 'Explore Our Bundles', 'veleura' ) ) ); ?></h2>
						<p class="section-intro"><?php esc_html_e( 'Complete routines, thoughtfully paired.', 'veleura' ); ?></p>
					</div>
					<a class="btn btn-secondary btn-sm" href="<?php echo esc_url( get_post_type_archive_link( 'product' ) ); ?>"><?php esc_html_e( 'All Bundles', 'veleura' ); ?></a>
				</div>
				<div class="product-grid">
					<?php
					while ( $bundles->have_posts() ) {
						$bundles->the_post();
						wc_get_template_part( 'content', 'product' );
					}
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; wp_reset_postdata(); ?>

<?php endif; ?>

<?php
// Q&A accordion: fills from the "Homepage Q&A" page (editable in wp-admin).
$qna_items = veleura_home_qna_items();
?>
<section class="section-pad">
	<div class="wrap">
		<div style="text-align:center; margin-bottom:40px;">
			<p class="eyebrow"><?php esc_html_e( 'Good to Know', 'veleura' ); ?></p>
			<h2 class="section-title"><?php echo esc_html( get_theme_mod( 'veleura_qna_title', __( 'Questions & Answers', 'veleura' ) ) ); ?></h2>
		</div>
		<div class="qna-list">
			<?php if ( empty( $qna_items ) ) : ?>
				<p style="text-align:center;color:var(--muted);"><?php esc_html_e( 'Questions and answers will appear here once added on the “Homepage Q&A” page.', 'veleura' ); ?></p>
			<?php else : ?>
				<?php foreach ( $qna_items as $item ) : ?>
					<details class="qna-item">
						<summary>
							<?php echo esc_html( $item['q'] ); ?>
							<span class="plus" aria-hidden="true">+</span>
						</summary>
						<p class="answer"><?php echo esc_html( $item['a'] ); ?></p>
					</details>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
</section>

<!-- Newsletter -->
<section class="newsletter section-pad">
	<div class="wrap inner">
		<h2><?php echo esc_html( get_theme_mod( 'veleura_newsletter_title', __( 'Join the VELEURA List', 'veleura' ) ) ); ?></h2>
		<p><?php esc_html_e( 'Be first to hear about launches, restocks and considered skincare guidance. Unsubscribe anytime.', 'veleura' ); ?></p>
		<?php
		// Renders your newsletter plugin's form (MailPoet, Mailchimp, etc.)
		// automatically once such a plugin is active; placeholder otherwise.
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
