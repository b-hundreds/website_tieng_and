<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="sketch-header">
	<div class="header-container">
		<div class="logo">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="logo-text">Pencil Cat IELTS 🐾</span>
				<div class="logo-sub"><?php bloginfo( 'description' ); ?></div>
			</a>
		</div>

		<nav class="sketch-nav">
			<?php
			if ( has_nav_menu( 'primary-menu' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'primary-menu',
					'container'      => false,
					'menu_class'     => 'nav-list',
				) );
			} else {
				// Fallback navigation with auth-aware links
				echo '<ul>';
				echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">Home 🏠</a></li>';
				echo '<li><a href="' . esc_url( get_post_type_archive_link( 'course' ) ) . '">Courses 📚</a></li>';
				if ( is_user_logged_in() ) {
					echo '<li><a href="' . esc_url( home_url( '/dashboard' ) ) . '">Dashboard 📊</a></li>';
					echo '<li><a href="' . esc_url( home_url( '/profile' ) ) . '">Profile 👤</a></li>';
					echo '<li><a href="' . esc_url( wp_logout_url( home_url() ) ) . '">Logout 🚪</a></li>';
				} else {
					echo '<li><a href="' . esc_url( home_url( '/login' ) ) . '">Login 🔐</a></li>';
					echo '<li><a href="' . esc_url( home_url( '/register' ) ) . '">Register 📝</a></li>';
				}
				echo '</ul>';
			}
			?>
		</nav>
	</div>
</header>

<div class="container">
