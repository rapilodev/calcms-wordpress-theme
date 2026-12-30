<?php
/**
 * /calcms/ ohne angelegte Seite: die Vorlage, aus der aggregate.cgi die Programmseite baut.
 * Eine echte Seite unter dieser Adresse hat Vorrang, denn dann gibt es keinen 404.
 */

defined( 'ABSPATH' ) || exit;

function calcms_radio_is_virtual_page() {
	return ! empty( $GLOBALS['calcms_radio_virtual_page'] );
}

add_action( 'wp', function () {
	global $wp_query;
	if ( is_admin() || ! $wp_query->is_404() ) {
		return;
	}
	$request = wp_parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH );
	if ( untrailingslashit( (string) $request ) !== untrailingslashit( wp_parse_url( home_url( '/calcms/' ), PHP_URL_PATH ) ) ) {
		return;
	}
	$GLOBALS['calcms_radio_virtual_page'] = true;
	$wp_query->is_404 = false;
	status_header( 200 );
} );

add_filter( 'template_include', function ( $template ) {
	return calcms_radio_is_virtual_page() ? get_theme_file_path( 'calcms-page.php' ) : $template;
} );

add_filter( 'document_title_parts', function ( $parts ) {
	if ( calcms_radio_is_virtual_page() ) {
		$parts['title'] = 'Programm';
	}
	return $parts;
} );

add_filter( 'wp_robots', function ( $robots ) {
	if ( calcms_radio_is_virtual_page() ) {
		$robots['noindex'] = true;
	}
	return $robots;
} );

// im Menü bleibt "Programm" hervorgehoben, wie auf einer echten Programmseite
add_filter( 'nav_menu_css_class', function ( $classes, $item ) {
	if ( calcms_radio_is_virtual_page() ) {
		$page = absint( get_theme_mod( 'calcms_radio_schedule_page', 0 ) );
		$path = untrailingslashit( (string) wp_parse_url( $item->url, PHP_URL_PATH ) );
		if ( ( $page && 'page' === $item->object && $page === (int) $item->object_id ) || '/programm' === substr( $path, -9 ) ) {
			$classes[] = 'current-menu-item';
		}
	}
	return $classes;
}, 10, 2 );
