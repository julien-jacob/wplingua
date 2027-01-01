<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}


/**
 * Version compiled option assets independently during development.
 */
function wplng_option_asset_version( $file ) {
	$path = WPLNG_PLUGIN_DIR . '/' . $file;
	return is_file( $path ) ? WPLNG_PLUGIN_VERSION . '.' . filemtime( $path ) : WPLNG_PLUGIN_VERSION;
}


/**
 * Load the common behavior and the stylesheet for exactly one settings screen.
 * Only screens with their own interactions need a second script.
 */
function wplng_enqueue_option_assets( $page, $has_script = true ) {
	$plugin = WPLNG_PLUGIN_DIR . '/wplingua.php';
	$handle = 'wplingua-option-' . $page;
	$common = 'assets/js/admin/option-page.js';
	$style  = 'assets/css/admin/option-page-' . $page . '.css';

	wp_enqueue_script(
		'wplingua-option',
		plugins_url( $common, $plugin ),
		array( 'jquery' ),
		wplng_option_asset_version( $common )
	);

	if ( $has_script ) {
		$script = 'assets/js/admin/option-page-' . $page . '.js';
		wp_enqueue_script(
			$handle,
			plugins_url( $script, $plugin ),
			array( 'wplingua-option' ),
			wplng_option_asset_version( $script )
		);
	}

	wp_enqueue_style(
		$handle,
		plugins_url( $style, $plugin ),
		array(),
		wplng_option_asset_version( $style )
	);
}


/**
 * Register wpLingua assets for option page : Settings
 *
 * @param string $hook
 * @return void
 */
function wplng_option_page_settings_assets( $hook ) {

	if ( ! is_admin()
		|| $hook !== 'toplevel_page_wplingua-settings'
	) {
		return;
	}

	// Refresh before choosing assets: a rejected key sends this page back to registration.
	$page = empty( wplng_get_api_data( true ) ) ? 'register' : 'settings';
	wplng_enqueue_option_assets( $page );
}


/**
 * Register wpLingua assets for option page : Register
 *
 * @param string $hook
 * @return void
 */
function wplng_option_page_register_assets( $hook ) {

	if ( ! is_admin()
		|| $hook !== 'toplevel_page_wplingua-settings'
	) {
		return;
	}

	wplng_enqueue_option_assets( 'register' );
}


/**
 * Register wpLingua assets for option page : Switcher
 *
 * @param string $hook The current admin page hook.
 * @return void
 */
function wplng_option_page_switcher_assets( $hook ) {

	if ( ! is_admin()
		|| ( $hook !== 'wplingua_page_wplingua-switcher'
			&& $hook !== 'wplingua-pro_page_wplingua-switcher'
		)
	) {
		return;
	}

	wplng_enqueue_option_assets( 'switcher' );

	wp_enqueue_script(
		'wplingua-script',
		plugins_url() . '/wplingua/assets/js/front.js',
		array(),
		WPLNG_PLUGIN_VERSION
	);

	wp_enqueue_style(
		'wplingua',
		plugins_url() . '/wplingua/assets/css/front.css',
		array(),
		WPLNG_PLUGIN_VERSION
	);

	/**
	 * Enqueue CSS and JS for the code editor
	 */

	if ( function_exists( 'wp_enqueue_code_editor' ) ) {
		$cm_settings               = array();
		$cm_settings['codeEditor'] = wp_enqueue_code_editor(
			array(
				'type'       => 'text/css',
				'codemirror' => array(
					'lineWrapping' => true,
				),
			)
		);

		wp_localize_script( 'jquery', 'cm_settings', $cm_settings );
		wp_enqueue_script( 'wp-theme-plugin-editor' );
		wp_enqueue_style( 'wp-codemirror' );
	}

	/**
	 * Add inline style for wpLingua custom CSS
	 */

	$custom_css = get_option( 'wplng_custom_css' );

	if ( ! empty( $custom_css )
		&& is_string( $custom_css )
	) {
		$custom_css = wp_strip_all_tags( $custom_css );
		// Prevent breaking out of the <style> context
		$custom_css = str_replace( '</style', '', $custom_css );
		wp_add_inline_style( 'wplingua', $custom_css );
	}
}


/**
 * Register wpLingua assets for option page : Exclusions
 *
 * @param string $hook
 * @return void
 */
function wplng_option_page_exclusions_assets( $hook ) {

	if ( ! is_admin()
		|| ( $hook !== 'wplingua_page_wplingua-exclusions'
			&& $hook !== 'wplingua-pro_page_wplingua-exclusions'
		)
	) {
		return;
	}

	wplng_enqueue_option_assets( 'exclusions', false );
}


/**
 * Register wpLingua assets for option page : Links & Medias
 *
 * @param string $hook
 * @return void
 */
function wplng_option_page_link_media_assets( $hook ) {

	if ( ! is_admin()
		|| ( $hook !== 'wplingua_page_wplingua-link-media'
			&& $hook !== 'wplingua-pro_page_wplingua-link-media'
		)
	) {
		return;
	}

	wplng_enqueue_option_assets( 'link-media' );
}


/**
 * Register wpLingua assets for option page : Dictionary
 *
 * @param string $hook
 * @return void
 */
