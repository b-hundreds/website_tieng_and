<?php
/**
 * The template for displaying a single Course
 *
 * @package Pencil_Cat_LMS
 */

get_header();

while ( have_posts() ) :
	the_post();
	$course_id = get_the_ID();
	
	// Fetch Metadata using LMS Compatibility Layer
	$duration      = pencil_cat_get_course_duration( $course_id );
	$difficulty    = pencil_cat_get_course_difficulty( $course_id );
	$tier          = pencil_cat_get_course_membership_tier( $course_id );
	$instructor    = pencil_cat_get_course_instructor_details( $course_id );
	
	$instructor_name = $instructor['name'];
	$instructor_bio  = $instructor['bio'];
	$instructor_img  = $instructor['image'];

	// Query Course Lessons using LMS Compatibility Layer
	$lesson_ids = pencil_cat_get_course_lessons( $course_id );
	$total_lessons = count( $lesson_ids );
	
	// Check user enrollment and progress
	$user_id = get_current_user_id();
	
	// Calc Completed in this course
	$completed_in_course_count = 0;
	foreach ( $lesson_ids as $lid ) {
		if ( pencil_cat_is_lesson_completed( $lid, $user_id ) ) {
			$completed_in_course_count++;
		}
	}
	$progress_pct = $total_lessons > 0 ? round( ($completed_in_course_count / $total_lessons) * 100 ) : 0;
	?>

	<div style="display: grid; grid-template-columns: 1fr 340px; gap: 40px; margin-top: 20px;" class="course-detail-layout">
		
		<!-- Main Course Description & Lessons -->
		<main>
			<div class="notebook-page" style="margin-bottom: 40px;">
				<h1 style="font-size: 3rem; margin-bottom: 20px;"><?php the_title(); ?> 🎓</h1>
				
				<?php if ( has_post_thumbnail() ) : ?>
					<div style="border: 3px solid var(--charcoal); border-radius: 8px; overflow: hidden; margin-bottom: 25px; box-shadow: var(--shadow);">
						<?php the_post_thumbnail( 'large', array( 'style' => 'width: 100%; max-height: 400px; object-fit: cover;' ) ); ?>
					</div>
				<?php endif; ?>

				<div class="course-content entry-content" style="font-size: 1.1rem; line-height: 1.8;">
					<?php the_content(); ?>
				</div>
			</div>

			<!-- Course Lessons Outline -->
			<div class="notebook-page">
				<h2 style="font-size: 2.2rem; margin-bottom: 20px; border-bottom: 2px dashed var(--charcoal); padding-bottom: 5px;">Course Curriculum 🗺️</h2>
				
				<?php if ( is_user_logged_in() ) : ?>
					<!-- Course Progress Bar -->
					<div style="margin-bottom: 25px;">
						<div style="display:flex; justify-content:space-between; align-items:center; font-family:var(--font-hand); font-size:1.3rem; margin-bottom:5px;">
							<span>Course Completion Progress:</span>
							<span><?php echo esc_html($progress_pct); ?>%</span>
						</div>
						<div class="crayon-progress">
							<div class="crayon-progress-bar" style="width: <?php echo esc_attr($progress_pct); ?>%;"></div>
							<div class="crayon-progress-text"><?php echo esc_html($completed_in_course_count); ?> / <?php echo esc_html($total_lessons); ?> completed</div>
						</div>
					</div>
				<?php endif; ?>

				<div class="lessons-list" style="display: flex; flex-direction: column; gap: 15px;">
					<?php 
					if ( ! empty( $lesson_ids ) ) :
						$index = 1;
						foreach ( $lesson_ids as $lesson_id ) :
							$is_completed = pencil_cat_is_lesson_completed( $lesson_id, $user_id );
							$drip_days = intval( get_post_meta( $lesson_id, '_lesson_drip_days', true ) );
							
							// Check if dripped
							$is_dripped_locked = false;
							$days_remaining = 0;
							if ( $drip_days > 0 && is_user_logged_in() ) {
								$enroll_date = get_user_meta( $user_id, '_enroll_date_' . $course_id, true );
								if ( $enroll_date ) {
									$days_passed = floor( ( time() - $enroll_date ) / 86400 );
									if ( $days_passed < $drip_days ) {
										$is_dripped_locked = true;
										$days_remaining = $drip_days - $days_passed;
									}
								} else {
									$is_dripped_locked = true;
									$days_remaining = $drip_days;
								}
							}
							?>
							<div class="sketch-card" style="padding: 15px; display: flex; justify-content: space-between; align-items: center; <?php echo $is_completed ? 'background-color: var(--mint-pencil);' : ''; ?> <?php echo $is_dripped_locked ? 'background-color: #f1f1f1; opacity: 0.7;' : ''; ?>">
								<div style="display: flex; align-items: center; gap: 15px;">
									<span class="handwritten" style="font-size: 1.5rem; background: var(--yellow-pencil); border: 2px solid var(--charcoal); border-radius: 50%; width: 36px; height: 36px; display: inline-flex; justify-content: center; align-items: center;">
										<?php echo $index++; ?>
									</span>
									<div>
										<h3 style="font-size: 1.3rem; margin: 0;">
											<?php if ( $is_dripped_locked ) : ?>
												<span style="color:var(--pencil-gray);"><?php echo get_the_title($lesson_id); ?></span> 🔒
											<?php else : ?>
												<a href="<?php echo esc_url(get_permalink($lesson_id)); ?>" style="color: var(--charcoal); text-decoration: none;"><?php echo get_the_title($lesson_id); ?></a>
											<?php endif; ?>
										</h3>
										<?php if ( $drip_days > 0 ) : ?>
											<span style="font-size: 0.85rem; color: var(--pencil-gray);">
												⏳ Content Drip: Unlocks after <?php echo esc_html($drip_days); ?> days
												<?php if ( $is_dripped_locked ) : ?>
													(Locked for <?php echo esc_html($days_remaining); ?> more day(s))
												<?php endif; ?>
											</span>
										<?php endif; ?>
									</div>
								</div>
								
								<div>
									<?php if ( $is_completed ) : ?>
										<span style="font-family: var(--font-hand); font-size: 1.2rem; color: #1e7e34;">Completed! ✅</span>
									<?php elseif ( $is_dripped_locked ) : ?>
										<span class="sketch-btn disabled" style="font-size:0.9rem; padding: 4px 10px;">Locked ⏳</span>
									<?php else : ?>
										<a href="<?php echo esc_url(get_permalink($lesson_id)); ?>" class="sketch-btn secondary" style="font-size: 0.95rem; padding: 6px 14px;">Learn 🐾</a>
									<?php endif; ?>
								</div>
							</div>
							<?php
						endforeach;
					else :
						?>
						<p style="text-align: center; font-family: var(--font-hand); font-size: 1.2rem;">😿 No lessons uploaded yet for this IELTS route.</p>
					<?php endif; ?>
				</div>
			</div>
		</main>

		<!-- Sidebar with Course Stats & Instructor Info -->
		<aside>
			<!-- Course Stats Card -->
			<div class="sketch-card" style="margin-bottom: 30px; background: #ffffff;">
				<h2 style="font-size: 1.8rem; margin-bottom: 15px; border-bottom: 2px dashed var(--charcoal); padding-bottom: 5px;">Details 📋</h2>
				<table style="width: 100%; border-collapse: collapse; font-family: var(--font-sans); font-size: 0.95rem;">
					<tr style="border-bottom: 1px dashed #ddd;">
						<td style="padding: 10px 0; font-weight: bold;">Difficulty:</td>
						<td style="padding: 10px 0; text-align: right;"><?php echo esc_html(ucfirst($difficulty)); ?></td>
					</tr>
					<tr style="border-bottom: 1px dashed #ddd;">
						<td style="padding: 10px 0; font-weight: bold;">Duration:</td>
						<td style="padding: 10px 0; text-align: right;"><?php echo esc_html($duration); ?> Hours</td>
					</tr>
					<tr style="border-bottom: 1px dashed #ddd;">
						<td style="padding: 10px 0; font-weight: bold;">Total Lessons:</td>
						<td style="padding: 10px 0; text-align: right;"><?php echo esc_html($total_lessons); ?> Lectures</td>
					</tr>
					<tr>
						<td style="padding: 10px 0; font-weight: bold;">Required rank:</td>
						<td style="padding: 10px 0; text-align: right;">
							<span class="paw-badge" style="background-color: <?php echo $tier=='vip' ? 'var(--yellow-pencil)' : ($tier=='pro'?'var(--pink-pencil)':'var(--blue-pencil)'); ?>;">
								<?php echo esc_html(strtoupper($tier)); ?>
							</span>
						</td>
					</tr>
				</table>

				<?php if ( is_user_logged_in() ) : ?>
					<div style="margin-top: 20px; text-align: center;">
						<a href="<?php echo esc_url( home_url('/dashboard') ); ?>" class="sketch-btn" style="width: 100%; justify-content: center;">Student Dashboard 📊</a>
					</div>
				<?php else: ?>
					<div style="margin-top: 20px; text-align: center;">
						<a href="<?php echo wp_login_url(); ?>" class="sketch-btn warning" style="width: 100%; justify-content: center;">Log In to Enroll 🐾</a>
					</div>
				<?php endif; ?>
			</div>

			<!-- Instructor Card CPT relationship -->
			<div class="sketch-card" style="background: #ffffff; text-align: center;">
				<h2 style="font-size: 1.8rem; margin-bottom: 15px; border-bottom: 2px dashed var(--charcoal); padding-bottom: 5px;">Your Coach 👨‍🏫</h2>
				
				<div style="border: 3px solid var(--charcoal); border-radius: 50%; width: 120px; height: 120px; overflow: hidden; margin: 0 auto 15px auto; box-shadow: 2px 2px 0 var(--charcoal);">
					<img src="<?php echo esc_url( $instructor_img ); ?>" alt="<?php echo esc_attr($instructor_name); ?>" style="width: 100%; height: 100%; object-fit: cover;" />
				</div>
				
				<h3 style="font-size: 1.4rem; margin-bottom: 8px;"><?php echo esc_html($instructor_name); ?></h3>
				<p style="font-size: 0.9rem; color: var(--pencil-gray); line-height: 1.5; padding: 0 10px;">
					<?php echo esc_html($instructor_bio); ?>
				</p>
				
				<div style="margin-top: 15px; border-top: 2px dashed var(--charcoal); padding-top: 15px;">
					<span class="handwritten" style="font-size: 1.1rem; color: var(--pencil-gray);">"Mew-proof IELTS score!"</span>
				</div>
			</div>
		</aside>
	</div>

	<?php
endwhile;

get_footer();
