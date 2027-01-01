<?php
// vor wp_head erzeugt, damit die Stile der Blöcke schon im Kopf der Seite stehen
$calcms_header = calcms_radio_block_header();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>document.documentElement.classList.replace('no-js','js');</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#content">Zum Inhalt springen</a>

	<?php ob_start(); // der Kopf entfällt, wenn nichts darin steht ?>
	<?php if ( null !== $calcms_header ) : ?>
		<?php echo $calcms_header; // Ausgabe der Blöcke ?>
	<?php else : ?>
		<?php ob_start(); ?>
		<?php if ( has_custom_logo() ) : ?>
			<?php the_custom_logo(); ?>
		<?php elseif ( '' !== get_bloginfo( 'name' ) ) : ?>
			<a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
		<?php endif; ?>
		<?php $brand = trim( ob_get_clean() ); ?>
		<?php if ( '' !== $brand ) : ?>
			<div class="site-branding"><?php echo $brand; ?></div>
		<?php endif; ?>

		<?php $primary = calcms_radio_menu( 'primary', 2 ); ?>
		<?php if ( '' !== $primary ) : ?>
			<nav id="site-navigation" class="main-navigation" aria-label="Hauptmenü">
				<?php echo $primary; ?>
			</nav>
		<?php endif; ?>

		<?php $extra = calcms_radio_menu( 'extra', 1 ); ?>
		<?php if ( '' !== $extra ) : ?>
			<nav class="extra-navigation" aria-label="Weitere Links">
				<?php echo $extra; ?>
			</nav>
		<?php endif; ?>

		<?php if ( '' !== $primary ) : ?>
			<button type="button" class="menu-toggle" aria-expanded="false" aria-controls="site-navigation">
				<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
				<span class="screen-reader-text">Menü</span>
			</button>
		<?php endif; ?>

		<?php // die Lupe für die Seitensuche; auf der Programmseite sucht die Sendungssuche ?>
		<?php if ( ! calcms_radio_is_schedule() ) : ?>
			<div class="header-tools"><?php calcms_radio_search_toggle(); ?></div>
		<?php endif; ?>
	<?php endif; ?>

	<?php if ( Calcms_Radio_Site_Search_Widget::$toggle ) : ?>
		<div id="header-search" class="header-search"><?php get_search_form(); ?></div>
	<?php endif; ?>
	<?php $inner = trim( ob_get_clean() ); ?>
	<?php if ( '' !== $inner ) : ?>
		<header id="masthead" class="site-header<?php echo null === $calcms_header ? '' : ' is-block-header'; ?>">
			<?php echo $inner; ?>
		</header>
	<?php endif; ?>

	<div id="content" class="site-content">
		<div class="site-column">
		<main id="main" class="site-main">
