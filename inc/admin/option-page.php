<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}


/**
 * Register wpLingua settings
 *
 * @return void
 */
function wplng_register_settings() {

	// WordPress clears omitted options on save. Keep both registration forms
	// independent of each other and of the existing site configuration.
	register_setting( 'wplng_request_key', 'wplng_request_free_key' );
	register_setting( 'wplng_register_key', 'wplng_api_key' );

	// Option page : Settings
	register_setting( 'wplng_settings', 'wplng_website_language' );
	register_setting( 'wplng_settings', 'wplng_website_flag' );
	register_setting( 'wplng_settings', 'wplng_target_languages' );
	register_setting( 'wplng_settings', 'wplng_translate_search' );
	register_setting( 'wplng_settings', 'wplng_load_in_progress' );
	register_setting( 'wplng_settings', 'wplng_sitemap_xml' );
	register_setting( 'wplng_settings', 'wplng_sitemap_xsl_override' );
	register_setting( 'wplng_settings', 'wplng_hreflang' );
	register_setting( 'wplng_settings', 'wplng_browser_language_redirect' );
	register_setting( 'wplng_settings', 'wplng_api_key' );

	// Translation engine and its API keys
	$engine_options = array_merge(
		array( 'wplng_translation_engine' ),
		array_column( wplng_get_external_translation_engines(), 'option' )
	);

	foreach ( $engine_options as $option ) {
		register_setting(
			'wplng_settings',
			$option,
			array(
				// A field absent from the submitted form is received as null:
				// keep its saved value (no wpLingua PRO)
				'sanitize_callback' => function ( $value ) use ( $option ) {
					return null === $value
						? get_option( $option, '' )
						: sanitize_text_field( $value );
				},
			)
		);
	}

	// Option page : Exclusions
	register_setting( 'wplng_exclusions', 'wplng_excluded_selectors' );
	register_setting( 'wplng_exclusions', 'wplng_excluded_url' );

	// Option page : Switcher
	register_setting( 'wplng_switcher', 'wplng_insert' );
	register_setting( 'wplng_switcher', 'wplng_theme' );
	register_setting( 'wplng_switcher', 'wplng_style' );
	register_setting( 'wplng_switcher', 'wplng_name_format' );
	register_setting( 'wplng_switcher', 'wplng_flags_style' );
	register_setting( 'wplng_switcher', 'wplng_custom_css' );

	// Option page : Dictionary
	register_setting( 'wplng_dictionary', 'wplng_dictionary_entries' );

	// Option page : Links & Medias
	register_setting( 'wplng_link_media', 'wplng_link_media_entries' );

	// Option page : Mail
	register_setting( 'wplng_mail', 'wplng_mail_enable' );
	register_setting( 'wplng_mail', 'wplng_mail_exclude_address' );
	register_setting( 'wplng_mail', 'wplng_mail_exclude_url' );
}


/**
 * Determine whether the current page is one of
 * wpLingua's hidden option pages.
 */
function wplng_is_wplingua_settings_page() {

	if ( empty( $_GET['page'] ) ) {
		return false;
	}

	return in_array(
		sanitize_key( $_GET['page'] ),
		array(
			'wplingua-settings',
			'wplingua-switcher',
			'wplingua-exclusions',
			'wplingua-dictionary',
			'wplingua-link-media',
			'wplingua-mail',
		),
		true
	);
}


/**
 * Return true if is a wpLingua Admin page
 *
 * @return bool Is a wpLingua Admin page
 */
function wplng_is_wplingua_admin_page() {

	global $pagenow;
	global $post;

	/**
	 * Check if is a wpLingua option page
	 */

	if ( 'admin.php' === $pagenow
		&& wplng_is_wplingua_settings_page()
	) {
		return true;
	}

	/**
	 * Check if is a translations or slugs admin list
	 */

	if (
		'edit.php' === $pagenow
		&& isset( $_GET['post_type'] )
		&& (
			$_GET['post_type'] === 'wplng_translation'
			|| $_GET['post_type'] === 'wplng_slug'
		)
	) {
		return true;
	}

	/**
	 * Check if is translations or slugs edition
	 */

	if (
		'post.php' === $pagenow
		&& isset( $post->post_type )
		&& (
			$post->post_type === 'wplng_translation'
			|| $post->post_type === 'wplng_slug'
		)
	) {
		return true;
	}

	return false;
}


/**
 * Add wpLingua admin menu when API Key is not registered
 *
 * @return void
 */
function wplng_create_menu_register() {

	add_menu_page(
		__( 'wpLingua: Register', 'wplingua' ),
		__( 'wpLingua', 'wplingua' ),
		'edit_posts',
		'wplingua-settings',
		'wplng_option_page_register',
		'dashicons-translation',
		31
	);
}


/**
 * Create wpLingua admin menu.
 */
