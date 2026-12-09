<?php
/**
 * Pattern: Q&A accordion — reflects the "Homepage Q&A" page content.
 *
 * @package veleura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","backgroundColor":"white","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"96px","bottom":"96px"}}}} -->
<div class="wp-block-group alignfull has-white-background" style="padding-top:96px;padding-bottom:96px">

	<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"12px","fontWeight":"600","letterSpacing":"0.18em","textTransform":"uppercase"}}} -->
	<p class="has-text-align-center" style="font-size:12px;font-weight:600;letter-spacing:0.18em;text-transform:uppercase"><?php esc_html_e( 'Good to Know', 'veleura' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":2,"textAlign":"center","style":{"typography":{"fontSize":"32px"},"spacing":{"margin":{"bottom":"48px"}}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:48px;font-size:32px"><?php esc_html_e( 'Questions & Answers', 'veleura' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:html -->
	<div class="qna-list">
		<?php
		$veleura_qna = veleura_home_qna_items();
		if ( empty( $veleura_qna ) ) {
			echo '<p style="text-align:center;color:#666;">' . esc_html__( 'Questions and answers will appear here once added on the “Homepage Q&A” page.', 'veleura' ) . '</p>';
		}
		foreach ( (array) $veleura_qna as $veleura_item ) :
			?>
			<details class="qna-item">
				<summary><?php echo esc_html( $veleura_item['q'] ); ?> <span class="plus" aria-hidden="true">+</span></summary>
				<p class="answer"><?php echo esc_html( $veleura_item['a'] ); ?></p>
			</details>
		<?php endforeach; ?>
	</div>
	<!-- /wp:html -->

</div>
<!-- /wp:group -->
