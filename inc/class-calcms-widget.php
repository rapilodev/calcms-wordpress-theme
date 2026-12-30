<?php
/**
 * Widgets für calcms: Programmliste, Kalender, kommende Sendungen, neue Kommentare, Sendungssuche.
 * Sie geben nur das Tag des Bausteins aus, den die calcms-Skripte füllen.
 */

defined( 'ABSPATH' ) || exit;

abstract class Calcms_Radio_Calcms_Widget extends WP_Widget {
	use Calcms_Radio_Visibility;

	// Kennung des Widgets und ID, die calcms dem Baustein gibt; je Seite nur einmal
	protected $element_id;
	// Tag des Bausteins
	protected $tag = '';
	private static $used = array();

	public function __construct( $element_id, $name, $description ) {
		$this->element_id = $element_id;
		parent::__construct( $element_id, 'calcms: ' . $name, array(
			'description'                 => $description,
			'customize_selective_refresh' => false,
		) );
	}

	public function widget( $args, $instance ) {
		if ( ! $this->visible( $instance ) ) {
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
		// nur das Tag des Bausteins; calcms füllt es, der Text steht bis dahin
		printf( '<div class="calcms-widget"><%s compact%s>', $this->tag, $this->attributes( $instance ) );
		echo 'Bitte warten…';
		printf( '</%s></div>', $this->tag );
		echo $args['after_widget'];
	}

	protected function attributes( $instance ) {
		return '';
	}

	public function form( $instance ) {
		printf(
			'<p><label for="%1$s">Überschrift (optional)</label><input class="widefat" id="%1$s" name="%2$s" type="text" value="%3$s"></p>',
			esc_attr( $this->get_field_id( 'title' ) ),
			esc_attr( $this->get_field_name( 'title' ) ),
			esc_attr( isset( $instance['title'] ) ? $instance['title'] : '' )
		);
		$this->visibility_form( $instance );
	}

	public function update( $new_instance, $old_instance ) {
		return array( 'title' => sanitize_text_field( isset( $new_instance['title'] ) ? $new_instance['title'] : '' ) )
			+ $this->visibility_update( $new_instance );
	}
}

class Calcms_Radio_Calendar_Widget extends Calcms_Radio_Calcms_Widget {
	protected $tag = 'calcms-calendar';

	public function __construct() {
		parent::__construct( 'calcms_calendar', 'Kalender', 'Kalender des Programms.' );
	}
}

class Calcms_Radio_Playlist_Widget extends Calcms_Radio_Calcms_Widget {
	protected $tag = 'calcms-upcoming';

	public function __construct() {
		parent::__construct( 'calcms_playlist', 'Kommende Sendungen', 'Die nächsten Sendungen.' );
	}
}

class Calcms_Radio_Comments_Widget extends Calcms_Radio_Calcms_Widget {
	protected $tag = 'calcms-newest-comments';

	public function __construct() {
		parent::__construct( 'calcms_newest_comments', 'Neue Kommentare', 'Die neuesten Kommentare zu Sendungen.' );
	}
}

class Calcms_Radio_List_Widget extends Calcms_Radio_Calcms_Widget {
	protected $tag = 'calcms-schedule';

	// Tagesleiste auf der Programmseite; "dynamic" nur, wenn angehakt; "Jetzt" und Player hat der Seitenkopf
	protected function attributes( $instance ) {
		return ' noheader' . ( calcms_radio_is_schedule() ? ' days' : '' ) . ( empty( $instance['dynamic'] ) ? '' : ' dynamic' );
	}

	public function form( $instance ) {
		parent::form( $instance );
		printf(
			'<p><input class="checkbox" id="%1$s" name="%2$s" type="checkbox" value="1"%3$s> <label for="%1$s">Sendungen auf dieser Seite öffnen</label></p>',
			esc_attr( $this->get_field_id( 'dynamic' ) ),
			esc_attr( $this->get_field_name( 'dynamic' ) ),
			checked( ! empty( $instance['dynamic'] ), true, false )
		);
	}

	public function update( $new_instance, $old_instance ) {
		return parent::update( $new_instance, $old_instance ) + array( 'dynamic' => empty( $new_instance['dynamic'] ) ? 0 : 1 );
	}

	public function __construct() {
		$this->default_show = 'all';
		parent::__construct( 'calcms_list', 'Programmliste', 'Die Sendungen des Tages.' );
	}
}

class Calcms_Radio_Search_Widget extends Calcms_Radio_Calcms_Widget {
	protected $tag = 'calcms-search';

	public function __construct() {
		parent::__construct( 'calcms_search', 'Sendungssuche', 'Suche nach Sendungen; die Treffer erscheinen in der Programmliste.' );
	}

	// sucht beim Tippen, mit Auswahl vergangene/zukünftige
	protected function attributes( $instance ) {
		return ' live';
	}
}

// die laufende Sendung als Zeile
class Calcms_Radio_Now_Widget extends WP_Widget {
	use Calcms_Radio_Visibility;

	public function __construct() {
		$this->default_show = 'all';
		parent::__construct( 'calcms_now', 'calcms: Jetzt läuft', array( 'description' => 'Die laufende Sendung.' ) );
	}

	public function widget( $args, $instance ) {
		if ( ! $this->visible( $instance ) ) {
			return;
		}
		$attributes = '';
		foreach ( array( 'studio_id' => 'studio-id', 'project_id' => 'project-id' ) as $key => $attribute ) {
			if ( ! empty( $instance[ $key ] ) ) {
				$attributes .= sprintf( ' %s="%d"', $attribute, absint( $instance[ $key ] ) );
			}
		}
		echo $args['before_widget'];
		if ( ! empty( $instance['title'] ) ) {
			echo $args['before_title'] . esc_html( $instance['title'] ) . $args['after_title'];
		}
		echo '<calcms-now' . $attributes . '><a href="/programm/">Programm</a></calcms-now>';
		echo $args['after_widget'];
	}

	public function form( $instance ) {
		$fields = array( 'title' => 'Überschrift (optional)', 'studio_id' => 'Studio-ID (optional)', 'project_id' => 'Projekt-ID (optional)' );
		foreach ( $fields as $key => $label ) {
			printf(
				'<p><label for="%1$s">%2$s</label><input class="widefat" id="%1$s" name="%3$s" type="%4$s" value="%5$s"></p>',
				esc_attr( $this->get_field_id( $key ) ),
				esc_html( $label ),
				esc_attr( $this->get_field_name( $key ) ),
				'title' === $key ? 'text' : 'number',
				esc_attr( isset( $instance[ $key ] ) ? $instance[ $key ] : '' )
			);
		}
		$this->visibility_form( $instance );
	}

	public function update( $new_instance, $old_instance ) {
		$instance = array( 'title' => sanitize_text_field( isset( $new_instance['title'] ) ? $new_instance['title'] : '' ) );
		foreach ( array( 'studio_id', 'project_id' ) as $key ) {
			$instance[ $key ] = empty( $new_instance[ $key ] ) ? '' : absint( $new_instance[ $key ] );
		}
		return $instance + $this->visibility_update( $new_instance );
	}
}
