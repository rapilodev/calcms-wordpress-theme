<?php
if ( ! is_front_page() && ! is_home() ) {
	return;
}
if ( is_paged() || ! is_active_sidebar( 'pinned' ) ) {
	return;
}
?>
<section class="pinned entry-content" aria-label="Angeheftet">
	<?php dynamic_sidebar( 'pinned' ); ?>
</section>
