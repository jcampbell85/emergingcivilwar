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
        placeholder="<?php echo esc_attr('Search...', 'ecw'); ?>"
        aria-label="<?php echo esc_html__('Search', 'ecw'); ?>" />
    <button type="button" class="btn-close-search-form">
      <svg class="icon-close-search-form">
        <use xlink:href="#icon-close" />
      </svg>
    </button>
  </div>
</form>