function wplng_create_menu() {

	$data       = wplng_get_api_data();
	$main_icon  = 'dashicons-translation';
	$main_title = __( 'wpLingua', 'wplingua' );

	if ( ! empty( $data['plan'] )
		&& $data['plan'] !== 'FREE'
	) {
		$expired = ! empty( $data['expired'] );

		if ( $expired === true ) {
			$main_icon = 'dashicons-warning';
		} elseif ( ! is_plugin_active( 'wplingua-pro/wplingua-pro.php' ) ) {
			$main_icon = 'dashicons-info-outline';
		} else {
			$main_title = __( 'wpLingua PRO', 'wplingua' );
		}
	}

	/*
	 * Main wpLingua menu
	 */
	add_menu_page(
		__( 'wpLingua: Settings', 'wplingua' ),
		$main_title,
		'edit_posts',
		'wplingua-settings',
		'',
		$main_icon,
		31
	);

	/*
	 * Settings
	 *
	 * This is the visible entry used as the parent
	 * for all wpLingua option pages.
	 */
	add_submenu_page(
		'wplingua-settings',
		__( 'wpLingua: Settings', 'wplingua' ),
		__( 'Settings', 'wplingua' ),
		'edit_posts',
		'wplingua-settings',
		'wplng_option_page_settings'
	);

	/*
	 * Hidden option pages
	 *
	 * These pages remain registered as children of
	 * wplingua-settings, but their menu entries are
	 * hidden later with CSS.
	 */

	add_submenu_page(
		'wplingua-settings',
		__( 'wpLingua: Switcher', 'wplingua' ),
		__( 'Switcher', 'wplingua' ),
		'edit_posts',
		'wplingua-switcher',
		'wplng_option_page_switcher'
	);

	add_submenu_page(
		'wplingua-settings',
		__( 'wpLingua: Exclusion', 'wplingua' ),
		__( 'Exclusion', 'wplingua' ),
		'edit_posts',
		'wplingua-exclusions',
		'wplng_option_page_exclusions'
	);

	add_submenu_page(
		'wplingua-settings',
		__( 'wpLingua: Dictionary', 'wplingua' ),
		__( 'Dictionary', 'wplingua' ),
		'edit_posts',
		'wplingua-dictionary',
		'wplng_option_page_dictionary'
	);

	add_submenu_page(
		'wplingua-settings',
		__( 'wplingua: Links & Medias', 'wplingua' ),
		__( 'Links & Medias', 'wplingua' ),
		'edit_posts',
		'wplingua-link-media',
		'wplng_option_page_link_media'
	);

	add_submenu_page(
		'wplingua-settings',
		__( 'wplingua: Emails translation', 'wplingua' ),
		__( 'Emails translation', 'wplingua' ),
		'edit_posts',
		'wplingua-mail',
		'wplng_option_page_mail'
	);

	/*
	 * Visible custom post type pages
	 */

	add_submenu_page(
		'wplingua-settings',
		__( 'wpLingua: Website slugs', 'wplingua' ),
		__( 'Website slugs', 'wplingua' ),
		'edit_posts',
		'edit.php?post_type=wplng_slug',
		false
	);

	add_submenu_page(
		'wplingua-settings',
		__( 'wpLingua: Translations', 'wplingua' ),
		__( 'All translations', 'wplingua' ),
		'edit_posts',
		'edit.php?post_type=wplng_translation',
		false
	);
}


/**
 * Keep wpLingua as the active parent menu
 * on all wpLingua option pages.
 *
 * @param string $parent_file The current parent menu file.
 *
 * @return string The parent menu file.
 */
function wplng_option_page_parent_file( $parent_file ) {

	if ( wplng_is_wplingua_settings_page() ) {
		return 'wplingua-settings';
	}

	return $parent_file;
}


/**
 * Keep "Settings" as the active submenu
 * on all wpLingua option pages.
 *
 * @param string $submenu_file The current submenu file.
 *
 * @return string The submenu file.
 */
function wplng_option_page_submenu_file( $submenu_file ) {

	if ( wplng_is_wplingua_settings_page() ) {
		return 'wplingua-settings';
	}

	return $submenu_file;
}


/**
 * Color menu icons in some cases.
 *
 * Hide the option pages from the wpLingua submenu.
 *
 * The pages themselves remain registered in WordPress.
 * Therefore, they are still accessible directly by URL
 * and remain correctly associated with the wpLingua menu.
 */
