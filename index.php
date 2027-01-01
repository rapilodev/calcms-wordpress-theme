<?php get_header(); ?>
<?php get_template_part( 'pinned' ); ?>

<?php if ( is_search() ) : ?>
	<h1 class="page-title">Suche: <?php echo esc_html( get_search_query() ); ?></h1>
<?php elseif ( is_archive() ) : ?>
	<?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
<?php endif; ?>

<?php if ( have_posts() ) : ?>
	<?php while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header class="entry-header">
				<?php if ( '' !== get_the_title() ) : ?>
					<h2 class="entry-title"><a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a></h2>
				<?php endif; ?>
				<?php if ( 'post' === get_post_type() && ! is_sticky() ) : ?>
					<div class="entry-meta"><?php // ohne Titel führt das Datum zum Beitrag ?><?php if ( '' === get_the_title() ) : ?><a href="<?php the_permalink(); ?>" rel="bookmark"><?php endif; ?><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time><?php if ( '' === get_the_title() ) : ?></a><?php endif; ?></div>
				<?php endif; ?>
			</header>
			<div class="entry-content">
				<?php is_search() ? the_excerpt() : the_content( 'weiterlesen →' ); ?>
			</div>
		</article>
	<?php endwhile; ?>
	<?php the_posts_pagination(); ?>
<?php else : ?>
	<p>Nichts gefunden.</p>
	<?php get_search_form(); ?>
<?php endif; ?>

<?php get_footer(); ?>
