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
	
	// Fetch Metadata
	$duration      = get_post_meta( $course_id, '_course_duration', true );
	$difficulty    = get_post_meta( $course_id, '_course_difficulty', true );
	$tier          = get_post_meta( $course_id, '_course_membership_tier', true );
	$instructor_id = get_post_meta( $course_id, '_course_instructor', true );
	
	// Format labels
	$diff_label = 'Easy-peasy 🐾';
	if ( $difficulty == 'medium' ) { $diff_label = 'Medium-mew 🚀'; }
	elseif ( $difficulty == 'hard' ) { $diff_label = 'Hard-claw 🔥'; }

	// Get Instructor Details
	$instructor_name = 'Dr. Kitty';
	$instructor_bio  = 'Veteran IELTS teacher and whiskers expert.';
	$instructor_img  = get_template_directory_uri() . '/assets/images/cat_teacher.png'; // default fallback
	
	if ( $instructor_id ) {
		$instructor_post = get_post( $instructor_id );
		if ( $instructor_post ) {
			$instructor_name = $instructor_post->post_title;
			$instructor_bio  = $instructor_post->post_content;
			if ( has_post_thumbnail( $instructor_id ) ) {
				$instructor_img = get_the_post_thumbnail_url( $instructor_id, 'thumbnail' );
			}
		}
	}

	// Query Course Lessons
	$lessons_query = new WP_Query( array(
		'post_type'      => 'lesson',
		'posts_per_page' => -1,
		'meta_key'       => '_lesson_course',
		'meta_value'     => $course_id,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
	) );
	
	$total_lessons = $lessons_query->found_posts;
	
	// Check user enrollment and progress
	$user_id = get_current_user_id();
	$completed_lessons = get_user_meta( $user_id, '_ielts_completed_lessons', true );
	if ( ! is_array( $completed_lessons ) ) {
		$completed_lessons = array();
	}
	
	// Calc Completed in this course
	$completed_in_course_count = 0;
	if ( $lessons_query->have_posts() ) {
		foreach ( $lessons_query->posts as $les ) {
			if ( in_array( $les->ID, $completed_lessons ) ) {
				$completed_in_course_count++;
			}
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
					if ( $lessons_query->have_posts() ) :
						$index = 1;
						while ( $lessons_query->have_posts() ) : $lessons_query->the_post();
							$lesson_id = get_the_ID();
							$is_completed = in_array( $lesson_id, $completed_lessons );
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
												<span style="color:var(--pencil-gray);"><?php the_title(); ?></span> 🔒
											<?php else : ?>
												<a href="<?php the_permalink(); ?>" style="color: var(--charcoal); text-decoration: none;"><?php the_title(); ?></a>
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
										<a href="<?php the_permalink(); ?>" class="sketch-btn secondary" style="font-size: 0.95rem; padding: 6px 14px;">Learn 🐾</a>
									<?php endif; ?>
								</div>
							</div>
							<?php
						endwhile;
						wp_reset_postdata();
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
						<td style="padding: 10px 0; text-align: right;"><?php echo esc_html($diff_label); ?></td>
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
