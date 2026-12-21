<?php
/**
 * Settings tab "Updates".
 *
 * @package Tapfolio
 *
 * @var array $settings Current settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

WPB_Admin_UI::card_start( array( 'title' => __( 'Updates', 'tapfolio' ) ) );
?>
<table class="form-table" role="presentation">
	<tr>
		<th scope="row"><label for="tapfolio-update-channel"><?php esc_html_e( 'Update channel', 'tapfolio' ); ?></label></th>
		<td>
			<select id="tapfolio-update-channel" name="<?php echo esc_attr( Tapfolio_Admin::field_name( 'update_channel' ) ); ?>">
				<option value="stable" <?php selected( $settings['update_channel'], 'stable' ); ?>><?php esc_html_e( 'Stable (GitHub releases)', 'tapfolio' ); ?></option>
				<option value="beta" <?php selected( $settings['update_channel'], 'beta' ); ?>><?php esc_html_e( 'Beta (beta branch)', 'tapfolio' ); ?></option>
			</select>
			<p class="description"><?php esc_html_e( 'The beta channel offers updates from the current state of the beta branch. These versions may be unstable — do not use it on production sites. Switching back to stable does not downgrade: the next stable release is installed once its version is higher.', 'tapfolio' ); ?></p>
		</td>
	</tr>
</table>
<?php
WPB_Admin_UI::card_end();
