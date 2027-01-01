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
	elseif ( get_option( 'wplng_api_key', '' ) !== $api_key && empty( wplng_get_api_data() ) ) :

		update_option( 'wplng_api_key', '' );
		?>
		<div class="wplng-notice notice notice-error is-dismissible">
			<p><strong><?php esc_html_e( 'Invalid API key.', 'wplingua' ); ?></strong></p>
		</div>
		<?php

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

	?>
	<div class="wrap wplng-settings-screen wplng-register-screen">
		<?php
		wplng_settings_header(
			__( 'Register API key', 'wplingua' ),
			__( 'You are just a few clicks away from making your website multilingual!', 'wplingua' ),
			'',
			false
		);
		?>
		<div class="wplng-registration-grid">
			<?php if ( ! empty( $mail ) ) : ?>
				<section id="wplng-register-success-message" class="wplng-card" role="status">
					<?php wplng_register_part_success( $mail ); ?>
				</section>
			<?php else : ?>
				<form id="wplng-get-api-key" class="wplng-card" method="post" action="options.php">
					<?php
					settings_fields( 'wplng_request_key' );
					wplng_register_part_free_api_key();
					?>
				</form>
			<?php endif; ?>

			<form id="wplng-set-api-key" class="wplng-card" method="post" action="options.php">
				<?php
				settings_fields( 'wplng_register_key' );
				wplng_register_part_api_key( $api_key );
				?>
			</form>

			<?php if ( empty( $mail ) ) : ?>
				<section class="wplng-card">
					<?php wplng_register_part_premium(); ?>
				</section>
			<?php endif; ?>
		</div>

		<?php if ( empty( $mail ) ) : ?>
			<section class="wplng-card wplng-registration-overview">
				<?php wplng_register_part_overview(); ?>
			</section>
		<?php endif; ?>
	</div>
	<?php
}


/**
 * Show where the key was sent and how to activate it.
 *
 * @param string $mail Recipient address.
 * @return void
 */
function wplng_register_part_success( $mail ) {
	?>
	<div id="wplng-register-success-title">
		<?php wplng_settings_heading( 'check', __( 'API key created', 'wplingua' ), __( 'API key created and sent by email', 'wplingua' ) ); ?>
	</div>
	<p>
		<?php esc_html_e( 'The API key has been correctly created and sent to the following e-mail address: ', 'wplingua' ); ?>
		<strong id="wplng-register-success-mail"><?php echo esc_html( $mail ); ?></strong>
	</p>
	<p><?php esc_html_e( 'Go to your mailbox and copy the API key sent to you (don\'t forget to check the spam section of your mailbox). Then paste it in the section below, and click "Set API key" to make your website multilingual.', 'wplingua' ); ?></p>
	<?php if ( ! wplng_str_ends_with( $mail, '@gmail.com' ) ) : ?>
	<p class="wplng-registration-note">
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
			'<a href="' . esc_url( admin_url( 'admin.php?page=wplingua-settings' ) ) . '">' .
				esc_html__( 'try requesting a new API key', 'wplingua' ) .
			'</a>'
		);
		?>
	</p>
	<?php endif; ?>
	<?php
}


/**
 * Introduce the core plugin features.
 *
 * @return void
 */
function wplng_register_part_overview() {
	wplng_settings_heading(
		'globe',
		__( 'Start with wpLingua', 'wplingua' ),
		__( 'For wpLingua to work, an API key is required so that your website has access to the automatic translation service. On this page you can enter your API key if you already have one, or create one for free.', 'wplingua' )
	);
	?>
	<ul class="wplng-registration-benefits">
		<li><?php echo wplng_settings_icon( 'translate' ); ?><span><?php echo wp_kses( __( 'An <strong>instantly multilingual website</strong> thanks to automatic text detection and translation. Easy to use, no knowledge required.', 'wplingua' ), array( 'strong' => array() ) ); ?></span></li>
		<li><?php echo wplng_settings_icon( 'chart' ); ?><span><?php echo wp_kses( __( '<strong>SEO friendly</strong> to allow search engines to index translated pages. Open up your website and your business to the whole world.', 'wplingua' ), array( 'strong' => array() ) ); ?></span></li>
		<li><?php echo wplng_settings_icon( 'edit' ); ?><span><?php echo wp_kses( __( 'All <strong>translations are editable</strong>. Discover the visual editor and edit translations simply by clicking on them. With a fully customizable language switcher.', 'wplingua' ), array( 'strong' => array() ) ); ?></span></li>
		<li><?php echo wplng_settings_icon( 'globe' ); ?><span><?php echo wp_kses( __( 'One <strong>free and unlimited</strong> language for personal blogs and non-commercial websites. And many more features!', 'wplingua' ), array( 'strong' => array() ) ); ?></span></li>
	</ul>
	<div class="wplng-registration-actions">
		<a href="#wplng-get-api-key" class="button"><?php esc_html_e( 'Get API key', 'wplingua' ); ?></a>
		<a href="#wplng-set-api-key" class="button"><?php esc_html_e( 'Set API key', 'wplingua' ); ?></a>
	</div>
	<?php
}


