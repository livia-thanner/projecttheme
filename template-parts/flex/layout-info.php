<?php
$headline = get_sub_field('headline') ?: 'Info';
?>
<div class="info__content">
  <h1 class="info__headline"><?php echo esc_html($headline); ?></h1>
</div>