<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}


/**
 * Redirect visitors on the original homepage using a cache-friendly inline script.
 */
function wplng_browser_language_redirect_js_only() {

	if ( current_user_can( 'edit_posts' )
		|| wplng_is_bot()
		|| ! is_front_page()
		|| ( wplng_get_language_website_id() !== wplng_get_language_current_id() )
	) {
		return;
	}

	$file = WPLNG_PLUGIN_DIR . '/assets/js/browser-redirect.js';
	if ( ! is_readable( $file ) ) {
		return;
	}

	$script = file_get_contents( $file );
	if ( empty( $script ) ) {
		return;
	}

	// Supply the target URLs directly when the site omits hreflang links.
	$urls = array();
	if ( ! get_option( 'wplng_hreflang', true ) ) {
		if ( ! wplng_url_is_translatable() ) {
			return;
		}

		foreach ( wplng_get_languages_target_ids() as $language_id ) {
			$urls[ $language_id ] = esc_url_raw( wplng_get_url_current_for_language( $language_id ) );
		}
	}

	$script = str_replace( '//# sourceMappingURL=browser-redirect.js.map', '', $script );

	echo '<script id="wplingua-browser-redirect-js"';
	echo ' data-cookie-path="' . esc_attr( COOKIEPATH ) . '"';
	echo ' data-urls="' . esc_attr( wp_json_encode( $urls ) ) . '">';
	echo rtrim( $script ) . '</script>';
}


/**
 * Redirect visitors using the language selected previously or their browser preference.
 */
function wplng_browser_language_redirect_php_js() {

	if ( current_user_can( 'edit_posts' ) || wplng_is_bot() ) {
		return;
	}

	$language_website_id = wplng_get_language_website_id();
	$language_current_id = wplng_get_language_current_id();

	// Remember an explicit visit to a translated page.
	if ( $language_website_id !== $language_current_id ) {
		wplng_browser_language_cookie_set( $language_current_id );
		return;
	}

	$redirect_language_id = wplng_browser_language_cookie_get();

	if ( $redirect_language_id === $language_website_id ) {
		return;
	}

	if ( false === $redirect_language_id && ! empty( $_SERVER['HTTP_ACCEPT_LANGUAGE'] ) ) {
		$header               = sanitize_text_field( wp_unslash( $_SERVER['HTTP_ACCEPT_LANGUAGE'] ) );
		$redirect_language_id = strtolower( substr( trim( $header ), 0, 2 ) );
	}

	// Check if the determined language is a valid target language.
	if ( empty( $redirect_language_id )
		|| ! in_array( $redirect_language_id, wplng_get_languages_target_ids(), true )
	) {
		wplng_browser_language_cookie_set( $language_website_id );
		return;
	}

	// Check if the URL to redirect is translatable.
	$url_to_redirect = wplng_get_url_current_for_language( $redirect_language_id );

	if ( $url_to_redirect === wplng_get_url_original() ) {
		wplng_browser_language_cookie_set( $language_website_id );
		return;
	}

	// Perform the redirection.
	wplng_browser_language_cookie_set( $redirect_language_id );
	if ( wp_safe_redirect( $url_to_redirect, 302 ) ) {
		exit;
	}
}


/**
 * @return string|false The preferred language ID, or false for a missing or invalid cookie.
 */
function wplng_browser_language_cookie_get() {
	if ( empty( $_COOKIE['wplingua-lang'] ) ) {
		return false;
	}

	$cookie = sanitize_text_field( wp_unslash( $_COOKIE['wplingua-lang'] ) );

	return wplng_is_valid_language_id( $cookie ) ? $cookie : false;
}


/**
 * Remember the visitor's language for 30 days.
 *
 * @param string $language_id Language ID.
 */
function wplng_browser_language_cookie_set( $language_id ) {
	setcookie(
		'wplingua-lang',
		$language_id,
		time() + 30 * DAY_IN_SECONDS,
		COOKIEPATH,
		COOKIE_DOMAIN
	);
}
