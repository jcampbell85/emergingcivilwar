<?php
/**
 * Home page template file when Settings -> Reading -> Homepage is set.
 */

get_header(); ?>
<main id="main">
  <?php 
    if(have_posts()){
      while(have_posts()){
        the_post();
        the_content();
      }
    }
  ?>
</main>
<?php get_footer(); ?>