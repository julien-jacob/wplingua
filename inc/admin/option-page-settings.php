<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}


/**
 * Print HTML Option page : wpLingua Settings
 *
 * @return void
 */
function wplng_option_page_settings() {

	// The settings asset hook has already refreshed the API data.
	if ( empty( wplng_get_api_data() ) ) {
		wplng_option_page_register();
		return;
	}

	$is_first            = wplng_settings_part_first_use();
	$language_selectable = 'all' === wplng_get_api_language_website();
	?>
	<div class="wrap wplng-settings-screen">
		<?php
		wplng_settings_header(
			__( 'General settings', 'wplingua' ),
			__( 'Manage your languages, translations and SEO.', 'wplingua' ),
			'wplng-option-settings-form',
			true,
			$is_first
		);
		?>
		<form method="post" action="options.php" id="wplng-option-settings-form" <?php if ( $is_first ) : ?>style="display: none;"<?php endif; ?>>
			<?php
			settings_fields( 'wplng_settings' );
			do_settings_sections( 'wplng_settings' );
			?>

			<section class="wplng-card">
				<?php wplng_settings_heading( 'globe', __( 'Languages', 'wplingua' ), __( 'Choose your site language and translation targets.', 'wplingua' ) ); ?>
				<div class="wplng-language-grid" data-flag-base="<?php echo esc_url( plugins_url( 'assets/images/', WPLNG_PLUGIN_DIR . '/wplingua.php' ) ); ?>">
					<p class="wplng-label">
						<?php if ( $language_selectable ) : ?>
							<label for="wplng_website_language"><?php esc_html_e( 'Original website language', 'wplingua' ); ?></label>
						<?php else : ?>
							<?php esc_html_e( 'Original website language, defined by API key: ', 'wplingua' ); ?>
							<span title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>" wplng-help-box="#wplng-hb-language-website"></span>
						<?php endif; ?>
					</p>
					<div class="wplng-source"><?php wplng_settings_part_language_website( $language_selectable ); ?></div>
					<p class="wplng-label"><?php esc_html_e( 'Translated languages', 'wplingua' ); ?></p>
					<div class="wplng-targets"><?php wplng_settings_part_languages_target(); ?></div>
				</div>
			</section>

			<section class="wplng-card">
				<?php
				wplng_settings_heading( 'sliders', __( 'Features', 'wplingua' ), __( 'Configure how translations appear and are indexed.', 'wplingua' ) );
				wplng_settings_part_features();
				?>
			</section>

			<div class="wplng-connections">
				<section class="wplng-card wplng-flex-container">
					<?php
					wplng_settings_heading( 'key', __( 'API connection', 'wplingua' ), __( 'Manage your wpLingua API key.', 'wplingua' ) );
					wplng_settings_part_api_key();
					?>
				</section>
				<section class="wplng-card">
					<?php
					wplng_settings_heading( 'cpu', __( 'Translation engine', 'wplingua' ), __( 'Select the automatic translation provider.', 'wplingua' ) );
					wplng_settings_part_translation_engine();
					?>
				</section>
			</div>
			<?php wplng_settings_actions(); ?>
		</form>
	</div>
	<?php
}


/**
 * Print HTML subsection of Option page : wpLingua Settings - First use
 *
 * @return bool
 */
