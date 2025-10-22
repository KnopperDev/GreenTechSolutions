<?php

/**
 * The sidebar containing the main widget area
 */

if (! is_active_sidebar('sidebar-1')) {
  // Fallback content when no widgets are active
?>
  <aside id="sidebar" class="4u">
    <section class="widget">
      <h3 class="widget-title"><?php _e('Sidebar', 'greentech'); ?></h3>
      <p><?php _e('Voeg widgets toe via Weergave > Widgets of Weergave > Blokken.', 'greentech'); ?></p>
    </section>
  </aside>
<?php
  return;
}

?>
<aside id="sidebar" class="4u">
  <?php dynamic_sidebar('sidebar-1'); ?>
</aside>