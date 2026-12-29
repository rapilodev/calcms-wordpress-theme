		</main>
		<?php get_sidebar(); ?>
	</div>

	<footer id="colophon" class="site-footer">
		<nav aria-label="Fußzeile">
			<?php
			// ohne eigenes Fußmenü das Hauptmenü zeigen, damit Impressum und Datenschutz erreichbar bleiben
			wp_nav_menu( array(
				'theme_location' => has_nav_menu( 'footer' ) ? 'footer' : 'primary',
				'container'      => false,
				'depth'          => has_nav_menu( 'footer' ) ? 1 : 2,
				'fallback_cb'    => false,
			) );
			?>
		</nav>
		<span><?php bloginfo( 'name' ); ?> · <?php bloginfo( 'description' ); ?></span>
	</footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
