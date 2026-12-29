<?php
// Dateidatum als Version: Browser laden nach jeder Änderung neu
function piradio_version( $file ) {
    return file_exists( $file ) ? filemtime( $file ) : null;
}

function my_theme_enqueue_styles() {
    $root = $_SERVER['DOCUMENT_ROOT'];

    // Reihenfolge: Twenty Sixteen -> calcms.css -> style.css (lädt Twenty Sixteen selbst)
    wp_enqueue_style( 'twentysixteen', get_template_directory_uri() . '/style.css', array(),
        wp_get_theme( 'twentysixteen' )->get( 'Version' ) );
    wp_enqueue_style( 'child-style', '/agenda/css/calcms.css', array( 'twentysixteen' ),
        piradio_version( $root . '/agenda/css/calcms.css' ) );

    foreach ( array( 'calcms' => 'calcms.js', 'calcms-cust' => 'calcms.cust.js' ) as $handle => $js ) {
        wp_enqueue_script( $handle, '/agenda/js/' . $js, array(),
            piradio_version( $root . '/agenda/js/' . $js ), true );
    }
}
add_action( 'wp_enqueue_scripts', 'my_theme_enqueue_styles' );

// style.css bekommt ebenfalls das Dateidatum als Version
add_filter( 'style_loader_src', function( $src, $handle ) {
    if ( 'twentysixteen-style' === $handle ) {
        $src = add_query_arg( 'ver', piradio_version( get_stylesheet_directory() . '/style.css' ), $src );
    }
    return $src;
}, 10, 2 );

// REST-API nur für Angemeldete
add_filter( 'rest_authentication_errors', function( $result ) {
    if ( ! empty( $result ) ) {
        return $result;
    }
    if ( ! is_user_logged_in() ) {
        return new WP_Error( '401', 'not allowed.', array( 'status' => 401 ) );
    }
    return $result;
});

?>

