<?php
/**
 * Rendert die ACF Flexible-Content-Felder aus `page_modules`
 * Erwartet pro Layout ein Partial unter: /template-parts/flex/layout-*.php
 */

if (!function_exists('have_rows') || !have_rows('page_modules')) {
  return;
}

while (have_rows('page_modules')) : the_row();

  $layout = get_row_layout();

  // Section-Optionen 
  $opts = [
    'name'       => $layout,
    'container'  => in_array($layout, ['headerbild', 'section_1', 'musik', 'setlist', 'bilder_trio', 'kontaktanfrage', 'kontakt_uberschrift', 'adresse', 'sponsoren', 'illustration', 'info', 'wer_sind_wir', 'camping', 'anreise', 'lageplan', 'barrierefreiheit', 'platzfueller', 'section_2', 'section_3', 'section_4', 'danksagung', 'sliding_text', 'tickets'], true) ? 'none' : (get_sub_field('container') ?: 'container-lg'),
    'padding_y'  => in_array($layout, ['headerbild', 'section_1', 'musik', 'setlist', 'bilder_trio', 'kontaktanfrage', 'kontakt_uberschrift', 'adresse', 'sponsoren', 'illustration', 'info', 'wer_sind_wir', 'camping', 'anreise', 'lageplan', 'barrierefreiheit', 'platzfueller', 'section_2', 'danksagung', 'sliding_text', 'tickets'], true) ? 'py-0' : (get_sub_field('padding_y') ?: 'py-5'),
    'bg'         => get_sub_field('background') ?: 'none',
    'id'         => get_sub_field('id-anchor') ?: '',
    'show_on'    => get_sub_field('show-on') ?: 'everywhere',
  ];

  // Öffne Section-Hülle nur, wenn Helper existieren – sonst simple Wrapper
  if (function_exists('section_open')) {
    section_open($opts);
  } else {
    $name = $opts['name'];
    $id   = $opts['id'] ? ' id="'.esc_attr($opts['id']).'"' : '';
    $cont = $opts['container'];
    $py   = $opts['padding_y'];
    echo '<section'.$id.' class="'.$name.' '.$py.'">';
    if ($cont !== 'none') echo '<div class="'.$cont.'">';
  }

  switch (get_row_layout()) {
    case 'sliding_text':
      get_template_part('template-parts/flex/layout', 'sliding-text'); break;

    case 'section_2':
      get_template_part('template-parts/flex/layout', 'section-2'); break;

    case 'section_3':
      get_template_part('template-parts/flex/layout', 'section-3'); break;

    case 'section_4':
      get_template_part('template-parts/flex/layout', 'section-4'); break;

    case 'danksagung':
      get_template_part('template-parts/flex/layout', 'danksagung'); break;

    case 'headerbild':
      get_template_part('template-parts/flex/layout', 'headerbild'); break;

    case 'intro':
      get_template_part('template-parts/flex/layout', 'intro'); break;

    case 'text_1col':
      get_template_part('template-parts/flex/layout', 'text-1col'); break;

    case 'text_2col':
      get_template_part('template-parts/flex/layout', 'text-2col'); break;

    case 'text_3col':
      get_template_part('template-parts/flex/layout', 'text-3col'); break;

    case 'text_4col':
      get_template_part('template-parts/flex/layout', 'text-4col'); break;

    case 'text_left_image_right':
      get_template_part('template-parts/flex/layout', 'text-left-image-right'); break;

    case 'image_left_text_right':
      get_template_part('template-parts/flex/layout', 'image-left-text-right'); break;

    case 'image_slider':
      get_template_part('template-parts/flex/layout', 'image-slider'); break;

    case 'bildboxen':
      get_template_part('template-parts/flex/layout', 'bildboxen'); break;

    case 'galerie':
      get_template_part('template-parts/flex/layout', 'galerie'); break;

    case 'tabs':
      get_template_part('template-parts/flex/layout', 'tabs'); break;

    case 'akkordeon':
      get_template_part('template-parts/flex/layout', 'akkordeon'); break;

    case 'breaker':
      get_template_part('template-parts/flex/layout', 'breaker'); break;

    case 'code_editor':
      get_template_part('template-parts/flex/layout', 'code-editor'); break;

    case 'google_map':
      get_template_part('template-parts/flex/layout', 'google-map'); break;

    case 'project_highlight':
      get_template_part('template-parts/flex/layout', 'project-highlight'); break;

    case 'section_1':
      get_template_part('template-parts/flex/layout', 'section-1'); break;

    case 'musik':
      get_template_part('template-parts/flex/layout', 'musik'); break;

    case 'setlist':
      get_template_part('template-parts/flex/layout', 'setlist'); break;

    case 'bilder_trio':
      get_template_part('template-parts/flex/layout', 'bilder-trio'); break;

    case 'kontaktanfrage':
      get_template_part('template-parts/flex/layout', 'kontaktanfrage'); break;

    case 'kontakt_uberschrift':
      get_template_part('template-parts/flex/layout', 'kontakt-uberschrift'); break;

    case 'adresse':
      get_template_part('template-parts/flex/layout', 'adresse'); break;

    case 'sponsoren':
      get_template_part('template-parts/flex/layout', 'sponsoren'); break;

    case 'illustration':
      get_template_part('template-parts/flex/layout', 'illustration'); break;

    case 'info':
      get_template_part('template-parts/flex/layout', 'info'); break;

    case 'wer_sind_wir':
      get_template_part('template-parts/flex/layout', 'wer-sind-wir'); break;

    case 'camping':
      get_template_part('template-parts/flex/layout', 'camping'); break;

    case 'anreise':
      get_template_part('template-parts/flex/layout', 'anreise'); break;

    case 'lageplan':
      get_template_part('template-parts/flex/layout', 'lageplan'); break;

    case 'barrierefreiheit':
      get_template_part('template-parts/flex/layout', 'barrierefreiheit'); break;

    case 'platzfueller':
      get_template_part('template-parts/flex/layout', 'platzfueller'); break;

    case 'tickets':
      get_template_part('template-parts/flex/layout', 'tickets'); break;

  break;
  }

  if (function_exists('section_close')) {
    section_close($opts);
  } else {
    if ($opts['container'] !== 'none') echo '</div>';
    echo '</section>';
  }

endwhile;