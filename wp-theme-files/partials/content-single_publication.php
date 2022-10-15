<article id="post-<?php the_ID(); ?>" <?php post_class('my-5'); ?>>
  <div class="article-main">
    <?php the_content(); ?>
  </div>
  <?php get_template_part('partials/content', 'edit_link'); ?>

  <div class="article-navigation mt-5 d-flex justify-content-between">
    <div class="nav-previous">
      <?php
        previous_post_link(
          '%link', 
          '<svg class="icon-article-nav"><use xlink:href="#chevron-left" /></svg> %title',
          true,
          '',
          'publication_series'
        );
      ?>
    </div>
    <div class="nav-next">
      <?php
        next_post_link(
          '%link',
          '%title <svg class="icon-article-nav"><use xlink:href="#chevron-right" /></svg>',
          true,
          '',
          'publication_series'
        );
      ?>
    </div>
  </div>

  <hr />
  <?php
    if(comments_open() || get_comments_number()){
      comments_template(); 
    }
  ?>
</article>