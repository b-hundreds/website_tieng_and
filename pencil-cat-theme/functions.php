<?php
/**
 * Pencil Cat IELTS LMS Theme Functions & Definitions
 *
 * @package Pencil_Cat_LMS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/* ==========================================================================
   1. CORE THEME SETUP & ENQUEUE SCRIPTS
   ========================================================================== */

function pencil_cat_lms_setup() {
	// Enable support for Post Thumbnails on CPTs
	add_theme_support( 'post-thumbnails' );
	
	// Register navigation menus
	register_nav_menus( array(
		'primary-menu' => esc_html__( 'Primary Menu', 'pencil-cat-lms' ),
	) );
}
add_action( 'after_setup_theme', 'pencil_cat_lms_setup' );

function pencil_cat_lms_scripts() {
	// Enqueue main stylesheet (which imports pencil-cat.css)
	wp_enqueue_style( 'pencil-cat-style', get_stylesheet_uri(), array(), '1.0.0' );

	// Enqueue Google Fonts
	wp_enqueue_style( 'pencil-cat-google-fonts', 'https://fonts.googleapis.com/css2?family=Architects+Daughter&family=Patrick+Hand&family=Comic+Neue:wght@400;700&family=Lexend:wght@300;400;500;600;700&display=swap', array(), null );

	// Enqueue AJAX Faceted Search scripts
	wp_enqueue_script( 'pencil-cat-ajax-search', get_template_directory_uri() . '/assets/js/lms-ajax.js', array( 'jquery' ), '1.0.0', true );
	wp_localize_script( 'pencil-cat-ajax-search', 'pencilCatAjax', array(
		'ajaxurl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'pencil_cat_nonce' )
	) );

	// Enqueue Focus Mode and Progress scripts
	wp_enqueue_script( 'pencil-cat-focus-mode', get_template_directory_uri() . '/assets/js/focus-mode.js', array( 'jquery' ), '1.0.0', true );
	
	// Enqueue Dashboard scripts
	wp_enqueue_script( 'pencil-cat-dashboard', get_template_directory_uri() . '/assets/js/dashboard.js', array( 'jquery' ), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'pencil_cat_lms_scripts' );


/* ==========================================================================
   2. CUSTOM POST TYPES (CPT) & TAXONOMIES REGISTRATION
   ========================================================================== */

function pencil_cat_register_cpts() {
	// 1. Courses CPT
	register_post_type( 'course', array(
		'labels'      => array(
			'name'          => __( 'Courses', 'pencil-cat-lms' ),
			'singular_name' => __( 'Course', 'pencil-cat-lms' ),
			'add_new_item'  => __( 'Add New Course', 'pencil-cat-lms' ),
			'edit_item'     => __( 'Edit Course', 'pencil-cat-lms' ),
		),
		'public'      => true,
		'has_archive' => true,
		'rewrite'     => array( 'slug' => 'courses' ),
		'supports'    => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'menu_icon'   => 'dashicons-welcome-learn-more',
		'show_in_rest'=> true,
	) );

	// 2. Lessons CPT
	register_post_type( 'lesson', array(
		'labels'      => array(
			'name'          => __( 'Lessons', 'pencil-cat-lms' ),
			'singular_name' => __( 'Lesson', 'pencil-cat-lms' ),
			'add_new_item'  => __( 'Add New Lesson', 'pencil-cat-lms' ),
			'edit_item'     => __( 'Edit Lesson', 'pencil-cat-lms' ),
		),
		'public'      => true,
		'rewrite'     => array( 'slug' => 'lessons' ),
		'supports'    => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		'menu_icon'   => 'dashicons-welcome-write-blog',
		'show_in_rest'=> true,
	) );

	// 3. Quizzes CPT
	register_post_type( 'quiz', array(
		'labels'      => array(
			'name'          => __( 'Quizzes', 'pencil-cat-lms' ),
			'singular_name' => __( 'Quiz', 'pencil-cat-lms' ),
			'add_new_item'  => __( 'Add New Quiz', 'pencil-cat-lms' ),
		),
		'public'      => true,
		'supports'    => array( 'title', 'editor' ),
		'menu_icon'   => 'dashicons-clipboard',
		'show_in_rest'=> true,
	) );

	// 4. Instructors CPT
	register_post_type( 'instructor', array(
		'labels'      => array(
			'name'          => __( 'Instructors', 'pencil-cat-lms' ),
			'singular_name' => __( 'Instructor', 'pencil-cat-lms' ),
			'add_new_item'  => __( 'Add New Instructor', 'pencil-cat-lms' ),
		),
		'public'      => true,
		'supports'    => array( 'title', 'editor', 'thumbnail' ),
		'menu_icon'   => 'dashicons-businessman',
		'show_in_rest'=> true,
	) );
}
add_action( 'init', 'pencil_cat_register_cpts' );

// Register Course Level Taxonomy & Course Category Taxonomy
function pencil_cat_register_taxonomies() {
	// Course Category (Grammar, Writing, etc.)
	register_taxonomy( 'course_category', 'course', array(
		'labels'       => array(
			'name'          => __( 'Course Categories', 'pencil-cat-lms' ),
			'singular_name' => __( 'Course Category', 'pencil-cat-lms' ),
		),
		'hierarchical' => true,
		'show_in_rest' => true,
	) );

	// Course Level (IELTS 5.5+, 6.5+, 7.5+)
	register_taxonomy( 'course_level', 'course', array(
		'labels'       => array(
			'name'          => __( 'Course Levels', 'pencil-cat-lms' ),
			'singular_name' => __( 'Course Level', 'pencil-cat-lms' ),
		),
		'hierarchical' => true,
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'pencil_cat_register_taxonomies' );


/* ==========================================================================
   3. METADATA SETUP (METABOXES FOR CUSTOM META)
   ========================================================================== */

// Add metaboxes for Courses & Lessons
function pencil_cat_add_custom_metaboxes() {
	add_meta_box( 'course_settings', __( 'Course Settings', 'pencil-cat-lms' ), 'pencil_cat_course_settings_callback', 'course', 'normal', 'high' );
	add_meta_box( 'lesson_settings', __( 'Lesson Settings', 'pencil-cat-lms' ), 'pencil_cat_lesson_settings_callback', 'lesson', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'pencil_cat_add_custom_metaboxes' );

// Callback for Course Metabox
function pencil_cat_course_settings_callback( $post ) {
	wp_nonce_field( 'save_course_settings', 'course_settings_nonce' );
	$duration = get_post_meta( $post->ID, '_course_duration', true );
	$difficulty = get_post_meta( $post->ID, '_course_difficulty', true );
	$instructor_id = get_post_meta( $post->ID, '_course_instructor', true );
	$tier = get_post_meta( $post->ID, '_course_membership_tier', true );
	
	// Instructors Query
	$instructors = get_posts( array( 'post_type' => 'instructor', 'numberposts' => -1 ) );
	?>
	<p>
		<label for="course_duration"><strong><?php _e('Course Duration (hours):', 'pencil-cat-lms'); ?></strong></label><br>
		<input type="text" id="course_duration" name="course_duration" value="<?php echo esc_attr( $duration ); ?>" class="widefat" />
	</p>
	<p>
		<label for="course_difficulty"><strong><?php _e('Difficulty Level:', 'pencil-cat-lms'); ?></strong></label><br>
		<select id="course_difficulty" name="course_difficulty" class="widefat">
			<option value="easy" <?php selected( $difficulty, 'easy' ); ?>><?php _e('Easy-peasy 🐾', 'pencil-cat-lms'); ?></option>
			<option value="medium" <?php selected( $difficulty, 'medium' ); ?>><?php _e('Medium-mew 🚀', 'pencil-cat-lms'); ?></option>
			<option value="hard" <?php selected( $difficulty, 'hard' ); ?>><?php _e('Hard-claw 🔥', 'pencil-cat-lms'); ?></option>
		</select>
	</p>
	<p>
		<label for="course_membership_tier"><strong><?php _e('Required Membership Tier:', 'pencil-cat-lms'); ?></strong></label><br>
		<select id="course_membership_tier" name="course_membership_tier" class="widefat">
			<option value="free" <?php selected( $tier, 'free' ); ?>><?php _e('Free Kitten 🐾', 'pencil-cat-lms'); ?></option>
			<option value="pro" <?php selected( $tier, 'pro' ); ?>><?php _e('Pro Tiger 🚀', 'pencil-cat-lms'); ?></option>
			<option value="vip" <?php selected( $tier, 'vip' ); ?>><?php _e('VIP Lion 👑', 'pencil-cat-lms'); ?></option>
		</select>
	</p>
	<p>
		<label for="course_instructor"><strong><?php _e('Instructor:', 'pencil-cat-lms'); ?></strong></label><br>
		<select id="course_instructor" name="course_instructor" class="widefat">
			<option value=""><?php _e('-- Select Instructor --', 'pencil-cat-lms'); ?></option>
			<?php foreach ( $instructors as $inst ) : ?>
				<option value="<?php echo esc_attr( $inst->ID ); ?>" <?php selected( $instructor_id, $inst->ID ); ?>><?php echo esc_html( $inst->post_title ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<?php
}

// Callback for Lesson Metabox
function pencil_cat_lesson_settings_callback( $post ) {
	wp_nonce_field( 'save_lesson_settings', 'lesson_settings_nonce' );
	$course_id = get_post_meta( $post->ID, '_lesson_course', true );
	$video_url = get_post_meta( $post->ID, '_lesson_video_url', true );
	$pdf_url = get_post_meta( $post->ID, '_lesson_pdf_url', true );
	$drip_days = get_post_meta( $post->ID, '_lesson_drip_days', true );

	$courses = get_posts( array( 'post_type' => 'course', 'numberposts' => -1 ) );
	?>
	<p>
		<label for="lesson_course"><strong><?php _e('Associated Course:', 'pencil-cat-lms'); ?></strong></label><br>
		<select id="lesson_course" name="lesson_course" class="widefat" required>
			<option value=""><?php _e('-- Select Course --', 'pencil-cat-lms'); ?></option>
			<?php foreach ( $courses as $c ) : ?>
				<option value="<?php echo esc_attr( $c->ID ); ?>" <?php selected( $course_id, $c->ID ); ?>><?php echo esc_html( $c->post_title ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="lesson_video_url"><strong><?php _e('Protected Video URL (Cloudflare Stream/AWS/Vimeo):', 'pencil-cat-lms'); ?></strong></label><br>
		<input type="url" id="lesson_video_url" name="lesson_video_url" value="<?php echo esc_url( $video_url ); ?>" class="widefat" />
	</p>
	<p>
		<label for="lesson_pdf_url"><strong><?php _e('PDF Materials URL:', 'pencil-cat-lms'); ?></strong></label><br>
		<input type="text" id="lesson_pdf_url" name="lesson_pdf_url" value="<?php echo esc_attr( $pdf_url ); ?>" class="widefat" />
	</p>
	<p>
		<label for="lesson_drip_days"><strong><?php _e('Content Drip (Unlock after X days from enrollment):', 'pencil-cat-lms'); ?></strong></label><br>
		<input type="number" id="lesson_drip_days" name="lesson_drip_days" value="<?php echo esc_attr( $drip_days ? $drip_days : 0 ); ?>" class="widefat" min="0" />
	</p>
	<?php
}

// Save Custom Metabox Data
function pencil_cat_save_custom_metabox_data( $post_id ) {
	// Course Meta Save
	if ( isset( $_POST['course_settings_nonce'] ) && wp_verify_nonce( $_POST['course_settings_nonce'], 'save_course_settings' ) ) {
		update_post_meta( $post_id, '_course_duration', sanitize_text_field( $_POST['course_duration'] ) );
		update_post_meta( $post_id, '_course_difficulty', sanitize_text_field( $_POST['course_difficulty'] ) );
		update_post_meta( $post_id, '_course_membership_tier', sanitize_text_field( $_POST['course_membership_tier'] ) );
		update_post_meta( $post_id, '_course_instructor', intval( $_POST['course_instructor'] ) );
	}

	// Lesson Meta Save
	if ( isset( $_POST['lesson_settings_nonce'] ) && wp_verify_nonce( $_POST['lesson_settings_nonce'], 'save_lesson_settings' ) ) {
		update_post_meta( $post_id, '_lesson_course', intval( $_POST['lesson_course'] ) );
		update_post_meta( $post_id, '_lesson_video_url', esc_url_raw( $_POST['lesson_video_url'] ) );
		update_post_meta( $post_id, '_lesson_pdf_url', sanitize_text_field( $_POST['lesson_pdf_url'] ) );
		update_post_meta( $post_id, '_lesson_drip_days', intval( $_POST['lesson_drip_days'] ) );
	}
}
add_action( 'save_post', 'pencil_cat_save_custom_metabox_data' );


/* ==========================================================================
   4. AJAX FACETED SEARCH AND FILTER ENDPOINT
   ========================================================================== */

function pencil_cat_filter_courses_ajax() {
	check_ajax_referer( 'pencil_cat_nonce', 'nonce' );

	$search_query   = isset( $_POST['search'] ) ? sanitize_text_field( $_POST['search'] ) : '';
	$categories     = isset( $_POST['categories'] ) ? array_map( 'intval', $_POST['categories'] ) : array();
	$levels         = isset( $_POST['levels'] ) ? array_map( 'intval', $_POST['levels'] ) : array();
	$difficulties   = isset( $_POST['difficulties'] ) ? array_map( 'sanitize_text_field', $_POST['difficulties'] ) : array();
	$membership_tier= isset( $_POST['tiers'] ) ? array_map( 'sanitize_text_field', $_POST['tiers'] ) : array();

	// WP_Query Args
	$args = array(
		'post_type'      => 'course',
		'posts_per_page' => 12,
		'post_status'    => 'publish',
		's'              => $search_query,
	);

	// Taxonomy Query
	$tax_query = array();
	if ( ! empty( $categories ) ) {
		$tax_query[] = array(
			'taxonomy' => 'course_category',
			'field'    => 'term_id',
			'terms'    => $categories,
			'operator' => 'IN',
		);
	}
	if ( ! empty( $levels ) ) {
		$tax_query[] = array(
			'taxonomy' => 'course_level',
			'field'    => 'term_id',
			'terms'    => $levels,
			'operator' => 'IN',
		);
	}
	if ( count( $tax_query ) > 1 ) {
		$tax_query['relation'] = 'AND';
	}
	if ( ! empty( $tax_query ) ) {
		$args['tax_query'] = $tax_query;
	}

	// Meta Query (Difficulty, Membership Tier)
	$meta_query = array();
	if ( ! empty( $difficulties ) ) {
		$meta_query[] = array(
			'key'     => '_course_difficulty',
			'value'   => $difficulties,
			'compare' => 'IN',
		);
	}
	if ( ! empty( $membership_tier ) ) {
		$meta_query[] = array(
			'key'     => '_course_membership_tier',
			'value'   => $membership_tier,
			'compare' => 'IN',
		);
	}
	if ( count( $meta_query ) > 1 ) {
		$meta_query['relation'] = 'AND';
	}
	if ( ! empty( $meta_query ) ) {
		$args['meta_query'] = $meta_query;
	}

	$query = new WP_Query( $args );
	$html  = '';

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			
			$difficulty = get_post_meta( get_the_ID(), '_course_difficulty', true );
			$tier       = get_post_meta( get_the_ID(), '_course_membership_tier', true );
			$duration   = get_post_meta( get_the_ID(), '_course_duration', true );
			
			// Format difficulty label
			$diff_label = 'Easy-peasy 🐾';
			if ( $difficulty == 'medium' ) { $diff_label = 'Medium-mew 🚀'; }
			elseif ( $difficulty == 'hard' ) { $diff_label = 'Hard-claw 🔥'; }

			// Format tier ribbon label
			$tier_label = strtoupper($tier);

			$html .= '
			<div class="course-card-wrapper">
				<div class="sketch-card ' . ($tier == 'vip' ? 'sketch-card-double' : '') . '">
					<div class="ribbon ' . esc_attr($tier) . '">' . esc_html($tier_label) . '</div>
					' . (has_post_thumbnail() ? '<div class="course-thumb" style="border-bottom: 2px solid var(--charcoal); margin: -20px -20px 15px -20px; overflow:hidden;"><a href="' . get_permalink() . '">' . get_the_post_thumbnail(get_the_ID(), 'medium', array('style'=>'width:100%; height:180px; object-fit:cover;')) . '</a></div>' : '') . '
					<span class="paw-badge">' . esc_html($diff_label) . '</span>
					<h3 style="margin: 10px 0;"><a href="' . get_permalink() . '" style="color:var(--charcoal); text-decoration:none;">' . get_the_title() . '</a></h3>
					<p style="font-size:0.9rem; color:var(--pencil-gray); margin-bottom: 15px;">' . wp_trim_words(get_the_excerpt(), 15) . '</p>
					<div style="display:flex; justify-content:space-between; align-items:center; font-family:var(--font-hand); font-size:1.1rem;">
						<span>⏱️ ' . esc_html($duration) . ' hrs</span>
						<a href="' . get_permalink() . '" class="sketch-btn success" style="font-size:0.95rem; padding: 4px 12px;">Study 🐾</a>
					</div>
				</div>
			</div>';
		}
		wp_reset_postdata();
	} else {
		$html = '
		<div style="grid-column: 1 / -1; text-align: center; padding: 40px; font-family: var(--font-hand); font-size: 1.5rem;">
			😿 No courses found matching your criteria. Try shaking the toy!
		</div>';
	}

	wp_send_json_success( array(
		'html'  => $html,
		'count' => $query->found_posts,
	) );
}
add_action( 'wp_ajax_filter_courses', 'pencil_cat_filter_courses_ajax' );
add_action( 'wp_ajax_nopriv_filter_courses', 'pencil_cat_filter_courses_ajax' );


/* ==========================================================================
   5. PROGRESS TRACKING & GAMIFICATION ENGINE
   ========================================================================== */

// Handle complete lesson AJAX
function pencil_cat_complete_lesson_ajax() {
	check_ajax_referer( 'pencil_cat_nonce', 'nonce' );

	if ( ! is_user_logged_in() ) {
		wp_send_json_error( array( 'message' => 'Not logged in' ) );
	}

	$user_id   = get_current_user_id();
	$lesson_id = isset( $_POST['lesson_id'] ) ? intval( $_POST['lesson_id'] ) : 0;
	$course_id = get_post_meta( $lesson_id, '_lesson_course', true );

	if ( ! $lesson_id || ! $course_id ) {
		wp_send_json_error( array( 'message' => 'Invalid lesson or course' ) );
	}

	// 1. Update completed lessons in user meta
	$completed = get_user_meta( $user_id, '_ielts_completed_lessons', true );
	if ( ! is_array( $completed ) ) {
		$completed = array();
	}

	$is_new_completion = ! in_array( $lesson_id, $completed );

	if ( $is_new_completion ) {
		$completed[] = $lesson_id;
		update_user_meta( $user_id, '_ielts_completed_lessons', $completed );

		// 2. Add points for gamification (50 points per lesson completed)
		$points = intval( get_user_meta( $user_id, 'ielts_points', true ) );
		$points += 50;
		update_user_meta( $user_id, 'ielts_points', $points );

		// 3. Award badges check
		$badges = get_user_meta( $user_id, 'ielts_badges', true );
		if ( ! is_array( $badges ) ) {
			$badges = array();
		}
		
		$new_badge = '';
		$completed_count = count( $completed );
		
		if ( $completed_count >= 1 && ! in_array( 'ielts_kitten', $badges ) ) {
			$badges[] = 'ielts_kitten';
			$new_badge = 'IELTS Kitten 🐱 (First lesson completed!)';
		}
		if ( $points >= 200 && ! in_array( 'tuna_connoisseur', $badges ) ) {
			$badges[] = 'tuna_connoisseur';
			$new_badge = 'Tuna Connoisseur 🐟 (Earned 200 points!)';
		}
		if ( $completed_count >= 5 && ! in_array( 'reading_lion', $badges ) ) {
			$badges[] = 'reading_lion';
			$new_badge = 'Reading Lion 🦁 (Completed 5 lessons!)';
		}
		
		if ( ! empty( $new_badge ) ) {
			update_user_meta( $user_id, 'ielts_badges', $badges );
		}
	}

	// Calculate current progress for this course
	$lessons_query = new WP_Query( array(
		'post_type'      => 'lesson',
		'posts_per_page' => -1,
		'meta_key'       => '_lesson_course',
		'meta_value'     => $course_id,
		'fields'         => 'ids',
	) );
	
	$total_lessons = count( $lessons_query->posts );
	$course_completed = array_intersect( $lessons_query->posts, $completed );
	$completed_count_in_course = count( $course_completed );
	
	$progress = $total_lessons > 0 ? round( ( $completed_count_in_course / $total_lessons ) * 100 ) : 0;

	// Check if course completed, unlock Certificate
	$certificate_unlocked = false;
	if ( $progress >= 100 ) {
		$unlocked_certificates = get_user_meta( $user_id, '_ielts_certificates', true );
		if ( ! is_array( $unlocked_certificates ) ) {
			$unlocked_certificates = array();
		}
		if ( ! in_array( $course_id, $unlocked_certificates ) ) {
			$unlocked_certificates[] = $course_id;
			update_user_meta( $user_id, '_ielts_certificates', $unlocked_certificates );
			
			// Award IELTS Master Badge
			$badges = get_user_meta( $user_id, 'ielts_badges', true );
			if ( ! in_array( 'ielts_master_cat', $badges ) ) {
				$badges[] = 'ielts_master_cat';
				update_user_meta( $user_id, 'ielts_badges', $badges );
				$new_badge = 'IELTS Master Cat 🎓 (Graduated from a course!)';
			}
			$certificate_unlocked = true;
		}
	}

	wp_send_json_success( array(
		'completed_count' => count( $completed ),
		'course_progress' => $progress,
		'points'          => get_user_meta( $user_id, 'ielts_points', true ),
		'new_badge'       => $new_badge,
		'cert_unlocked'   => $certificate_unlocked,
	) );
}
add_action( 'wp_ajax_mark_lesson_complete', 'pencil_cat_complete_lesson_ajax' );


/* ==========================================================================
   6. MEMBERSHIP TIER ACCESS LOCKS & CONTENT DRIPPING
   ========================================================================== */

// Get current user membership tier
function pencil_cat_get_user_tier( $user_id = 0 ) {
	if ( ! $user_id ) {
		$user_id = get_current_user_id();
	}
	if ( ! $user_id ) {
		return 'free'; // default
	}
	
	// Can be linked to WooCommerce Subscription role or PMPro tier.
	// For simulation, we store the tier in user meta
	$tier = get_user_meta( $user_id, '_membership_tier', true );
	return $tier ? $tier : 'free';
}

// Redirect or block unauthorized access to Course details and Lessons
function pencil_cat_check_membership_access() {
	if ( is_singular( 'course' ) || is_singular( 'lesson' ) ) {
		$post_id = get_the_ID();
		
		// Determine course ID
		if ( is_singular( 'lesson' ) ) {
			$course_id = get_post_meta( $post_id, '_lesson_course', true );
		} else {
			$course_id = $post_id;
		}

		$required_tier = get_post_meta( $course_id, '_course_membership_tier', true );
		if ( ! $required_tier ) {
			$required_tier = 'free';
		}

		$user_tier = pencil_cat_get_user_tier();

		// Access mapping hierarchy: free < pro < vip
		$tier_values = array( 'free' => 1, 'pro' => 2, 'vip' => 3 );
		$req_val = isset( $tier_values[$required_tier] ) ? $tier_values[$required_tier] : 1;
		$user_val = isset( $tier_values[$user_tier] ) ? $tier_values[$user_tier] : 1;

		if ( $user_val < $req_val ) {
			// Redirect or show lock block
			wp_die( 
				'<div style="text-align:center; padding: 40px; font-family:\'Comic Neue\', sans-serif;">
					<h1 style="font-size:3rem; margin-bottom:10px;">🔒 Locked Content!</h1>
					<p style="font-size:1.3rem;">Oops! This course is reserved for <strong>' . strtoupper($required_tier) . '</strong> users.</p>
					<p style="font-size:1.1rem; color:#666;">Your current rank is only <strong>' . strtoupper($user_tier) . '</strong>.</p>
					<p><a href="' . home_url('/membership') . '" style="display:inline-block; margin-top:20px; padding:10px 20px; background:#ffb7b2; border:3px solid #333; text-decoration:none; color:#333; font-weight:bold; border-radius:5px; box-shadow:4px 4px 0 #333;">Upgrade Membership Tier Now! 🐾</a></p>
				 </div>', 
				'Access Restricted', 
				array( 'response' => 403 ) 
			);
		}

		// Content Dripping Schedule check for lessons
		if ( is_singular( 'lesson' ) && is_user_logged_in() ) {
			$drip_days = intval( get_post_meta( $post_id, '_lesson_drip_days', true ) );
			if ( $drip_days > 0 ) {
				$user_id = get_current_user_id();
				// Simulation: Check when user enrolled. Store in user meta
				$enroll_date = get_user_meta( $user_id, '_enroll_date_' . $course_id, true );
				if ( ! $enroll_date ) {
					// Enrolled just now for mock demo
					$enroll_date = time();
					update_user_meta( $user_id, '_enroll_date_' . $course_id, $enroll_date );
				}

				$days_passed = floor( ( time() - $enroll_date ) / 86400 );
				if ( $days_passed < $drip_days ) {
					$days_remaining = $drip_days - $days_passed;
					wp_die( 
						'<div style="text-align:center; padding: 40px; font-family:\'Comic Neue\', sans-serif;">
							<h1 style="font-size:3rem; margin-bottom:10px;">⏳ Content Dripping...</h1>
							<p style="font-size:1.3rem;">This lesson is locked. It will open in <strong>' . $days_remaining . ' more day(s)</strong>.</p>
							<p style="font-size:1.1rem; color:#666;">We drip content weekly to prevent kitten burnouts! Keep studying past modules.</p>
							<p><a href="' . get_permalink($course_id) . '" style="display:inline-block; margin-top:20px; padding:10px 20px; background:#bce3e6; border:3px solid #333; text-decoration:none; color:#333; font-weight:bold; border-radius:5px; box-shadow:4px 4px 0 #333;">Go back to Course Outline 🐾</a></p>
						 </div>', 
						'Content Locked', 
						array( 'response' => 403 ) 
					);
				}
			}
		}
	}
}
add_action( 'template_redirect', 'pencil_cat_check_membership_access' );


/* ==========================================================================
   7. SECURITY & VIDEO WATERMARK helper
   ========================================================================== */

// Secure AWS URL Signature or Cloudflare Token simulation
function pencil_cat_get_secure_video_token( $video_url ) {
	if ( empty( $video_url ) ) {
		return '';
	}
	
	// Create secure token signature using SHA256 containing expiration and IP check
	$expiration = time() + 7200; // 2 hours validity
	$user_ip    = $_SERVER['REMOTE_ADDR'];
	$secret_key = 'cat_nip_security_token';
	
	$signature = hash_hmac( 'sha256', $video_url . $expiration . $user_ip, $secret_key );
	
	return add_query_arg( array(
		'expires' => $expiration,
		'token'   => $signature
	), $video_url );
}


/* ==========================================================================
   8. CACHE BYPASSING & SEO SCHEMA INTEGRATION
   ========================================================================== */

// Bypass page caching plugins (W3 Total Cache, Varnish, Redis) for logged in dashboard/lessons
function pencil_cat_bypass_caching() {
	if ( is_user_logged_in() && ( is_page_template( 'page-dashboard.php' ) || is_singular( 'lesson' ) ) ) {
		// Send HTTP headers to prevent Varnish/Redis page caching
		nocache_headers();
		
		// Disable WP Super Cache & W3 Total Cache constants if active
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true );
		}
	}
}
add_action( 'send_headers', 'pencil_cat_bypass_caching' );

// Inject Course Schema & Review Schema (JSON-LD) into headers
function pencil_cat_seo_schema_markup() {
	if ( is_singular( 'course' ) ) {
		global $post;
		$course_id = $post->ID;
		$difficulty = get_post_meta( $course_id, '_course_difficulty', true );
		$duration = get_post_meta( $course_id, '_course_duration', true );
		$excerpt = get_the_excerpt( $course_id );
		
		// Map difficulty labels for Schema.org
		$schema_difficulty = 'Beginner';
		if ( $difficulty == 'medium' ) { $schema_difficulty = 'Intermediate'; }
		elseif ( $difficulty == 'hard' ) { $schema_difficulty = 'Advanced'; }

		// Fetch lessons count
		$lessons = get_posts( array(
			'post_type' => 'lesson',
			'meta_key'  => '_lesson_course',
			'meta_value'=> $course_id,
			'numberposts'=> -1
		) );
		$lessons_count = count($lessons);

		$schema = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Course',
			'name'        => get_the_title( $course_id ),
			'description' => esc_html( $excerpt ),
			'provider'    => array(
				'@type'  => 'Organization',
				'name'   => 'Pencil Cat IELTS Academy',
				'sameAs' => home_url()
			),
			'hasCourseInstance' => array(
				'@type'            => 'CourseInstance',
				'courseMode'       => 'online',
				'duration'         => 'PT' . intval($duration) . 'H',
				'courseWorkload'   => 'PT' . intval($duration) . 'H',
			),
			'educationalLevel' => $schema_difficulty,
			'numberOfLessons' => $lessons_count,
			// Aggregated Mock Reviews for schema
			'aggregateRating' => array(
				'@type'       => 'AggregateRating',
				'ratingValue' => '4.9',
				'reviewCount' => '42'
			)
		);

		echo "\n" . '<!-- Pencil Cat IELTS LMS Schema Markup -->' . "\n";
		echo '<script type="application/ld+json">' . json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . '</script>' . "\n";
	}
}
add_action( 'wp_head', 'pencil_cat_seo_schema_markup' );


/* ==========================================================================
   9. AUTHENTICATION & ACCOUNT MANAGEMENT SYSTEM
   ========================================================================== */

// 9a. Register custom user roles on theme activation
function pencil_cat_register_roles() {
	// Add custom membership roles
	add_role( 'ielts_free', __('Free Kitten', 'pencil-cat-lms'), array(
		'read' => true,
	) );
	add_role( 'ielts_pro', __('Pro Tiger', 'pencil-cat-lms'), array(
		'read' => true,
		'upload_files' => true,
	) );
	add_role( 'ielts_vip', __('VIP Lion', 'pencil-cat-lms'), array(
		'read' => true,
		'upload_files' => true,
	) );
	add_role( 'ielts_instructor', __('Instructor', 'pencil-cat-lms'), array(
		'read' => true,
		'upload_files' => true,
		'edit_posts' => true,
		'publish_posts' => true,
	) );
}
add_action( 'after_switch_theme', 'pencil_cat_register_roles' );

// 9b. Enqueue auth stylesheet
function pencil_cat_auth_styles() {
	wp_enqueue_style( 'pencil-cat-auth', get_template_directory_uri() . '/assets/css/auth.css', array( 'pencil-cat-style' ), '1.0.0' );
}
add_action( 'wp_enqueue_scripts', 'pencil_cat_auth_styles' );

// 9c. Redirect wp-login.php to custom login page
function pencil_cat_redirect_login_page() {
	$login_page = home_url( '/login' );
	$page_viewed = basename( $_SERVER['REQUEST_URI'] );

	if ( $page_viewed == 'wp-login.php' && $_SERVER['REQUEST_METHOD'] == 'GET' ) {
		wp_redirect( $login_page );
		exit;
	}
}
add_action( 'init', 'pencil_cat_redirect_login_page' );

// 9d. Redirect after logout
function pencil_cat_redirect_after_logout() {
	wp_redirect( home_url( '/login?logged_out=true' ) );
	exit;
}
add_action( 'wp_logout', 'pencil_cat_redirect_after_logout' );

// 9e. Redirect failed login back to custom page
function pencil_cat_login_failed() {
	wp_redirect( home_url( '/login?login=failed' ) );
	exit;
}
add_action( 'wp_login_failed', 'pencil_cat_login_failed' );

// 9f. AJAX: Custom Registration Handler
function pencil_cat_ajax_register() {
	check_ajax_referer( 'pencil_cat_nonce', 'nonce' );

	$name     = sanitize_text_field( $_POST['name'] );
	$email    = sanitize_email( $_POST['email'] );
	$password = $_POST['password'];
	$phone    = sanitize_text_field( $_POST['phone'] );
	$tier     = sanitize_text_field( $_POST['tier'] );

	// Validation
	if ( empty( $name ) || strlen( $name ) < 2 ) {
		wp_send_json_error( array( 'message' => 'Name must be at least 2 characters.' ) );
	}
	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => 'Please enter a valid email address.' ) );
	}
	if ( email_exists( $email ) ) {
		wp_send_json_error( array( 'message' => 'This email is already registered.' ) );
	}
	if ( strlen( $password ) < 8 ) {
		wp_send_json_error( array( 'message' => 'Password must be at least 8 characters.' ) );
	}

	// Create WordPress user
	$role_map = array(
		'free' => 'ielts_free',
		'pro'  => 'ielts_pro',
		'vip'  => 'ielts_vip',
	);
	$role = isset( $role_map[ $tier ] ) ? $role_map[ $tier ] : 'ielts_free';

	$user_id = wp_create_user( $email, $password, $email );

	if ( is_wp_error( $user_id ) ) {
		wp_send_json_error( array( 'message' => $user_id->get_error_message() ) );
	}

	// Update user meta
	wp_update_user( array( 'ID' => $user_id, 'display_name' => $name, 'role' => $role ) );
	update_user_meta( $user_id, '_membership_tier', $tier );
	update_user_meta( $user_id, '_phone_number', $phone );
	update_user_meta( $user_id, 'ielts_points', 0 );
	update_user_meta( $user_id, 'ielts_badges', array() );

	// Auto-login after registration
	wp_set_current_user( $user_id );
	wp_set_auth_cookie( $user_id, true );

	wp_send_json_success( array(
		'message'  => 'Account created successfully!',
		'redirect' => home_url( '/dashboard' ),
	) );
}
add_action( 'wp_ajax_nopriv_pencil_cat_register', 'pencil_cat_ajax_register' );

