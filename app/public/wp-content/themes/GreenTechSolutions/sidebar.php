<aside class="sidebar" role="complementary">
  <?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
    <?php dynamic_sidebar( 'sidebar-1' ); ?>
  <?php else: ?>
    <section class="widget">
      <h3 class="widget-title">About</h3>
      <p>This is a demo sidebar. Add widgets from the WordPress admin under Appearance → Widgets.</p>
    </section>
  <?php endif; ?>
</aside>
