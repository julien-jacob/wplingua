<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * URL matching modes shared by the rule list and editors.
 *
 * @return array
 */
function wplng_settings_link_modes() {
	return array(
		'exactly'   => __( 'Exactly equal', 'wplingua' ),
		'partially' => __( 'Partially equal', 'wplingua' ),
		'regex'     => __( 'Regex', 'wplingua' ),
	);
}

/**
 * Display a flag next to a language name or a source label.
 *
 * @param array $language Language data.
 * @param bool  $show_name Whether to print the language name beside the flag.
 */
function wplng_settings_entry_flag( $language, $show_name = false ) {
	?>
	<img class="wplng-flag" src="<?php echo esc_url( $language['flag'] ); ?>" alt="<?php echo $show_name ? '' : esc_attr( $language['name'] ); ?>">
	<?php
	if ( $show_name ) {
		echo esc_html( $language['name'] );
	}
}

/**
 * Display dictionary entries or link and media rules.
 *
 * @param array $entries  Saved rules, in the same order used by the editor.
 * @param bool  $is_media Whether the rules replace URLs rather than text.
 */
function wplng_settings_entries( $entries, $is_media ) {
	$prefix = $is_media ? 'wplng-link-media' : 'wplng-dictionary';
	$modes  = wplng_settings_link_modes();
	$source = wplng_get_language_website();
	?>
	<div class="wplng-entries-toolbar">
		<?php
		if ( $is_media ) {
			wplng_settings_heading(
				'image',
				__( 'URL rules', 'wplingua' ),
				__( 'Replace links, images and embedded media for each language.', 'wplingua' )
			);
		} else {
			wplng_settings_heading(
				'book',
				__( 'Dictionary entries', 'wplingua' ),
				__( 'Keep words unchanged or choose how to translate them in each language.', 'wplingua' )
			);
		}
		?>
		<button type="button" class="button button-primary" id="wplng-new-rule-button">
			<?php echo wplng_settings_icon( 'plus' ); ?>
			<?php echo $is_media ? esc_html__( 'Add a rule', 'wplingua' ) : esc_html__( 'Add a dictionary entry', 'wplingua' ); ?>
		</button>
	</div>
	<?php if ( empty( $entries ) ) : ?>
		<div class="wplng-entries-empty">
			<?php if ( $is_media ) : ?>
				<h3><?php esc_html_e( 'No URL rules yet', 'wplingua' ); ?></h3>
				<p><?php esc_html_e( 'For example, point a download link to a different PDF in each language.', 'wplingua' ); ?></p>
			<?php else : ?>
				<h3><?php esc_html_e( 'No dictionary entries yet', 'wplingua' ); ?></h3>
				<p><?php esc_html_e( 'For example, add your brand name and choose “Never translate” to keep it unchanged.', 'wplingua' ); ?></p>
			<?php endif; ?>
		</div>
	<?php else : ?>
		<div id="<?php echo esc_attr( $prefix ); ?>-entries">
			<?php foreach ( $entries as $number => $entry ) : ?>
				<article class="wplng-rule <?php echo esc_attr( $prefix ); ?>-entry" wplng-rule="<?php echo esc_attr( $number ); ?>">
					<div class="wplng-rule-header">
						<h3 class="wplng-rule-name" id="wplng-rule-name-<?php echo esc_attr( $number ); ?>">
							<?php esc_html_e( 'Rule N°', 'wplingua' ); ?><?php echo esc_html( $number + 1 ); ?>
						</h3>
						<span class="wplng-rule-mode">
							<?php
							if ( $is_media ) {
								echo esc_html( $modes[ $entry['mode'] ?? 'exactly' ] ?? __( 'Error', 'wplingua' ) );
							} elseif ( empty( $entry['rules'] ) ) {
								esc_html_e( 'Never translate', 'wplingua' );
							} else {
								esc_html_e( 'Always translate', 'wplingua' );
							}
							?>
						</span>
						<div class="wplng-rule-action">
							<button type="button" class="wplng-rule-link-edit" wplng-rule="<?php echo esc_attr( $number ); ?>" aria-describedby="wplng-rule-name-<?php echo esc_attr( $number ); ?>">
								<?php echo wplng_settings_icon( 'edit' ); ?>
								<?php esc_html_e( 'Edit', 'wplingua' ); ?>
							</button>
							<button type="button" class="wplng-rule-link-remove" wplng-rule="<?php echo esc_attr( $number ); ?>" aria-describedby="wplng-rule-name-<?php echo esc_attr( $number ); ?>">
								<?php echo wplng_settings_icon( 'close' ); ?>
								<?php esc_html_e( 'Remove', 'wplingua' ); ?>
							</button>
						</div>
					</div>
					<dl class="wplng-rule-values">
						<dt><?php wplng_settings_entry_flag( $source, true ); ?></dt>
						<dd><?php echo esc_html( $entry['source'] ); ?></dd>
						<?php foreach ( $entry['rules'] ?? array() as $language_id => $rule ) : ?>
							<dt><?php wplng_settings_entry_flag( wplng_get_language_by_id( $language_id ), true ); ?></dt>
							<dd><?php echo esc_html( $rule ); ?></dd>
						<?php endforeach; ?>
					</dl>
				</article>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<?php
}

