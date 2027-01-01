<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}


/**
 * Get HTML of translation edit modal
 *
 * @return string
 */
function wplng_translation_edit_modal_get_html() {

	$edit_link_template = add_query_arg(
		array(
			'post'   => 'WPLNG_TRANSLATION_ID',
			'action' => 'edit',
		),
		get_admin_url() . 'post.php'
	);

	$html  = '<dialog id="wplng-modal-edit-container" aria-labelledby="wplng-modal-title">';
	$html .= '<div id="wplng-modal-edit">';
	$html .= '<div id="wplng-modal-header">';
	$html .= '<div class="wplng-edit-heading">';
	$html .= '<span class="wplng-edit-brand">wpLingua</span>';
	$html .= '<h2 id="wplng-modal-title">' . esc_html__( 'Edit translation', 'wplingua' ) . '</h2>';
	$html .= '</div>';

	$html .= '<button type="button" id="wplng-modal-edit-show-all" aria-controls="wplng-translation-editor">';
	$html .= esc_html__( 'All languages', 'wplingua' );
	$html .= '</button>';

	$open  = esc_attr__( 'Open edit page', 'wplingua' );
	$close = esc_attr__( 'Close', 'wplingua' );
	$html .= '<a id="wplng-modal-edit-post" target="_blank" rel="noopener"';
	$html .= ' title="' . $open . '" aria-label="' . $open . '"';
	$html .= ' data-wplng-edit-template="' . esc_attr( $edit_link_template ) . '"></a>';
	$html .= '<button type="button" id="wplng-modal-edit-return"';
	$html .= ' title="' . $close . '" aria-label="' . $close . '"></button>';
	$html .= '</div>'; // End #wplng-modal-header

	$html .= '<div id="wplng-modal-edit-main">';
	$html .= '<div id="wplng-translation-editor"></div>';
	$html .= '</div>';

	$html .= '<div class="wplng-edit-actions">';
	$html .= '<span id="wplng-modal-edit-error" role="alert" hidden>' . esc_html__( 'Translation saving failed', 'wplingua' ) . '</span>';
	$html .= '<button type="button" id="wplng-modal-edit-cancel">' . esc_html__( 'Cancel', 'wplingua' ) . '</button>';
	$html .= '<button type="button" id="wplng-modal-edit-save" disabled>' . esc_html__( 'Save', 'wplingua' ) . '</button>';
	$html .= '</div>';
	$html .= '</div>'; // End #wplng-modal-edit
	$html .= '</dialog>';

	return $html;
}


/**
 * Send the translation editor HTML for AJAX call
 *
 * @return void
 */
function wplng_ajax_edit_modal() {

	/**
	 * Check and sanitize data
	 */

	if ( empty( $_POST['post_id'] )
		|| ! current_user_can( 'edit_post', absint( $_POST['post_id'] ) )
	) {
		wp_send_json_error( __( 'Invalid translation ID', 'wplingua' ) );
		return;
	}

	/**
	 * Get and check the translation post
	 */

	$translation_post = get_post( absint( $_POST['post_id'] ) );

	if ( empty( $translation_post ) ) {
		wp_send_json_error( __( 'Invalid translation post', 'wplingua' ) );
		return;
	}

	/**
	 * Get the translation editor HTML
	 */

	$data['wplng_edit_html'] = wplng_translation_editor_get_html(
		$translation_post
	);

	/**
	 * Send the translation editor HTML
	 */

	wp_send_json_success(
		wp_json_encode(
			$data,
			JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
		)
	);
}


/**
 * Save translation on AJAX call of modal edit
 *
 * Process the AJAX request to save a translation from modal edit,
 * validate and sanitize the input data, and call the function to
 * save the translation.
 *
 * @return void
 */
function wplng_ajax_save_modal() {

	/**
	 * Check and sanitize data
	 *
	 * Check that the post ID and current user can edit the post
	 * before attempting to save the translation.
	 */

	if ( empty( $_POST['post_id'] )
		|| ! current_user_can( 'edit_post', absint( $_POST['post_id'] ) )
	) {
		wp_send_json_error( __( 'Invalid translation ID', 'wplingua' ) );
		return;
	}

	/**
	 * Try to save the post
	 *
	 * Call the function to save the translation and store the result
	 * in variable $saved.
	 */

	$saved = wplng_translation_save_meta_boxes_data( absint( $_POST['post_id'] ) );

	/**
	 * Send AJAX success or error
	 *
	 * If the saving was successful, send a JSON success response.
	 * Otherwise, send a JSON error response with a message.
	 */

	if ( $saved ) {
		wp_send_json_success( null );
	} else {
		wp_send_json_error( __( 'Translation saving failed', 'wplingua' ) );
		return;
	}
}