// 9g. AJAX: Custom Login Handler
function pencil_cat_ajax_login() {
	check_ajax_referer( 'pencil_cat_nonce', 'nonce' );

	$email    = sanitize_email( $_POST['email'] );
	$password = $_POST['password'];
	$remember = isset( $_POST['remember'] ) && $_POST['remember'] === 'true';

	$user = wp_authenticate( $email, $password );

	if ( is_wp_error( $user ) ) {
		wp_send_json_error( array( 'message' => 'Invalid email or password. Check your credentials!' ) );
	}

	wp_set_current_user( $user->ID );
	wp_set_auth_cookie( $user->ID, $remember );

	wp_send_json_success( array(
		'message'  => 'Welcome back, ' . $user->display_name . '!',
		'redirect' => home_url( '/dashboard' ),
	) );
}
add_action( 'wp_ajax_nopriv_pencil_cat_login', 'pencil_cat_ajax_login' );

// 9h. AJAX: Update Profile
function pencil_cat_ajax_update_profile() {
	check_ajax_referer( 'pencil_cat_nonce', 'nonce' );

	if ( ! is_user_logged_in() ) {
		wp_send_json_error( array( 'message' => 'Not authenticated.' ) );
	}

	$user_id = get_current_user_id();
	$name    = sanitize_text_field( $_POST['name'] );
	$email   = sanitize_email( $_POST['email'] );
	$phone   = sanitize_text_field( $_POST['phone'] );
	$target  = sanitize_text_field( $_POST['ielts_target'] );
	$bio     = sanitize_textarea_field( $_POST['bio'] );

	// Update core user data
	wp_update_user( array(
		'ID'           => $user_id,
		'display_name' => $name,
		'user_email'   => $email,
		'description'  => $bio,
	) );

	update_user_meta( $user_id, '_phone_number', $phone );
	update_user_meta( $user_id, '_ielts_target', $target );

	wp_send_json_success( array( 'message' => 'Profile updated successfully!' ) );
}
add_action( 'wp_ajax_pencil_cat_update_profile', 'pencil_cat_ajax_update_profile' );

