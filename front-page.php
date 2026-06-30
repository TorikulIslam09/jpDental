<?php
/**
 * Template Name: Home Page (Auto)
 * Front page template — pulls from Customizer and CPTs.
 */
get_header(); ?>

<!-- ── HERO ── -->
<section class="hero-section">
	<div class="hero-inner">

		<?php $badge = get_theme_mod('hero_badge','Trusted By 500+ Businesses'); if ($badge) : ?>
			<div class="hero-badge"><?php echo esc_html($badge); ?></div>
		<?php endif; ?>

		<h1><?php echo wp_kses_post( nl2br( get_theme_mod('hero_title','Professional Services That <em>Drive Results</em>') ) ); ?></h1>

		<p class="hero-sub"><?php echo esc_html( get_theme_mod('hero_subtitle','From strategy to execution — we help businesses grow with confidence.') ); ?></p>

		<div class="hero-actions">
			<a href="<?php echo esc_url( get_theme_mod('hero_btn1_url','/contact') ); ?>" class="btn-primary">
				<?php echo esc_html( get_theme_mod('hero_btn1_text','Get a Free Quote') ); ?>
			</a>
			<a href="<?php echo esc_url( get_theme_mod('hero_btn2_url','/services') ); ?>" class="btn-outline">
				<?php echo esc_html( get_theme_mod('hero_btn2_text','Explore Services') ); ?>
			</a>
		</div>

		<div class="hero-stats">
			<?php
			$stats = [
				['hero_stat1_num','hero_stat1_label','500+','Happy Clients'],
				['hero_stat2_num','hero_stat2_label','15+','Years Experience'],
				['hero_stat3_num','hero_stat3_label','98%','Client Retention'],
				['hero_stat4_num','hero_stat4_label','12','Locations Served'],
			];
			foreach ($stats as $s) : ?>
			<div>
				<div class="hero-stat-num"><?php echo esc_html( get_theme_mod($s[0],$s[2]) ); ?></div>
				<div class="hero-stat-label"><?php echo esc_html( get_theme_mod($s[1],$s[3]) ); ?></div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ── TRUST BAR ── -->
<?php $trust_logos = apply_filters('proserve_trust_logos', ['Acme Corp','BlueHill Inc','TechNova','Starfield Co','Meridian Group']); ?>
<div class="trust-bar">
	<div class="trust-inner">
		<span class="trust-label"><?php _e('Trusted By','proserve'); ?></span>
		<div class="trust-logos">
			<?php foreach ($trust_logos as $logo) : ?>
				<span class="trust-logo"><?php echo esc_html($logo); ?></span>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<!-- ── SERVICES OVERVIEW ── -->
<section class="section">
	<div class="container">
		<div class="section-header center">
			<span class="section-eyebrow"><?php _e('What We Do','proserve'); ?></span>
			<h2 class="section-title"><?php _e('Services Built Around Your Business','proserve'); ?></h2>
			<p class="section-lead"><?php _e('We cover the full spectrum — from initial consultation to long-term support. Every engagement is tailored to your goals.','proserve'); ?></p>
		</div>
		<div class="grid-3">
			<?php
			$services = new WP_Query([
				'post_type'      => 'service',
				'posts_per_page' => 6,
				'orderby'        => 'menu_order',
				'order'          => 'ASC',
			]);
			if ( $services->have_posts() ) :
				while ( $services->have_posts() ) : $services->the_post();
					$tagline = get_post_meta( get_the_ID(), '_proserve_tagline', true );
					$icon    = get_post_meta( get_the_ID(), '_proserve_icon', true );
					?>
					<div class="card">
						<div class="card-icon">
							<?php if ($icon) : echo wp_kses($icon,['svg'=>['viewbox'=>true,'fill'=>true,'stroke-width'=>true,'stroke-linecap'=>true,'stroke-linejoin'=>true,'xmlns'=>true,'width'=>true,'height'=>true],'path'=>['d'=>true],'circle'=>['cx'=>true,'cy'=>true,'r'=>true],'polyline'=>['points'=>true],'rect'=>['x'=>true,'y'=>true,'width'=>true,'height'=>true,'rx'=>true]]); else : ?>
							<svg viewBox="0 0 24 24" fill="none" stroke="var(--cobalt)" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
							<?php endif; ?>
						</div>
						<h3><?php the_title(); ?></h3>
						<p><?php echo esc_html($tagline ?: get_the_excerpt()); ?></p>
						<a href="<?php the_permalink(); ?>" class="card-link">
							<?php _e('Learn more','proserve'); ?>
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
						</a>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				// Fallback placeholder cards if no services exist yet
				$defaults = [
					['Strategic Consulting','Data-driven strategy that aligns your resources with your most important growth objectives.'],
					['Project Management','End-to-end project delivery with dedicated managers and real-time visibility.'],
					['Managed Operations','Outsource routine operations to our expert teams and focus on growth.'],
					['HR & Staffing','Build the right team with our recruitment and workforce management solutions.'],
					['Compliance & Risk','Navigate regulations with confidence — audit-ready, protected, ahead of change.'],
					['Performance Analytics','Custom dashboards and KPIs built for leadership-level decision-making.'],
				];
				foreach ($defaults as $d) : ?>
				<div class="card">
					<div class="card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="var(--cobalt)" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/></svg></div>
					<h3><?php echo esc_html($d[0]); ?></h3>
					<p><?php echo esc_html($d[1]); ?></p>
					<a href="<?php echo esc_url(get_post_type_archive_link('service')); ?>" class="card-link"><?php _e('Learn more','proserve'); ?> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
				</div>
				<?php endforeach;
			endif; ?>
		</div>
	</div>
