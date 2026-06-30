<?php
/**
 * Single Service Template
 */
get_header(); ?>

<?php while ( have_posts() ) : the_post();
	$tags    = get_post_meta(get_the_ID(),'_proserve_tags',true);
	$icon    = get_post_meta(get_the_ID(),'_proserve_icon',true);
	$tagline = get_post_meta(get_the_ID(),'_proserve_tagline',true);
?>

<div class="page-hero">
	<div class="container">
		<?php proserve_breadcrumbs(); ?>
		<h1><?php the_title(); ?></h1>
		<?php if ($tagline) : ?><p><?php echo esc_html($tagline); ?></p><?php endif; ?>
	</div>
</div>

<section class="section">
	<div class="container">
		<div class="two-col">
			<div class="post-content"><?php the_content(); ?></div>
			<div class="img-placeholder">
				<?php if (has_post_thumbnail()) : the_post_thumbnail('proserve-featured');
				elseif ($icon) : echo wp_kses_post($icon);
				else : ?>
				<svg viewBox="0 0 24 24" fill="none" stroke="var(--cobalt)" stroke-width="1.2" opacity="0.35" width="80" height="80" stroke-linecap="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
				<?php endif; ?>
			</div>
		</div>

		<?php if ($tags) : ?>
		<div class="tag-list" style="margin-top:40px;padding-top:40px;border-top:1px solid #E2E8F0;">
			<?php foreach (array_map('trim',explode(',',$tags)) as $tag) : ?>
			<span class="tag"><?php echo esc_html($tag); ?></span>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
	</div>
</section>

<?php proserve_cta_section(
	sprintf(__('Interested in %s?','proserve'), get_the_title()),
	__('Get in touch and we\'ll put together a tailored approach for your business.','proserve'),
	__('Request a Consultation','proserve')
);
endwhile; ?>

<?php get_footer();