/**
 * Render one input in the text or URL editor.
 *
 * @param string $name     Input ID and name.
 * @param array  $language Input language.
 * @param bool   $is_media Whether this field takes a URL.
 * @param bool   $source   Whether this field holds the original value.
 */
function wplng_settings_entry_field( $name, $language, $is_media, $source = false ) {
	?>
	<div class="wplng-entry-field">
		<label for="<?php echo esc_attr( $name ); ?>">
			<?php
			wplng_settings_entry_flag( $language, ! $source );
			if ( $source ) {
				echo $is_media ? esc_html__( 'Original URL: ', 'wplingua' ) : esc_html__( 'Source text: ', 'wplingua' );
			}
			?>
		</label>
		<?php if ( $is_media ) : ?>
			<input type="text" name="<?php echo esc_attr( $name ); ?>" id="<?php echo esc_attr( $name ); ?>" maxlength="255" dir="ltr">
		<?php else : ?>
			<textarea class="wplng-adaptive-textarea" name="<?php echo esc_attr( $name ); ?>" id="<?php echo esc_attr( $name ); ?>" maxlength="255" rows="2" dir="auto"></textarea>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Display a new or existing entry. Keep the original selectors used for saving.
 *
 * @param string $action   Editor state, 'new' or 'edit'.
 * @param bool   $is_media Whether the rules replace URLs rather than text.
 */
function wplng_settings_entry_editor( $action, $is_media ) {
	$is_new = 'new' === $action;
	$prefix = $is_media ? 'wplng-link-media' : 'wplng-dictionary';
	?>
	<section class="wplng-card" id="wplng-section-entry-<?php echo esc_attr( $action ); ?>" style="display: none;">
		<?php
		wplng_settings_heading(
			$is_new ? 'plus' : 'edit',
			$is_new ? __( 'Add an entry', 'wplingua' ) : __( 'Edit the entry', 'wplingua' ),
			$is_media
				? __( 'Enter the original URL and at least one replacement URL.', 'wplingua' )
				: __( 'Enter a word or phrase, then choose how to translate it.', 'wplingua' )
		);
		?>
		<div class="wplng-entry-editor" id="<?php echo esc_attr( $prefix . '-entry-' . $action ); ?>">
			<div class="wplng-entry-original">
				<?php wplng_settings_entry_field( 'wplng-' . $action . '-source', wplng_get_language_website(), $is_media, true ); ?>
				<?php if ( $is_media ) : ?>
					<fieldset class="wplng-link-media-mode">
						<legend><?php esc_html_e( 'Mode: ', 'wplingua' ); ?></legend>
						<?php foreach ( wplng_settings_link_modes() as $mode => $label ) : ?>
							<label>
								<input type="radio" name="wplng_<?php echo esc_attr( $action ); ?>_mode" id="<?php echo esc_attr( 'wplng_' . $action . '_mode_' . $mode ); ?>" value="<?php echo esc_attr( $mode ); ?>" <?php checked( 'exactly', $mode ); ?>>
								<?php echo esc_html( $label ); ?>
							</label>
						<?php endforeach; ?>
					</fieldset>
				<?php else : ?>
					<label class="wplng-entry-skip">
						<input type="checkbox" id="wplng-<?php echo esc_attr( $action ); ?>-never-translate" name="wplng-<?php echo esc_attr( $action ); ?>-never-translate">
						<?php esc_html_e( 'Never translate', 'wplingua' ); ?>
					</label>
				<?php endif; ?>
			</div>
			<div id="wplng-<?php echo esc_attr( $action ); ?>-rules" class="wplng-entry-targets">
				<?php foreach ( wplng_get_languages_target() as $language ) : ?>
					<div class="wplng-<?php echo esc_attr( $action ); ?>-rule" wplng-rule="<?php echo esc_attr( $language['id'] ); ?>">
						<?php wplng_settings_entry_field( 'wplng-' . $action . '-always-translate-' . $language['id'], $language, $is_media ); ?>
					</div>
				<?php endforeach; ?>
			</div>
			<div id="wplng-<?php echo esc_attr( $action ); ?>-action-section" class="wplng-entry-actions">
				<button type="button" id="wplng-<?php echo esc_attr( $action ); ?>-cancel-button" class="button">
					<?php esc_html_e( 'Cancel', 'wplingua' ); ?>
				</button>
				<button type="button" id="<?php echo $is_new ? 'wplng-new-add-button' : 'wplng-edit-save-button'; ?>" class="button button-primary">
					<?php echo wplng_settings_icon( 'check' ); ?>
					<?php echo $is_new ? esc_html__( 'Save new entry', 'wplingua' ) : esc_html__( 'Save edited entry', 'wplingua' ); ?>
				</button>
			</div>
		</div>
	</section>
	<?php
}
