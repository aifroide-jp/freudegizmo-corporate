<?php get_header(); ?>

  <main id="main">
    <!-- Hero -->
    <section class="hero">
      <div class="container hero__inner">
        <span class="hero__label">FREUDE GIZMO</span>
        <h1 class="hero__title">生成AIで、<br>地場のDXに伴走する<br>制作会社</h1>
        <p class="hero__subtitle">アクセシビリティ対応のWeb制作、生成AIを活用したDX推進、IT人材育成。北九州・福岡の企業と自治体に、生成AI時代のデジタル変革を届けます。</p>
        <div class="hero__actions">
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary">お問合せ <span class="btn__arrow" aria-hidden="true">&rarr;</span></a>
          <a href="<?php echo esc_url(home_url('/services/')); ?>" class="btn btn--outline">事業内容を見る</a>
        </div>
      </div>
    </section>

    <!-- Services -->
    <section class="section section--white" aria-labelledby="services-heading">
      <div class="container">
        <div class="section__header">
          <span class="section__label">Services</span>
          <h2 class="section__title" id="services-heading">3つの事業</h2>
          <p class="section__desc">生成AIを中心軸に、制作・DX・教育の三本柱で地場企業のデジタル変革を支援します。</p>
        </div>
        <div class="services-grid">
          <div class="service-card">
            <span class="service-card__number">01</span>
            <h3 class="service-card__title">アクセシビリティ対応の<br>Webサイト制作</h3>
            <p class="service-card__text">WCAG 2.2 AA準拠を前提とした設計・実装。生成AI（Claude Code等）で設計から実装まで一気通貫。障害当事者によるアクセシビリティ試験で品質を担保します。</p>
            <a class="service-card__link" href="<?php echo esc_url(home_url('/services/accessibility/')); ?>">詳しく見る <span aria-hidden="true">&rarr;</span></a>
          </div>
          <div class="service-card">
            <span class="service-card__number">02</span>
            <h3 class="service-card__title">生成AIを活用した<br>DX推進</h3>
            <p class="service-card__text">Claude等の生成AIを業務に組み込むDXコンサルティング・実装。PoC止まりにせず、定着まで伴走。地場企業のKPIに沿った投資対効果を設計します。</p>
            <a class="service-card__link" href="<?php echo esc_url(home_url('/services/dx/')); ?>">詳しく見る <span aria-hidden="true">&rarr;</span></a>
          </div>
          <div class="service-card service-card--coming-soon">
            <span class="service-card__number">03</span>
            <span class="service-card__badge">Coming Soon</span>
            <h3 class="service-card__title">生成AI研修・<br>ITエンジニア育成</h3>
            <p class="service-card__text">経営層・現場担当者向け生成AI活用研修。フロイデール／enPiT-Pro／everiPro連携によるITエンジニア育成プログラムを準備中です。</p>
            <span class="service-card__link" aria-disabled="true">準備中</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Strengths -->
    <section class="section section--navy" aria-labelledby="strengths-heading">
      <div class="container">
        <div class="section__header">
          <span class="section__label">Strengths</span>
          <h2 class="section__title" id="strengths-heading">フロイデギズモが選ばれる理由</h2>
          <p class="section__desc">価格や速度ではなく、独自の強みで差別化します。</p>
        </div>
        <div class="strengths-grid">
          <div class="strength-item">
            <div class="strength-item__icon" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <h3 class="strength-item__title">障害当事者参加型の<br>アクセシビリティ試験</h3>
            <p class="strength-item__text">あいふろいで（就労継続支援A型）の当事者チームが、実際の利用環境でアクセシビリティを検証。機械テストだけでは見つからない課題を発見します。</p>
          </div>
          <div class="strength-item">
            <div class="strength-item__icon" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
            </div>
            <h3 class="strength-item__title">生成AIを実務で<br>使い込む制作会社</h3>
            <p class="strength-item__text">Claude Code等の生成AIを自社の制作プロセスに本格導入。このサイト自体が、生成AI活用の実績であり証拠です。</p>
          </div>
          <div class="strength-item">
            <div class="strength-item__icon" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><path d="M8 21h8"/><path d="M12 17v4"/></svg>
            </div>
            <h3 class="strength-item__title">フロイデグループ4社の<br>連携体制</h3>
            <p class="strength-item__text">受託開発・障害者雇用・IT教育の三位一体。グループ全体のリソースと専門性を活かし、単独では実現できない価値を提供します。</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Works -->
    <section class="section section--white" aria-labelledby="works-heading">
      <div class="container">
        <div class="section__header">
          <span class="section__label">Works</span>
          <h2 class="section__title" id="works-heading">業務実績</h2>
          <p class="section__desc">課題の定義から成果の検証まで、一貫したプロセスで取り組んでいます。</p>
        </div>
        <div class="works-grid">
          <?php
          $works = new WP_Query([
              'post_type'      => 'work',
              'posts_per_page' => 3,
              'orderby'        => 'date',
              'order'          => 'DESC',
          ]);
          if ($works->have_posts()) :
              while ($works->have_posts()) : $works->the_post();
                  get_template_part('template-parts/card', 'work');
              endwhile;
              wp_reset_postdata();
          else :
          ?>
            <article class="work-card">
              <div class="work-card__image" role="img" aria-label="制作実績のイメージ">実績画像</div>
              <div class="work-card__body">
                <span class="work-card__category">Webサイト制作</span>
                <h3 class="work-card__title">行政機関 公式サイトリニューアル</h3>
                <p class="work-card__text">WCAG 2.1 AA準拠のアクセシブルなサイトを構築。障害当事者テストを実施。</p>
              </div>
            </article>
            <article class="work-card">
              <div class="work-card__image" role="img" aria-label="制作実績のイメージ">実績画像</div>
              <div class="work-card__body">
                <span class="work-card__category">DX推進</span>
                <h3 class="work-card__title">製造業 生成AI活用による業務改善</h3>
                <p class="work-card__text">Claude導入により、見積作成業務の工数を60%削減。社内定着まで伴走。</p>
              </div>
            </article>
            <article class="work-card">
              <div class="work-card__image" role="img" aria-label="制作実績のイメージ">実績画像</div>
              <div class="work-card__body">
                <span class="work-card__category">Webサイト制作</span>
                <h3 class="work-card__title">地場企業 コーポレートサイト構築</h3>
                <p class="work-card__text">企業ブランディングに沿ったデザインと、SEOを意識した設計で集客力を強化。</p>
              </div>
            </article>
          <?php endif; ?>
        </div>
        <div style="text-align: center; margin-top: var(--space-2xl);">
          <a href="<?php echo esc_url(get_post_type_archive_link('work') ?: home_url('/works/')); ?>" class="btn btn--navy">実績一覧を見る <span class="btn__arrow" aria-hidden="true">&rarr;</span></a>
        </div>
      </div>
    </section>

    <!-- Group -->
    <?php get_template_part('template-parts/section', 'group'); ?>

    <!-- CTA -->
    <?php get_template_part('template-parts/section', 'cta'); ?>
  </main>

<?php get_footer(); ?>
