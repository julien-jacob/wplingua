<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}


/**
 * Modify dom for the list mode
 *
 * @param object $dom
 * @param array  $args
 * @return object $dom
 */
function wplng_dom_mode_list( $dom, $args ) {

	wplng_args_setup( $args );

	if ( $args['mode'] !== 'list'
		|| $args['load'] === 'progress'
		|| ! current_user_can( 'edit_posts' )
	) {
		return $dom;
	}

	$languages_target = wplng_get_languages_target();

	if ( empty( $languages_target ) ) {
		return $dom;
	}

	foreach ( $dom->find( 'body' ) as $element ) {
		if ( ! empty( $element->class ) ) {
			$element->class = $element->class . ' wplingua-list';
		} else {
			$element->class = 'wplingua-list';
		}
	}

	/**
	 * Add list assets
	 */

	$asset_url = add_query_arg(
		'ver',
		wplng_option_asset_version( 'assets/css/list.css' ),
		plugins_url() . '/wplingua/assets/css/list.css'
	);

	$asset  = '<link';
	$asset .= ' rel="stylesheet"';
	$asset .= ' id="wplingua-list-css"';
	$asset .= ' href="' . esc_url( $asset_url ) . '"';
	$asset .= ' type="text/css"';
	$asset .= '/>';

	foreach ( $dom->find( 'head' ) as $element ) {
		$element->innertext = $element->innertext . $asset;
	}

	$source = wplng_get_language_by_id( $args['language_source'] );
	$target = wplng_get_language_by_id( $args['language_target'] );

	$language_label = static function ( $language ) {
		$label = '<span class="wplng-list-language">';
		if ( ! empty( $language['flag'] ) ) {
			$label .= '<img src="' . esc_url( $language['flag'] ) . '" alt="">';
		}
		return $label . esc_html( $language['name'] ) . '</span>';
	};

	// Keep the target languages in the order configured in Settings.
	$html_switcher = '<nav id="wplng-modal-list-switcher" aria-label="' . esc_attr__( 'Translated languages', 'wplingua' ) . '">';
	foreach ( $languages_target as $language ) {
		if ( $language['id'] === $target['id'] ) {
			$html_switcher .= '<span aria-current="page">' . $language_label( $language ) . '</span>';
			continue;
		}

		$url = add_query_arg( 'wplng-mode', 'list', wplng_get_url_current_for_language( $language['id'] ) );
		$html_switcher .= '<a href="' . esc_url( $url ) . '">' . $language_label( $language ) . '</a>';
	}
	$html_switcher .= '</nav>';

	/**
	 * Return button
	 */

	$return_button  = '<a';
	$return_button .= ' href="' . esc_url( $args['url_current'] ) . '"';
	$return_button .= ' title="' . esc_attr__( 'Return on page', 'wplingua' ) . '"';
	$return_button .= ' class="wplng-button-icon wplng-button-return"';
	$return_button .= ' aria-label="' . esc_attr__( 'Return on page', 'wplingua' ) . '"></a>';

	/**
	 * Filter : Search
	 */

	$filter_search  = '<div class="wplng-filter">';
	$filter_search .= '<label for="wplng-filter-search">';
	$filter_search .= esc_html__( 'Search', 'wplingua' );
	$filter_search .= '</label>';
	$filter_search .= '<div class="wplng-filter-input">';
	$filter_search .= '<input type="search" id="wplng-filter-search" placeholder="' . esc_attr__( 'Search translations', 'wplingua' ) . '">';
	$filter_search .= '</div>';
	$filter_search .= '</div>'; // End .wplng-filter

	/**
	 * Filter : Status
	 */

	$filter_status  = '<div class="wplng-filter">';
	$filter_status .= '<label for="wplng-filter-status">';
	$filter_status .= esc_html__( 'Status', 'wplingua' );
	$filter_status .= '</label>';
	$filter_status .= '<div class="wplng-filter-select">';
	$filter_status .= '<select id="wplng-filter-status">';

	$filter_status .= '<option value="all">';
	$filter_status .= esc_html__( 'All', 'wplingua' );
	$filter_status .= '</option>';

	$filter_status .= '<option value="reviewed">';
	$filter_status .= esc_html__( 'Reviewed', 'wplingua' );
	$filter_status .= '</option>';

	$filter_status .= '<option value="unreviewed">';
	$filter_status .= esc_html__( 'Unreviewed', 'wplingua' );
	$filter_status .= '</option>';

	$filter_status .= '</select>';
	$filter_status .= '</div>'; // End .wplng-filter-select
	$filter_status .= '</div>'; // End .wplng-filter

	/**
	 * Filter : Order
	 */

	$filter_order  = '<div class="wplng-filter">';
	$filter_order .= '<label for="wplng-filter-order">';
	$filter_order .= esc_html__( 'Order', 'wplingua' );
	$filter_order .= '</label>';
	$filter_order .= '<div class="wplng-filter-select">';
	$filter_order .= '<select id="wplng-filter-order">';

	$filter_order .= '<option value="occurrence">';
	$filter_order .= esc_html__( 'Occurrence order', 'wplingua' );
	$filter_order .= '</option>';

	$filter_order .= '<option value="alphabetical-sources">';
	$filter_order .= esc_html__( 'Alphabetical - sources', 'wplingua' );
	$filter_order .= '</option>';

	$filter_order .= '<option value="alphabetical-translations">';
	$filter_order .= esc_html__( 'Alphabetical - translations', 'wplingua' );
	$filter_order .= '</option>';

	$filter_order .= '</select>';
	$filter_order .= '</div>'; // End .wplng-filter-select
	$filter_order .= '</div>'; // End .wplng-filter

	/**
	 * Modal
	 */

	$html  = '<div id="wplng-modal-container">';
	$html .= '<div id="wplng-modal" role="region" aria-labelledby="wplng-modal-title-text">';
	$html .= '<div class="wplng-list-hero">';
	$html .= '<div class="wplng-list-heading">';
	$html .= '<span class="wplng-list-brand">wpLingua</span>';
	$html .= '<h1 id="wplng-modal-title-text">' . esc_html__( 'All translations on page', 'wplingua' ) . '</h1>';
	$html .= '</div>';
	$html .= '<output id="wplng-list-count" aria-label="' . esc_attr__( 'Translations', 'wplingua' ) . '"></output>';
	$html .= $return_button;
	$html .= '</div>';

	$html .= $html_switcher;
	$html .= '<div class="wplng-list-card">';
	$html .= '<div class="wplng-list-toolbar">';
	$html .= '<div id="wplng-modal-filter">';
	$html .= $filter_search;
	$html .= $filter_status;
	$html .= $filter_order;
	$html .= '</div>'; // End #wplng-modal-filter

	$html .= '<div class="wplng-list-columns">';
	$html .= $language_label( $source );
	$html .= $language_label( $target );
	$html .= '<span class="wplng-list-status">' . esc_html__( 'Status', 'wplingua' ) . '</span>';
	$html .= '<button type="button" id="wplng-scroll-to-top" hidden';
	$html .= ' title="' . esc_attr__( 'Go to top', 'wplingua' ) . '"';
	$html .= ' aria-label="' . esc_attr__( 'Go to top', 'wplingua' ) . '">';
	$html .= '</button>';
	$html .= '</div>'; // End .wplng-list-columns
	$html .= '</div>'; // End .wplng-list-toolbar

	/**
	 * Extract SEO title and description
	 */

	$translations                = $args['translations'];
	$seo_title                   = '';
	$seo_description             = '';
	$translation_seo_title       = array();
	$translation_seo_description = array();

	foreach ( $dom->find( 'title' ) as $element ) {
		$seo_title = wplng_text_esc( $element->innertext );
		break;
	}

	foreach ( $dom->find( 'meta[name="description"]' ) as $element ) {
		if ( isset( $element->attr['content'] ) ) {
			$seo_description = wplng_text_esc( $element->attr['content'] );
			break;
		}
	}

	foreach ( $translations as $key => $translation ) {

		if ( empty( $translation['post_id'] )
			|| empty( $translation['source'] )
			|| empty( $translation['translation'] )
		) {
			continue;
		}

		if ( $seo_title === $translation['translation'] ) {
			$translation_seo_title        = $translation;
			$translation_seo_title['tag'] = __( 'SEO - Title:', 'wplingua' );
			unset( $translations[ $key ] );
		} elseif ( $seo_description === $translation['translation'] ) {
			$translation_seo_description        = $translation;
			$translation_seo_description['tag'] = __( 'SEO - Description:', 'wplingua' );
			unset( $translations[ $key ] );
		}
	}

	if ( ! empty( $translation_seo_description ) ) {
		$translations = array_merge(
			array( $translation_seo_description ),
			$translations
		);
	}

	if ( ! empty( $translation_seo_title ) ) {
		$translations = array_merge(
			array( $translation_seo_title ),
			$translations
		);
	}

	/**
	 * Make the Modal items
	 */

	$reviewed   = esc_attr__( 'Reviewed', 'wplingua' );
	$unreviewed = esc_attr__( 'Unreviewed', 'wplingua' );

	$html .= '<div id="wplng-modal-items">';

	$html .= '<p id="wplng-modal-no-item-found" role="status" style="display: none;">';
	$html .= esc_html__( 'No translation found.', 'wplingua' );
	$html .= '</p>'; // End #wplng-modal-no-item-found

	foreach ( $translations as $key => $translation ) {

		if ( empty( $translation['post_id'] )
			|| empty( $translation['source'] )
			|| empty( $translation['translation'] )
		) {
			continue;
		}

		$class = 'wplng-modal-item';

		if ( ! empty( $translation['review'] ) ) {
			$class .= ' wplng-is-review';
		}

		$html .= '<div class="' . esc_attr( $class ) . '"';
		$html .= ' data-wplng-post="' . esc_attr( $translation['post_id'] ) . '"';
		$html .= ' data-wplng-order="' . esc_attr( $key ) . '"';
		$html .= '>';

		$html .= '<div class="wplng-item-source" lang="' . esc_attr( $source['id'] ) . '" dir="' . esc_attr( $source['dir'] ) . '">';
		if ( ! empty( $translation['tag'] ) ) {
			$html .= '<span class="wplng-item-tag">' . esc_html( $translation['tag'] ) . '</span>';
		}
		$html .= '<span class="wplng-source-text" id="wplng-source-' . esc_attr( $key ) . '">' . esc_html( $translation['source'] ) . '</span>';
		$html .= '</div>';

		$html .= '<div class="wplng-item-translation" lang="' . esc_attr( $target['id'] ) . '" dir="' . esc_attr( $target['dir'] ) . '">';
		$html .= esc_html( $translation['translation'] );
		$html .= '</div>';

		$html .= '<div class="wplng-item-status" id="wplng-status-' . esc_attr( $key ) . '">';
		$html .= '<span class="wplng-reviewed" role="img" aria-label="' . $reviewed . '" title="' . $reviewed . '"></span>';
		$html .= '<span class="wplng-unreviewed" role="img" aria-label="' . $unreviewed . '" title="' . $unreviewed . '"></span>';
		$html .= '</div>';

		$html .= '<button type="button" class="wplng-button-icon wplng-edit-link"';
		$html .= ' title="' . esc_attr__( 'Edit this translation', 'wplingua' ) . '"';
		$html .= ' aria-label="' . esc_attr__( 'Edit this translation', 'wplingua' ) . '"';
		$html .= ' aria-describedby="wplng-source-' . esc_attr( $key ) . ' wplng-status-' . esc_attr( $key ) . '"';
		$html .= ' data-wplng-post="' . esc_attr( $translation['post_id'] ) . '"></button>';
		$html .= '</div>'; // End .wplng-modal-item
	}

	$html .= '</div>'; // End #wplng-modal-items
	$html .= '</div>'; // End .wplng-list-card
	$html .= '</div>'; // End #wplng-modal
	$html .= '</div>'; // End #wplng-modal-container

	/**
	 * Place the translation edit modale
	 */

	$html .= wplng_translation_edit_modal_get_html();

	foreach ( $dom->find( 'body' ) as $body ) {
		$body->innertext = $body->innertext . $html;
	}

	return $dom;
}
