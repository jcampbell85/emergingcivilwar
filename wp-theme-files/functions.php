<?php
if(!defined('ABSPATH')){ exit; }
if(!defined('WP_DEBUG')){ define('WP_DEBUG', true); }

if(WP_DEBUG === true){
  add_action('wp_footer', 'show_template');
}
function show_template() {
	global $template;
	print_r($template);
}

//hide acf Custom Fields menu item (uncomment next line)
add_filter('acf/settings/show_admin', '__return_false');

/**
 * customize the color palette
 */
function ecw_color_palette(){
  $color_palette = array(
    'color_main'  => '#0E4353',
    'color_alt_1' => '#8F2120',
    'color_alt_2' => '#378E97',
    'color_alt_3' => '#050505',
    'color_alt_4' => '#f8f8f8',
    'black'       => '#000000',
    'white'       => '#ffffff'
  );

  return $color_palette;
}

/**
 * customize the font sizes
 */
function ecw_font_sizes(){
  $font_sizes = array(
    'XS'  => 16,
    'S'   => 18,
    'N'   => 20,
    'M'   => 28,
    'L'   => 40,
    'XL'  => 54,
    'XXL' => 60
  );

  return $font_sizes;
}

/**
 * Use cdn jquery instead of WordPress'
 */
add_action('wp_enqueue_scripts', 'jquery_cdn');
function jquery_cdn(){
  if(!is_admin()){
    wp_deregister_script('jquery');
    wp_register_script('jquery', 'https://code.jquery.com/jquery-3.6.0.min.js', false, null, true);
    wp_enqueue_script('jquery');
  }
}

/**
 * Enqueue scripts
 */
add_action('wp_enqueue_scripts', 'ecw_scripts');
function ecw_scripts(){
  wp_register_script(
    'bootstrap-scripts',
    'https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js',
    array('jquery'),
    '',
    true
  );

  wp_register_script(
    'ecw-scripts',
    get_stylesheet_directory_uri() . '/js/custom-scripts.min.js',
    array('jquery', 'bootstrap-scripts'),
    '',
    true
  );

  wp_enqueue_script('bootstrap-scripts');
  wp_enqueue_script('ecw-scripts');

  wp_add_inline_script(
    'ecw-scripts',
    'const ecwInfo = ' . json_encode(array(
      'homeUrl' => home_url()
    )),
    'before'
  );
}

/**
 * Add integrity check to cdn scripts
 */
add_filter('script_loader_tag', 'ecw_add_script_meta', 10, 2);
function ecw_add_script_meta($tag, $handle){
  switch($handle){
    case 'jquery':
      $tag = str_replace('></script>', ' integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>', $tag);
      break;

    case 'bootstrap-scripts':
      $tag = str_replace('></script>', ' integrity="sha384-u1OknCvxWvY5kfmNBILK2hRnQC3Pr17a+RTT6rIHI7NnikvbZlHgTPOOmMi466C8" crossorigin="anonymous"></script>', $tag);
      break;
  }

  return $tag;
}

/**
 * Enqueue styles
 */
add_action('wp_enqueue_scripts', 'ecw_styles');
function ecw_styles(){
  wp_register_style(
    'google-fonts',
    'https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=League+Spartan:wght@400;700&display=swap'
  );

  wp_register_style(
    'ecw-css',
    get_stylesheet_directory_uri() . '/style.css',
    array(),
    '1.2'
  );

  wp_enqueue_style('google-fonts');
  wp_enqueue_style('ecw-css');
}

/**
 * Enqueue block editor styles
 */
//add_action('enqueue_block_editor_assets', 'ecw_admin_styles');
//function ecw_admin_styles(){
//  wp_enqueue_style(
//    'ecw-editor-style',
//    get_stylesheet_directory_uri() . '/editor.css',
//    array('wp-edit-blocks')
//  );
//}

/**
 * Setup theme options and support
 */
