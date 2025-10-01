<?php get_header() ?>

<div id="wrapper">

  <body class="single is-preload">
    <div id="main">
      <?php
      while (have_posts()) {
        the_post()
      ?>
        <article class="post">
          <header>
            <div class="title">
              <h2><a href="#"><?php the_title() ?></a></h2>
              <p>Lorem ipsum dolor amet nullam consequat etiam feugiat</p>
            </div>
            <div class="meta">
              <time class="published" datetime="2015-11-01">November 1, 2015</time>
              <a href="#" class="author"><span class="name">Jane Doe</span><img src="images/avatar.jpg" alt="" /></a>
            </div>
          </header>
          <span class="image featured"><img src="images/pic01.jpg" alt="" /></span>
          <p><?php the_content() ?></p>
          <footer>
            <ul class="stats">
              <li><a href="#">General</a></li>
              <li><a href="#" class="icon solid fa-heart">28</a></li>
              <li><a href="#" class="icon solid fa-comment">128</a></li>
            </ul>
          </footer>
        </article>
      <?php
      }
      ?>
    </div>

</div>
</body>

<?php get_footer() ?>

?>