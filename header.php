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

	<header id="masthead" class="site-header<?php echo '' === $calcms_header ? '' : ' is-block-header'; ?>">
		<?php if ( '' !== $calcms_header ) : ?>
			<?php echo $calcms_header; // Ausgabe der Blöcke ?>
		<?php else : ?>
			<div class="site-branding">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
				<?php endif; ?>
				<?php calcms_radio_area( 'header-logo', 'header-area header-area-logo' ); ?>
			</div>

			<?php if ( has_nav_menu( 'primary' ) ) : ?>
				<nav id="site-navigation" class="main-navigation" aria-label="Hauptmenü">
					<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'depth' => 2 ) ); ?>
				</nav>
			<?php endif; ?>

			<?php if ( has_nav_menu( 'extra' ) ) : ?>
				<nav class="extra-navigation" aria-label="Weitere Links">
					<?php wp_nav_menu( array( 'theme_location' => 'extra', 'container' => false, 'depth' => 1 ) ); ?>
				</nav>
			<?php endif; ?>

			<?php if ( has_nav_menu( 'primary' ) ) : ?>
				<button type="button" class="menu-toggle" aria-expanded="false" aria-controls="site-navigation">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
					<span class="screen-reader-text">Menü</span>
				</button>
			<?php endif; ?>

			<?php calcms_radio_area( 'header-right', 'header-area header-area-right' ); ?>
		<?php endif; ?>

		<?php if ( Calcms_Radio_Site_Search_Widget::$toggle ) : ?>
			<div id="header-search" class="header-search"><?php get_search_form(); ?></div>
		<?php endif; ?>
	</header>

	<div id="content" class="site-content">
		<div class="site-column">
		<main id="main" class="site-main">
