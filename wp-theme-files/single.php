<?php get_header(); ?>
<main id="main">
  <div class="container-fluid">
    <?php
      if(have_posts()){
        while(have_posts()){
          the_post();
          
          if(is_singular('contributor')){
            get_template_part('partials/content', 'single_contributor');
          }
          elseif(is_singular('publication')){
            get_template_part('partials/content', 'single_publication');
          }
          elseif(is_singular('ecw_event')){
            get_template_part('partials/content', 'single_ecw_event');
          }
          else{
            get_template_part('partials/content', 'single_article');
          }
        }
      }
      else{
        get_template_part('partials/content', 'none');
      }
    ?>
  </div>
</main>
<?php get_footer();