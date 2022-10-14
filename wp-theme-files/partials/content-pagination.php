<?php if(function_exists('wp_pagenavi')): ?>
  <div class="ecw-pagination my-5 text-center">
    <?php 
      if(isset($args['query']) && $args['query'] !== ''){
        wp_pagenavi(array('query' => $args['query']));
      }
      else{
        wp_pagenavi(); 
      }
    ?>
  </div>
<?php endif; 