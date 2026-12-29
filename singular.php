<?php get_header(); ?>
<?php get_template_part( 'pinned' ); ?>

<?php while ( have_posts() ) : the_post(); ?>
	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<?php /* calcms.cust.js erkennt den Programmplan an "header.entry-header h1" */ ?>
		<header class="entry-header">
			<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
			<?php if ( is_single() ) : ?>
				<div class="entry-meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></div>
			<?php endif; ?>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="post-thumbnail"><?php the_post_thumbnail( 'large' ); ?></div>
		<?php endif; ?>
		<div class="entry-content">
			<?php the_content(); ?>
			<?php wp_link_pages(); ?>
		</div>
	</article>

	<?php
	if ( is_single() ) {
		the_post_navigation( array( 'prev_text' => '← %title', 'next_text' => '%title →' ) );
	}
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
	?>
<?php endwhile; ?>

<?php get_footer(); ?>
