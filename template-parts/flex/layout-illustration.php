<?php
$image_id = (int) get_sub_field('image');

if ($image_id <= 0) {
  return;
}
?>
<div class="illustration__content">
  <?php
  echo wp_get_attachment_image(
    $image_id,
    'full',
    false,
    [
      'class' => 'illustration__image',
      'loading' => 'lazy',
      'decoding' => 'async',
    ]
  );
  ?>
</div>
