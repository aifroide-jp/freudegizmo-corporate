  <footer class="site-footer">
    <div class="container">
      <div class="site-footer__inner">
        <div>
          <div class="site-footer__brand">フロイデギズモ</div>
          <address class="site-footer__address">
            〒802-0001<br>
            福岡県北九州市小倉北区<br>
            浅野2丁目14-1 KMMビル
          </address>
        </div>
        <div>
          <div class="site-footer__heading">事業内容</div>
          <?php
          wp_nav_menu([
              'theme_location' => 'footer_services',
              'container'      => false,
              'menu_class'     => 'site-footer__list',
              'depth'          => 1,
              'fallback_cb'    => function () {
                  echo '<ul class="site-footer__list">';
                  echo '<li><a href="' . esc_url(home_url('/services/accessibility/')) . '">Web制作</a></li>';
                  echo '<li><a href="' . esc_url(home_url('/services/dx/')) . '">DX推進</a></li>';
                  echo '<li><a href="' . esc_url(home_url('/services/training/')) . '">研修・育成</a></li>';
                  echo '</ul>';
              },
          ]);
          ?>
        </div>
        <div>
          <div class="site-footer__heading">企業情報</div>
          <?php
          wp_nav_menu([
              'theme_location' => 'footer_company',
              'container'      => false,
              'menu_class'     => 'site-footer__list',
              'depth'          => 1,
              'fallback_cb'    => function () {
                  echo '<ul class="site-footer__list">';
                  echo '<li><a href="' . esc_url(home_url('/company/')) . '">会社情報</a></li>';
                  echo '<li><a href="' . esc_url(home_url('/works/')) . '">業務実績</a></li>';
                  echo '<li><a href="' . esc_url(home_url('/news/')) . '">お知らせ</a></li>';
                  echo '</ul>';
              },
          ]);
          ?>
        </div>
        <div>
          <div class="site-footer__heading">その他</div>
          <?php
          wp_nav_menu([
              'theme_location' => 'footer_other',
              'container'      => false,
              'menu_class'     => 'site-footer__list',
              'depth'          => 1,
              'fallback_cb'    => function () {
                  echo '<ul class="site-footer__list">';
                  echo '<li><a href="' . esc_url(home_url('/careers/')) . '">採用情報</a></li>';
                  echo '<li><a href="' . esc_url(home_url('/contact/')) . '">お問合せ</a></li>';
                  echo '<li><a href="' . esc_url(home_url('/privacy-policy/')) . '">プライバシーポリシー</a></li>';
                  echo '</ul>';
              },
          ]);
          ?>
        </div>
      </div>
      <div class="site-footer__bottom">
        <span>&copy; <?php echo esc_html(date('Y')); ?> 株式会社フロイデギズモ</span>
        <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">プライバシーポリシー</a>
      </div>
    </div>
  </footer>

  <?php wp_footer(); ?>
</body>
</html>
