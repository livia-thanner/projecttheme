<?php
$office_email = sanitize_email(get_sub_field('office_email') ?: 'office@drauton.at');
$booking_email = sanitize_email(get_sub_field('booking_email') ?: 'booking@drauton.at');
$address = get_sub_field('address') ?: "Bärenweg 2\n9100 Völkermarkt\nÖsterreich";
$social_title = get_sub_field('social_title') ?: 'Unser Social Media - wo wir dich am Laufenden halten!';
$instagram_url = get_sub_field('instagram_url');
$facebook_url = get_sub_field('facebook_url');
?>
<div class="adresse__content">
  <div class="adresse__contacts">
    <div class="adresse__row">
      <svg class="adresse__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
        <rect x="3" y="5" width="18" height="14" rx="1.5" />
        <path d="m4 7 8 6 8-6" />
      </svg>
      <div class="adresse__emails">
        <a class="adresse__email" href="<?php echo esc_url('mailto:' . $office_email); ?>"><?php echo esc_html($office_email); ?></a>
        <a class="adresse__email" href="<?php echo esc_url('mailto:' . $booking_email); ?>"><?php echo esc_html($booking_email); ?></a>
      </div>
    </div>

    <div class="adresse__row">
      <svg class="adresse__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
        <path d="M19 10c0 5-7 12-7 12S5 15 5 10a7 7 0 1 1 14 0Z" />
        <circle cx="12" cy="10" r="2.5" />
      </svg>
      <p class="adresse__address"><?php echo nl2br(esc_html($address)); ?></p>
    </div>
  </div>

  <div class="adresse__social">
    <h2 class="adresse__social-title"><?php echo esc_html($social_title); ?></h2>
    <div class="footer-module-social-links">
      <?php if ($instagram_url) : ?>
        <a href="<?php echo esc_url($instagram_url); ?>" aria-label="<?php esc_attr_e('Instagram', 'projecttheme'); ?>">
      <?php else : ?>
        <span aria-hidden="true">
      <?php endif; ?>
          <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <rect x="3" y="3" width="18" height="18" rx="5"></rect>
            <circle cx="12" cy="12" r="4"></circle>
            <circle class="footer-module-social-icon-dot" cx="17.5" cy="6.5" r="1"></circle>
          </svg>
      <?php if ($instagram_url) : ?>
        </a>
      <?php else : ?>
        </span>
      <?php endif; ?>

      <?php if ($facebook_url) : ?>
        <a href="<?php echo esc_url($facebook_url); ?>" aria-label="<?php esc_attr_e('Facebook', 'projecttheme'); ?>">
      <?php else : ?>
        <span aria-hidden="true">
      <?php endif; ?>
          <svg class="footer-module-social-facebook" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path d="M14.2 21v-8h2.7l.4-3.1h-3.1v-2c0-.9.3-1.5 1.6-1.5h1.7V3.6c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.1H8v3.1h2.8v8h3.4z"></path>
          </svg>
      <?php if ($facebook_url) : ?>
        </a>
      <?php else : ?>
        </span>
      <?php endif; ?>
    </div>
  </div>
</div>
