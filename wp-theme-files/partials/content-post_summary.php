<div id="post-<?php the_ID(); ?>" <?php post_class('entry-summary mb-5'); ?>>
  <h2 class="mb-0 fw-bold"><?php the_title(); ?></h2>
  <?php the_excerpt(); ?>
  <a href="<?php the_permalink(); ?>" class="read-more"><?php echo esc_html__('Read more...', 'ecw'); ?></a>
</div>