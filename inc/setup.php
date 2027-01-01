<?php
/**
 * Bedienung im Backend: Seite "Design → calcms-radio" mit allen Einstellungen, Einrichten der Programmseite
 * und Hinweise, wenn Menüs oder Widget-Bereiche nicht wirken, weil Kopf oder Fuß im Editor gespeichert sind.
 */

defined( 'ABSPATH' ) || exit;

// ist der Template-Teil im Website-Editor gespeichert?
function calcms_radio_is_saved( $slug ) {
	return (bool) get_posts( array(
		'post_type'   => 'wp_template_part',
		'post_status' => 'publish',
		'name'        => $slug,
		'numberposts' => 1,
		'fields'      => 'ids',
		'tax_query'   => array( array( 'taxonomy' => 'wp_theme', 'field' => 'name', 'terms' => get_stylesheet() ) ),
	) );
}

function calcms_radio_editor_url( $slug ) {
	return admin_url( 'site-editor.php?postType=wp_template_part&postId=' . rawurlencode( get_stylesheet() . '//' . $slug ) . '&canvas=edit' );
}

// Hinweis direkt dort, wo sonst wirkungslos geändert würde: an den Menüpositionen und Widget-Bereichen
add_action( 'init', function () {
	global $wp_registered_sidebars;
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	if ( calcms_radio_is_saved( 'header' ) ) {
		register_nav_menus( array(
			'primary' => 'Hauptmenü (wirkt nicht: Kopf wird im Editor gestaltet)',
			'extra'   => 'Kopf rechts (wirkt nicht: Kopf wird im Editor gestaltet)',
		) );
		foreach ( array( 'header-logo', 'header-right' ) as $id ) {
			if ( isset( $wp_registered_sidebars[ $id ] ) ) {
				// der Widget-Editor zeigt nur den Namen ohne Aufklappen
				$wp_registered_sidebars[ $id ]['name']       .= ' (wirkt nicht)';
				$wp_registered_sidebars[ $id ]['description'] = 'Wirkt nicht: Der Kopf ist im Editor gespeichert. Ändern unter Design → Vorlagen → Kopf, oder dort zurücksetzen.';
			}
		}
	}
	if ( calcms_radio_is_saved( 'footer' ) ) {
		register_nav_menus( array( 'footer' => 'Fußzeile (wirkt nicht: Fuß wird im Editor gestaltet)' ) );
	}
}, 20 );

add_action( 'admin_notices', function () {
	$screen = get_current_screen();
	if ( ! $screen || 'nav-menus' !== $screen->id ) {
		return;
	}
	foreach ( array( 'header' => 'Der Kopf', 'footer' => 'Der Fuß' ) as $slug => $name ) {
		if ( calcms_radio_is_saved( $slug ) ) {
			printf(
				'<div class="notice notice-warning"><p>%s ist im Editor gespeichert, Menüs wirken dort nicht. <a href="%s">Im Editor ändern</a></p></div>',
				esc_html( $name ),
				esc_url( calcms_radio_editor_url( $slug ) )
			);
		}
	}
} );

// die Programmseite: gewählt, sonst die Seite "Programm"; 0 wenn es keine gibt
function calcms_radio_schedule_page_id() {
	$page = absint( get_theme_mod( 'calcms_radio_schedule_page', 0 ) );
	if ( $page && 'publish' === get_post_status( $page ) ) {
		return $page;
	}
	$pages = get_posts( array( 'post_type' => 'page', 'post_status' => 'publish', 'title' => 'Programm', 'numberposts' => 1, 'fields' => 'ids' ) );
	return $pages ? (int) $pages[0] : 0;
}

add_shortcode( 'calcms_programm', function () {
	ob_start();
	the_widget( 'Calcms_Radio_List_Widget', array(), array( 'before_widget' => '', 'after_widget' => '' ) );
	return ob_get_clean();
} );

// ein Widget in die Seitenleiste setzen, wenn es noch in keinem Bereich steht
function calcms_radio_add_widget( $id_base ) {
	$areas = wp_get_sidebars_widgets();
	foreach ( $areas as $area => $widgets ) {
		if ( 'wp_inactive_widgets' !== $area && preg_grep( '/^' . preg_quote( $id_base, '/' ) . '-\d+$/', (array) $widgets ) ) {
			return false;
		}
	}
	$settings = (array) get_option( 'widget_' . $id_base, array() );
	$numbers  = array_filter( array_keys( $settings ), 'is_int' );
	$number   = $numbers ? max( $numbers ) + 1 : 2;
	$settings[ $number ]      = array();
	$settings['_multiwidget'] = 1;
	update_option( 'widget_' . $id_base, $settings );
	$areas['sidebar-1'] = array_merge( isset( $areas['sidebar-1'] ) ? (array) $areas['sidebar-1'] : array(), array( $id_base . '-' . $number ) );
	wp_set_sidebars_widgets( $areas );
	return true;
}

