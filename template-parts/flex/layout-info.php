<?php
$headline = get_sub_field('headline') ?: 'Info';
// Weiches Trennzeichen: bricht nur um (Impres-sum), wenn das Wort nicht in eine Zeile passt.
$headline = str_replace('Impressum', "Impres\u{00AD}sum", $headline);
?>
<div class="info__content">
  <h1 class="info__headline"><?php echo esc_html($headline); ?></h1>
</div>