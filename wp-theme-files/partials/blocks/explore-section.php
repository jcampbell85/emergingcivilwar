<?php
  $class = 'explore-cards';
  if(!empty($block['className'])){
    $class .= ' ' . $block['className'];
  }
?>
<section class="<?php echo esc_attr($class); ?>">
  <div class="row">
    <div class="col-lg-6">
      <?php
        $card_1_link = get_field('explore_card_1_link');
        $card_1_bg_image = get_field('explore_card_1_bg_image');
        $card_1_icon = get_field('explore_card_1_icon');
      ?>
      <a href="<?php echo esc_url($card_1_link['url']); ?>" id="explore-card-1" class="explore-card">
        <div class="explore-card_bg" style="background-image:url(<?php echo esc_url($card_1_bg_image['url']); ?>);"></div>
        <div class="explore-card_caption">
          <?php if($card_1_icon): ?>
            <img src="<?php echo esc_url($card_1_icon['url']); ?>" alt="<?php echo esc_attr($card_1_icon['alt']); ?>" />
          <?php endif; ?>
          <h3><?php echo esc_html($card_1_link['title']); ?></h3>
        </div>
      </a>
    </div>
    <div class="col-lg-6">
      <div class="row">
        <div class="col-md-8">
          <?php
            $card_2_link = get_field('explore_card_2_link');
            $card_2_bg_image = get_field('explore_card_2_bg_image');
            $card_2_icon = get_field('explore_card_2_icon');
          ?>
          <a href="<?php echo esc_url($card_2_link['url']); ?>" id="explore-card-2" class="explore-card">
            <div class="explore-card_bg" style="background-image:url(<?php echo esc_url($card_2_bg_image['url']); ?>);"></div>
            <div class="explore-card_caption">
              <?php if($card_2_icon): ?>
                <img src="<?php echo esc_url($card_2_icon['url']); ?>" alt="<?php echo esc_attr($card_2_icon['alt']); ?>" />
              <?php endif; ?>
              <h4><?php echo esc_html($card_2_link['title']); ?></h4>
            </div>
          </a>  
        </div>
        <div class="col-md-4">
          <?php 
            $card_3_link = get_field('explore_card_3_link');
            $card_3_bg_image = get_field('explore_card_3_bg_image');
            $card_3_icon = get_field('explore_card_3_icon');
          ?>
          <a href="<?php echo esc_url($card_3_link['url']); ?>" id="explore-card-3" class="explore-card">
            <div class="explore-card_bg" style="background-image:url(<?php echo esc_url($card_3_bg_image['url']); ?>);"></div>
            <div class="explore-card_caption">
              <?php if($card_3_icon): ?>
                <img src="<?php echo esc_url($card_3_icon['url']); ?>" alt="<?php echo esc_attr($card_3_icon['alt']); ?>" />
              <?php endif; ?>
              <h4><?php echo esc_html($card_3_link['title']); ?></h4>
            </div>
          </a>
        </div>
      </div>
      <div class="row">
        <div class="col-md-8">
          <?php
            $card_4_link = get_field('explore_card_4_link');
            $card_4_bg_image = get_field('explore_card_4_bg_image');
            $card_4_icon = get_field('explore_card_4_icon');
          ?>
          <a href="<?php echo esc_url($card_4_link['url']); ?>" id="explore-card-4" class="explore-card">
            <div class="explore-card_bg" style="background-image:url(<?php echo esc_url($card_4_bg_image['url']); ?>);"></div>
            <div class="explore-card_caption">
              <?php if($card_4_icon): ?>
                <img src="<?php echo esc_url($card_4_icon['url']); ?>" alt="<?php echo esc_attr($card_4_icon['alt']); ?>" />
              <?php endif; ?>
              <h4><?php echo esc_html($card_4_link['title']); ?></h4>
            </div>
          </a>
        </div>
        <div class="col-md-4">
          <?php
            $card_5_link = get_field('explore_card_5_link');
            $card_5_bg_image = get_field('explore_card_5_bg_image');
            $card_5_icon = get_field('explore_card_5_icon');
          ?>
          <a href="<?php echo esc_url($card_5_link['url']); ?>" id="explore-card-5" class="explore-card">
            <div class="explore-card_bg" style="background-image:url(<?php echo esc_url($card_5_bg_image['url']); ?>);"></div>
            <div class="explore-card_caption">
              <?php if($card_5_icon): ?>
                <img src="<?php echo esc_url($card_5_icon['url']); ?>" alt="<?php echo esc_attr($card_5_icon['alt']); ?>" />
              <?php endif; ?>
              <h4><?php echo esc_html($card_5_link['title']); ?></h4>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>