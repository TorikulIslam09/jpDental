</div><!-- .page-body -->

<footer class="site-footer" role="contentinfo">
	<div class="footer-grid">

		<!-- Brand Column -->
		<div class="footer-brand">
			<?php echo proserve_logo('footer'); ?>
			<p><?php echo esc_html( get_theme_mod( 'footer_description', __( 'Professional services firm helping businesses grow through strategy, technology, and operational excellence.', 'proserve' ) ) ); ?></p>
		</div>

		<!-- Footer Nav Column 1 -->
		<div class="footer-col">
			<h4><?php echo esc_html( get_theme_mod( 'footer_col1_title', __( 'Company', 'proserve' ) ) ); ?></h4>
			<?php
			wp_nav_menu( [
				'theme_location' => 'footer-1',
				'container'      => false,
				'fallback_cb'    => false,
			] );
			?>
		</div>

		<!-- Footer Nav Column 2 -->
		<div class="footer-col">
			<h4><?php echo esc_html( get_theme_mod( 'footer_col2_title', __( 'Services', 'proserve' ) ) ); ?></h4>
			<?php
			wp_nav_menu( [
				'theme_location' => 'footer-2',
				'container'      => false,
				'fallback_cb'    => false,
			] );
			?>
		</div>

		<!-- Footer Nav Column 3 -->
		<div class="footer-col">
			<h4><?php echo esc_html( get_theme_mod( 'footer_col3_title', __( 'Contact', 'proserve' ) ) ); ?></h4>
			<?php
			wp_nav_menu( [
				'theme_location' => 'footer-3',
				'container'      => false,
				'fallback_cb'    => false,
			] );

			// Contact info quick-links from Customizer
			$phone = get_theme_mod('contact_phone');
			$email = get_theme_mod('contact_email');
			if ( $phone || $email ) :
			?>
			<ul style="margin-top:12px;">
				<?php if ($phone) : ?><li><a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/','',$phone)); ?>"><?php echo esc_html($phone); ?></a></li><?php endif; ?>
				<?php if ($email) : ?><li><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></li><?php endif; ?>
			</ul>
			<?php endif; ?>
		</div>
	</div>

	<div class="footer-bottom">
		<p><?php echo esc_html( get_theme_mod( 'footer_copyright', '© ' . date('Y') . ' ' . get_bloginfo('name') . '. All rights reserved.' ) ); ?></p>
		<p><?php echo sprintf( __( 'Built with <a href="%s" style="color:rgba(255,255,255,0.35);">ProServe Theme</a>', 'proserve' ), 'https://yoursite.com' ); ?></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
