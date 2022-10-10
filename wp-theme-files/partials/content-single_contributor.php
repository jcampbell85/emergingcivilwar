<article id="post-<?php the_ID(); ?>" <?php post_class('my-5'); ?>>
  <div class="article-main">
    <h1 style="font-weight:bold;"><?php the_title(); ?></h1>
    <?php the_content(); ?>
  </div>
  <?php get_template_part('partials/content', 'edit_link'); ?>
</article>