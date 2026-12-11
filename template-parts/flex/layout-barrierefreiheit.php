<?php
$headline = get_sub_field('headline') ?: 'Barrierefreiheit';
$description_first = get_sub_field('description_first') ?: 'Wir möchten unterschiedliche Barrieren mitdenken – sowohl körperliche als auch sensorische. Aufgrund der örtlichen Gegebenheiten ist vollständige Barrierefreiheit leider nicht möglich, aber wir bemühen uns, den Festivalbesuch so zugänglich wie möglich zu gestalten.';
$description_second = get_sub_field('description_second') ?: 'Mit Ruhebereich, kostenlosem Gehörschutz und unserem Awareness-Team (an violetten Lanyards erkennbar) möchten wir dabei unterschiedliche Bedürfnisse berücksichtigen.';
?>
<div class="barrierefreiheit__content">
  <h2 class="barrierefreiheit__headline"><?php echo esc_html($headline); ?></h2>
  <div class="barrierefreiheit__details">
    <p class="barrierefreiheit__paragraph"><?php echo nl2br(esc_html($description_first)); ?></p>
    <p class="barrierefreiheit__paragraph"><?php echo nl2br(esc_html($description_second)); ?></p>
  </div>
</div>