/**
 * Display a notice for websites incompatible with string translation.
 *
 * @return void
 */
function wplng_register_part_incompatible_db() {
	?>
	<div class="wrap wplng-settings-screen wplng-register-screen">
		<?php wplng_settings_header( __( 'Important Notice', 'wplingua' ), __( 'Website incompatible with string translation', 'wplingua' ), '', false ); ?>
		<section class="wplng-card">
			<?php
			wplng_settings_heading(
				'cpu',
				__( 'Why the website is incompatible', 'wplingua' ),
				__( 'Your website contains a large amount of content, which exceeds the limits of the string translation method used by wpLingua.', 'wplingua' )
			);
			?>
			<p><?php esc_html_e( 'wpLingua works by identifying and translating each string of characters individually. On a large website, this method generates a very large number of database entries, causing overload and slowdowns.', 'wplingua' ); ?></p>
		</section>
		<section class="wplng-card">
			<?php
			wplng_settings_heading(
				'check',
				__( 'Recommended solution', 'wplingua' ),
				__( 'To make large websites multilingual, we recommend using a translation plugin based on content duplication, such as Polylang or WPML. These solutions are specifically designed to efficiently manage large websites.', 'wplingua' )
			);
			?>
		</section>
	</div>
	<?php
}


/**
 * Connect a site using an existing API key.
 *
 * @param string $api_key
 * @return void
 */
