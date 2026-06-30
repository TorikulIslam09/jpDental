<?php
/**
 * Default Page Template
 */
get_header(); ?>

<?php proserve_page_hero(); ?>

<section class="section">
	<div class="container" style="max-width:760px;">
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
			<div class="post-content">
				<?php the_content(); ?>
			</div>
		<?php endwhile; endif; ?>
	</div>
</section>

<?php get_footer();
