<?php
/**
 * Template Name: 採用情報
 */

get_header();
?>

  <div class="page-header">
    <div class="container">
      <h1 class="page-header__title">採用情報</h1>
      <p class="page-header__desc">生成AI時代のWeb制作・DX推進を、一緒に切り拓く仲間を募集しています。</p>
    </div>
  </div>

  <?php freudegizmo_breadcrumb(); ?>

  <main id="main">
    <section class="section" aria-labelledby="vision-heading">
      <div class="container">
        <div class="section__header">
          <span class="section__label">Vision</span>
          <h2 class="section__title" id="vision-heading">無職フリーター1000人を<br>ITエンジニアに</h2>
          <p class="section__desc">フロイデグループのミッションのもと、IT技術と生成AIの力で、一人でも多くの人がエンジニアとして活躍できる社会を目指しています。</p>
        </div>
      </div>
    </section>

    <section class="section section--gray" aria-labelledby="env-heading">
      <div class="container">
        <div class="section__header">
          <span class="section__label">Environment</span>
          <h2 class="section__title" id="env-heading">働く環境</h2>
        </div>
        <div class="strengths-grid">
          <div class="strength-item" style="color: var(--color-gray-800);">
            <div class="strength-item__icon" style="background: var(--color-navy-800); color: var(--color-white);" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
            </div>
            <h3 class="strength-item__title" style="color: var(--color-navy-800);">最新技術に触れる</h3>
            <p class="strength-item__text" style="color: var(--color-gray-600);">Claude Code等の生成AIを実務で活用。最先端の技術に日常的に触れながらスキルを磨けます。</p>
          </div>
          <div class="strength-item" style="color: var(--color-gray-800);">
            <div class="strength-item__icon" style="background: var(--color-navy-800); color: var(--color-white);" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <h3 class="strength-item__title" style="color: var(--color-navy-800);">多様なチーム</h3>
            <p class="strength-item__text" style="color: var(--color-gray-600);">あいふろいで（A型事業所）との連携で、障害当事者を含む多様なメンバーと協働する環境です。</p>
          </div>
          <div class="strength-item" style="color: var(--color-gray-800);">
            <div class="strength-item__icon" style="background: var(--color-navy-800); color: var(--color-white);" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><path d="M8 21h8"/><path d="M12 17v4"/></svg>
            </div>
            <h3 class="strength-item__title" style="color: var(--color-navy-800);">地場に根づく</h3>
            <p class="strength-item__text" style="color: var(--color-gray-600);">北九州・福岡を拠点に、地場企業のDXに深く関わる。地域に貢献できる実感を持てる仕事です。</p>
          </div>
        </div>
      </div>
    </section>

    <section class="section" aria-labelledby="positions-heading">
      <div class="container">
        <div class="section__header">
          <span class="section__label">Positions</span>
          <h2 class="section__title" id="positions-heading">募集職種</h2>
        </div>

        <?php
        while (have_posts()) :
            the_post();
            $content = get_the_content();
            if (trim($content)) :
                the_content();
            else :
        ?>

        <div class="position-card">
          <h3 class="position-card__title">Webエンジニア</h3>
          <div class="position-card__meta"><span>正社員</span><span>北九州市</span><span>経験者優遇</span></div>
          <p class="position-card__text">WordPress・HTML/CSS/JSを中心としたWebサイト制作。生成AIを活用した開発プロセスに興味がある方を歓迎します。</p>
        </div>
        <div class="position-card">
          <h3 class="position-card__title">DXコンサルタント</h3>
          <div class="position-card__meta"><span>正社員</span><span>北九州市</span><span>経験者優遇</span></div>
          <p class="position-card__text">地場企業への生成AI活用コンサルティング・実装支援。ITと経営の両方の視点を持ち、クライアントに寄り添える方を募集しています。</p>
        </div>
        <div class="position-card">
          <h3 class="position-card__title">Webデザイナー</h3>
          <div class="position-card__meta"><span>正社員</span><span>北九州市</span><span>経験者優遇</span></div>
          <p class="position-card__text">アクセシビリティを意識したUI/UXデザイン。コーポレートサイト・サービスサイトのデザインを担当していただきます。</p>
        </div>

        <?php
            endif;
        endwhile;
        ?>

        <div style="text-align: center; margin-top: var(--space-2xl);">
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--navy">応募・お問合せ <span class="btn__arrow" aria-hidden="true">&rarr;</span></a>
        </div>
      </div>
    </section>
  </main>

<?php get_footer(); ?>
