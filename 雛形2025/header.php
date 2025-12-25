<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="汎用HTMLスターターテンプレート">

  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="header_wrap">
  <div class="header_wrap_inner container">
    <h1 class="logo">LOGO</h1>

    <nav class="nav_wrap">
      <?php
        wp_nav_menu([
          'theme_location' => 'global_menu',
          'container' => false,
          'menu_class' => 'nav_list',
        ]);
      ?>
    </nav>

    <button class="hamburger_btn" aria-label="menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>