function wplng_option_page_inline_style() {

	$css  = '<style id="wplng-option-page-inline-style">';
	$css .= '#adminmenu .wp-submenu a[href*="page=wplingua-switcher"], ';
	$css .= '#adminmenu .wp-submenu a[href*="page=wplingua-exclusions"], ';
	$css .= '#adminmenu .wp-submenu a[href*="page=wplingua-dictionary"], ';
	$css .= '#adminmenu .wp-submenu a[href*="page=wplingua-link-media"], ';
	$css .= '#adminmenu .wp-submenu a[href*="page=wplingua-mail"] {';
	$css .= 'display: none;';
	$css .= '}';
	$css .= '#toplevel_page_wplingua-settings .dashicons-warning::before {';
	$css .= 'color: #cc1818 !important;';
	$css .= '}';
	$css .= '#toplevel_page_wplingua-settings .dashicons-info-outline::before {';
	$css .= 'color: #f0b849 !important;';
	$css .= '}';
	$css .= '</style>';

	echo $css;
}


/** Return a decorative line icon from the settings UI. */
function wplng_settings_icon( $name ) {
	return '<span class="wplng-icon wplng-icon-' . esc_attr( $name ) . '" aria-hidden="true"></span>';
}


/** Print a settings section heading. */
function wplng_settings_heading( $icon, $title, $description ) {
	?>
	<div class="wplng-heading">
		<span class="wplng-tile"><?php echo wplng_settings_icon( $icon ); ?></span>
		<div>
			<h2><?php echo esc_html( $title ); ?></h2>
			<?php if ( '' !== $description ) : ?>
				<p><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php
}


/**
 * Print the shared option page header. Only forms with a global save action
 * supply an ID. Registration has no tabs until the site is connected.
 */
function wplng_settings_header( $title, $description, $form_id = '', $show_menu = true, $first_load = false ) {
	?>
	<header id="wplng-option-page-header">
		<div class="wplng-settings-hero">
			<div class="wplng-settings-hero-copy">
				<span class="wplng-settings-kicker">wpLingua &nbsp; / &nbsp; <?php esc_html_e( 'Settings', 'wplingua' ); ?></span>
				<h1 class="wplng-option-page-title"><?php echo esc_html( $title ); ?></h1>
				<p><?php echo esc_html( $description ); ?></p>
			</div>
			<?php if ( '' !== $form_id ) : ?>
				<button type="submit" form="<?php echo esc_attr( $form_id ); ?>" class="wplng-hero-save" 
				<?php
				if ( $first_load ) :
					?>
					style="display: none;"<?php endif; ?>>
					<?php echo wplng_settings_icon( 'check' ); ?>
					<?php esc_html_e( 'Save changes', 'wplingua' ); ?>
				</button>
			<?php endif; ?>
		</div>
		<?php
		if ( $show_menu ) {
			echo wplng_option_page_settings_menu( $first_load );
		}
		?>
	</header>
	<hr class="wp-header-end">
	<?php
}


/** Print the status and submit controls inside an option form. */
function wplng_settings_actions() {
	?>
	<div class="wplng-actions">
		<span class="wplng-status" role="status" data-unsaved="<?php esc_attr_e( 'Unsaved changes', 'wplingua' ); ?>">
			<?php if ( ! empty( $_GET['settings-updated'] ) ) : ?>
				<?php echo wplng_settings_icon( 'check' ); ?> <?php esc_html_e( 'Settings saved.' ); ?>
			<?php endif; ?>
		</span>
		<button type="submit" name="submit" id="submit"><?php echo wplng_settings_icon( 'check' ); ?> <?php esc_html_e( 'Save changes', 'wplingua' ); ?></button>
	</div>
	<?php
}


/**
 * Print an exclusion list and its examples. The field name doubles as the
 * control ID, as in the WordPress settings registration.
 */
function wplng_settings_exclusion_card( $name, $value, $icon, $title, $description, $label, $examples, $disabled = false ) {
	?>
	<section class="wplng-card">
		<?php wplng_settings_heading( $icon, $title, $description ); ?>
		<div class="wplng-rule-input">
			<label class="wplng-label" for="<?php echo esc_attr( $name ); ?>"><?php echo esc_html( $label ); ?></label>
			<textarea
				id="<?php echo esc_attr( $name ); ?>"
				name="<?php echo esc_attr( $name ); ?>"
				dir="ltr"
				rows="6"
				spellcheck="false"
				placeholder="<?php echo esc_attr( key( $examples ) ); ?>"
				<?php disabled( $disabled ); ?>
			><?php echo esc_textarea( $value ); ?></textarea>
		</div>
		<details class="wplng-rule-examples" open>
			<summary><?php esc_html_e( 'Examples', 'wplingua' ); ?></summary>
			<dl>
				<?php foreach ( $examples as $pattern => $meaning ) : ?>
					<dt><code dir="ltr"><?php echo esc_html( $pattern ); ?></code></dt>
					<dd><?php echo esc_html( $meaning ); ?></dd>
				<?php endforeach; ?>
			</dl>
		</details>
	</section>
	<?php
}


