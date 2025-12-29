<?php get_header(); ?>

<main class="single-post container">
  <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <?php if ( has_post_thumbnail() ) : ?>
      <div class="post-image"><?php the_post_thumbnail('large'); ?></div>
    <?php endif; ?>

    <h1 class="post-title"><?php the_title(); ?></h1>

    <p class="post-meta">
      Posted on <?php the_time('F j, Y'); ?> by <?php the_author(); ?>
      | Categories: <?php the_category(', '); ?>
      | Tags: <?php the_tags('', ', '); ?>
    </p>

    <div class="post-body"><?php the_content(); ?></div>

    <?php comments_template(); ?>

    <div class="post-navigation">
      <div class="prev-post"><?php previous_post_link('&laquo; %link'); ?></div>
      <div class="next-post"><?php next_post_link('%link &raquo;'); ?></div>
    </div>

  <?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>
