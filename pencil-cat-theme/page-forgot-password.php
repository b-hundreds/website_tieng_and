<?php
/**
 * Template Name: Custom Forgot Password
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
		<div class="auth-avatar">😿</div>
		<h1 class="auth-title">Forgot Password? 🐾</h1>
		<p class="auth-subtitle">Don't worry, even smart cats lose their keys sometimes! Enter your email to recover.</p>

		<form id="wp-forgot-form" method="post">
			<?php wp_nonce_field( 'pencil_cat_nonce', 'forgot_nonce' ); ?>

			<div class="form-group">
				<label for="forgot-email">Email Address ✉️</label>
				<input type="email" id="forgot-email" name="email" class="sketch-input" placeholder="neko@ieltscat.com" required>
			</div>

			<button type="submit" class="sketch-btn warning auth-btn wiggle-hover" style="margin-top: 15px;">
				Send Reset Link 🐾
			</button>
		</form>

		<div class="auth-footer">
			Remembered? <a href="<?php echo esc_url( home_url( '/login' ) ); ?>">Back to Login 🔐</a>
		</div>
	</div>
</div>

<?php get_footer(); ?>
