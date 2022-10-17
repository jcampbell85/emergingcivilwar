<?php
$author = get_field('author');
$paged = get_query_var('paged') ? get_query_var('paged') : 1;

$author_posts = new WP_Query(array(
  'post_type' => 'post',
  'post_status' => 'publish',
  'paged' => $paged,
  'author' => $author
));

if($author_posts->have_posts()){
  echo '<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">';
    while($author_posts->have_posts()){
      $author_posts->the_post();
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
  //$pager_args['query'] = $author_posts;
  //get_template_part('partials/content', 'pagination', $pager_args);
  echo '<p class="my-5 text-center">';
    echo '<a href="' . get_author_posts_url($author) . '" class="btn-main">' . esc_html__('View More', 'ecw') . '</a>';
  echo '</p>';
}
wp_reset_postdata();