// Programmseite mit Liste, Suche, Kalender und kommenden Sendungen; Vorhandenes bleibt unverändert
function calcms_radio_setup_schedule() {
	$done = array();
	$page = calcms_radio_schedule_page_id();
	if ( ! $page ) {
		$page = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'Programm',
			'post_content' => "<!-- wp:shortcode -->\n[calcms_programm]\n<!-- /wp:shortcode -->",
		) );
		if ( ! $page ) {
			return array( 'Die Seite konnte nicht angelegt werden.' );
		}
		$done[] = 'Seite „Programm“ mit der Programmliste angelegt.';
	}
	set_theme_mod( 'calcms_radio_schedule_page', $page );

	$widgets = array( 'calcms_search' => 'Sendungssuche', 'calcms_calendar' => 'Kalender', 'calcms_playlist' => 'Kommende Sendungen' );
	foreach ( $widgets as $id_base => $name ) {
		if ( calcms_radio_add_widget( $id_base ) ) {
			$done[] = 'Widget „' . $name . '“ in die Seitenleiste gesetzt.';
		}
	}

	// ein Menü nur anlegen, wenn es noch kein Hauptmenü gibt
	if ( ! has_nav_menu( 'primary' ) && ! calcms_radio_is_saved( 'header' ) ) {
		$menu = wp_create_nav_menu( 'Hauptmenü' );
		if ( ! is_wp_error( $menu ) ) {
			wp_update_nav_menu_item( $menu, 0, array(
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $page,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			) );
			$locations            = get_nav_menu_locations();
			$locations['primary'] = $menu;
			set_theme_mod( 'nav_menu_locations', $locations );
			$done[] = 'Hauptmenü mit „Programm“ angelegt.';
		}
	}
	return $done ? $done : array( 'Alles war schon vorhanden.' );
}

add_action( 'admin_post_calcms_radio_setup', function () {
	if ( ! current_user_can( 'edit_theme_options' ) || ! current_user_can( 'publish_pages' ) ) {
		wp_die( 'Keine Berechtigung.' );
	}
	check_admin_referer( 'calcms_radio_setup' );
	set_transient( 'calcms_radio_setup_' . get_current_user_id(), calcms_radio_setup_schedule(), MINUTE_IN_SECONDS );
	wp_safe_redirect( admin_url( 'themes.php?page=calcms-radio' ) );
	exit;
} );

function calcms_radio_admin_page() {
	$key  = 'calcms_radio_setup_' . get_current_user_id();
	$done = get_transient( $key );
	delete_transient( $key );
	$page   = calcms_radio_schedule_page_id();
	$header = calcms_radio_is_saved( 'header' );
	$footer = calcms_radio_is_saved( 'footer' );
	$custom = function ( $type, $id ) {
		return admin_url( 'customize.php?autofocus[' . $type . ']=' . $id );
	};
	// Bezeichnung, Stand, Link
	$rows = array(
		array( 'Logo und Titel', has_custom_logo() ? 'Logo gewählt' : 'Titel als Text', $custom( 'section', 'title_tagline' ) ),
		array( 'Akzentfarbe', get_theme_mod( 'calcms_radio_accent', '' ) ? 'eigene Farbe' : 'Farbe des Themes', $custom( 'section', 'colors' ) ),
		array( 'Programmseite', $page ? get_the_title( $page ) : 'noch keine', $custom( 'section', 'calcms_radio' ) ),
		array( 'Kopf', $header ? 'im Editor gestaltet (Menüs und Kopf-Widgets wirken nicht)' : 'automatisch aus Menüs und Widgets', calcms_radio_editor_url( 'header' ) ),
		array( 'Fuß', $footer ? 'im Editor gestaltet (Fußzeilen-Menü wirkt nicht)' : 'automatisch', calcms_radio_editor_url( 'footer' ) ),
		array( 'Menüs', $header ? 'wirken nicht im Kopf' : 'Hauptmenü, Kopf rechts, Fußzeile', admin_url( 'nav-menus.php' ) ),
		array( 'Widgets und Stream-Player', 'Seitenleiste, Kopf, Angeheftet', admin_url( 'widgets.php' ) ),
		array( 'calcms-Farben (erweitert)', 'nur bei Bedarf', $custom( 'panel', 'calcms_radio_colors' ) ),
	);
	echo '<div class="wrap"><h1>calcms-radio</h1>';
	if ( $done ) {
		echo '<div class="notice notice-success"><p>' . implode( '<br>', array_map( 'esc_html', $done ) ) . '</p></div>';
	}
	echo '<h2>Programmseite einrichten</h2><p>Legt an, was fehlt: die Seite „Programm“ mit der Programmliste, Suche, Kalender und kommende Sendungen in der Seitenleiste und, falls es noch keines gibt, ein Hauptmenü. Vorhandenes bleibt unverändert.</p>';
	printf( '<form method="post" action="%s">', esc_url( admin_url( 'admin-post.php' ) ) );
	echo '<input type="hidden" name="action" value="calcms_radio_setup">';
	wp_nonce_field( 'calcms_radio_setup' );
	submit_button( 'Programmseite einrichten', 'primary', 'submit', false );
	echo '</form>';
	if ( $page ) {
		printf( '<p><a href="%s">Programmseite ansehen</a></p>', esc_url( get_permalink( $page ) ) );
	}
	echo '<h2>Einstellungen</h2><table class="widefat striped" style="max-width:60em"><tbody>';
	foreach ( $rows as $row ) {
		printf( '<tr><th scope="row">%s</th><td>%s</td><td><a href="%s">Ändern</a></td></tr>', esc_html( $row[0] ), esc_html( $row[1] ), esc_url( $row[2] ) );
	}
	echo '</tbody></table></div>';
}

add_action( 'admin_menu', function () {
	add_theme_page( 'calcms-radio', 'calcms-radio', 'edit_theme_options', 'calcms-radio', 'calcms_radio_admin_page' );
} );
