<?php
if(!defined('ABSPATH')){ exit; }

function ecw_create_post_types(){
  $cpt_contributor_args = array(
    'capability_type' => 'post',
    'public' => true,
    'exclude_from_search' => false,
    'publicly_queryable' => true,
    'menu_position' => 6,
    'menu_icon' => 'dashicons-id-alt',
    'query_var' => 'contributor',
    'has_archive' => false,
    'show_in_rest' => true,
    'supports' => array(
      'title',
      'editor',
      'custom-fields',
      'revisions',
      'thumbnail'
    ),
    'labels' => array(
      'name' => esc_html_x('Contributors', 'post type name', 'ecw'),
      'singular_name' => esc_html_x('Contributor', 'post type singular name', 'ecw'),
      'menu_name' => esc_html_x('Contributors', 'post type menu name', 'ecw'),
      'add_new_item' => esc_html__('Add New Contributor', 'ecw'),
      'search_items' => esc_html__('Search Contributors', 'ecw'),
      'edit_item' => esc_html__('Edit Contributor', 'ecw'),
      'view_item' => esc_html__('View Contributor', 'ecw'),
      'all_items' => esc_html__('All Contributors', 'ecw'),
      'not_found' => esc_html__('No Contributors Found', 'ecw')
    )
  );
  register_post_type('contributor', $cpt_contributor_args);

  $tax_contributor_cat_args = array(
    'hierarchical' => true,
    'show_admin_column' => true,
    'public' => true,
    'show_in_rest' => true,
    'labels' => array(
      'name' => esc_html_x('Contributor Categories', 'taxonomy name', 'ecw'),
      'singular_name' => esc_html_x('Contributor Category', 'taxonomy singular name', 'ecw'),
      'all_items' => esc_html__('All Contributor Categories', 'ecw'),
      'edit_item' => esc_html__('Edit Contributor Category', 'ecw'),
      'view_item' => esc_html__('View Contributor Category', 'ecw'),
      'update_item' => esc_html__('Update Contributor Category', 'ecw'),
      'add_new_item' => esc_html__('Add New Contributor Category', 'ecw'),
      'parent_item' => esc_html__('Parent Contributor Category', 'ecw'),
      'search_items' => esc_html__('Search Contributor Categories', 'ecw'),
      'popular_items' => esc_html__('Popular Contributor Categories', 'ecw'),
      'add_or_remove_item' => esc_html__('Add or Remove Contributor Category', 'ecw'),
      'not_found' => esc_html__('No Contributor Categories Found', 'ecw'),
      'back_to_items' => esc_html__('Back to Contributor Categories', 'ecw')
    )
  );
  register_taxonomy('contributor_category', 'contributor', $tax_contributor_cat_args);

  $tax_contributor_tag_args = array(
    'hierarchical' => false,
    'show_admin_column' => true,
    'public' => true,
    'show_in_rest' => true,
    'labels' => array(
      'name' => esc_html_x('Contributor Tags', 'taxonomy name', 'ecw'),
      'singular_name' => esc_html_x('Contributor Tag', 'taxonomy singular name', 'ecw'),
      'all_items' => esc_html__('All Contributor Tags', 'ecw'),
      'edit_item' => esc_html__('Edit Contributor Tags', 'ecw'),
      'view_item' => esc_html__('View Contributor Tags', 'ecw'),
      'update_item' => esc_html__('Update Contributor Tags', 'ecw'),
      'add_new_item' => esc_html__('Add New Contributor Tag', 'ecw'),
      'search_items' => esc_html__('Search Contributor Tags', 'ecw'),
      'popular_items' => esc_html__('Popular Contributor Tags', 'ecw'),
      'add_or_remove_item' => esc_html__('Add or Remove Contributor Tag', 'ecw'),
      'not_found' => esc_html__('No Contributor Tags Found', 'ecw'),
      'back_to_items' => esc_html__('Back to Contributor Tags', 'ecw')
    )
  );
  register_taxonomy('contributor_tag', 'contributor', $tax_contributor_tag_args);

  $cpt_publication_args = array(
    'capability_type' => 'post',
    'public' => true,
    //'hierarchical' => true,
    'exclude_from_search' => false,
    'publicly_queryable' => true,
    'menu_position' => 6,
    'menu_icon' => 'dashicons-book-alt',
    'query_var' => 'publication',
    'has_archive' => false,
    'show_in_rest' => true,
    'supports' => array(
      'title',
      'editor',
      'custom-fields',
      'revisions',
      'thumbnail',
      'page-attributes',
      'author'
    ),
    'labels' => array(
      'name' => esc_html_x('Publications', 'post type name', 'ecw'),
      'singular_name' => esc_html_x('Publication', 'post type singular name', 'ecw'),
      'menu_name' => esc_html_x('Publications', 'post type menu name', 'ecw'),
      'add_new_item' => esc_html__('Add New Publication', 'ecw'),
      'search_items' => esc_html__('Search Publications', 'ecw'),
      'edit_item' => esc_html__('Edit Publication', 'ecw'),
      'view_item' => esc_html__('View Publication', 'ecw'),
      'all_items' => esc_html__('All Publications', 'ecw'),
      'not_found' => esc_html__('No Publications Found', 'ecw')
    )
  );
  register_post_type('publication', $cpt_publication_args);

  $tax_publication_cat_args = array(
    'hierarchical' => true,
    'show_admin_column' => true,
    'public' => true,
    'show_in_rest' => true,
    'labels' => array(
      'name' => esc_html_x('Publication Series', 'taxonomy name', 'ecw'),
      'singular_name' => esc_html_x('Publication Series', 'taxonomy singular name', 'ecw'),
      'all_items' => esc_html__('All Publication Series', 'ecw'),
      'edit_item' => esc_html__('Edit Publication Series', 'ecw'),
      'view_item' => esc_html__('View Publication Series', 'ecw'),
      'update_item' => esc_html__('Update Publication Series', 'ecw'),
      'add_new_item' => esc_html__('Add New Publication Series', 'ecw'),
      'parent_item' => esc_html__('Parent Publication Series', 'ecw'),
      'search_items' => esc_html__('Search Publication Series', 'ecw'),
      'popular_items' => esc_html__('Popular Publication Series', 'ecw'),
      'add_or_remove_item' => esc_html__('Add or Remove Publication Series', 'ecw'),
      'not_found' => esc_html__('No Publication Series Found', 'ecw'),
      'back_to_items' => esc_html__('Back to Publication Series', 'ecw')
    )
  );
  register_taxonomy('publication_series', 'publication', $tax_publication_cat_args);

  $tax_publication_tag_args = array(
    'hierarchical' => false,
    'show_admin_column' => true,
    'public' => true,
    'show_in_rest' => true,
    'labels' => array(
      'name' => esc_html_x('Publication Tags', 'taxonomy name', 'ecw'),
      'singular_name' => esc_html_x('Publication Tag', 'taxonomy singular name', 'ecw'),
      'all_items' => esc_html__('All Publication Tags', 'ecw'),
      'edit_item' => esc_html__('Edit Publication Tags', 'ecw'),
      'view_item' => esc_html__('View Publication Tags', 'ecw'),
      'update_item' => esc_html__('Update Publication Tags', 'ecw'),
      'add_new_item' => esc_html__('Add New Publication Tag', 'ecw'),
      'search_items' => esc_html__('Search Publication Tags', 'ecw'),
      'popular_items' => esc_html__('Popular Publication Tags', 'ecw'),
      'add_or_remove_item' => esc_html__('Add or Remove Publication Tag', 'ecw'),
      'not_found' => esc_html__('No Publication Tags Found', 'ecw'),
      'back_to_items' => esc_html__('Back to Publication Tags', 'ecw')
    )
  );
  register_taxonomy('publication_tag', 'publication', $tax_publication_tag_args);

  $cpt_ecw_event_args = array(
    'capability_type' => 'post',
    'public' => true,
    'exclude_from_search' => false,
    'publicly_queryable' => true,
    'menu_position' => 6,
    'menu_icon' => 'dashicons-tickets-alt',
    'query_var' => 'ecw_event',
    'has_archive' => false,
    'show_in_rest' => true,
    'supports' => array(
      'title',
      'editor',
      'custom-fields',
      'revisions',
      'thumbnail'
    ),
    'labels' => array(
      'name' => esc_html_x('ECW Events', 'post type name', 'ecw'),
      'singular_name' => esc_html_x('ECW Event', 'post type singular name', 'ecw'),
      'menu_name' => esc_html_x('ECW Events', 'post type menu name', 'ecw'),
      'add_new_item' => esc_html__('Add New ECW Event', 'ecw'),
      'search_items' => esc_html__('Search ECW Events', 'ecw'),
      'edit_item' => esc_html__('Edit ECW Event', 'ecw'),
      'view_item' => esc_html__('View ECW Event', 'ecw'),
      'all_items' => esc_html__('All ECW Events', 'ecw'),
      'not_found' => esc_html__('No ECW Events Found', 'ecw')
    )
  );
  register_post_type('ecw_event', $cpt_ecw_event_args);

  $tax_ecw_event_cat_args = array(
    'hierarchical' => true,
    'show_admin_column' => true,
    'public' => true,
    'show_in_rest' => true,
    'labels' => array(
      'name' => esc_html_x('ECW Event Categories', 'taxonomy name', 'ecw'),
      'singular_name' => esc_html_x('ECW Event Category', 'taxonomy singular name', 'ecw'),
      'all_items' => esc_html__('All ECW Event Categories', 'ecw'),
      'edit_item' => esc_html__('Edit ECW Event Category', 'ecw'),
      'view_item' => esc_html__('View ECW Event Category', 'ecw'),
      'update_item' => esc_html__('Update ECW Event Category', 'ecw'),
      'add_new_item' => esc_html__('Add New ECW Event Category', 'ecw'),
      'parent_item' => esc_html__('Parent ECW Event Category', 'ecw'),
      'search_items' => esc_html__('Search ECW Event Categories', 'ecw'),
      'popular_items' => esc_html__('Popular ECW Event Categories', 'ecw'),
      'add_or_remove_item' => esc_html__('Add or Remove ECW Event Category', 'ecw'),
      'not_found' => esc_html__('No ECW Event Categories Found', 'ecw'),
      'back_to_items' => esc_html__('Back to ECW Event Categories', 'ecw')
    )
  );
  register_taxonomy('ecw_event_category', 'event', $tax_ecw_event_cat_args);
}