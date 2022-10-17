<?php
$cat = get_field('contributor_category');
$contributors = new WP_Query(array(
  'post_type' => 'contributor',
  'post_status' => 'publish',
  'posts_per_page' => -1,
  'tax_query' => array(
    array(
      'taxonomy' => 'contributor_category',
      'field' => 'term_id',
      'terms' => $cat
    )
  )
));

if($contributors->have_posts()){
  echo '<div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">';
    while($contributors->have_posts()){
      $contributors->the_post();
      echo '<div class="col">';
        $card_args = array();
        $contributor_id = get_the_ID();
        $contributor_thumbnail = ecw_get_thumbnail('contributor_image', 'card-thumbnail', $contributor_id);

        $card_args['image_url'] = $contributor_thumbnail['image_url'];
        $card_args['image_alt'] = $contributor_thumbnail['image_alt'];
        $card_args['link'] = get_permalink($contributor_id);
        $card_args['title'] = get_the_title($contributor_id);
        $card_args['content'] = get_field('contributor_title', $contributor_id);
        $card_args['author'] = '';
        $card_args['date'] = '';

        get_template_part('partials/content', 'image_card', $card_args);
      echo '</div>';
    }
  echo '</div>';
}
wp_reset_postdata();