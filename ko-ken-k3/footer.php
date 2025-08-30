<?php if ( ! is_page('opencampus') ) { ?>
  <footer id="footer" class="footer">
    <div class="wrapper">
      <div class="inner">
        <div class="content-block">
          <div class="content-item">
            <div class="brand">
              <a href="/">
                <img class="logo" src="<?php echo site_url();?>/img/common/footer-logo.png" alt="高知健康科学大学">
              </a>
            </div>
            <div class="address">
              <p class="text">〒781-5103 高知県高知市大津乙 2500-2</p>
              <div class="policy">
                <p class="text text-center"><a href="/privacy-policy">個人情報保護方針</a></p>
              </div>
            </div>
          </div>
          <div class="content-item">
            <div class="sns">
              <div class="instagram"><a href="https://www.instagram.com/ko_ken_k3/" target="_blank"><img src="<?php echo site_url();?>/img/common/icon-instagram.svg" alt="Instagram"></a></div>
              <div class="twitter"><a href="https://twitter.com/ko_ken_k3?s=20&t=Y_uHl45DJtM54pB6GDDSGA" target="_blank"><img src="<?php echo site_url();?>/img/common/icon-twitter.svg" alt="Twitter"></a></div>
              <div class="facebook"><a href="https://facebook.com/kokendai" target="_blank"><img src="<?php echo site_url();?>/img/common/icon-facebook.svg" alt="Facebook"></a></div>
              <div class="youtube"><a href="https://www.youtube.com/channel/UCepY8p5nU8FXqoLTN8npPEA" target="_blank"><img src="<?php echo site_url();?>/img/common/icon-youtube.svg" alt="Youtube"></a></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="copyright">
      <p class="text">© University of Kochi Health Sciences</p>
    </div>

    <!--<div class="submenu">
      <ul class="submenu-list">
        <li class="submenu-item"><a class="bold" href="/contact#request">資料請求</a></li>
        <li class="submenu-item"><a class="bold" href="https://line.me/R/ti/p/@216ipkvl" target="_blank">LINE登録</a></li>
        <li class="submenu-item"><a class="bold" href="/access">アクセス</a></li>
        <li class="submenu-item"><a class="bold" href="/contact#contact">お問い合わせ</a></li>
      </ul>
      <div id="page-top" class="pagetop">
        <a href="#"><span class="rotate-r">PAGE TOP</span></a>
      </div>
    </div>-->
  </footer>
<?php } ?>

<?php wp_footer();?>
<?php if ( is_page('features') ): ?>
  <script>
    window.addEventListener('load', function () {
      const hash = window.location.hash;
      if (hash) {
        const id = hash.substring(1);
        const target = document.getElementById(id);
        if (target) {
          target.scrollIntoView({ behavior: 'smooth' });
        }
      }
    });
  </script>
<?php endif; ?>
<?php if(is_page('philosophy')): ?>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <script src="<?php echo site_url();?>/js/philosophy.js?ver=6.5.5"></script>
<?php elseif(is_page('self_assessment')): ?>
  <script src="<?php echo get_template_directory_uri(); ?>/check-assets/js/common.js"></script>
<?php elseif(is_page('admission') || is_page('entrance-exam-type')): ?>
  <script src="<?php echo site_url();?>/js/admission.js"></script>
<?php endif; ?>
</body>
</html>