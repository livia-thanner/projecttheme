<?php
$raw_images = get_sub_field('images');
$images = [];

if (is_array($raw_images)) {
  foreach ($raw_images as $image_id) {
    $image_id = (int) $image_id;

    if ($image_id > 0) {
      $images[] = $image_id;
    }
  }
}

if (count($images) !== 3) {
  return;
}
?>
<ul class="bilder-trio__gallery" aria-label="<?php echo esc_attr__('Bildergalerie', 'projecttheme'); ?>">
  <?php foreach ($images as $image_id) : ?>
    <li class="bilder-trio__item">
      <?php
      echo wp_get_attachment_image(
        $image_id,
        'large',
        false,
        [
          'class' => 'bilder-trio__image',
          'loading' => 'lazy',
          'decoding' => 'async',
          'draggable' => 'false',
        ]
      );
      ?>
    </li>
  <?php endforeach; ?>
</ul>
