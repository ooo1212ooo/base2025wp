<?php

/* =========================
  Theme setup
========================= */
function theme_setup() {
  add_theme_support('title-tag');
  add_theme_support('menus');

  register_nav_menus([
    'global_menu' => 'グローバルメニュー',
  ]);
}
add_action('after_setup_theme', 'theme_setup');


/* =========================
  Enqueue CSS / JS
========================= */
function theme_assets() {

  /* Google Fonts */
  wp_enqueue_style(
    'google-fonts',
    'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap',
    [],
    null
  );

  /* Reset */
  wp_enqueue_style(
    'reset',
    get_theme_file_uri('/cmn/css/reset.css'),
    [],
    '1.0'
  );

  /* Main CSS */
  wp_enqueue_style(
    'style',
    get_theme_file_uri('/style.css'),
    ['reset'],
    '1.0'
  );

  /* Swiper */
  wp_enqueue_style(
    'swiper',
    'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
    [],
    null
  );

  wp_enqueue_script(
    'swiper',
    'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
    [],
    null,
    true
  );

/* Common JS 読み込み*/
wp_enqueue_script(
  'theme-common',
  get_theme_file_uri('/cmn/js/common.js'),
  ['swiper'],
  '1.0',
  true
);


}
add_action('wp_enqueue_scripts', 'theme_assets');
