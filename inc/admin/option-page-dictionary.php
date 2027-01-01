<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Display the dictionary and any translations affected by the previous save.
 */
function wplng_option_page_dictionary() {
	$updates = get_transient( 'wplng_dictionary_updated_data' );
	delete_transient( 'wplng_dictionary_updated_data' );

	?>
	<div class="wrap wplng-settings-screen wplng-entries-screen">
		<?php
		wplng_settings_header(
			__( 'Dictionary', 'wplingua' ),
			__( 'Set translation rules for words and phrases across your website.', 'wplingua' )
		);
		?>
		<form id="wplng-option-dictionary-form" method="post" action="options.php">
			<?php
			settings_fields( 'wplng_dictionary' );
			do_settings_sections( 'wplng_dictionary' );

			if ( ! empty( $updates ) ) {
				wplng_option_page_dictionary_update_translations_html( $updates );
			}
			?>
			<div class="wplng-card wplng-beta-hidden" style="display: none;">
				<label for="wplng_dictionary_entries"><?php esc_html_e( 'Debug', 'wplingua' ); ?></label>
				<textarea name="wplng_dictionary_entries" id="wplng_dictionary_entries"><?php echo esc_textarea( wplng_dictionary_get_entries_json() ); ?></textarea>
			</div>
			<section class="wplng-card" id="wplng-section-entries-all" <?php if ( ! empty( $updates ) ) : ?>style="display: none;"<?php endif; ?>>
				<?php wplng_option_page_dictionary_entries_html(); ?>
			</section>
			<?php
			wplng_option_page_dictionary_new_entry_html();
			wplng_option_page_dictionary_edit_entry_html();
			?>
			<div hidden><?php submit_button(); ?></div>
		</form>
	</div>
	<?php
}

/**
 * List translations affected by new dictionary rules and track AJAX progress.
 *
 * @param array $translations_to_update Items with post_id, source and impacted_languages.
 */
function wplng_option_page_dictionary_update_translations_html( $translations_to_update ) {
	?>
	<section id="wplng-section-dictionary-update-translations" class="wplng-card">
		<?php
		wplng_settings_heading(
			'translate',
			__( 'Update translations', 'wplingua' ),
			__( 'The latest dictionary changes affect the translations below.', 'wplingua' )
		);
		?>
		<div class="wplng-update-summary">
			<div class="wplng-dictionary-update-subsection-info">
				<?php
				printf(
					/* translators: %d: Number of affected translations. */
					esc_html__( 'Number of translations to update: %d', 'wplingua' ),
					count( $translations_to_update )
				);
				?>
			</div>
			<div class="wplng-dictionary-update-subsection-launch wplng-entry-actions">
				<button type="button" class="button wplng-dictionary-update-button-ignore">
					<?php esc_html_e( 'Ignore', 'wplingua' ); ?>
				</button>
				<button type="button" class="button button-primary wplng-dictionary-update-button-start">
					<?php echo wplng_settings_icon( 'translate' ); ?>
					<?php esc_html_e( 'Update translations', 'wplingua' ); ?>
				</button>
			</div>
			<div class="wplng-dictionary-update-subsection-info-progress" role="status" style="display: none;">
				<?php esc_html_e( 'Translations are currently being updated.', 'wplingua' ); ?>
				<p>
					<?php
					printf(
						/* translators: %1$s: Processed translations and total. */
						esc_html__( 'Number of translations updated: %1$s', 'wplingua' ),
						'<span class="wplng-count-processed">0</span> / ' . count( $translations_to_update )
					);
					?>
				</p>
			</div>
			<div class="wplng-dictionary-update-subsection-info-end" style="display: none;">
				<p role="status"><?php esc_html_e( 'End of translations update.', 'wplingua' ); ?></p>
				<button type="button" class="button button-primary wplng-dictionary-update-button-end">
					<?php esc_html_e( 'Back to the dictionary', 'wplingua' ); ?>
				</button>
			</div>
		</div>
		<?php
		foreach ( $translations_to_update as $translation_to_update ) :
			if ( ! isset( $translation_to_update['post_id'], $translation_to_update['source'], $translation_to_update['impacted_languages'] )
				|| ( 'all' !== $translation_to_update['impacted_languages']
					&& ! is_array( $translation_to_update['impacted_languages'] )
				)
			) {
				continue;
			}

			// jQuery parses arrays automatically. Leave the literal "all" unquoted.
			$impacted_languages_attr = 'all';
			if ( 'all' !== $translation_to_update['impacted_languages'] ) {
				$impacted_languages_attr = wp_json_encode( $translation_to_update['impacted_languages'] );
			}

			$check = wplng_encryption_encrypt( $translation_to_update['post_id'] . '-' . $impacted_languages_attr );

			// Truncate source at the last word boundary before 200 characters.
			$source_display = $translation_to_update['source'];
			if ( mb_strlen( $source_display ) > 200 ) {
				$source_display = mb_substr( $source_display, 0, 200 );
				$last_space     = mb_strrpos( $source_display, ' ' );
				if ( false !== $last_space ) {
					$source_display = mb_substr( $source_display, 0, $last_space );
				}
				$source_display .= '…';
			}
			?>
			<div class="wplng-dictionary-text-to-update-entry"
				data-post-id="<?php echo esc_attr( $translation_to_update['post_id'] ); ?>"
				data-impacted-languages="<?php echo esc_attr( $impacted_languages_attr ); ?>"
				data-check="<?php echo esc_attr( $check ); ?>">
				<span class="wplng-dictionary-update-state dashicons" aria-hidden="true"></span>
				<strong><?php esc_html_e( 'ID: ', 'wplingua' ); ?><?php echo esc_html( $translation_to_update['post_id'] ); ?></strong>
				<p class="wplng-dictionary-text-to-update"><?php echo esc_html( $source_display ); ?></p>
			</div>
		<?php endforeach; ?>
	</section>
	<?php
}

/** Display all dictionary entries. */
function wplng_option_page_dictionary_entries_html() {
	wplng_settings_entries( wplng_dictionary_get_entries(), false );
}

/** Display the new dictionary entry form. */
function wplng_option_page_dictionary_new_entry_html() {
	wplng_settings_entry_editor( 'new', false );
}

/** Display the edit dictionary entry form. */
function wplng_option_page_dictionary_edit_entry_html() {
	wplng_settings_entry_editor( 'edit', false );
}
