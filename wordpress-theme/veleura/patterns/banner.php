<?php
/**
 * Pattern: Promotional image banner (replaceable image slot).
 *
 * @package veleura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull">
	<!-- wp:image {"align":"wide","sizeSlug":"full"} -->
	<figure class="wp-block-image alignwide size-full">
		<img src="" alt="<?php esc_attr_e( 'VELEURA promotional banner — replace this image', 'veleura' ); ?>" style="width:100%;height:320px;object-fit:cover;background:#f0f0f0;"/>
	</figure>
	<!-- /wp:image -->
</div>
<!-- /wp:group -->
