<?php
if ( ! is_front_page() && ! is_home() ) {
	return;
}
if ( is_paged() || ! is_active_sidebar( 'pinned' ) ) {
	return;
}
ob_start();
dynamic_sidebar( 'pinned' );
$html = ob_get_clean();
if ( ! calcms_radio_filled( $html ) ) {
	return;
}
?>
<section class="pinned entry-content" aria-label="Angeheftet">
	<?php echo $html; ?>
</section>
