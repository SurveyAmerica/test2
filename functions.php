<?php

/**
 * Do not allow this file to be loaded directly
 */

if ( ! function_exists( 'add_action' ) ) {
	die( 'Nothing to do...' );
}


define( 'WP_DRUDGE_CURRENT_VERSION', '2.8.2' );
define( 'WP_DRUDGE_INC_PATH', dirname( __FILE__ ) );


/**
 * Required files for theme functionality
 * See the file itself for description
 */

require_once WP_DRUDGE_INC_PATH . '/admin/admin-functions.php';
require_once WP_DRUDGE_INC_PATH . '/inc/classes/wpdrudgeThemeSettings.php';
require_once WP_DRUDGE_INC_PATH . '/inc/theme-data-lookup.php';
require_once WP_DRUDGE_INC_PATH . '/inc/helpers.php';
require_once WP_DRUDGE_INC_PATH . '/inc/drudge-advertising.php';
require_once WP_DRUDGE_INC_PATH . '/inc/essentials.php';
require_once WP_DRUDGE_INC_PATH . '/inc/widget-master.php';
require_once WP_DRUDGE_INC_PATH . '/inc/mobile.php';
require_once WP_DRUDGE_INC_PATH . '/inc/metas.php';
require_once WP_DRUDGE_INC_PATH . '/inc/display-functions.php';
require_once WP_DRUDGE_INC_PATH . '/inc/theme-data-filters.php';
require_once WP_DRUDGE_INC_PATH . '/inc/theme-display-actions.php';
require_once WP_DRUDGE_INC_PATH . '/inc/mobile.php';
require_once WP_DRUDGE_INC_PATH . '/inc/ajax.php';
require_once WP_DRUDGE_INC_PATH . '/inc/legacy-functions.php';
require_once WP_DRUDGE_INC_PATH . '/inc/classes/wpdrudgeShortcodeFields.php';

/**
 * Required content width
 * TODO: figure out correct value for this
 */

if ( ! isset( $content_width ) ) {
	$content_width = 705;
}

/**
 * Init actions for this theme
 */
function wpdrudge_init() {

	$version = get_option( 'wpdrudge_current_version' );

	// Check for older versions and run the repair functions
	// This will only run when the theme is updated

	if ( empty( $version ) || version_compare( $version, WP_DRUDGE_CURRENT_VERSION ) < 0 ) {
		require_once 'admin/repair.php';
	}

	if ( version_compare( $version, WP_DRUDGE_CURRENT_VERSION ) != 0 ) {
		update_option( 'wpdrudge_current_version', WP_DRUDGE_CURRENT_VERSION );
	}

	// Adding back the Link manager

	add_filter( 'pre_option_link_manager_enabled', '__return_true' );

	// Add settings page
	// Defined in inc/settings.php

	if ( is_admin() || ! get_option( 'wpdrudge_settings_array' ) ) {

		new wpdrudgeThemeSettings();
	}

	// Translation files

	load_plugin_textdomain( 'wpdrudge', FALSE, get_template_directory() . '/languages' );

	// Adding support for thumbnails on specific post types

	add_post_type_support( 'post', array( 'thumbnail' ) );
	add_post_type_support( 'wpdrudge_ad', array( 'thumbnail' ) );

}

add_action( 'init', 'wpdrudge_init' );


/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */

