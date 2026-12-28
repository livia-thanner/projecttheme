
  </div><!-- #content -->

  <footer id="colophon" class="site-footer">
    <?php
    $tagline       = 'Musik an der Drau. Ehrenamtlich. Für alle.';
    $contact_email = 'office@drauton.at';

    if ( function_exists('have_rows') && have_rows('page_modules') ) :
      while ( have_rows('page_modules') ) : the_row();
        if ( get_row_layout() === 'footer' ) :
          $tagline       = get_sub_field('footer_tagline') ?: $tagline;
          $contact_email = sanitize_email(get_sub_field('footer_contact_email')) ?: $contact_email;
          break;
        endif;
      endwhile;
    endif;

    // Seiten nachschlagen, damit die Links auch nach einer Slug-Änderung stimmen.
    $privacy_url     = get_privacy_policy_url() ?: home_url('/privacy-policy/');
    $impressum_pages = get_posts(array(
      'post_type'   => 'page',
      'post_status' => 'publish',
      'title'       => 'Impressum',
      'numberposts' => 1,
    ));
    $impressum_url   = $impressum_pages ? get_permalink($impressum_pages[0]) : home_url('/impressum/');
    ?>
    <div class="footer-content footer-design">
      <div class="footer-design-rail" aria-hidden="true"></div>
      <div class="footer-design-meta">
        <p class="footer-design-tagline"><?php echo esc_html($tagline); ?></p>
        <a href="<?php echo esc_url('mailto:' . $contact_email); ?>"><?php echo esc_html(strtoupper($contact_email)); ?></a>
        <a href="<?php echo esc_url($privacy_url); ?>"><?php esc_html_e('Privacy Policy', 'textdomaintomodify'); ?></a>
        <a href="<?php echo esc_url($impressum_url); ?>"><?php esc_html_e('IMPRESSUM', 'textdomaintomodify'); ?></a>
      </div>
    </div>
  </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
