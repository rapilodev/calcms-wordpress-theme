<?php
/**
 * SVG-Dateien in der Mediathek, vor allem für das Logo.
 * Nur Administratoren dürfen sie hochladen, und jede Datei wird dabei bereinigt:
 * es bleibt nur, was zum Zeichnen gehört - keine Skripte, Ereignisse, Verweise nach außen oder Animationen.
 */

defined( 'ABSPATH' ) || exit;

const CALCMS_RADIO_SVG_ELEMENTS = array(
	'svg', 'g', 'defs', 'title', 'desc', 'symbol', 'use', 'switch', 'style',
	'path', 'rect', 'circle', 'ellipse', 'line', 'polyline', 'polygon', 'image',
	'text', 'tspan', 'textPath',
	'linearGradient', 'radialGradient', 'stop', 'pattern', 'clipPath', 'mask', 'marker',
	'filter', 'feBlend', 'feColorMatrix', 'feComponentTransfer', 'feComposite', 'feConvolveMatrix', 'feDiffuseLighting',
	'feDisplacementMap', 'feDistantLight', 'feDropShadow', 'feFlood', 'feFuncA', 'feFuncB', 'feFuncG', 'feFuncR',
	'feGaussianBlur', 'feMerge', 'feMergeNode', 'feMorphology', 'feOffset', 'fePointLight', 'feSpecularLighting',
	'feSpotLight', 'feTile', 'feTurbulence',
);

function calcms_radio_svg_allowed() {
	return current_user_can( 'manage_options' );
}

function calcms_radio_is_svg_name( $name ) {
	return 'svg' === strtolower( pathinfo( (string) $name, PATHINFO_EXTENSION ) );
}

// CSS ohne Nachladen: url() nur auf Teile derselben Datei; Maskierungen mit "\" könnten das verdecken
function calcms_radio_svg_css_ok( $css ) {
	return false === strpos( $css, '\\' )
		&& ! preg_match( '/@import|expression\s*\(|javascript:|image-set\s*\(|url\s*\(\s*(?![\'"]?#)/i', $css );
}

function calcms_radio_svg_clean_element( DOMElement $element ) {
	foreach ( iterator_to_array( $element->childNodes ) as $child ) {
		if ( $child instanceof DOMElement ) {
			if ( 'http://www.w3.org/2000/svg' === $child->namespaceURI && in_array( $child->localName, CALCMS_RADIO_SVG_ELEMENTS, true )
				&& ( 'style' !== $child->localName || calcms_radio_svg_css_ok( $child->textContent ) ) ) {
				calcms_radio_svg_clean_element( $child );
			} else {
				$element->removeChild( $child );
			}
		} elseif ( ! $child instanceof DOMText ) {
			// Kommentare und Verarbeitungsanweisungen
			$element->removeChild( $child );
		}
	}
	foreach ( iterator_to_array( $element->attributes ) as $attribute ) {
		$name  = strtolower( $attribute->localName );
		$value = trim( $attribute->value );
		if ( 'href' === $name ) {
			$ok = 0 === strpos( $value, '#' )
				|| ( 'image' === $element->localName && preg_match( '#^data:image/(png|jpeg|gif|webp);base64,[a-z0-9+/=\s]+$#i', $value ) );
		} else {
			$ok = 0 !== strpos( $name, 'on' ) && 'base' !== $name && calcms_radio_svg_css_ok( $value );
		}
		if ( ! $ok ) {
			$element->removeAttributeNode( $attribute );
		}
	}
}

// bereinigter Quelltext, '' wenn die Datei kein brauchbares SVG ist
function calcms_radio_svg_clean( $source ) {
	$source = (string) $source;
	if ( ! class_exists( 'DOMDocument' ) || '' === trim( $source ) || strlen( $source ) > 2 * MB_IN_BYTES ) {
		return '';
	}
	// Zeichnungsprogramme schreiben eine DOCTYPE-Zeile; eigene Entitäten werden abgelehnt
	$source = preg_replace( '/<!DOCTYPE[^\[>]*>/i', '', $source );
	if ( null === $source || preg_match( '/<!DOCTYPE|<!ENTITY/i', $source ) ) {
		return '';
	}
	$document = new DOMDocument();
	$previous = libxml_use_internal_errors( true );
	$loaded   = $document->loadXML( $source, LIBXML_NONET );
	libxml_clear_errors();
	libxml_use_internal_errors( $previous );
	$root = $loaded ? $document->documentElement : null;
	// ein anders kodiertes Dokument könnte die Prüfung oben umgehen
	if ( ! $root || $document->doctype || 'svg' !== $root->localName || 'http://www.w3.org/2000/svg' !== $root->namespaceURI ) {
		return '';
	}
	foreach ( iterator_to_array( $document->childNodes ) as $node ) {
		if ( $node !== $root ) {
			$document->removeChild( $node );
		}
	}
	calcms_radio_svg_clean_element( $root );
	return (string) $document->saveXML( $root );
}

