<?php
$rows  = get_sub_field('items');
$items = [];

if (is_array($rows)) {
  foreach ($rows as $row) {
    $item = isset($row['text']) && is_string($row['text'])
      ? sanitize_text_field($row['text'])
      : '';

    if ($item !== '') {
      $terms = preg_split('/[\s\p{Z}]+/u', trim($item), -1, PREG_SPLIT_NO_EMPTY);

      if (!is_array($terms)) {
        continue;
      }

      for ($index = 0; $index < count($terms); $index++) {
        $items[] = $terms[$index];
      }
    }
  }
}

$normalize_term = static function ($value) {
  $value = strtoupper(strtr($value, ['Ü' => 'U', 'ü' => 'u']));
  return preg_replace('/[^A-Z]/', '', $value);
};

$grouped_items = [];
for ($index = 0; $index < count($items); $index++) {
  $normalized_item = $normalize_term($items[$index]);

  if ($normalized_item === 'FURALLE') {
    $grouped_items[] = 'FÜR ALLE';
  } elseif (
    $normalized_item === 'FUR'
    && isset($items[$index + 1])
    && $normalize_term($items[$index + 1]) === 'ALLE'
  ) {
    $grouped_items[] = 'FÜR ALLE';
    $index++;
  } else {
    $grouped_items[] = $items[$index];
  }
}
$items = $grouped_items;

if (!$items) {
  return;
}
?>
<div class="sliding-text">
  <p class="sliding-text__accessible"><?php echo esc_html(implode(', ', $items)); ?></p>
  <div class="sliding-text__viewport" aria-hidden="true">
    <div class="sliding-text__track">
      <?php for ($copy = 0; $copy < 2; $copy++): ?>
        <div class="sliding-text__group">
          <?php foreach ($items as $index => $item): ?>
            <?php
            $normalized_item = $normalize_term($item);
            $use_noto_sans   = $index % 2 !== 0 || in_array($normalized_item, ['INKLUSIV', 'FURALLE'], true);
            $style_class     = $use_noto_sans ? 'sliding-text__item--sans' : 'sliding-text__item--pixel';
            ?>
            <span class="sliding-text__item <?php echo esc_attr($style_class); ?>"><?php echo esc_html($item); ?></span>
          <?php endforeach; ?>
        </div>
      <?php endfor; ?>
    </div>
  </div>
</div>
