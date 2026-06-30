<?php
/**
 * Template Name: Locations
 */
get_header(); ?>

<?php proserve_page_hero(); ?>

<section class="section">
	<div class="container">
		<div class="locations-grid">
			<?php
			$locations = new WP_Query([
				'post_type'      => 'location',
				'posts_per_page' => -1,
				'orderby'        => 'menu_order',
				'order'          => 'ASC',
			]);
			if ( $locations->have_posts() ) :
				while ( $locations->have_posts() ) : $locations->the_post();
					$address = proserve_location_meta(get_the_ID(),'address');
					$city    = proserve_location_meta(get_the_ID(),'city');
					$state   = proserve_location_meta(get_the_ID(),'state');
					$phone   = proserve_location_meta(get_the_ID(),'phone');
					$hours   = proserve_location_meta(get_the_ID(),'hours');
					?>
					<div class="location-card">
						<div class="location-map">
							<?php if (has_post_thumbnail()) : the_post_thumbnail('proserve-thumb');
							else : ?>
							<svg viewBox="0 0 24 24" fill="none" stroke="var(--cobalt)" stroke-width="1.5" stroke-linecap="round" width="40" height="40" opacity="0.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
							<?php endif; ?>
						</div>
						<div class="location-body">
							<div class="location-city"><?php echo esc_html($city ?: get_the_title()); ?><?php if ($state) echo ', ' . esc_html($state); ?></div>
							<?php if ($address) : ?><div class="location-address"><?php echo esc_html($address); ?></div><?php endif; ?>
							<?php if ($phone) : ?>
							<div class="location-detail">
								<svg viewBox="0 0 24 24" fill="none" stroke="var(--cobalt)" stroke-width="2" stroke-linecap="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 13.6a19.79 19.79 0 01-3.07-8.67A2 2 0 012 2.84h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 10a16 16 0 006.09 6.09l.72-.72a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
								<a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/','',$phone)); ?>"><?php echo esc_html($phone); ?></a>
							</div>
							<?php endif; ?>
							<?php if ($hours) : ?>
							<div class="location-detail">
								<svg viewBox="0 0 24 24" fill="none" stroke="var(--cobalt)" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
								<?php echo esc_html($hours); ?>
							</div>
							<?php endif; ?>
							<a href="<?php the_permalink(); ?>" class="card-link" style="margin-top:16px;">
								<?php _e('Location Details','proserve'); ?>
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
							</a>
						</div>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			else : ?>
				<p style="color:var(--slate);"><?php _e('No locations found. Add locations in the WordPress admin under Locations.','proserve'); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php proserve_cta_section(
	__("Don't See Your City?",'proserve'),
	__('We serve clients remotely nationwide. Check our service area or reach out to discuss your needs.','proserve'),
	__('Contact Us','proserve')
); ?>

<?php get_footer();