function wplng_settings_part_first_use() {

	if ( ! empty( get_option( 'wplng_website_language' ) )
		|| 'all' === wplng_get_api_language_website()
	) {
		return false;
	}

	update_option(
		'wplng_website_language',
		wplng_get_api_language_website()
	);

	$data = wplng_get_api_data();

	// Set option for target language

	if ( empty( $data['languages_target'][0] )
		|| count( $data['languages_target'] ) !== 1
	) {
		return false;
	}

	$language_target = wplng_get_language_by_id(
		$data['languages_target'][0]
	);

	if ( ! empty( $language_target ) ) {

		global $wplng_languages_target_simplified;
		$wplng_languages_target_simplified = array( $language_target );

		update_option(
			'wplng_target_languages',
			wp_json_encode(
				array( $language_target )
			)
		);

		update_option( 'wplng_flags_style', 'rectangular' );

	} else {
		return false;
	}

	// Enable default feature
	update_option( 'wplng_sitemap_xml', 1 );
	update_option( 'wplng_hreflang', 1 );
	update_option( 'wplng_load_in_progress', 1 );

	// Get URL for first registered language of front page
	$url_front_page_translated = wplng_url_translate(
		get_home_url(),
		$language_target['id']
	);

	$url_front_page_load = add_query_arg(
		array(
			'wplng-load' => 'disabled',
			'nocache'    => (string) time() . (string) rand( 100, 999 ),
		),
		$url_front_page_translated
	);

	?>
	<div class="wplng-notice notice notice-info" id="wplng-notice-first-loading-loading" data-wplng-url-first-load="<?php echo esc_url( $url_front_page_load ); ?>">
		<h2><span class="dashicons dashicons-update wplng-spin"></span> <?php esc_html_e( 'Your website is being translated and will be ready soon.', 'wplingua' ); ?></h2>
		<p><?php esc_html_e( 'In just a few seconds, your website will be multilingual, and search engines will be able to index these new pages. wpLingua detects all the texts on your pages and offers you a first automatically generated translation. All translations are editable: open the visual editor from the administration bar and edit them simply by clicking on the texts on your website.', 'wplingua' ); ?></p>
		<p><strong><?php esc_html_e( 'Translation progress: ', 'wplingua' ); ?> <span id="wplng-notice-first-loading-loading-percent">1 %</span></strong></p>
	</div>

	<div class="wplng-notice notice notice-success is-dismissible" id="wplng-notice-first-loading-loaded" style="display: none;">
		<h2>
			🎉 <?php esc_html_e( 'Your website is now multilingual!', 'wplingua' ); ?>
			<br>
			<?php esc_html_e( 'You can start visiting the translated version.', 'wplingua' ); ?>
		</h2>
		<p><?php esc_html_e( 'The first time a translated page is loaded, the translations are automatically generated and saved in the database. This may take some time (on first generation only) depending on the size of your content. This is why we advise you to browse your entire website for the first time in order to generate all the multilingual versions.', 'wplingua' ); ?></p>
		<p><?php esc_html_e( 'All translations are editable: open the visual editor from the administration bar and edit them simply by clicking on the texts on your website.', 'wplingua' ); ?></p>

		<a href="<?php echo esc_url( $url_front_page_translated ); ?>" target="_blank" rel="noopener noreferrer" class="button button-primary">
			<?php esc_html_e( 'Visit your multilingual website', 'wplingua' ); ?>
		</a>
	</div>
	<?php

	return true;
}


/**
 * Print HTML subsection of Option page : wpLingua Settings - Website language
 *
 * @param bool $language_selectable Whether the API key allows selecting the source language.
 * @return void
 */
function wplng_settings_part_language_website( $language_selectable ) {

	if ( $language_selectable ) {
		echo '<div class="wplng-source-control"><span id="wplng-website-language" aria-hidden="true"><img src="' . esc_url( wplng_get_language_website_flag() ) . '" id="wplng-website-flag" alt=""></span>';
	} else {
		// Keep the fixed language in the form for submission and the flag editor.
		echo '<div hidden>';
	}
	echo '<select id="wplng_website_language" name="wplng_website_language" class="wplng-width-full">';
	$website_language_saved = true;
	if ( empty( wplng_get_language_website_id() ) ) {
		$website_language_saved = false;
	} else {

		$website_language_id = wplng_get_language_website_id();
		$website_language    = wplng_get_language_by_id( $website_language_id );

		if ( ! empty( $website_language['id'] )
			&& ! empty( $website_language['name'] )
		) {
			echo '<option value="' . esc_attr( $website_language['id'] ) . '">';
			echo esc_html( $website_language['name'] );
			echo '</option>';
		} else {
			$website_language_saved = false;
		}
	}

	if ( ! $website_language_saved ) {
		echo '<option value="">';
		esc_html_e( 'Please choose an option', 'wplingua' );
		echo '</option>';
	}

	echo '</select>';
	echo '</div>';

	if ( ! $language_selectable ) {
		echo '<div class="wplng-help-box" id="wplng-hb-language-website">';
		echo '<p>';
		echo esc_html__( 'This is the language of your website, defined by the associated API key. Make sure your website language is also correctly set in WordPress options (Settings ➔ General ➔ Website Language).', 'wplingua' );
		echo '</p><hr><p>';
		echo esc_html__( 'If you have mistakenly selected the wrong language, you can delete the API key in the site options below and request a new API key.', 'wplingua' );
		echo '</p>';
		echo '</div>';
	}
	?>

	<div id="wplng-flags-radio-original-website-custom"><?php esc_html_e( 'Custom', 'wplingua' ); ?></div>

	<div id="wplng-website-language-box" class="<?php echo $language_selectable ? 'wplng-source-selectable' : ''; ?>">

		<div class="wplng-website-language-displayed">
			<?php if ( ! $language_selectable ) : ?>
			<div id="wplng-website-language" class="wplng-website-language-left">
				<img src="<?php echo esc_url( wplng_get_language_website_flag() ); ?>" id="wplng-website-flag" alt=""><?php echo isset( $website_language['name'] ) ? esc_html( $website_language['name'] ) : ''; ?>
			</div>
			<?php endif; ?>
			<div class="wplng-target-language-right">
				<a href="javascript:void(0);" id="wplng-website-lang-update-flag"><?php echo wplng_settings_icon( 'edit' ); ?> <?php esc_html_e( 'Edit', 'wplingua' ); ?></a>
			</div>
		</div>

		<div id="wplng-flag-website-container">
			<p><strong><?php esc_html_e( 'Flag to use for this language: ', 'wplingua' ); ?></strong></p>
			<p><span id="wplng-flags-radio-original-website"></span></p>

			<div id="wplng-website-flag-container">
				<hr>
				<p>
					<strong><?php esc_html_e( 'Custom flag URL for this language: ', 'wplingua' ); ?></strong>
				</p>
				<input type="url" name="wplng_website_flag" id="wplng_website_flag" value="<?php echo esc_url( wplng_get_language_website_flag() ); ?>"/>
			</div>
		</div>

	</div>
	<?php
}


