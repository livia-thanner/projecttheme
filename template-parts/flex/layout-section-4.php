<?php
$social_intro = get_sub_field('social_intro') ?: 'Dann DRAU dich und folge uns auf';
$social_title = get_sub_field('social_title') ?: 'Social Media';
$instagram_url = get_sub_field('instagram_url');
$facebook_url  = get_sub_field('facebook_url');
?>
<div class="footer-module-social">
  <p class="footer-module-social-intro"><?php echo esc_html($social_intro); ?></p>
  <h2 class="footer-module-social-title"><?php echo esc_html($social_title); ?></h2>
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
