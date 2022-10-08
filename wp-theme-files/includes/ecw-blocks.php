<?php
if(!defined('ABSPATH')){ exit; }

function ecw_register_blocks(){
  if(function_exists('acf_register_block_type')){
    acf_register_block_type(array(
      'name' => 'prestyled-button',
      'title' => esc_html__('Pre-Styled Button', 'ecw'),
      'description' => esc_html__('Add a pre-styled button'),
      'category' => 'ecw-custom-blocks',
      'icon' => 'button',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/prestyled-button.php'
    ));

    acf_register_block_type(array(
      'name' => 'icon-content',
      'title' => esc_html__('Icon Content', 'ecw'),
      'description' => esc_html__('Icon on the left, content on the right. Can be linked', 'ecw'),
      'category' => 'ecw-custom-blocks',
      'icon' => 'screenoptions',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/icon-content.php',
      'supports' => array(
        'jsx' => true
      )
    ));

    acf_register_block_type(array(
      'name' => 'social-links',
      'title' => esc_html__('Social Links', 'ecw'),
      'description' => esc_html__('Show social links', 'ecw'),
      'category' => 'ecw-custom-blocks',
      'icon' => 'screenoptions',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/social-links.php'
    ));

    acf_register_block_type(array(
      'name' => 'hero-section',
      'title' => esc_html__('Hero Section', 'ecw'),
      'description' => esc_html__('Add a hero section', 'ecw'),
      'category' => 'ecw-custom-blocks',
      'icon' => 'superhero',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/hero-section.php',
      'supports' => array(
        'jsx' => true
      )
    ));

    acf_register_block_type(array(
      'name' => 'image-card',
      'title' => esc_html__('Image Card', 'ecw'),
      'description' => esc_html__('Add an image card.', 'ecw'),
      'category' => 'ecw-custom-blocks',
      'icon' => 'screenoptions',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/image-card.php'
    ));

    acf_register_block_type(array(
      'name' => 'latest-articles',
      'title' => esc_html__('Latest Articles', 'ecw'),
      'description' => esc_html__('Show a slider of the latest articles', 'ecw'),
      'category' => 'ecw-custom-blocks',
      'icon' => 'screenoptions',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/latest-articles.php'
    ));

    acf_register_block_type(array(
      'name' => 'explore-section',
      'title' => esc_html__('Explore Section', 'ecw'),
      'description' => esc_html__('Show a pre-laid out grid of linked boxes.', 'ecw'),
      'category' => 'ecw-custom-blocks',
      'icon' => 'screenoptions',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/explore-section.php'
    ));

    acf_register_block_type(array(
      'name' => 'icon-card',
      'title' => esc_html__('Icon Card', 'ecw'),
      'description' => esc_html__('Add a card with an icon', 'ecw'),
      'category' => 'ecw-custom-blocks',
      'icon' => 'screenoptions',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/icon-card.php'
    ));

    acf_register_block_type(array(
      'name' => 'accordion',
      'title' => esc_html__('Accordion', 'ecw'),
      'description' => esc_html__('Add an accordion section', 'ecw'),
      'category' => 'ecw-custom-blocks',
      'icon' => 'screenoptions',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/accordion.php',
      'supports' => array(
        'jsx' => true
      )
    ));

    acf_register_block_type(array(
      'name' => 'post-archive',
      'title' => esc_html__('ECW Post Archive', 'ecw'),
      'description' => esc_html__('Show an archive of blog posts.', 'ecw'),
      'category' => 'ecw-custom-blocks',
      'icon' => 'screenoptions',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/post-archive.php'
    ));

    acf_register_block_type(array(
      'name' => 'contributors-list',
      'title' => esc_html__('Contributors List', 'ecw'),
      'description' => esc_html__('Display a list of contributors by category', 'ecw'),
      'category' => 'ecw-custom-blocks',
      'icon' => 'screenoptions',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/contributors-list.php'
    ));

    acf_register_block_type(array(
      'name' => 'book-review-archive',
      'title' => esc_html__('Book Review Archive', 'ecw'),
      'description' => esc_html__('Show an archive of the Book Review category', 'ecw'),
      'category' => 'ecw-custom-blocks',
      'icon' => 'screenoptions',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/book-review-archive.php'
    ));

    acf_register_block_type(array(
      'name' => 'series-publications',
      'title' => esc_html__('Series Publications' , 'ecw'),
      'description' => esc_html__('Show a list of publications in a selected series', 'ecw'),
      'category' => 'ecw-custom-blocks',
      'icon' => 'screenoptions',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/series-publications.php'
    ));
  }
}