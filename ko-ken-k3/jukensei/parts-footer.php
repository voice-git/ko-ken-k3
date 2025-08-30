
<?php
$theme_uri = get_template_directory_uri();
?>

<footer class="siteFooter"><div class="footer__logo">
  <img src="<?php echo $theme_uri; ?>/oc/assets/images/footer_logo.png" alt="高知健康科学大学">
  </div>
  <p class="footer__text">〒781-5103 高知県高知市大津乙 2500-2</p>
  <div class="footer__link-box">
  <a href="/" class="link" target="_blank">オフィシャルサイト</a>
  <a href="/contact/#contact" class="link" target="_blank">お問い合わせ</a>
  <a href="/access/" class="link" target="_blank">アクセス</a>
  </div>
  <div class="footer__sns-box">
  <a href="https://www.instagram.com/ko_ken_k3/" class="sns" target="_blank">
  <img src="<?php echo $theme_uri; ?>/oc/assets/images/insta.png" alt="インスタグラム">
  </a>
  <a href="https://twitter.com/ko_ken_k3?s=20&amp;t=Y_uHl45DJtM54pB6GDDSGA" class="sns" target="_blank">
  <img src="<?php echo $theme_uri; ?>/oc/assets/images/x.png" alt="エックス">
  </a>
  <a href="https://facebook.com/kokendai" class="sns" target="_blank">
  <img src="<?php echo $theme_uri; ?>/oc/assets/images/fb.png" alt="フェースブック">
  </a>
  <a href="https://www.youtube.com/channel/UCepY8p5nU8FXqoLTN8npPEA" class="sns" target="_blank">
  <img src="<?php echo $theme_uri; ?>/oc/assets/images/youtube.png" alt="ユーチューブ">
  </a>
  </div>
  <p class="copyright">© University of Kochi Health Sciences</p>
</footer>
<script>
//追従バナー
jQuery(function(){
  var topBtn = jQuery('#fix_bnr');
  var footer = jQuery('footer');
  topBtn.hide();

  function handleScroll() {
    var scrollPos = jQuery(this).scrollTop();
    var footerTop = footer.offset().top;
    var windowHeight = jQuery(window).height();
    var windowBottom = scrollPos + windowHeight;

    if(scrollPos > 200 && windowBottom < footerTop){
      topBtn.fadeIn();
    }else{
      topBtn.fadeOut();
    }
  }

  if (window.matchMedia("(max-width: 499px)").matches) {
    jQuery(window).scroll(handleScroll);
  }
});
//イベントスケジュール
jQuery(function(){
	jQuery('.modal_closebtn').on('click',function(){
		jQuery('.modal_wrap').fadeOut();
		jQuery('.modal_wrap .scroll').removeClass('hide');
	});
});
jQuery('.btn_eventschedule').click(function() {
	jQuery('.modal_wrap').css('display','block');
	setTimeout(function() {
      jQuery('.modal_wrap .scroll').addClass('hide');
    }, 1000);
});
jQuery('.modal_wrap').click(function(event) {
	if(!jQuery(event.target).closest('.modal_wrap .modalinner').length){ //外側クリックで閉じる
		jQuery('.modal_wrap').fadeOut();
		jQuery('.modal_wrap .scroll').removeClass('hide');
		return false;
	}
});
</script>