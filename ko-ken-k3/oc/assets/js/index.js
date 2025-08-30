// ------------------------下からフワッと表示---------------------
$(function(){
    const element = document.querySelectorAll( '.fadeinElem' ),
      windowH = window.innerHeight;
  let divisor = 1.4,
      nowY,
      elementY;
  window.addEventListener( 'scroll', function () {
      nowY = window.scrollY || window.pageYOffset;
      let count = 0;
      while ( count < element.length ) {
          ( function ( args ) {
              elementY = element[ args ].getBoundingClientRect().top + nowY;
              if ( nowY > elementY - ( windowH / divisor ) ) {
                  element[ args ].classList.add( 'show' );
              }
          } ) ( count );
          count++;
      }
  }, false );
  });

$(function(){
    const element = document.querySelectorAll( '.fadeinElem_sp' ),
      windowH = window.innerHeight;
  let divisor = 1.4,
      nowY,
      elementY;
  window.addEventListener( 'scroll', function () {
      nowY = window.scrollY || window.pageYOffset;
      let count = 0;
      while ( count < element.length ) {
          ( function ( args ) {
              elementY = element[ args ].getBoundingClientRect().top + nowY;
              if ( nowY > elementY - ( windowH / divisor ) ) {
                  element[ args ].classList.add( 'show' );
              }
          } ) ( count );
          count++;
      }
  }, false );
  });


// ーーーーーーーーーーーヘッダー途中から表示ーーーーーーーーーーーーー
$(function() {
    $(window).scroll(function(){
      if($(this).scrollTop()>80){
        $(".fixed-banner").addClass('active');
      }else{
        $(".fixed-banner").removeClass('active');
      }
    });
  });
  

// ーーーーーーーーーーーーーーアンカーリンク調整ーーーーーーーーーーーーー
$(function(){
    $('a[href^="#"]').click(function(){
        var speed = 500;
        var href= $(this).attr("href");
        var target = $(href == "#" || href == "" ? 'html' : href);
        var position = target.offset().top;
        $("html, body").animate({scrollTop:position}, speed, "swing");
        return false;
    });
});