/** Show the same URL matching syntax on both exclusion forms. */
function wplng_settings_url_examples( $path ) {
	return array(
		'^' . $path . '$' => __( 'Exact path', 'wplingua' ),
		'^' . $path       => __( 'Path starts with this text', 'wplingua' ),
		$path . '$'       => __( 'Path ends with this text', 'wplingua' ),
		$path             => __( 'Path contains this text', 'wplingua' ),
	);
}


/** Return the tab navigation for the connected site's settings. */
function wplng_option_page_settings_menu( $display_none = false ) {
	$tabs = array(
		'wplingua-settings'   => array( 'settings', __( 'General settings', 'wplingua' ) ),
		'wplingua-switcher'   => array( 'switch', __( 'Language switcher', 'wplingua' ) ),
		'wplingua-exclusions' => array( 'filter', __( 'Exclusion', 'wplingua' ) ),
		'wplingua-dictionary' => array( 'book', __( 'Dictionary', 'wplingua' ) ),
		'wplingua-link-media' => array( 'image', __( 'Links & Medias', 'wplingua' ) ),
		'wplingua-mail'       => array( 'mail', __( 'Emails translation', 'wplingua' ) ),
	);

	$current_page = isset( $_GET['page'] ) && is_string( $_GET['page'] )
		? sanitize_key( wp_unslash( $_GET['page'] ) )
		: '';

	$style = $display_none ? ' style="display: none;"' : '';
	$html  = '<nav class="wplng-option-page-menu" aria-label="wpLingua"' . $style . '><ul>';
	foreach ( $tabs as $page => $tab ) {
		$url     = add_query_arg( 'page', $page, admin_url( 'admin.php' ) );
		$current = $page === $current_page ? ' aria-current="page"' : '';
		$html   .= '<li><a href="' . esc_url( $url ) . '"' . $current . '>';
		$html   .= wplng_settings_icon( $tab[0] ) . esc_html( $tab[1] );
		$html   .= '</a></li>';
	}

	return $html . '</ul></nav>';
}


/**
 * Customize the admin footer text displayed on wpLingua option pages.
 *
 * @param string $text The default footer text.
 * @return string The customized footer text for wpLingua pages.
 */
function wplng_admin_footer_text( $text ) {

	if ( wplng_is_wplingua_admin_page() ) {

		$text = '<span class="dashicons dashicons-heart" aria-hidden="true"></span> <span>';

		if ( empty( wplng_get_api_data() ) ) {
			$text .= esc_html__( 'Thank you for choosing wpLingua!', 'wplingua' );
		} else {
			$text .= sprintf(
				esc_html__( 'If you like wpLingua please leave us a %1$s rating. A huge thanks!', 'wplingua' ),
				'<a href="https://wordpress.org/support/plugin/wplingua/reviews/?filter=5" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr__( 'five stars', 'wplingua' ) . '">&#9733;&#9733;&#9733;&#9733;&#9733;</a>'
			);
		}
		$text .= '</span>';
	}

	return $text;
}


/**
 * Set custom update_footer text on wpLingua options pages
 *
 * @param string $text The default footer text to be modified.
 * @return string The customized footer text for wpLingua pages.
 */
function wplng_update_footer( $text ) {

	if ( wplng_is_wplingua_admin_page() ) {
		$text  = '<a href="https://wplingua.com/" target="_blank" rel="noopener noreferrer">';
		$text .= 'wplingua.com';
		$text .= '</a> ';
		$text .= '<a href="https://github.com/julien-jacob/wplingua" target="_blank" rel="noopener noreferrer">';
		$text .= 'GitHub';
		$text .= '</a> <span>wpLingua v';
		$text .= esc_html( WPLNG_PLUGIN_VERSION ) . '</span>';

		if ( defined( 'WPLNGPRO_PLUGIN_VERSION' ) ) {
			$text .= ' <span>wpLingua PRO v';
			$text .= esc_html( WPLNGPRO_PLUGIN_VERSION ) . '</span>';
		}
	}

	return $text;
}


/**
 * Add 'Settings' link on wpLingua in the plugin list
 *
 * @param array $settings
 * @return array
 */
function wplng_settings_link( $settings ) {

	$url = add_query_arg(
		'page',
		'wplingua-settings',
		get_admin_url() . 'admin.php'
	);

	$link  = '<a href="' . esc_url( $url ) . '">';
	$link .= esc_html__( 'Settings', 'wplingua' );
	$link .= '</a>';

	$settings[] = $link;

	return $settings;
}


/**
 * Redirect to the wpLingua settings page upon plugin activation.
 *
 * @param string $plugin The plugin file path that was activated.
 * @return void
 */
function wplng_plugin_activation_redirect( $plugin ) {

	if ( ! wp_doing_ajax() && WPLNG_PLUGIN_FILE === $plugin ) {
		wp_safe_redirect(
			admin_url( 'admin.php?page=wplingua-settings' )
		);
		exit();
	}
}


