<?php
$headline     = get_sub_field('headline') ?: __('Wir sind', 'projecttheme');
$brand_prefix = get_sub_field('brand_prefix') ?: 'DRAU';
$brand_suffix = get_sub_field('brand_suffix') ?: 'TON.';
?>
<div class="section-1">
  <h1 class="section-1__headline">
    <?php echo esc_html($headline); ?>
    <span class="section-1__brand">
      <span class="section-1__brand-prefix"><?php echo esc_html($brand_prefix); ?></span><span class="section-1__brand-suffix"><?php echo esc_html($brand_suffix); ?></span>
    </span>
  </h1>
</div>
