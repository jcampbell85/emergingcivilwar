<?php
$class = 'icon-link align-items-start justify-content-start';
if(!empty($block['className'])){
  $class .= ' ' . $block['className'];
}

$icon_content_link = get_field('icon_content_link');
$icon_content_icon = get_field('icon_content_icon');

$onclick = '';
if(is_admin()){
  $onclick = ' onclick="return false;"';
}

if($icon_content_link): ?>
  <a href="<?php echo esc_url($icon_content_link['url']); ?>" class="<?php echo esc_attr($class); ?>" <?php echo $onclick; ?>>
<?php else: ?>
  <div class="<?php echo esc_attr($class); ?>">
<?php endif; ?>
  <div class="flex-shrink-0">
    <?php if($icon_content_icon): ?>
      <img src="<?php echo esc_url($icon_content_icon['url']); ?>" alt="<?php echo esc_attr($icon_content_icon['alt']); ?>" />
    <?php endif; ?>
  </div>
  <div class="ms-3">
    <?php echo '<InnerBlocks />'; ?>
  </div>
<?php echo ($icon_content_link) ? '</a>' : '</div>';