// 9i. AJAX: Change Password
function pencil_cat_ajax_change_password() {
	check_ajax_referer( 'pencil_cat_nonce', 'nonce' );

	if ( ! is_user_logged_in() ) {
		wp_send_json_error( array( 'message' => 'Not authenticated.' ) );
	}

	$user_id     = get_current_user_id();
	$user        = get_user_by( 'id', $user_id );
	$current     = $_POST['current_password'];
	$new_pass    = $_POST['new_password'];

	// Verify current password
	if ( ! wp_check_password( $current, $user->user_pass, $user_id ) ) {
		wp_send_json_error( array( 'message' => 'Current password is incorrect.' ) );
	}

	if ( strlen( $new_pass ) < 8 ) {
		wp_send_json_error( array( 'message' => 'New password must be at least 8 characters.' ) );
	}

	wp_set_password( $new_pass, $user_id );

	// Re-authenticate so the user stays logged in
	wp_set_current_user( $user_id );
	wp_set_auth_cookie( $user_id, true );

	wp_send_json_success( array( 'message' => 'Password changed successfully!' ) );
}
add_action( 'wp_ajax_pencil_cat_change_password', 'pencil_cat_ajax_change_password' );

// 9j. AJAX: Upgrade Membership Tier
function pencil_cat_ajax_upgrade_tier() {
	check_ajax_referer( 'pencil_cat_nonce', 'nonce' );

	if ( ! is_user_logged_in() ) {
		wp_send_json_error( array( 'message' => 'Not authenticated.' ) );
	}

	$user_id  = get_current_user_id();
	$new_tier = sanitize_text_field( $_POST['tier'] );

	$role_map = array(
		'free' => 'ielts_free',
		'pro'  => 'ielts_pro',
		'vip'  => 'ielts_vip',
	);

	if ( ! isset( $role_map[ $new_tier ] ) ) {
		wp_send_json_error( array( 'message' => 'Invalid membership tier.' ) );
	}

	$user = new WP_User( $user_id );
	$user->set_role( $role_map[ $new_tier ] );
	update_user_meta( $user_id, '_membership_tier', $new_tier );

	wp_send_json_success( array( 'message' => 'Upgraded to ' . strtoupper( $new_tier ) . '!' ) );
}
add_action( 'wp_ajax_pencil_cat_upgrade_tier', 'pencil_cat_ajax_upgrade_tier' );

