<?php
/**
 * Settings tab "vCard".
 *
 * @package Tapfolio
 *
 * @var array $settings Current settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

WPB_Admin_UI::card_start(
	array(
		'title'       => __( 'vCard download', 'tapfolio' ),
		'description' => __( 'Visitors save a contact person to the address book of their iPhone, Android phone or computer with one tap.', 'tapfolio' ),
	)
);
?>
<table class="form-table" role="presentation">
	<tr>
		<th scope="row"><?php esc_html_e( 'Download', 'tapfolio' ); ?></th>
		<td>
			<?php echo WPB_Admin_UI::toggle( Tapfolio_Admin::field_name( 'vcard_enabled' ), (bool) $settings['vcard_enabled'], __( 'Offer a vCard (.vcf) for every published contact person', 'tapfolio' ), array( 'id' => 'tapfolio-vcard-enabled' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the helper. ?>
			<p class="description"><?php esc_html_e( 'The theme can show the download as a "Save contact" button on the page of a contact person. The vCard contains name, company, department, position, address, phone, mobile, fax, email, website and portrait. Works even when public pages are switched off; vCard links are never indexed.', 'tapfolio' ); ?></p>
		</td>
	</tr>
	<tr>
		<th scope="row"><?php esc_html_e( 'Portrait', 'tapfolio' ); ?></th>
		<td>
			<?php echo WPB_Admin_UI::toggle( Tapfolio_Admin::field_name( 'vcard_photo' ), (bool) $settings['vcard_photo'], __( 'Embed the portrait as contact photo', 'tapfolio' ), array( 'id' => 'tapfolio-vcard-photo' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the helper. ?>
			<p class="description"><?php esc_html_e( 'Cropped to a 400 × 400 px JPEG (about 30–60 KB per vCard).', 'tapfolio' ); ?></p>
		</td>
	</tr>
	<tr>
		<th scope="row"><label for="tapfolio-vcard-country"><?php esc_html_e( 'Country', 'tapfolio' ); ?></label></th>
		<td>
			<input type="text" id="tapfolio-vcard-country" class="regular-text" name="<?php echo esc_attr( Tapfolio_Admin::field_name( 'vcard_country' ) ); ?>" value="<?php echo esc_attr( $settings['vcard_country'] ); ?>" placeholder="<?php esc_attr_e( 'e.g. Germany', 'tapfolio' ); ?>" />
			<p class="description"><?php esc_html_e( 'Added to the address in the vCard. Leave empty to omit.', 'tapfolio' ); ?></p>
		</td>
	</tr>
	<tr>
		<th scope="row"><label for="tapfolio-vcard-label"><?php esc_html_e( 'Link text', 'tapfolio' ); ?></label></th>
		<td>
			<input type="text" id="tapfolio-vcard-label" class="regular-text" name="<?php echo esc_attr( Tapfolio_Admin::field_name( 'vcard_label' ) ); ?>" value="<?php echo esc_attr( $settings['vcard_label'] ); ?>" placeholder="<?php echo esc_attr( __( 'Save contact', 'tapfolio' ) ); ?>" />
		</td>
	</tr>
</table>
<?php
WPB_Admin_UI::card_end();