/**
 * Display a notice if the plugin is activate but not configured
 *
 * @return void
 */
function wplng_admin_notice_no_key_set() {

	$url = add_query_arg(
		'page',
		'wplingua-settings',
		get_admin_url() . 'admin.php'
	);

	$html  = '<div class="notice notice-info is-dismissible">';
	$html .= '<p style="font-weight: 600;">';
	$html .= '<span class="dashicons dashicons-translation"></span> ';
	$html .= esc_html__( 'wpLingua - Translation solution for multilingual website', 'wplingua' );
	$html .= '</p>';
	$html .= '<p>';
	$html .= esc_html__( 'wpLingua is installed, but not yet configured. You are just a few clicks away from making your website multilingual!', 'wplingua' );
	$html .= '<br> ';
	$html .= '<a href="' . esc_url( $url ) . '">';
	$html .= esc_html__( 'Go to the configuration page', 'wplingua' );
	$html .= '</a>';
	$html .= '</p>';
	$html .= '</div>';

	echo $html;
}


/**
 * Get the list of activated incompatible plugins
 *
 * @return array [Plugin name => Plugin file]
 */
function wplng_get_incompatible_plugins() {

	if ( ! function_exists( 'is_plugin_active' ) ) {
		require_once ABSPATH . '/wp-admin/includes/plugin.php';
	}

	/**
	 * Get incompatible plugins
	 */

	$incompatible_list = array(
		'Autoglot'                  => 'autoglot/autoglot.php',
		'Automatic Translator'      => 'auto-translate/auto-translate.php',
		'clonable'                  => 'clonable/clonable-wp.php',
		'ConveyThis Translate'      => 'conveythis-translate/index.php',
		'Falang'                    => 'falang/falang.php',
		'Google Translator'         => 'google-language-translator/google-language-translator.php',
		'Google Website Translator' => 'google-website-translator/google-website-translator.php',
		'Gtranslate'                => 'gtranslate/gtranslate.php',
		'Linguator'                 => 'translate-words/translate-wp-words.php',
		'linguise'                  => 'linguise/linguise.php',
		'localizejs'                => 'localizejs/localizejs.php',
		'Lokalise'                  => 'lokalise/lokalise.php',
		'Multilanguage'             => 'multilanguage/multilanguage.php',
		'Polylang'                  => 'polylang/polylang.php',
		'Translate Rocket'          => 'translate-rocket/translate-rocket.php',
		'Translate WP'              => 'translate/translatewp.php',
		'TranslatePress'            => 'translatepress-multilingual/index.php',
		'Universally'               => 'universally-language-translation-multilingual-tool/universally.php',
		'WEGLOT'                    => 'weglot/weglot.php',
		'WP Multilang'              => 'wp-multilang/wp-multilang.php',
		'WPML'                      => 'sitepress-multilingual-cms/sitepress.php',
	);

	$incompatible_detected = array();

	foreach ( $incompatible_list as $name => $file ) {
		if ( is_plugin_active( $file ) ) {
			$incompatible_detected[ $name ] = $file;
		}
	}

	return $incompatible_detected;
}


/**
 * Display a notice if an incompatible plugin is detected.
 *
 * @return void|string Outputs the admin notice or returns nothing if no conflicts are found.
 */
function wplng_admin_notice_incompatible_plugin() {

	$incompatible_plugins = wplng_get_incompatible_plugins();

	if ( empty( $incompatible_plugins ) ) {
		return;
	}

	$html  = '<div ';
	$html .= 'class="wplng-notice notice notice-error is-dismissible" ';
	$html .= 'style="background-color: rgba(255, 0, 0, .1);">';
	$html .= '<p style="font-weight: 600;">';
	$html .= '<span class="dashicons dashicons-translation"></span> ';
	$html .= esc_html__( 'wpLingua - Incompatible plugin detected', 'wplingua' );
	$html .= '</p>';
	$html .= '<p>';
	$html .= esc_html__( 'You have several translation plugins. This may result in unpredictable or incorrect behavior. For best results, use only one translation plugin at a time. These plugins can cause problems with wpLingua: ', 'wplingua' );

	$html .= '<ul style="list-style: disc; margin-left: 15px;">';
	foreach ( $incompatible_plugins as $name => $file ) {

		$deactivate_url = wp_nonce_url(
			add_query_arg(
				array(
					'action' => 'deactivate',
					'plugin' => urlencode( $file ),
				),
				get_admin_url() . 'plugins.php'
			),
			'deactivate-plugin_' . $file
		);

		$deactivate_title = sprintf(
			esc_html__( 'Deactivate plugin: %1$s', 'wplingua' ),
			$name
		);

		$html .= '<li>';
		$html .= '<strong>' . esc_html( $name ) . '</strong> | ';
		$html .= '<a ';
		$html .= 'href="' . esc_url( $deactivate_url ) . '" ';
		$html .= 'title="' . esc_attr( $deactivate_title ) . '">';
		$html .= esc_html__( 'Deactivate', 'wplingua' );
		$html .= '</a>';
		$html .= '</li>';
	}
	$html .= '</ul>';
	$html .= '</p>';

	$url_manage_plugins = add_query_arg(
		'plugin_status',
		'active',
		get_admin_url() . 'plugins.php'
	);

	$html .= '<a ';
	$html .= 'href="' . esc_url( $url_manage_plugins ) . '" ';
	$html .= 'class="button button-primary" ';
	$html .= 'style="margin-bottom: 10px;">';
	$html .= esc_html__( 'Manage active plugins', 'wplingua' );
	$html .= '</a>';

	$html .= '</div>'; // End .notice

	echo $html;
}


