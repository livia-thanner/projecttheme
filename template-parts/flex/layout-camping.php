<?php
$headline = get_sub_field('headline') ?: 'Camping & Unterkunft';
$camping_description = get_sub_field('camping_description') ?: 'In der Region gibt es mehrere Möglichkeiten zu campen.';
$camping_places_text = get_sub_field('camping_places') ?: "Stausee Camping\nKlopeiner See\nTurnersee";
$accommodation_description = get_sub_field('accommodation_description') ?: 'Falls Camping nichts für euch ist, findet ihr in der Nähe des Festivalgeländes auch Unterkünfte.';
$accommodation_places_text = get_sub_field('accommodation_places') ?: "Motel Jagerwirt\nKummer Motel\nStadtquartier Völkermarkt";
$camping_places = array_filter(array_map('trim', explode("\n", str_replace("\r", '', $camping_places_text))));
$accommodation_places = array_filter(array_map('trim', explode("\n", str_replace("\r", '', $accommodation_places_text))));
?>
<div class="camping__content">
  <h2 class="camping__headline"><?php echo esc_html($headline); ?></h2>
  <div class="camping__details">
    <div class="camping__group">
      <p class="camping__description"><?php echo nl2br(esc_html($camping_description)); ?></p>
      <ul class="camping__list">
        <?php foreach ($camping_places as $place) : ?>
          <li><?php echo esc_html($place); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="camping__group">
      <p class="camping__description"><?php echo nl2br(esc_html($accommodation_description)); ?></p>
      <ul class="camping__list">
        <?php foreach ($accommodation_places as $place) : ?>
          <li><?php echo esc_html($place); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</div>
