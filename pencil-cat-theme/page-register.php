<?php
/**
 * Template Name: Custom Register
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
	<div class="auth-card auth-card-wide">
		<div class="auth-avatar">📝</div>
		<h1 class="auth-title">Join the IELTS Cat Club! 🐾</h1>
		<p class="auth-subtitle">Create your account to start earning Tuna points</p>

		<form id="wp-register-form" method="post">
			<?php wp_nonce_field( 'pencil_cat_nonce', 'register_nonce' ); ?>

			<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;" class="register-grid-fields">
				<div class="form-group">
					<label for="reg-name">Full Name 👤</label>
					<input type="text" id="reg-name" name="name" class="sketch-input" placeholder="e.g. Kitty Neko" required>
				</div>

				<div class="form-group">
					<label for="reg-email">Email Address ✉️</label>
					<input type="email" id="reg-email" name="email" class="sketch-input" placeholder="e.g. kitty@ieltscat.com" required>
				</div>
			</div>

			<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;" class="register-grid-fields">
				<div class="form-group">
					<label for="reg-password">Password 🔑</label>
					<input type="password" id="reg-password" name="password" class="sketch-input" placeholder="At least 8 characters" required>
				</div>

				<div class="form-group">
					<label for="reg-confirm-password">Confirm Password 🔒</label>
					<input type="password" id="reg-confirm-password" name="confirm_password" class="sketch-input" placeholder="Repeat password" required>
				</div>
			</div>

			<div class="form-group">
				<label for="reg-phone">Phone Number 📞</label>
				<input type="tel" id="reg-phone" name="phone" class="sketch-input" placeholder="e.g. +84 987 654 321">
			</div>

			<!-- Membership Tier Selection -->
			<div class="form-group">
				<label>Choose Academic Membership Rank 👑</label>
				<div class="tier-selector">
					<!-- Free Kitten Card -->
					<div class="tier-card selected" data-tier="free">
						<div class="tier-icon">🐾</div>
						<div class="tier-name">Free Kitten</div>
						<div class="tier-price">Free Forever</div>
						<input type="radio" name="tier" value="free" checked>
					</div>

					<!-- Pro Tiger Card -->
					<div class="tier-card" data-tier="pro">
						<div class="tier-icon">⚡</div>
						<div class="tier-name">Pro Tiger</div>
						<div class="tier-price">Advanced Study</div>
						<input type="radio" name="tier" value="pro">
					</div>

					<!-- VIP Lion Card -->
					<div class="tier-card" data-tier="vip">
						<div class="tier-icon">👑</div>
						<div class="tier-name">VIP Lion</div>
						<div class="tier-price">1-1 Coaching</div>
						<input type="radio" name="tier" value="vip">
					</div>
				</div>
			</div>

			<button type="submit" class="sketch-btn success auth-btn wiggle-hover" style="margin-top:25px;">
				Create Account & Study 🐾
			</button>
		</form>

		<div class="auth-divider">
			<span>or sign up with</span>
		</div>

		<div class="social-login-grid">
			<button class="social-btn google" id="btn-google-reg">
				<svg viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
				Google
			</button>
			<button class="social-btn facebook" id="btn-facebook-reg">
				<svg viewBox="0 0 24 24"><path fill="#4267B2" d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
				Facebook
			</button>
		</div>

		<!-- Toast -->
		<div class="auth-toast" id="auth-toast">
			<span id="toast-icon">✅</span>
			<span id="toast-message">Action completed!</span>
		</div>

		<div class="auth-footer">
			Already have an account? <a href="<?php echo esc_url( home_url( '/login' ) ); ?>">Sign In Now 🔐</a>
		</div>
	</div>
</div>

<style>
@media(max-width: 600px) {
	.register-grid-fields {
		grid-template-columns: 1fr !important;
		gap: 0 !important;
	}
}
</style>

<?php get_footer(); ?>
