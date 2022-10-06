<div class="search-filter">
  <?php 
    get_ecw_search_form(('body'));

    wp_dropdown_categories(array(
      'show_option_none' => esc_html__('Select Category', 'ecw'),
      'value_field' => 'slug',
      'class' => 'mag-cat-select form-select'
    ));
  ?>
</div>

<?php
$paged = get_query_var('paged') ? get_query_var('paged') : 1;

$articles_args = array(
  'post_type' => 'post',
  'post_status' => 'publish',
  'paged' => $paged
);

$articles = new WP_Query($articles_args);
if($articles->have_posts()){
  echo '<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">';
    while($articles->have_posts()){
      $articles->the_post();
      echo '<div class="col">';
        $card_args = array();
        $article_id = get_the_ID();

        if(has_post_thumbnail($article_id)){
          $card_args['image_url'] = get_the_post_thumbnail_url($article_id, 'article-thumbnail');
          $card_args['image_alt'] = get_post_meta(get_post_thumbnail_id($article_id), '_wp_attachment_image_alt', true);
        }
        else{
          $default_image = get_field('default_article_image', 'option');
          $card_args['image_url'] = $default_image['sizes']['article-thumbnail'];
          $card_args['image_alt'] = $default_image['alt'];
        }

        $card_args['link'] = get_permalink($article_id);
        $card_args['title'] = get_the_title($article_id);
        $card_args['content'] = '';
        $card_args['author'] = get_the_author();
        $card_args['date'] = get_the_date('', $article_id);

        get_template_part('partials/content', 'image_card', $card_args);
      echo '</div>';
    }
  echo '</div>';
  get_template_part('partials/content', 'pagination');
}
wp_reset_postdata();