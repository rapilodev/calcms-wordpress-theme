<?php
/**
 * Widget "calcms: Audio-Stream-Player": ein Player je Stream, in jedem Widget-Bereich einsetzbar.
 * Es gibt nur <calcms-audio-player> aus; Verhalten und Gestaltung kommen von calcms.
 */

defined( 'ABSPATH' ) || exit;

class Calcms_Radio_Player_Widget extends WP_Widget {

	// die laufende Sendung dieser calcms-Installation: als Name, für die Leiste mit Zeiten als JSON
	const RUNNING      = '/agenda/event/running/rds/';
	const RUNNING_JSON = '/agenda/event/running/json/';

	// Werte für das Attribut float
	const POSITIONS = array(
		''             => 'nein',
		'bottom'       => 'unten',
		'bottom-left'  => 'unten links',
		'bottom-right' => 'unten rechts',
		'top'          => 'oben',
		'top-left'     => 'oben links',
		'top-right'    => 'oben rechts',
	);

	public function __construct() {
		parent::__construct( 'calcms_radio_player', 'calcms: Audio-Stream-Player', array(
			'description'                 => 'Player für einen Audio-Stream, wahlweise mit der laufenden Sendung.',
			'customize_selective_refresh' => false,
		) );
	}

	private static function url( $value ) {
		$value = trim( (string) $value );
		return preg_match( '#^https?://#i', $value ) ? esc_url_raw( $value, array( 'http', 'https' ) ) : '';
	}

	// Adresse der laufenden Sendung: vollständig oder ein Pfad auf dieser Domain
	private static function now_url( $value ) {
		$value = trim( (string) $value );
		return preg_match( '#^(https?://|/(?!/))#i', $value ) ? esc_url_raw( $value, array( 'http', 'https' ) ) : '';
	}

	private static function position( $value ) {
		return isset( self::POSITIONS[ (string) $value ] ) ? (string) $value : '';
	}

	// Attribute der Leiste: bar, float, live
	private static function options( $instance ) {
		$float = self::position( isset( $instance['float'] ) ? $instance['float'] : '' );
		return ( empty( $instance['bar'] ) ? '' : ' bar' )
			. ( '' === $float ? '' : ' float="' . esc_attr( $float ) . '"' )
			. ( empty( $instance['live'] ) ? '' : ' live' );
	}

	// Häkchen ohne eigene Adresse: die eigene Installation; ohne Häkchen keine Sendungsanzeige.
	// Widgets ohne gespeichertes Häkchen zeigen die Sendung, wenn eine Adresse eingetragen ist.
	private static function running_url( $instance ) {
		$now  = self::now_url( isset( $instance['now'] ) ? $instance['now'] : '' );
		$show = isset( $instance['show'] ) ? ! empty( $instance['show'] ) : '' !== $now;
		if ( ! $show ) {
			return '';
		}
		if ( '' !== $now ) {
			return $now;
		}
		$bar = ! empty( $instance['bar'] ) || ! empty( $instance['float'] );
		return $bar ? self::RUNNING_JSON : self::RUNNING;
	}

	// ohne gültige Adresse erscheint nichts
	public function widget( $args, $instance ) {
		$url = self::url( isset( $instance['url'] ) ? $instance['url'] : '' );
		if ( '' === $url ) {
			return;
		}
		$label = empty( $instance['label'] ) ? 'Live hören' : $instance['label'];
		$now   = self::running_url( $instance );
		$header = isset( $args['id'] ) && 0 === strpos( $args['id'], 'header-' );
		echo $args['before_widget'];
		// der Link im Element bleibt sichtbar, solange kein Skript den Player aufbaut
		printf(
			'<calcms-audio-player src="%1$s" label="%2$s"%3$s%5$s%6$s><a href="%1$s">%4$s</a></calcms-audio-player>',
			esc_url( $url ),
			esc_attr( $label ),
			'' === $now ? '' : ' now-url="' . esc_url( $now ) . '"',
			esc_html( $label ),
			$header ? ' icon="circle"' : '',
			self::options( $instance )
		);
		echo $args['after_widget'];
	}

	// [audio_player url="https://…" label="…" now="1" bar="1" float="bottom" live="1"] in Beiträgen und Seiten;
	// now: 1 oder eine Adresse
	public static function shortcode( $atts ) {
		$atts = shortcode_atts( array( 'url' => '', 'label' => '', 'now' => '', 'bar' => '', 'float' => '', 'live' => '' ), $atts, 'audio_player' );
		$now = self::now_url( $atts['now'] );
		ob_start();
		the_widget(
			__CLASS__,
			array(
				'url'   => $atts['url'],
				'label' => sanitize_text_field( $atts['label'] ),
				'now'   => $now,
				'show'  => '1' === $atts['now'] || '' !== $now ? 1 : 0,
				'bar'   => '1' === $atts['bar'] ? 1 : 0,
				'float' => self::position( $atts['float'] ),
				'live'  => '1' === $atts['live'] ? 1 : 0,
			),
			array( 'before_widget' => '<div class="player-shortcode">', 'after_widget' => '</div>' )
		);
		return ob_get_clean();
	}

