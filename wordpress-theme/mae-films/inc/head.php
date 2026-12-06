<?php
/**
 * Favicon, meta description, Open Graph and Person schema.
 * Skipped when an SEO plugin is active, so tags are never doubled.
 *
 * @package mae-films
 */

defined( 'ABSPATH' ) || exit;

/**
 * True when a common SEO plugin is handling meta tags.
 */
function mae_films_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || class_exists( 'The_SEO_Framework\Load' );
}

add_action(
	'wp_head',
	function () {
		if ( ! has_site_icon() ) {
			$svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'><rect width='64' height='64' rx='6' fill='#5E6E52'/><text x='32' y='46' text-anchor='middle' font-family='Georgia,serif' font-size='40' font-style='italic' fill='#F4EEE1'>M</text></svg>";
			echo '<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,' . rawurlencode( $svg ) . '">' . "\n";
		}
		echo '<meta name="theme-color" content="#F4EEE1">' . "\n";

		if ( ! is_front_page() ) {
			return;
		}

		if ( ! mae_films_seo_plugin_active() ) {
			$title       = get_bloginfo( 'name' );
			$description = get_bloginfo( 'description' );
			if ( '' === trim( $description ) ) {
				$description = __( 'Mae Films is a filmmaker and video editor making honest, human stories: short films, documentaries, trailers and online content.', 'mae-films' );
			}
			$image = 'https://img.youtube.com/vi/XH2qRTDVZ64/maxresdefault.jpg';
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
			printf( '<meta property="og:type" content="website">' . "\n" );
			printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( $title ) );
			printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( wp_get_document_title() ) );
			printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
			printf( '<meta property="og:url" content="%s">' . "\n", esc_url( home_url( '/' ) ) );
			printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
			printf( '<meta property="og:locale" content="en_GB">' . "\n" );
			printf( '<meta name="twitter:card" content="summary_large_image">' . "\n" );
		}

		$person = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Person',
			'@id'         => home_url( '/#mae' ),
			'name'        => get_bloginfo( 'name' ),
			'jobTitle'    => 'Filmmaker, Videographer and Editor',
			'knowsAbout'  => array( 'Directing', 'Videography', 'Screenwriting', 'Video editing', 'Documentary film' ),
			'sameAs'      => array( 'https://www.youtube.com/@the.empresssssssss' ),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $person, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	},
	5
);
