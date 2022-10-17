<?php
$publication_series = get_field('publication_series');
//$paged = get_query_var('paged') ? get_query_var('paged') : 1;
$current_id = get_the_ID();

$series = new WP_Query(array(
  'post_type' => 'publication',
  'post_status' => 'publish',
  //'paged' => $paged,
  'posts_per_page' => -1,
  'tax_query' => array(
    array(
      'taxonomy' => 'publication_series',
      'field' => 'term_id',
      'terms' => $publication_series,
      'include_children' => false
    )
  ), 
  'post__not_in' => array($current_id)
));

if($series->have_posts()): ?>
  <?php while($series->have_posts()): $series->the_post(); ?>
    <a href="<?php echo the_permalink(); ?>" class="horizontal-card">
      <div class="row g-0">
        <div class="col-md-3 col-lg-4 image-side">
          <?php
            $series_thumbnail = ecw_get_thumbnail('publication_image', 'thumbnail', get_the_ID());
          ?>
          <img src="<?php echo esc_url($series_thumbnail['image_url']); ?>" alt="<?php echo esc_attr($series_thumbnail['image_alt']); ?>" />
        </div>
        <div class="col-md-9 col-lg-8 text-side">
          <h3 class="horizontal-card_title"><?php the_title(); ?></h3>
          <p class="horizontal-card_author">by <strong><?php echo esc_html(get_the_author()); ?></strong></p>
          <?php the_excerpt(); ?>
        </div>
      </div>
    </a>
  <?php endwhile; ?>
  <?php
    //$pager_args['query'] = $series;
    //get_template_part('partials/content', 'pagination', $pager_args);
  ?>
<?php endif; 
wp_reset_postdata();