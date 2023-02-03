<div class="search-filter">
  <?php 
    get_ecw_search_form('body');

    wp_dropdown_categories(array(
      'show_option_none' => esc_html__('Select Category', 'ecw'),
      'value_field' => 'slug',
      'class' => 'cat-select form-select',
      'orderby' => 'name',
      'order' => 'ASC'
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
        $article_thumbnail = ecw_get_thumbnail('article_image', 'article-thumbnail', $article_id);

        $card_args['image_url'] = $article_thumbnail['image_url'];
        $card_args['image_alt'] = $article_thumbnail['image_alt'];
        $card_args['link'] = get_permalink($article_id);
        $card_args['title'] = get_the_title($article_id);
        $card_args['content'] = '';
        $card_args['author'] = get_the_author();
        $card_args['date'] = get_the_date('', $article_id);
        $card_args['comment_count'] = get_comments_number($article_id);
        $card_args['onclick'] = $is_preview ? ' onclick="return false;"' : '';

        get_template_part('partials/content', 'image_card', $card_args);
      echo '</div>';
    }
  echo '</div>';
  $pager_args['query'] = $articles;
  get_template_part('partials/content', 'pagination', $pager_args);
}
wp_reset_postdata();