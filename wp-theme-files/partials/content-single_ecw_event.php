<article id="post-<?php the_ID(); ?>" <?php post_class('my-5'); ?>>
  <div class="article-main">
    <?php the_content(); ?>
  </div>

  <footer class="article-footer">
    <?php
      if(has_category() || has_tag()){
        echo '<hr class="mt-5" />';
        echo '<div class="article-categories">';
          $categories_list = get_the_category_list(esc_html__(', ', 'ecw'));
          if($categories_list){
            printf(
              '<p class="cat-links">' . esc_html__('Posted in %s', 'ecw') . '</p>',
              $categories_list
            );
          }

          $tags_list = get_the_tag_list('', esc_html__(', ', 'ecw'));
          if($tags_list){
            printf(
              '<p class="tag-links">' . esc_html__('Tagged as %s', 'ecw') . '</p>',
              $tags_list
            );
          }
        echo '</div>';
      }

      get_template_part('partials/content', 'edit_link');
    ?>
  </footer>
  <?php 
    if(comments_open() || get_comments_number()){
      echo '<hr />';
      comments_template();
    }
  ?>
</article>