add_action('after_setup_theme', 'ecw_setup');
function ecw_setup(){
  add_theme_support('post-thumbnails');
  //add_image_size( string $name, int $width, int $height, bool|array $crop = false )
  add_image_size('article-thumbnail', 400, 225, true);
  add_image_size('card-thumbnail', 300, 280, true);

  add_theme_support(
    'html5',
    array(
      'comment-form',
      'comment-list',
      'gallery',
      'caption',
      'style',
      'script',
      'navigation-widgets'
    )
  );

  add_theme_support('editor-styles');
  //add_theme_support('wp-block-styles');
  add_theme_support('responsive-embeds');
  add_theme_support('align-wide');
  add_theme_support('custom-line-height');
  add_theme_support('custom-spacing');

  add_editor_style('editor.css');

  /**
   * Define editor font sizes for blocks
   */
  $font_sizes = ecw_font_sizes();
  add_theme_support(
    'editor-font-sizes',
    array(
      array(
        'name' => esc_html__('Extra small', 'ecw'),
        'shortName' => esc_html_x('XS', 'Font size', 'ecw'),
        'size' => $font_sizes['XS'],
        'slug' => 'extra-small'
      ),
      array(
        'name' => esc_html__('Small', 'ecw'),
        'shortName' => esc_html_x('S', 'Font size', 'ecw'),
        'size' => $font_sizes['S'],
        'slug' => 'small'
      ),
      array(
        'name' => esc_html__('Normal', 'ecw'),
        'shortName' => esc_html_x('N', 'Font size', 'ecw'),
        'size' => $font_sizes['N'],
        'slug' => 'normal'
      ),
      array(
        'name' => esc_html__('Medium', 'ecw'),
        'shortName' => esc_html_x('M', 'Font size', 'ecw'),
        'size' => $font_sizes['M'],
        'slug' => 'medium'
      ),
      array(
        'name' => esc_html__('Large', 'ecw'),
        'shortName' => esc_html_x('L', 'Font size', 'ecw'),
        'size' => $font_sizes['L'],
        'slug' => 'large'
      ),
      array(
        'name' => esc_html__('Extra Large', 'ecw'),
        'shortName' => esc_html_x('XL', 'Font size', 'ecw'),
        'size' => $font_sizes['XL'],
        'slug' => 'extra-large'
      ),
      array(
        'name' => esc_html__('Huge', 'ecw'),
        'shortName' => esc_html_x('XXL', 'Font size', 'ecw'),
        'size' => $font_sizes['XXL'],
        'slug' => 'huge'
      )
    )
  );

  /**
   * Define custom color palette for blocks
   */
  $color_palette = ecw_color_palette();

  add_theme_support(
    'editor-color-palette',
    array(
      array(
        'name' => esc_html__('Color Main', 'ecw'),
        'slug' => 'color-main',
        'color' => $color_palette['color_main']
      ),
      array(
        'name' => esc_html__('Color Alt 1', 'ecw'),
        'slug' => 'color-alt-1',
        'color' => $color_palette['color_alt_1']
      ),
      array(
        'name' => esc_html__('Color Alt 2', 'ecw'),
        'slug' => 'color-alt-2',
        'color' => $color_palette['color_alt_2']
      ),
      array(
        'name' => esc_html__('Color Alt 3', 'ecw'),
        'slug' => 'color-alt-3',
        'color' => $color_palette['color_alt_3']
      ),
      array(
        'name' => esc_html__('Color Alt 4', 'ecw'),
        'slug' => 'color-alt-4',
        'color' => $color_palette['color_alt_4']
      ),
      array(
        'name' => esc_html__('Black', 'ecw'),
        'slug' => 'black',
        'color' => $color_palette['black']
      ),
      array(
        'name' => esc_html__('White', 'ecw'),
        'slug' => 'white',
        'color' => $color_palette['white']
      )
    )
  );  

  /**
   * Register Navs
   */
  register_nav_menus(array(
    'header-nav' => 'Header Navigation',
    'footer-nav-1' => 'Footer Navigation 1',
    'footer-nav-2' => 'Footer Navigation 2',
    'footer-nav-3' => 'Footer Navigation 3',
    'footer-nav-4' => 'Footer Navigation 4',
  ));

  load_theme_textdomain('ecw', get_stylesheet_directory_uri() . '/languages');
}

/**
 * Add reusable blocks menu item
 */
add_action('admin_menu', 'ecw_reusable_blocks_admin_menu');
function ecw_reusable_blocks_admin_menu(){
  add_menu_page(
    esc_html__('Reusable Blocks', 'ecw'),
    esc_html__('Reusable Blocks', 'ecw'),
    'edit_posts',
    'edit.php?post_type=wp_block',
    '',
    'dashicons-editor-table',
    22
  );
}

/**
 * Create custom block category
 */
add_filter('block_categories_all', 'ecw_custom_block_categories', 10, 2);
function ecw_custom_block_categories($categories, $post){
  return array_merge(
    $categories,
    array(
      array(
        'title' => esc_html__('ecw Custom Blocks', 'ecw'),
        'slug' => 'ecw-custom-blocks',
        'icon' => get_stylesheet_directory_uri() . '/images/icon-ecw.png'
      )
    )
  );
}

/**
 * required files
 */
require_once dirname(__FILE__) . '/includes/class-wp-bootstrap-navwalker.php';
require_once dirname(__FILE__) . '/includes/ecw-fallback-menus.php';
require_once dirname(__FILE__) . '/includes/ecw-custom-post-types.php';
require_once dirname(__FILE__) . '/includes/ecw-blocks.php';
require_once dirname(__FILE__) . '/includes/ecw-options-pages.php';
require_once dirname(__FILE__) . '/includes/ecw-widgets.php';
//require_once dirname(__FILE__) . '/includes/ecw-register-shortcodes.php';

