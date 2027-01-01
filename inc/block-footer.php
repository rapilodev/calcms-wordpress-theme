<?php
/**
 * Fuß als Template-Teil, bearbeitbar im Website-Editor (parts/footer.html), wie der Kopf (block-header.php).
 * Solange er dort nicht gespeichert ist, gilt der Fuß aus footer.php; "Zurücksetzen" im Editor führt dorthin zurück.
 * Ausgangsstand im Editor: Titel, Untertitel und das Fußzeilen-Menü, ohne Menü die Seiten Impressum und Datenschutz.
 */

defined( 'ABSPATH' ) || exit;

// HTML des gespeicherten Fußes, '' wenn er leer gespeichert ist, null solange nichts gespeichert ist
function calcms_radio_block_footer() {
	$part = get_block_template( get_stylesheet() . '//footer', 'wp_template_part' );
	if ( ! $part || 'custom' !== $part->source ) {
		return null;
	}
	$html = do_shortcode( do_blocks( $part->content ) );
	return calcms_radio_filled( $html ) ? $html : '';
}

function calcms_radio_footer_navigation() {
	$attributes = array( 'ariaLabel' => 'Fußzeile', 'overlayMenu' => 'never' );
	if ( '' !== calcms_radio_menu( 'footer', 1 ) ) {
		return calcms_radio_navigation_block( 'footer', $attributes );
	}
	$links = '';
	foreach ( calcms_radio_legal_links() as $url => $title ) {
		$links .= '<!-- wp:navigation-link ' . serialize_block_attributes( array( 'label' => $title, 'url' => $url ) ) . " /-->\n";
	}
	// ohne Einträge kein Block: eine leere Navigation zeigt von sich aus alle Seiten
	return '' === $links ? '' : '<!-- wp:navigation ' . serialize_block_attributes( $attributes ) . " -->\n" . $links . "<!-- /wp:navigation -->\n";
}

function calcms_radio_default_footer() {
	$line = array();
	if ( '' !== get_bloginfo( 'name' ) ) {
		$line[] = "<!-- wp:site-title {\"level\":0,\"isLink\":false} /-->\n";
	}
	if ( '' !== get_bloginfo( 'description' ) ) {
		$line[] = "<!-- wp:site-tagline /-->\n";
	}
	$line = implode( "<!-- wp:paragraph -->\n<p>·</p>\n<!-- /wp:paragraph -->\n", $line );
	// die Klasse "footer-inner" gibt Editor und Website dieselbe Schrift
	return sprintf(
		"<!-- wp:group %s -->\n<div class=\"wp-block-group footer-inner\">%s</div>\n<!-- /wp:group -->\n",
		wp_json_encode( array( 'className' => 'footer-inner', 'layout' => array( 'type' => 'flex', 'flexWrap' => 'wrap', 'justifyContent' => 'space-between' ) ) ),
		calcms_radio_group( array( 'flexWrap' => 'wrap' ), $line ) . calcms_radio_footer_navigation()
	);
}

// Name, Bereich und Ausgangsstand des Template-Teils
function calcms_radio_footer_part( $part ) {
	if ( $part && 'footer' === $part->slug && get_stylesheet() === $part->theme ) {
		$part->title = 'Fuß';
		$part->area  = 'footer';
		if ( 'theme' === $part->source ) {
			$part->content = calcms_radio_default_footer();
		}
	}
	return $part;
}
add_filter( 'get_block_file_template', function ( $part, $id, $type ) {
	return 'wp_template_part' === $type ? calcms_radio_footer_part( $part ) : $part;
}, 10, 3 );
add_filter( 'get_block_templates', function ( $parts, $query, $type ) {
	return 'wp_template_part' === $type ? array_map( 'calcms_radio_footer_part', $parts ) : $parts;
}, 10, 3 );
