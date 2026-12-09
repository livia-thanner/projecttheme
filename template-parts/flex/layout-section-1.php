<?php
$eyebrow        = get_sub_field('eyebrow');
$headline       = get_sub_field('headline');
$text           = get_sub_field('text');
$image_id       = get_sub_field('image');
$cta            = get_sub_field('cta');
$image_position = get_sub_field('image_position') ?: 'right';

$cta_url    = is_array($cta) && !empty($cta['url']) ? $cta['url'] : '';
$cta_title  = is_array($cta) && !empty($cta['title']) ? $cta['title'] : '';
$cta_target = is_array($cta) && !empty($cta['target']) ? $cta['target'] : '_self';
$cta_rel    = $cta_target === '_blank' ? 'noopener noreferrer' : '';

$content_order = $image_position === 'left' ? 'order-lg-2' : '';
$image_order   = $image_position === 'left' ? 'order-lg-1' : 'order-lg-2';
?>
<div class="section-1__grid">
  <div class="section-1__content <?php echo esc_attr($content_order); ?>">
    <?php if ($eyebrow): ?>
      <p class="section-1__eyebrow"><?php echo esc_html($eyebrow); ?></p>
    <?php endif; ?>

    <?php if ($headline): ?>
      <h2 class="section-1__headline"><?php echo esc_html($headline); ?></h2>
    <?php endif; ?>

    <?php if ($text): ?>
      <div class="section-1__text rte"><?php echo wp_kses_post($text); ?></div>
    <?php endif; ?>

    <?php if ($cta_url): ?>
      <a class="section-1__cta"
         href="<?php echo esc_url($cta_url); ?>"
         target="<?php echo esc_attr($cta_target); ?>"
         <?php if ($cta_rel): ?>rel="<?php echo esc_attr($cta_rel); ?>"<?php endif; ?>>
        <?php echo esc_html($cta_title ?: __('Mehr erfahren', 'projecttheme')); ?>
      </a>
    <?php endif; ?>
  </div>

  <?php if ($image_id): ?>
    <div class="section-1__media <?php echo esc_attr($image_order); ?>">
      <?php
      echo wp_get_attachment_image($image_id, 'large', false, [
        'class'    => 'section-1__image',
        'loading'  => 'lazy',
        'decoding' => 'async',
      ]);
      ?>
    </div>
  <?php endif; ?>
</div>