</section>

<!-- ── WHY US ── -->
<section class="section section-alt">
	<div class="container">
		<div class="two-col">
			<div>
				<span class="section-eyebrow"><?php _e('Why Us','proserve'); ?></span>
				<h2 class="section-title"><?php _e('We Don\'t Just Deliver — We Partner','proserve'); ?></h2>
				<p class="section-lead"><?php _e('Most service firms hand you a report and walk away. We stay involved until results are real and sustainable.','proserve'); ?></p>
				<div class="feature-list">
					<?php
					$features = apply_filters('proserve_why_us_features', [
						['Dedicated account managers', 'One point of contact who knows your business inside and out.'],
						['Transparent pricing',        'Fixed-fee and retainer options with no hidden charges.'],
						['Outcome guarantees',         'We define success metrics upfront and are accountable to them.'],
					]);
					foreach ($features as $f) : ?>
					<div class="feature-item">
						<div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="var(--cobalt)" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg></div>
						<div class="feature-text">
							<strong><?php echo esc_html($f[0]); ?></strong>
							<span><?php echo esc_html($f[1]); ?></span>
						</div>
					</div>
					<?php endforeach; ?>
				</div>
				<a href="<?php echo esc_url(get_permalink(get_page_by_path('about'))); ?>" class="btn-primary" style="margin-top:36px;">
					<?php _e('Meet Our Team','proserve'); ?>
				</a>
			</div>
			<div class="img-placeholder">
				<?php if (has_post_thumbnail()) : the_post_thumbnail('proserve-thumb');
				else : ?>
					<svg viewBox="0 0 24 24" fill="none" stroke="var(--cobalt)" stroke-width="1.2" stroke-linecap="round" opacity="0.35" width="80" height="80"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<!-- ── TESTIMONIALS ── -->
<section class="section">
	<div class="container">
		<div class="section-header center">
			<span class="section-eyebrow"><?php _e('Client Stories','proserve'); ?></span>
			<h2 class="section-title"><?php _e('What Our Clients Say','proserve'); ?></h2>
		</div>
		<div class="grid-3">
			<?php
			$testimonials = new WP_Query([
				'post_type'      => 'testimonial',
				'posts_per_page' => 3,
				'orderby'        => 'rand',
			]);
			if ( $testimonials->have_posts() ) :
				while ( $testimonials->have_posts() ) : $testimonials->the_post();
					$rating  = (int) get_post_meta( get_the_ID(), '_proserve_rating',  true ) ?: 5;
					$client  = get_post_meta( get_the_ID(), '_proserve_client',  true );
					$company = get_post_meta( get_the_ID(), '_proserve_company', true );
					$initials = strtoupper( substr($client,0,1) . substr(strrchr($client,' '),1,1) );
					?>
					<div class="review-card">
						<?php echo proserve_stars($rating); ?>
						<p class="review-text">"<?php echo esc_html(get_the_content()); ?>"</p>
						<div class="reviewer">
							<div class="reviewer-avatar">
								<?php if (has_post_thumbnail()) : the_post_thumbnail('proserve-square');
								else : echo esc_html($initials); endif; ?>
							</div>
							<div>
								<div class="reviewer-name"><?php echo esc_html($client); ?></div>
								<div class="reviewer-loc"><?php echo esc_html($company); ?></div>
							</div>
						</div>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				// Fallback
				$defaults = [
					['JM','James Morgan','CEO, BlueHill Inc','ProServe transformed our operations within four months. The team was embedded in our business and truly cared about the outcome.',5],
					['SR','Sarah Renfrew','COO, Meridian Group','Incredible attention to detail. They identified compliance gaps we\'d been ignoring for years and resolved everything in weeks.',5],
					['DK','David Kim','VP Operations, TechNova','The analytics dashboard they built is now essential to every Monday morning leadership meeting. ROI was visible in 60 days.',5],
				];
				foreach ($defaults as $d) : ?>
				<div class="review-card">
					<?php echo proserve_stars($d[4]); ?>
					<p class="review-text">"<?php echo esc_html($d[3]); ?>"</p>
					<div class="reviewer">
						<div class="reviewer-avatar"><?php echo esc_html($d[0]); ?></div>
						<div>
							<div class="reviewer-name"><?php echo esc_html($d[1]); ?></div>
							<div class="reviewer-loc"><?php echo esc_html($d[2]); ?></div>
						</div>
					</div>
				</div>
				<?php endforeach;
			endif; ?>
		</div>
	</div>
</section>

<!-- ── CTA ── -->
<?php proserve_cta_section(
	__('Ready to Get Started?','proserve'),
	__('Tell us about your business and we\'ll put together a custom plan at no cost.','proserve'),
	__('Request a Free Consultation','proserve')
); ?>

<?php get_footer();
