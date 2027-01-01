		</main>

	<?php $block = calcms_radio_block_footer(); ?>
	<?php if ( null !== $block ) : // gespeicherter Fuß; leer gespeichert: keiner ?>
		<?php if ( '' !== $block ) : ?>
			<footer id="colophon" class="site-footer is-block-footer"><?php echo $block; ?></footer>
		<?php endif; ?>
	<?php else : ?>
		<?php
		$line  = implode( ' · ', array_filter( array( get_bloginfo( 'name' ), get_bloginfo( 'description' ) ) ) );
		$menu  = calcms_radio_menu( 'footer', 1 );
		$legal = '' === $menu ? calcms_radio_legal_links() : array();
		?>
		<?php if ( '' !== $menu || $legal || '' !== $line ) : ?>
			<footer id="colophon" class="site-footer">
				<?php if ( '' !== $line ) : ?>
					<span><?php echo wp_kses_post( $line ); ?></span>
				<?php endif; ?>
				<?php if ( '' !== $menu || $legal ) : ?>
					<nav aria-label="Fußzeile">
						<?php if ( '' !== $menu ) : ?>
							<?php echo $menu; ?>
						<?php else : ?>
							<ul>
								<?php foreach ( $legal as $url => $title ) : ?>
									<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</nav>
				<?php endif; ?>
			</footer>
		<?php endif; ?>
	<?php endif; ?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</div>
<?php wp_footer(); ?>
</body>
</html>
