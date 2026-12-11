<?php
$headline = get_sub_field('headline') ?: 'Lageplan';
$map_image_id = (int) get_sub_field('map_image');
$description = get_sub_field('description') ?: 'Damit ihr euch am Festivalgelände schnell zurecht findet, findet ihr hier unseren Lageplan. Eingezeichnet sind alle wichtigen Bereiche - von Parkplätzen über die Kreativstationen bis hin zum Ruhe-Bereich, den Sanitäranlagen und den Verpflegungsständen.';
$download_note = get_sub_field('download_note') ?: 'Ladet den Plan auch gerne herunter für eine analoge Version!';
$pdf_id = (int) get_sub_field('pdf_file');
$pdf_url = $pdf_id > 0 ? wp_get_attachment_url($pdf_id) : false;
$button_label = get_sub_field('button_label') ?: 'als PDF herunterladen';
?>
<div class="lageplan__content">
  <h2 class="lageplan__headline"><?php echo esc_html($headline); ?></h2>
  <div class="lageplan__layout">
    <div class="lageplan__map">
      <?php
      if ($map_image_id > 0) {
        echo wp_get_attachment_image(
          $map_image_id,
          'full',
          false,
          [
            'class' => 'lageplan__map-image',
            'loading' => 'lazy',
            'decoding' => 'async',
          ]
        );
      }
      ?>
    </div>
    <div class="lageplan__details">
      <p class="lageplan__description"><?php echo nl2br(esc_html($description)); ?></p>
      <p class="lageplan__download-note"><?php echo esc_html($download_note); ?></p>
      <?php if ($pdf_url) : ?>
        <a class="lageplan__button" href="<?php echo esc_url($pdf_url); ?>" download>
          <?php echo esc_html($button_label); ?>
        </a>
      <?php endif; ?>
    </div>
  </div>
</div>
