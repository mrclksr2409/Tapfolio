<?php
/**
 * Settings tab "URL".
 *
 * @package Tapfolio
 *
 * @var array $settings Current settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tapfolio_archive = Tapfolio_Options::public_pages() && $settings['has_archive'] ? get_post_type_archive_link( Tapfolio_Post_Type::POST_TYPE ) : '';

WPB_Admin_UI::card_start(
	array(
		'title'       => __( 'Pages of the contact persons', 'tapfolio' ),
		'description' => __( 'Contact persons can have their own pages and an overview page in addition to the shortcode.', 'tapfolio' ),
	)
);
?>
<table class="form-table" role="presentation">
	<tr>
		<th scope="row"><?php esc_html_e( 'Public pages', 'tapfolio' ); ?></th>
		<td>
			<?php echo WPB_Admin_UI::toggle( Tapfolio_Admin::field_name( 'public_pages' ), (bool) $settings['public_pages'], __( 'Contact persons have their own page', 'tapfolio' ), array( 'id' => 'tapfolio-public-pages' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the helper. ?>
			<p class="description"><?php esc_html_e( 'Off: contact persons are only shown through the shortcode; their URLs return 404.', 'tapfolio' ); ?></p>
		</td>
	</tr>
	<tr>
		<th scope="row"><label for="tapfolio-slug"><?php esc_html_e( 'URL slug', 'tapfolio' ); ?></label></th>
		<td>
			<code><?php echo esc_html( trailingslashit( home_url() ) ); ?></code><input type="text" id="tapfolio-slug" class="regular-text code" name="<?php echo esc_attr( Tapfolio_Admin::field_name( 'slug' ) ); ?>" value="<?php echo esc_attr( $settings['slug'] ); ?>" required /><code>/max-mustermann/</code>
			<p class="description"><?php esc_html_e( 'Lowercase letters, digits and hyphens; use "/" for nested paths (e.g. "team/contacts"). The permalinks are updated automatically when you save.', 'tapfolio' ); ?></p>
		</td>
	</tr>
	<tr>
		<th scope="row"><?php esc_html_e( 'Overview page', 'tapfolio' ); ?></th>
		<td>
			<?php echo WPB_Admin_UI::toggle( Tapfolio_Admin::field_name( 'has_archive' ), (bool) $settings['has_archive'], __( 'Show all contact persons under the URL slug', 'tapfolio' ), array( 'id' => 'tapfolio-has-archive' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the helper. ?>
			<?php if ( $tapfolio_archive ) : ?>
				<p class="description"><a href="<?php echo esc_url( $tapfolio_archive ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $tapfolio_archive ); ?></a></p>
			<?php endif; ?>
		</td>
	</tr>
</table>
<?php
WPB_Admin_UI::card_end();
