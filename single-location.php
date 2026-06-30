<?php
/**
 * Single Location Template
 */
get_header(); ?>

<?php while ( have_posts() ) : the_post();
	$address  = proserve_location_meta(get_the_ID(),'address');
	$city     = proserve_location_meta(get_the_ID(),'city');
	$state    = proserve_location_meta(get_the_ID(),'state');
	$zip      = proserve_location_meta(get_the_ID(),'zip');
	$phone    = proserve_location_meta(get_the_ID(),'phone');
	$email    = proserve_location_meta(get_the_ID(),'email');
	$hours    = proserve_location_meta(get_the_ID(),'hours');
	$map_embed= proserve_location_meta(get_the_ID(),'map_embed');
?>

<div class="page-hero">
	<div class="container">
		<?php proserve_breadcrumbs(); ?>
		<h1><?php the_title(); ?></h1>
		<?php if ($address) : ?><p><?php echo esc_html($address . ', ' . $city . ', ' . $state . ' ' . $zip); ?></p><?php endif; ?>
	</div>
</div>

<section class="section">
	<div class="container">
		<div class="contact-grid">
			<div>
				<div class="post-content"><?php the_content(); ?></div>

				<div style="margin-top:32px;display:flex;flex-direction:column;gap:12px;">
					<?php if ($phone) : ?>
					<div class="contact-info-item">
						<div class="contact-info-icon"><svg viewBox="0 0 24 24" fill="none" stroke="var(--cobalt)" stroke-width="2" stroke-linecap="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 13.6a19.79 19.79 0 01-3.07-8.67A2 2 0 012 2.84h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 10a16 16 0 006.09 6.09l.72-.72a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg></div>
						<div><div class="contact-info-label"><?php _e('Phone','proserve'); ?></div><div class="contact-info-value"><a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/','',$phone)); ?>"><?php echo esc_html($phone); ?></a></div></div>
					</div>
					<?php endif; ?>
					<?php if ($email) : ?>
					<div class="contact-info-item">
						<div class="contact-info-icon"><svg viewBox="0 0 24 24" fill="none" stroke="var(--cobalt)" stroke-width="2" stroke-linecap="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></div>
						<div><div class="contact-info-label"><?php _e('Email','proserve'); ?></div><div class="contact-info-value"><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></div></div>
					</div>
					<?php endif; ?>
					<?php if ($hours) : ?>
					<div class="contact-info-item">
						<div class="contact-info-icon"><svg viewBox="0 0 24 24" fill="none" stroke="var(--cobalt)" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
						<div><div class="contact-info-label"><?php _e('Hours','proserve'); ?></div><div class="contact-info-value"><?php echo esc_html($hours); ?></div></div>
					</div>
					<?php endif; ?>
				</div>
			</div>
			<div>
				<?php if ($map_embed) : ?>
				<div class="contact-map-embed"><iframe src="<?php echo esc_url($map_embed); ?>" height="400" style="height:400px;" allowfullscreen loading="lazy"></iframe></div>
				<?php else : ?>
				<div class="img-placeholder" style="height:300px;"><svg viewBox="0 0 24 24" fill="none" stroke="var(--cobalt)" stroke-width="1.2" opacity="0.35" width="64" height="64" stroke-linecap="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg></div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<?php proserve_cta_section(
	sprintf(__('Visit Our %s Office','proserve'), get_the_title()),
	__('Contact this location directly or use our main inquiry form.','proserve'),
	__('Contact Us','proserve')
);
endwhile; ?>

<?php get_footer();
