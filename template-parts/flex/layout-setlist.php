<?php
$bands_schedule = get_sub_field('bands_schedule');
$dj_schedule = get_sub_field('dj_schedule');

$groups = [
  'bands' => [
    'title' => get_sub_field('bands_title') ?: 'Bands',
    'schedule' => is_array($bands_schedule) && $bands_schedule ? $bands_schedule : [
      ['time' => '15:30', 'artist' => '1stmos'],
      ['time' => '17:00', 'artist' => 'MEMOI'],
      ['time' => '18:30', 'artist' => 'SACS & The Brussel Sprouts'],
      ['time' => '20:00', 'artist' => 'Manic Youth'],
      ['time' => '21:30', 'artist' => 'AZE'],
    ],
  ],
  'dj' => [
    'title' => get_sub_field('dj_title') ?: 'DJ - Set',
    'schedule' => is_array($dj_schedule) && $dj_schedule ? $dj_schedule : [
      ['time' => '23:00', 'artist' => 'Antonia XM'],
      ['time' => '00:00', 'artist' => 'Fingers of God'],
    ],
  ],
];
?>
<div class="setlist">
  <div class="setlist__content">
    <?php foreach ($groups as $group_name => $group) : ?>
      <div class="setlist__group setlist__group--<?php echo esc_attr($group_name); ?>">
        <h2 class="setlist__title"><?php echo esc_html($group['title']); ?></h2>
        <div class="setlist__entries">
          <?php foreach ($group['schedule'] as $entry) :
            $time = trim((string) ($entry['time'] ?? ''));
            $artist = trim((string) ($entry['artist'] ?? ''));
            if ($time === '' && $artist === '') {
              continue;
            }
          ?>
            <div class="setlist__entry">
              <span class="setlist__time"><?php echo esc_html($time); ?></span>
              <span class="setlist__artist"><?php echo esc_html($artist); ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
