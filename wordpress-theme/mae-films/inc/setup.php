<?php
/**
 * Theme supports, assets, blocks and block styles.
 *
 * @package mae-films
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_editor_style( 'assets/css/theme.css' );
	}
);

/**
 * Front-end stylesheet and the small global script (header, menu, reveals).
 */
/**
 * Asset version: theme version plus the file's modified time, so a deploy
 * always busts browser and host caches.
 *
 * @param string $file Path relative to the theme folder.
 * @return string
 */
function mae_films_asset_version( $file ) {
	$path = get_theme_file_path( $file );
	return MAE_FILMS_VERSION . ( file_exists( $path ) ? '.' . filemtime( $path ) : '' );
}

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'mae-films', get_theme_file_uri( 'assets/css/theme.css' ), array(), mae_films_asset_version( 'assets/css/theme.css' ) );
		wp_enqueue_script(
			'mae-films',
			get_theme_file_uri( 'assets/js/theme.js' ),
			array(),
			mae_films_asset_version( 'assets/js/theme.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
);

/**
 * Adds the "js" class before first paint so reveal animations don't flash.
 */
add_action(
	'wp_head',
	function () {
		echo "<script>document.documentElement.classList.add('js');</script>\n";
	},
	1
);

/**
 * Custom blocks: video gallery and contact form.
 */
add_action(
	'init',
	function () {
		register_block_type( get_template_directory() . '/blocks/video-gallery' );
		register_block_type( get_template_directory() . '/blocks/contact-form' );
	}
);

/**
 * Button styles Mae can pick in the editor: ochre fill or outline.
 */
add_action(
	'init',
	function () {
		register_block_style(
			'core/button',
			array(
				'name'       => 'primary',
				'label'      => __( 'Ochre', 'mae-films' ),
				'is_default' => true,
			)
		);
		register_block_style(
			'core/button',
			array(
				'name'  => 'ghost',
				'label' => __( 'Outline', 'mae-films' ),
			)
		);
		register_block_style(
			'core/separator',
			array(
				'name'  => 'sprockets',
				'label' => __( 'Film sprockets', 'mae-films' ),
			)
		);
	}
);

/**
 * Pattern category for the theme's sections.
 */
add_action(
	'init',
	function () {
		register_block_pattern_category( 'mae-films', array( 'label' => __( 'Mae Films', 'mae-films' ) ) );
	}
);

/**
 * Portrait in the About section: an Image block that starts empty, so the editor
 * shows its Upload / Media Library buttons. Until a photo is chosen, visitors see
 * the "Portrait to come" frame instead of an empty box.
 */
add_filter(
	'render_block_core/image',
	function ( $content, $block ) {
		$classes = (string) ( $block['attrs']['className'] ?? '' );
		if ( ! preg_match( '/(^|\s)portrait(\s|$)/', $classes ) || ! empty( $block['attrs']['url'] ) || ! empty( $block['attrs']['id'] ) ) {
			return $content;
		}
		return sprintf(
			'<figure class="wp-block-image %1$s"><img src="%2$s" alt="" width="800" height="1000" loading="lazy" decoding="async"></figure>',
			esc_attr( $classes ),
			esc_url( get_theme_file_uri( 'assets/images/portrait-placeholder.svg' ) )
		);
	},
	10,
	2
);
