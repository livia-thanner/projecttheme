<?php
$headline = get_sub_field('headline') ?: 'Anreise';
$train_info = get_sub_field('train_info') ?: 'Wer öffentlich anreisen möchte, kann mit dem Zug bis zum Bahnhof „Kühnsdorf – Klopeiner See“ fahren. Von dort sind es noch knapp 8km bis zum Festival in Völkermarkt.';
$shuttle_info = get_sub_field('shuttle_info') ?: 'Der Postbus Shuttle Südkärnten verkehrt zwischen den Regionen und kann via Postbus-App individuell gebucht werden.';
$postbus_info = get_sub_field('postbus_info') ?: 'Weitere Infos dazu findet ihr auf der Website von Postbus Shuttle Südkärnten (https://shorturl.at/8tCyM) oder via Telefon (+43 664 624 85 98).';
$taxi_heading = get_sub_field('taxi_heading') ?: 'Weiters können Taxis gebucht werden:';
$taxi_entries_text = get_sub_field('taxi_entries') ?: "Kärnten Shuttle (+43 676 844 999 33)\nTaxi Kuehs (+43 664 30 30 900)\nTaxi Enterprise (+43 664 23 999 32)";
$carpool_info = get_sub_field('carpool_info') ?: 'Bei Anreise mit dem Auto nutzt die Möglichkeit für Fahrgemeinschaften und Mitfahrgelegenheiten. Auf unserer Veranstaltungsseite auf Facebook haben wir eine Diskussion für Fahrgemeinschaften eröffnet.';
$taxi_entries = array_filter(array_map('trim', explode("\n", str_replace("\r", '', $taxi_entries_text))));
?>
<div class="anreise__content">
  <h2 class="anreise__headline"><?php echo esc_html($headline); ?></h2>
  <div class="anreise__description">
    <p class="anreise__text"><?php echo nl2br(esc_html($train_info)); ?></p>
    <p class="anreise__text"><?php echo nl2br(esc_html($shuttle_info)); ?></p>
    <p class="anreise__text"><?php echo nl2br(esc_html($postbus_info)); ?></p>
    <div class="anreise__taxi">
      <p class="anreise__text"><?php echo esc_html($taxi_heading); ?></p>
      <ul class="anreise__taxi-list">
        <?php foreach ($taxi_entries as $entry) : ?>
          <li><?php echo esc_html($entry); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <p class="anreise__text"><?php echo nl2br(esc_html($carpool_info)); ?></p>
  </div>
</div>
