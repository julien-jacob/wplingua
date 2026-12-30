<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}


/**
 * Print HTML Option page : wpLingua Register
 *
 * This function generates the HTML for the wpLingua option page where users can register
 * or set their API key. It handles various scenarios such as displaying error messages,
 * validating API keys, and providing forms for API key registration and input.
 *
 * @return void
 */
function wplng_option_page_register() {

	// Check if DB size is compatible with wpLingua
	if ( wplng_count_public_content() > 8000
		&& ! empty( wplng_get_translation_count() )
		&& ! empty( wplng_get_slug_count() )
	) {
		wplng_register_part_incompatible_db();
		return;
	}

	// Initialize variables
	$mail             = '';
	$api_key          = wplng_get_api_key();
	$json_request_key = get_option( 'wplng_request_free_key' );
	$error_validation = get_transient( 'wplng_api_key_error' );
	$error_validation = sanitize_text_field( $error_validation );

	// Clear any existing API key data
	delete_option( 'wplng_api_key_data' );

	// Handle API key error validation
	if ( ! empty( $error_validation ) && is_string( $error_validation ) ) :

		// Clear the transient storing the error message
		delete_transient( 'wplng_api_key_error' );

		// Display the error message
		$message  = '';
		$message .= __( 'Message: ', 'wplingua' );
		$message .= $error_validation;

		?>
		<div class="wplng-notice notice notice-error is-dismissible">
			<p>
				<strong><?php esc_html_e( 'An error occurred with API key.', 'wplingua' ); ?></strong>
				<br>
				<?php echo esc_html( $message ); ?>
			</p>
		</div>
		<?php

		// Handle invalid API key scenario
	elseif ( get_option( 'wplng_api_key' ) !== $api_key && empty( wplng_get_api_data() ) ) :

		// Reset the API key option
		update_option( 'wplng_api_key', '' );

		// Display an error message if the API key is invalid
		if ( ! empty( get_option( 'wplng_api_key' ) ) ) :
			?>
			<div class="wplng-notice notice notice-error is-dismissible">
				<p><strong><?php esc_html_e( 'Invalid API key.', 'wplingua' ); ?></strong></p>
			</div>
			<?php
		endif;

		// Handle free API key request
	elseif ( ! empty( $json_request_key ) ) :

		// Clear the free key request option
		delete_option( 'wplng_request_free_key' );

		// Decode the JSON request data
		$data_request_key = json_decode( $json_request_key, true );
		$response         = wplng_api_call_request_api_key( $data_request_key ); // Make API call

		// Handle errors in the API response
		if ( ! empty( $response['error'] ) ) {

			$message = '';

			if ( ! empty( $response['message'] ) ) {
				$message .= __( 'Message: ', 'wplingua' );
				$message .= $response['message'];
			}

			?>
			<div class="wplng-notice notice notice-error is-dismissible">
				<p>
					<strong><?php esc_html_e( 'An error occurred while creating the API key.', 'wplingua' ); ?></strong>
					<br>
					<?php echo esc_html( $message ); ?>
				</p>
			</div>
			<?php
		} elseif ( ! empty( $response['register'] ) ) {
			// If registration is successful, sanitize and store the email address
			if ( ! empty( $data_request_key['mail_address'] ) && is_email( $data_request_key['mail_address'] ) ) {
				$mail = sanitize_email( $data_request_key['mail_address'] );
			}
		}
	endif;

	// Display the main option page content
	?>

	<div class="wrap">

		<header id="wplng-option-page-header">
			<h1 class="wplng-option-page-title"><span class="dashicons dashicons-translation"></span> <?php esc_html_e( 'wpLingua - Register API key', 'wplingua' ); ?></h1>
		</header>

		<hr class="wp-header-end">

		<form method="post" action="options.php">
			<?php
			// Output settings fields and sections for the plugin
			settings_fields( 'wplng_settings' );
			do_settings_sections( 'wplng_settings' );
			?>
			<table class="form-table wplng-form-table">

				<?php if ( ! empty( $mail ) ) : ?>

				<tr>
					<th scope="row"><span class="dashicons dashicons-yes-alt"></span> <?php esc_html_e( 'API key created', 'wplingua' ); ?></th>
					<td id="wplng-register-success-message">

						<p id="wplng-register-success-title">
							<span class="dashicons dashicons-email-alt"></span> <?php esc_html_e( 'API key created and sent by email', 'wplingua' ); ?>
						</p>

						<p>
							<strong><?php esc_html_e( 'The API key has been correctly created and sent to the following e-mail address: ', 'wplingua' ); ?><span id="wplng-register-success-mail"><?php echo esc_html( $mail ); ?><span></strong>
						</p>

						<hr>

						<p>
							<?php esc_html_e( 'Go to your mailbox and copy the API key sent to you (don\'t forget to check the spam section of your mailbox). Then paste it in the section below, and click "Set API key" to make your website multilingual.', 'wplingua' ); ?>
						</p>

						<?php if ( ! wplng_str_ends_with( $mail, '@gmail.com' ) ) : ?>
						<hr>
						<p>
							<strong><?php esc_html_e( 'Please note:', 'wplingua' ); ?></strong>
							<?php
							printf(
								/* translators: %s: link to request a new API key */
								wp_kses(
									__( 'Some web hosting providers may block or prevent emails from reaching your mailbox. If you don\'t receive the email, please %s using a different email address, such as a Gmail address.', 'wplingua' ),
									array(
										'a' => array(
											'href'  => array(),
											'style' => array(),
										),
									)
								),
								'<a href="' . esc_url( admin_url( 'admin.php?page=wplingua-settings' ) ) . '" style="text-decoration: underline;">' .
									esc_html__( 'try requesting a new API key', 'wplingua' ) .
								'</a>'
							);
							?>
						</p>
						<?php endif; ?>

					</td>
				</tr>

				<tr>
					<th scope="row"><span class="dashicons dashicons-admin-network"></span> <?php esc_html_e( 'Set API Key', 'wplingua' ); ?></th>
					<td class="wplng-td-last">
						<?php wplng_register_part_api_key( $api_key ); ?>
					</td>
				</tr>

				<?php else : ?>

				<!-- Display forms for getting or setting the API key -->
				<tr id="wplng-get-api-key">
					<th scope="row"><span class="dashicons dashicons-yes-alt"></span> <?php esc_html_e( 'Get API key', 'wplingua' ); ?></th>
					<td class="wplng-flex-container">
						<?php wplng_register_part_free_api_key(); ?>
					</td>
				</tr>

				<tr id="wplng-set-api-key">
					<th scope="row"><span class="dashicons dashicons-admin-network"></span> <?php esc_html_e( 'Set API Key', 'wplingua' ); ?></th>
					<td>
						<?php wplng_register_part_api_key( $api_key ); ?>
					</td>
				</tr>

				<tr class="wplng-flex-container">
					<th scope="row"><span class="dashicons dashicons-info"></span> <?php esc_html_e( 'Start with wpLingua', 'wplingua' ); ?></th>
					<td>
						<p>
							<strong><?php esc_html_e( 'You are just a few clicks away from making your website multilingual!', 'wplingua' ); ?></strong>
						</p>

						<hr>

						<p>
							<?php esc_html_e( 'For wpLingua to work, an API key is required so that your website has access to the automatic translation service. On this page you can enter your API key if you already have one, or create one for free.', 'wplingua' ); ?>
						</p>

						<br>
						<hr>

						<p><span class="dashicons dashicons-star-filled"></span> <?php echo wp_kses( __( 'An <strong>instantly multilingual website</strong> thanks to automatic text detection and translation. Easy to use, no knowledge required.', 'wplingua' ), array( 'strong' => array() ) ); ?></p>

						<hr>

						<p><span class="dashicons dashicons-admin-site"></span> <?php echo wp_kses( __( '<strong>SEO friendly</strong> to allow search engines to index translated pages. Open up your website and your business to the whole world.', 'wplingua' ), array( 'strong' => array() ) ); ?></p>

						<hr>

						<p><span class="dashicons dashicons-edit"></span> <?php echo wp_kses( __( 'All <strong>translations are editable</strong>. Discover the visual editor and edit translations simply by clicking on them. With a fully customizable language switcher.', 'wplingua' ), array( 'strong' => array() ) ); ?></p>

						<hr>

						<p><span class="dashicons dashicons-heart"></span> <?php echo wp_kses( __( 'One <strong>free and unlimited</strong> language for personal blogs and non-commercial websites. And many more features!', 'wplingua' ), array( 'strong' => array() ) ); ?></p>

						<hr>
						<br>

						<div class="wplng-flex-row">
							<div class="wplng-flex-item">
								<a href="#wplng-get-api-key" class="button button-primary"><?php esc_html_e( 'Get API key', 'wplingua' ); ?></a>
							</div>

							<div class="wplng-flex-item">
								<a href="#wplng-set-api-key" class="button button-primary"><?php esc_html_e( 'Set API key', 'wplingua' ); ?></a>
							</div>
						</div>
						
					</td>
				</tr>

				<tr>
					<th scope="row"><span class="dashicons dashicons-admin-settings"></span> <?php esc_html_e( 'Advanced API features', 'wplingua' ); ?></th>
					<td class="wplng-td-last">
						<?php wplng_register_part_premium(); ?>
					</td>
				</tr>

				<?php endif; ?>

			</table>
		</form>
	</div>
	<?php
}


