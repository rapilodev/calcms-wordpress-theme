<?php
/**
 * Widget "Audio-Stream-Player": ein Knopf je Stream, in jedem Widget-Bereich einsetzbar.
 */

defined( 'ABSPATH' ) || exit;

class Calcms_Radio_Player_Widget extends WP_Widget {

	public function __construct() {
		parent::__construct( 'calcms_radio_player', 'Audio-Stream-Player', array(
			'description'                 => 'Knopf für einen Audio-Stream mit Link zur Stream-Adresse.',
			'customize_selective_refresh' => false,
		) );
	}

	private static function url( $value ) {
		$value = trim( (string) $value );
		return preg_match( '#^https?://#i', $value ) ? esc_url_raw( $value, array( 'http', 'https' ) ) : '';
	}

	// ohne gültige Adresse erscheint nichts
	public function widget( $args, $instance ) {
		$url = self::url( isset( $instance['url'] ) ? $instance['url'] : '' );
		if ( '' === $url ) {
			return;
		}
		$label = empty( $instance['label'] ) ? 'Live hören' : $instance['label'];
		echo $args['before_widget'];
		?>
		<span class="live-player">
			<a class="live-button" href="<?php echo esc_url( $url ); ?>" role="button" aria-pressed="false"><?php echo esc_html( $label ); ?></a>
			<a class="stream-link" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" title="<?php echo esc_attr( $url ); ?>">
				<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7 0l3-3a5 5 0 0 0-7-7l-1 1"/><path d="M14 11a5 5 0 0 0-7 0l-3 3a5 5 0 0 0 7 7l1-1"/></svg>
				<span class="screen-reader-text">Stream-Adresse: <?php echo esc_html( $label ); ?></span>
			</a>
		</span>
		<?php
		echo $args['after_widget'];
	}

	// [audio_player url="https://…" label="…"] in Beiträgen und Seiten
	public static function shortcode( $atts ) {
		$atts = shortcode_atts( array( 'url' => '', 'label' => '' ), $atts, 'audio_player' );
		ob_start();
		the_widget(
			__CLASS__,
			array( 'url' => $atts['url'], 'label' => sanitize_text_field( $atts['label'] ) ),
			array( 'before_widget' => '<div class="player-shortcode">', 'after_widget' => '</div>' )
		);
		return ob_get_clean();
	}

	public function form( $instance ) {
		$fields = array(
			'label' => array( 'Beschriftung', 'text', 'Live hören' ),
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
	}

	public function update( $new_instance, $old_instance ) {
		return array(
			'label' => sanitize_text_field( isset( $new_instance['label'] ) ? $new_instance['label'] : '' ),
			'url'   => self::url( isset( $new_instance['url'] ) ? $new_instance['url'] : '' ),
		);
	}
}

add_shortcode( 'audio_player', array( 'Calcms_Radio_Player_Widget', 'shortcode' ) );
