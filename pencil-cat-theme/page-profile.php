<?php
/**
 * Template Name: Student Profile
 * @package Pencil_Cat_LMS
 */

if ( ! is_user_logged_in() ) {
	wp_redirect( wp_login_url( get_permalink() ) );
	exit;
}

get_header();

$user_id = get_current_user_id();
$user    = wp_get_current_user();
$tier    = pencil_cat_get_user_tier( $user_id );

// Fetch meta values
$phone  = get_user_meta( $user_id, '_phone_number', true );
$target = get_user_meta( $user_id, '_ielts_target', true );
$points = intval( get_user_meta( $user_id, 'ielts_points', true ) );

// Fetch Completed Lessons
$completed_lessons = get_user_meta( $user_id, '_ielts_completed_lessons', true );
if ( ! is_array( $completed_lessons ) ) {
	$completed_lessons = array();
}
?>

<div style="border-bottom:3px solid var(--charcoal); padding-bottom:15px; margin-bottom:30px; margin-top:20px;">
	<h1 style="font-size: 2.8rem; margin:0;">Account Settings 👤</h1>
	<p style="font-size:1.1rem; color:var(--pencil-gray); margin: 5px 0 0 0;">Customize your study card and manage your rank</p>
</div>

<div class="profile-grid">
	
	<!-- LEFT COLUMN: Profile info & stats -->
	<aside>
		<div class="sketch-card" style="background:#ffffff; text-align:center; margin-bottom:30px;">
			<div class="profile-photo-wrapper">
				<img src="<?php echo get_template_directory_uri(); ?>/assets/images/cat_studying.png" alt="Avatar">
				<div class="profile-photo-overlay">Smile 🐾</div>
			</div>
			
			<h2 style="font-size: 1.6rem; margin-bottom: 5px;"><?php echo esc_html($user->display_name); ?> 🐾</h2>
			<p style="font-size:0.90rem; color:var(--pencil-gray); margin-bottom:15px;"><?php echo esc_html($user->user_email); ?></p>
			
			<div style="margin-bottom:15px;">
				<span class="paw-badge" style="background-color: <?php echo $tier=='vip' ? 'var(--yellow-pencil)' : ($tier=='pro'?'var(--pink-pencil)':'var(--blue-pencil)'); ?>; font-size:0.95rem; padding: 4px 12px;">
					Rank: <?php echo esc_html(strtoupper($tier)); ?>
				</span>
			</div>
			
			<div style="border-top:2px dashed var(--charcoal); padding-top:15px; display:flex; justify-content:space-around;">
				<div>
					<span style="font-size: 1.5rem; display:block; font-weight:bold; font-family:var(--font-hand);"><?php echo count($completed_lessons); ?></span>
					<span style="font-size:0.8rem; color:var(--pencil-gray);">Lessons Done</span>
				</div>
				<div style="border-left:1px dashed var(--charcoal); height:40px;"></div>
				<div>
					<span style="font-size: 1.5rem; display:block; font-weight:bold; font-family:var(--font-hand);"><?php echo esc_html($points); ?></span>
					<span style="font-size:0.8rem; color:var(--pencil-gray);">Tuna Points</span>
				</div>
			</div>
		</div>

		<!-- Membership Status Widget -->
		<div class="subscription-card">
			<div class="plan-name">Current Rank 🐱</div>
			<div class="plan-price"><?php echo esc_html(strtoupper($tier)); ?></div>
			<div class="plan-period">Level: <?php echo $tier === 'vip' ? 'VIP Lion 👑' : ($tier === 'pro' ? 'Pro Tiger ⚡' : 'Free Kitten 🐾'); ?></div>
			<ul class="plan-features">
				<li>🐾 Access to <?php echo $tier === 'free' ? 'basic' : 'all'; ?> study modules</li>
				<li>🐾 Gamification & badges dashboard</li>
				<li>🐾 <?php echo $tier === 'vip' ? 'Direct 1-1 coaching with Zoom scheduler' : ($tier === 'pro' ? 'Access to practice quiz vault' : 'Static outline only'); ?></li>
			</ul>
		</div>
	</aside>

	<!-- RIGHT COLUMN: Edit Forms & Tabs -->
	<main class="notebook-page">
		<!-- Tabs Navigation -->
		<div class="profile-tabs">
			<button class="profile-tab active" data-target="tab-edit-profile">Profile Info 📝</button>
			<button class="profile-tab" data-target="tab-membership">Rank Settings 👑</button>
			<button class="profile-tab" data-target="tab-security">Security & Key 🔑</button>
			<button class="profile-tab" data-target="tab-sessions">Sessions 🖥️</button>
		</div>

		<!-- TAB 1: EDIT PROFILE -->
		<div id="tab-edit-profile" class="tab-content active">
			<form id="wp-profile-form" method="post">
				<?php wp_nonce_field( 'pencil_cat_nonce', 'profile_nonce' ); ?>
				
				<div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;" class="profile-fields-row">
					<div class="form-group">
						<label for="prof-name">Display Name 👤</label>
						<input type="text" id="prof-name" name="name" class="sketch-input" value="<?php echo esc_attr($user->display_name); ?>" required>
					</div>

					<div class="form-group">
						<label for="prof-email">Email Address ✉️</label>
						<input type="email" id="prof-email" name="email" class="sketch-input" value="<?php echo esc_attr($user->user_email); ?>" required>
					</div>
				</div>

				<div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;" class="profile-fields-row">
					<div class="form-group">
						<label for="prof-phone">Phone Number 📞</label>
						<input type="tel" id="prof-phone" name="phone" class="sketch-input" value="<?php echo esc_attr($phone); ?>">
					</div>

					<div class="form-group">
						<label for="prof-target">IELTS Target Band 🎯</label>
						<select id="prof-target" name="ielts_target" class="sketch-input" style="width:100%;">
							<option value="5.0" <?php selected($target, '5.0'); ?>>5.0 Band</option>
							<option value="5.5" <?php selected($target, '5.5'); ?>>5.5 Band</option>
							<option value="6.0" <?php selected($target, '6.0'); ?>>6.0 Band</option>
							<option value="6.5" <?php selected($target, '6.5'); ?>>6.5 Band 🚀</option>
							<option value="7.0" <?php selected($target, '7.0'); ?>>7.0 Band 🎓</option>
							<option value="7.5" <?php selected($target, '7.5'); ?>>7.5 Band 🔥</option>
							<option value="8.0" <?php selected($target, '8.0'); ?>>8.0 Band 🏆</option>
							<option value="8.5" <?php selected($target, '8.5'); ?>>8.5 Band 🦁</option>
							<option value="9.0" <?php selected($target, '9.0'); ?>>9.0 Band 👑</option>
						</select>
					</div>
				</div>

				<div class="form-group">
					<label for="prof-bio">Short Bio 🐾</label>
					<textarea id="prof-bio" name="bio" class="sketch-input" rows="4" placeholder="Tell us about your IELTS goals..."><?php echo esc_textarea($user->description); ?></textarea>
				</div>

				<button type="submit" class="sketch-btn success wiggle-hover" style="font-size:1.1rem; padding: 10px 24px; margin-top:10px;">
					Save Changes 🐾
				</button>
			</form>
		</div>

		<!-- TAB 2: MEMBERSHIP UPGRADE -->
		<div id="tab-membership" class="tab-content">
			<h3 style="font-size:1.6rem; margin-bottom:15px; font-family:var(--font-hand);">Switch Academic Rank 🚀</h3>
			<p style="font-size:0.95rem; color:var(--pencil-gray); margin-bottom:25px;">Upgrading your rank immediately unlocks protected lessons and VIP scheduling privileges.</p>
			
			<div style="display:flex; flex-direction:column; gap:20px;">
				<!-- Free Kitten Row -->
				<div style="display:flex; justify-content:space-between; align-items:center; border:2px solid var(--charcoal); padding:15px; border-radius:10px; background:<?php echo $tier == 'free' ? 'var(--blue-pencil)' : '#ffffff'; ?>;">
					<div>
						<h4 style="font-size:1.25rem; margin-bottom:4px;">🐾 Free Kitten</h4>
						<p style="font-size:0.85rem; color:var(--pencil-gray); margin:0;">Access basic modules and outline.</p>
					</div>
					<div>
						<?php if ( $tier == 'free' ) : ?>
							<span class="paw-badge" style="background:var(--charcoal); color:#fff;">Active Plan</span>
						<?php else : ?>
							<button class="sketch-btn secondary upgrade-tier-btn" data-tier="free" style="padding: 6px 15px; font-size:0.9rem;">Select Free</button>
						<?php endif; ?>
					</div>
				</div>

				<!-- Pro Tiger Row -->
				<div style="display:flex; justify-content:space-between; align-items:center; border:2px solid var(--charcoal); padding:15px; border-radius:10px; background:<?php echo $tier == 'pro' ? 'var(--pink-pencil)' : '#ffffff'; ?>;">
					<div>
						<h4 style="font-size:1.25rem; margin-bottom:4px;">⚡ Pro Tiger</h4>
						<p style="font-size:0.85rem; color:var(--pencil-gray); margin:0;">Access intermediate lessons, progress tracking, and full catalog.</p>
					</div>
					<div>
						<?php if ( $tier == 'pro' ) : ?>
							<span class="paw-badge" style="background:var(--charcoal); color:#fff;">Active Plan</span>
						<?php else : ?>
							<button class="sketch-btn secondary upgrade-tier-btn" data-tier="pro" style="padding: 6px 15px; font-size:0.9rem;">Select Pro</button>
						<?php endif; ?>
					</div>
				</div>

				<!-- VIP Lion Row -->
				<div style="display:flex; justify-content:space-between; align-items:center; border:2px solid var(--charcoal); padding:15px; border-radius:10px; background:<?php echo $tier == 'vip' ? 'var(--yellow-pencil)' : '#ffffff'; ?>;">
					<div>
						<h4 style="font-size:1.25rem; margin-bottom:4px;">👑 VIP Lion</h4>
						<p style="font-size:0.85rem; color:var(--pencil-gray); margin:0;">Unlock all videos, content dripping override, private forum, and 1-1 coaching sessions.</p>
					</div>
					<div>
						<?php if ( $tier == 'vip' ) : ?>
							<span class="paw-badge" style="background:var(--charcoal); color:#fff;">Active Plan</span>
						<?php else : ?>
							<button class="sketch-btn secondary upgrade-tier-btn" data-tier="vip" style="padding: 6px 15px; font-size:0.9rem;">Select VIP</button>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>

		<!-- TAB 3: SECURITY & DANGER ZONE -->
		<div id="tab-security" class="tab-content">
			<form id="wp-change-password-form" method="post" style="margin-bottom:40px;">
				<?php wp_nonce_field( 'pencil_cat_nonce', 'security_nonce' ); ?>
				
				<h3 style="font-size:1.6rem; margin-bottom:15px; font-family:var(--font-hand); border-bottom:1px dashed #ccc; padding-bottom:5px;">Change Password 🔑</h3>
				
				<div class="form-group">
					<label for="sec-current">Current Password 🔒</label>
					<input type="password" id="sec-current" name="current_password" class="sketch-input" placeholder="Your current password" required>
				</div>

				<div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;" class="profile-fields-row">
					<div class="form-group">
						<label for="sec-new">New Password 🔑</label>
						<input type="password" id="sec-new" name="new_password" class="sketch-input" placeholder="At least 8 characters" required>
					</div>
					<div class="form-group">
						<label for="sec-confirm">Confirm New Password 🔒</label>
						<input type="password" id="sec-confirm" name="confirm_password" class="sketch-input" placeholder="Repeat new password" required>
					</div>
				</div>

				<button type="submit" class="sketch-btn warning wiggle-hover" style="font-size:1.1rem; padding: 10px 24px; margin-top:10px;">
					Change Password 🐾
				</button>
			</form>

			<!-- Danger Zone -->
			<div class="danger-zone">
				<h3>Danger Zone ⚠️</h3>
				<p style="font-size:0.9rem; color:var(--pencil-gray); margin-bottom:15px;">Once you delete your account, there is no going back. All study progress, points, and certificates will be destroyed.</p>
				<button id="wp-delete-account-btn" class="sketch-btn" style="background:#e74c3c; border-color:var(--charcoal); color:#fff; font-size:1rem; padding:8px 20px;">
					Delete Account Permanently ⚠️
				</button>
			</div>
		</div>

		<!-- TAB 4: ACTIVE SESSIONS -->
		<div id="tab-sessions" class="tab-content">
			<h3 style="font-size:1.6rem; margin-bottom:15px; font-family:var(--font-hand); border-bottom:1px dashed #ccc; padding-bottom:5px;">Active Sessions 🖥️</h3>
			<p style="font-size:0.9rem; color:var(--pencil-gray); margin-bottom:20px;">These are the devices currently logged into your account. You can revoke any suspicious session.</p>
			
			<div class="sessions-list">
				<?php
				$sessions = wp_get_all_sessions();
				$current_token = wp_get_session_token();
				
				foreach ( $sessions as $token => $session ) {
					$is_current = ( $token === $current_token );
					
					// Parse User Agent to make it look nice
					$ua = $session['ua'];
					$device = 'Device';
					$browser = 'Browser';
					
					if ( preg_match( '/Windows/i', $ua ) ) { $device = 'Windows'; }
					elseif ( preg_match( '/Macintosh/i', $ua ) ) { $device = 'macOS'; }
					elseif ( preg_match( '/iPhone/i', $ua ) ) { $device = 'iPhone'; }
					elseif ( preg_match( '/Android/i', $ua ) ) { $device = 'Android'; }
					elseif ( preg_match( '/Linux/i', $ua ) ) { $device = 'Linux'; }
					
					if ( preg_match( '/Chrome/i', $ua ) ) { $browser = 'Chrome'; }
					elseif ( preg_match( '/Safari/i', $ua ) ) { $browser = 'Safari'; }
					elseif ( preg_match( '/Firefox/i', $ua ) ) { $browser = 'Firefox'; }
					elseif ( preg_match( '/Edge/i', $ua ) ) { $browser = 'Edge'; }
					
					$device_icon = '💻';
					if ( in_array($device, array('iPhone', 'Android')) ) { $device_icon = '📱'; }
					
					$last_active = date( 'Y-m-d H:i:s', $session['login'] );
					$ip = $session['ip'];
					?>
					<div class="session-item <?php echo $is_current ? 'current' : ''; ?>">
						<div class="session-info">
							<span class="device-icon"><?php echo $device_icon; ?></span>
							<div class="device-details">
								<strong><?php echo esc_html($device . ' — ' . $browser); ?></strong>
								<?php if ( $is_current ) : ?>
									Current session · IP: <?php echo esc_html($ip); ?>
								<?php else : ?>
									Last active: <?php echo esc_html($last_active); ?> · IP: <?php echo esc_html($ip); ?>
								<?php endif; ?>
							</div>
						</div>
						<?php if ( $is_current ) : ?>
							<span class="paw-badge" style="background:var(--mint-pencil); font-size:0.8rem;">Current</span>
						<?php else : ?>
							<button class="sketch-btn revoke-session-btn" data-token="<?php echo esc_attr($token); ?>" style="font-size:0.8rem; padding:4px 12px; background:#e74c3c; color:white; border-color:var(--charcoal); box-shadow:2px 2px 0 var(--charcoal);">Revoke</button>
						<?php endif; ?>
					</div>
				<?php } ?>
			</div>

			<?php if ( count( $sessions ) > 1 ) : ?>
				<div style="margin-top:20px; text-align:center;">
					<button class="sketch-btn" style="background:#e74c3c; color:white; border-color:var(--charcoal); font-size:0.95rem;" id="wp-revoke-all-sessions-btn">Revoke All Other Sessions 🚫</button>
				</div>
			<?php endif; ?>
		</div>
	</main>

</div>

<script>
jQuery(document).ready(function($) {
	// Simple Client-side tabs switching
	$('.profile-tab').on('click', function(e) {
		e.preventDefault();
		var tab = $(this);
		var targetId = tab.data('target');
		
		// Toggle tab active styles
		$('.profile-tab').removeClass('active');
		tab.addClass('active');
		
		// Toggle active content
		$('.tab-content').removeClass('active');
		$('#' + targetId).addClass('active');
	});
});
</script>

<style>
@media(max-width: 600px) {
	.profile-fields-row {
		grid-template-columns: 1fr !important;
		gap: 0 !important;
	}
}
</style>

<?php get_footer(); ?>