function wplng_register_part_api_key( $api_key ) {
	wplng_settings_heading( 'key', __( 'Set API key', 'wplingua' ), __( 'Connect this website with your existing key.', 'wplingua' ) );
	?>
	<div class="wplng-registration-fields">
		<div class="wplng-label">
			<label for="wplng_api_key"><?php esc_html_e( 'wpLingua API key', 'wplingua' ); ?></label>
			<span title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>" wplng-help-box="#wplng-hb-api-key"></span>
		</div>
		<input type="text" name="wplng_api_key" id="wplng_api_key" required value="<?php echo esc_attr( $api_key ); ?>" autocomplete="off" spellcheck="false">
		<div class="wplng-help-box" id="wplng-hb-api-key">
			<p><?php esc_html_e( 'A wpLingua API key consists of 42 characters (uppercase, lowercase and numbers). It is emailed to you when you request it using the form provided when you install the plugin. You must keep this key secret and only communicate it to wplingua.com services.', 'wplingua' ); ?></p>
		</div>
		<p class="wplng-registration-note">
			<?php esc_html_e( 'If you\'ve forgotten your website\'s API key, visit', 'wplingua' ); ?>
			<a href="https://wplingua.com/recovery/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'wpLingua.com: API key retrieval page', 'wplingua' ); ?></a>.
		</p>
	</div>
	<div class="wplng-registration-actions">
		<?php submit_button( __( 'Set API key', 'wplingua' ), 'primary', 'submit', false ); ?>
	</div>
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

	wplng_settings_heading( 'mail', __( 'Get API key', 'wplingua' ), __( 'Receive a free key by email.', 'wplingua' ) );
	?>
	<div class="wplng-registration-fields wplng-registration-inputs">
		<div>
			<div class="wplng-label">
				<label for="wplng-email"><?php esc_html_e( 'Email address: ', 'wplingua' ); ?></label>
				<span title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>" wplng-help-box="#wplng-hb-register-email"></span>
			</div>
			<input type="email" name="wplng-email" id="wplng-email" required value="<?php echo esc_attr( $email ); ?>">
			<div class="wplng-help-box" id="wplng-hb-register-email">
				<p><?php esc_html_e( 'For better reliability, we recommend using a personal email address such as Gmail, as some hosting providers may filter or block emails sent by external services.', 'wplingua' ); ?></p>
				<p><?php esc_html_e( 'The email address is detected and pre-filled. This is the administrative email address entered in the Settings ➔ General tab. You can use another email address used to receive your API key.', 'wplingua' ); ?></p>
			</div>
		</div>
		<div>
			<div class="wplng-label">
				<label for="wplng-website-url"><?php esc_html_e( 'Website URL: ', 'wplingua' ); ?></label>
				<span title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>" wplng-help-box="#wplng-hb-register-url"></span>
			</div>
			<input type="url" name="wplng-website-url" id="wplng-website-url" required value="<?php echo esc_url( $url ); ?>">
			<div class="wplng-help-box" id="wplng-hb-register-url">
				<p><?php esc_html_e( 'This is the URL of your website, it is detected and pre-filled automatically. Please check it and only enter the address of your production website (no test website or development environment).', 'wplingua' ); ?></p>
			</div>
		</div>
		<div>
			<div class="wplng-label">
				<label for="wplng-language-website"><?php esc_html_e( 'Website language: ', 'wplingua' ); ?></label>
				<span title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>" wplng-help-box="#wplng-hb-register-language-website"></span>
			</div>
			<select name="wplng-language-website" id="wplng-language-website" required></select>
			<div class="wplng-help-box" id="wplng-hb-register-language-website">
				<p><?php esc_html_e( 'This is the language of your website, defined by the associated API key. Make sure your website language is also correctly set in WordPress options (Settings ➔ General ➔ Website Language).', 'wplingua' ); ?></p>
			</div>
		</div>
		<div>
			<div class="wplng-label">
				<label for="wplng-language-target"><?php esc_html_e( 'Language to add: ', 'wplingua' ); ?></label>
				<span title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>" wplng-help-box="#wplng-hb-register-language-target"></span>
			</div>
			<select name="wplng-language-target" id="wplng-language-target" required></select>
			<div class="wplng-help-box" id="wplng-hb-register-language-target">
				<p><?php esc_html_e( 'This is the language you want to translate your website into. Be careful not to make a mistake because you will not be able to change the language afterwards.', 'wplingua' ); ?></p>
			</div>
		</div>
	</div>
	<p class="wplng-registration-note">
		<?php esc_html_e( 'Claim a wpLingua API key and make your website multilingual in a minute! For a personal blog or a non-commercial website, get one unlimited free language.', 'wplingua' ); ?>
	</p>

	<div class="wplng-registration-consent">
		<input type="checkbox" name="wplng-accept-eula" id="wplng-accept-eula" required>
		<label for="wplng-accept-eula">
			<?php esc_html_e( 'I have read and accept the', 'wplingua' ); ?>
			<a href="https://wplingua.com/terms/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'wpLingua.com: API terms of use', 'wplingua' ); ?></a>
		</label>
	</div>

	<div hidden>
		<span id="wplng-website-locale"><?php echo esc_html( $locale ); ?></span>
		<textarea name="wplng_request_free_key" id="wplng_request_free_key"></textarea>
	</div>

	<div class="wplng-registration-actions">
		<button type="submit" id="wplng-get-free-api-submit" class="button button-primary">
			<?php esc_html_e( 'Get API key', 'wplingua' ); ?>
		</button>
	</div>
	<?php
}


/**
 * Print HTML subsection of Option page : wpLingua Register - Premium informations
 *
 * @return void
 */
function wplng_register_part_premium() {
	wplng_settings_heading(
		'sliders',
		__( 'Advanced API features', 'wplingua' ),
		__( 'To translate your website into more languages and access advanced features, visit wpLingua website.', 'wplingua' )
	);
	?>
	<ul class="wplng-registration-benefits">
		<li><?php echo wplng_settings_icon( 'check' ); ?> <?php esc_html_e( 'Use wpLingua on commercial website', 'wplingua' ); ?></li>
		<li><?php echo wplng_settings_icon( 'check' ); ?> <?php esc_html_e( 'Allow search from all languages', 'wplingua' ); ?></li>
		<li><?php echo wplng_settings_icon( 'check' ); ?> <?php esc_html_e( 'Get more target languages', 'wplingua' ); ?></li>
	</ul>
	<div class="wplng-registration-actions">
		<a class="button" href="https://wplingua.com/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'wpLingua.com: Visit website', 'wplingua' ); ?></a>
	</div>
	<?php
}
