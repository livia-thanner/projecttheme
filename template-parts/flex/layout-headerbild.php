<?php
$image_id = get_sub_field('image');
$headline = get_sub_field('headline');
$text     = get_sub_field('text');
?>
<div class="headerbild__canvas">
  <?php if ($image_id): ?>
    <?php
    echo wp_get_attachment_image($image_id, 'full', false, [
      'class'    => 'headerbild__image',
      'loading'  => 'eager',
      'decoding' => 'async',
    ]);
    ?>
  <?php endif; ?>

  <?php if ($headline || $text): ?>
    <div class="headerbild__content">
      <?php if ($headline): ?>
        <h1 class="headerbild__title"><?php echo esc_html($headline); ?></h1>
      <?php endif; ?>

      <?php if ($text): ?>
        <div class="headerbild__text rte"><?php echo wp_kses_post($text); ?></div>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>