/**
 * Display a notice if is a multisite
 *
 * Note: wpLingua does not officially support multisite installations and
 * does not guarantee compatibility. Advanced users can bypass this
 * incompatibility check by returning true from the
 * `wplng_bypass_multisite_incompatibility` filter.
 *
 * @see apply_filters( 'wplng_bypass_multisite_incompatibility', false )
 *
 * @return void|string Outputs the admin notice if applicable, or returns void if no action is needed.
 */
function wplng_admin_notice_incompatible_multisite() {

	// Advanced users can bypass the multisite incompatibility notice by
	// returning true to this filter. Note that bypassing does NOT make
	// wpLingua officially compatible with multisite installations.
	if ( ! is_multisite()
		|| apply_filters( 'wplng_bypass_multisite_incompatibility', false )
	) {
		return;
	}

	$html  = '<div ';
	$html .= 'class="wplng-notice notice notice-error is-dismissible" ';
	$html .= 'style="background-color: rgba(255, 0, 0, .1);">';
	$html .= '<p style="font-weight: 600;">';
	$html .= '<span class="dashicons dashicons-translation"></span> ';
	$html .= esc_html__( 'wpLingua - Incompatible with multisite', 'wplingua' );
	$html .= '</p>';
	$html .= '<p>';
	$html .= esc_html__( 'wpLingua is not compatible with multisite.', 'wplingua' );
	$html .= '</p>';
	$html .= '</div>'; // End .notice

	echo $html;
}


/**
 * Display a notice if the WordPress installed in a subfolder
 *
 * @return void|string Outputs the admin notice if applicable, or returns void if no notice is needed.
 */
function wplng_admin_notice_incompatible_sub_folder() {

	if ( ! wplng_website_in_sub_folder() ) {
		return;
	}

	$html  = '<div ';
	$html .= 'class="wplng-notice notice notice-error is-dismissible" ';
	$html .= 'style="background-color: rgba(255, 0, 0, .1);">';
	$html .= '<p style="font-weight: 600;">';
	$html .= '<span class="dashicons dashicons-translation"></span> ';
	$html .= esc_html__( 'wpLingua - Incompatible with WordPress installed in a subfolder', 'wplingua' );
	$html .= '</p>';
	$html .= '<p>';
	$html .= esc_html__( 'wpLingua is not compatible with WordPress installed in a subfolder.', 'wplingua' );
	$html .= '</p>';
	$html .= '</div>'; // End .notice

	echo $html;
}


/**
 * Display a notice if the PHP version is incompatible
 *
 * @return void|string Outputs the admin notice if applicable, or returns void if no notice is required.
 */
function wplng_admin_notice_incompatible_php_version() {

	if ( version_compare( PHP_VERSION, WPLNG_PHP_MIN_VERSION ) >= 0 ) {
		return;
	}

	$html  = '<div ';
	$html .= 'class="wplng-notice notice notice-error is-dismissible" ';
	$html .= 'style="background-color: rgba(255, 0, 0, .1);">';
	$html .= '<p style="font-weight: 600;">';
	$html .= '<span class="dashicons dashicons-translation"></span> ';
	$html .= esc_html__( 'wpLingua - Incompatible PHP version', 'wplingua' );
	$html .= '</p>';
	$html .= '<p>';
	$html .= esc_html__( 'wpLingua is not compatible with your PHP version. wpLingua requires PHP 7.4 or higher.', 'wplingua' );
	$html .= '</p>';
	$html .= '</div>'; // End .notice

	echo $html;
}


/**
 * Check if the HTACCESS file contain code of another plugin who break translated pages
 *
 * @return bool HTACCESS file is valid for wpLingua
 */
