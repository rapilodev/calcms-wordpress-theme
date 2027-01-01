<?php
/**
 * Widget "calcms: Seitensuche": die WordPress-Suche nach Beiträgen und Seiten.
 * Im Kopf eine Lupe, die das Suchfeld unter dem Kopf öffnet, sonst gleich das Suchfeld.
 */

defined( 'ABSPATH' ) || exit;

class Calcms_Radio_Site_Search_Widget extends WP_Widget {
	use Calcms_Radio_Visibility;

	// im Kopf steht eine Lupe: header.php gibt dazu das Suchfeld aus (nur einmal, wegen der ID)
	public static $toggle = false;

	public function __construct() {
		// ohne Einstellung nicht auf der Programmseite: dort sucht die Sendungssuche
		$this->default_show = 'other';
		parent::__construct( 'calcms_radio_site_search', 'calcms: Seitensuche', array(
			'description'                 => 'Suche nach Beiträgen und Seiten; im Kopf als Lupe.',
			'customize_selective_refresh' => false,
		) );
	}

	public function widget( $args, $instance ) {
		$header = calcms_radio_in_header();
		if ( ! $this->visible( $instance ) || ( $header && self::$toggle ) ) {
			return;
		}
		echo $args['before_widget'];
		if ( ! empty( $instance['title'] ) ) {
			echo $args['before_title'] . esc_html( $instance['title'] ) . $args['after_title'];
		}
		if ( $header ) {
			calcms_radio_search_toggle();
		} else {
			get_search_form();
		}
		echo $args['after_widget'];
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

// der Knopf mit der Lupe; header.php gibt dann das Suchfeld dazu aus
function calcms_radio_search_toggle() {
	Calcms_Radio_Site_Search_Widget::$toggle = true;
	?>
	<button type="button" class="search-toggle" aria-expanded="false" aria-controls="header-search">
		<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
		<span class="screen-reader-text">Suche</span>
	</button>
	<?php
}

// die Lupe stand als Widget im entfallenen Kopfbereich: dort herausnehmen, sonst landet sie in der Seitenleiste
add_action( 'wp_loaded', function () {
	$areas = wp_get_sidebars_widgets();
	if ( empty( $areas['header-right'] ) ) {
		return;
	}
	$others = preg_grep( '/^calcms_radio_site_search-\d+$/', (array) $areas['header-right'], PREG_GREP_INVERT );
	if ( count( $others ) < count( $areas['header-right'] ) ) {
		$areas['header-right'] = array_values( $others );
		wp_set_sidebars_widgets( $areas );
	}
} );