function wplng_option_page_dictionary_assets( $hook ) {

	if ( ! is_admin()
		|| ( $hook !== 'wplingua_page_wplingua-dictionary'
			&& $hook !== 'wplingua-pro_page_wplingua-dictionary'
		)
	) {
		return;
	}

	wplng_enqueue_option_assets( 'dictionary' );

	wp_localize_script(
		'wplingua-option-dictionary',
		'wplngDictionaryAjax',
		array(
			'ajaxurl'          => admin_url( 'admin-ajax.php' ),
			'nonce'            => wp_create_nonce( 'wplng_dictionary_update_translations' ),
			'errorMessageAjax' => esc_html__( 'Error [0]: The AJAX call failed.', 'wplingua' ),
		)
	);
}


/**
 * Register wpLingua assets for option page : Mail translation
 *
 * @param string $hook
 * @return void
 */
function wplng_option_page_mail_assets( $hook ) {

	if ( ! is_admin()
		|| ( $hook !== 'wplingua_page_wplingua-mail'
			&& $hook !== 'wplingua-pro_page_wplingua-mail'
		)
	) {
		return;
	}

	wplng_enqueue_option_assets( 'mail', false );
}


/**
 * Register wpLingua assets on translations edit pages
 *
 * @return void
 */
function wplng_translation_edit_assets() {

	global $post_type;

	if ( 'wplng_translation' === $post_type ) {

		/**
		 * Enqueue jQuery
		 */

		wp_enqueue_script( 'jquery' );

		/**
		 * Enqueue wpLingua JS scripts
		 */

		wp_enqueue_script(
			'wplingua-edit-translation',
			plugins_url() . '/wplingua/assets/js/admin/edit-translation.js',
			array( 'jquery' ),
			wplng_option_asset_version( 'assets/js/admin/edit-translation.js' )
		);

		/**
		 * Localize script
		 */

		wp_localize_script(
			'wplingua-edit-translation',
			'wplngI18nTranslation',
			array(
				'ajaxUrl'         => admin_url( 'admin-ajax.php' ),
				'currentLanguage' => false,
				'message'         => array(
					'exitPage'             => esc_html__(
						'You are about to leave the page without saving your changes. They will be lost if you continue. Would you like to leave the page anyway?',
						'wplingua'
					),
					'exitEditorModal'      => '',
					'buttonSave'           => '',
					'buttonSaveInProgress' => '',
				),
			)
		);

		/**
		 * Enqueue wpLingua CSS styles
		 */

		wp_enqueue_style(
			'wplingua-edit-translation',
			plugins_url() . '/wplingua/assets/css/admin/edit-translation.css',
			array(),
			wplng_option_asset_version( 'assets/css/admin/edit-translation.css' )
		);

	}
}



/**
 * Register wpLingua assets on translations admin list
 *
 * @return void
 */
function wplng_translation_list_assets() {

	global $post_type;

	if ( 'wplng_translation' === $post_type ) {

		/**
		 * Enqueue wpLingua CSS styles
		 */

		wp_enqueue_style(
			'wplingua-list-translation',
			plugins_url() . '/wplingua/assets/css/admin/list-translation.css',
			array(),
			WPLNG_PLUGIN_VERSION
		);

	}
}


/**
 * Register wpLingua assets on slugs edit pages
 *
 * @return void
 */
function wplng_slug_edit_assets() {

	global $post_type;

	if ( 'wplng_slug' === $post_type ) {

		/**
		 * Enqueue jQuery
		 */

		wp_enqueue_script( 'jquery' );

		/**
		 * Enqueue wpLingua JS scripts
		 */

		wp_enqueue_script(
			'wplingua-edit-slug',
			plugins_url() . '/wplingua/assets/js/admin/edit-slug.js',
			array( 'jquery' ),
			wplng_option_asset_version( 'assets/js/admin/edit-slug.js' )
		);

		/**
		 * Localize script
		 */

		wp_localize_script(
			'wplingua-edit-slug',
			'wplngI18nSlug',
			array(
				'ajaxUrl'         => admin_url( 'admin-ajax.php' ),
				'currentLanguage' => false,
				'message'         => array(
					'exitPage'             => esc_html__(
						'You are about to leave the page without saving your changes. They will be lost if you continue. Would you like to leave the page anyway?',
						'wplingua'
					),
					'exitEditorModal'      => '',
					'buttonSave'           => '',
					'buttonSaveInProgress' => '',
				),
			)
		);

		/**
		 * Enqueue wpLingua CSS styles
		 */

		wp_enqueue_style(
			'wplingua-edit-slug',
			plugins_url() . '/wplingua/assets/css/admin/edit-slug.css',
			array(),
			wplng_option_asset_version( 'assets/css/admin/edit-slug.css' )
		);

	}
}


/**
 * Register wpLingua assets on slugs admin list
 *
 * @return void
 */
function wplng_slug_list_assets() {

	global $post_type;

	if ( 'wplng_slug' === $post_type ) {

		/**
		 * Enqueue wpLingua CSS styles
		 */

		wp_enqueue_style(
			'wplingua-list-slug',
			plugins_url() . '/wplingua/assets/css/admin/list-slug.css',
			array(),
			WPLNG_PLUGIN_VERSION
		);

	}
}


/**
 * Print wpLingua head script (JSON with all languages informations)
 *
 * @return void
 */
function wplng_inline_script_languages() {

	$languages       = array();
	$languages_allow = wplng_get_languages_allow();

	if ( ! empty( $languages_allow ) && is_array( $languages_allow ) ) {

		$language_website = wplng_get_language_website();

		if ( ! in_array( $language_website, $languages_allow, true ) ) {
			$languages_allow[] = $language_website;
		}

		$languages = $languages_allow;

	} else {
		$languages = wplng_get_languages_all();
	}

	?><script>var wplngAllLanguages = <?php echo wp_json_encode( $languages ); ?>;</script>
	<?php
}
