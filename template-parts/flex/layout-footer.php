<?php
$social_intro   = get_sub_field('footer_social_intro');
$social_title   = get_sub_field('footer_social_title');
$instagram_url  = get_sub_field('footer_instagram_url');
$facebook_url   = get_sub_field('footer_facebook_url');
$thanks_title   = get_sub_field('footer_thanks_title');
$thanks_text    = get_sub_field('footer_thanks_text');
$thanks_closing = get_sub_field('footer_thanks_closing');
$tagline        = get_sub_field('footer_tagline');
$contact_email  = sanitize_email(get_sub_field('footer_contact_email'));
$booking_email  = sanitize_email(get_sub_field('footer_booking_email'));
?>
<div class="footer-module">
  <?php if ($social_intro || $social_title || $instagram_url || $facebook_url) : ?>
    <div class="footer-module-social">
      <?php if ($social_intro) : ?>
        <p class="footer-module-social-intro"><?php echo esc_html($social_intro); ?></p>
      <?php endif; ?>
      <?php if ($social_title) : ?>
        <h2 class="footer-module-social-title"><?php echo esc_html($social_title); ?></h2>
      <?php endif; ?>
      <div class="footer-module-social-links">
        <?php if ($instagram_url) : ?>
          <a href="<?php echo esc_url($instagram_url); ?>" aria-label="<?php esc_attr_e('Instagram', 'textdomaintomodify'); ?>">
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
          <a href="<?php echo esc_url($facebook_url); ?>" aria-label="<?php esc_attr_e('Facebook', 'textdomaintomodify'); ?>">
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
  <?php endif; ?>

  <?php if ($thanks_title || $thanks_text || $thanks_closing || $tagline || $contact_email || $booking_email) : ?>
    <div class="footer-module-thanks">
      <div class="footer-module-thanks-content">
        <?php if ($thanks_title) : ?>
          <h2 class="footer-module-thanks-title"><?php echo esc_html($thanks_title); ?></h2>
        <?php endif; ?>
        <?php if ($thanks_text) : ?>
          <p class="footer-module-thanks-text"><?php echo nl2br(esc_html($thanks_text)); ?></p>
        <?php endif; ?>
        <?php if ($thanks_closing) : ?>
          <p class="footer-module-thanks-closing"><?php echo esc_html($thanks_closing); ?></p>
        <?php endif; ?>

        <?php if ($tagline || $contact_email || $booking_email) : ?>
          <div class="footer-module-meta">
            <?php if ($tagline) : ?>
              <p class="footer-module-tagline"><?php echo esc_html($tagline); ?></p>
            <?php endif; ?>
            <?php if ($contact_email) : ?>
              <a href="<?php echo esc_url('mailto:' . $contact_email); ?>"><?php echo esc_html($contact_email); ?></a>
            <?php endif; ?>
            <?php if ($booking_email) : ?>
              <a href="<?php echo esc_url('mailto:' . $booking_email); ?>"><?php echo esc_html($booking_email); ?></a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>
</div>
