<?php
/**
 * Widgets für calcms: Programmliste, Kalender, kommende Sendungen, neue Kommentare.
 * Sie geben nur den Platzhalter aus, den die calcms-Skripte füllen.
 */

defined( 'ABSPATH' ) || exit;

abstract class Calcms_Radio_Calcms_Widget extends WP_Widget {

	// ID, die calcms erwartet; darf je Seite nur einmal vorkommen
	protected $element_id;
	private static $used = array();

	public function __construct( $element_id, $name, $description ) {
		$this->element_id = $element_id;
		parent::__construct( $element_id, 'calcms: ' . $name, array(
			'description'                 => $description,
			'customize_selective_refresh' => false,
		) );
	}

	public function widget( $args, $instance ) {
		if ( isset( self::$used[ $this->element_id ] ) ) {
			return;
		}
		self::$used[ $this->element_id ] = true;

		echo $args['before_widget'];
		if ( ! empty( $instance['title'] ) ) {
			echo $args['before_title'] . esc_html( $instance['title'] ) . $args['after_title'];
		}
		// calcms.cust.js entfernt außerhalb des Programms das Element zwei Ebenen darüber,
		// die zusätzliche Ebene sorgt dafür, dass das genau dieses Widget ist
		printf( '<div class="calcms-widget"><div id="%s">Bitte warten…</div></div>', esc_attr( $this->element_id ) );
		echo $args['after_widget'];
	}

	public function form( $instance ) {
		printf(
			'<p><label for="%1$s">Überschrift (optional)</label><input class="widefat" id="%1$s" name="%2$s" type="text" value="%3$s"></p>',
			esc_attr( $this->get_field_id( 'title' ) ),
			esc_attr( $this->get_field_name( 'title' ) ),
			esc_attr( isset( $instance['title'] ) ? $instance['title'] : '' )
		);
	}

	public function update( $new_instance, $old_instance ) {
		return array( 'title' => sanitize_text_field( isset( $new_instance['title'] ) ? $new_instance['title'] : '' ) );
	}
}

class Calcms_Radio_Calendar_Widget extends Calcms_Radio_Calcms_Widget {
	public function __construct() {
		parent::__construct( 'calcms_calendar', 'Kalender', 'Kalender des Programms.' );
	}
}

class Calcms_Radio_Playlist_Widget extends Calcms_Radio_Calcms_Widget {
	public function __construct() {
		parent::__construct( 'calcms_playlist', 'Kommende Sendungen', 'Die nächsten Sendungen.' );
	}
}

class Calcms_Radio_Comments_Widget extends Calcms_Radio_Calcms_Widget {
	public function __construct() {
		parent::__construct( 'calcms_newest_comments', 'Neue Kommentare', 'Die neuesten Kommentare zu Sendungen.' );
	}
}

class Calcms_Radio_List_Widget extends Calcms_Radio_Calcms_Widget {
	public function __construct() {
		parent::__construct( 'calcms_list', 'Programmliste', 'Die Sendungen des Tages.' );
	}
}
