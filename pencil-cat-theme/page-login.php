<?php
/**
 * Template Name: Custom Login
 * @package Pencil_Cat_LMS
 */

// Redirect if already logged in
if ( is_user_logged_in() ) {
	wp_redirect( home_url( '/dashboard' ) );
	exit;
}

get_header();
?>

<div class="auth-page">
	<div class="auth-card">
		<div class="auth-avatar">🐱</div>
		<h1 class="auth-title">Welcome Back! 🐾</h1>
		<p class="auth-subtitle">Sign in to continue your IELTS journey</p>

		<?php if ( isset( $_GET['login'] ) && $_GET['login'] === 'failed' ) : ?>
			<div style="background:#fff5f5; border:2px solid #e74c3c; border-radius:8px; padding:10px; margin-bottom:15px; text-align:center; font-family:var(--font-hand); font-size:1.1rem;">
				😿 Invalid email or password. Try again!
			</div>
		<?php endif; ?>

		<?php if ( isset( $_GET['logged_out'] ) ) : ?>
			<div style="background:#f0fff5; border:2px solid #27ae60; border-radius:8px; padding:10px; margin-bottom:15px; text-align:center; font-family:var(--font-hand); font-size:1.1rem;">
				👋 You have been logged out successfully!
			</div>
		<?php endif; ?>

		<form id="wp-login-form" method="post">
			<?php wp_nonce_field( 'pencil_cat_nonce', 'login_nonce' ); ?>

			<div class="form-group">
				<label for="login-email">Email Address ✉️</label>
				<input type="email" id="login-email" name="email" class="sketch-input" placeholder="neko@ieltscat.com" required>
			</div>

			<div class="form-group">
				<label for="login-password">Password 🔑</label>
				<input type="password" id="login-password" name="password" class="sketch-input" placeholder="Your secret meow-word" required>
			</div>

			<div class="auth-options-row">
				<label>
					<input type="checkbox" name="remember" value="1" checked>
					Remember Me 🐾
				</label>
				<a href="<?php echo esc_url( home_url( '/forgot-password' ) ); ?>">Forgot Password?</a>
			</div>

			<button type="submit" class="sketch-btn success auth-btn wiggle-hover">
				Sign In 🐾
			</button>
		</form>

		<div class="auth-footer">
			Don't have an account? <a href="<?php echo esc_url( home_url( '/register' ) ); ?>">Register Now 📝</a>
		</div>
	</div>
</div>

<?php get_footer(); ?>
