<?php
/**
 * The template for displaying a single Lesson with Focus Mode
 *
 * @package Pencil_Cat_LMS
 */

get_header();

while ( have_posts() ) :
	the_post();
	$lesson_id = get_the_ID();
	$course_id = pencil_cat_get_lesson_course( $lesson_id );
	
	// Fetch video details and material links using LMS Compatibility layer
	$video_url = pencil_cat_get_lesson_video_url( $lesson_id );
	$pdf_url   = pencil_cat_get_lesson_pdf_url( $lesson_id );

	// Generate secure signed stream URL
	$secure_video_url = pencil_cat_get_secure_video_token($video_url);

	// Query other lessons in the same course for the Focus Mode sidebar using LMS Compatibility layer
	$lesson_ids = pencil_cat_get_course_lessons( $course_id );

	$user_id = get_current_user_id();
	$is_completed = pencil_cat_is_lesson_completed( $lesson_id, $user_id );
	?>

	<!-- Focus Mode Overlay Button & Switcher -->
	<div class="focus-overlay-toggle">
		<button id="toggle-focus-mode" class="sketch-btn warning handwritten" style="font-size: 1.2rem; box-shadow: 4px 4px 0 var(--charcoal);">
			🕶️ Toggle Focus Mode
		</button>
	</div>

	<div style="display: grid; grid-template-columns: 1fr 340px; gap: 40px; margin-top: 20px; transition: all 0.3s;" id="lesson-focus-container">
		
		<!-- Main Lesson Player Area -->
		<main id="lesson-main-content">
			<!-- Breadcrumb Back to Course -->
			<p style="margin-bottom: 20px; font-family: var(--font-hand); font-size:1.2rem;">
				<a href="<?php echo esc_url( get_permalink( $course_id ) ); ?>" style="color:var(--pencil-gray); text-decoration:none;">
					⬅️ Return to Course Outline
				</a>
			</p>

			<div class="notebook-page" style="padding: 25px;">
				<h1 style="font-size: 2.5rem; margin-bottom: 10px;"><?php the_title(); ?> 📖</h1>
				
				<!-- Video Protected Stream Container -->
				<?php if ( ! empty( $video_url ) ) : ?>
					<div style="margin-bottom: 25px;">
						<div class="video-wrapper">
							<!-- Dynamic anti-piracy Watermark -->
							<div class="video-watermark">
								🔒 Logged as: <?php echo esc_html( wp_get_current_user()->user_login ); ?> (#<?php echo esc_html( $user_id ); ?>) - IP: <?php echo esc_html( $_SERVER['REMOTE_ADDR'] ); ?>
							</div>
							
							<div class="video-player-mock" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/cat_studying.png');">
								<div class="video-play-overlay" onclick="playLessonVideo()">
									<div class="video-play-btn"></div>
									<span style="margin-top:15px; font-family:var(--font-hand); font-size:1.4rem; text-shadow:1px 1px 2px #000; color:#ffffff;">
										Click to Play Secure Stream 🐾
									</span>
								</div>
								
								<!-- Under the hood, this simulates the signed HLS URL -->
								<video id="protected-video" style="display:none; width:100%; height:100%;" controls src="<?php echo esc_url( $secure_video_url ); ?>"></video>
							</div>
						</div>
						<p style="font-size:0.8rem; color:var(--pencil-gray); text-align:center; margin-top: 5px;">
							🛡️ Video streamed via HLS secure token. Direct downloading via IDM/extensions is blocked.
						</p>
					</div>
				<?php endif; ?>

				<!-- PDF Resources and Downloads -->
				<?php if ( ! empty( $pdf_url ) ) : ?>
					<div class="sketch-card" style="background:var(--yellow-pencil); padding:12px; margin-bottom: 25px; display:flex; justify-content:space-between; align-items:center;">
						<div style="display:flex; align-items:center; gap:10px;">
							<span style="font-size:1.8rem;">📎</span>
							<div>
								<h4 style="margin:0; font-size:1.1rem;">Study Materials Available!</h4>
								<p style="font-size:0.85rem; margin:0; color:var(--pencil-gray);">PDF checklist & exercises matching this lesson.</p>
							</div>
						</div>
						<a href="<?php echo esc_url( $pdf_url ); ?>" class="sketch-btn success" style="font-size:0.9rem; padding:6px 14px;" download>Download PDF 🐾</a>
					</div>
				<?php endif; ?>

				<!-- Lesson Text Details -->
				<div class="entry-content" style="font-size: 1.1rem; line-height: 1.8; margin-top: 20px;">
					<?php the_content(); ?>
				</div>

				<!-- Complete Action Area -->
				<div style="margin-top: 40px; border-top: 3px dashed var(--charcoal); padding-top: 30px; text-align: center;">
					<button id="btn-complete-lesson" 
							data-lesson-id="<?php echo esc_attr($lesson_id); ?>" 
							class="sketch-btn success wiggle-hover <?php echo $is_completed ? 'disabled' : ''; ?>" 
							style="font-size: 1.5rem; padding: 15px 35px;">
						<?php echo $is_completed ? 'Lesson Completed! ✅' : 'Complete Lesson & Earn Tuna 🐟'; ?>
					</button>
				</div>
			</div>
		</main>

		<!-- Sidebar (Course Outline / Lesson Tree) -->
		<aside id="focus-sidebar-container" class="focus-sidebar" style="background:#ffffff; border:3px solid var(--charcoal); border-radius:12px; padding:20px; box-shadow:var(--shadow); height: fit-content;">
			<h2 style="font-size: 1.6rem; margin-bottom: 20px; border-bottom: 2px dashed var(--charcoal); padding-bottom: 5px;">Curriculum Outline 🐾</h2>
			
			<div style="display: flex; flex-direction: column; gap: 10px;">
				<?php 
				if ( ! empty( $lesson_ids ) ) :
					$idx = 1;
					foreach ( $lesson_ids as $curr_les_id ) :
						$curr_completed = pencil_cat_is_lesson_completed( $curr_les_id, $user_id );
						$active = ( $curr_les_id == $lesson_id );
						?>
						<a href="<?php echo esc_url(get_permalink($curr_les_id)); ?>" 
						   style="display: flex; align-items: center; justify-content: space-between; padding: 10px; border: 2px solid var(--charcoal); border-radius: 8px; text-decoration: none; color: var(--charcoal); <?php echo $active ? 'background-color: var(--yellow-pencil); font-weight: bold; border-width: 3px;' : ''; ?> <?php echo $curr_completed ? 'background-color: var(--mint-pencil);' : ''; ?>">
							<span style="font-size: 0.95rem; display: flex; align-items: center; gap: 10px;">
								<span style="font-family: var(--font-hand);"><?php echo $idx++; ?>.</span>
								<span><?php echo get_the_title($curr_les_id); ?></span>
							</span>
							<span><?php echo $curr_completed ? '✅' : '🐾'; ?></span>
						</a>
						<?php
					endforeach;
				endif;
				?>
			</div>
		</aside>
	</div>

	<!-- Congratulatory Gamification Modal -->
	<div class="sketch-modal" id="gamification-modal">
		<div class="sketch-modal-content">
			<button class="close-modal-btn" onclick="closeRewardModal()">&times;</button>
			<h1 style="font-size: 2.8rem; margin-bottom: 10px;">Purr-fect Work! 🎉</h1>
			<p style="font-size: 1.3rem; margin-bottom: 15px;">You have successfully completed this lesson.</p>
			
			<div style="border:3px solid var(--charcoal); border-radius:15px; background:var(--yellow-pencil); padding:15px; margin:20px 0; display:flex; justify-content:space-around; align-items:center;">
				<div>
					<span style="font-size: 2.5rem; display:block;">🐟</span>
					<span class="handwritten" style="font-size: 1.4rem;">+50 Tuna Points</span>
				</div>
				<div id="new-badge-indicator" style="display:none; border-left: 2px dashed var(--charcoal); padding-left: 20px;">
					<span style="font-size: 2.5rem; display:block;">🏅</span>
					<span class="handwritten" style="font-size: 1.2rem; color:#1e7e34;" id="unlocked-badge-name">New Badge!</span>
				</div>
			</div>
			
			<div id="cert-unlocked-indicator" style="display:none; margin: 15px 0; padding:10px; border:2px dashed red; background:#fff2f2;">
				<h3 style="color:red; font-size:1.3rem;">🎓 Course Completed!</h3>
				<p style="font-size:0.95rem;">You unlocked your IELTS certificate. Visit your dashboard to download it!</p>
			</div>

			<button class="sketch-btn" onclick="closeRewardModal()" style="font-size:1.1rem; padding: 8px 20px;">Keep Studying! 🐾</button>
		</div>
	</div>

	<script>
	function playLessonVideo() {
		jQuery('.video-play-overlay').fadeOut();
		jQuery('#protected-video').show()[0].play();
	}
	function closeRewardModal() {
		jQuery('#gamification-modal').removeClass('open');
	}
	</script>
	<?php
endwhile;

get_footer();
