<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<?php 
$profile_page_id = 12; // Replace with your actual page ID
$profile_url = get_permalink($profile_page_id);
?>

<header class="site-header">
  <div class="container">
    <h1 class="site-title"><a href="<?php echo home_url(); ?>"><?php bloginfo('name'); ?></a></h1>
    <p class="site-description"><?php bloginfo('description'); ?></p>

    <!-- Navigation Menu -->
<?php if ( is_user_logged_in() ) : 
    $current_user = wp_get_current_user();
?>
    <nav class="main-menu">
        <ul class="menu-items">
            <li><a href="<?php echo home_url('/'); ?>">Home</a></li>
            <li><a href="<?php echo $profile_url; ?>">Profile (<?php echo $current_user->display_name; ?>)</a></li>
            <li><a href="<?php echo wp_logout_url(home_url()); ?>">Logout</a></li>
        </ul>
    </nav>
<?php else : ?>
    <nav class="main-menu">
        <ul class="menu-items">
            <li><a href="<?php echo home_url('/'); ?>">Home</a></li>
            <li><a href="<?php echo home_url('/login'); ?>">Login / Register</a></li>
        </ul>
    </nav>
<?php endif; ?>

  </div>
</header>
