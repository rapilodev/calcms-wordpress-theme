<?php
/**
 * Vorlage der virtuellen Seite /calcms/ (inc/virtual-page.php).
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
	<article class="page">
		<header class="entry-header">
			<h1 class="entry-title">Programm</h1>
		</header>
		<div class="entry-content">
			<?php the_widget( 'Calcms_Radio_List_Widget', array(), array( 'before_widget' => '', 'after_widget' => '' ) ); ?>
		</div>
	</article>
<?php
get_footer();
