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

  const articlesSlider = new Swiper('#articles-slider .swiper', {
    autoplay: false,
    loop: true,
    slidesPerView: 1,
    spaceBetween: 25,
    centeredSlides: true,
    breakpoints: {
      768: {
        slidesPerView: 2
      },
      992: {
        slidesPerView: 4
      }
    },
    navigation: {
      prevEl: '.articles-slider-nav.swiper-button-prev',
      nextEl: '.articles-slider-nav.swiper-button-next'
    }
  });

  $('#cat').on('change', function(){
    var catSlug = $(this).val();
    var newLocation = ecwInfo['homeUrl'] + '/category/' + catSlug;
    if(catSlug == 0){
      newLocation = ecwInfo['homeUrl'] + '/blog';
    }
    window.location.href = newLocation;
  });
});