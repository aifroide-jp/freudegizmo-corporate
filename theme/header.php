<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
  <a class="skip-link" href="#main"><?php esc_html_e('本文へスキップ', 'freudegizmo'); ?></a>

  <header class="site-header">
    <div class="container site-header__inner">
      <div class="site-header__logo">
        <a href="<?php echo esc_url(home_url('/')); ?>">
          <?php if (has_custom_logo()) : ?>
            <?php the_custom_logo(); ?>
          <?php else : ?>
            フロイデギズモ
            <small>FREUDE GIZMO</small>
          <?php endif; ?>
        </a>
      </div>
      <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="global-nav" aria-label="メニューを開く">
        <span class="menu-toggle__bar"></span>
      </button>
      <nav class="global-nav" id="global-nav" aria-label="メインナビゲーション">
        <?php
        wp_nav_menu([
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'global-nav__list',
            'walker'         => new Freudegizmo_Nav_Walker(),
            'fallback_cb'    => function () {
                echo '<ul class="global-nav__list">';
                echo '<li><a class="global-nav__link" href="' . esc_url(home_url('/services/')) . '">事業内容</a></li>';
                echo '<li><a class="global-nav__link" href="' . esc_url(home_url('/works/')) . '">業務実績</a></li>';
                echo '<li><a class="global-nav__link" href="' . esc_url(home_url('/careers/')) . '">採用情報</a></li>';
                echo '<li><a class="global-nav__link" href="' . esc_url(home_url('/company/')) . '">会社情報</a></li>';
                echo '<li><a class="global-nav__link" href="' . esc_url(home_url('/news/')) . '">お知らせ</a></li>';
                echo '<li><a class="global-nav__cta" href="' . esc_url(home_url('/contact/')) . '">お問合せ</a></li>';
                echo '</ul>';
            },
        ]);
        ?>
      </nav>
    </div>
  </header>
