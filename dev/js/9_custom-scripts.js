/*!
 * theme custom scripts
*/

jQuery(function($){
  $('.search-opener').on('click', function(e){
    e.preventDefault();
    $('#off-canvas-search-form').css('display', 'block');
  });
  $(document).mouseup(function(e){
    var container = $('#off-canvas-search-form');
    if (!container.is(e.target) && container.has(e.target).length === 0) {
      container.hide('fast', 'linear');
    }
  });
  $('.btn-close-search-form').on('click', function(e){
    var container = $('#off-canvas-search-form');
    container.hide('fast', 'linear');
  });

  //$('.navbar-toggler').on('click', function(){
  //  $('.animated-navbar-toggler').toggleClass('open');
  //});
});