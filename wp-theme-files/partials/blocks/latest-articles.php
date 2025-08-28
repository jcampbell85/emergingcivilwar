<?php
$num_posts = get_field('number_of_posts_to_show') ? get_field('number_of_posts_to_show') : get_option('posts_per_page');
$layout = get_field('layout_option');

$latest_args = array(
  'post_type' => 'post',
  'post_status' => 'publish',
  'posts_per_page' => $num_posts
);

if(get_field('show_featured_articles')){
  $featured = get_field('featured_articles');
  $latest_args['ignore_sticky_posts'] = true;

  if(is_array($featured)){
    $latest_args['post__in'] = $featured;
  }
  else{
    $latest_args['p'] = $featured;
  }
}
else{
  $author = get_field('author');
  $cat = get_field('article_category');

  if($author){
    $latest_args['author'] = $author;
  }
  if($cat){
    if(is_array($cat)){
      $latest_args['category__in'] = $cat;
    }
    else{
      $latest_args['cat'] = $cat;
    }
  }
}

$latest = new WP_Query($latest_args);

if($latest->have_posts()):
  if($layout == 'slider'): ?>
    <div id="articles-slider">
      <div class="swiper">
        <div class="swiper-wrapper">
          <?php while($latest->have_posts()): $latest->the_post(); ?>
            <div class="swiper-slide">
              <?php
                $card_args = array();
                $article_id = get_the_ID();
                $article_thumbnail = ecw_get_thumbnail('article_image', 'article-thumbnail', $article_id);

                $card_args['image_url'] = $article_thumbnail['image_url'];
                $card_args['image_alt'] = $article_thumbnail['image_alt'];
                $card_args['link'] = get_the_permalink($article_id);
                $card_args['title'] = get_the_title($article_id);
                $card_args['content'] = '';
                $card_args['author'] = get_the_author();
                $card_args['date'] = get_the_date('', $article_id);
                $card_args['comment_count'] = get_comments_number($article_id);
                $card_args['onclick'] = '';

                get_template_part('partials/content', 'image_card', $card_args);
              ?>
            </div>
          <?php endwhile; ?>
        </div>

        <div class="articles-slider-nav swiper-button-prev">
          <svg class="slider-arrow">
            <use xlink:href="#chevron-left" />
          </svg>
        </div>
        <div class="articles-slider-nav swiper-button-next">
          <svg class="slider-arrow">
            <use xlink:href="#chevron-right" />
          </svg>
        </div>
      </div>
    </div>
  <?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
      <?php while($latest->have_posts()): $latest->the_post(); ?>
        <div class="col">
          <?php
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
          ?>
        </div>
      <?php endwhile; ?>
    </div>
  <?php endif;
endif;
wp_reset_postdata();