<?php
$num_posts = get_field('number_of_posts_to_show') ? get_field('number_of_posts_to_show') : get_option('posts_per_page');
$layout = get_field('layout_option');

$latest = new WP_Query(array(
  'post_type' => 'posts',
  'post_status' => 'publish',
  'posts_per_page' => $num_posts
));

if(get_field('show_featured_articles')){
  $featured = get_field('featured_articles');
  $latest['ignore_sticky_posts'] = true;

  if(is_array($featured)){
    $latest['post__in'] = $featured;
  }
  else{
    $latest['p'] = $featured;
  }
}
else{
  $author = get_field('author');
  $cat = get_field('article_category');

  if($author){
    $latest['author'] = $author;
  }
  if($cat){
    if(is_array($cat)){
      $latest['category__in'] = $cat;
    }
    else{
      $latest['cat'] = $cat;
    }
  }
}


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
                
                if(has_post_thumbnail($article_id)){
                  $card_args['image_url'] = get_the_post_thumbnail_url($article_id, 'article-thumbnail');
                  $card_args['image_alt'] = get_post_meta(get_post_thumbnail_id($article_id), '_wp_attachment_image_alt', true);
                }
                else{
                  $default_image = get_field('default_article_image', 'option');
                  $card_args['image_url'] = $default_image['sizes']['article-thumbnail'];
                  $card_args['image_alt'] = $default_image['alt'];
                }

                $card_args['link'] = get_the_permalink($article_id);
                $card_args['title'] = get_the_title($article_id);
                $card_args['content'] = '';
                $card_args['author'] = get_the_author();
                $card_args['date'] = get_the_date('', $article_id);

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
          ?>
        </div>
      <?php endwhile; ?>
    </div>
  <?php endif;
endif;
wp_reset_postdata();