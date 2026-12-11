<?php
$headline = get_sub_field('headline') ?: 'Großen Dank an unsere Sponsoren!!!!';
$sponsor_image_id = (int) get_sub_field('sponsor_image');
?>
<div class="sponsoren__content">
  <h2 class="sponsoren__headline"><?php echo esc_html($headline); ?></h2>
  <div class="sponsoren__photo-frame">
    <?php if ($sponsor_image_id > 0) : ?>
      <?php
      echo wp_get_attachment_image(
        $sponsor_image_id,
        'full',
        false,
        [
          'class' => 'sponsoren__photo',
          'loading' => 'lazy',
          'decoding' => 'async',
        ]
      );
      ?>
    <?php else : ?>
      <div class="sponsoren__photo-placeholder" role="img" aria-label="Platzhalter für ein Foto der Sponsorenlogos">
        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
          <rect x="3" y="3" width="18" height="18" rx="2" />
          <circle cx="8.5" cy="8.5" r="1.5" />
          <path d="m4 18 5-5 3 3 3-4 5 6" />
        </svg>
        <span>Foto mit Sponsorenlogos</span>
      </div>
    <?php endif; ?>
  </div>
</div>
