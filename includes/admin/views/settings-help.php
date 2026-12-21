<?php
/**
 * Settings tab "Shortcode" (reference).
 *
 * @package Tapfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tapfolio_attributes = array(
	'ansprechpartner_id' => __( 'ID of the contact person (see the list of contact persons).', 'tapfolio' ),
	'abteilung'          => __( 'ID or slug of a department: shows a random contact person of it, with the department\'s email and display. Takes precedence over ansprechpartner_id.', 'tapfolio' ),
	'show_vorname_name'  => __( 'true / false – name (default: true).', 'tapfolio' ),
	'color_vorname_name' => __( 'Hex color of the name, e.g. #ffffff.', 'tapfolio' ),
	'show_position'      => __( 'true / false – position (default: false).', 'tapfolio' ),
	'show_firma'         => __( 'true / false – company (default: false).', 'tapfolio' ),
	'show_separator'     => __( 'true / false – separator line (default: true).', 'tapfolio' ),
	'color_separator'    => __( 'Hex color of the separator.', 'tapfolio' ),
	'show_adresse'       => __( 'true / false – address (default: true).', 'tapfolio' ),
	'color_adresse'      => __( 'Hex color of the address.', 'tapfolio' ),
	'show_mobil'         => __( 'true / false – mobile number (default: false).', 'tapfolio' ),
	'show_fax'           => __( 'true / false – fax number (default: false).', 'tapfolio' ),
	'show_vcard'         => __( 'true / false – "Save contact" link with the vCard download (default: true, only when enabled in the vCard tab).', 'tapfolio' ),
	'class'              => __( 'Extra CSS classes of the wrapper.', 'tapfolio' ),
);

WPB_Admin_UI::card_start(
	array(
		'title'       => __( 'Shortcode', 'tapfolio' ),
		'description' => __( 'Also available as the element "Contact Person" in WPBakery (category Tapfolio).', 'tapfolio' ),
	)
);
?>
<pre class="wpb-code"><code>[tapfolio ansprechpartner_id="123"]
[tapfolio abteilung="12" color_vorname_name="#ffffff"]</code></pre>
<dl class="wpb-kv">
	<?php foreach ( $tapfolio_attributes as $tapfolio_name => $tapfolio_text ) : ?>
		<dt><code><?php echo esc_html( $tapfolio_name ); ?></code></dt>
		<dd><?php echo esc_html( $tapfolio_text ); ?></dd>
	<?php endforeach; ?>
</dl>
<p class="description"><?php esc_html_e( 'The theme can override the markup by copying templates/ansprechpartner.php to yourtheme/tapfolio/ansprechpartner.php.', 'tapfolio' ); ?></p>
<?php
WPB_Admin_UI::card_end();
