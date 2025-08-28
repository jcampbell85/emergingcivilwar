<a href="<?php echo esc_url($args['link']); ?>" class="image-card"<?php echo $args['onclick']; ?>>
  <div class="image-card_image" style="background-image:url(<?php echo esc_url($args['image_url']); ?>);"></div>
  <div class="image-card_body">
    <h4 class="image-card_title"><?php echo wp_kses_post($args['title']); ?></h4>
    <?php if($args['author'] !== ''): ?>
      <p class="image-card_author">by <?php echo esc_html($args['author']); ?></p>
    <?php endif; ?>
    <?php if($args['date'] !== ''): ?>
      <p class="image-card_date">Posted on <?php echo esc_html($args['date']); ?></p>
    <?php endif; ?>
    <?php if($args['comment_count'] > 0): ?>
      <p class="fst-italic"><?php echo sprintf(ngettext("%d Comment", "%d Comments", $args['comment_count']), $args['comment_count']); ?></p>
    <?php endif; ?>
    <?php if($args['content'] !== ''): ?>
      <p class="image-card_content"><?php echo wp_kses_post($args['content']); ?></p>
    <?Php endif; ?>
  </div>
</a>