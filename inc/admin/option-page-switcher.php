<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}


/**
 * Print HTML Option page : wpLingua Switcher
 *
 * @return void
 */
function wplng_option_page_switcher() {

	$custom_css = get_option( 'wplng_custom_css' );
	$custom_css = is_string( $custom_css ) ? wp_strip_all_tags( $custom_css ) : '';

	$switcher_html = wplng_get_switcher_html(
		array( 'class' => 'switcher-preview' )
	);
	?>

	<div class="wrap wplng-settings-screen wplng-switcher-screen">
		<?php
		wplng_settings_header(
			__( 'Language switcher', 'wplingua' ),
			__( 'Choose how visitors switch languages and where the switcher appears.', 'wplingua' ),
			'wplng-option-switcher-form'
		);
		?>
		<form id="wplng-option-switcher-form" method="post" action="options.php">
			<?php
			settings_fields( 'wplng_switcher' );
			do_settings_sections( 'wplng_switcher' );
			?>

			<div class="wplng-switcher-panels">
				<section class="wplng-card">
					<?php
					wplng_settings_heading( 'sliders', __( 'Design', 'wplingua' ), __( 'Customize the layout, language names and flags.', 'wplingua' ) );
					wplng_switcher_select( 'wplng_style', __( 'Layout: ', 'wplingua' ), 'layout', wplng_data_switcher_valid_style(), wplng_get_switcher_style() );
					?>
					<div class="wplng-help-box" id="wplng-hb-layout">
						<p>
							<?php esc_html_e( 'This option allow you to define the layout of the languages ​​in the switcher.', 'wplingua' ); ?>
						</p>
						<hr>
						<ul>
							<li>
								<strong><?php esc_html_e( 'Inline list: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'the languages ​​are lined up next to each other.', 'wplingua' ); ?>
							</li>
							<li>
								<strong><?php esc_html_e( 'Block: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'the languages ​​are placed in columns, one under the other.', 'wplingua' ); ?>
							</li>
							<li>
								<strong><?php esc_html_e( 'Dropdown: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'the languages ​​appear in a drop-down menu; this is recommended when your website offers several languages.', 'wplingua' ); ?>
							</li>
						</ul>
					</div>

					<?php wplng_switcher_select( 'wplng_name_format', __( 'Displayed names: ', 'wplingua' ), 'name-format', wplng_data_switcher_valid_name_format(), wplng_get_switcher_name_format() ); ?>
					<div class="wplng-help-box" id="wplng-hb-name-format">
						<p>
							<?php esc_html_e( 'This option allow you to choose how the languages names should be written in the switcher.', 'wplingua' ); ?>
						</p>

						<hr>

						<ul>
							<li>
								<strong><?php esc_html_e( 'Translated names: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'the name of the languages ​​is translated into the current language displayed.', 'wplingua' ); ?>
							</li>
							<li>
								<strong><?php esc_html_e( 'Original name: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'each language retains its name in its own language (English, Français, 日本語, Português, Español, etc.).', 'wplingua' ); ?>
							</li>
							<li>
								<strong><?php esc_html_e( 'Language ID: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'language names use language ID (FR, EN, DE, RU, etc.).', 'wplingua' ); ?>
							</li>
							<li>
								<strong><?php esc_html_e( 'No display: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'no text, only flags are displayed.', 'wplingua' ); ?>
							</li>
						</ul>
					</div>

					<?php wplng_switcher_select( 'wplng_flags_style', __( 'Flags style: ', 'wplingua' ), 'flags-style', wplng_data_switcher_valid_flags_style(), wplng_get_switcher_flags_style() ); ?>
					<div class="wplng-help-box" id="wplng-hb-flags-style">
						<p><?php esc_html_e( 'This option allow you to choose the appearance of the flags in the switcher. ', 'wplingua' ); ?></p>

						<hr>

						<ul>
							<li>
								<strong><?php esc_html_e( 'Circle: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'display round flags.', 'wplingua' ); ?>
							</li>
							<li>
								<strong><?php esc_html_e( 'Rectangular: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'display rectangular flags.', 'wplingua' ); ?>
							</li>
							<li>
								<strong><?php esc_html_e( 'Wave: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'display wavy flags.', 'wplingua' ); ?>
							</li>
							<li>
								<strong><?php esc_html_e( 'No display: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'no display any flags, only the language name will be displayed.', 'wplingua' ); ?>
							</li>
						</ul>

						<hr>

						<p><?php esc_html_e( 'You can also change the country flag or set a custom flag from wpLingua ➔ General settings. For example, you can set the flag of Mexico for Spanish instead of the flag of Spain.', 'wplingua' ); ?></p>

					</div>

					<?php wplng_switcher_select( 'wplng_theme', __( 'Color theme: ', 'wplingua' ), 'theme', wplng_data_switcher_valid_theme(), wplng_get_switcher_theme() ); ?>
					<div class="wplng-help-box" id="wplng-hb-theme">
						<p>
							<?php esc_html_e( 'This option allows you to choose the color and border styles of the languages switcher.', 'wplingua' ); ?>
						</p>

						<hr>

						<p>
							<?php esc_html_e( 'The color options offer 5 themes: ', 'wplingua' ); ?>
						</p>

						<ul>
							<li>
								<strong><?php esc_html_e( 'Light: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'white color in the background of the switcher.', 'wplingua' ); ?>
							</li>
							<li>
								<strong><?php esc_html_e( 'Grey: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'grey background color.', 'wplingua' ); ?>
							</li>
							<li>
								<strong><?php esc_html_e( 'Dark: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'black background color.', 'wplingua' ); ?>
							</li>
							<li>
								<strong><?php esc_html_e( 'Blur Black: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'transparent and blurred background color with black text and borders.', 'wplingua' ); ?>
							</li>
							<li>
								<strong><?php esc_html_e( 'Blur White: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'transparent and blurred background color with white text and borders.', 'wplingua' ); ?>
							</li>
						</ul>

						<hr>

						<p>
							<?php esc_html_e( 'Each theme is then broken down by shape and border style:', 'wplingua' ); ?>
						</p>

						<ul>
							<li>
								<strong><?php esc_html_e( 'Double – Smooth: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'the switcher will be framed by a double border with rounded corners.', 'wplingua' ); ?>
							</li>
							<li>
								<strong><?php esc_html_e( 'Double – Square: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'double border with square corners.', 'wplingua' ); ?>
							</li>
							<li>
								<strong><?php esc_html_e( 'Simple – Smooth: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'single border with rounded corners.', 'wplingua' ); ?>
							</li>
							<li>
								<strong><?php esc_html_e( 'Simple – Square: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'single border with square corners.', 'wplingua' ); ?>
							</li>
						</ul>

					</div>
				</section>

				<section class="wplng-card wplng-switcher-sample">
					<?php wplng_settings_heading( 'eye', __( 'Preview', 'wplingua' ), __( 'See how the switcher looks with your site languages.', 'wplingua' ) ); ?>
					<div id="wplng-switcher-preview-container">
						<?php if ( empty( $switcher_html ) ) : ?>
							<p><?php esc_html_e( 'No target language selected.', 'wplingua' ); ?></p>
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=wplingua-settings' ) ); ?>"><?php esc_html_e( 'General settings', 'wplingua' ); ?></a>
						<?php else : ?>
							<div class="wplng-switcher-preview">
								<?php echo $switcher_html; ?>
							</div>
						<?php endif; ?>
					</div>
				</section>

				<section class="wplng-card">
					<?php
					wplng_settings_heading( 'switch', __( 'Insertion', 'wplingua' ), __( 'Set a fixed position or add the switcher manually.', 'wplingua' ) );
					wplng_switcher_select( 'wplng_insert', __( 'Automatic insert: ', 'wplingua' ), 'insert-automatic', wplng_data_switcher_valid_insert(), wplng_get_switcher_insert() );
					?>
					<div class="wplng-help-box" id="wplng-hb-insert-automatic">
						<p><?php esc_html_e( 'Choose a predefined location: ', 'wplingua' ); ?></p>

						<ul>
							<li>
								<strong><?php esc_html_e( 'Bottom right: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'the switcher is placed at the bottom right of the screen.', 'wplingua' ); ?>
							</li>
							<li>
								<strong><?php esc_html_e( 'Bottom Center: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'bottom center of the screen.', 'wplingua' ); ?>
							</li>
							<li>
								<strong><?php esc_html_e( 'Bottom left: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'bottom left of the screen.', 'wplingua' ); ?>
							</li>
							<li>
								<strong><?php esc_html_e( 'None: ', 'wplingua' ); ?></strong>
								<?php esc_html_e( 'the switcher is not inserted automatically.', 'wplingua' ); ?>
							</li>
						</ul>

					</div>

					<div class="wplng-switcher-row">
						<?php wplng_switcher_label( __( 'Shortcode switcher: ', 'wplingua' ), 'insert-shortcode' ); ?>
						<code>[wplng_switcher]</code>
					</div>
					<div class="wplng-help-box" id="wplng-hb-insert-shortcode">
						<p><?php esc_html_e( 'If you want to insert the language switcher only in certain places on your website, you can use the shortcode provided for this purpose. Note that in this case, the previous option should be "None". This method is ideal for placing the switcher where you want it, whether you are using a Gutenberg block-based theme (FSE), a classic theme or even a page or theme builder like Divi, Elementor...', 'wplingua' ); ?></p>
						<hr>
						<p><?php esc_html_e( 'You can add parameters to the language selector shortcode, for example: ', 'wplingua' ); ?></p>
						<pre>[wplng_switcher style="dropdown" theme="dark-simple-smooth"]</pre>
						<hr>
						<p><?php esc_html_e( 'Here is a list of all available settings: ', 'wplingua' ); ?></p>
						<pre>[wplng_switcher style="list|block|dropdown" flags="circle|rectangular|wave|none" title="original|name|id|none" class="you-css-class" theme="light-double-smooth|light-double-square|light-simple-smooth|light-simple-square|grey-double-smooth|grey-double-square|grey-simple-smooth|grey-simple-square|dark-double-smooth|dark-double-square|dark-simple-smooth|dark-simple-square|blurblack-double-smooth|blurblack-double-square|blurblack-simple-smooth|blurblack-simple-square|blurwhite-double-smooth|blurwhite-double-square|blurwhite-simple-smooth|blurwhite-simple-square"]</pre>
						<hr>
						<p><?php esc_html_e( 'If a setting is not specified, the value entered on the language switcher options page will be used.', 'wplingua' ); ?></p>
					</div>

					<div class="wplng-switcher-row">
						<?php wplng_switcher_label( __( 'Gutenberg & FSE: ', 'wplingua' ), 'insert-block' ); ?>
						<p><?php esc_html_e( 'Block wpLingua Switcher', 'wplingua' ); ?></p>
					</div>
					<div class="wplng-help-box" id="wplng-hb-insert-block">
						<p><?php esc_html_e( 'Block based themes, wpLingua offers a dedicated Gutenberg block. You can insert the switcher wherever you want, whether in the content or via the overall site editor.', 'wplingua' ); ?></p>
					</div>

					<div class="wplng-switcher-row">
						<?php wplng_switcher_label( __( 'Switcher in menu: ', 'wplingua' ), 'insert-menu' ); ?>
						<p>
							<?php if ( ! empty( get_nav_menu_locations() ) ) : ?>
								<a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Appearance ➔ Menus', 'wplingua' ); ?></a>
							<?php else : ?>
								<?php esc_html_e( 'Appearance ➔ Menus', 'wplingua' ); ?>
							<?php endif; ?>
						</p>
					</div>
					<div class="wplng-help-box" id="wplng-hb-insert-menu">
						<p><?php esc_html_e( 'If the active theme manages menus (classic theme), it is possible to add a language switcher. The design of these language switchers will be defined by the theme. Go to the Appearance ➔ Menu tab to add the wpLingua switcher as a menu item. It is also possible to add it as a sub-element.', 'wplingua' ); ?></p>
					</div>
				</section>

				<section class="wplng-card wplng-switcher-editor">
					<?php
					wplng_settings_heading( 'code', __( 'Custom CSS', 'wplingua' ), __( 'These styles apply to all pages on your site.', 'wplingua' ) );
					wplng_switcher_label( __( 'Set custom CSS: ', 'wplingua' ), 'css', 'wplng_custom_css' );
					?>
					<div class="wplng-help-box" id="wplng-hb-css">
						<p>
							<?php echo wp_kses( __( 'First of all, note that the CSS class <code>.switcher-content</code> allows you to act on the entire block of the language switcher while the class <code>.wplng-language</code> allows you to act on the languages ​​themselves.', 'wplingua' ), array( 'code' => array() ) ); ?>
						</p>

						<?php
							echo '<pre>';
							echo '.wplng-switcher.theme-light-double-square .switcher-content {' . PHP_EOL;
							echo '    background-color: #5e33d9;' . PHP_EOL;
							echo '    border: 1px solid #5e33d9;' . PHP_EOL;
							echo '}';
							echo '</pre>';
						?>

						<hr>

						<p>
							<?php esc_html_e( 'To change the background and border colors of languages, here is the CSS:', 'wplingua' ); ?>
						</p>

						<?php
							echo '<pre>';
							echo '.wplng-switcher.theme-light-double-square .switcher-content .wplng-language {' . PHP_EOL;
							echo '    border: 1px solid #5e33d9;' . PHP_EOL;
							echo '    color: #5e33d9;' . PHP_EOL;
							echo '}';
							echo '</pre>';
						?>

						<hr>

						<p>
							<a href="https://wplingua.com/documentation/user/how-to-customize-the-language-switcher/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'wpLingua.com: More examples', 'wplingua' ); ?></a>
						</p>
					</div>
					<textarea name="wplng_custom_css" id="wplng_custom_css" rows="10" spellcheck="false"><?php echo esc_textarea( $custom_css ); ?></textarea>
				</section>
			</div>

			<?php wplng_settings_actions(); ?>
		</form>
	</div>
	<?php
}


/**
 * Print a switcher setting label and its help toggle.
 *
 * @param string $label   Translated setting label.
 * @param string $help    Suffix of the help box ID.
 * @param string $control ID of the associated control, if any.
 */
function wplng_switcher_label( $label, $help, $control = '' ) {
	$help_id = 'wplng-hb-' . $help;
	?>
	<div class="wplng-switcher-label">
		<?php if ( $control ) : ?>
			<label for="<?php echo esc_attr( $control ); ?>"><?php echo esc_html( $label ); ?></label>
		<?php else : ?>
			<span><?php echo esc_html( $label ); ?></span>
		<?php endif; ?>
		<button
			type="button"
			title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>"
			aria-label="<?php echo esc_attr( $label . __( 'Click to expand', 'wplingua' ) ); ?>"
			aria-expanded="false"
			aria-controls="<?php echo esc_attr( $help_id ); ?>"
			wplng-help-box="#<?php echo esc_attr( $help_id ); ?>"
		></button>
	</div>
	<?php
}


/**
 * Print one of the switcher's select controls.
 *
 * @param string $name    WordPress option name and control ID.
 * @param string $label   Translated label.
 * @param string $help    Suffix of the help box ID.
 * @param array  $options Available choices.
 * @param string $current Current value.
 */
function wplng_switcher_select( $name, $label, $help, $options, $current ) {
	?>
	<div class="wplng-switcher-row">
		<?php wplng_switcher_label( $label, $help, $name ); ?>
		<select id="<?php echo esc_attr( $name ); ?>" name="<?php echo esc_attr( $name ); ?>">
			<?php foreach ( $options as $value => $title ) : ?>
				<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $current, $value ); ?>><?php echo esc_html( $title ); ?></option>
			<?php endforeach; ?>
		</select>
	</div>
	<?php
}


/**
 * Print HTML subsection of Option page : wpLingua Switcher - Flags style
 *
 * @param string $old_flags_style Flag URL
 * @param string $new_flags_style Flag URL
 * @return void
 */
function wplng_options_switcher_update_flags_style( $old_flags_style, $new_flags_style ) {

	if ( $old_flags_style === $new_flags_style ) {
		return;
	}

	if ( 'none' === $new_flags_style ) {
		$new_flags_style = 'rectangular';
	}

	if ( 'none' === $old_flags_style ) {
		$old_flags_style = 'rectangular';
	}

	/**
	 * Replace flag URL for website language
	 */

	$website_flag = wplng_get_language_website_flag();

	$website_flag = str_replace(
		'/wplingua/assets/images/' . $old_flags_style . '/',
		'/wplingua/assets/images/' . $new_flags_style . '/',
		$website_flag
	);

	$website_flag = sanitize_url( $website_flag );

	update_option( 'wplng_website_flag', $website_flag );

	/**
	 * Replace flag URL for target languages
	 */

	$target_languages_json = get_option( 'wplng_target_languages' );

	if ( empty( $target_languages_json ) ) {
		return;
	}

	$target_languages = json_decode(
		$target_languages_json,
		true
	);

	if ( empty( $target_languages ) || ! is_array( $target_languages ) ) {
		return;
	}

	foreach ( $target_languages as $key => $target_language ) {
		if ( ! empty( $target_language['flag'] )
			&& is_string( $target_language['flag'] )
		) {

			$old_src = sanitize_url( $target_language['flag'] );

			$new_src = str_replace(
				'/' . $old_flags_style . '/',
				'/' . $new_flags_style . '/',
				$old_src
			);

			$new_src = sanitize_url( $new_src );

			$target_languages[ $key ]['flag'] = $new_src;
		}
	}

	update_option(
		'wplng_target_languages',
		wp_json_encode(
			$target_languages,
			JSON_UNESCAPED_SLASHES
		)
	);
}
