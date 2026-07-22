<?php
/**
 * Template Name: 事業内容一覧
 */

get_header();
?>

  <div class="page-header">
    <div class="container">
      <h1 class="page-header__title">事業内容</h1>
      <p class="page-header__desc">生成AIを中心軸に、制作・DX・教育の三本柱で地場企業のデジタル変革を支援します。</p>
    </div>
  </div>

  <?php freudegizmo_breadcrumb(); ?>

  <main id="main">
    <section class="section">
      <div class="container">
        <div class="services-grid">
          <div class="service-card">
            <span class="service-card__number">01</span>
            <h2 class="service-card__title">アクセシビリティ対応の<br>Webサイト制作</h2>
            <p class="service-card__text">WCAG 2.2 AA準拠を前提とした設計・実装。生成AI（Claude Code等）を活用し、設計から実装まで一気通貫。障害当事者によるアクセシビリティ試験で、行政・地場大手の発注審査に耐える品質基準を実現します。</p>
            <a class="service-card__link" href="<?php echo esc_url(home_url('/services/accessibility/')); ?>">詳しく見る <span aria-hidden="true">&rarr;</span></a>
          </div>
          <div class="service-card">
            <span class="service-card__number">02</span>
            <h2 class="service-card__title">生成AIを活用した<br>DX推進</h2>
            <p class="service-card__text">Claude等の生成AIを業務に組み込むDXコンサルティング・実装。PoC止まりにせず、定着まで伴走します。地場企業のKPIに沿った投資対効果を設計し、実務レベルでのAI定着を実現します。</p>
            <a class="service-card__link" href="<?php echo esc_url(home_url('/services/dx/')); ?>">詳しく見る <span aria-hidden="true">&rarr;</span></a>
          </div>
          <div class="service-card service-card--coming-soon">
            <span class="service-card__number">03</span>
            <span class="service-card__badge">Coming Soon</span>
            <h2 class="service-card__title">生成AI研修・<br>ITエンジニア育成</h2>
            <p class="service-card__text">経営層・現場担当者向け生成AI活用研修。フロイデール／enPiT-Pro／everiPro連携によるITエンジニア育成プログラムを準備中です。</p>
            <a class="service-card__link" href="<?php echo esc_url(home_url('/services/training/')); ?>">準備中 <span aria-hidden="true">&rarr;</span></a>
          </div>
        </div>
      </div>
    </section>

    <?php get_template_part('template-parts/section', 'cta'); ?>
  </main>

<?php get_footer(); ?>
