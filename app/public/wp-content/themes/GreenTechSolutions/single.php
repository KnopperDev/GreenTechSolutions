<?php

/**
 * The template for displaying single posts
 */
get_header();
?>

<!-- Main -->
<div id="main">

	<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

			<article <?php post_class('post'); ?>>
				<header>
					<div class="title">
						<h2><?php the_title(); ?></h2>
						<?php if (get_the_excerpt()) : ?><p><?php the_excerpt(); ?></p><?php endif; ?>
					</div>
					<div class="meta">
						<time class="published" datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
						<a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>" class="author"><span class="name"><?php the_author(); ?></span>
							<?php if (has_post_thumbnail()) : the_post_thumbnail('thumbnail');
							else: ?><img src="<?php echo esc_url(get_template_directory_uri() . '/images/avatar.jpg'); ?>" alt="" /><?php endif; ?>
						</a>
					</div>
				</header>

				<?php if (has_post_thumbnail()) : ?>
					<span class="image featured"><?php the_post_thumbnail('large'); ?></span>
				<?php endif; ?>

				<?php the_content(); ?>

				<footer>
					<ul class="stats">
						<li><?php the_category(', '); ?></li>
						<li><a href="#" class="icon solid fa-heart"><?php echo get_post_meta(get_the_ID(), 'likes', true) ?: '0'; ?></a></li>
						<li><a href="#comments" class="icon solid fa-comment"><?php echo get_comments_number(); ?></a></li>
					</ul>
				</footer>
			</article>

		<?php endwhile;
	else: ?>

		<p><?php esc_html_e('Sorry, no posts matched your criteria.', 'greentech'); ?></p>

	<?php endif; ?>

</div>
<?php get_sidebar(); ?>

<?php get_footer(); ?>