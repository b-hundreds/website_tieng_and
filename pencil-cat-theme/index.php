<?php
/**
 * The main template file
 *
 * @package Pencil_Cat_LMS
 */

get_header();
?>

<main id="primary" class="site-main">
	<div class="notebook-page">
		<?php
		if ( have_posts() ) :
			if ( is_home() && ! is_front_page() ) :
				?>
				<header>
					<h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
				</header>
				<?php
			endif;

			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'sketch-card' ); ?> style="margin-bottom: 30px;">
					<h2 class="entry-title" style="margin-bottom:10px;">
						<a href="<?php the_permalink(); ?>" style="text-decoration:none; color:var(--charcoal);"><?php the_title(); ?></a>
					</h2>
					<div class="entry-content">
						<?php the_excerpt(); ?>
					</div>
					<a href="<?php the_permalink(); ?>" class="sketch-btn" style="margin-top: 15px;">Read More 🐾</a>
				</article>
				<?php
			endwhile;

			the_posts_navigation();
		else :
			?>
			<p><?php esc_html_e( 'Nothing found! Time to play with a cardboard box.', 'pencil-cat-lms' ); ?></p>
			<?php
		endif;
		?>
	</div>
</main>

<?php
get_footer();
