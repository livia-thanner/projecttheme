<?php
$headline = get_sub_field('headline') ?: 'DANKE';
$message = get_sub_field('message') ?: 'an alle, die mit uns gefeiert, gespielt und dieses Festival möglich gemacht haben!';
$closing = get_sub_field('closing_text') ?: 'Wir freuen uns auf 2027!!!!';
?>
<div class="danksagung__content">
  <h2 class="danksagung__headline"><?php echo esc_html($headline); ?></h2>
  <p class="danksagung__message"><?php echo nl2br(esc_html($message)); ?></p>
  <p class="danksagung__closing"><?php echo esc_html($closing); ?></p>
</div>
