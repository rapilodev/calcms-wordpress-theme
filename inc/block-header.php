<?php
/**
 * Kopf als Template-Teil, bearbeitbar im Website-Editor (parts/header.html).
 * Solange er dort nicht gespeichert ist, gilt der Kopf aus header.php mit Logo, Menüs und Lupe;
 * "Zurücksetzen" im Editor führt dorthin zurück.
 * Ausgangsstand im Editor sind die eingerichteten Menüs, das Logo und die Seitensuche.
 */

defined( 'ABSPATH' ) || exit;

class Calcms_Radio_Header {
	// während der Kopf aus dem Template-Teil entsteht: Widgets darin verhalten sich wie im Kopf
	public static $rendering = false;
}

// die Widget-Vorschau des Website-Editors: dort wird nur der Kopf bearbeitet
add_filter( 'rest_request_before_callbacks', function ( $response, $handler, $request ) {
	if ( preg_match( '#^/wp/v2/widget-types/[^/]+/render#', $request->get_route() ) ) {
		Calcms_Radio_Header::$rendering = true;
		add_filter( 'body_class', function ( $classes ) {
			$classes[] = 'is-block-header';
			return $classes;
		} );
	}
	return $response;
}, 10, 3 );

// steht ein Widget im Kopf?
function calcms_radio_in_header() {
	return Calcms_Radio_Header::$rendering;
}

// HTML des gespeicherten Kopfes, '' wenn er leer gespeichert ist, null solange nichts gespeichert ist
function calcms_radio_block_header() {
	$part = get_block_template( get_stylesheet() . '//header', 'wp_template_part' );
	if ( ! $part || 'custom' !== $part->source ) {
		return null;
	}
	Calcms_Radio_Header::$rendering = true;
	$html = do_shortcode( do_blocks( $part->content ) );
	Calcms_Radio_Header::$rendering = false;
	return calcms_radio_filled( $html ) ? $html : '';
}

function calcms_radio_group( $layout, $content ) {
	return '' === $content ? '' : sprintf(
		"<!-- wp:group %s -->\n<div class=\"wp-block-group\">%s</div>\n<!-- /wp:group -->\n",
		wp_json_encode( array( 'layout' => array( 'type' => 'flex' ) + $layout ) ),
		$content
	);
}

// die Seitensuche als Block "Legacy-Widget" ohne Einstellungen
function calcms_radio_search_block() {
	$data = serialize( array() );
	return '<!-- wp:legacy-widget ' . wp_json_encode( array(
		'idBase'   => 'calcms_radio_site_search',
		'instance' => array( 'encoded' => base64_encode( $data ), 'hash' => wp_hash( $data ) ),
	) ) . " /-->\n";
}

// ein Menü der alten Menüverwaltung als Navigationsblock
function calcms_radio_navigation_block( $location, $attributes ) {
	$locations = get_nav_menu_locations();
	$menu      = isset( $locations[ $location ] ) ? wp_get_nav_menu_object( $locations[ $location ] ) : false;
	if ( ! $menu || ! class_exists( 'WP_Classic_To_Block_Menu_Converter' ) ) {
		return '';
	}
	$links = WP_Classic_To_Block_Menu_Converter::convert( $menu );
	if ( ! is_string( $links ) || '' === $links ) {
		return '';
	}
	return '<!-- wp:navigation ' . wp_json_encode( $attributes ) . " -->\n" . $links . "\n<!-- /wp:navigation -->\n";
}

function calcms_radio_default_header() {
	$brand   = has_custom_logo() ? "<!-- wp:site-logo /-->\n" : "<!-- wp:site-title {\"level\":0} /-->\n";
	$left  = $brand . calcms_radio_navigation_block( 'primary', array( 'ariaLabel' => 'Hauptmenü' ) );
	$right = calcms_radio_navigation_block( 'extra', array( 'ariaLabel' => 'Weitere Links', 'overlayMenu' => 'never' ) )
		. calcms_radio_search_block();
	return calcms_radio_group(
		array( 'flexWrap' => 'wrap', 'justifyContent' => 'space-between' ),
		calcms_radio_group( array( 'flexWrap' => 'wrap' ), $left ) . calcms_radio_group( array( 'flexWrap' => 'wrap' ), $right )
	);
}

// Name, Bereich und Ausgangsstand des Template-Teils
function calcms_radio_header_part( $part ) {
	if ( $part && 'header' === $part->slug && get_stylesheet() === $part->theme ) {
		$part->title = 'Kopf';
		$part->area  = 'header';
		if ( 'theme' === $part->source ) {
			$part->content = calcms_radio_default_header();
		}
	}
	return $part;
}
add_filter( 'get_block_file_template', function ( $part, $id, $type ) {
	return 'wp_template_part' === $type ? calcms_radio_header_part( $part ) : $part;
}, 10, 3 );
add_filter( 'get_block_templates', function ( $parts, $query, $type ) {
	return 'wp_template_part' === $type ? array_map( 'calcms_radio_header_part', $parts ) : $parts;
}, 10, 3 );

add_action( 'after_setup_theme', function () {
	add_theme_support( 'block-template-parts' );
} );

// jedes Widget des Themes als eigener Eintrag im Einfüger, sonst findet ihn die Suche nicht
function calcms_radio_widget_variations() {
	global $wp_widget_factory;
	$script = '';
	foreach ( $wp_widget_factory->widgets as $widget ) {
		if ( ! $widget instanceof WP_Widget || 0 !== strpos( get_class( $widget ), 'Calcms_Radio_' ) ) {
			continue;
		}
		$variation = wp_json_encode( array(
			'name'        => $widget->id_base,
			'title'       => $widget->name,
			'description' => isset( $widget->widget_options['description'] ) ? $widget->widget_options['description'] : '',
			'keywords'    => array( 'calcms', 'widget' ),
			// ohne die leere Einstellung meldet der Block einen Fehler
			'attributes'  => array( 'idBase' => $widget->id_base, 'instance' => new stdClass() ),
			'scope'       => array( 'inserter' ),
		) );
		$script .= 'wp.blocks.registerBlockVariation("core/legacy-widget",Object.assign(' . $variation
			. ',{isActive:function(a){return a.idBase===' . wp_json_encode( $widget->id_base ) . ';}}));';
	}
	return $script;
}

// die Widgets (Player, Suche, …) auch im Website-Editor anbieten
add_action( 'enqueue_block_editor_assets', function () {
	$screen = get_current_screen();
	if ( $screen && 'site-editor' === $screen->id && current_user_can( 'edit_theme_options' ) ) {
		wp_enqueue_script( 'wp-widgets' );
		wp_add_inline_script( 'wp-widgets', 'wp.widgets.registerLegacyWidgetBlock();' );
		wp_add_inline_script( 'wp-widgets', calcms_radio_widget_variations() );
		wp_enqueue_style( 'wp-widgets' );
	}
} );

// Farben und Schrift des Themes auch auf der Arbeitsfläche des Website-Editors
add_filter( 'block_editor_settings_all', function ( $settings, $context ) {
	if ( isset( $context->name ) && 'core/edit-site' === $context->name ) {
		$css = (string) file_get_contents( get_stylesheet_directory() . '/style.css' );
		$css = str_replace( 'url("assets/', 'url("' . get_stylesheet_directory_uri() . '/assets/', $css );
		$settings['styles'][] = array( 'css' => $css . ' .editor-styles-wrapper { background: var(--bg); padding: 1rem 2rem; }' );
	}
	return $settings;
}, 10, 2 );
