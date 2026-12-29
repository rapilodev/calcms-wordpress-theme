<?php
/**
 * piradio – eigenständiges Theme mit calcms-Einbindung.
 */

defined( 'ABSPATH' ) || exit;

define( 'PIRADIO_STREAM', 'https://streaming.fueralle.org/fr-bb' );

function piradio_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'custom-logo', array( 'height' => 96, 'width' => 240, 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array(
		'primary' => 'Hauptmenü',
		'extra'   => 'Kopf rechts (z. B. English)',
		'footer'  => 'Fußzeile',
	) );
}
add_action( 'after_setup_theme', 'piradio_setup' );

// gleiche ID wie bei Twenty Sixteen, damit die Widgets übernommen werden können
function piradio_widgets() {
	register_sidebar( array(
		'name'          => 'Seitenleiste',
		'id'            => 'sidebar-1',
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
}
add_action( 'widgets_init', 'piradio_widgets' );

// Dateidatum als Version, damit Browser nach Änderungen neu laden
function piradio_version( $file ) {
	return file_exists( $file ) ? (string) filemtime( $file ) : null;
}

function piradio_assets() {
	$dir  = get_stylesheet_directory();
	$uri  = get_stylesheet_directory_uri();
	$root = $_SERVER['DOCUMENT_ROOT'];

	wp_enqueue_style( 'calcms', '/agenda/css/calcms.css', array(), piradio_version( $root . '/agenda/css/calcms.css' ) );
	wp_enqueue_style( 'piradio', get_stylesheet_uri(), array( 'calcms' ), piradio_version( $dir . '/style.css' ) );

	wp_enqueue_script( 'calcms', '/agenda/js/calcms.js', array(), piradio_version( $root . '/agenda/js/calcms.js' ), true );
	wp_enqueue_script( 'calcms-cust', '/agenda/js/calcms.cust.js', array( 'calcms' ), piradio_version( $root . '/agenda/js/calcms.cust.js' ), true );
	// nach calcms.cust.js, weil die Kapseln dort angelegt werden
	wp_enqueue_script( 'piradio', $uri . '/assets/js/theme.js', array( 'calcms-cust' ), piradio_version( $dir . '/assets/js/theme.js' ), true );
	wp_localize_script( 'piradio', 'piradio', array(
		'listCss'   => $uri . '/assets/css/programm.css?ver=' . piradio_version( $dir . '/assets/css/programm.css' ),
		'widgetCss' => $uri . '/assets/css/widgets.css?ver=' . piradio_version( $dir . '/assets/css/widgets.css' ),
	) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'piradio_assets' );

add_filter( 'body_class', function ( $classes ) {
	if ( is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'has-sidebar';
	}
	return $classes;
} );

// REST-API nur für Angemeldete
add_filter( 'rest_authentication_errors', function ( $result ) {
	if ( ! empty( $result ) ) {
		return $result;
	}
	if ( ! is_user_logged_in() ) {
		return new WP_Error( '401', 'not allowed.', array( 'status' => 401 ) );
	}
	return $result;
} );
