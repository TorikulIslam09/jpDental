<?php get_header(); ?>

<section class="section">
	<div class="container">
		<?php proserve_breadcrumbs(); ?>

		<?php if ( have_posts() ) : ?>
			<div class="section-header">
				<h1 class="section-title">
					<?php
					if ( is_home() && ! is_front_page() ) {
						single_post_title();
					} elseif ( is_archive() ) {
						the_archive_title();
					} elseif ( is_search() ) {
						printf( __( 'Search results for: %s', 'proserve' ), get_search_query() );
					} else {
						bloginfo('name');
					}
					?>
				</h1>
			</div>
			<div class="blog-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'template-parts/content', 'card' ); ?>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination( [ 'class' => 'pagination', 'prev_text' => '‹', 'next_text' => '›' ] ); ?>

		<?php else : ?>
			<p><?php _e( 'No posts found.', 'proserve' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php get_footer();
