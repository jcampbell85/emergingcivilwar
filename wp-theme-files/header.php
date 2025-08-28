<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <meta http-equiv="cache-control" content="public">
  <meta http-equiv="cache-control" content="private">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <title><?php echo esc_html(bloginfo('name')); ?></title>

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>
  <header id="header">
    <div class="container-fluid">
      <nav class="navbar navbar-expand-xl">
        <a href="<?php echo esc_url(home_url()); ?>" class="header-logo">
          <?php
            $header_logo = get_field('header_logo', 'option');
            if($header_logo): ?>
              <img src="<?php echo esc_url($header_logo['url']); ?>"  class="" alt="<?php echo esc_attr($header_logo['alt']); ?>" />
          <?php else: ?>
            <h1><?php echo esc_html(bloginfo('name')); ?></h1>
          <?php endif; ?>
        </a>

        <div class="mobile-nav">
          <?php if(is_user_logged_in()): ?>
            <a href="<?php echo esc_url(wp_logout_url()); ?>" class="login-logout_mobile d-inline-block d-xl-none">
              <svg class="icon-author_mobile">
                <use href="#icon-author" />
              </svg>
            </a>
          <?php else: ?>
            <a href="<?php echo esc_url(wp_login_url()); ?>" class="login-logout_mobile d-inline-block d-xl-none">
              <svg class="icon-author_mobile">
                <use href="#icon-author" />
              </svg>
            </a>
          <?php endif; ?>

          <button type="button" 
              class="search-opener_mobile search-opener d-inline-block d-xl-none" 
              aria-controls=#off-canvas-search-form"
              aria-expanded="false"
              aria-label="<?php echo esc_attr__('Toggle Search Form', 'ecw'); ?>">
            <svg class="icon-search-opener_mobile">
              <use href="#icon-search" />
            </svg>
          </button>

          <button type="button" 
              class="navbar-toggler ms-1 collapsed"
              data-bs-toggle="offcanvas"
              data-bs-target="#header-nav"
              aria-controls="header-nav"
              aria-expanded="false"
              aria-label="<?php echo esc_attr__('Toggle Navigation', 'ecw'); ?>">
            <div class="animated-navbar-toggler">
              <span></span>
              <span></span>
              <span></span>
              <span></span>
            </div>
          </button>
        </div>

        <div id="header-nav" class="offcanvas offcanvas-end">
          <div class="offcanvas-header">
            <button type="button" class="btn-close-nav" data-bs-dismiss="offcanvas" aria-label="Close">
              <svg class="icon-close-nav">
                <use href="#icon-close" />
              </svg>
            </button>
          </div>
          <div class="offcanvas-body">
            <div class="navbar-top d-none d-xl-block">
              <?php if(is_user_logged_in()): ?>
                <a href="<?php echo esc_url(wp_logout_url()); ?>" class="masthead-icon">
                  <svg class="icon-author">
                    <use href="#icon-author" />
                  </svg>
                  <?php echo esc_html__('Logout', 'ecw'); ?>
                </a>
              <?php else: ?>
                <a href="<?php echo esc_url(wp_login_url()); ?>" class="masthead-icon">
                  <svg class="icon-author">
                    <use href="#icon-author" />
                  </svg>
                  <?php echo esc_html__('Author Login', 'ecw'); ?>
                </a>
              <?php endif; ?>
              <a href="#" class="masthead-icon search-opener ms-4">
                <svg class="icon-search-opener">
                  <use href="#icon-search" />
                </svg>
                <?php echo esc_html__('Search', 'ecw'); ?>
              </a>
            </div>

            <div class="navbar-bottom">
              <?php
                $header_nav_args = array(
                  'theme_location' => 'header-nav',
                  'menu' => '',
                  'container' => '',
                  'container_class' => '',
                  'menu_id' => '',
                  'menu_class' => 'navbar-nav',
                  'echo' => true,
                  'fallback_cb' => 'ecw_header_fallback_menu',
                  'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                  'depth' => 2,
                  'walker' => new bootstrap_5_wp_nav_menu_walker()
                );
                wp_nav_menu($header_nav_args);
              ?>
            </div>
          </div>
        </div>
      </nav>
    </div>
    <div id="off-canvas-search-form" class="">
      <?php echo get_ecw_search_form('header'); ?>
    </div>
  </header>

  <?php
    $hero_image = get_field('hero_image');
    if(!$hero_image){
      $hero_image = get_field('default_hero_image', 'option');
    }
  ?>
  <section id="hero" class="hero" style="background-image:url(<?php echo esc_url($hero_image['url']); ?>);">
    <div class="container-fluid">
      <div class="hero-caption">
        <?php
          $caption_type = get_field('hero_caption_type');
          if($caption_type == 'text_editor'){
            the_field('hero_caption_editor');
          }
          elseif($caption_type == 'fixed_fields'){
            $caption_title = get_field('hero_caption_title');
            $caption_subtitle = get_field('hero_caption_subtitle');
            $caption_link = get_field('hero_caption_link');
            if($caption_title){
              echo '<h1>' . esc_html($caption_title) . '</h1>';
            }
            if($caption_subtitle){
              echo '<p>' . esc_html($caption_subtitle) . '</p>';
            }
            if($caption_link){
              echo '<a href="' . esc_url($caption_link['url']) . '" class="btn-main">' . esc_html($caption_link['title']) . '</a>';
            }
          }
        ?>
      </div>
    </div>
  </section>