function wplng_htaccess_is_valid() {

	$htaccess_path = ABSPATH . '.htaccess';

	if ( ! file_exists( $htaccess_path ) ) {
		return true;
	}

	$htaccess_content = file_get_contents( $htaccess_path );

	return ! (
		strpos( $htaccess_content, 'GTranslate' ) !== false
		|| strpos( $htaccess_content, 'LINGUISE' ) !== false
	);
}


/**
 * Display a notice if the HTACCESS file is incompatible
 *
 * @return void|string Outputs the admin notice if applicable, or returns void if no notice is required.
 */
function wplng_admin_notice_incompatible_htaccess() {

	$htaccess_path = ABSPATH . '.htaccess';

	if ( ! file_exists( $htaccess_path ) ) {
		return;
	}

	$htaccess_content = file_get_contents( $htaccess_path );
	$message          = '';

	if ( strpos( $htaccess_content, 'GTranslate' ) !== false ) {
		$message .= '### BEGIN GTranslate config ###' . PHP_EOL;
		$message .= '...' . PHP_EOL;
		$message .= '### END GTranslate config ###';
	} elseif ( strpos( $htaccess_content, 'LINGUISE' ) !== false ) {
		$message .= '#### LINGUISE DO NOT EDIT ####' . PHP_EOL;
		$message .= '...' . PHP_EOL;
		$message .= '#### LINGUISE DO NOT EDIT END ####';
	}

	if ( ! empty( $message ) ) {

		$html  = '<div ';
		$html .= 'class="wplng-notice notice notice-error is-dismissible" ';
		$html .= 'style="background-color: rgba(255, 0, 0, .1);">';
		$html .= '<p style="font-weight: 600;">';
		$html .= '<span class="dashicons dashicons-translation"></span> ';
		$html .= esc_html__( 'wpLingua - Incompatible HTACCESS file', 'wplingua' );
		$html .= '</p>';
		$html .= '<p>';
		$html .= esc_html__( 'It seems that a plugin was incorrectly deactivated and corrupted the site\'s HTACCESS file, preventing the correct redirection of translated pages. Please edit the ".htaccess" file located at the root of the site and delete the lines between :', 'wplingua' );
		$html .= '<pre style="border: 1px solid #c3c4c7; padding: 8px; background-color: rgba(0,0,0,.05);">';
		$html .= $message;
		$html .= '</pre>';
		$html .= '</p>';
		$html .= '</div>'; // End .notice

		echo $html;
	}
}


/**
 * Display a notice if the permalink structure is set to Plain
 *
 * @return void|string Outputs the admin notice if applicable, or returns void if no notice is required.
 */
function wplng_admin_notice_incompatible_plain_permalink() {

	if ( ! empty( get_option( 'permalink_structure' ) ) ) {
		return;
	}

	$url_permalinks = get_admin_url() . 'options-permalink.php';

	$html  = '<div ';
	$html .= 'class="wplng-notice notice notice-error is-dismissible" ';
	$html .= 'style="background-color: rgba(255, 0, 0, .1);">';
	$html .= '<p style="font-weight: 600;">';
	$html .= '<span class="dashicons dashicons-translation"></span> ';
	$html .= esc_html__( 'wpLingua - Incompatible permalink structure', 'wplingua' );
	$html .= '</p>';
	$html .= '<p>';
	$html .= esc_html__( 'wpLingua is not compatible with the "Plain" permalink structure. Please update your permalink settings to use "Post name" or "Custom Structure".', 'wplingua' );
	$html .= '</p>';
	$html .= '<a ';
	$html .= 'href="' . esc_url( $url_permalinks ) . '" ';
	$html .= 'class="button button-primary" ';
	$html .= 'style="margin-bottom: 10px;">';
	$html .= esc_html__( 'Manage permalink settings', 'wplingua' );
	$html .= '</a>';
	$html .= '</div>'; // End .notice

	echo $html;
}


/**
 * Get the link inviting the user to upgrade the plan, download the PRO plugin
 * or activate it, depending on the current situation.
 *
 * @param string $before HTML before the link.
 * @param string $after  HTML after the link.
 * @param string $class  CSS classes of the link.
 * @return string The HTML, or '' if there is nothing to invite the user to do.
 */
