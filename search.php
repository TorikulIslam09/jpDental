<?php get_header(); ?>
<div class="search-header">
	<div class="container">
		<?php proserve_breadcrumbs(); ?>
		<h1><?php printf(__('Search results for: <em>%s</em>','proserve'), esc_html(get_search_query())); ?></h1>
		<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
			<input type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="<?php esc_attr_e('Search...','proserve'); ?>">
			<button type="submit"><?php _e('Search','proserve'); ?></button>
		</form>
	</div>
</div>
<section class="section">
	<div class="container">
		<?php if (have_posts()) : ?>
		<div class="blog-grid">
			<?php while (have_posts()) : the_post(); get_template_part('template-parts/content','card'); endwhile; ?>
		</div>
		<?php the_posts_pagination(['class'=>'pagination']); ?>
		<?php else : ?>
		<p><?php _e('No results found. Try a different search.','proserve'); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer();
