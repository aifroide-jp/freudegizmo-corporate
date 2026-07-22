<?php
/**
 * Template Name: サービス：DX推進
 */

get_header();
?>

  <div class="page-header">
    <div class="container">
      <h1 class="page-header__title">生成AIを活用したDX推進</h1>
      <p class="page-header__desc">PoC止まりにしない。定着まで伴走するDXパートナー</p>
    </div>
  </div>

  <?php freudegizmo_breadcrumb(); ?>

  <main id="main">
    <section class="section">
      <div class="container service-detail">
        <p class="service-detail__lead">「ChatGPTを試したが社内に定着しない」「東京のベンダーは高い」——そんな地場企業の課題に、Claude等の生成AIを業務に組み込むDXコンサルティング・実装で応えます。PoC止まりにせず、貴社のKPIに沿った投資対効果の設計から定着まで伴走します。</p>

        <h2>こんな課題はありませんか</h2>
        <div class="feature-list">
          <div class="feature-list__item">
            <div class="feature-list__icon" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
            </div>
            <div>
              <div class="feature-list__title">生成AIで何ができるか分からない</div>
              <div class="feature-list__text">自社の業務にどう適用すれば効果が出るのか、具体的なイメージが湧かない。</div>
            </div>
          </div>
          <div class="feature-list__item">
            <div class="feature-list__icon" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
            </div>
            <div>
              <div class="feature-list__title">ChatGPTを試したが定着しない</div>
              <div class="feature-list__text">PoCまでは進んだが、現場に根付かず、結局従来のやり方に戻ってしまった。</div>
            </div>
          </div>
          <div class="feature-list__item">
            <div class="feature-list__icon" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
            </div>
            <div>
              <div class="feature-list__title">地元で深く相談できるパートナーがいない</div>
              <div class="feature-list__text">東京のベンダーは高コスト・距離がある。自社のKPIを理解してくれる地場のパートナーが欲しい。</div>
            </div>
          </div>
        </div>

        <h2>フロイデギズモのDX推進</h2>
        <div class="feature-list">
          <div class="feature-list__item">
            <div class="feature-list__icon" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
            </div>
            <div>
              <div class="feature-list__title">業務分析と適用領域の特定</div>
              <div class="feature-list__text">貴社の業務フローを分析し、生成AIが最も効果を発揮する領域を特定します。「なんとなくAI」ではなく、ROIが見える導入計画を策定します。</div>
            </div>
          </div>
          <div class="feature-list__item">
            <div class="feature-list__icon" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><path d="M8 21h8"/><path d="M12 17v4"/></svg>
            </div>
            <div>
              <div class="feature-list__title">Claude等の生成AIを業務に実装</div>
              <div class="feature-list__text">API連携・プロンプト設計・ワークフロー自動化など、貴社の業務に合わせた生成AI活用の仕組みを構築します。</div>
            </div>
          </div>
          <div class="feature-list__item">
            <div class="feature-list__icon" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <div>
              <div class="feature-list__title">定着支援・現場トレーニング</div>
              <div class="feature-list__text">導入して終わりではなく、現場の担当者が自走できるまで伴走。マニュアル整備・勉強会・定期フォローアップで定着を確実にします。</div>
            </div>
          </div>
          <div class="feature-list__item">
            <div class="feature-list__icon" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
            </div>
            <div>
              <div class="feature-list__title">KPIに沿った効果測定</div>
              <div class="feature-list__text">貴社のKPIに沿った投資対効果を定量的に測定。導入前後の比較で成果を可視化します。</div>
            </div>
          </div>
        </div>

        <?php
        while (have_posts()) :
            the_post();
            $content = get_the_content();
            if (trim($content)) :
        ?>
        <div class="service-detail__extra">
          <?php the_content(); ?>
        </div>
        <?php
            endif;
        endwhile;
        ?>
      </div>
    </section>

    <section class="section section--navy cta-section" aria-labelledby="cta-heading">
      <div class="container">
        <h2 class="cta-section__title" id="cta-heading">DX推進のご相談</h2>
        <p class="cta-section__text">生成AIの業務活用について、貴社の課題に合わせてご提案いたします。</p>
        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--primary">お問合せ <span class="btn__arrow" aria-hidden="true">&rarr;</span></a>
      </div>
    </section>
  </main>

<?php get_footer(); ?>
