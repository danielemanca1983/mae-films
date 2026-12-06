<?php
/**
 * Mae Films block theme.
 *
 * @package mae-films
 */

defined( 'ABSPATH' ) || exit;

define( 'MAE_FILMS_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );

require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/videos.php';
require_once get_template_directory() . '/inc/contact.php';
require_once get_template_directory() . '/inc/head.php';
