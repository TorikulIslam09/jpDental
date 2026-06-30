<?php
/**
 * Template Name: Services
 */
get_header(); ?>

<?php proserve_page_hero(); ?>

<section class="section">
	<div class="container">
		<div class="service-list">
			<?php
			$services = new WP_Query([
				'post_type'      => 'service',
				'posts_per_page' => -1,
				'orderby'        => 'menu_order',
				'order'          => 'ASC',
			]);
			$i = 0;
			if ( $services->have_posts() ) :
				while ( $services->have_posts() ) : $services->the_post();
					$tags = get_post_meta( get_the_ID(), '_proserve_tags', true );
					$icon = get_post_meta( get_the_ID(), '_proserve_icon', true );
					$even = ($i % 2 !== 0) ? 'reverse' : '';
					?>
					<div class="service-item <?php echo esc_attr($even); ?>">
						<div class="service-img">
							<?php if (has_post_thumbnail()) : the_post_thumbnail('proserve-thumb');
							elseif ($icon) : echo wp_kses_post($icon);
							else : ?>
							<svg viewBox="0 0 24 24" fill="none" stroke="var(--cobalt)" stroke-width="1.5" stroke-linecap="round" width="64" height="64" opacity="0.5"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
							<?php endif; ?>
						</div>
						<div class="service-content">
							<h3><?php the_title(); ?></h3>
							<div class="service-content-body"><?php the_content(); ?></div>
							<?php if ($tags) : ?>
							<div class="tag-list" style="margin-top:16px;">
								<?php foreach (array_map('trim',explode(',',$tags)) as $tag) : ?>
								<span class="tag"><?php echo esc_html($tag); ?></span>
								<?php endforeach; ?>
							</div>
							<?php endif; ?>
							<a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" class="btn-primary" style="margin-top:24px;">
								<?php _e('Inquire About This Service','proserve'); ?>
							</a>
						</div>
					</div>
					<?php
					$i++;
				endwhile;
				wp_reset_postdata();
			else : ?>
				<p style="color:var(--slate);"><?php _e('Services coming soon. Please check back or contact us for details.','proserve'); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php proserve_cta_section(
	__("Not Sure Where to Start?",'proserve'),
	__('Book a free 30-minute discovery call and we\'ll identify the highest-impact service for your situation.','proserve'),
	__('Book a Discovery Call','proserve')
); ?>

<?php get_footer();
