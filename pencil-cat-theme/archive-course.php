<?php
/**
 * The template for displaying course archives (Course Catalog)
 *
 * @package Pencil_Cat_LMS
 */

get_header();

$active_lms = pencil_cat_get_active_lms();
$cat_taxonomy = ( $active_lms === 'tutorlms' ) ? 'course-category' : 'course_category';
$level_taxonomy = 'course_level';

// Fetch taxonomies for filters
$categories = get_terms( array( 'taxonomy' => $cat_taxonomy, 'hide_empty' => false ) );
$levels     = ( $active_lms === 'tutorlms' ) ? array() : get_terms( array( 'taxonomy' => $level_taxonomy, 'hide_empty' => false ) );
?>

<div style="display: grid; grid-template-columns: 300px 1fr; gap: 30px; margin-top: 20px;" class="archive-grid">
	
	<!-- Faceted Filter Sidebar -->
	<aside class="filter-sidebar" style="background:#ffffff; border:3px solid var(--charcoal); border-radius:12px; padding:20px; box-shadow:var(--shadow); height: fit-content;">
		<h2 style="font-size: 1.8rem; margin-bottom: 20px; border-bottom: 2px dashed var(--charcoal); padding-bottom: 5px;">Filters 🐾</h2>
		
		<form id="lms-filter-form">
			<!-- Search Bar -->
			<div class="filter-group" style="margin-bottom: 20px;">
				<label class="handwritten" style="font-size:1.3rem; display:block; margin-bottom: 8px;">Search Course:</label>
				<input type="text" name="search" class="sketch-input" placeholder="Type keyword... ✏️" id="lms-search-input">
			</div>

			<!-- Categories -->
			<?php if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
				<div class="filter-group" style="margin-bottom: 20px;">
					<label class="handwritten" style="font-size:1.3rem; display:block; margin-bottom: 8px;">Category:</label>
					<?php foreach ( $categories as $cat ) : ?>
						<div style="margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
							<input type="checkbox" name="categories[]" value="<?php echo esc_attr( $cat->term_id ); ?>" id="cat-<?php echo esc_attr( $cat->term_id ); ?>" style="accent-color: var(--pink-pencil); transform: scale(1.2);">
							<label for="cat-<?php echo esc_attr( $cat->term_id ); ?>" style="font-size:0.95rem; cursor:pointer;"><?php echo esc_html( $cat->name ); ?></label>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<!-- Levels -->
			<?php if ( ! empty( $levels ) && ! is_wp_error( $levels ) ) : ?>
				<div class="filter-group" style="margin-bottom: 20px;">
					<label class="handwritten" style="font-size:1.3rem; display:block; margin-bottom: 8px;">IELTS Target:</label>
					<?php foreach ( $levels as $level ) : ?>
						<div style="margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
							<input type="checkbox" name="levels[]" value="<?php echo esc_attr( $level->term_id ); ?>" id="level-<?php echo esc_attr( $level->term_id ); ?>" style="accent-color: var(--blue-pencil); transform: scale(1.2);">
							<label for="level-<?php echo esc_attr( $level->term_id ); ?>" style="font-size:0.95rem; cursor:pointer;"><?php echo esc_html( $level->name ); ?></label>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<!-- Difficulty -->
			<div class="filter-group" style="margin-bottom: 20px;">
				<label class="handwritten" style="font-size:1.3rem; display:block; margin-bottom: 8px;">Difficulty:</label>
				<div style="margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
					<input type="checkbox" name="difficulties[]" value="easy" id="diff-easy" style="accent-color: var(--yellow-pencil); transform: scale(1.2);">
					<label for="diff-easy" style="font-size:0.95rem; cursor:pointer;">Easy-peasy 🐾</label>
				</div>
				<div style="margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
					<input type="checkbox" name="difficulties[]" value="medium" id="diff-medium" style="accent-color: var(--pink-pencil); transform: scale(1.2);">
					<label for="diff-medium" style="font-size:0.95rem; cursor:pointer;">Medium-mew 🚀</label>
				</div>
				<div style="margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
					<input type="checkbox" name="difficulties[]" value="hard" id="diff-hard" style="accent-color: var(--purple-pencil); transform: scale(1.2);">
					<label for="diff-hard" style="font-size:0.95rem; cursor:pointer;">Hard-claw 🔥</label>
				</div>
			</div>

			<!-- Membership Tier -->
			<div class="filter-group" style="margin-bottom: 20px;">
				<label class="handwritten" style="font-size:1.3rem; display:block; margin-bottom: 8px;">Tier Access:</label>
				<div style="margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
					<input type="checkbox" name="tiers[]" value="free" id="tier-free" style="accent-color: var(--blue-pencil); transform: scale(1.2);">
					<label for="tier-free" style="font-size:0.95rem; cursor:pointer;">Free Kitten</label>
				</div>
				<div style="margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
					<input type="checkbox" name="tiers[]" value="pro" id="tier-pro" style="accent-color: var(--pink-pencil); transform: scale(1.2);">
					<label for="tier-pro" style="font-size:0.95rem; cursor:pointer;">Pro Tiger</label>
				</div>
				<div style="margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
					<input type="checkbox" name="tiers[]" value="vip" id="tier-vip" style="accent-color: var(--yellow-pencil); transform: scale(1.2);">
					<label for="tier-vip" style="font-size:0.95rem; cursor:pointer;">VIP Lion</label>
				</div>
			</div>
		</form>
	</aside>

	<!-- Catalog List Area -->
	<main style="position: relative;">
		<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px; border-bottom:3px solid var(--charcoal); padding-bottom: 10px;">
			<h1 style="font-size: 2.5rem; margin:0;">Course Catalog 📚</h1>
			<div style="font-family:var(--font-hand); font-size:1.4rem;" id="course-count-display">
				Courses found: <?php echo esc_html( wp_count_posts( pencil_cat_get_lms_post_type() )->publish ); ?>
			</div>
		</div>

		<!-- Loader Spinner (Cute wiggling ball of yarn) -->
		<div id="lms-loader" style="display:none; text-align:center; padding: 50px; font-family: var(--font-hand); font-size: 1.5rem;">
			🎾 Rolling yarn ball... Loading...
		</div>

		<!-- Course Grid (AJAX content goes here) -->
		<div class="course-grid" id="course-list-container">
			<?php
			$args = array(
				'post_type'      => pencil_cat_get_lms_post_type(),
				'posts_per_page' => 12,
				'post_status'    => 'publish',
			);
			$query = new WP_Query( $args );

			if ( $query->have_posts() ) :
				while ( $query->have_posts() ) : $query->the_post();
					$difficulty = pencil_cat_get_course_difficulty( get_the_ID() );
					$tier       = pencil_cat_get_course_membership_tier( get_the_ID() );
					$duration   = pencil_cat_get_course_duration( get_the_ID() );
					
					$diff_label = 'Easy-peasy 🐾';
					if ( $difficulty == 'medium' ) { $diff_label = 'Medium-mew 🚀'; }
					elseif ( $difficulty == 'hard' ) { $diff_label = 'Hard-claw 🔥'; }

					$tier_label = strtoupper($tier);
					?>
					<div class="course-card-wrapper">
						<div class="sketch-card <?php echo $tier == 'vip' ? 'sketch-card-double' : ''; ?>">
							<div class="ribbon <?php echo esc_attr($tier); ?>"><?php echo esc_html($tier_label); ?></div>
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="course-thumb" style="border-bottom: 2px solid var(--charcoal); margin: -20px -20px 15px -20px; overflow:hidden;">
									<a href="<?php the_permalink(); ?>">
										<?php the_post_thumbnail('medium', array('style'=>'width:100%; height:180px; object-fit:cover;')); ?>
									</a>
								</div>
							<?php endif; ?>
							<span class="paw-badge"><?php echo esc_html($diff_label); ?></span>
							<h3 style="margin: 10px 0;">
								<a href="<?php the_permalink(); ?>" style="color:var(--charcoal); text-decoration:none;"><?php the_title(); ?></a>
							</h3>
							<p style="font-size:0.9rem; color:var(--pencil-gray); margin-bottom: 15px;">
								<?php echo wp_trim_words( get_the_excerpt(), 15 ); ?>
							</p>
							<div style="display:flex; justify-content:space-between; align-items:center; font-family:var(--font-hand); font-size:1.1rem;">
								<span>⏱️ <?php echo esc_html($duration); ?> hrs</span>
								<a href="<?php the_permalink(); ?>" class="sketch-btn success" style="font-size:0.95rem; padding: 4px 12px;">Study 🐾</a>
							</div>
						</div>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<div style="grid-column: 1 / -1; text-align: center; padding: 40px; font-family: var(--font-hand); font-size: 1.5rem;">
					😿 No courses registered in this sandbox yet.
				</div>
				<?php
			endif;
			?>
		</div>
	</main>
</div>

<style>
@media (max-width: 900px) {
	.archive-grid {
		grid-template-columns: 1fr !important;
	}
}
</style>

<?php
get_footer();
