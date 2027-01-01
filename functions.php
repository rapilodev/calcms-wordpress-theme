<?php
/**
 * calcms-radio – eigenständiges Theme mit calcms-Einbindung.
 */

defined( 'ABSPATH' ) || exit;

// Logo: das Bild selbst ist die WordPress-Einstellung unter "Website-Identität"
function calcms_radio_customize_logo( $wp_customize ) {
	$wp_customize->add_setting( 'calcms_radio_invert_logo', array(
		'default'           => true,
		'sanitize_callback' => 'rest_sanitize_boolean',
	) );
	$wp_customize->add_control( 'calcms_radio_invert_logo', array(
		'section'     => 'title_tagline',
		'type'        => 'checkbox',
		'priority'    => 9,
		'label'       => 'Logo im Nachtmodus invertieren',
		'description' => 'Für schwarze Logos auf weißem Grund. Bei farbigen Logos ausschalten.',
	) );
}
add_action( 'customize_register', 'calcms_radio_customize_logo' );

// Höhe des Logos in Pixeln; die Breite folgt aus dem Seitenverhältnis
function calcms_radio_logo_height( $value = null ) {
	$height = absint( null === $value ? get_theme_mod( 'calcms_radio_logo_height', 36 ) : $value );
	return $height ? min( 160, max( 16, $height ) ) : 36;
}
add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_setting( 'calcms_radio_logo_height', array( 'default' => 36, 'sanitize_callback' => 'calcms_radio_logo_height' ) );
	$wp_customize->add_control( 'calcms_radio_logo_height', array(
		'section'     => 'title_tagline',
		'type'        => 'number',
		'priority'    => 9,
		'label'       => 'Höhe des Logos (Pixel)',
		'description' => '16 bis 160. Auf schmalen Bildschirmen etwas kleiner.',
		'input_attrs' => array( 'min' => 16, 'max' => 160, 'step' => 1 ),
	) );
} );

require_once get_template_directory() . '/inc/visibility.php';
require_once get_template_directory() . '/inc/virtual-page.php';
require_once get_template_directory() . '/inc/block-header.php';
require_once get_template_directory() . '/inc/block-footer.php';
require_once get_template_directory() . '/inc/svg-upload.php';
require_once get_template_directory() . '/inc/class-audio-player-widget.php';
require_once get_template_directory() . '/inc/class-calcms-widget.php';
require_once get_template_directory() . '/inc/class-site-search-widget.php';
require_once get_template_directory() . '/inc/setup.php';

// Widget-Bereiche im Kopf, z. B. für den Audio-Stream-Player
function calcms_radio_header_widgets() {
	$areas = array(
		'header-logo'  => 'Kopf: unter dem Logo',
		'header-right' => 'Kopf: ganz rechts',
	);
	foreach ( $areas as $id => $name ) {
		register_sidebar( array(
			'name'          => $name,
			'id'            => $id,
			'description'   => 'Gilt, solange der Kopf nicht im Website-Editor gespeichert ist.',
			'before_widget' => '<div id="%1$s" class="header-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="screen-reader-text">',
			'after_title'   => '</h2>',
		) );
	}
	register_widget( 'Calcms_Radio_Player_Widget' );
	register_widget( 'Calcms_Radio_Search_Widget' );
	register_widget( 'Calcms_Radio_List_Widget' );
	register_widget( 'Calcms_Radio_Calendar_Widget' );
	register_widget( 'Calcms_Radio_Playlist_Widget' );
	register_widget( 'Calcms_Radio_Comments_Widget' );
	register_widget( 'Calcms_Radio_Now_Widget' );
	register_widget( 'Calcms_Radio_Site_Search_Widget' );
}
add_action( 'widgets_init', 'calcms_radio_header_widgets', 11 );

// Zeigt das HTML etwas an? Text oder ein Element, das für sich sichtbar ist (auch die calcms-Tags)
function calcms_radio_filled( $html ) {
	$html = (string) preg_replace( '#<!--.*?-->|<(script|style)\b.*?</\1>#is', '', (string) $html );
	if ( preg_match( '#<(img|svg|picture|video|audio|iframe|object|embed|canvas|input|select|textarea|button|hr|[a-z]+-[a-z0-9-]+)\b#i', $html ) ) {
		return true;
	}
	$text = html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	return '' !== preg_replace( '/[\s\x{00a0}]+/u', '', $text );
}

// Hat ein fremdes Widget Inhalt? Eine Überschrift allein zählt nicht.
// Die Widgets des Themes entscheiden das selbst und dürfen nicht zur Probe laufen.
function calcms_radio_widget_filled( $widget, $instance, $args ) {
	if ( 0 === strpos( get_class( $widget ), 'Calcms_Radio_' ) ) {
		return true;
	}
	$args = array_merge( $args, array( 'before_widget' => '', 'after_widget' => '', 'before_title' => '<!--title', 'after_title' => 'title-->' ) );
	ob_start();
	$widget->widget( $args, $instance );
	return calcms_radio_filled( ob_get_clean() );
}

