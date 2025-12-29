<?php get_header(); ?>
<h1>Hello from my manga theme</h1>

<?php
if ( have_posts() ) {
  while ( have_posts() ) {
    echo('<div class="post-item">');
    the_title('<h2>', '</h2>');
    the_excerpt();
    echo('</div>');
  }
}
?>

<?php get_footer(); ?>
