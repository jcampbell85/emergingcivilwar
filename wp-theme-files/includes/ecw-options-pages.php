<?php
if(!defined('ABSPATH')){ exit; }

function ecw_acf_options_pages(){
  if(function_exists('acf_add_options_page')){
    acf_add_options_page(array(
      'page_title' => esc_html__('ECW Settings', 'ecw'),
      'menu_title' => esc_html__('ECW Settings', 'ecw'),
      'menu_slug' => 'ecw-settings',
      'parent_slug' => '',
      'capability' => 'customize'
    ));

    acf_add_options_sub_page(array(
      'page_title' => esc_html__('Company Information', 'ecw'),
      'menu_title' => esc_html__('Company Information', 'ecw'),
      'parent_slug' => 'ecw-settings'
    ));

    acf_add_options_sub_page(array(
      'page_title' => esc_html__('Site Defaults', 'ecw'),
      'menu_title' => esc_html__('Site Defaults', 'ecw'),
      'parent_slug' => 'ecw-settings'
    ));

    acf_add_options_sub_page(array(
      'page_title' => esc_html__('Footer Quick Links', 'ecw'),
      'menu_title' => esc_html__('Footer Quick Links', 'ecw'),
      'parent_slug' => 'ecw-settings'
    ));
  }
}