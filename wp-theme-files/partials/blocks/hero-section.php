<?php 
$hero_image = get_field('hero_image'); 
if(!$hero_image){
  $hero_image = get_field('default_hero_image', 'option');
}
?>

<section id="hero" class="hero" style="background-image:url(<?php echo esc_url($hero_image['url']); ?>);">
  <div class="container-fluid">
    <div class="hero-caption">
      <?php echo '<InnerBlocks />'; ?>
    </div>
  </div>
</section>