function wpdrudge_setup() {

	global $wp_version;

	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 * TODO: Investigate changing this to the theme slug. Repercussions?
	 */

	load_theme_textdomain( 'wpdrudge', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.

	add_theme_support( 'automatic-feed-links' );

	// Thumbnails

	add_theme_support( 'post-thumbnails' );

	// Navigation menu locations supported

	register_nav_menus( array(
		'site-top' => 'Site top navigation',
		'header'   => 'Header navigation',
		'footer'   => 'Footer links',
		'mobile'   => 'Menu for mobile site'
	) );

	// Enable support for HTML5 markup in specific places
	// TODO: Check for other options available

	add_theme_support(
		'html5',
		array(
			'comment-list',
			'search-form',
			'comment-form',
			'gallery',
		)
	);

	// Let WordPress manage the document title
	add_theme_support( 'title-tag' );

	/*
	 * Header image support
	 */

	$header_defaults = array(
		'header-text' => FALSE,
	);

	// If this install uses the old logo setting, save as the current logo
	// TODO: Very old option, can probably remove this

	if ( $old_logo = wpd_get_key( 'wpd_display_logo' ) ) {
		$header_defaults['default-image'] = $old_logo;
	}

	// Check for version for header support
	// TODO: remove this check, not relevant anymore

	if ( version_compare( $wp_version, '3.4', '>=' ) ) {
		add_theme_support( 'custom-header', $header_defaults );
	}

	/*
	 * Background image and color
	 */

	$bg_defaults = array();

	// TODO: Very old option, can probably remove this
	if ( $old_color = wpd_get_key( 'wpd_style_bgcolor' ) ) {
		$bg_defaults['default-color'] = $old_color;
	}

	// TODO: remove this check, not relevant anymore
	if ( version_compare( $wp_version, '3.4', '>=' ) ) {
		add_theme_support( 'custom-background', $bg_defaults );
	}
}

add_action( 'after_setup_theme', 'wpdrudge_setup' );


/**
 * Redirect single post pages for Posted Links
 * Activates on single posts if the setting is turned on and there is an outbound link
 */

function wpd_posted_link_redirect () {

	// Other tab of the settings page determines this behavior
	if ( in_array( wpd_get_key( 'wpd_posted_link_redirect' ), array( 'yes', 'home' ) ) && is_singular( 'post' ) ) {

		// Does this post have an outbound link?
		if ( $redirect = get_post_meta( get_the_ID(), 'link', TRUE ) ) {

			// If setting is to redirect to homepage, change the redirect link
			if ( wpd_get_key( 'wpd_posted_link_redirect' ) === 'home' ) {
				$redirect = home_url();
			}

			wp_redirect( $redirect );
			die();
		}
	}
}

add_action( 'template_redirect', 'wpd_posted_link_redirect' );


if ( ! function_exists( 'wpdrudge_create_linkfeed' ) ) {

	/**
	 * Creates a custom RSS feed for posted links
	 * This is behind a function_exists check so the template can can overridden
	 *
	 * TODO: Check the basic WP feed template for updates and map over (regularly)
	 */

	function wpdrudge_create_linkfeed() {

		load_template( get_template_directory() . '/wp-drudge-feed.php' );
	}
}

add_action( 'do_feed_linkfeed', 'wpdrudge_create_linkfeed', 10 );


/**
 * Enqueue scripts and styles for the front end of the site
 */

function wpdrudge_enqueue_scripts() {

	// Main, global stylesheet

	wp_enqueue_style(
		'wpdrudge-main',
		get_template_directory_uri() . '/css/main-new.css',
		FALSE,
		WP_DRUDGE_CURRENT_VERSION
	);

	// Comment reply JS

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	// Main, global JS

	wp_enqueue_script(
		'wpdrudge-main',
		get_template_directory_uri() . '/js/main.js',
		array( 'jquery' ),
		WP_DRUDGE_CURRENT_VERSION,
		TRUE
	);

	wp_localize_script(
		'wpdrudge-main',
		'wpdrudgeAjaxScript',
		array(
			'ajaxurl' => admin_url( 'admin-ajax.php' ),
		)
	);

	// Responsive CSS, if desired
	// TODO: probably good to combine a single CSS for for responsive on/off instead loading a separate one

	if (
		wpd_get_key( 'wpd_mobile_responsive' ) == 'yes' ||
		( wpd_get_key( 'wpd_mobile_responsive' ) == 'all pages except front' && ! is_front_page() )
	) {

		wp_enqueue_style(
			'wpdrudge-mobile',
			get_template_directory_uri() . '/css/responsive.css',
			FALSE,
			WP_DRUDGE_CURRENT_VERSION
		);
	}
}

add_action( 'wp_enqueue_scripts', 'wpdrudge_enqueue_scripts' );