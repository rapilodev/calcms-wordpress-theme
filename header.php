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

	<header id="masthead" class="site-header">
		<div class="site-branding">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
			<?php endif; ?>
		</div>

		<?php if ( has_nav_menu( 'primary' ) ) : ?>
			<nav id="site-navigation" class="main-navigation" aria-label="Hauptmenü">
				<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'depth' => 2 ) ); ?>
			</nav>
		<?php endif; ?>

		<?php $streams = calcms_radio_streams(); ?>
		<?php if ( $streams ) : ?>
			<div class="live-players">
				<?php foreach ( $streams as $stream ) : ?>
					<span class="live-player">
						<a class="live-button" href="<?php echo esc_url( $stream['url'] ); ?>" role="button" aria-pressed="false"><?php echo esc_html( $stream['label'] ); ?></a>
						<a class="stream-link" href="<?php echo esc_url( $stream['url'] ); ?>" target="_blank" rel="noopener" title="<?php echo esc_attr( $stream['url'] ); ?>">
							<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7 0l3-3a5 5 0 0 0-7-7l-1 1"/><path d="M14 11a5 5 0 0 0-7 0l-3 3a5 5 0 0 0 7 7l1-1"/></svg>
							<span class="screen-reader-text">Stream-Adresse: <?php echo esc_html( $stream['label'] ); ?></span>
						</a>
					</span>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( has_nav_menu( 'extra' ) ) : ?>
			<nav class="extra-navigation" aria-label="Weitere Links">
				<?php wp_nav_menu( array( 'theme_location' => 'extra', 'container' => false, 'depth' => 1 ) ); ?>
			</nav>
		<?php endif; ?>

		<button type="button" class="search-toggle" aria-expanded="false" aria-controls="header-search">
			<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
			<span class="screen-reader-text">Suche</span>
		</button>
		<button type="button" class="menu-toggle" aria-expanded="false" aria-controls="site-navigation">
			<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
			<span class="screen-reader-text">Menü</span>
		</button>

		<div id="header-search" class="header-search"><?php get_search_form(); ?></div>
	</header>

	<div id="content" class="site-content">
		<main id="main" class="site-main">