// leere Widgets samt Rahmen und Überschrift weglassen, in allen Bereichen
add_filter( 'widget_display_callback', function ( $instance, $widget, $args ) {
	return false === $instance || calcms_radio_widget_filled( $widget, $instance, $args ) ? $instance : false;
}, 99, 3 );

// die Einträge eines Menüs, '' wenn keines zugewiesen oder es leer ist
function calcms_radio_menu( $location, $depth ) {
	if ( ! has_nav_menu( $location ) ) {
		return '';
	}
	return (string) wp_nav_menu( array( 'theme_location' => $location, 'container' => false, 'depth' => $depth, 'echo' => false, 'fallback_cb' => false ) );
}

// Bereich nur ausgeben, wenn die Widgets darin auch etwas anzeigen
function calcms_radio_area( $id, $class ) {
	ob_start();
	dynamic_sidebar( $id );
	$html = trim( ob_get_clean() );
	if ( calcms_radio_filled( $html ) ) {
		printf( '<div class="%s">%s</div>', esc_attr( $class ), $html );
	}
}

// Adresse => Titel der veröffentlichten Seiten für Impressum und Datenschutz
function calcms_radio_legal_links() {
	$privacy = (int) get_option( 'wp_page_for_privacy_policy' );
	$pages   = array(
		get_page_by_path( 'impressum' ),
		$privacy ? get_post( $privacy ) : null,
		get_page_by_path( 'datenschutz' ),
	);
	$links = array();
	foreach ( $pages as $page ) {
		if ( $page && 'publish' === $page->post_status && '' !== get_the_title( $page ) ) {
			$links[ get_permalink( $page ) ] = get_the_title( $page );
		}
	}
	return $links;
}

function calcms_radio_setup() {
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
add_action( 'after_setup_theme', 'calcms_radio_setup' );

// gleiche ID wie bei Twenty Sixteen, damit die Widgets übernommen werden können
function calcms_radio_widgets() {
	register_sidebar( array(
		'name'          => 'Seitenleiste',
		'id'            => 'sidebar-1',
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
	register_sidebar( array(
		'name'          => 'Angeheftet (oben auf der Startseite)',
		'id'            => 'pinned',
		'description'   => 'Bleibt über den Beiträgen stehen. Leer lassen, um nichts anzuzeigen.',
		'before_widget' => '<div id="%1$s" class="pinned-widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h2 class="entry-title">',
		'after_title'   => '</h2>',
	) );
}
add_action( 'widgets_init', 'calcms_radio_widgets' );

// Dateidatum als Version, damit Browser nach Änderungen neu laden
function calcms_radio_version( $file ) {
	return file_exists( $file ) ? (string) filemtime( $file ) : null;
}

// einstellbare Farben der calcms-Bausteine: Variable => Bezeichnung
const CALCMS_RADIO_COLORS = array(
	'text'        => 'Text',
	'muted'       => 'Nebentext',
	'link'        => 'Links',
	'accent'      => 'Akzent',
	'accent-text' => 'Text auf Akzent',
	'surface'     => 'Fläche von Player und Knöpfen',
	'card'        => 'Fläche der Sendungen',
	'soft'        => 'Getönte Fläche',
	'line'        => 'Linien',
	'live'        => 'LIVE-Markierung',
);

// eine Akzentfarbe für das ganze Theme
add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_setting( 'calcms_radio_accent', array( 'default' => '', 'sanitize_callback' => 'sanitize_hex_color' ) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'calcms_radio_accent', array(
		'section'     => 'colors',
		'label'       => 'Akzentfarbe',
		'description' => 'Für Links, Hervorhebungen und calcms, hell wie dunkel. Lesbare Abstufungen entstehen von selbst.',
	) ) );
} );

