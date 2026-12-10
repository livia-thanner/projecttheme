<?php
$headline = get_sub_field('headline') ?: 'Musik';
$note = get_sub_field('note') ?: '*Version 2026, wird geupdated sobald die neue Setlist feststeht';
?>
<div class="musik__content">
  <h1 class="musik__headline"><?php echo esc_html($headline); ?></h1>
  <p class="musik__note"><?php echo esc_html($note); ?></p>
</div>
