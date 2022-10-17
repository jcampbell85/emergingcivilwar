<?php get_header(); ?>
<main id="main">
  <?php 
    if(have_posts()){
      while(have_posts()){
        the_post();
        the_content();

        get_template_part('partials/content', 'edit_link');
      }
    }
    else{
      get_template_part('partials/content', 'none');
    }
  ?>
</main>
<?php get_footer();