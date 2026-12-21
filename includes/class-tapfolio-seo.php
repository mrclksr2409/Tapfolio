<?php
/**
 * Search engine indexing of contact person pages.
 *
 * @package Tapfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * When indexing is disabled: robots meta + X-Robots-Tag "noindex, nofollow" and no sitemap entries
 * (WordPress core sitemaps, Yoast SEO and Rank Math).
 *
 * The robots.txt is deliberately not used: a blocked URL cannot be crawled, so search engines would
 * never see the noindex and could keep already indexed pages.
 */
class Tapfolio_SEO {

	/**
	 * Hook up.
	 *
	 * @return void
	 */
	public static function init() {
		add_filter( 'wp_robots', array( __CLASS__, 'wp_robots' ), 100 );
		add_action( 'template_redirect', array( __CLASS__, 'send_header' ) );
		add_filter( 'wp_sitemaps_post_types', array( __CLASS__, 'core_sitemap' ) );

		// Yoast SEO.
		add_filter( 'wpseo_robots', array( __CLASS__, 'yoast_robots' ), 100 );
		add_filter( 'wpseo_sitemap_exclude_post_type', array( __CLASS__, 'exclude_post_type' ), 10, 2 );

		// Rank Math.
		add_filter( 'rank_math/frontend/robots', array( __CLASS__, 'rank_math_robots' ), 100 );
		add_filter( 'rank_math/sitemap/exclude_post_type', array( __CLASS__, 'exclude_post_type' ), 10, 2 );
	}

	/**
	 * Whether the current request is a contact person page that must not be indexed.
	 *
	 * @return bool
	 */
	public static function is_blocked_request() {
		if ( Tapfolio_Options::indexable() ) {
			return false;
		}
		return is_singular( Tapfolio_Post_Type::POST_TYPE ) || is_post_type_archive( Tapfolio_Post_Type::POST_TYPE );
	}

	/**
	 * Core robots meta tag.
	 *
	 * @param array $robots Robots directives.
	 * @return array
	 */
	public static function wp_robots( $robots ) {
		if ( ! self::is_blocked_request() ) {
			return $robots;
		}
		unset( $robots['index'], $robots['follow'], $robots['max-image-preview'] );
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
		return $robots;
	}

	/**
	 * X-Robots-Tag header (also covers themes without wp_head()).
	 *
	 * @return void
	 */
	public static function send_header() {
		if ( self::is_blocked_request() && ! headers_sent() ) {
			header( 'X-Robots-Tag: noindex, nofollow', true );
		}
	}

	/**
	 * Remove the post type from the core sitemap.
	 *
	 * @param array $post_types Post types in the sitemap.
	 * @return array
	 */
	public static function core_sitemap( $post_types ) {
		if ( ! Tapfolio_Options::indexable() ) {
			unset( $post_types[ Tapfolio_Post_Type::POST_TYPE ] );
		}
		return $post_types;
	}

	/**
	 * Yoast SEO robots meta.
	 *
	 * @param string $robots Robots value.
	 * @return string
	 */
	public static function yoast_robots( $robots ) {
		return self::is_blocked_request() ? 'noindex, nofollow' : $robots;
	}

	/**
	 * Rank Math robots meta.
	 *
	 * @param array $robots Robots directives.
	 * @return array
	 */
	public static function rank_math_robots( $robots ) {
		if ( ! self::is_blocked_request() ) {
			return $robots;
		}
		$robots['index']  = 'noindex';
		$robots['follow'] = 'nofollow';
		return $robots;
	}

	/**
	 * Exclude the post type from the Yoast / Rank Math sitemaps.
	 *
	 * @param bool   $exclude   Whether to exclude.
	 * @param string $post_type Post type.
	 * @return bool
	 */
	public static function exclude_post_type( $exclude, $post_type ) {
		if ( Tapfolio_Post_Type::POST_TYPE === $post_type && ! Tapfolio_Options::indexable() ) {
			return true;
		}
		return $exclude;
	}
}
