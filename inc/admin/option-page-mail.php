<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}


/**
 * Print HTML Option page : wpLingua Mail Translation
 *
 * @return void
 */
function wplng_option_page_mail() {

	$pro_is_enable = function_exists( 'wplngpro_is_enable' ) && wplngpro_is_enable();

	/**
	 * Get excluded mail addresses
	 *
	 * If the option was never saved by the user (get_option() returns
	 * false, its 3rd param, only when the option doesn't exist in DB),
	 * fallback on a default value excluding the site admin email
	 */

	$mail_exclude_address = get_option( 'wplng_mail_exclude_address', false );

	if ( false === $mail_exclude_address ) {

		$admin_email = get_option( 'admin_email' );

		$mail_exclude_address = '';

		if ( is_string( $admin_email ) && '' !== trim( $admin_email ) ) {
			$mail_exclude_address = '^' . preg_quote( $admin_email, '#' ) . '$';
		}

		$mail_exclude_address = apply_filters(
			'wplng_mail_exclude_address_default',
			$mail_exclude_address
		);
	}

	/**
	 * Get excluded URL for mail translation
	 *
	 * If the option was never saved by the user, fallback on a default
	 * value excluding the '/contact/' page, if it exists
	 */

	$mail_exclude_url = get_option( 'wplng_mail_exclude_url', false );

	if ( false === $mail_exclude_url ) {

		$mail_exclude_url = '';

		if ( get_page_by_path( 'contact', OBJECT, 'page' ) ) {
			$mail_exclude_url = '^/contact/$';
		}

		$mail_exclude_url = apply_filters(
			'wplng_mail_exclude_url_default',
			$mail_exclude_url
		);
	}
	?>

	<div class="wrap wplng-settings-screen wplng-mail-screen">
		<?php
		wplng_settings_header(
			__( 'Emails translation', 'wplingua' ),
			__( 'Send emails in the language of the page your visitor used.', 'wplingua' ),
			$pro_is_enable ? 'wplng-option-mail-form' : ''
		);
		?>
		<form id="wplng-option-mail-form" method="post" action="options.php">
			<?php
			settings_fields( 'wplng_mail' );
			do_settings_sections( 'wplng_mail' );

			// Disabled fields are not submitted: send the saved values to keep them
			if ( ! $pro_is_enable ) {
				$pro_options = array(
					'wplng_mail_enable'          => get_option( 'wplng_mail_enable' ),
					'wplng_mail_exclude_address' => $mail_exclude_address,
					'wplng_mail_exclude_url'     => $mail_exclude_url,
				);

				foreach ( $pro_options as $name => $value ) {
					echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '"/>';
				}
			}
			?>
			<section class="wplng-card">
				<?php
				wplng_settings_heading(
					'mail',
					__( 'Automatic email translation', 'wplingua' ),
					__( 'Use this for customer emails such as registration and order confirmations.', 'wplingua' )
				);
				?>
				<div class="wplng-mail-toggle">
					<label for="wplng_mail_enable">
						<?php esc_html_e( 'Translate emails automatically', 'wplingua' ); ?>
						<span class="wplng-pro-badge">PRO</span>
					</label>
					<button type="button" title="<?php esc_attr_e( 'Click to expand', 'wplingua' ); ?>" wplng-help-box="#wplng-hb-feature-mail"></button>
					<input type="checkbox" id="wplng_mail_enable" name="wplng_mail_enable" value="1" <?php checked( $pro_is_enable && get_option( 'wplng_mail_enable' ) ); ?> <?php disabled( ! $pro_is_enable ); ?>>
				</div>

				<div class="wplng-help-box" id="wplng-hb-feature-mail">
					<p><?php esc_html_e( 'Emails sent from a translated page are automatically translated into the language of that page before being sent.', 'wplingua' ); ?></p>
					<p><?php esc_html_e( 'Email translations are generated when each message is sent. They are not stored with your site translations. Use the dictionary to customize specific words or phrases.', 'wplingua' ); ?></p>
				</div>
				<p class="wplng-mail-note"><?php esc_html_e( 'Exclude site administrators and contact form notifications using the rules below.', 'wplingua' ); ?></p>
				<?php if ( ! $pro_is_enable ) : ?>
					<div class="wplng-mail-access">
						<p><?php esc_html_e( 'This feature requires a STARTER or PREMIUM plan and the wpLingua PRO plugin to be installed and activated.', 'wplingua' ); ?></p>
						<?php echo wplng_get_pro_link( '', '', 'button' ); ?>
					</div>
				<?php endif; ?>
			</section>

			<div class="wplng-exclusion-grid">
				<?php
				$label = __( 'One regular expression per line', 'wplingua' );
				wplng_settings_exclusion_card(
					'wplng_mail_exclude_address',
					$mail_exclude_address,
					'users',
					__( 'Exclude recipients', 'wplingua' ),
					__( 'Skip emails sent to matching addresses.', 'wplingua' ),
					$label,
					array(
						'^admin@example\.com$' => __( 'Only this address', 'wplingua' ),
						'admin@example\.com'   => __( 'Address contains this text', 'wplingua' ),
						'@example\.com$'       => __( 'All addresses at this domain', 'wplingua' ),
					),
					! $pro_is_enable
				);
				wplng_settings_exclusion_card(
					'wplng_mail_exclude_url',
					$mail_exclude_url,
					'link',
					__( 'Exclude URLs', 'wplingua' ),
					__( 'Skip emails triggered from matching pages.', 'wplingua' ),
					$label,
					wplng_settings_url_examples( '/contact/' ),
					! $pro_is_enable
				);
				?>
			</div>
			<?php if ( $pro_is_enable ) : ?>
				<?php wplng_settings_actions(); ?>
			<?php endif; ?>
		</form>
	</div>
	<?php
}
