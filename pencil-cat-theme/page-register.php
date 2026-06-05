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
