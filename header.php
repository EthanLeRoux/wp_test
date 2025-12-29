<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">

  <!-- Let WordPress + plugins inject CSS/JS -->
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<header class="site-header">
  <div class="container">

    <h1 class="site-title">
      <a href="<?php echo home_url('/'); ?>">
        <?php bloginfo('name'); ?>
      </a>
    </h1>

    <p class="site-description">
      <?php bloginfo('description'); ?>
    </p>

  </div>
</header>
