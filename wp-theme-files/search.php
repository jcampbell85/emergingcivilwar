<?php 
/**
 * Template file to show search results
 * 
 * @notes
 *  get_search_form();
 *  $result = get_search_query();
 *  echo sprintf(esc_html__('Showing results for "%s"', 'cai'), $result);
 */
get_header(); ?>
<main id="main">
  <div class="container-fluid">
    <?php if(have_posts()): ?>
      <header class="article-header">
        <h1 style="font-weight:bold; margin-bottom:40px;">  
          <?php
            printf(
              esc_html__('Showing results for "%s"', 'ecw'),
              '<em>' . esc_html(get_search_query()) . '</em>'
            );
          ?>
        </h1>
        <div class="search-page-form my-4">
          <?php get_ecw_search_form('body'); ?>
        </div>
      </header>
      <div class="article-main">
        <?php while(have_posts()): the_post(); ?>
          <?php get_template_part('partials/content', 'post_summary'); ?>
        <?php endwhile; ?>
      </div>
      <?php get_template_part('partials/content', 'pagination'); ?>
    <?php else: ?>
      <?php get_template_part('partials/content', 'none'); ?>
    <?php endif; ?>
  </div>
</main>
<?php get_footer();