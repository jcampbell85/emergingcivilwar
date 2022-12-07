<?php get_header(); ?>
<main id="main">
  <div class="container-fluid">
    <?php $author = get_queried_object(); ?>
    <h1 class="my-4 fw-bold"><?php echo esc_html($author->display_name); ?></h1>
    <div class="search-filter">
      <?php
        get_ecw_search_form('body');

        wp_dropdown_categories(array(
          'value_field' => 'slug',
          'class' => 'cat-select form-select',
          'show_option_all' => esc_html__('Show All', 'ecw'),
          'orderby' => 'name',
          'order' => 'ASC'
        ));
      ?>
    </div>

    <?php
      if(have_posts()){
        echo '<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">';
          while(have_posts()){
            the_post();
            echo '<div class="col">';
              $card_args = array();
              $article_id = get_the_ID();
              $article_thumbnail = ecw_get_thumbnail('article_image', 'article-thumbnail', $article_id);

              $card_args['image_url'] = $article_thumbnail['image_url'];
              $card_args['image_alt'] = $article_thumbnail['image_alt'];
              $card_args['link'] = get_permalink($article_id);
              $card_args['title'] = get_the_title($article_id);
              $card_args['content'] = '';
              $card_args['author'] = get_the_author();
              $card_args['date'] = get_the_date('', $article_id);

              get_template_part('partials/content', 'image_card', $card_args);
            echo '</div>';
          }
        echo '</div>';
        $pager_args['query'] = '';
        get_template_part('partials/content', 'pagination');
      }
      else{
        get_template_part('partials/content', 'none'); 
      }
    ?>
  </div>
</main>
<?php get_footer();