<?php
/**
 * Template Part: Blog Card
 * Used in blog archive, search results, and index.
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class('blog-card'); ?>>
	<a href="<?php the_permalink(); ?>" class="blog-thumb" aria-hidden="true" tabindex="-1">
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="blog-thumb"><?php the_post_thumbnail('proserve-thumb', ['alt' => '']); ?></div>
		<?php else : ?>
			<div class="blog-thumb-placeholder">
				<svg viewBox="0 0 24 24" fill="none" stroke="var(--cobalt)" stroke-width="1.5" stroke-linecap="round" width="40" height="40" opacity="0.4"><path d="M2 3h6a4 4 0 014 4v14a3 3 0 00-3-3H2z"/><path d="M22 3h-6a4 4 0 00-4 4v14a3 3 0 013-3h7z"/></svg>
			</div>
		<?php endif; ?>
	</a>
	<div class="blog-body">
		<?php
		$cats = get_the_category();
		if ($cats) : ?>
		<a href="<?php echo esc_url(get_category_link($cats[0]->term_id)); ?>" class="blog-cat"><?php echo esc_html($cats[0]->name); ?></a>
		<?php endif; ?>
		<div class="blog-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</div>
		<p class="blog-excerpt"><?php echo esc_html(get_the_excerpt()); ?></p>
		<div class="blog-meta">
			<div class="blog-author">
				<div class="blog-avatar"><?php echo get_avatar(get_the_author_meta('ID'), 28, '', '', ['class'=>'']); ?></div>
				<span class="blog-author-name"><?php the_author(); ?></span>
			</div>
			<span class="blog-date"><?php echo get_the_date(); ?></span>
		</div>
	</div>
</article>
