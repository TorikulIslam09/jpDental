<?php
/**
 * Template Name: Contact Us
 */
get_header(); ?>

<?php proserve_page_hero(); ?>

<section class="section">
	<div class="container">
		<div class="contact-grid">

			<!-- Left: Info -->
			<div>
				<?php
				$phone   = get_theme_mod('contact_phone','(800) 555-0100');
				$email   = get_theme_mod('contact_email','hello@yourcompany.com');
				$address = get_theme_mod('contact_address','155 N Wacker Dr, Suite 2200');
				$city    = get_theme_mod('contact_city','Chicago, IL 60606');
				$hours   = get_theme_mod('contact_hours','Mon–Fri, 8am–6pm');
				$map_url = get_theme_mod('contact_map','');
				$info = [
					['Phone',   $phone,   '<path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 13.6a19.79 19.79 0 01-3.07-8.67A2 2 0 012 2.84h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 10a16 16 0 006.09 6.09l.72-.72a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/>'],
					['Email',   $email,   '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>'],
					['Hours',   $hours,   '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>'],
					['Address', $address . ', ' . $city, '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/>'],
				];
				foreach ($info as $item) : ?>
				<div class="contact-info-item">
					<div class="contact-info-icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="var(--cobalt)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<?php echo $item[2]; ?>
						</svg>
					</div>
					<div>
						<div class="contact-info-label"><?php echo esc_html($item[0]); ?></div>
						<div class="contact-info-value"><?php echo esc_html($item[1]); ?></div>
					</div>
				</div>
				<?php endforeach; ?>

				<!-- Google Maps embed -->
				<?php if ($map_url) : ?>
				<div class="contact-map-embed">
					<iframe src="<?php echo esc_url($map_url); ?>" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="<?php esc_attr_e('Office Location','proserve'); ?>"></iframe>
				</div>
				<?php endif; ?>
			</div>

			<!-- Right: Form -->
			<div class="contact-form-wrap">
				<h3><?php _e('Send Us a Message','proserve'); ?></h3>
				<p><?php _e('We respond to all inquiries within one business day.','proserve'); ?></p>

				<?php
				// Use Contact Form 7 shortcode if available, else fallback HTML form
				if ( shortcode_exists('contact-form-7') ) :
					$cf7_id = get_post_meta(get_the_ID(), '_proserve_cf7_id', true);
					if ($cf7_id) :
						echo do_shortcode('[contact-form-7 id="' . esc_attr($cf7_id) . '"]');
					else :
						echo '<p style="color:var(--slate);font-size:14px;">' . __('Set a Contact Form 7 form ID in the page meta or install Contact Form 7.','proserve') . '</p>';
						echo do_shortcode('[contact-form-7 id="' . esc_attr(proserve_get_first_cf7_id()) . '" title="Contact"]');
					endif;
				else : ?>
				<form class="contact-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" novalidate>
					<?php wp_nonce_field('proserve_contact','_proserve_nonce'); ?>
					<input type="hidden" name="action" value="proserve_contact">
					<div class="form-row">
						<div class="form-group">
							<label for="cf_first"><?php _e('First Name','proserve'); ?></label>
							<input type="text" id="cf_first" name="first_name" placeholder="<?php esc_attr_e('John','proserve'); ?>" required>
						</div>
						<div class="form-group">
							<label for="cf_last"><?php _e('Last Name','proserve'); ?></label>
							<input type="text" id="cf_last" name="last_name" placeholder="<?php esc_attr_e('Smith','proserve'); ?>" required>
						</div>
					</div>
					<div class="form-group">
						<label for="cf_email"><?php _e('Email Address','proserve'); ?></label>
						<input type="email" id="cf_email" name="email" placeholder="john@company.com" required>
					</div>
					<div class="form-group">
						<label for="cf_phone"><?php _e('Phone Number','proserve'); ?></label>
						<input type="tel" id="cf_phone" name="phone" placeholder="(555) 000-0000">
					</div>
					<div class="form-group">
						<label for="cf_company"><?php _e('Company','proserve'); ?></label>
						<input type="text" id="cf_company" name="company" placeholder="<?php esc_attr_e('Your Company Name','proserve'); ?>">
					</div>
					<div class="form-group">
						<label for="cf_service"><?php _e('Service of Interest','proserve'); ?></label>
						<select id="cf_service" name="service">
							<option value=""><?php _e('Select a service...','proserve'); ?></option>
							<option value="consulting"><?php _e('Strategic Consulting','proserve'); ?></option>
							<option value="project"><?php _e('Project Management','proserve'); ?></option>
							<option value="operations"><?php _e('Managed Operations','proserve'); ?></option>
							<option value="hr"><?php _e('HR & Staffing','proserve'); ?></option>
							<option value="compliance"><?php _e('Compliance & Risk','proserve'); ?></option>
							<option value="analytics"><?php _e('Performance Analytics','proserve'); ?></option>
							<option value="unsure"><?php _e('Not sure yet','proserve'); ?></option>
						</select>
					</div>
					<div class="form-group">
						<label for="cf_message"><?php _e('How Can We Help?','proserve'); ?></label>
						<textarea id="cf_message" name="message" placeholder="<?php esc_attr_e('Tell us about your business, your goals, or the challenge you\'re facing...','proserve'); ?>"></textarea>
					</div>
					<button type="submit" class="submit-btn"><?php _e('Send Message','proserve'); ?></button>
				</form>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<?php get_footer();

// Helper: first CF7 form ID
function proserve_get_first_cf7_id() {
	$forms = get_posts(['post_type'=>'wpcf7_contact_form','numberposts'=>1]);
	return $forms ? $forms[0]->ID : 1;
}

// Handle fallback form submission
add_action('admin_post_proserve_contact', 'proserve_handle_contact');
add_action('admin_post_nopriv_proserve_contact', 'proserve_handle_contact');
function proserve_handle_contact() {
	if (!isset($_POST['_proserve_nonce']) || !wp_verify_nonce($_POST['_proserve_nonce'],'proserve_contact')) wp_die('Security check failed');
	$to      = get_option('admin_email');
	$subject = __('New Contact Form Submission','proserve');
	$body    = "Name: " . sanitize_text_field($_POST['first_name']) . ' ' . sanitize_text_field($_POST['last_name']) . "\n";
	$body   .= "Email: " . sanitize_email($_POST['email']) . "\n";
	$body   .= "Phone: " . sanitize_text_field($_POST['phone']) . "\n";
	$body   .= "Company: " . sanitize_text_field($_POST['company']) . "\n";
	$body   .= "Service: " . sanitize_text_field($_POST['service']) . "\n\n";
	$body   .= "Message:\n" . sanitize_textarea_field($_POST['message']);
	wp_mail($to, $subject, $body);
	wp_safe_redirect(add_query_arg('sent','1', wp_get_referer()));
	exit;
}
