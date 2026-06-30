<?php get_header(); ?>
<div class="page-hero">
	<div class="container">
		<?php proserve_breadcrumbs(); ?>
		<h1><?php the_archive_title(); ?></h1>
		<?php the_archive_description('<p>','</p>'); ?>
	</div>
</div>
<section class="section">
	<div class="container">
		<?php if (have_posts()) : ?>
		<div class="blog-grid">
			<?php while (have_posts()) : the_post(); get_template_part('template-parts/content','card'); endwhile; ?>
		</div>
		<?php the_posts_pagination(['class'=>'pagination','prev_text'=>'‹','next_text'=>'›']); ?>
		<?php else : ?>
		<p><?php _e('No posts found.','proserve'); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer();
