<?php
/**
 * 404 Not Found
 */
get_header(); ?>
<section class="not-found-section">
	<div class="container">
		<h1>404</h1>
		<h2><?php _e('Page Not Found','proserve'); ?></h2>
		<p><?php _e("The page you're looking for doesn't exist or has been moved.",'proserve'); ?></p>
		<a href="<?php echo esc_url(home_url('/')); ?>" class="btn-primary"><?php _e('Back to Home','proserve'); ?></a>
	</div>
</section>
<?php get_footer();
