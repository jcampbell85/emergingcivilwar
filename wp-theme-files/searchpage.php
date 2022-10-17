<?php
/**
 * Template Name: Search Page
 * Description: Page Template with Search Field
 */
get_header(); ?>
<main id="main">
  <div class="container-fluid">
    <h1><?php echo esc_html__("Search', 'ecw"); ?></h1>
    <div class="search-page-form mx-4">
      <?php get_ecw_search_form('body'); ?>
    </div>
    <?php 
      if(have_posts()){
        while(have_posts()){
          the_post();
          the_content();
        }
      }
    ?>
  </div>
</main>
<?php get_footer();