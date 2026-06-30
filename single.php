<?php
/**
 * Single Blog Post Template
 */
get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>

<section class="section">
	<div class="container">
		<div class="post-layout">

			<!-- Main Content -->
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<div class="post-header">
					<?php proserve_breadcrumbs(); ?>

					<?php
					$cats = get_the_category();
					if ($cats) : ?>
					<a href="<?php echo esc_url(get_category_link($cats[0]->term_id)); ?>" class="post-cat">
						<?php echo esc_html($cats[0]->name); ?>
					</a>
					<?php endif; ?>

					<h1 class="post-title"><?php the_title(); ?></h1>

					<div class="post-meta">
						<div class="blog-author">
							<?php echo get_avatar(get_the_author_meta('ID'), 32, '', '', ['class'=>'blog-avatar']); ?>
							<strong><?php the_author(); ?></strong>
						</div>
						<div class="post-meta-div"></div>
						<span><?php echo get_the_date(); ?></span>
						<div class="post-meta-div"></div>
						<span><?php echo esc_html(proserve_reading_time()); ?></span>
					</div>
				</div>

				<?php if (has_post_thumbnail()) : ?>
				<div class="post-featured-img">
					<?php the_post_thumbnail('proserve-featured', ['alt' => get_the_title()]); ?>
				</div>
				<?php endif; ?>

				<div class="post-content">
					<?php the_content(); ?>
				</div>

				<!-- Tags -->
				<?php $tags = get_the_tags(); if ($tags) : ?>
				<div class="post-tags">
					<?php foreach ($tags as $tag) : ?>
					<a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>" class="tag"><?php echo esc_html($tag->name); ?></a>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>

				<!-- Prev / Next Nav -->
				<nav class="post-nav" aria-label="<?php esc_attr_e('Post navigation','proserve'); ?>">
					<?php
					$prev = get_previous_post();
					$next = get_next_post();
					if ($prev) : ?>
					<a href="<?php echo esc_url(get_permalink($prev->ID)); ?>" class="post-nav-item">
						<div class="post-nav-label">← <?php _e('Previous','proserve'); ?></div>
						<div class="post-nav-title"><?php echo esc_html($prev->post_title); ?></div>
					</a>
					<?php else : ?><div></div><?php endif;
					if ($next) : ?>
					<a href="<?php echo esc_url(get_permalink($next->ID)); ?>" class="post-nav-item next">
						<div class="post-nav-label"><?php _e('Next','proserve'); ?> →</div>
						<div class="post-nav-title"><?php echo esc_html($next->post_title); ?></div>
					</a>
					<?php endif; ?>
				</nav>

				<!-- Related Posts -->
				<?php
				$related = get_posts([
					'category__in'   => wp_get_post_categories(get_the_ID()),
					'post__not_in'   => [get_the_ID()],
					'posts_per_page' => 2,
					'orderby'        => 'rand',
				]);
				if ($related) : ?>
				<div style="margin-top:56px;padding-top:48px;border-top:1px solid #E2E8F0;">
					<h3 style="font-size:18px;font-weight:700;margin-bottom:24px;"><?php _e('Related Posts','proserve'); ?></h3>
					<div class="grid-2">
						<?php foreach ($related as $p) : setup_postdata($p); ?>
						<div class="card" style="cursor:pointer;" onclick="window.location='<?php echo esc_url(get_permalink($p->ID)); ?>'">
							<div class="blog-cat">
								<?php $pc = get_the_category($p->ID); if ($pc) echo esc_html($pc[0]->name); ?>
							</div>
							<div class="blog-title" style="margin-top:8px;font-size:15px;"><?php echo esc_html($p->post_title); ?></div>
						</div>
						<?php endforeach; wp_reset_postdata(); ?>
					</div>
				</div>
				<?php endif; ?>
			</article>

			<!-- Sidebar -->
			<aside class="blog-sidebar">
				<div class="sidebar-widget">
					<h3><?php _e('About the Author','proserve'); ?></h3>
					<div style="display:flex;gap:12px;align-items:center;margin-bottom:12px;">
						<?php echo get_avatar(get_the_author_meta('ID'), 52, '', '', ['style'=>'border-radius:50%;flex-shrink:0;']); ?>
						<div>
							<div style="font-weight:700;font-size:14px;"><?php the_author(); ?></div>
							<div style="font-size:12px;color:var(--silver);"><?php echo esc_html(get_the_author_meta('user_description')); ?></div>
						</div>
					</div>
				</div>

				<div class="sidebar-widget">
					<h3><?php _e('Categories','proserve'); ?></h3>
					<ul><?php wp_list_categories(['show_count'=>true,'title_li'=>'']); ?></ul>
				</div>

				<div class="sidebar-widget">
					<h3><?php _e('Recent Posts','proserve'); ?></h3>
					<ul>
						<?php foreach (get_posts(['numberposts'=>5,'post__not_in'=>[get_the_ID()]]) as $rp) : ?>
						<li><a href="<?php echo esc_url(get_permalink($rp->ID)); ?>"><?php echo esc_html($rp->post_title); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>

				<?php if (is_active_sidebar('blog-sidebar')) dynamic_sidebar('blog-sidebar'); ?>
			</aside>
		</div>
	</div>
</section>

<?php endwhile; ?>

<?php get_footer();

/**
 * Estimate reading time.
 */
function proserve_reading_time() {
	$content   = get_post_field('post_content', get_the_ID());
	$words     = str_word_count(strip_tags($content));
	$minutes   = max(1, round($words / 200));
	return sprintf(_n('%d min read', '%d min read', $minutes, 'proserve'), $minutes);
}