/**
 * Display a notice for websites incompatible with string translation
 *
 * @return void
 */
function wplng_register_part_incompatible_db() {
	?>
	<h1 class="wplng-option-page-title"><span class="dashicons dashicons-translation"></span> <?php esc_html_e( 'wpLingua', 'wplingua' ); ?></h1>

	<div class="wrap">
		<hr class="wp-header-end">
		<table class="form-table wplng-form-table">

			<tr>
				<th scope="row"><span class="dashicons dashicons-warning"></span> <?php esc_html_e( 'Important Notice', 'wplingua' ); ?></th>
				<td>
					<p><strong><?php esc_html_e( 'Website incompatible with string translation', 'wplingua' ); ?></strong></p>

					<hr>

					<p><?php esc_html_e( 'Your website contains a large amount of content, which exceeds the limits of the string translation method used by wpLingua.', 'wplingua' ); ?></p>

					<br>
					<hr>

					<p><strong><?php esc_html_e( 'Why the website is incompatible', 'wplingua' ); ?></strong></p>

					<hr>

					<p><?php esc_html_e( 'wpLingua works by identifying and translating each string of characters individually. On a large website, this method generates a very large number of database entries, causing overload and slowdowns.' ); ?></p>

					<br>
					<hr>

					<p><strong><?php esc_html_e( 'Recommended solution', 'wplingua' ); ?></strong></p>

					<hr>

					<p><?php esc_html_e( 'To make large websites multilingual, we recommend using a translation plugin based on content duplication, such as Polylang or WPML. These solutions are specifically designed to efficiently manage large websites.' ); ?></p>
				</td>
			</tr>

		</table>
	</div>
	<?php
}


