<?php
/**
 * Template Name: Blog
 * The blog archive. Also used as home.php if a static front page is set.
 */
get_header(); ?>

<div class="page-hero">
	<div class="container">
		<?php proserve_breadcrumbs(); ?>
		<h1><?php _e('Insights & Resources','proserve'); ?></h1>
		<p><?php _e('Expert guidance on strategy, operations, compliance, and business growth.','proserve'); ?></p>
	</div>
</div>

<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>

			<?php
			// Featured / first post
			the_post();
			?>
			<div class="blog-featured">
				<div class="blog-featured-img <?php echo !has_post_thumbnail() ? 'placeholder' : ''; ?>">
					<?php if (has_post_thumbnail()) : the_post_thumbnail('proserve-featured');
					else : ?>
					<svg viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.25)" stroke-width="1" stroke-linecap="round" width="80" height="80"><path d="M2 3h6a4 4 0 014 4v14a3 3 0 00-3-3H2z"/><path d="M22 3h-6a4 4 0 00-4 4v14a3 3 0 013-3h7z"/></svg>
					<?php endif; ?>
				</div>
				<div class="blog-featured-content">
					<span class="blog-cat">
						<?php $cats = get_the_category(); if ($cats) echo esc_html($cats[0]->name); else _e('Featured','proserve'); ?>
					</span>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p><?php echo esc_html(get_the_excerpt()); ?></p>
					<div class="blog-meta" style="margin-top:0;">
						<div class="blog-author">
							<div class="blog-avatar">
								<?php
								$author_id = get_the_author_meta('ID');
								echo get_avatar($author_id,28);
								?>
							</div>
							<span class="blog-author-name"><?php the_author(); ?></span>
						</div>
						<span class="blog-date"><?php echo get_the_date(); ?></span>
					</div>
					<a href="<?php the_permalink(); ?>" class="card-link" style="margin-top:20px;">
						<?php _e('Read article','proserve'); ?>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
					</a>
				</div>
			</div>

			<!-- Remaining posts grid + sidebar -->
			<div class="blog-layout">
				<div>
					<div class="blog-grid">
						<?php while ( have_posts() ) : the_post(); ?>
						<?php get_template_part('template-parts/content','card'); ?>
						<?php endwhile; ?>
					</div>
					<?php the_posts_pagination(['class'=>'pagination','prev_text'=>'‹','next_text'=>'›']); ?>
				</div>

				<!-- Sidebar -->
				<aside class="blog-sidebar">
					<!-- Search -->
					<div class="sidebar-widget sidebar-search">
						<h3><?php _e('Search','proserve'); ?></h3>
						<?php get_search_form(); ?>
					</div>

					<!-- Categories -->
					<div class="sidebar-widget">
						<h3><?php _e('Categories','proserve'); ?></h3>
						<ul>
							<?php wp_list_categories(['show_count'=>true,'title_li'=>'','orderby'=>'count','order'=>'DESC']); ?>
						</ul>
					</div>

					<!-- Recent Posts -->
					<div class="sidebar-widget">
						<h3><?php _e('Recent Posts','proserve'); ?></h3>
						<ul>
							<?php
							$recent = get_posts(['numberposts'=>5]);
							foreach ($recent as $p) :
							?>
							<li><a href="<?php echo esc_url(get_permalink($p->ID)); ?>"><?php echo esc_html($p->post_title); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</div>

					<!-- Dynamic Sidebar -->
					<?php if (is_active_sidebar('blog-sidebar')) dynamic_sidebar('blog-sidebar'); ?>
				</aside>
			</div>

		<?php else : ?>
			<p><?php _e('No posts found.','proserve'); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php get_footer();