/**
 * Create Custom Post Types
 */
add_action('init', 'ecw_create_post_types');

/**
 * Register Widgets
 */
add_action('widgets_init', 'ecw_widgets_init');

/**
 * Register custom blocks
 */
add_action('acf/init', 'ecw_register_blocks');

/**
 * Create acf options pages
 */
add_action('acf/init', 'ecw_acf_options_pages');

/**
 * Register Shortcodes
 */
//add_action('init', 'ecw_register_shortcode');

/**
 * Custom login logo
 */
add_action('login_enqueue_scripts', 'ecw_login_logo');
function ecw_login_logo(){
  $image_width = '236';
  $image_height = '81';
  $image_url = get_stylesheet_directory_uri() . '/images/ecwlogo-black.png'; ?>

  <style>
	  #login{
      width: auto !important;
		  max-width: <?php echo ((int)$image_width > 320) ? $image_width : '320'; ?>px !important;
	  }
    #login h1 a, 
    .login h1 a{
      background-image: url(<?php echo $image_url; ?>);
      height: <?php echo $image_height; ?>px;
      width: <?php echo $image_width; ?>px;
      background-size: contain;
      background-repeat: no-repeat;
      padding-bottom: 30px;
    }
  </style>
<?php }

add_action('acf/input/admin_footer', 'ecw_acf_color_palette');
function ecw_acf_color_palette(){
  $color_palette = ecw_color_palette();
  $acf_palette = array();
  foreach($color_palette as $key => $value){
    $acf_palette[] = $value;
  } ?>

  <script>
    (function($){
      acf.add_filter('color_picker_args', function(args, field){
        args.palettes = <?php echo wp_json_encode($acf_palette); ?>

        return args;
      });
    })(jQuery);
  </script>
<?php }

function get_ecw_search_form($location = 'header', $category_name = ''){
  if($location == 'header'): ?>
    <form id="searchform-header" action="<?php echo esc_url(home_url()); ?>" method="get" role="search">
      <div class="input-group">
        <button type="button" class="btn-search-form">
          <svg class="icon-search-form">
            <use xlink:href="#icon-search" />
          </svg>
        </button>
        <input type="text" 
            id="s" 
            name="s" 
            class="form-control" 
            placeholder="<?php echo esc_attr__('Search...', 'ecw'); ?>"
            aria-label="<?php echo esc_attr__('Search', 'ecw'); ?>" />
        <button type="button" class="btn-close-search-form">
          <svg class="icon-close-search-form">
            <use xlink:href="#icon-close" />
          </svg>
        </button>
      </div>
    </form>
  <?php else: ?>
    <form id="searchform-body" action="<?php echo esc_url(home_url()); ?>" method="get" role="search">
      <input type="hidden" id="category_name" name="category_name" value="<?php echo $category_name; ?>" />
      <div class="input-group flex-norwrap">
        <input type="search" 
            id="search" 
            class="form-control" 
            name="s" 
            placeholder="<?php echo esc_attr__('Search', 'ecw'); ?>"
            aria-label="<?php echo esc_attr__('Search', 'ecw'); ?>" />
        <button type="submit" id="search-button" class="btn-search" aria-label="Search">
          <svg class="search-icon">
            <use xlink:href="#icon-search" />
          </svg>
        </button> 
      </div>
    </form>
  <?php endif; 
}

function ecw_get_thumbnail($image_type = 'article_image', $thumbnail_size = 'article-thumbnail', $post_id){
  $thumbnail = array();

  if(has_post_thumbnail($post_id)){
    $thumbnail['image_url'] = get_the_post_thumbnail_url($post_id, $thumbnail_size);
    $thumbnail['image_alt'] = get_post_meta(get_post_thumbnail_id($post_id), '_wp_attachment_image_alt', true);
  }
  else{
    $default_image = get_field('default_' . $image_type, 'option');
    $thumbnail['image_url'] = $default_image['sizes'][$thumbnail_size];
    $thumbnail['image_alt'] = $default_image['alt'];
  }

  return $thumbnail;
}

function ecw_get_trimmed_excerpt($number_of_words, $post_id){
  return wp_trim_words(get_the_excerpt($post_id), $number_of_words);
}

// yoast seo removes reply link url and ?replytocom querystring
//  this filter disables that "feature"
// https://wordpress.stackexchange.com/questions/340204/yoast-makes-comment-reply-link-function-output-plain-link-to-comment-instead-of
add_filter( 'wpseo_remove_reply_to_com', '__return_false' );