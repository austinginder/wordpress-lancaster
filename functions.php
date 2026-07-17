<?php
/**
 * WordPress Lancaster theme.
 */

defined( 'ABSPATH' ) || exit;

define( 'WPL_THEME_VERSION', '1.1.0' );

require_once get_template_directory() . '/inc/updater.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'script', 'style' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'wpl-fonts', 'https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..800;1,400..800&family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap', array(), null );
	wp_enqueue_style( 'wpl-style', get_stylesheet_uri(), array( 'wpl-fonts' ), WPL_THEME_VERSION );
	wp_enqueue_script( 'wpl-main', get_template_directory_uri() . '/assets/js/main.js', array(), WPL_THEME_VERSION, true );

	// Accent color from the wpl-community plugin settings.
	$accent = wpl_theme_accent();
	wp_add_inline_style( 'wpl-style', sprintf(
		':root { --accent: %1$s; --accent-hover: %2$s; }',
		sanitize_hex_color( $accent ),
		sanitize_hex_color( wpl_theme_accent_hover( $accent ) )
	) );
} );

add_action( 'wp_resource_hints', function ( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}, 10, 2 );

// Apply the saved theme before first paint to avoid a flash of wrong theme.
add_action( 'wp_head', function () {
	?>
	<script>
	(function () {
		var t;
		try { t = localStorage.getItem("wpl-theme"); } catch (e) {}
		if (t !== "light" && t !== "dark") {
			t = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
		}
		document.documentElement.dataset.theme = t;
	})();
	</script>
	<?php
}, 0 );

/**
 * Plugin-backed values with fallbacks so the theme renders even if
 * wpl-community is deactivated.
 */
function wpl_theme_accent() {
	return function_exists( 'wpl_accent' ) ? wpl_accent() : '#3858e9';
}

function wpl_theme_accent_hover( $accent ) {
	$map = array(
		'#3858e9' => '#1d35b4',
		'#21759b' => '#155a79',
		'#7f54b3' => '#61408a',
		'#d63638' => '#a92b2d',
	);
	return isset( $map[ $accent ] ) ? $map[ $accent ] : '#1d35b4';
}

function wpl_theme_localmeet_url() {
	return function_exists( 'wpl_localmeet_url' ) ? wpl_localmeet_url() : 'https://localmeet.io/group/wordpress-lancaster';
}

function wpl_theme_directions_url() {
	return function_exists( 'wpl_directions_url' ) ? wpl_directions_url() : 'https://goo.gl/maps/2NFNcZFxQC1qi8M66';
}

function wpl_theme_show_banner() {
	return function_exists( 'wpl_show_wordcamp_banner' ) ? wpl_show_wordcamp_banner() : false;
}

function wpl_theme_next_meetup_date() {
	return function_exists( 'wpl_next_meetup_date' ) ? wpl_next_meetup_date() : '';
}

function wpl_theme_next_meetup_short() {
	return function_exists( 'wpl_next_meetup_short' ) ? wpl_next_meetup_short() : '';
}

function wpl_theme_recent_topics() {
	return function_exists( 'wpl_recent_topics' ) ? wpl_recent_topics( 6 ) : array();
}

function wpl_theme_wordcamps() {
	return function_exists( 'wpl_wordcamps' ) ? wpl_wordcamps() : array();
}

function wpl_theme_venue_photo_id() {
	return function_exists( 'wpl_venue_photo_id' ) ? wpl_venue_photo_id() : 0;
}
