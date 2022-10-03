<?php
if(!defined('ABSPATH')){ exit; }

function ecw_widgets_init(){
  register_sidebar(
    array(
      'name' => esc_html__('Footer Widget 1', 'ecw'),
      'id' => 'footer-widget-1',
      'description' => esc_html__('Add widgets here to appear in column 1 of the footer', 'ecw'),
      'before_widget' => '<div id="%1$s" class="widget %2$s">',
      'after_widget' => '</div>',
      'before_title' => '<h4>',
      'after_title' => '</h4>',
      'show_in_rest' => true
    )
  );

  register_sidebar(
    array(
      'name' => esc_html__('Footer Widget 2', 'ecw'),
      'id' => 'footer-widget-2',
      'description' => esc_html__('Add widgets here to appear in column 2 of the footer', 'ecw'),
      'before_widget' => '<div id="%1$s" class="widget %2$s">',
      'after_widget' => '</div>',
      'before_title' => '<h4>',
      'after_title' => '</h4>',
      'show_in_rest' => true
    )
  );

  register_sidebar(
    array(
      'name' => esc_html__('Footer Widget 3', 'ecw'),
      'id' => 'footer-widget-3',
      'description' => esc_html__('Add widgets here to appear in column 3 of the footer', 'ecw'),
      'before_widget' => '<div id="%1$s" class="widget %2$s">',
      'after_widget' => '</div>',
      'before_title' => '<h4>',
      'after_title' => '</h4>',
      'show_in_rest' => true
    )
  );

  register_sidebar(
    array(
      'name' => esc_html__('Footer Widget 4', 'ecw'),
      'id' => 'footer-widget-4',
      'description' => esc_html__('Add widgets here to appear in column 4 of the footer', 'ecw'),
      'before_widget' => '<div id="%1$s" class="widget %2$s">',
      'after_widget' => '</div>',
      'before_title' => '<h4>',
      'after_title' => '</h4>',
      'show_in_rest' => true
    )
  );
}