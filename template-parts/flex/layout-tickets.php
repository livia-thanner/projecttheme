<?php
$headline = get_sub_field('headline') ?: 'Tickets';
$overview_title = get_sub_field('overview_title') ?: 'Ticket Overview';
$ticket_options = get_sub_field('ticket_options');
$tickets = is_array($ticket_options) && $ticket_options ? $ticket_options : [
  [
    'price' => '30.0€',
    'name' => 'Daypass Adult',
    'details' => '',
  ],
  [
    'price' => '15.0€',
    'name' => 'Daypass Special',
    'details' => '<18 Jahre' . "\n" . 'Student*in',
  ],
];
$purchase_title = get_sub_field('purchase_title') ?: 'Ticket Kauf';
$purchase_description = get_sub_field('purchase_description') ?: 'Der Kauf verläuft über die Ticket Plattform Love your artist. Klicke auf den Button, um auf die Website weitergeleitet zu werden.';
$purchase_button_label = get_sub_field('purchase_button_label') ?: 'Tickets kaufen';
$purchase_url = esc_url((string) get_sub_field('purchase_url'));
?>
<div class="tickets__content">
  <h1 class="tickets__headline"><?php echo esc_html($headline); ?></h1>

  <div class="tickets__overview">
    <h2 class="tickets__section-title"><?php echo esc_html($overview_title); ?></h2>
    <div class="tickets__cards">
      <?php foreach ($tickets as $ticket) :
        $price = trim((string) ($ticket['price'] ?? ''));
        $name = trim((string) ($ticket['name'] ?? ''));
        $details = trim((string) ($ticket['details'] ?? ''));
        if ($price === '' && $name === '' && $details === '') {
          continue;
        }
      ?>
        <article class="tickets__card">
          <div class="tickets__card-main">
            <?php if ($price !== '') : ?>
              <p class="tickets__price"><?php echo esc_html($price); ?></p>
            <?php endif; ?>
            <?php if ($name !== '') : ?>
              <h3 class="tickets__name"><?php echo esc_html($name); ?></h3>
            <?php endif; ?>
          </div>
          <?php if ($details !== '') : ?>
            <p class="tickets__details"><?php echo nl2br(esc_html($details)); ?></p>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="tickets__purchase">
    <h2 class="tickets__section-title"><?php echo esc_html($purchase_title); ?></h2>
    <div class="tickets__purchase-details">
      <p class="tickets__description"><?php echo esc_html($purchase_description); ?></p>
      <div class="tickets__cta">
        <svg class="tickets__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
          <path d="M5 8h14l1.2 12H3.8L5 8Z" />
          <path d="M8 8V6.5a4 4 0 0 1 8 0V8" />
        </svg>
      <?php if ($purchase_url !== '') : ?>
        <a class="tickets__button" href="<?php echo $purchase_url; ?>" target="_blank" rel="noopener noreferrer">
          <?php echo esc_html($purchase_button_label); ?>
        </a>
      <?php else : ?>
        <span class="tickets__button" aria-disabled="true">
          <?php echo esc_html($purchase_button_label); ?>
        </span>
      <?php endif; ?>
      </div>
    </div>
  </div>
</div>