// Helligkeit 0 (schwarz) bis 1 (weiß) nach WCAG
function calcms_radio_luminance( $color ) {
	$hex = ltrim( $color, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	$sum = 0;
	foreach ( array( 0.2126, 0.7152, 0.0722 ) as $i => $weight ) {
		$value = hexdec( substr( $hex, 2 * $i, 2 ) ) / 255;
		$sum  += $weight * ( $value <= 0.04045 ? $value / 12.92 : pow( ( $value + 0.055 ) / 1.055, 2.4 ) );
	}
	return $sum;
}

// Akzent, Schrift darauf und Linkfarbe je Modus: helle Farben werden für Links abgedunkelt, im Dunkeln aufgehellt
function calcms_radio_accent_css() {
	$color = sanitize_hex_color( get_theme_mod( 'calcms_radio_accent', '' ) );
	if ( ! $color ) {
		return '';
	}
	$light = calcms_radio_luminance( $color );
	$link  = $light > 0.18 ? 'color-mix(in srgb, ' . $color . ' 45%, #000)' : $color;
	$on    = $light > 0.18 ? '#000' : '#fff';
	return ':root { --accent: ' . $color . '; --accent-text: ' . $on . '; --link: ' . $link . '; }'
		. '@media (prefers-color-scheme: dark) { :root { --link: color-mix(in srgb, ' . $color . ' 40%, #fff); } }';
}

add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_panel( 'calcms_radio_colors', array(
		'title'       => 'calcms-Farben (erweitert)',
		'priority'    => 91,
		'description' => 'Nur nötig, wenn einzelne Teile der calcms-Bausteine anders aussehen sollen als die Akzentfarbe vorgibt.',
	) );
	foreach ( array( 'light' => 'hell', 'dark' => 'dunkel' ) as $mode => $name ) {
		$section = 'calcms_radio_colors_' . $mode;
		$wp_customize->add_section( $section, array(
			'title'       => 'calcms-Farben (' . $name . ')',
			'panel'       => 'calcms_radio_colors',
			'description' => 'Ohne Auswahl gilt die Farbe des Themes bzw. von calcms.',
		) );
		foreach ( CALCMS_RADIO_COLORS as $key => $label ) {
			$id = 'calcms_radio_color_' . $mode . '_' . $key;
			$wp_customize->add_setting( $id, array( 'default' => '', 'sanitize_callback' => 'sanitize_hex_color' ) );
			$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, array( 'section' => $section, 'label' => $label ) ) );
		}
	}
} );

// die gewählten Farben als --calcms-*; hell und dunkel getrennt, damit keine in den anderen Modus durchschlägt
function calcms_radio_color_css() {
	$css = '';
	foreach ( array( 'light' => 'not all and (prefers-color-scheme: dark)', 'dark' => '(prefers-color-scheme: dark)' ) as $mode => $media ) {
		$rules = '';
		foreach ( array_keys( CALCMS_RADIO_COLORS ) as $key ) {
			$color = sanitize_hex_color( get_theme_mod( 'calcms_radio_color_' . $mode . '_' . $key, '' ) );
			if ( ! $color ) {
				continue;
			}
			$rules .= '--calcms-' . $key . ': ' . $color . ';';
			if ( 'accent' === $key ) {
				$rules .= '--calcms-hover: color-mix(in srgb, ' . $color . ' 12%, transparent);';
			}
		}
		$css .= '' === $rules ? '' : '@media ' . $media . ' { :root {' . $rules . '} }';
	}
	return $css;
}

function calcms_radio_assets() {
	$dir  = get_stylesheet_directory();
	$uri  = get_stylesheet_directory_uri();
	$root = $_SERVER['DOCUMENT_ROOT'];

	wp_enqueue_style( 'calcms', '/agenda/css/calcms.css', array(), calcms_radio_version( $root . '/agenda/css/calcms.css' ) );
	wp_enqueue_style( 'calcms-radio', get_stylesheet_uri(), array( 'calcms' ), calcms_radio_version( $dir . '/style.css' ) );
	wp_add_inline_style( 'calcms-radio', ':root { --logo-height: ' . calcms_radio_logo_height() . 'px; }' );
	wp_add_inline_style( 'calcms-radio', calcms_radio_accent_css() . calcms_radio_color_css() );

	wp_enqueue_script( 'calcms-player', '/agenda/js/calcms-player.js', array(), calcms_radio_version( $root . '/agenda/js/calcms-player.js' ), true );
	wp_enqueue_script( 'calcms-widgets', '/agenda/js/calcms-widgets.js', array(), calcms_radio_version( $root . '/agenda/js/calcms-widgets.js' ), true );
	wp_enqueue_script( 'calcms', '/agenda/js/calcms.js', array(), calcms_radio_version( $root . '/agenda/js/calcms.js' ), true );
	wp_enqueue_script( 'calcms-cust', '/agenda/js/calcms.cust.js', array( 'calcms' ), calcms_radio_version( $root . '/agenda/js/calcms.cust.js' ), true );
	wp_enqueue_script( 'calcms-schedule', '/agenda/js/calcms-schedule.js', array( 'calcms-cust', 'calcms-widgets' ), calcms_radio_version( $root . '/agenda/js/calcms-schedule.js' ), true );
	// gilt fuer eine Programmliste, die nur als Element #calcms_list im Seiteninhalt steht
	wp_add_inline_script( 'calcms-schedule', 'window.calcmsConfig = window.calcmsConfig || {}; window.calcmsConfig.schedule = "compact noheader";', 'before' );
	wp_enqueue_script( 'calcms-radio', $uri . '/assets/js/theme.js', array(), calcms_radio_version( $dir . '/assets/js/theme.js' ), true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'calcms_radio_assets' );

add_filter( 'body_class', function ( $classes ) {
	// eine Programmliste im Seiteninhalt erscheint erst in der schmalen Darstellung (calcms.css)
	$classes[] = 'calcms-compact';
	if ( calcms_radio_has_sidebar() ) {
		$classes[] = 'has-sidebar';
	}
	if ( get_theme_mod( 'calcms_radio_invert_logo', true ) ) {
		$classes[] = 'invert-logo';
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
