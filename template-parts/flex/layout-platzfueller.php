<?php
$message = get_sub_field('message') ?: 'Leider keine Kartenzahlung möglich. Bitte nehmt ausreichend Bargeld mit.';
$image_id = (int) get_sub_field('image');
?>
<div class="platzfueller__content">
  <p class="platzfueller__message"><?php echo esc_html($message); ?></p>
  <div class="platzfueller__illustration">
    <?php if ($image_id > 0) : ?>
      <?php
      echo wp_get_attachment_image(
        $image_id,
        'full',
        false,
        [
          'class' => 'platzfueller__image',
          'alt' => '',
          'loading' => 'lazy',
          'decoding' => 'async',
        ]
      );
      ?>
    <?php else : ?>
      <div class="platzfueller__image-placeholder" aria-hidden="true"></div>
    <?php endif; ?>
  </div>
</div>
