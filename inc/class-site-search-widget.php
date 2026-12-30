<?php
/**
 * Widget "calcms: Seitensuche": die WordPress-Suche nach Beiträgen und Seiten.
 * In den Kopfbereichen eine Lupe, die das Suchfeld unter dem Kopf öffnet, sonst gleich das Suchfeld.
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
		$header = isset( $args['id'] ) && 0 === strpos( $args['id'], 'header-' );
		if ( ! $this->visible( $instance ) || ( $header && self::$toggle ) ) {
			return;
		}
		echo $args['before_widget'];
		if ( ! empty( $instance['title'] ) ) {
			echo $args['before_title'] . esc_html( $instance['title'] ) . $args['after_title'];
		}
		if ( $header ) {
			self::$toggle = true;
			?>
			<button type="button" class="search-toggle" aria-expanded="false" aria-controls="header-search">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
				<span class="screen-reader-text">Suche</span>
			</button>
			<?php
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

// die Lupe war bisher fest im Kopf: einmalig als Widget dorthin setzen; wer sie entfernt, bekommt sie nicht wieder
add_action( 'wp_loaded', function () {
	if ( get_option( 'calcms_radio_site_search_added' ) ) {
		return;
	}
	update_option( 'calcms_radio_site_search_added', 1 );
	$areas = wp_get_sidebars_widgets();
	foreach ( $areas as $widgets ) {
		if ( preg_grep( '/^calcms_radio_site_search-\d+$/', (array) $widgets ) ) {
			return;
		}
	}
	$settings = (array) get_option( 'widget_calcms_radio_site_search', array() );
	$settings[2] = array();
	$settings['_multiwidget'] = 1;
	update_option( 'widget_calcms_radio_site_search', $settings );
	$areas['header-right'] = array_merge( isset( $areas['header-right'] ) ? (array) $areas['header-right'] : array(), array( 'calcms_radio_site_search-2' ) );
	wp_set_sidebars_widgets( $areas );
} );