add_filter( 'upload_mimes', function ( $mimes ) {
	if ( calcms_radio_svg_allowed() ) {
		$mimes['svg'] = 'image/svg+xml';
	}
	return $mimes;
} );

// die Typerkennung des Servers hält SVG je nach Kopfzeile für Text oder XML
add_filter( 'wp_check_filetype_and_ext', function ( $data, $file, $filename ) {
	if ( calcms_radio_is_svg_name( $filename ) && calcms_radio_svg_allowed() ) {
		$data['ext']  = 'svg';
		$data['type'] = 'image/svg+xml';
	}
	return $data;
}, 10, 3 );

function calcms_radio_svg_prefilter( $file ) {
	if ( ! isset( $file['name'], $file['tmp_name'] ) || ! calcms_radio_is_svg_name( $file['name'] ) ) {
		return $file;
	}
	if ( ! calcms_radio_svg_allowed() ) {
		$file['error'] = 'SVG-Dateien dürfen nur Administratoren hochladen.';
		return $file;
	}
	$clean = calcms_radio_svg_clean( file_get_contents( $file['tmp_name'] ) );
	if ( '' === $clean || false === file_put_contents( $file['tmp_name'], $clean ) ) {
		$file['error'] = 'Diese Datei ist kein SVG, das sich sicher übernehmen lässt.';
		return $file;
	}
	$file['size'] = strlen( $clean );
	return $file;
}
add_filter( 'wp_handle_upload_prefilter', 'calcms_radio_svg_prefilter' );
add_filter( 'wp_handle_sideload_prefilter', 'calcms_radio_svg_prefilter' );

// dieser Weg (XML-RPC, Import) lässt keine Bereinigung zu
add_filter( 'wp_upload_bits', function ( $upload ) {
	return isset( $upload['name'] ) && calcms_radio_is_svg_name( $upload['name'] ) ? 'SVG bitte über die Mediathek hochladen.' : $upload;
} );

// Breite und Höhe aus der Datei, sonst gibt WordPress das Bild mit 1 x 1 Pixel aus
function calcms_radio_svg_size( $file ) {
	if ( ! function_exists( 'simplexml_load_string' ) ) {
		return null;
	}
	$previous = libxml_use_internal_errors( true );
	$svg      = simplexml_load_string( (string) file_get_contents( $file ), 'SimpleXMLElement', LIBXML_NONET );
	libxml_clear_errors();
	libxml_use_internal_errors( $previous );
	if ( ! $svg ) {
		return null;
	}
	$box    = preg_split( '/[\s,]+/', trim( (string) $svg['viewBox'] ) );
	$width  = preg_match( '/^\s*[\d.]+(px)?\s*$/', (string) $svg['width'] ) ? (float) $svg['width'] : 0;
	$height = preg_match( '/^\s*[\d.]+(px)?\s*$/', (string) $svg['height'] ) ? (float) $svg['height'] : 0;
	if ( ( ! $width || ! $height ) && 4 === count( $box ) ) {
		list( $width, $height ) = array( (float) $box[2], (float) $box[3] );
	}
	if ( $width <= 0 || $height <= 0 ) {
		return null;
	}
	// sehr kleine Zeichenflächen (z. B. 24 x 8) vergrößern: die Zahlen geben nur das Seitenverhältnis an
	$scale = max( 1, 240 / max( $width, $height ) );
	return array( (int) round( $width * $scale ), (int) round( $height * $scale ) );
}

add_filter( 'wp_generate_attachment_metadata', function ( $metadata, $id ) {
	if ( 'image/svg+xml' === get_post_mime_type( $id ) ) {
		$file = get_attached_file( $id );
		$size = $file && is_readable( $file ) ? calcms_radio_svg_size( $file ) : null;
		if ( $size ) {
			$metadata = array( 'width' => $size[0], 'height' => $size[1], 'file' => _wp_relative_upload_path( $file ) )
				+ (array) $metadata;
		}
	}
	return $metadata;
}, 10, 2 );
