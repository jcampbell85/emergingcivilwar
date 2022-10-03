<?php 
if(!defined('ABSPATH')){ exit; }

function ecw_header_fallback_menu(){ ?>
  <ul class="navbar-nav">
    <li class="nav-item<?php if(is_front_page()){ echo ' active'; } ?>">
      <a href="<?php echo esc_url(home_url()); ?>" class="nav-link"><?php echo esc_html__('Home', 'ecw'); ?></a>
    </li>
  </ul>
<?php }