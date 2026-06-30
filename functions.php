<?php
/**
 * ProServe Theme — functions.php
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'PROSERVE_VERSION', '1.0.0' );
define( 'PROSERVE_DIR', get_template_directory() );
define( 'PROSERVE_URI', get_template_directory_uri() );

/* ─────────────────────────────────────────────
   1. THEME SETUP
───────────────────────────────────────────── */
function proserve_setup() {
	load_theme_textdomain( 'proserve', PROSERVE_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
	add_theme_support( 'custom-logo', [
		'height'      => 60,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	] );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );

	// Thumbnail sizes
	add_image_size( 'proserve-featured',  1200, 630,  true );
	add_image_size( 'proserve-thumb',      640, 427,  true );
	add_image_size( 'proserve-square',     400, 400,  true );
	add_image_size( 'proserve-team',       300, 300,  true );

	// Navigation menus
	register_nav_menus( [
		'primary'  => __( 'Primary Navigation', 'proserve' ),
		'footer-1' => __( 'Footer Column 1',    'proserve' ),
		'footer-2' => __( 'Footer Column 2',    'proserve' ),
		'footer-3' => __( 'Footer Column 3',    'proserve' ),
	] );
}
add_action( 'after_setup_theme', 'proserve_setup' );

/* ─────────────────────────────────────────────
   2. ENQUEUE SCRIPTS & STYLES
───────────────────────────────────────────── */
function proserve_enqueue() {
	// Google Fonts
	wp_enqueue_style(
		'proserve-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap',
		[],
		null
	);

	// Main stylesheet
	wp_enqueue_style(
		'proserve-main',
		PROSERVE_URI . '/assets/css/main.css',
		[ 'proserve-fonts' ],
		PROSERVE_VERSION
	);

	// WP core style.css (theme header)
	wp_enqueue_style( 'proserve-style', get_stylesheet_uri(), [], PROSERVE_VERSION );

	// Main JS
	wp_enqueue_script(
		'proserve-main',
		PROSERVE_URI . '/assets/js/main.js',
		[],
		PROSERVE_VERSION,
		true
	);

	// Localise for AJAX
	wp_localize_script( 'proserve-main', 'ProServe', [
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'proserve_nonce' ),
	] );

	// Comment reply
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'proserve_enqueue' );

/* ─────────────────────────────────────────────
   3. CUSTOM POST TYPES
───────────────────────────────────────────── */
function proserve_register_post_types() {

	// Services CPT
	register_post_type( 'service', [
		'labels' => [
			'name'               => __( 'Services',      'proserve' ),
			'singular_name'      => __( 'Service',       'proserve' ),
			'add_new_item'       => __( 'Add New Service', 'proserve' ),
			'edit_item'          => __( 'Edit Service',  'proserve' ),
			'menu_name'          => __( 'Services',      'proserve' ),
		],
		'public'            => true,
		'show_in_rest'      => true,
		'menu_icon'         => 'dashicons-briefcase',
		'supports'          => [ 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ],
		'has_archive'       => true,
		'rewrite'           => [ 'slug' => 'services' ],
		'menu_position'     => 5,
	] );

	// Locations CPT
	register_post_type( 'location', [
		'labels' => [
			'name'          => __( 'Locations',     'proserve' ),
			'singular_name' => __( 'Location',      'proserve' ),
			'add_new_item'  => __( 'Add New Location', 'proserve' ),
			'edit_item'     => __( 'Edit Location', 'proserve' ),
			'menu_name'     => __( 'Locations',     'proserve' ),
		],
		'public'        => true,
		'show_in_rest'  => true,
		'menu_icon'     => 'dashicons-location-alt',
		'supports'      => [ 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ],
		'has_archive'   => true,
		'rewrite'       => [ 'slug' => 'locations' ],
		'menu_position' => 6,
	] );

	// Team Members CPT
	register_post_type( 'team_member', [
		'labels' => [
			'name'          => __( 'Team Members',       'proserve' ),
			'singular_name' => __( 'Team Member',        'proserve' ),
			'add_new_item'  => __( 'Add New Team Member','proserve' ),
			'menu_name'     => __( 'Team',               'proserve' ),
		],
		'public'        => true,
		'show_in_rest'  => true,
		'menu_icon'     => 'dashicons-groups',
		'supports'      => [ 'title', 'editor', 'thumbnail', 'page-attributes' ],
		'has_archive'   => false,
		'rewrite'       => [ 'slug' => 'team' ],
		'menu_position' => 7,
	] );

	// Testimonials CPT
	register_post_type( 'testimonial', [
		'labels' => [
			'name'          => __( 'Testimonials',       'proserve' ),
			'singular_name' => __( 'Testimonial',        'proserve' ),
			'add_new_item'  => __( 'Add New Testimonial','proserve' ),
			'menu_name'     => __( 'Testimonials',       'proserve' ),
		],
		'public'        => false,
		'show_ui'       => true,
		'show_in_rest'  => true,
		'menu_icon'     => 'dashicons-format-quote',
		'supports'      => [ 'title', 'editor', 'thumbnail' ],
		'menu_position' => 8,
	] );
}
add_action( 'init', 'proserve_register_post_types' );

