<?php
/**
 * Template Name: Service Area
 */
get_header(); ?>

<?php proserve_page_hero(); ?>

<section class="section">
	<div class="container">

		<!-- Map placeholder / custom image -->
		<div class="area-map-container">
			<?php
			// Use a custom field image or ACF image, or SVG inline map
			$map_img = get_post_meta(get_the_ID(),'_proserve_map_image',true);
			if ($map_img && wp_get_attachment_url($map_img)) :
				echo wp_get_attachment_image($map_img,'full',false,['alt'=>__('Service Area Map','proserve'),'style'=>'width:100%;height:auto;']);
			else : ?>
			<svg viewBox="0 0 900 420" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:auto;">
				<defs>
					<pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
						<path d="M 40 0 L 0 0 0 40" fill="none" stroke="#C3D9F8" stroke-width="0.5"/>
					</pattern>
				</defs>
				<rect width="900" height="420" fill="#E8F0FC"/>
				<rect width="900" height="420" fill="url(#grid)"/>
				<path d="M100,110 L220,90 L320,80 L450,85 L580,75 L700,80 L800,100 L820,160 L810,240 L790,310 L760,365 L700,385 L620,400 L520,410 L400,415 L280,405 L180,390 L120,355 L90,275 L85,190 Z" fill="rgba(27,95,191,0.08)" stroke="#C3D9F8" stroke-width="1.5"/>
				<ellipse cx="450" cy="248" rx="340" ry="175" fill="rgba(27,95,191,0.05)" stroke="#1B5FBF" stroke-width="1.5" stroke-dasharray="8 5"/>
				<circle cx="330" cy="185" r="10" fill="#1B5FBF" opacity="0.85"/>
				<text x="330" y="170" text-anchor="middle" font-family="Inter,sans-serif" font-size="11" fill="#1B5FBF" font-weight="600">Chicago</text>
				<circle cx="610" cy="163" r="10" fill="#1B5FBF" opacity="0.85"/>
				<text x="610" y="148" text-anchor="middle" font-family="Inter,sans-serif" font-size="11" fill="#1B5FBF" font-weight="600">New York</text>
				<circle cx="150" cy="285" r="8" fill="#1B5FBF" opacity="0.7"/>
				<text x="150" y="270" text-anchor="middle" font-family="Inter,sans-serif" font-size="11" fill="#1B5FBF" font-weight="600">Los Angeles</text>
				<circle cx="270" cy="325" r="8" fill="#1B5FBF" opacity="0.7"/>
				<text x="270" y="310" text-anchor="middle" font-family="Inter,sans-serif" font-size="11" fill="#1B5FBF" font-weight="600">Houston</text>
				<circle cx="620" cy="143" r="8" fill="#D4960A" opacity="0.9"/>
				<text x="640" y="140" font-family="Inter,sans-serif" font-size="11" fill="#B8800A" font-weight="600">Boston</text>
				<circle cx="140" cy="130" r="7" fill="#1B5FBF" opacity="0.7"/>
				<text x="140" y="115" text-anchor="middle" font-family="Inter,sans-serif" font-size="11" fill="#1B5FBF" font-weight="600">Seattle</text>
				<circle cx="620" cy="400" r="5" fill="#1B5FBF"/>
				<text x="634" y="404" font-family="Inter,sans-serif" font-size="11" fill="#4A5568">Office Location</text>
				<path d="M614 390 a5 5 0 1 0 0.01 0" fill="none" stroke="#1B5FBF" stroke-width="1.5" stroke-dasharray="3 2"/>
				<text x="634" y="382" font-family="Inter,sans-serif" font-size="11" fill="#4A5568">Coverage Zone</text>
			</svg>
			<?php endif; ?>
		</div>

		<!-- Content from page editor -->
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post();
			if (get_the_content()) : ?>
			<div class="section-lead" style="margin-bottom:40px;"><?php the_content(); ?></div>
			<?php endif;
		endwhile; endif; ?>

		<!-- States / Areas Grid -->
		<div class="section-header">
			<span class="section-eyebrow"><?php _e('Coverage','proserve'); ?></span>
			<h2 class="section-title"><?php _e('All Areas We Serve','proserve'); ?></h2>
		</div>

		<?php
		$areas = apply_filters('proserve_service_areas', [
			'Alabama','Arizona','California','Colorado','Connecticut',
			'Florida','Georgia','Illinois','Indiana','Massachusetts',
			'Michigan','Minnesota','Missouri','Nevada','New Jersey',
			'New York','North Carolina','Ohio','Pennsylvania','Tennessee',
			'Texas','Virginia','Washington','Wisconsin',
		]);
		?>
		<div class="area-grid">
			<?php foreach ($areas as $area) : ?>
			<div class="area-item">
				<div class="area-dot"></div>
				<div class="area-name"><?php echo esc_html($area); ?></div>
			</div>
			<?php endforeach; ?>
			<div class="area-item">
				<div class="area-dot" style="background:var(--silver);"></div>
				<div class="area-name" style="color:var(--slate);"><?php _e('+ All Others (Remote)','proserve'); ?></div>
			</div>
		</div>
	</div>
</section>

<?php proserve_cta_section(
	__('Wherever You Are, We Can Help','proserve'),
	__('Contact us to discuss on-site or remote service options for your location.','proserve'),
	__('Get in Touch','proserve')
); ?>

<?php get_footer();