function wplng_get_pro_link( $before = '', $after = '', $class = '' ) {

	$data       = wplng_get_api_data();
	$pro_plugin = 'wplingua-pro/wplingua-pro.php';
	$target     = ' target="_blank" rel="noopener noreferrer"';

	if ( empty( $data['plan'] ) || $data['plan'] === 'FREE' ) {

		$url  = 'https://wplingua.com/pricing/';
		$text = __( 'wpLingua.com: Upgrade your plan', 'wplingua' );

	} elseif ( defined( 'WPLNGPRO_PLUGIN_VERSION' ) ) {

		return '';

	} elseif ( file_exists( WP_PLUGIN_DIR . '/' . $pro_plugin ) ) {

		if ( ! current_user_can( 'activate_plugin', $pro_plugin ) ) {
			return '';
		}

		$url    = wp_nonce_url(
			admin_url( 'plugins.php?action=activate&plugin=' . urlencode( $pro_plugin ) ),
			'activate-plugin_' . $pro_plugin
		);
		$text   = __( 'Activate wpLingua PRO plugin', 'wplingua' );
		$target = '';

	} else {

		$url  = 'https://wplingua.com/download/#pro';
		$text = __( 'wpLingua.com: Download PRO plugin', 'wplingua' );
	}

	$link  = '<a href="' . esc_url( $url ) . '"' . $target;
	$link .= ' class="' . esc_attr( $class ) . '">';
	$link .= esc_html( $text );
	$link .= '</a>';

	return $before . $link . $after;
}


/**
 * Display a notice related to the PRO plan on wpLingua admin pages
 * - Only for non free users (STARTER or PREMIUM plans)
 * - Only on wpLingua admin pages
 * - If the plan has expired: display an error notice inviting to renew it
 * - Otherwise, if the PRO plugin is not active: display a warning notice
 *   inviting to download or activate it
 *
 * @return void Outputs the admin notice if applicable, or nothing otherwise.
 */
function wplng_admin_notice_pro() {

	$data = wplng_get_api_data();

	if ( empty( $data['plan'] )
		|| $data['plan'] === 'FREE'
	) {
		return;
	}

	$expired = ! empty( $data['expired'] );

	if ( wplng_is_wplingua_admin_page() ) {

		if ( $expired === true ) {

			$html  = '<div';
			$html .= ' class="wplng-notice notice notice-error is-dismissible"';
			$html .= ' style="text-align: center;"';
			$html .= '>';
			$html .= '<p style="font-weight: 600; margin: 5px;">';
			$html .= '<span class="dashicons dashicons-translation"></span> ';
			$html .= esc_html__( 'wpLingua - Your plan has expired', 'wplingua' );
			$html .= '</p>';
			$html .= '<hr>';
			$html .= '<div style="margin: 15px auto 20px;">';
			$html .= '<p>';
			$html .= sprintf(
				wp_kses(
					/* translators: 1: plan name (STARTER or PREMIUM), 2: expiration date */
					__( 'Your <strong>wpLingua %1$s plan</strong> expired on <strong>%2$s</strong>. Your access to automatic translation services and PRO features has expired.', 'wplingua' ),
					array( 'strong' => array() )
				),
				esc_html( $data['plan'] ),
				esc_html( ! empty( $data['expiration'] ) ? $data['expiration'] : '' )
			);
			$html .= '</p>';
			$html .= '<br>';

			$html .= '<p>';
			$html .= wp_kses(
				__( 'Keep your website translated as you add new content. Renew your plan to restore automatic translations and all wpLingua PRO features. To renew your wpLingua plan, all you need is your API key, which is available under <strong>wpLingua ➔ Settings ➔ wpLingua API key</strong>.', 'wplingua' ),
				array( 'strong' => array() )
			);
			$html .= '</p>';

			$html .= '</div>';
			$html .= '<p>';
			$html .= '<a';
			$html .= ' href="https://wplingua.com/pricing/#choose-features"';
			$html .= ' target="_blank"';
			$html .= ' rel="noopener noreferrer"';
			$html .= ' class="button button-primary"';
			$html .= '>';
			$html .= esc_html__( 'wpLingua.com: Renew your plan', 'wplingua' );
			$html .= '</a>';
			$html .= '</p>';

			$html .= '</div>'; // End .notice

			echo $html;

		} elseif ( ! is_plugin_active( 'wplingua-pro/wplingua-pro.php' ) ) {

			$html  = '<div';
			$html .= ' class="wplng-notice notice notice-warning is-dismissible"';
			$html .= ' style="text-align: center;"';
			$html .= '>';
			$html .= '<p style="font-weight: 600; margin-bottom: 15px;">';
			$html .= '<span class="dashicons dashicons-translation"></span> ';
			$html .= esc_html__( 'wpLingua - Unlock PRO Features', 'wplingua' );
			$html .= '</p>';
			$html .= '<hr>';
			$html .= '<div style="margin: 15px 0 20px;">';
			$html .= '<p>';
			$html .= esc_html__( 'Extend wpLingua with additional features and advanced translation capabilities.', 'wplingua' );
			$html .= '</p>';
			$html .= '<p>';
			$html .= esc_html__( 'The features included with your wpLingua plan require the wpLingua PRO plugin.', 'wplingua' );
			$html .= '</p>';
			$html .= '</div>';
			$html .= wplng_get_pro_link( '<p>', '</p>', 'button button-primary' );

			$html .= '</div>'; // End .notice

			echo $html;
		}
	}
}
