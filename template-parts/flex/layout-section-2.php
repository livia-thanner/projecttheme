<?php
$eyebrow           = get_sub_field('eyebrow');
$headline          = get_sub_field('headline');
$text               = get_sub_field('text');
$secondary_headline = get_sub_field('secondary_headline');
?>
<div class="section-2">
  <div class="section-2__intro">
    <?php if ($eyebrow): ?>
      <p class="section-2__eyebrow"><?php echo esc_html($eyebrow); ?></p>
    <?php endif; ?>

    <?php if ($headline): ?>
      <h2 class="section-2__headline"><?php echo esc_html($headline); ?></h2>
    <?php endif; ?>
  </div>

  <div class="section-2__details">
    <?php if ($text): ?>
      <div class="section-2__text rte"><?php echo wp_kses_post($text); ?></div>
    <?php endif; ?>

    <?php if ($secondary_headline): ?>
      <h2 class="section-2__secondary-headline"><?php echo esc_html($secondary_headline); ?></h2>
    <?php endif; ?>
  </div>
</div>