/**
 * Print HTML subsection of Option page : wpLingua Register - API Key
 *
 * @param string $api_key
 * @return void
 */
function wplng_register_part_api_key( $api_key ) {
	?>
	<fieldset>
		<p>
			<label for="wplng_api_key"><strong><?php esc_html_e( 'Set the wpLingua API key: ', 'wplingua' ); ?></strong></label>
		</p>

		<hr>

		<p>
			<?php esc_html_e( 'If you already have an API key, enter it below. If you\'ve forgotten your website\'s API key, visit', 'wplingua' ); ?> <a href="https://wplingua.com/recovery/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'wpLingua.com: API key retrieval page', 'wplingua' ); ?></a>. 
			<span title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>" wplng-help-box="#wplng-hb-api-key"></span>
		</p>

		<div class="wplng-help-box" id="wplng-hb-api-key">
			<p><?php esc_html_e( 'A wpLingua API key consists of 42 characters (uppercase, lowercase and numbers). It is emailed to you when you request it using the form provided when you install the plugin. You must keep this key secret and only communicate it to wplingua.com services.', 'wplingua' ); ?></p>
		</div>

		<hr>

		<input type="text" name="wplng_api_key" id="wplng_api_key" value="<?php echo esc_attr( $api_key ); ?>"></input>

		<hr>
		<br>

		<?php
		submit_button(
			__( 'Set API key', 'wplingua' ),
			'primary',
			'submit',
			false
		);
		?>
	</fieldset>
	<?php
}


