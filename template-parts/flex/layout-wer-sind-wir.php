<?php
$headline = get_sub_field('headline') ?: 'Wer sind wir?';
$description = get_sub_field('description') ?: 'Wir sind DRAUTON – ein Kulturverein/kulturno društvo mit Wurzeln in Unterkärnten/Spodnja Koroška und organisieren das gleichnamige Festival in Völkermarkt/Velikovec. Das Festival verbindet Musik und Kreativität in einer entspannten Atmosphäre im Grünen. Wir kuratieren bewusst divers und inklusiv und schaffen damit einen offenen, kulturellen';
$statement = get_sub_field('statement') ?: "Begegnungsort in einer\nzweisprachigen Region.";
?>
<div class="wer-sind-wir__content">
  <h2 class="wer-sind-wir__headline"><?php echo esc_html($headline); ?></h2>
  <p class="wer-sind-wir__description"><?php echo nl2br(esc_html($description)); ?></p>
  <h3 class="wer-sind-wir__statement"><?php echo nl2br(esc_html($statement)); ?></h3>
</div>
