<!DOCTYPE HTML>
<html>

<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
	<title><?php bloginfo('name'); ?><?php wp_title('|'); ?></title>
	<?php /* Styles are enqueued via functions.php */ ?>
	<?php wp_head(); ?>
</head>

<body class="single is-preload">

	<!-- Wrapper -->
	<div id="wrapper">

		<!-- Header -->
		<header id="header">
			<h1><a href="index.html">GreenTech Solutions</a></h1>
			<nav class="links">
				<ul>
					<li><a href="#">Lorem</a></li>
					<li><a href="#">Ipsum</a></li>
					<li><a href="#">Feugiat</a></li>
					<li><a href="#">Tempus</a></li>
					<li><a href="#">Adipiscing</a></li>
				</ul>
			</nav>
			<nav class="main">
				<ul>
					<li class="search">
						<a class="fa-search" href="#search">Search</a>
						<form id="search" method="get" action="#">
							<input type="text" name="query" placeholder="Search" />
						</form>
					</li>
					<li class="menu">
						<a class="fa-bars" href="#menu">Menu</a>
					</li>
				</ul>
			</nav>
		</header>

		<!-- Menu -->
		<section id="menu">

			<!-- Search -->
			<section>
				<form class="search" method="get" action="#">
					<input type="text" name="query" placeholder="Search" />
				</form>
			</section>

			<!-- Links -->
			<section>
				<ul class="links">
					<li>
						<a href="#">
							<h3>Lorem ipsum</h3>
							<p>Feugiat tempus veroeros dolor</p>
						</a>
					</li>
					<li>
						<a href="#">
							<h3>Dolor sit amet</h3>
							<p>Sed vitae justo condimentum</p>
						</a>
					</li>
					<li>
						<a href="#">
							<h3>Feugiat veroeros</h3>
							<p>Phasellus sed ultricies mi congue</p>
						</a>
					</li>
					<li>
						<a href="#">
							<h3>Etiam sed consequat</h3>
							<p>Porta lectus amet ultricies</p>
						</a>
					</li>
				</ul>
			</section>

			<!-- Actions -->
			<section>
				<ul class="actions stacked">
					<li><a href="#" class="button large fit">Log In</a></li>
				</ul>
			</section>

		</section>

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

		<!-- Footer -->
		<section id="footer">
			<ul class="icons">
				<li><a href="#" class="icon brands fa-twitter"><span class="label">Twitter</span></a></li>
				<li><a href="#" class="icon brands fa-facebook-f"><span class="label">Facebook</span></a></li>
				<li><a href="#" class="icon brands fa-instagram"><span class="label">Instagram</span></a></li>
				<li><a href="#" class="icon solid fa-rss"><span class="label">RSS</span></a></li>
				<li><a href="#" class="icon solid fa-envelope"><span class="label">Email</span></a></li>
			</ul>
			<p class="copyright">&copy; Untitled.</p>
		</section>

	</div>

	<!-- Scripts -->
	<?php wp_footer(); ?>

</body>

</html>