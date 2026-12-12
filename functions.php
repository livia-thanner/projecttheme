<?php

// CPT TAXONOMY

include( 'configure/cpt-taxonomy.php' );

// Utilities

include( 'configure/utilities.php' );

// CONFIG

include( 'configure/configure.php' );

// EDITOR

include( 'configure/editor.php' );

// JAVASCRIPT & CSS

include( 'configure/js-css.php' );

// SHORTCODES

include( 'configure/shortcodes.php' );

// ACF

include( 'configure/acf.php' );

// PLUGIN SETUP

include( 'configure/plugins.php' );

// HOOKS ADMIN

if(is_admin()) {
	include( 'configure/admin.php' );
}

function mytheme_meta_description() {
  if ( is_front_page() ) {
    $desc = 'Drauton ist ein Eintagesfestival in Völkermarkt. Auf dieser Seite findest du alle Informationen um das Festival herum.';
  } elseif ( is_singular() ) {
    $desc = get_the_excerpt();
  }
  if ( ! empty( $desc ) ) {
    echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $desc ) ) . '">' . "\n";
  }
}
add_action( 'wp_head', 'mytheme_meta_description' );