<?php
/**
 * Template Name: About Us
 */
get_header(); ?>

<?php proserve_page_hero(); ?>

<!-- ── STORY ── -->
<section class="section">
	<div class="container">
		<div class="two-col">
			<div>
				<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
					<span class="section-eyebrow"><?php _e('Our Story','proserve'); ?></span>
					<h2 class="section-title"><?php the_title(); ?></h2>
					<div style="color:var(--slate);font-size:16px;line-height:1.8;"><?php the_content(); ?></div>
				<?php endwhile; endif; ?>
			</div>
			<div class="img-placeholder">
				<?php if ( has_post_thumbnail() ) : the_post_thumbnail('proserve-featured');
				else : ?>
				<svg viewBox="0 0 24 24" fill="none" stroke="var(--cobalt)" stroke-width="1.2" stroke-linecap="round" opacity="0.35" width="80" height="80"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<!-- ── TIMELINE ── -->
<?php
$timeline = apply_filters('proserve_about_timeline', [
	['2009', 'Founded',              'Launched with 3 clients and a focus on operational consulting for mid-market businesses.'],
	['2013', 'East Coast Expansion', 'Opened offices in New York and Boston, adding 40 team members.'],
	['2017', 'Analytics Practice',   'Built a dedicated data and analytics team to meet growing client demand.'],
	['2021', '500th Client',         'Reached 500 clients while maintaining a 98% retention rate — our proudest achievement.'],
	['2024', 'National Footprint',   '12 offices across the US, coast to coast, with 200+ full-time employees.'],
]);
?>
<section class="section section-alt">
	<div class="container">
		<div class="section-header">
			<span class="section-eyebrow"><?php _e('Our History','proserve'); ?></span>
			<h2 class="section-title"><?php _e('Key Milestones','proserve'); ?></h2>
		</div>
		<div class="timeline">
			<?php foreach ($timeline as $item) : ?>
			<div class="timeline-item">
				<div class="timeline-year"><?php echo esc_html($item[0]); ?></div>
				<div class="timeline-text">
					<h4><?php echo esc_html($item[1]); ?></h4>
					<p><?php echo esc_html($item[2]); ?></p>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ── TEAM ── -->
<section class="section">
	<div class="container">
		<div class="section-header center">
			<span class="section-eyebrow"><?php _e('Leadership','proserve'); ?></span>
			<h2 class="section-title"><?php _e('Meet the Team','proserve'); ?></h2>
			<p class="section-lead"><?php _e('Our leadership team brings together expertise from consulting, technology, and operations.','proserve'); ?></p>
		</div>
		<div class="team-grid">
			<?php
			$team = new WP_Query([
				'post_type'      => 'team_member',
				'posts_per_page' => 12,
				'meta_key'       => '_proserve_order',
				'orderby'        => 'meta_value_num',
				'order'          => 'ASC',
			]);
			if ( $team->have_posts() ) :
				while ( $team->have_posts() ) : $team->the_post();
					$role     = get_post_meta(get_the_ID(),'_proserve_role',true);
					$linkedin = get_post_meta(get_the_ID(),'_proserve_linkedin',true);
					$initials = '';
					foreach ( explode(' ', get_the_title()) as $w ) $initials .= strtoupper(substr($w,0,1));
					$initials = substr($initials,0,2);
					?>
					<div class="team-card">
						<div class="team-avatar">
							<?php if (has_post_thumbnail()) : the_post_thumbnail('proserve-team');
							else : echo esc_html($initials); endif; ?>
						</div>
						<div class="team-name"><?php the_title(); ?></div>
						<div class="team-role"><?php echo esc_html($role); ?></div>
						<?php if (get_the_content()) : ?><div class="team-bio"><?php echo esc_html(wp_trim_words(get_the_content(),15)); ?></div><?php endif; ?>
						<?php if ($linkedin) : ?><a href="<?php echo esc_url($linkedin); ?>" target="_blank" rel="noopener noreferrer" style="font-size:12px;color:var(--cobalt);text-decoration:none;margin-top:8px;display:inline-block;">LinkedIn ↗</a><?php endif; ?>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				$defaults = [
					['ML','Mark Lawson','CEO & Co-Founder'],
					['AK','Angela Kim','COO & Co-Founder'],
					['TP','Thomas Park','Chief Strategy Officer'],
					['RI','Rachel Iyer','VP Analytics'],
					['DC','Daniel Cross','VP Client Success'],
					['NW','Nina Walsh','Head of HR & Staffing'],
				];
				foreach ($defaults as $m) : ?>
				<div class="team-card">
					<div class="team-avatar"><?php echo esc_html($m[0]); ?></div>
					<div class="team-name"><?php echo esc_html($m[1]); ?></div>
					<div class="team-role"><?php echo esc_html($m[2]); ?></div>
				</div>
				<?php endforeach;
			endif; ?>
		</div>
	</div>
</section>

<?php proserve_cta_section(
	__("Let's Build Something Together",'proserve'),
	__('Get in touch to learn how ProServe can support your goals.','proserve'),
	__('Contact Us','proserve')
); ?>

<?php get_footer();