/* ─────────────────────────────────────────────
   4. CUSTOM TAXONOMIES
───────────────────────────────────────────── */
function proserve_register_taxonomies() {

	// Service Category
	register_taxonomy( 'service_category', 'service', [
		'labels' => [
			'name'          => __( 'Service Categories', 'proserve' ),
			'singular_name' => __( 'Service Category',   'proserve' ),
		],
		'hierarchical' => true,
		'show_in_rest' => true,
		'rewrite'      => [ 'slug' => 'service-category' ],
	] );

	// Location Region
	register_taxonomy( 'location_region', 'location', [
		'labels' => [
			'name'          => __( 'Regions', 'proserve' ),
			'singular_name' => __( 'Region',  'proserve' ),
		],
		'hierarchical' => true,
		'show_in_rest' => true,
		'rewrite'      => [ 'slug' => 'region' ],
	] );
}
add_action( 'init', 'proserve_register_taxonomies' );

/* ─────────────────────────────────────────────
   5. CUSTOM META BOXES
───────────────────────────────────────────── */
function proserve_register_meta_boxes() {

	// Location fields
	add_meta_box( 'proserve_location_details', __( 'Location Details', 'proserve' ), 'proserve_location_meta_cb', 'location', 'normal', 'high' );

	// Team member fields
	add_meta_box( 'proserve_team_details', __( 'Team Member Details', 'proserve' ), 'proserve_team_meta_cb', 'team_member', 'normal', 'high' );

	// Testimonial fields
	add_meta_box( 'proserve_testimonial_details', __( 'Testimonial Details', 'proserve' ), 'proserve_testimonial_meta_cb', 'testimonial', 'normal', 'high' );

	// Service fields
	add_meta_box( 'proserve_service_details', __( 'Service Details', 'proserve' ), 'proserve_service_meta_cb', 'service', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'proserve_register_meta_boxes' );

function proserve_location_meta_cb( $post ) {
	wp_nonce_field( 'proserve_save_meta', 'proserve_meta_nonce' );
	$fields = [
		'address'   => 'Address',
		'city'      => 'City',
		'state'     => 'State',
		'zip'       => 'ZIP Code',
		'phone'     => 'Phone',
		'email'     => 'Email',
		'hours'     => 'Business Hours',
		'map_embed' => 'Google Maps Embed URL',
	];
	echo '<table class="form-table">';
	foreach ( $fields as $key => $label ) {
		$val = get_post_meta( $post->ID, '_proserve_' . $key, true );
		echo '<tr><th><label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th>';
		echo '<td><input type="text" id="' . esc_attr( $key ) . '" name="proserve_' . esc_attr( $key ) . '" value="' . esc_attr( $val ) . '" class="regular-text"></td></tr>';
	}
	echo '</table>';
}

function proserve_team_meta_cb( $post ) {
	wp_nonce_field( 'proserve_save_meta', 'proserve_meta_nonce' );
	$role    = get_post_meta( $post->ID, '_proserve_role',    true );
	$email   = get_post_meta( $post->ID, '_proserve_email',   true );
	$linkedin= get_post_meta( $post->ID, '_proserve_linkedin',true );
	$order   = get_post_meta( $post->ID, '_proserve_order',   true );
	echo '<table class="form-table">';
	echo '<tr><th>Job Title</th><td><input type="text" name="proserve_role" value="' . esc_attr( $role ) . '" class="regular-text"></td></tr>';
	echo '<tr><th>Email</th><td><input type="email" name="proserve_email" value="' . esc_attr( $email ) . '" class="regular-text"></td></tr>';
	echo '<tr><th>LinkedIn URL</th><td><input type="url" name="proserve_linkedin" value="' . esc_attr( $linkedin ) . '" class="regular-text"></td></tr>';
	echo '<tr><th>Display Order</th><td><input type="number" name="proserve_order" value="' . esc_attr( $order ) . '" class="small-text"></td></tr>';
	echo '</table>';
}

function proserve_testimonial_meta_cb( $post ) {
	wp_nonce_field( 'proserve_save_meta', 'proserve_meta_nonce' );
	$client   = get_post_meta( $post->ID, '_proserve_client',   true );
	$company  = get_post_meta( $post->ID, '_proserve_company',  true );
	$rating   = get_post_meta( $post->ID, '_proserve_rating',   true );
	echo '<table class="form-table">';
	echo '<tr><th>Client Name</th><td><input type="text" name="proserve_client" value="' . esc_attr( $client ) . '" class="regular-text"></td></tr>';
	echo '<tr><th>Company / Title</th><td><input type="text" name="proserve_company" value="' . esc_attr( $company ) . '" class="regular-text"></td></tr>';
	echo '<tr><th>Rating (1-5)</th><td><select name="proserve_rating">';
	for ( $i = 5; $i >= 1; $i-- ) {
		echo '<option value="' . $i . '"' . selected( $rating, $i, false ) . '>' . $i . ' Stars</option>';
	}
	echo '</select></td></tr>';
	echo '</table>';
}

function proserve_service_meta_cb( $post ) {
	wp_nonce_field( 'proserve_save_meta', 'proserve_meta_nonce' );
	$tagline = get_post_meta( $post->ID, '_proserve_tagline', true );
	$tags    = get_post_meta( $post->ID, '_proserve_tags',    true );
	$icon    = get_post_meta( $post->ID, '_proserve_icon',    true );
	echo '<table class="form-table">';
	echo '<tr><th>Short Tagline</th><td><input type="text" name="proserve_tagline" value="' . esc_attr( $tagline ) . '" class="regular-text"></td></tr>';
	echo '<tr><th>Feature Tags (comma-separated)</th><td><input type="text" name="proserve_tags" value="' . esc_attr( $tags ) . '" class="regular-text"><p class="description">e.g. Market Analysis, Growth Planning, Strategy</p></td></tr>';
	echo '<tr><th>SVG Icon (optional)</th><td><textarea name="proserve_icon" rows="4" class="large-text">' . esc_textarea( $icon ) . '</textarea></td></tr>';
	echo '</table>';
}

// Save meta
function proserve_save_meta( $post_id ) {
	if ( ! isset( $_POST['proserve_meta_nonce'] ) || ! wp_verify_nonce( $_POST['proserve_meta_nonce'], 'proserve_save_meta' ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;

	$text_fields = [ 'address','city','state','zip','phone','email','hours','map_embed','role','email','linkedin','order','client','company','tagline','tags','icon','rating' ];
	foreach ( $text_fields as $field ) {
		if ( isset( $_POST[ 'proserve_' . $field ] ) ) {
			update_post_meta( $post_id, '_proserve_' . $field, sanitize_textarea_field( $_POST[ 'proserve_' . $field ] ) );
		}
	}
}
add_action( 'save_post', 'proserve_save_meta' );

/* ─────────────────────────────────────────────
   6. WIDGET AREAS
───────────────────────────────────────────── */
function proserve_widgets_init() {
	register_sidebar( [
		'name'          => __( 'Blog Sidebar', 'proserve' ),
		'id'            => 'blog-sidebar',
		'description'   => __( 'Widgets appear in the blog sidebar.', 'proserve' ),
		'before_widget' => '<div class="sidebar-widget">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3>',
		'after_title'   => '</h3>',
	] );
	register_sidebar( [
		'name'          => __( 'Footer Widget Area', 'proserve' ),
		'id'            => 'footer-widgets',
		'before_widget' => '<div class="footer-widget">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4>',
		'after_title'   => '</h4>',
	] );
}
add_action( 'widgets_init', 'proserve_widgets_init' );

/* ─────────────────────────────────────────────
   7. CUSTOMIZER OPTIONS
───────────────────────────────────────────── */
function proserve_customizer( $wp_customize ) {

	// ── Section: Theme Colors ──
	$wp_customize->add_section( 'proserve_colors', [
		'title'    => __( 'Theme Colors', 'proserve' ),
		'priority' => 30,
	] );
	$color_settings = [
		'primary_color' => [ 'label' => 'Primary Color (Navy)',  'default' => '#0B1F3A' ],
		'accent_color'  => [ 'label' => 'Accent Color (Gold)',   'default' => '#D4960A' ],
		'cobalt_color'  => [ 'label' => 'Link/Icon Color (Cobalt)', 'default' => '#1B5FBF' ],
	];
	foreach ( $color_settings as $key => $data ) {
		$wp_customize->add_setting( $key, [ 'default' => $data['default'], 'sanitize_callback' => 'sanitize_hex_color', 'transport' => 'refresh' ] );
		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $key, [
			'label'   => __( $data['label'], 'proserve' ),
			'section' => 'proserve_colors',
		] ) );
	}

	// ── Section: Header ──
	$wp_customize->add_section( 'proserve_header', [
		'title'    => __( 'Header Settings', 'proserve' ),
		'priority' => 35,
	] );
	$wp_customize->add_setting( 'header_cta_text', [ 'default' => 'Get a Quote', 'sanitize_callback' => 'sanitize_text_field' ] );
	$wp_customize->add_control( 'header_cta_text', [ 'label' => 'CTA Button Text', 'section' => 'proserve_header', 'type' => 'text' ] );
	$wp_customize->add_setting( 'header_cta_url', [ 'default' => '/contact', 'sanitize_callback' => 'esc_url_raw' ] );
	$wp_customize->add_control( 'header_cta_url', [ 'label' => 'CTA Button URL', 'section' => 'proserve_header', 'type' => 'url' ] );

	// ── Section: Hero (Home) ──
	$wp_customize->add_section( 'proserve_hero', [
		'title'    => __( 'Homepage Hero', 'proserve' ),
		'priority' => 40,
	] );
	$hero_fields = [
		'hero_badge'       => [ 'Badge Text',        'Trusted By 500+ Businesses', 'text' ],
		'hero_title'       => [ 'Headline',           'Professional Services That Drive Results', 'textarea' ],
		'hero_subtitle'    => [ 'Subheadline',        'From strategy to execution — we help businesses across every industry grow with confidence.', 'textarea' ],
		'hero_btn1_text'   => [ 'Button 1 Text',      'Get a Free Quote', 'text' ],
		'hero_btn1_url'    => [ 'Button 1 URL',       '/contact', 'url' ],
		'hero_btn2_text'   => [ 'Button 2 Text',      'Explore Services', 'text' ],
		'hero_btn2_url'    => [ 'Button 2 URL',       '/services', 'url' ],
		'hero_stat1_num'   => [ 'Stat 1 Number',      '500+', 'text' ],
		'hero_stat1_label' => [ 'Stat 1 Label',       'Happy Clients', 'text' ],
		'hero_stat2_num'   => [ 'Stat 2 Number',      '15+', 'text' ],
		'hero_stat2_label' => [ 'Stat 2 Label',       'Years Experience', 'text' ],
		'hero_stat3_num'   => [ 'Stat 3 Number',      '98%', 'text' ],
		'hero_stat3_label' => [ 'Stat 3 Label',       'Client Retention', 'text' ],
		'hero_stat4_num'   => [ 'Stat 4 Number',      '12', 'text' ],
		'hero_stat4_label' => [ 'Stat 4 Label',       'Locations Served', 'text' ],
	];
	foreach ( $hero_fields as $key => $data ) {
		$wp_customize->add_setting( $key, [ 'default' => $data[1], 'sanitize_callback' => 'sanitize_textarea_field' ] );
		$wp_customize->add_control( $key, [ 'label' => __( $data[0], 'proserve' ), 'section' => 'proserve_hero', 'type' => $data[2] ] );
	}

	// ── Section: Footer ──
	$wp_customize->add_section( 'proserve_footer', [
		'title'    => __( 'Footer Settings', 'proserve' ),
		'priority' => 80,
	] );
	$footer_fields = [
		'footer_description' => [ 'textarea', 'Footer Description', 'Professional services firm helping businesses grow through strategy, technology, and operational excellence.' ],
		'footer_copyright'   => [ 'text',     'Copyright Text',     '© 2025 ProServe. All rights reserved.' ],
		'footer_col1_title'  => [ 'text',     'Column 1 Title',     'Company' ],
		'footer_col2_title'  => [ 'text',     'Column 2 Title',     'Services' ],
		'footer_col3_title'  => [ 'text',     'Column 3 Title',     'Contact' ],
	];
	foreach ( $footer_fields as $key => $data ) {
		$wp_customize->add_setting( $key, [ 'default' => $data[2], 'sanitize_callback' => 'sanitize_textarea_field' ] );
		$wp_customize->add_control( $key, [ 'label' => __( $data[1], 'proserve' ), 'section' => 'proserve_footer', 'type' => $data[0] ] );
	}

	// ── Section: Contact Info ──
	$wp_customize->add_section( 'proserve_contact_info', [
		'title'    => __( 'Contact Information', 'proserve' ),
		'priority' => 50,
	] );
	$contact_fields = [
		'contact_phone'   => 'Phone Number',
		'contact_email'   => 'Email Address',
		'contact_address' => 'Street Address',
		'contact_city'    => 'City, State ZIP',
		'contact_hours'   => 'Business Hours',
		'contact_map'     => 'Google Maps Embed URL',
	];
	foreach ( $contact_fields as $key => $label ) {
		$wp_customize->add_setting( $key, [ 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ] );
		$wp_customize->add_control( $key, [ 'label' => __( $label, 'proserve' ), 'section' => 'proserve_contact_info', 'type' => 'text' ] );
	}
}
add_action( 'customize_register', 'proserve_customizer' );

// Output custom color CSS variables
function proserve_custom_colors_css() {
	$navy   = get_theme_mod( 'primary_color', '#0B1F3A' );
	$gold   = get_theme_mod( 'accent_color',  '#D4960A' );
	$cobalt = get_theme_mod( 'cobalt_color',  '#1B5FBF' );
	if ( $navy !== '#0B1F3A' || $gold !== '#D4960A' || $cobalt !== '#1B5FBF' ) {
		echo '<style>:root{--navy:' . esc_attr($navy) . ';--gold:' . esc_attr($gold) . ';--cobalt:' . esc_attr($cobalt) . ';}</style>';
	}
}
add_action( 'wp_head', 'proserve_custom_colors_css' );

/* ─────────────────────────────────────────────
   8. HELPER FUNCTIONS
───────────────────────────────────────────── */

/**
 * Returns the site branding (logo or text).
 */
function proserve_logo( $context = 'header' ) {
	if ( has_custom_logo() ) {
		return get_custom_logo();
	}
	$name  = get_bloginfo( 'name' );
	$first = substr( $name, 0, 1 );
	$rest  = substr( $name, 1 );
	return '<a href="' . esc_url( home_url('/') ) . '" class="site-title"><span>' . esc_html( $first ) . '</span>' . esc_html( $rest ) . '</a>';
}

/**
 * Outputs a simple breadcrumb trail (without a plugin).
 */
function proserve_breadcrumbs() {
	if ( is_front_page() ) return;
	echo '<nav class="breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'proserve' ) . '">';
	echo '<a href="' . esc_url( home_url('/') ) . '">' . __( 'Home', 'proserve' ) . '</a>';
	echo '<span class="sep">›</span>';
	if ( is_singular('post') ) {
		$cats = get_the_category();
		if ( $cats ) {
			echo '<a href="' . esc_url( get_category_link( $cats[0]->term_id ) ) . '">' . esc_html( $cats[0]->name ) . '</a><span class="sep">›</span>';
		}
		echo '<span class="current">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_singular('service') ) {
		echo '<a href="' . esc_url( get_post_type_archive_link('service') ) . '">' . __('Services','proserve') . '</a><span class="sep">›</span>';
		echo '<span class="current">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_singular('location') ) {
		echo '<a href="' . esc_url( get_post_type_archive_link('location') ) . '">' . __('Locations','proserve') . '</a><span class="sep">›</span>';
		echo '<span class="current">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_page() ) {
		$ancestors = get_post_ancestors( get_the_ID() );
		if ( $ancestors ) {
			foreach ( array_reverse( $ancestors ) as $anc ) {
				echo '<a href="' . esc_url( get_permalink($anc) ) . '">' . esc_html( get_the_title($anc) ) . '</a><span class="sep">›</span>';
			}
		}
		echo '<span class="current">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_category() ) {
		echo '<span class="current">' . esc_html( single_cat_title('',false) ) . '</span>';
	} elseif ( is_tag() ) {
		echo '<span class="current">Tag: ' . esc_html( single_tag_title('',false) ) . '</span>';
	} elseif ( is_search() ) {
		echo '<span class="current">' . sprintf( __( 'Search results for: %s', 'proserve' ), get_search_query() ) . '</span>';
	} elseif ( is_archive() ) {
		echo '<span class="current">' . esc_html( get_the_archive_title() ) . '</span>';
	}
	echo '</nav>';
}

/**
 * Star rating HTML.
 */
function proserve_stars( $rating = 5 ) {
	$html = '<div class="stars" aria-label="' . esc_attr( $rating ) . ' out of 5 stars">';
	for ( $i = 1; $i <= 5; $i++ ) {
		$html .= $i <= $rating ? '★' : '☆';
	}
	$html .= '</div>';
	return $html;
}

/**
 * Outputs the page hero banner.
 */
function proserve_page_hero( $title = '', $subtitle = '' ) {
	$title    = $title    ?: get_the_title();
	$subtitle = $subtitle ?: get_the_excerpt();
	?>
	<div class="page-hero">
		<div class="container">
			<?php proserve_breadcrumbs(); ?>
			<h1><?php echo esc_html( $title ); ?></h1>
			<?php if ( $subtitle ) : ?>
				<p><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/**
 * CTA section.
 */
function proserve_cta_section( $heading = '', $text = '', $btn_text = 'Get in Touch', $btn_url = '' ) {
	$btn_url = $btn_url ?: get_permalink( get_page_by_path('contact') );
	?>
	<section class="cta-section">
		<div class="container">
			<h2><?php echo esc_html( $heading ); ?></h2>
			<?php if ($text) : ?><p><?php echo esc_html($text); ?></p><?php endif; ?>
			<a href="<?php echo esc_url($btn_url); ?>" class="btn-primary"><?php echo esc_html($btn_text); ?></a>
		</div>
	</section>
	<?php
}

/**
 * Get location meta convenience wrapper.
 */
function proserve_location_meta( $post_id, $field ) {
	return get_post_meta( $post_id, '_proserve_' . $field, true );
}

/* ─────────────────────────────────────────────
   9. TITLE TAG FALLBACK
───────────────────────────────────────────── */
function proserve_wp_title( $title ) {
	return $title . ' | ' . get_bloginfo('name');
}
add_filter( 'pre_get_document_title', '__return_false' );

/* ─────────────────────────────────────────────
   10. EXCERPT LENGTH
───────────────────────────────────────────── */
function proserve_excerpt_length( $length ) { return 25; }
add_filter( 'excerpt_length', 'proserve_excerpt_length' );

function proserve_excerpt_more( $more ) { return '...'; }
add_filter( 'excerpt_more', 'proserve_excerpt_more' );

/* ─────────────────────────────────────────────
   11. FLUSH REWRITE ON ACTIVATE
───────────────────────────────────────────── */
function proserve_activate() {
	proserve_register_post_types();
	proserve_register_taxonomies();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'proserve_activate' );
add_action( 'after_switch_theme', function() { flush_rewrite_rules(); } );