// 9k. AJAX: Delete Account
function pencil_cat_ajax_delete_account() {
	check_ajax_referer( 'pencil_cat_nonce', 'nonce' );

	if ( ! is_user_logged_in() ) {
		wp_send_json_error( array( 'message' => 'Not authenticated.' ) );
	}

	$user_id = get_current_user_id();

	// Prevent admin deletion
	if ( user_can( $user_id, 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => 'Admin accounts cannot be self-deleted.' ) );
	}

	require_once( ABSPATH . 'wp-admin/includes/user.php' );
	wp_delete_user( $user_id );

	wp_send_json_success( array(
		'message'  => 'Account deleted permanently.',
		'redirect' => home_url( '/' ),
	) );
}
add_action( 'wp_ajax_pencil_cat_delete_account', 'pencil_cat_ajax_delete_account' );

// 9l. AJAX: Forgot Password (send reset link)
function pencil_cat_ajax_forgot_password() {
	check_ajax_referer( 'pencil_cat_nonce', 'nonce' );

	$email = sanitize_email( $_POST['email'] );
	$user  = get_user_by( 'email', $email );

	if ( ! $user ) {
		// Don't reveal whether email exists for security
		wp_send_json_success( array( 'message' => 'If an account exists with that email, a reset link has been sent.' ) );
	}

	$reset_key = get_password_reset_key( $user );
	if ( is_wp_error( $reset_key ) ) {
		wp_send_json_error( array( 'message' => 'Could not generate reset key.' ) );
	}

	$reset_url = home_url( '/reset-password?key=' . $reset_key . '&login=' . rawurlencode( $user->user_login ) );

	// Send email
	$subject = '[Pencil Cat IELTS] Password Reset Request 🐾';
	$message = sprintf(
		"Hi %s,\n\nClick the link below to reset your password:\n%s\n\nThis link expires in 24 hours.\n\n🐾 Pencil Cat IELTS Academy",
		$user->display_name,
		$reset_url
	);

	wp_mail( $email, $subject, $message );

	wp_send_json_success( array( 'message' => 'If an account exists with that email, a reset link has been sent.' ) );
}
add_action( 'wp_ajax_nopriv_pencil_cat_forgot_password', 'pencil_cat_ajax_forgot_password' );
