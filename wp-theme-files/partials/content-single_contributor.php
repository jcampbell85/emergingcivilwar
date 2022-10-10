<article id="post-<?php the_ID(); ?>" <?php post_class('my-5'); ?>>
  <div class="article-main">
    <?php the_content(); ?>
  </div>
  <?php get_template_part('partials/content', 'edit_link'); ?>
</article>