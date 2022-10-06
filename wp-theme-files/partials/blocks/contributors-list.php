<?php
$cat = get_field('contributor_category', 'ecw');
$contributors = new WP_Query(array(
  'post_type' => 'contributor',
  'post_status' => 'publish',
  'posts_per_page' => -1
));

if($cat){
  if(is_array($cat)){
    $contributors['category__in'] = $cat;
  }
  else{
    $contributors['cat'] = $cat;
  }
}

if($contributors->have_posts()){
  echo '<div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">';
    while($contributors->have_posts()){
      $contributors->the_post();
      echo '<div class="col">';
        $card_args = array();
        $contributor_id = get_the_ID();

        if(has_post_thumbnail($contributor_id)){
          $card_args['image_url'] = get_the_post_thumbnail_url($contributor_id, 'card-thumbnail');
          $card_args['image_alt'] = get_post_meta(get_post_thumbnail_id($contributor_id), '_wp_attachment_image_alt', true);
        }
        else{
          $default_image = get_field('default_contributor_image', 'option');
          $card_args['image_url'] = $default_image['sizes']['card-thumbnail'];
          $card_args['image_alt'] = $default_image['alt'];
        }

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