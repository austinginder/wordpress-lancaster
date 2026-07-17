<?php
/**
 * Generic fallback template.
 */

get_header();
?>

<main id="top" class="wpl-container wpl-section">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class(); ?> style="margin-bottom:48px">
				<h1 class="wpl-h2"><a href="<?php the_permalink(); ?>" style="text-decoration:none;color:inherit"><?php the_title(); ?></a></h1>
				<div style="font-size:17px;line-height:1.65;color:var(--body-color)"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<h1 class="wpl-h2">Nothing here yet</h1>
		<p style="color:var(--body-color)">Head back to the <a href="<?php echo esc_url( home_url( '/' ) ); ?>">homepage</a>.</p>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
