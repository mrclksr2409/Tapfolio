<?php
/**
 * Central settings storage.
 *
 * @package Tapfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reads and writes the `tapfolio_settings` option.
 */
class Tapfolio_Options {

	const OPTION = 'tapfolio_settings';

	/**
	 * Option that tells the next request to flush the rewrite rules.
	 */
	const FLUSH_FLAG = 'tapfolio_flush_rewrite';

	/**
	 * Default URL slug (the one the plugin always used).
	 */
	const DEFAULT_SLUG = 'ansprechpartner';

	/**
	 * Runtime cache of the merged settings.
	 *
	 * @var array|null
	 */
	private static $cache = null;

	/**
	 * Default settings.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'slug'           => self::DEFAULT_SLUG,
			'public_pages'   => true,
			'has_archive'    => true,
			'indexable'      => true,
			'vcard_enabled'  => true,
			'vcard_photo'    => true,
			'vcard_country'  => '',
			'vcard_label'    => '',
			'update_channel' => 'stable',
		);
	}

	/**
	 * Settings fields per settings tab (unchecked checkboxes only reset the fields of the saved tab).
	 *
	 * @return array<string,string[]>
	 */
	public static function tab_fields() {
		return array(
			'general' => array( 'slug', 'public_pages', 'has_archive' ),
			'seo'     => array( 'indexable' ),
			'vcard'   => array( 'vcard_enabled', 'vcard_photo', 'vcard_country', 'vcard_label' ),
			'misc'    => array( 'update_channel' ),
		);
	}

	/**
	 * Get all settings or a single value.
	 *
	 * @param string|null $key Optional setting key.
	 * @return mixed
	 */
	public static function get( $key = null ) {
		if ( null === self::$cache ) {
			$stored      = get_option( self::OPTION, array() );
			$stored      = is_array( $stored ) ? $stored : array();
			self::$cache = array_merge( self::defaults(), array_intersect_key( $stored, self::defaults() ) );
		}

		if ( null === $key ) {
			return self::$cache;
		}

		return isset( self::$cache[ $key ] ) ? self::$cache[ $key ] : null;
	}

	/**
	 * Drop the runtime cache (after the option changed).
	 *
	 * @return void
	 */
	public static function reset_cache() {
		self::$cache = null;
	}

	/**
	 * Whether single pages and the archive are reachable on the front end.
	 *
	 * @return bool
	 */
	public static function public_pages() {
		return (bool) self::get( 'public_pages' );
	}

	/**
	 * Whether search engines may index contact person pages.
	 *
	 * @return bool
	 */
	public static function indexable() {
		/**
		 * Filters whether contact person pages may be indexed by search engines.
		 *
		 * @param bool $indexable Value from the settings.
		 */
		return (bool) apply_filters( 'tapfolio_indexable', (bool) self::get( 'indexable' ) );
	}

	/**
	 * Sanitize a URL slug. Allows nested paths like "team/ansprechpartner".
	 *
	 * @param string $slug Raw slug.
	 * @return string Sanitized slug, empty if invalid.
	 */
	public static function sanitize_slug( $slug ) {
		$parts = array_filter( array_map( 'sanitize_title', explode( '/', (string) $slug ) ) );
		return implode( '/', $parts );
	}

	/**
	 * Sanitize callback of register_setting(). Only the fields of the submitted tab change.
	 *
	 * @param mixed $input Raw input.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$input   = is_array( $input ) ? $input : array();
		$current = self::get();
		$tabs    = self::tab_fields();
		$tab     = isset( $input['_tab'] ) ? sanitize_key( $input['_tab'] ) : '';

		if ( ! isset( $tabs[ $tab ] ) ) {
			// Already sanitized (WordPress runs the callback twice when the option is first created).
			if ( array() === array_diff_key( self::defaults(), $input ) ) {
				return array_intersect_key( $input, self::defaults() );
			}
			return $current;
		}

		$clean = $current;
		foreach ( $tabs[ $tab ] as $field ) {
			switch ( $field ) {
				case 'slug':
					$slug = isset( $input['slug'] ) ? self::sanitize_slug( wp_unslash( $input['slug'] ) ) : '';
					if ( '' === $slug ) {
						add_settings_error( self::OPTION, 'slug', __( 'The URL slug must not be empty. The previous value was kept.', 'tapfolio' ) );
						$slug = $current['slug'];
					} elseif ( get_page_by_path( $slug ) ) {
						add_settings_error(
							self::OPTION,
							'slug_conflict',
							/* translators: %s: URL slug. */
							sprintf( __( 'A page with the path "%s" already exists. The contact person archive may hide it.', 'tapfolio' ), $slug ),
							'warning'
						);
					}
					$clean['slug'] = $slug;
					break;

				case 'vcard_country':
				case 'vcard_label':
					$clean[ $field ] = isset( $input[ $field ] ) ? sanitize_text_field( wp_unslash( $input[ $field ] ) ) : '';
					break;

				case 'update_channel':
					$clean['update_channel'] = isset( $input['update_channel'] ) && 'beta' === $input['update_channel'] ? 'beta' : 'stable';
					break;

				default:
					$clean[ $field ] = ! empty( $input[ $field ] );
			}
		}

		$rewrite_fields = array( 'slug', 'public_pages', 'has_archive' );
		foreach ( $rewrite_fields as $field ) {
			if ( $clean[ $field ] !== $current[ $field ] ) {
				update_option( self::FLUSH_FLAG, 1, true );
				break;
			}
		}

		if ( $clean['update_channel'] !== $current['update_channel'] ) {
			// Forget cached update data so the next check uses the new source.
			delete_site_transient( 'update_plugins' );
			delete_site_option( 'external_updates-tapfolio' );
		}

		self::reset_cache();

		return $clean;
	}
}
