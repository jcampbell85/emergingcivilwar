<?php
$icon = get_field('icon_card_icon');
$link = get_field('icon_card_link');
?>

<div class="icon-card">
  <div class="icon-card_image">
    <?php if($icon): ?>
      <img src="<?php echo esc_url($icon['url']); ?>" alt="<?php echo esc_attr($icon['alt']); ?>" />
    <?php endif; ?>
  </div>
  <div class="icon-card_body">
    <h3><?php the_field('icon_card_title'); ?></h3>
    <?php the_field('icon_card_content'); ?>
  </div>
  <div class="icon-card_footer">
    <?php if($link): ?>
      <a href="<?php echo esc_url($link['url']); ?>" class="btn-main">
        <?php echo esc_html($link['title']); ?>
      </a>
    <?php endif; ?>
  </div>
</div>