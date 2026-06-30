<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" role="banner">

	<!-- Logo / Site Title -->
	<div class="site-branding">
		<?php echo proserve_logo(); ?>
	</div>

	<!-- Primary Navigation -->
	<nav class="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'proserve' ); ?>">
		<?php
		wp_nav_menu( [
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 'primary-menu',
			'fallback_cb'    => 'proserve_fallback_menu',
		] );
		?>

		<!-- CTA Button -->
		<a href="<?php echo esc_url( get_theme_mod( 'header_cta_url', '/contact' ) ); ?>" class="btn-primary" style="padding:8px 20px;font-size:13px;border-radius:6px;">
			<?php echo esc_html( get_theme_mod( 'header_cta_text', __( 'Get a Quote', 'proserve' ) ) ); ?>
		</a>
	</nav>

	<!-- Hamburger Toggle -->
	<button class="menu-toggle" aria-controls="mobile-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle Menu', 'proserve' ); ?>">
		<span></span><span></span><span></span>
	</button>
</header>

<!-- Mobile Menu -->
<div class="mobile-menu-overlay" id="mobile-menu" role="navigation" aria-label="<?php esc_attr_e( 'Mobile Navigation', 'proserve' ); ?>">
	<?php
	wp_nav_menu( [
		'theme_location' => 'primary',
		'container'      => false,
		'menu_class'     => 'mobile-menu-list',
		'fallback_cb'    => 'proserve_fallback_menu',
	] );
	?>
</div>

<div class="page-body">
<?php
/**
 * Fallback menu when no menu is assigned.
 */
function proserve_fallback_menu() {
	echo '<ul>';
	echo '<li><a href="' . esc_url( home_url('/') ) . '">' . __('Home','proserve') . '</a></li>';
	$pages = get_pages();
	foreach ( $pages as $page ) {
		echo '<li><a href="' . esc_url( get_permalink($page->ID) ) . '">' . esc_html($page->post_title) . '</a></li>';
	}
	echo '</ul>';
}
