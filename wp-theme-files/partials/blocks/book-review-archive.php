<div class="search-filter">
  <?php
    get_ecw_search_form('body', 'book-review');

    get_template_part('partials/content', 'sortby');
  ?>
</div>

<?php
$paged = get_query_var('paged') ? get_query_var('paged') : 1;
$orderby = get_query_var('orderby') ? get_query_var('orderby') : 'date';
$order = get_query_var('order') ? get_query_var('order') : 'DESC';

$reviews_args = array(
  'post_type' => 'post',
  'post_status' => 'publish',
  'paged' => $paged,
  'category_name' => 'book-review',
  'orderby' => $orderby,
  'order' => $order
);

$reviews = new WP_Query($reviews_args);
if($reviews->have_posts()){
  echo '<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">';
    while($reviews->have_posts()){
      $reviews->the_post();
      echo '<div class="col">';
        $card_args = array();
        $review_id = get_the_ID();
        $review_thumbnail = ecw_get_thumbnail('article_image', 'article-thumbnail', $review_id);
        
        $card_args['image_url'] = $review_thumbnail['image_url'];
        $card_args['image_alt'] = $review_thumbnail['image_alt'];
        $card_args['link'] = get_permalink($review_id);
        $card_args['title'] = get_the_title($review_id);
        $card_args['content'] = ecw_get_trimmed_excerpt(20, $review_id);
        $card_args['author'] = '';
        $card_args['date'] = get_the_date('', $review_id);

        get_template_part('partials/content', 'image_card', $card_args);
      echo '</div>';
    }
  echo '</div>';
  $pager_args['query'] = $reviews;
  get_template_part('partials/content', 'pagination', $pager_args);
}
wp_reset_postdata();