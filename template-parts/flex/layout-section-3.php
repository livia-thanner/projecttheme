<?php
$raw_images = get_sub_field('images');
$heading    = get_sub_field('heading') ?: 'Mehr Einblicke...';
$closing    = get_sub_field('closing_text') ?: '...gefällig?';
$images     = [];

if (is_array($raw_images)) {
  foreach ($raw_images as $image_id) {
    $image_id = (int) $image_id;

    if ($image_id > 0) {
      $images[] = $image_id;
    }
  }
}

if (!$images) {
  return;
}
?>
<h2 class="section-3__heading"><?php echo esc_html($heading); ?></h2>
<ul class="section-3__gallery" aria-label="<?php echo esc_attr__('Image gallery', 'projecttheme'); ?>" tabindex="0">
  <?php foreach ($images as $image_id): ?>
    <li class="section-3__slide">
      <?php
      echo wp_get_attachment_image(
        $image_id,
        'large',
        false,
        [
          'class' => 'section-3__image',
          'loading' => 'lazy',
          'decoding' => 'async',
          'draggable' => 'false',
        ]
      );
      ?>
    </li>
  <?php endforeach; ?>
</ul>
<p class="section-3__closing"><?php echo esc_html($closing); ?></p>
