<?php if(get_field('show_footer_quick_links')): ?>
  <section class="icon-link-row">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-6 col-lg-3">
          <?php
            $quick_link_1_link = get_field('quick_link_1_link', 'option');
            $quick_link_1_icon = get_field('quick_link_1_icon', 'option');
            $quick_link_1_title = get_field('quick_link_1_title', 'option');
          ?>
          <a href="<?php echo esc_url($quick_link_1_link['url']); ?>" class="icon-link">
            <div class="flex-shrink-0">
              <?php if($quick_link_1_icon): ?>
                <img src="<?php echo esc_url($quick_link_1_icon['url']); ?>" alt="<?php echo esc_attr($quick_link_1_icon['alt']); ?>" />
              <?php endif; ?>
            </div>
            <div class="ms-3">
              <h3><?php echo esc_html($quick_link_1_title); ?></h3>
            </div>
          </a>
        </div>
  
        <div class="col-md-6 col-lg-3">
          <?php
            $quick_link_2_link = get_field('quick_link_2_link', 'option');
            $quick_link_2_icon = get_field('quick_link_2_icon', 'option');
            $quick_link_2_title = get_field('quick_link_2_title', 'option');
          ?>
          <a href="<?php echo esc_url($quick_link_2_link['url']); ?>" class="icon-link">
            <div class="flex-shrink-0">
              <?php if($quick_link_2_icon): ?>
                <img src="<?php echo esc_url($quick_link_2_icon['url']); ?>" alt="<?php echo esc_attr($quick_link_2_icon['alt']); ?>" />
              <?php endif; ?>
            </div>
            <div class="ms-3">
              <h3><?php echo esc_html($quick_link_2_title); ?></h3>
            </div>
          </a>
        </div>
  
        <div class="col-md-6 col-lg-3">
          <?php
            $quick_link_3_link = get_field('quick_link_3_link', 'option');
            $quick_link_3_icon = get_field('quick_link_3_icon', 'option');
            $quick_link_3_title = get_field('quick_link_3_title', 'option');
          ?>
          <a href="<?php echo esc_url($quick_link_3_link['url']); ?>" class="icon-link">
            <div class="flex-shrink-0">
              <?php if($quick_link_3_icon): ?>
                <img src="<?php echo esc_url($quick_link_3_icon['url']); ?>" alt="<?php echo esc_attr($quick_link_3_icon['alt']); ?>" />
              <?php endif; ?>
            </div>
            <div class="ms-3">
              <h3><?php echo esc_html($quick_link_3_title); ?></h3>
            </div>
          </a>
        </div>
  
        <div class="col-md-6 col-lg-3">
          <?php
            $quick_link_4_link = get_field('quick_link_4_link', 'option');
            $quick_link_4_icon = get_field('quick_link_4_icon', 'option');
            $quick_link_4_title = get_field('quick_link_4_title', 'option');
          ?>
          <a href="<?php echo esc_url($quick_link_4_link['url']); ?>" class="icon-link">
            <div class="flex-shrink-0">
              <?php if($quick_link_4_icon): ?>
                <img src="<?php echo esc_url($quick_link_4_icon['url']); ?>" alt="<?php echo esc_attr($quick_link_4_icon['alt']); ?>" />
              <?php endif; ?>
            </div>
            <div class="ms-3">
              <h3><?php echo esc_html($quick_link_4_title); ?></h3>
            </div>
          </a>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>

  <footer id="footer">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12 col-xl-3">
          <div class="logo-copyright">
            <a href="<?php echo esc_url(home_url()); ?>">
              <?php
                $footer_logo = get_field('footer_logo', 'option');
                if($footer_logo): ?>
                  <img src="<?php echo esc_url($footer_logo['url']); ?>" alt="<?php echo esc_attr($footer_logo['alt']); ?>" />
              <?php else: ?>
                <h2><?php echo esc_html(bloginfo('name')); ?></h2>
              <?php endif; ?>
            </a>
            <p>&copy;<?php echo date('Y'); ?> <?php echo esc_html(bloginfo('name')); ?></p>
            <p>website by <a href="https://childressagency.com" target="_blank">Childress Agency</a></p>
          </div>
        </div>
        <div class="col-12 col-xl-9">
          <div class="row">
            <div class="col-lg-6">
              <div class="row">
                <div class="col-sm-6">
                  <?php
                    if(is_active_sidebar('footer-widget-1')){
                      dynamic_sidebar('footer-widget-1');
                    }
                  ?>
                </div>
                <div class="col-sm-6">
                  <?php
                    if(is_active_sidebar('footer-widget-2')){
                      dynamic_sidebar('footer-widget-2');
                    }
                  ?>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="row">
                <div class="col-sm-6 col-lg-5">
                  <?php
                    if(is_active_sidebar('footer-widget-3')){
                      dynamic_sidebar('footer-widget-3');
                    }
                  ?>
                </div>
                <div class="col-sm-6 col-lg-4">
                  <?php
                    if(is_active_sidebar('footer-widget-4')){
                      dynamic_sidebar('footer-widget-4');
                    }
                  ?>
                </div>
                <div class="col-lg-3">
                  <div class="social">
                    <?php get_template_part('partials', 'social_links'); ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <?php get_template_part('partials/sprites.svg'); ?>
  <?php wp_footer(); ?>
</body>
</html>