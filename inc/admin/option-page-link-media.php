<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Display the links and media rules.
 */
function wplng_option_page_link_media() {
	?>
	<div class="wrap wplng-settings-screen wplng-entries-screen">
		<?php
		wplng_settings_header(
			__( 'Links & Medias', 'wplingua' ),
			__( 'Choose which URLs visitors see in each language.', 'wplingua' )
		);
		?>
		<form id="wplng-option-link-media-form" method="post" action="options.php">
			<?php
			settings_fields( 'wplng_link_media' );
			do_settings_sections( 'wplng_link_media' );
			?>
			<div class="wplng-card wplng-beta-hidden" style="display: none;">
				<label for="wplng_link_media_entries"><?php esc_html_e( 'Debug', 'wplingua' ); ?></label>
				<textarea name="wplng_link_media_entries" id="wplng_link_media_entries"><?php echo esc_textarea( wplng_link_media_get_entries_json() ); ?></textarea>
			</div>
			<section class="wplng-card" id="wplng-section-entries-all">
				<?php wplng_option_page_link_media_entries_html(); ?>
			</section>
			<?php
			wplng_option_page_link_media_new_entry_html();
			wplng_option_page_link_media_edit_entry_html();
			?>
			<div hidden><?php submit_button(); ?></div>
		</form>
	</div>
	<?php
}

/** Display all URL rules. */
function wplng_option_page_link_media_entries_html() {
	wplng_settings_entries( wplng_link_media_get_entries(), true );
}

/** Display the new URL rule form. */
function wplng_option_page_link_media_new_entry_html() {
	wplng_settings_entry_editor( 'new', true );
}

/** Display the edit URL rule form. */
function wplng_option_page_link_media_edit_entry_html() {
	wplng_settings_entry_editor( 'edit', true );
}