/**
 * Print HTML subsection of Option page : wpLingua Register - Register free API Key
 *
 * @return void
 */
function wplng_register_part_free_api_key() {

	$locale = strtolower( substr( get_locale(), 0, 2 ) );
	$url    = get_home_url();
	$email  = sanitize_email( get_bloginfo( 'admin_email' ) );

	$host = parse_url( $url, PHP_URL_HOST );

	if ( wplng_str_contains( $email, '.local' )
		|| wplng_str_contains( $email, 'admin' )
		|| ( is_string( $host ) && wplng_str_contains( $email, $host ) )
	) {
		$email = '';
	}

	if ( ! wplng_is_valid_language_id( $locale ) ) {
		$locale = 'en';
	}

	?>
	<p for="wplng_api_key">
		<strong><?php esc_html_e( 'Register wpLingua API key: ', 'wplingua' ); ?></strong>
	</p>

	<hr>

	<p>
		<?php esc_html_e( 'Claim a wpLingua API key and make your website multilingual in a minute! For a personal blog or a non-commercial website, get one unlimited free language.', 'wplingua' ); ?>
	</p>

	<br>
	<hr>

	<fieldset class="wplng-flex-row">
		<div class="wplng-flex-item">
			<label for="wplng-email">
				<strong><?php esc_html_e( 'Email address: ', 'wplingua' ); ?> </strong> 
			</label>
			<span title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>" wplng-help-box="#wplng-hb-register-email"></span>
		</div>
		<div class="wplng-flex-item">
			<input type="email" name="wplng-email" id="wplng-email" class="wplng-width-full" value="<?php echo esc_attr( $email ); ?>">
		</div>
	</fieldset>

	<div class="wplng-help-box wplng-spacing-top" id="wplng-hb-register-email">
		<p><?php esc_html_e( 'For better reliability, we recommend using a personal email address such as Gmail, as some hosting providers may filter or block emails sent by external services.', 'wplingua' ); ?></p>
		<p><?php esc_html_e( 'The email address is detected and pre-filled. This is the administrative email address entered in the Settings ➔ General tab. You can use another email address used to receive your API key.', 'wplingua' ); ?></p>
	</div>

	<hr>

	<fieldset class="wplng-flex-row">
		<div class="wplng-flex-item">
			<label for="wplng-website-url">
				<strong><?php esc_html_e( 'Website URL: ', 'wplingua' ); ?> </strong> 
			</label>
			<span title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>" wplng-help-box="#wplng-hb-register-url"></span>
		</div>
		<div class="wplng-flex-item">
			<input type="url" name="wplng-website-url" id="wplng-website-url" class="wplng-width-full" value="<?php echo esc_url( $url ); ?>">
		</div>
	</fieldset>

	<div class="wplng-help-box wplng-spacing-top" id="wplng-hb-register-url">
		<p><?php esc_html_e( 'This is the URL of your website, it is detected and pre-filled automatically. Please check it and only enter the address of your production website (no test website or development environment).', 'wplingua' ); ?></p>
	</div>

	<hr>

	<fieldset class="wplng-flex-row">
		<div class="wplng-flex-item">
			<label for="wplng-language-website">
				<strong><?php esc_html_e( 'Website language: ', 'wplingua' ); ?> </strong> 
			</label>
			<span title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>" wplng-help-box="#wplng-hb-register-language-website"></span>
		</div>
		<div class="wplng-flex-item">
			<select name="wplng-language-website" id="wplng-language-website" class="wplng-width-full"></select>
		</div>
	</fieldset>

	<div class="wplng-help-box wplng-spacing-top" id="wplng-hb-register-language-website">
		<p><?php esc_html_e( 'This is the language of your website, defined by the associated API key. Make sure your website language is also correctly set in WordPress options (Settings ➔ General ➔ Website Language).', 'wplingua' ); ?></p>
	</div>

	<hr>

	<fieldset class="wplng-flex-row">
		<div class="wplng-flex-item">
			<label for="wplng-language-target">
				<strong><?php esc_html_e( 'Language to add: ', 'wplingua' ); ?> </strong> 
			</label>
			<span title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>" wplng-help-box="#wplng-hb-register-language-target"></span>
		</div>
		<div class="wplng-flex-item">
			<select name="wplng-language-target" id="wplng-language-target" class="wplng-width-full"></select>
		</div>
	</fieldset>

	<div class="wplng-help-box wplng-spacing-top" id="wplng-hb-register-language-target">
		<p><?php esc_html_e( 'This is the language you want to translate your website into. Be careful not to make a mistake because you will not be able to change the language afterwards.', 'wplingua' ); ?></p>
	</div>

	<hr>

	<p>
		<fieldset>
			<input type="checkbox" name="wplng-accept-eula" id="wplng-accept-eula">
			<label for="wplng-accept-eula">
				<strong><?php esc_html_e( 'I have read and accept the', 'wplingua' ); ?> <a href="https://wplingua.com/terms/" target="_blank" rel="noopener noreferrer" style="text-decoration: underline;"><?php esc_html_e( 'wpLingua.com: API terms of use', 'wplingua' ); ?></a> </strong>
			</label>
		</fieldset>
	</p>

	<hr>

	<fieldset style="display: none;">
		<p><?php esc_html_e( 'Website Locale: ', 'wplingua' ); ?> <span id="wplng-website-locale"><?php echo esc_html( $locale ); ?></span></p>
		<textarea name="wplng_request_free_key" id="wplng_request_free_key"></textarea>
	</fieldset>

	<br>

	<button id="wplng-get-free-api-submit" class="button button-primary">
		<?php esc_html_e( 'Get API key', 'wplingua' ); ?>
	</button>
	<?php
}


/**
 * Print HTML subsection of Option page : wpLingua Register - Premium informations
 *
 * @return void
 */
function wplng_register_part_premium() {
	?>
	<p>
		<strong><?php esc_html_e( 'Get more target languages and advanced features: ', 'wplingua' ); ?></strong>
	</p>

	<hr>

	<p>
		<?php esc_html_e( 'To translate your website into more languages and access advanced features, visit wpLingua website.', 'wplingua' ); ?>
	</p>

	<ul style="list-style: inside; padding: 0 0 0 15px;">
		<li><?php esc_html_e( 'Use wpLingua on commercial website', 'wplingua' ); ?></li>
		<li><?php esc_html_e( 'Allow search from all languages', 'wplingua' ); ?></li>
		<li><?php esc_html_e( 'Get more target languages', 'wplingua' ); ?></li>
	</ul>

	<br>

	<a class="button button-primary" href="https://wplingua.com/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'wpLingua.com: Visit website', 'wplingua' ); ?></a>
	<?php
}
