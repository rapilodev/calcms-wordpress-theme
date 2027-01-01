<?php
/**
 * Wo calcms-Widgets erscheinen: Wahl der Programmseite und "Anzeigen auf" je Widget.
 */

defined( 'ABSPATH' ) || exit;

// die Programmseite: im Customizer gewählt, sonst die Seite mit dem Titel "Programm"; /calcms/ zählt dazu
function calcms_radio_is_schedule() {
	if ( calcms_radio_is_virtual_page() ) {
		return true;
	}
	$page = absint( get_theme_mod( 'calcms_radio_schedule_page', 0 ) );
	if ( $page && 'publish' === get_post_status( $page ) ) {
		return is_page( $page );
	}
	return is_singular() && 'Programm' === trim( wp_strip_all_tags( get_the_title( get_queried_object_id() ) ) );
}

add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'calcms_radio', array( 'title' => 'calcms', 'priority' => 90 ) );
	$wp_customize->add_setting( 'calcms_radio_schedule_page', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( 'calcms_radio_schedule_page', array(
		'section'     => 'calcms_radio',
		'type'        => 'dropdown-pages',
		'label'       => 'Programmseite',
		'description' => 'Ohne Auswahl gilt die Seite mit dem Titel "Programm".',
	) );
} );

// für WP_Widget-Klassen; $default_show ist das Verhalten ohne Einstellung
trait Calcms_Radio_Visibility {
	protected $default_show = 'schedule';

	public function visible( $instance ) {
		$show = isset( $instance['show'] ) ? $instance['show'] : $this->default_show;
		if ( 'all' === $show ) {
			return true;
		}
		if ( 'selected' === $show ) {
			if ( ! empty( $instance['front'] ) && is_front_page() ) {
				return true;
			}
			// is_page() mit leerer Liste träfe jede Seite
			if ( empty( $instance['pages'] ) ) {
				return false;
			}
			// die Beitragsseite gilt für WordPress nicht als is_page()
			$posts = (int) get_option( 'page_for_posts' );
			return is_page( $instance['pages'] ) || ( $posts && is_home() && ! is_front_page() && in_array( $posts, $instance['pages'], true ) );
		}
		return 'other' === $show ? ! calcms_radio_is_schedule() : calcms_radio_is_schedule();
	}

	protected function visibility_form( $instance ) {
		$show    = isset( $instance['show'] ) ? $instance['show'] : $this->default_show;
		$chosen  = isset( $instance['pages'] ) ? $instance['pages'] : array();
		$options = array( 'all' => 'alle Seiten', 'schedule' => 'nur Programmseite', 'other' => 'alle außer Programmseite', 'selected' => 'ausgewählte Seiten' );
		printf( '<p><label for="%1$s">Anzeigen auf</label><select class="widefat" id="%1$s" name="%2$s">', esc_attr( $this->get_field_id( 'show' ) ), esc_attr( $this->get_field_name( 'show' ) ) );
		foreach ( $options as $value => $label ) {
			printf( '<option value="%s"%s>%s</option>', esc_attr( $value ), selected( $show, $value, false ), esc_html( $label ) );
		}
		echo '</select></p><fieldset style="max-height:10em;overflow:auto;margin-bottom:1em"><legend>Ausgewählte Seiten</legend>';
		// eigener Eintrag: zeigt die Startseite die neuesten Beiträge, gibt es dafür keine Seite
		printf(
			'<label style="display:block"><input type="checkbox" name="%s" value="1"%s> Startseite</label>',
			esc_attr( $this->get_field_name( 'front' ) ),
			checked( ! empty( $instance['front'] ), true, false )
		);
		foreach ( get_pages() as $page ) {
			printf(
				'<label style="display:block"><input type="checkbox" name="%s[]" value="%d"%s> %s</label>',
				esc_attr( $this->get_field_name( 'pages' ) ),
				$page->ID,
				checked( in_array( $page->ID, $chosen, true ), true, false ),
				esc_html( $page->post_title )
			);
		}
		echo '</fieldset>';
	}

	protected function visibility_update( $new_instance ) {
		$show = isset( $new_instance['show'] ) ? $new_instance['show'] : '';
		return array(
			'show'  => in_array( $show, array( 'all', 'schedule', 'other', 'selected' ), true ) ? $show : $this->default_show,
			'front' => empty( $new_instance['front'] ) ? 0 : 1,
			'pages' => array_values( array_filter( array_map( 'absint', isset( $new_instance['pages'] ) ? (array) $new_instance['pages'] : array() ) ) ),
		);
	}
}

// Seitenleiste nur, wenn auf dieser Seite ein Widget darin erscheint; ohne die Widgets dafür auszugeben
function calcms_radio_has_sidebar() {
	global $wp_registered_widgets;
	$areas = wp_get_sidebars_widgets();
	foreach ( isset( $areas['sidebar-1'] ) ? $areas['sidebar-1'] : array() as $id ) {
		if ( ! isset( $wp_registered_widgets[ $id ] ) ) {
			continue;
		}
		$callback = $wp_registered_widgets[ $id ]['callback'];
		$widget   = is_array( $callback ) ? $callback[0] : null;
		if ( ! $widget instanceof WP_Widget ) {
			return true;
		}
		$settings = $widget->get_settings();
		$number   = $wp_registered_widgets[ $id ]['params'][0]['number'];
		$instance = isset( $settings[ $number ] ) ? $settings[ $number ] : array();
		if ( method_exists( $widget, 'visible' ) ) {
			$shown = $widget->visible( $instance );
		} else {
			$widget->_set( $number );
			$shown = calcms_radio_widget_filled( $widget, $instance, array( 'id' => 'sidebar-1', 'widget_id' => $id ) );
		}
		if ( $shown ) {
			return true;
		}
	}
	return false;
}