	public function form( $instance ) {
		$fields = array(
			'label' => array( 'Beschriftung (in der Leiste am Ende)', 'text', 'Live hören' ),
			'url'   => array( 'Stream-Adresse', 'url', 'https://' ),
		);
		foreach ( $fields as $key => $field ) {
			printf(
				'<p><label for="%1$s">%2$s</label><input class="widefat" id="%1$s" name="%3$s" type="%4$s" value="%5$s" placeholder="%6$s"></p>',
				esc_attr( $this->get_field_id( $key ) ),
				esc_html( $field[0] ),
				esc_attr( $this->get_field_name( $key ) ),
				esc_attr( $field[1] ),
				esc_attr( isset( $instance[ $key ] ) ? $instance[ $key ] : '' ),
				esc_attr( $field[2] )
			);
		}
		$now = isset( $instance['now'] ) ? $instance['now'] : '';
		$this->checkbox( 'bar', 'als Leiste anzeigen', ! empty( $instance['bar'] ) );
		$this->checkbox( 'live', 'Kennzeichen „LIVE“ in der Leiste', ! empty( $instance['live'] ) );
		$float = self::position( isset( $instance['float'] ) ? $instance['float'] : '' );
		printf( '<p><label for="%1$s">Beim Wegrollen als Leiste schweben</label><select class="widefat" id="%1$s" name="%2$s">', esc_attr( $this->get_field_id( 'float' ) ), esc_attr( $this->get_field_name( 'float' ) ) );
		foreach ( self::POSITIONS as $value => $text ) {
			printf( '<option value="%s"%s>%s</option>', esc_attr( $value ), selected( $float, $value, false ), esc_html( $text ) );
		}
		echo '</select></p>';
		printf(
			'<p><input class="checkbox" id="%1$s" name="%2$s" type="checkbox" value="1"%3$s> <label for="%1$s">laufende Sendung anzeigen</label></p>',
			esc_attr( $this->get_field_id( 'show' ) ),
			esc_attr( $this->get_field_name( 'show' ) ),
			checked( '' !== self::running_url( $instance ), true, false )
		);
		printf(
			'<p><label for="%1$s">Andere Adresse der Sendung (optional)</label><input class="widefat" id="%1$s" name="%2$s" type="text" value="%3$s"></p>',
			esc_attr( $this->get_field_id( 'now' ) ),
			esc_attr( $this->get_field_name( 'now' ) ),
			esc_attr( $now )
		);
		printf(
			'<p class="description">Leer gilt <code>%1$s</code>, als Leiste oder schwebend <code>%2$s</code>. Zeiten und Fortschritt gibt es nur mit einer JSON-Adresse. Weitere Angaben sind möglich, zum Beispiel <code>%2$s?studio_id=2</code> oder <code>%2$s?project_id=1</code>, oder eine andere calcms-Installation: <code>https://example.org%2$s</code></p>',
			esc_html( self::RUNNING ),
			esc_html( self::RUNNING_JSON )
		);
	}

	private function checkbox( $key, $label, $on ) {
		printf(
			'<p><input class="checkbox" id="%1$s" name="%2$s" type="checkbox" value="1"%3$s> <label for="%1$s">%4$s</label></p>',
			esc_attr( $this->get_field_id( $key ) ),
			esc_attr( $this->get_field_name( $key ) ),
			checked( $on, true, false ),
			esc_html( $label )
		);
	}

	public function update( $new_instance, $old_instance ) {
		return array(
			'label' => sanitize_text_field( isset( $new_instance['label'] ) ? $new_instance['label'] : '' ),
			'url'   => self::url( isset( $new_instance['url'] ) ? $new_instance['url'] : '' ),
			'now'   => self::now_url( isset( $new_instance['now'] ) ? $new_instance['now'] : '' ),
			'show'  => empty( $new_instance['show'] ) ? 0 : 1,
			'bar'   => empty( $new_instance['bar'] ) ? 0 : 1,
			'live'  => empty( $new_instance['live'] ) ? 0 : 1,
			'float' => self::position( isset( $new_instance['float'] ) ? $new_instance['float'] : '' ),
		);
	}
}

add_shortcode( 'audio_player', array( 'Calcms_Radio_Player_Widget', 'shortcode' ) );