/**
 * Print HTML subsection of Option page : wpLingua Settings - Languages target
 *
 * @return void
 */
function wplng_settings_part_languages_target() {

	$languages_target = wplng_get_languages_target_simplified();

	?>
	<div id="wplng-target-language-template">
		<div class="wplng-target-language">

			<div class="wplng-target-language-displayed">
				<div class="wplng-target-language-left">
					[FLAG][NAME]<span class="wplng-private-label"> <?php esc_html_e( '(Private)', 'wplingua' ); ?></span>
				</div>

				<div class="wplng-target-language-right">
					<a href="javascript:void(0);" class="wplng-target-lang-move-up" wplng-target-lang="[LANG]" title="<?php esc_attr_e( 'Move up', 'wplingua' ); ?>"><span class="dashicons dashicons-arrow-up-alt2"></span></a>
					<a href="javascript:void(0);" class="wplng-target-lang-move-down" wplng-target-lang="[LANG]" title="<?php esc_attr_e( 'Move down', 'wplingua' ); ?>"><span class="dashicons dashicons-arrow-down-alt2"></span></a>
					<a href="javascript:void(0);" class="wplng-target-lang-update-flag" wplng-target-lang="[LANG]"><?php echo wplng_settings_icon( 'edit' ); ?> <?php esc_html_e( 'Edit', 'wplingua' ); ?></a>
					<a href="javascript:void(0);" class="wplng-target-lang-remove" title="<?php esc_attr_e( 'Remove', 'wplingua' ); ?>" wplng-target-lang="[LANG]"><?php echo wplng_settings_icon( 'close' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Remove', 'wplingua' ); ?></span></a>
				</div>
			</div>

			<div class="wplng-flag-target-container" wplng-target-lang="[LANG]">
				<p><strong><?php esc_html_e( 'Flag to use for this language: ', 'wplingua' ); ?></strong></p>
				<p><span class="wplng-subflags-radio-target-website">[FLAGS_OPTIONS]</span></p>
				<div class="wplng-subflag-target-custom" wplng-target-lang="[LANG]">
					<hr>
					<p><strong><?php esc_html_e( 'Custom flag URL for this language: ', 'wplingua' ); ?></strong></p>
					[INPUT]
				</div>
				<br>
				<hr>
				<fieldset>
					[PRIVATE_INPUT]<label for="wplng-language-private-[LANG]"><strong><?php esc_html_e( 'Make this language private', 'wplingua' ); ?></strong></label>
					<p><?php esc_html_e( 'Private languages will only be visible to logged-in users with editing rights. This option allows administrators to pre-generate and correct translations before they are accessible to the public.', 'wplingua' ); ?></p>
				</fieldset>
			</div>
		</div>
	</div>

	<div id="wplng-target-languages-container">
		<div id="wplng-target-languages-list"></div>
		<textarea name="wplng_target_languages" id="wplng_target_languages"><?php echo esc_textarea( wp_json_encode( $languages_target ) ); ?></textarea>
	</div>

	<fieldset id="fieldset-add-target-language">

		<div id="wplng_add_new_target_language_message" style="display: none !important;"><?php esc_html_e( 'Important: space out the addition of new languages ​​by at least ten days and browse your site for the first time in the added languages. This promotes better indexing by search engines, reduces the load on your server and minimizes the risk of slowdowns on your site.', 'wplingua' ); ?></div>

		<div class="screen-reader-text">
			<label for="wplng_add_new_target_language">
				<strong><?php esc_html_e( 'Add new target Language: ', 'wplingua' ); ?></strong>
			</label>
		</div>


		<div class="wplng-control-row">
			<select id="wplng_add_new_target_language" name="wplng_add_new_target_language"></select>
			<a class="button button-primary wplng-icon-button" id="wplng-target-lang-add" title="<?php esc_html_e( 'Add language', 'wplingua' ); ?>" href="javascript:void(0);">
				<?php echo wplng_settings_icon( 'plus' ); ?> <?php esc_html_e( 'Add language', 'wplingua' ); ?>
			</a>
		</div>
	</fieldset>

	<div class="wplng-upgrade">
		<?php esc_html_e( 'Access more target languages by upgrading your API key.', 'wplingua' ); ?>
		<span title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>" wplng-help-box="#wplng-hb-language-adding"></span>
	</div>

	<div class="wplng-help-box wplng-spacing-top" id="wplng-hb-language-adding">
		<p>
		<?php

		echo '<strong>';
		echo esc_html__( 'Available languages: ', 'wplingua' );
		echo '</strong>';
		echo '<br>';

		$languages_all     = wplng_get_languages_all();
		$last_language_key = count( $languages_all ) - 1;

		foreach ( $languages_all as $key => $language ) {
			echo esc_html( $language['name'] );
			if ( $key !== $last_language_key ) {
				echo '&nbsp;- ';
			}
		}
		?>
		</p>

		<?php echo wplng_get_pro_link( '<hr><p>', '</p>' ); ?>
	</div>
	<?php
}


function wplng_settings_part_features() {

	$api_features    = wplng_get_api_feature();
	$pro_is_enable   = function_exists( 'wplngpro_is_enable' ) && wplngpro_is_enable();
	$search_is_allow = $pro_is_enable && in_array( 'search', $api_features );

	// Disabled fields are not submitted: send the saved values to keep them
	if ( ! $pro_is_enable ) {
		$pro_options = array(
			'wplng_sitemap_xml'               => get_option( 'wplng_sitemap_xml', 1 ),
			'wplng_sitemap_xsl_override'      => get_option( 'wplng_sitemap_xsl_override' ),
			'wplng_translate_search'          => get_option( 'wplng_translate_search' ),
			'wplng_browser_language_redirect' => get_option( 'wplng_browser_language_redirect', 'disable' ),
		);

		foreach ( $pro_options as $name => $value ) {
			echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '"/>';
		}
	}

	// ------------------------------------------------------------------------
	// Feature part: SEO
	// ------------------------------------------------------------------------

	?>
	<div class="wplng-feature-grid">
	<section class="wplng-feature-group">
		<h3><?php echo wplng_settings_icon( 'chart' ); ?> <?php esc_html_e( 'SEO & indexing', 'wplingua' ); ?></h3>

	<hr>

	<fieldset>
		<input type="checkbox" id="wplng_hreflang" name="wplng_hreflang" value="1" <?php checked( 1, get_option( 'wplng_hreflang', 1 ), true ); ?>/>
		<label for="wplng_hreflang"><?php esc_html_e( 'Hreflang tags', 'wplingua' ); ?><small><?php esc_html_e( 'Add alternate language links.', 'wplingua' ); ?></small></label>
		<span title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>" wplng-help-box="#wplng-hb-feature-hreflang"></span>
	</fieldset>

	<div class="wplng-help-box wplng-spacing-bottom" id="wplng-hb-feature-hreflang">
		<p><?php esc_html_e( 'This option automatically adds hreflang tags to your pages that are available in multiple languages.', 'wplingua' ); ?></p>
		<hr>
		<p><?php esc_html_e( 'Hreflang tags are HTML metadata used to indicate the URLs of each language version of a page. They are not visible to visitors, but they allow search engines (Google, Bing, etc.) to identify the multilingual structure of the site and display the correct version according to the user\'s language.', 'wplingua' ); ?></p>
	</div>

	<fieldset>
		<input type="checkbox" id="wplng_sitemap_xml" name="wplng_sitemap_xml" value="1" <?php checked( 1, $pro_is_enable && get_option( 'wplng_sitemap_xml', 1 ), true ); ?> <?php disabled( false, $pro_is_enable, true ); ?>/>
		<label for="wplng_sitemap_xml"><?php esc_html_e( 'Multilingual XML sitemap', 'wplingua' ); ?> <span class="wplng-pro-badge">PRO</span><small><?php esc_html_e( 'Include translated pages in sitemaps.', 'wplingua' ); ?></small></label>
		<span title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>" wplng-help-box="#wplng-hb-feature-sitemap-xml"></span>
	</fieldset>

	<div class="wplng-help-box" id="wplng-hb-feature-sitemap-xml">
		<p><?php esc_html_e( 'This option automatically adds your wpLingua translated pages into your XML Sitemap files.', 'wplingua' ); ?></p>
		<hr>
		<p><?php esc_html_e( 'An XML Sitemap is used by search engines (Google, Bing, etc.) to better discover and index the pages of your website. By default, only the default language pages are included. With this option enabled, all translated versions of your content will also be listed.', 'wplingua' ); ?></p>
		<p><?php esc_html_e( 'This greatly improves SEO visibility, ensuring that search engines can easily find and index your content in every language.', 'wplingua' ); ?></p>
		<hr>
		<p><?php esc_html_e( 'wpLingua uses a universal method that intercepts and extends sitemap. It works with the native WordPress sitemap and with popular SEO plugins such as Yoast SEO, Rank Math, All in One SEO, SEOPress, etc.', 'wplingua' ); ?></p>
		<?php echo wplng_get_pro_link( '<hr><p>', '</p>' ); ?>
	</div>

	<fieldset>
		<input type="checkbox" id="wplng_sitemap_xsl_override" name="wplng_sitemap_xsl_override" value="1" <?php checked( 1, $pro_is_enable && get_option( 'wplng_sitemap_xsl_override', false ), true ); ?> <?php disabled( false, $pro_is_enable, true ); ?>/>
		<label for="wplng_sitemap_xsl_override"><?php esc_html_e( 'wpLingua sitemap design', 'wplingua' ); ?> <span class="wplng-pro-badge">PRO</span></label>
		<span title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>" wplng-help-box="#wplng-hb-feature-sitemap-xsl"></span>
	</fieldset>

	<div class="wplng-help-box" id="wplng-hb-feature-sitemap-xsl">
		<p><?php esc_html_e( 'This option replaces the default XML Sitemap stylesheet with wpLingua\'s custom display.', 'wplingua' ); ?></p>
		<hr>
		<p><?php esc_html_e( 'When enabled, the XML Sitemap will use a wpLingua-designed stylesheet that visually displays all translated URLs directly under each original URL. This makes it easy to verify that all language versions are correctly included in your sitemap.', 'wplingua' ); ?></p>
		<hr>
		<p><?php esc_html_e( 'Note: This only affects how the sitemap is displayed in your browser. The actual XML data sent to search engines remains unchanged and fully compatible with all SEO standards.', 'wplingua' ); ?></p>
		<p><?php esc_html_e( 'This option has no effect when using All In One SEO, as this plugin handles the display of translated links itself.', 'wplingua' ); ?></p>
		<?php echo wplng_get_pro_link( '<hr><p>', '</p>' ); ?>
	</div>
	<br>
	
	<?php

	// ------------------------------------------------------------------------
	// Feature part: Translation
	// ------------------------------------------------------------------------

	?>
	<hr>

	</section>
	<section class="wplng-feature-group">
		<h3><?php echo wplng_settings_icon( 'translate' ); ?> <?php esc_html_e( 'Translation', 'wplingua' ); ?></h3>

	<hr>

	<fieldset>
		<input type="checkbox" id="wplng_commercial_use" name="wplng_commercial_use" value="1" <?php checked( 1, $pro_is_enable, true ); ?> disabled="disabled"/>
		<label for="wplng_commercial_use"><?php esc_html_e( 'WooCommerce compatibility', 'wplingua' ); ?> <span class="wplng-pro-badge">PRO</span></label>
		<span title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>" wplng-help-box="#wplng-hb-feature-commercial"></span>
	</fieldset>

	<div class="wplng-help-box wplng-spacing-bottom" id="wplng-hb-feature-commercial">
		<p><?php esc_html_e( 'The wpLingua PRO plugin, available with the STARTER and PREMIUM plans, adds compatibility with WooCommerce.', 'wplingua' ); ?></p>
		<hr>
		<p><?php esc_html_e( 'If you use WooCommerce without the wpLingua PRO plugin, which handles this compatibility, many WooCommerce texts will not be detected and many WooCommerce features will not be supported.', 'wplingua' ); ?></p>
		<p><?php esc_html_e( 'You can also choose to exclude the URLs related to your online store from translation, in the exclusion options.', 'wplingua' ); ?></p>
		<?php echo wplng_get_pro_link( '<hr><p>', '</p>' ); ?>
	</div>

	<fieldset>
		<input type="checkbox" id="wplng_translate_search" name="wplng_translate_search" value="1" <?php checked( 1, $search_is_allow && get_option( 'wplng_translate_search' ), true ); ?> <?php disabled( false, $search_is_allow, true ); ?>/>
		<label for="wplng_translate_search"><?php esc_html_e( 'Search translated content', 'wplingua' ); ?> <span class="wplng-pro-badge">PRO</span></label>
		<span title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>" wplng-help-box="#wplng-hb-feature-search"></span>
	</fieldset>

	<div class="wplng-help-box" id="wplng-hb-feature-search">
		<p><?php esc_html_e( 'Enable visitors to search on your website in their own language.', 'wplingua' ); ?></p>
		<hr>
		<p><?php esc_html_e( 'Example: if your website is translated from English to French and you have a post named "Hello". When a French visitor searches for the term "Bonjour" on the website, this feature will translate it on the fly to "Hello" before launching the search. This will allow WordPress to find the post named "Hello" when your visitor has searched for "Bonjour".', 'wplingua' ); ?></p>
		<?php echo wplng_get_pro_link( '<hr><p>', '</p>' ); ?>
		
	</div>

	<fieldset>
		<input type="checkbox" id="wplng_browser_language_redirect_checkbox" name="wplng_browser_language_redirect_checkbox" value="1" <?php disabled( false, $pro_is_enable, true ); ?>/> 
		<label for="wplng_browser_language_redirect_checkbox"><?php esc_html_e( 'Browser language redirect', 'wplingua' ); ?> <span class="wplng-pro-badge">PRO</span></label>
		<span title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>" wplng-help-box="#wplng-hb-feature-browser-language-redirect"></span>

		<div class="wplng-help-box" id="wplng-hb-feature-browser-language-redirect">
			<p><?php esc_html_e( 'This option automatically redirects visitors to the translated version of your site that matches their browser language when they land on the main homepage. It can improve user experience by showing content in the right language immediately, but depending on your setup, it may introduce side effects.', 'wplingua' ); ?></p>
			<hr>
			<p><strong><?php esc_html_e( 'Disabled (recommended):', 'wplingua' ); ?></strong></p>
			<p><?php esc_html_e( 'No redirection is applied. Every visitor always sees the default homepage, regardless of their browser language. This is the safest option and ensures maximum compatibility with caching systems, SEO, and shared links. Recommended if you are unsure which option to choose.', 'wplingua' ); ?></p>
			<hr>
			<p><strong><?php esc_html_e( 'JS only:', 'wplingua' ); ?></strong></p>
			<p><?php esc_html_e( 'The redirect is handled with JavaScript, after the default homepage has loaded. This method works in almost all cases and avoids issues with caching plugins. However, it may cause a short flicker effect: users will briefly see the default page before being redirected to the translated version.', 'wplingua' ); ?></p>
			<hr>
			<p><strong><?php esc_html_e( 'PHP and JS:', 'wplingua' ); ?></strong></p>
			<p><?php esc_html_e( 'The redirect is performed server-side with PHP, which makes it faster and more seamless for visitors. In addition, a cookie is set via JavaScript to remember the user’s preferred language for future visits. While this provides the smoothest experience, it can sometimes conflict with caching systems (static pages, CDN, aggressive cache settings) and may cause incorrect redirects in certain setups.', 'wplingua' ); ?></p>
			<?php echo wplng_get_pro_link( '<hr><p>', '</p>' ); ?>
		</div>
	</fieldset>

	<fieldset id="wplng-browser-language-fieldset" <?php disabled( false, $pro_is_enable, true ); ?>>
		<?php

		$wbrowser_language_redirect = get_option( 'wplng_browser_language_redirect', 'disable' );

		if ( ! $pro_is_enable
			|| ( $wbrowser_language_redirect !== 'disable'
				&& $wbrowser_language_redirect !== 'js_only'
				&& $wbrowser_language_redirect !== 'php_js'
			)
		) {
			$wbrowser_language_redirect = 'disable';
		}

		?>
		<label>
			<input type="radio" name="wplng_browser_language_redirect" value="disable" <?php checked( $wbrowser_language_redirect, 'disable' ); ?> />
			<?php esc_html_e( 'Disable (recommended)', 'wplingua' ); ?> 
		</label>

		<br>

		<label>
			<input type="radio" name="wplng_browser_language_redirect" value="js_only" <?php checked( $wbrowser_language_redirect, 'js_only' ); ?> />
			<?php esc_html_e( 'Enable with JS only', 'wplingua' ); ?> 
		</label>

		<br>

		<label>
			<input type="radio" name="wplng_browser_language_redirect" value="php_js" <?php checked( $wbrowser_language_redirect, 'php_js' ); ?> />
			<?php esc_html_e( 'Enable with PHP and JS', 'wplingua' ); ?> 
		</label>
	</fieldset>

	<br>

	<?php

	// ------------------------------------------------------------------------
	// Feature part: Editor
	// ------------------------------------------------------------------------

	?>

	<hr>
	
	</section>
	</div>
	<section class="wplng-feature-editor">
		<h3><?php echo wplng_settings_icon( 'edit' ); ?> <?php esc_html_e( 'Editor tools', 'wplingua' ); ?></h3>

	<hr>

	<fieldset>
		<input type="checkbox" id="wplng_load_in_progress" name="wplng_load_in_progress" value="1" <?php checked( 1, get_option( 'wplng_load_in_progress' ), true ); ?>/>
		<label for="wplng_load_in_progress"><?php esc_html_e( 'Show translation progress to editors.', 'wplingua' ); ?></label>
		<span title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>" wplng-help-box="#wplng-hb-feature-load-in-progress"></span>
	</fieldset>

	<div class="wplng-help-box wplng-spacing-bottom" id="wplng-hb-feature-load-in-progress">
		<p><?php esc_html_e( 'Enable progress bar: Smooth translations loading for editors', 'wplingua' ); ?></p>
		<hr>
		<p><?php esc_html_e( 'Activate a progress bar when a page requires the generation of more than 10 new string translations. This feature only applies to connected editors.', 'wplingua' ); ?></p>
	</div>

	</section>
	<?php
}


/**
 * Print HTML subsection of Option page : wpLingua Settings - API Key
 *
 * @return void
 */
function wplng_settings_part_api_key() {

	$data = wplng_get_api_data();

	?>
	<fieldset>
		<p><label for="wplng_api_key"><strong><?php esc_html_e( 'wpLingua API key', 'wplingua' ); ?></strong></label> <span title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>" wplng-help-box="#wplng-hb-api-key"></span>
		</p>

		<div class="wplng-help-box" id="wplng-hb-api-key">
			<p>
				<?php esc_html_e( 'A wpLingua API key consists of 42 characters (uppercase, lowercase and numbers). It is emailed to you when you request it using the form provided when you install the plugin. You must keep this key secret and only communicate it to wplingua.com services.', 'wplingua' ); ?>
			</p>
			<?php echo wplng_get_pro_link( '<hr><p>', '</p>' ); ?>
		</div>

		<hr>

		<div class="wplng-control-row">
			<input type="text" id="wplng-api-key-fake" value="●●●●●●●●●●●●●●●●●●●●●●●●●●●●●●●●●●●●●●●●●" disabled>

			<input type="text" name="wplng_api_key" id="wplng_api_key" autocomplete="off" spellcheck="false" value="<?php echo esc_attr( wplng_get_api_key() ); ?>" style="display: none;">

			<a class="button button-primary wplng-icon-button" id="wplng-api-key-show" href="javascript:void(0);" title="<?php esc_attr_e( 'Show API key', 'wplingua' ); ?>"><?php echo wplng_settings_icon( 'eye' ); ?></a>

			<a class="button button-primary wplng-icon-button" id="wplng-api-key-hide" href="javascript:void(0);" title="<?php esc_attr_e( 'Hide API key', 'wplingua' ); ?>" style="display: none;"><?php echo wplng_settings_icon( 'hidden' ); ?></a>
		</div>
	</fieldset>

	<?php if ( ! empty( $data['plan'] ) && is_string( $data['plan'] ) ) : ?>
		
		<hr>
		<div class="wplng-flex-row wplng-plan">

			<div class="wplng-flex-item">
				<p><?php esc_html_e( 'Current plan', 'wplingua' ); ?></p>
			</div>

			<div class="wplng-flex-item">
				<?php if ( $data['plan'] === 'FREE' ) : ?>
					<p style="text-align: right;"><span class="dashicons dashicons-saved"></span> FREE</p>
				<?php elseif ( $data['plan'] === 'STARTER' ) : ?>
					<p style="text-align: right;"><span class="dashicons dashicons-superhero-alt"></span> STARTER</p>
				<?php elseif ( $data['plan'] === 'PREMIUM' ) : ?>
					<p style="text-align: right;"><span class="dashicons dashicons-superhero-alt"></span> PREMIUM</p>
				<?php elseif ( $data['plan'] === 'VIP STARTER' ) : ?>
					<p style="text-align: right;"><span class="dashicons dashicons-star-empty"></span> VIP STARTER</p>
				<?php elseif ( $data['plan'] === 'VIP PREMIUM' ) : ?>
					<p style="text-align: right;"><span class="dashicons dashicons-star-empty"></span> VIP PREMIUM</p>
				<?php endif; ?>
			</div>

		</div>

	<?php endif; ?>

	<?php
	if ( ! empty( $data['expiration'] ) ) {

		$expiration = DateTime::createFromFormat( '!d/m/Y', $data['expiration'] );

		if ( $expiration !== false ) {

			$expiration_style = 'text-align: right;';
			$today            = new DateTime( 'today' );

			if ( $expiration < $today ) {
				$expiration_style .= ' color: #cc1818;';
			} elseif ( $expiration < ( clone $today )->modify( '+28 days' ) ) {
				$expiration_style .= ' color: #cf9c35;';
			}

			echo '<hr>';
			echo '<div class="wplng-flex-row">';
			echo '<div class="wplng-flex-item">';
			echo '<p>';
			echo esc_html__( 'Expiration: ', 'wplingua' );
			echo '</p>';
			echo '</div>'; // End .wplng-flex-item
			echo '<div class="wplng-flex-item">';
			echo '<p style="' . esc_attr( $expiration_style ) . '">';
			echo esc_html( $data['expiration'] );
			echo '</p>';
			echo '</div>'; // End .wplng-flex-item
			echo '</div>'; // End .wplng-flex-row
		}
	}
}


/**
 * Print HTML subsection of Option page : wpLingua Settings - Translation engine
 *
 * @return void
 */
function wplng_settings_part_translation_engine() {

	$pro_is_enable = function_exists( 'wplngpro_is_enable' ) && wplngpro_is_enable();
	$engines       = wplng_get_external_translation_engines();
	$engine        = get_option( 'wplng_translation_engine' );

	// Without wpLingua PRO, translations are made by wpLingua
	if ( ! $pro_is_enable || ! isset( $engines[ $engine ] ) ) {
		$engine = 'wplingua';
	}

	?>
	<fieldset>
		<p><label for="wplng_translation_engine"><strong><?php esc_html_e( 'Provider', 'wplingua' ); ?></strong></label> <span title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>" wplng-help-box="#wplng-hb-translation-engine"></span>
		</p>

		<div class="wplng-help-box" id="wplng-hb-translation-engine">
			<p><?php esc_html_e( 'The wpLingua engine is included with your API key. With wpLingua PRO, you can use DeepL or Google Translate with your own API key: this usage is billed by DeepL or Google. Your key is sent to the wpLingua API, which calls the chosen service.', 'wplingua' ); ?></p>
			<hr>
			<p><?php esc_html_e( 'Only new translations use the selected engine. If your key is missing or cannot be used (refused, quota exceeded), or if the service is unavailable, the wpLingua engine translates instead.', 'wplingua' ); ?></p>
			<hr>
			<p><?php esc_html_e( 'A Google Translate key must not be restricted to websites (HTTP referrers), because it is used by the wpLingua servers.', 'wplingua' ); ?></p>
			<?php echo wplng_get_pro_link( '<hr><p>', '</p>' ); ?>
		</div>

		<hr>

		<?php // Without name, the field is not submitted and the saved engine is kept ?>
		<select id="wplng_translation_engine" <?php echo $pro_is_enable ? 'name="wplng_translation_engine"' : ''; ?> class="wplng-width-full">
			<option value="wplingua" <?php selected( $engine, 'wplingua' ); ?>>wpLingua</option>
			<?php foreach ( $engines as $engine_id => $engine_data ) : ?>
				<option value="<?php echo esc_attr( $engine_id ); ?>" <?php selected( $engine, $engine_id ); ?> <?php disabled( false, $pro_is_enable ); ?>>PRO - <?php echo esc_html( $engine_data['name'] ); ?></option>
			<?php endforeach; ?>
		</select>
	</fieldset>
	<?php

	// The page is visible to editors, but the keys are only for administrators
	if ( ! $pro_is_enable || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	foreach ( $engines as $engine_id => $engine_data ) :

		$api_key = (string) get_option( $engine_data['option'] );

		?>
		<fieldset class="wplng-engine-key" data-wplng-engine="<?php echo esc_attr( $engine_id ); ?>" <?php echo $engine === $engine_id ? '' : 'style="display: none;"'; ?>>
			<hr>
			<p>
				<label for="<?php echo esc_attr( $engine_data['option'] ); ?>">
					<strong>
						<?php
						/* translators: %s: name of the translation service */
						echo esc_html( sprintf( __( '%s API key: ', 'wplingua' ), $engine_data['name'] ) );
						?>
					</strong>
				</label>
			</p>

			<div class="wplng-control-row">
				<input type="text" class="wplng-engine-key-fake" value="<?php echo esc_attr( str_repeat( '●', strlen( $api_key ) ) ); ?>" placeholder="<?php esc_attr_e( 'Click on the eye to enter your key', 'wplingua' ); ?>" disabled>

				<input type="text" name="<?php echo esc_attr( $engine_data['option'] ); ?>" id="<?php echo esc_attr( $engine_data['option'] ); ?>" class="wplng-engine-key-input" value="<?php echo esc_attr( $api_key ); ?>" autocomplete="off" spellcheck="false" style="display: none;">

				<a class="button button-primary wplng-icon-button wplng-engine-key-show" href="javascript:void(0);" title="<?php esc_attr_e( 'Show API key', 'wplingua' ); ?>"><?php echo wplng_settings_icon( 'eye' ); ?></a>

				<a class="button button-primary wplng-icon-button wplng-engine-key-hide" href="javascript:void(0);" title="<?php esc_attr_e( 'Hide API key', 'wplingua' ); ?>" style="display: none;"><?php echo wplng_settings_icon( 'hidden' ); ?></a>
			</div>

			<?php if ( '' !== $api_key && ! preg_match( $engine_data['regex'], $api_key ) ) : ?>
				<p style="color: #cc1818;"><?php esc_html_e( 'The format of this key is not valid: the wpLingua engine is used instead.', 'wplingua' ); ?></p>
			<?php endif; ?>
		</fieldset>
		<?php

	endforeach;
}
