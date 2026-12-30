		</main>

	<?php $line = implode( ' · ', array_filter( array( get_bloginfo( 'name' ), get_bloginfo( 'description' ) ) ) ); ?>
	<?php $legal = has_nav_menu( 'footer' ) ? array() : calcms_radio_legal_links(); ?>
	<?php if ( has_nav_menu( 'footer' ) || $legal || $line ) : ?>
		<footer id="colophon" class="site-footer">
			<?php if ( $line ) : ?>
				<span><?php echo wp_kses_post( $line ); ?></span>
			<?php endif; ?>
			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<nav aria-label="Fußzeile">
					<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'depth' => 1 ) ); ?>
				</nav>
			<?php elseif ( $legal ) : ?>
				<nav aria-label="Fußzeile">
					<ul>
						<?php foreach ( $legal as $url => $title ) : ?>
							<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>
		</footer>
	<?php endif; ?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</div>
<?php wp_footer(); ?>
</body>
</html>
