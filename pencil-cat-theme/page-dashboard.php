<?php
/**
 * Template Name: Student Dashboard
 *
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

// Fetch points and badges
$points = intval( get_user_meta( $user_id, 'ielts_points', true ) );
$badges = get_user_meta( $user_id, 'ielts_badges', true );
if ( ! is_array( $badges ) ) {
	$badges = array();
}

// Fetch Completed Lessons
$completed_lessons = get_user_meta( $user_id, '_ielts_completed_lessons', true );
if ( ! is_array( $completed_lessons ) ) {
	$completed_lessons = array();
}

// Enrolled Courses Query
$enrolled_courses = get_posts( array(
	'post_type'   => 'course',
	'numberposts' => -1,
	'post_status' => 'publish',
) );

// Certificates Unlocked
$unlocked_certs = get_user_meta( $user_id, '_ielts_certificates', true );
if ( ! is_array( $unlocked_certs ) ) {
	$unlocked_certs = array();
}
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:30px; border-bottom:3px solid var(--charcoal); padding-bottom:15px; margin-top: 20px;">
	<h1 style="font-size: 2.8rem; margin:0;">Student Dashboard 📊</h1>
	<div style="display:flex; align-items:center; gap:15px;">
		<span class="handwritten" style="font-size: 1.4rem;">Rank:</span>
		<span class="paw-badge" style="background-color: <?php echo $tier=='vip' ? 'var(--yellow-pencil)' : ($tier=='pro'?'var(--pink-pencil)':'var(--blue-pencil)'); ?>; font-size:1.1rem; padding: 6px 15px;">
			<?php echo esc_html(strtoupper($tier)); ?> Member
		</span>
	</div>
</div>

<div style="display: grid; grid-template-columns: 340px 1fr; gap: 40px;" class="dashboard-grid">
	
	<!-- LEFT COLUMN: Profile, Points, Badges -->
	<aside>
		<!-- Profile Card -->
		<div class="sketch-card" style="background:#ffffff; text-align:center; margin-bottom:30px; position:relative;">
			<div style="border: 3px solid var(--charcoal); border-radius:50%; width:100px; height:100px; overflow:hidden; margin:0 auto 15px auto; box-shadow:2px 2px 0 var(--charcoal);">
				<img src="<?php echo get_template_directory_uri(); ?>/assets/images/cat_studying.png" alt="Profile" style="width:100%; height:100%; object-fit:cover;">
			</div>
			<h2 style="font-size: 1.6rem; margin-bottom: 5px;"><?php echo esc_html($user->display_name); ?> 🐾</h2>
			<p style="font-size: 0.9rem; color:var(--pencil-gray); margin-bottom: 15px;">Learner since <?php echo esc_html(date_i18n(get_option('date_format'), strtotime($user->user_registered))); ?></p>
			
			<div style="border-top: 2px dashed var(--charcoal); padding-top: 15px; display:flex; justify-content:space-around;">
				<div>
					<span style="font-size: 1.5rem; display:block; font-weight:bold; font-family:var(--font-hand);"><?php echo count($completed_lessons); ?></span>
					<span style="font-size:0.8rem; color:var(--pencil-gray);">Lessons Done</span>
				</div>
				<div style="border-left: 1px dashed var(--charcoal); height: 40px;"></div>
				<div>
					<span style="font-size: 1.5rem; display:block; font-weight:bold; font-family:var(--font-hand);"><?php echo esc_html($points); ?></span>
					<span style="font-size:0.8rem; color:var(--pencil-gray);">Tuna Points</span>
				</div>
			</div>
		</div>

		<!-- Gamification Badges Box -->
		<div class="sketch-card" style="background:#ffffff; margin-bottom:30px;">
			<h3 style="font-size: 1.5rem; margin-bottom: 15px; border-bottom: 2px dashed var(--charcoal); padding-bottom: 5px;">Achievements Case 🏆</h3>
			<div class="badge-grid">
				<!-- Badge 1: IELTS Kitten -->
				<?php $has_kitten = in_array('ielts_kitten', $badges); ?>
				<div class="badge-item <?php echo $has_kitten ? '' : 'locked'; ?>" title="<?php echo $has_kitten ? 'IELTS Kitten: Completed your first lesson!' : 'Locked: Complete 1 lesson'; ?>">
					<div class="badge-icon">🐱</div>
					<div class="badge-title">Kitten</div>
				</div>
				
				<!-- Badge 2: Tuna Connoisseur -->
				<?php $has_tuna = in_array('tuna_connoisseur', $badges); ?>
				<div class="badge-item <?php echo $has_tuna ? '' : 'locked'; ?>" title="<?php echo $has_tuna ? 'Tuna Connoisseur: Earned 200 points!' : 'Locked: Earn 200 points'; ?>">
					<div class="badge-icon">🐟</div>
					<div class="badge-title">Tuna Expert</div>
				</div>

				<!-- Badge 3: Reading Lion -->
				<?php $has_lion = in_array('reading_lion', $badges); ?>
				<div class="badge-item <?php echo $has_lion ? '' : 'locked'; ?>" title="<?php echo $has_lion ? 'Reading Lion: Completed 5 lessons!' : 'Locked: Complete 5 lessons'; ?>">
					<div class="badge-icon">🦁</div>
					<div class="badge-title">Lion Reader</div>
				</div>

				<!-- Badge 4: IELTS Master Cat -->
				<?php $has_master = in_array('ielts_master_cat', $badges); ?>
				<div class="badge-item <?php echo $has_master ? '' : 'locked'; ?>" title="<?php echo $has_master ? 'IELTS Master Cat: Completed a full course!' : 'Locked: Graduate from a course'; ?>">
					<div class="badge-icon">🎓</div>
					<div class="badge-title">Master Cat</div>
				</div>
			</div>
		</div>
	</aside>

	<!-- RIGHT COLUMN: Enrolled Courses, Charts, VIP content -->
	<main>
		<!-- Enrolled Courses Progress -->
		<div class="notebook-page" style="margin-bottom:30px;">
			<h2 style="font-size: 2.2rem; margin-bottom: 20px; border-bottom: 2px dashed var(--charcoal); padding-bottom: 5px;">My Academic Routes 📚</h2>
			
			<div style="display:flex; flex-direction:column; gap:20px;">
				<?php 
				if ( ! empty( $enrolled_courses ) ) :
					foreach ( $enrolled_courses as $c ) :
						// Get lessons in this course
						$course_id = $c->ID;
						$lessons = get_posts( array(
							'post_type'   => 'lesson',
							'meta_key'    => '_lesson_course',
							'meta_value'  => $course_id,
							'numberposts' => -1,
							'fields'      => 'ids',
						) );
						
						$total = count($lessons);
						$completed_in_course = count( array_intersect( $lessons, $completed_lessons ) );
						$progress_pct = $total > 0 ? round( ($completed_in_course / $total) * 100 ) : 0;
						?>
						<div class="sketch-card" style="padding:15px; display:flex; justify-content:space-between; align-items:center; gap:20px; flex-wrap:wrap;">
							<div style="flex:1; min-width:250px;">
								<h3 style="font-size: 1.4rem; margin-bottom: 8px;">
									<a href="<?php echo esc_url(get_permalink($course_id)); ?>" style="color:var(--charcoal); text-decoration:none;"><?php echo esc_html($c->post_title); ?></a>
								</h3>
								<div class="crayon-progress">
									<div class="crayon-progress-bar" style="width: <?php echo esc_attr($progress_pct); ?>%;"></div>
									<div class="crayon-progress-text"><?php echo esc_html($completed_in_course); ?> / <?php echo esc_html($total); ?> Lessons (<?php echo esc_html($progress_pct); ?>%)</div>
								</div>
							</div>
							<div>
								<a href="<?php echo esc_url(get_permalink($course_id)); ?>" class="sketch-btn secondary" style="font-size:0.95rem; padding: 8px 18px;">Continue Course 🐾</a>
							</div>
						</div>
						<?php
					endforeach;
				else :
					?>
					<p style="font-family:var(--font-hand); font-size:1.3rem;">😿 You are not enrolled in any courses. Visit the catalog to enroll!</p>
				<?php endif; ?>
			</div>
		</div>

		<!-- Study Stats Charts -->
		<div class="notebook-page" style="margin-bottom:30px;">
			<h2 style="font-size: 2.2rem; margin-bottom: 20px; border-bottom: 2px dashed var(--charcoal); padding-bottom: 5px;">Study Effort Tracker 📈</h2>
			<p style="font-size:0.95rem; color:var(--pencil-gray); margin-bottom: 10px;">Pencil-drawn representation of your weekly study hours.</p>
			
			<div class="sketch-graph">
				<div class="sketch-graph-axis-y" style="bottom: 150px;">8h</div>
				<div class="sketch-graph-axis-y" style="bottom: 100px;">6h</div>
				<div class="sketch-graph-axis-y" style="bottom: 50px;">3h</div>
				
				<div class="sketch-graph-bar" data-value="1.5h" style="height: 25%; background-color: var(--blue-pencil);">
					<span class="sketch-graph-label">Mon</span>
				</div>
				<div class="sketch-graph-bar" data-value="4h" style="height: 60%; background-color: var(--pink-pencil);">
					<span class="sketch-graph-label">Tue</span>
				</div>
				<div class="sketch-graph-bar" data-value="2.5h" style="height: 40%; background-color: var(--yellow-pencil);">
					<span class="sketch-graph-label">Wed</span>
				</div>
				<div class="sketch-graph-bar" data-value="6.5h" style="height: 85%; background-color: var(--purple-pencil);">
					<span class="sketch-graph-label">Thu</span>
				</div>
				<div class="sketch-graph-bar" data-value="1h" style="height: 15%; background-color: var(--mint-pencil);">
					<span class="sketch-graph-label">Fri</span>
				</div>
				<div class="sketch-graph-bar" data-value="0h" style="height: 5%; background-color: #e0e0e0;">
					<span class="sketch-graph-label">Sat</span>
				</div>
				<div class="sketch-graph-bar" data-value="3h" style="height: 48%; background-color: var(--pink-pencil);">
					<span class="sketch-graph-label">Sun</span>
				</div>
			</div>
		</div>

		<!-- Certificates & Rewards -->
		<div class="notebook-page" style="margin-bottom:30px;">
			<h2 style="font-size: 2.2rem; margin-bottom: 20px; border-bottom: 2px dashed var(--charcoal); padding-bottom: 5px;">Unlocked Certificates 🎓</h2>
			
			<?php if ( ! empty($unlocked_certs) ) : ?>
				<div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px;">
					<?php foreach ($unlocked_certs as $cert_course_id) : 
						$course_title = get_the_title($cert_course_id);
						?>
						<div class="sketch-card" style="text-align:center; padding:20px; background:#fffdf5; border:3px double var(--charcoal);">
							<img src="<?php echo get_template_directory_uri(); ?>/assets/images/cat_graduation.png" style="width:120px; height:120px; object-fit:cover; border-radius:5px; margin-bottom:15px; border:2px solid var(--charcoal);" alt="Graduation Cat">
							<h4 style="font-size:1.2rem; margin-bottom:10px;"><?php echo esc_html($course_title); ?> Certificate</h4>
							<p style="font-size:0.8rem; color:var(--pencil-gray); margin-bottom:15px;">Congratulations on scoring IELTS 8.5! 🏆</p>
							<a href="<?php echo esc_url(add_query_arg(array('download_cert' => $cert_course_id), home_url('/dashboard'))); ?>" class="sketch-btn success" style="font-size:0.9rem; padding: 6px 14px;">Download PDF 🐾</a>
						</div>
					<?php endforeach; ?>
				</div>
			<?php else: ?>
				<div style="border: 2px dashed var(--charcoal); border-radius:10px; padding: 25px; text-align: center;">
					<p style="font-family: var(--font-hand); font-size:1.3rem; margin:0; color:var(--pencil-gray);">
						🔒 Complete 100% of any IELTS course to unlock your official hand-sketched Certificate!
					</p>
				</div>
			<?php endif; ?>
		</div>

		<!-- VIP Area -->
		<div class="notebook-page">
			<h2 style="font-size: 2.2rem; margin-bottom: 20px; border-bottom: 2px dashed var(--charcoal); padding-bottom: 5px;">VIP Private Hub 👑</h2>
			
			<?php if ( $tier == 'vip' ) : ?>
				<!-- VIP features: Scheduler and Private Forum -->
				<div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;" class="vip-hub-layout">
					<!-- Private Forum -->
					<div class="sketch-card" style="background:#ffffff;">
						<h3 style="font-size:1.4rem; margin-bottom:12px; border-bottom:1px dashed #ccc; padding-bottom:5px;">Private Chat Room 🐱</h3>
						<p style="font-size:0.85rem; color:var(--pencil-gray); margin-bottom:15px;">Discuss IELTS strategies directly with Elite Instructors.</p>
						<div style="background:#fcfcfc; border:2px solid var(--charcoal); border-radius:6px; height:150px; overflow-y:auto; padding:10px; font-size:0.85rem; display:flex; flex-direction:column; gap:10px;">
							<div><strong>Prof. Whiskers:</strong> Don't forget, in IELTS Writing Task 2, structure your essay into 4 distinct paragraphs!</div>
							<div><strong>Student Kitty:</strong> Thanks! What about the vocabulary for Speaking?</div>
							<div><strong>Dr. Kitty:</strong> Use academic words like 'ubiquitous' and 'subsequent' naturally. Do not force them!</div>
						</div>
					</div>
					<!-- 1-1 Coaching Scheduler -->
					<div class="sketch-card" style="background:#ffffff;">
						<h3 style="font-size:1.4rem; margin-bottom:12px; border-bottom:1px dashed #ccc; padding-bottom:5px;">1-1 Coaching Calendar 📅</h3>
						<p style="font-size:0.85rem; color:var(--pencil-gray); margin-bottom:15px;">Book a private 30-min IELTS speaking evaluation session.</p>
						<div style="display:flex; flex-direction:column; gap:8px;">
							<div style="display:flex; justify-content:space-between; align-items:center; background:var(--yellow-pencil); padding:8px; border:2px solid var(--charcoal); border-radius:5px; font-size:0.9rem;">
								<span>Monday 10:00 AM - speaking prep</span>
								<button class="sketch-btn success" style="font-size:0.75rem; padding:2px 8px; box-shadow:none;">Book</button>
							</div>
							<div style="display:flex; justify-content:space-between; align-items:center; background:var(--yellow-pencil); padding:8px; border:2px solid var(--charcoal); border-radius:5px; font-size:0.9rem;">
								<span>Wednesday 3:00 PM - essay review</span>
								<button class="sketch-btn success" style="font-size:0.75rem; padding:2px 8px; box-shadow:none;">Book</button>
							</div>
						</div>
					</div>
				</div>
			<?php else : ?>
				<!-- Locked VIP teaser -->
				<div style="background:#fdf6f5; border:3px dashed var(--pink-pencil); border-radius:12px; padding:30px; text-align:center;">
					<h3 style="font-size:1.6rem; color: #d9534f; margin-bottom:10px;">🔒 Elite VIP Coaching Hub</h3>
					<p style="font-size:1.05rem; max-width:600px; margin: 0 auto 20px auto;">
						Upgrade to the <strong>VIP Lion</strong> membership to access the Private Forum and book unlimited 1-1 live mock interviews with Professor Whiskers!
					</p>
					<a href="#" class="sketch-btn" style="background-color: var(--yellow-pencil);">View VIP Subscriptions 👑</a>
				</div>
			<?php endif; ?>
		</div>
	</main>
</div>

<style>
@media(max-width: 900px) {
	.dashboard-grid {
		grid-template-columns: 1fr !important;
	}
	.vip-hub-layout {
		grid-template-columns: 1fr !important;
	}
}
</style>

<?php
get_footer();
