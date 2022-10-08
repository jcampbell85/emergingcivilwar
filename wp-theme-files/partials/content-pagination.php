<?php if(function_exists('wp_pagenavi')): ?>
  <div class="pagination mt-5 text-center">
    <?php 
      if($args['query'] !== ''){
        wp_pagenavi(array('query' => $args['query']))
      }
      else{
        wp_pagenavi(); 
      }
    ?>
  </div>
<?php endif; 