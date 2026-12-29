<?php
/**
 * Widgets für calcms: Programmliste, Kalender, kommende Sendungen, neue Kommentare, Sendungssuche.
 * Sie geben nur den Platzhalter aus, den die calcms-Skripte füllen.
 */

defined( 'ABSPATH' ) || exit;

// die Programmseite ist die Seite mit dem Titel "Programm"
function calcms_radio_is_schedule() {
	return is_singular() && 'Programm' === trim( wp_strip_all_tags( get_the_title( get_queried_object_id() ) ) );
}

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
		// außerhalb der Programmseite erscheint nur die Programmliste
		if ( 'calcms_list' !== $this->element_id && ! calcms_radio_is_schedule() ) {
			return;
		}
		if ( isset( self::$used[ $this->element_id ] ) ) {
			return;
		}
		self::$used[ $this->element_id ] = true;

		echo $args['before_widget'];
		if ( ! empty( $instance['title'] ) ) {
			echo $args['before_title'] . esc_html( $instance['title'] ) . $args['after_title'];
		}
		printf( '<div class="calcms-widget"><div id="%s">', esc_attr( $this->element_id ) );
		$this->content();
		echo '</div></div>';
		echo $args['after_widget'];
	}

	protected function content() {
		echo 'Bitte warten…';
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

class Calcms_Radio_Search_Widget extends Calcms_Radio_Calcms_Widget {
	public function __construct() {
		parent::__construct( 'calcms_search', 'Sendungssuche', 'Suche nach Sendungen; die Treffer erscheinen in der Programmliste.' );
	}

	// Markup, wie calcms es erwartet
	protected function content() {
		?>
		<input id="calcms_search_field" name="search" value="" placeholder="&#128269; Suche" aria-label="Search" oninput="calcms.selectSearchEventListener();return false;">
		<select id="calcms_archive" name="calcms_archive" onchange="calcms.selectSearchEventListener();return false;">
			<option value="1">vergangene</option>
			<option value="0" selected="selected">zukünftige</option>
		</select>
		<?php
	}
}
