<?php
/**
 * Homepage Q&A section editor.
 *
 * Creates an editable "Homepage Q&A" page in wp-admin: every question and
 * answer lives in its own editable block, so the section needs no code
 * changes. Existing "Homepage Q&A" pages are reused; the section stays
 * empty (with a placeholder note) until you publish that page.
 *
 * @package veleura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const VELEURA_QNA_PAGE_SLUG = 'homepage-qna';

/**
 * Fetch (and lazily create) the Homepage Q&A page, published or draft.
 */
function veleura_get_qna_page() {
	$page = get_page_by_path( VELEURA_QNA_PAGE_SLUG );
	if ( $page instanceof WP_Post ) {
		return $page;
	}

	$page_id = wp_insert_post( array(
		'post_title'   => __( 'Homepage Q&A', 'veleura' ),
		'post_name'    => VELEURA_QNA_PAGE_SLUG,
		'post_status'  => 'draft',
		'post_type'    => 'page',
		'comment_status' => 'closed',
	) );

	return $page_id ? get_post( $page_id ) : null;
}

/**
 * Parse the Q&A page content into question/answer pairs.
 *
 * Supported format, one per line (the page content is prefilled with it):
 *   Question text? | Answer text.
 */
function veleura_home_qna_items() {
	$items = array();
	$page  = veleura_get_qna_page();

	if ( $page && '' !== trim( (string) $page->post_content ) ) {
		$lines = preg_split( '/\r\n|\r|\n/', (string) $page->post_content );
		foreach ( (array) $lines as $line ) {
			$line = trim( $line );
			if ( '' === $line || 0 === strpos( $line, '<' ) ) {
				continue; // skip blank lines and HTML wrappers
			}
			$parts = explode( '|', $line, 2 );
			if ( 2 === count( $parts ) ) {
				$items[] = array(
					'q' => trim( $parts[0] ),
					'a' => trim( $parts[1] ),
				);
			}
		}
	}

	/**
	 * Filter homepage Q&A items.
	 */
	return apply_filters( 'veleura_home_qna_items', $items );
}

/**
 * Prefill the Q&A page content on first activation so the editor shows the
 * starter questions instead of an empty box.
 */
function veleura_activate_qna_page() {
	$page = veleura_get_qna_page();
	if ( $page && '' === trim( (string) $page->post_content ) ) {
		wp_update_post( array(
			'ID'           => $page->ID,
			'post_content' => implode( "\n", array(
				'Do you deliver across Pakistan? | Yes. VELEURA delivers nationwide. Free shipping applies when your eligible product total is greater than PKR 5,000.',
				'What payment methods can I use? | We plan to support Cash on Delivery, JazzCash, Easypaisa, and debit/credit cards. Payments are being finalised and will be enabled soon.',
				'When does free shipping apply? | When the eligible product total is strictly greater than PKR 5,000 — totals of PKR 5,000 or less do not qualify.',
				'Are bundle prices live? | Not yet. Bundle prices will appear once they are approved.',
			) ),
		) );
	}
}
add_action( 'after_switch_theme', 'veleura_activate_qna_page' );
