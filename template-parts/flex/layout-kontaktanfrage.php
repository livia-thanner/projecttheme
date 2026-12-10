<?php
$message = get_sub_field('message') ?: 'Übrigens, falls du Lust hast 2027 als Künstler*in dabei zu sein, oder neue kreative Anregungen für das Festival hast, dann DRAU dich und schreib uns einfach an.';
$button_label = get_sub_field('button_label') ?: 'Kontakt';
$contact_url = '';

foreach (get_pages(['post_status' => 'publish']) as $page) {
  $page_title = trim(wp_strip_all_tags(get_the_title($page)));

  if ($page->post_name === 'kontakt' || strcasecmp($page_title, 'Kontakt') === 0) {
    $contact_url = get_permalink($page);
    break;
  }
}

if (!$contact_url) {
  $menu_locations = get_nav_menu_locations();
  $main_menu_id = $menu_locations['menu-main'] ?? 0;
  $menu_items = $main_menu_id ? wp_get_nav_menu_items($main_menu_id) : false;

  if (is_array($menu_items)) {
    foreach ($menu_items as $menu_item) {
      if (strcasecmp(trim(wp_strip_all_tags($menu_item->title)), 'Kontakt') === 0) {
        $contact_url = $menu_item->url;
        break;
      }
    }
  }
}
?>
<div class="kontaktanfrage__content">
  <p class="kontaktanfrage__message"><?php echo nl2br(esc_html($message)); ?></p>
  <?php if ($contact_url) : ?>
    <a class="kontaktanfrage__button" href="<?php echo esc_url($contact_url); ?>">
      <?php echo esc_html($button_label); ?>
    </a>
  <?php elseif (current_user_can('edit_pages')) : ?>
    <p class="kontaktanfrage__error" role="alert"><?php esc_html_e('Die Kontaktseite konnte nicht gefunden werden.', 'projecttheme'); ?></p>
  <?php endif; ?>
</div>
