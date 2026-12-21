<?php
/**
 * Settings tab "Search Engines".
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
		'title'       => __( 'Google & other search engines', 'tapfolio' ),
		'description' => __( 'Controls whether the pages of the contact persons may appear in search results.', 'tapfolio' ),
		'actions'     => $settings['indexable']
			? WPB_Admin_UI::badge( __( 'Indexed', 'tapfolio' ), 'success', true )
			: WPB_Admin_UI::badge( __( 'Not indexed', 'tapfolio' ), 'warning', true ),
	)
);

if ( ! Tapfolio_Options::public_pages() ) {
	echo WPB_Admin_UI::alert( __( 'Public pages are switched off, so there is nothing to index. The setting applies as soon as they are switched on again.', 'tapfolio' ), 'info' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the helper.
}

if ( '0' === (string) get_option( 'blog_public' ) ) {
	echo WPB_Admin_UI::alert( __( 'The whole site is hidden from search engines (Settings → Reading). That overrides this setting.', 'tapfolio' ), 'warning' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the helper.
}
?>
<table class="form-table" role="presentation">
	<tr>
		<th scope="row"><?php esc_html_e( 'Indexing', 'tapfolio' ); ?></th>
		<td>
			<?php echo WPB_Admin_UI::toggle( Tapfolio_Admin::field_name( 'indexable' ), (bool) $settings['indexable'], __( 'Allow Google and other search engines to index contact person pages', 'tapfolio' ), array( 'id' => 'tapfolio-indexable' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the helper. ?>
			<p class="description"><?php esc_html_e( 'Off: single pages and the overview page get "noindex, nofollow" (meta tag and X-Robots-Tag header) and are removed from the XML sitemap. Works with the WordPress sitemap, Yoast SEO and Rank Math. Pages that are already indexed disappear from Google after the next crawl.', 'tapfolio' ); ?></p>
		</td>
	</tr>
</table>
<?php
WPB_Admin_UI::card_end();
