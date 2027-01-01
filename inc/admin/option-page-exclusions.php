<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}


/**
 * Print HTML Option page : wpLingua Exclusions
 *
 * @return void
 */
function wplng_option_page_exclusions() {
	?>

	<div class="wrap wplng-settings-screen wplng-exclusions-screen">
		<?php
		wplng_settings_header(
			__( 'Exclusion rules', 'wplingua' ),
			__( 'Keep selected pages or parts of a page in the original language.', 'wplingua' ),
			'wplng-option-exclusions-form'
		);
		?>
		<form id="wplng-option-exclusions-form" method="post" action="options.php">
			<?php
			settings_fields( 'wplng_exclusions' );
			do_settings_sections( 'wplng_exclusions' );
			?>
			<div class="wplng-exclusion-grid">
				<?php
				wplng_settings_exclusion_card(
					'wplng_excluded_url',
					get_option( 'wplng_excluded_url', '' ),
					'link',
					__( 'Exclude URLs', 'wplingua' ),
					__( 'Skip translation for pages with a matching URL.', 'wplingua' ),
					__( 'One regular expression per line', 'wplingua' ),
					wplng_settings_url_examples( '/my-page/' )
				);
				wplng_settings_exclusion_card(
					'wplng_excluded_selectors',
					get_option( 'wplng_excluded_selectors', '' ),
					'code',
					__( 'Exclude elements', 'wplingua' ),
					__( 'Leave matching HTML elements untranslated.', 'wplingua' ),
					__( 'One CSS selector per line', 'wplingua' ),
					array(
						'#website-main-title' => __( 'Element with this ID', 'wplingua' ),
						'.author-name'        => __( 'Elements with this class', 'wplingua' ),
						'.entry-content pre'  => __( 'Preformatted text inside the entry', 'wplingua' ),
					)
				);
				?>
			</div>
			<?php wplng_settings_actions(); ?>
		</form>
	</div>
	<?php
}
