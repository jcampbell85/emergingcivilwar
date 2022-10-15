<article id="post-<?php the_ID(); ?>" <?php post_class('my-5'); ?>>
  <header class="article-header">
    <h1><?php the_title(); ?></h1>
    <div class="article-meta">
      <p class="article-author">by 
        <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
          <?php echo esc_html(get_the_author()); ?>
        </a>
      </p>
      <p class="article-date">Posted on <?php echo esc_html(get_the_date()); ?></p>
    </div>
  </header>

  <div class="article-main">
    <?php the_content(); ?>
  </div>

  <hr class="mt-5" />
  <footer class="article-footer">
    <?php
      if(has_category() || has_tag()){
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

  <div class="article-navigation mt-5 d-flex justify-content-between">
    <div class="nav-previous">
      <?php
        $use_same_cat = false;
        $same_cat = '';

        if(has_term('podcast', 'category')){
          $use_same_cat = true;
          $same_cat = 'category';
        }
        previous_post_link(
          '%link', 
          '<svg class="icon-article-nav"><use xlink:href="#chevron-left" /></svg> %title',
          $use_same_cat,
          '',
          $same_cat
        );
      ?>
    </div>
    <div class="nav-next">
      <?php
        next_post_link(
          '%link',
          '%title <svg class="icon-article-nav"><use xlink:href="#chevron-right" /></svg>',
          $use_same_cat,
          '',
          $same_cat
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