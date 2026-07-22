<?php
/**
 * Template Name: 会社情報
 */

get_header();
?>

  <div class="page-header">
    <div class="container">
      <h1 class="page-header__title">会社情報</h1>
      <p class="page-header__desc">フロイデグループの看板役として、生成AI時代のデジタル変革を推進します。</p>
    </div>
  </div>

  <?php freudegizmo_breadcrumb(); ?>

  <main id="main">
    <section class="section" aria-labelledby="mission-heading">
      <div class="container">
        <div class="section__header">
          <span class="section__label">Mission</span>
          <h2 class="section__title" id="mission-heading">無職フリーター1000人を<br>ITエンジニアに</h2>
          <p class="section__desc">IT技術と生成AIの力で、一人でも多くの人がエンジニアとして活躍できる社会を目指します。フロイデグループの一員として、Web制作・DX推進・教育の三本柱で地場のデジタル変革に貢献します。</p>
        </div>
      </div>
    </section>

    <section class="section section--gray" aria-labelledby="overview-heading">
      <div class="container">
        <h2 class="section__title" id="overview-heading" style="margin-bottom: var(--space-2xl);">会社概要</h2>
        <table class="company-table">
          <tbody>
            <tr><th scope="row">会社名</th><td>株式会社フロイデギズモ</td></tr>
            <tr><th scope="row">所在地</th><td>〒802-0001 福岡県北九州市小倉北区浅野2丁目14-1 KMMビル</td></tr>
            <tr>
              <th scope="row">事業内容</th>
              <td>
                アクセシビリティ対応のWebサイト制作<br>
                生成AIを活用したDX推進<br>
                生成AI研修・ITエンジニア育成
              </td>
            </tr>
            <tr><th scope="row">グループ</th><td>フロイデグループ</td></tr>
          </tbody>
        </table>
      </div>
    </section>

    <section class="section" aria-labelledby="group-heading">
      <div class="container">
        <div class="section__header">
          <span class="section__label">Group</span>
          <h2 class="section__title" id="group-heading">フロイデグループ</h2>
          <p class="section__desc">受託開発・障害者雇用・IT教育の三位一体で、地域社会に貢献します。</p>
        </div>
        <div class="group-section">
          <div class="group-section__content">
            <h3 class="group-section__title">4社連携のグループ体制</h3>
            <p class="group-section__text">フロイデギズモは、フロイデグループの「看板役」として外部との接点を担います。受託開発のフロイデ、障害者雇用のあいふろいで、IT教育のフロイデール——各社の専門性を組み合わせることで、単独では実現できない価値を提供しています。</p>
            <p class="group-section__text">特にあいふろいで（就労継続支援A型）の障害当事者チームとの連携は、アクセシビリティ試験における最大の差別化要因です。</p>
          </div>
          <div class="group-section__diagram">
            <div class="group-diagram">
              <ul class="group-diagram__list">
                <li class="group-diagram__item">
                  <span class="group-diagram__dot"></span>
                  <div><div class="group-diagram__name">株式会社フロイデ</div><div class="group-diagram__role">グループ統括・受託開発・大規模案件</div></div>
                </li>
                <li class="group-diagram__item group-diagram__item--active">
                  <span class="group-diagram__dot"></span>
                  <div><div class="group-diagram__name">株式会社フロイデギズモ</div><div class="group-diagram__role">Web制作・DX推進・グループの看板役</div></div>
                </li>
                <li class="group-diagram__item">
                  <span class="group-diagram__dot"></span>
                  <div><div class="group-diagram__name">株式会社あいふろいで</div><div class="group-diagram__role">障害者雇用・就労継続支援A型事業所</div></div>
                </li>
                <li class="group-diagram__item">
                  <span class="group-diagram__dot"></span>
                  <div><div class="group-diagram__name">フロイデール</div><div class="group-diagram__role">IT教育・エンジニア育成・enPiT-Pro連携</div></div>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--gray" aria-labelledby="access-heading">
      <div class="container">
        <h2 class="section__title" id="access-heading" style="margin-bottom: var(--space-2xl);">アクセス</h2>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-2xl); align-items: start;">
          <div>
            <h3 style="font-size: var(--fs-lg); margin-bottom: var(--space-md); font-family: var(--font-heading);">本社所在地</h3>
            <address style="font-style: normal; font-size: var(--fs-base); line-height: var(--lh-normal); color: var(--color-gray-700);">
              〒802-0001<br>福岡県北九州市小倉北区浅野2丁目14-1<br>KMMビル
            </address>
            <p style="margin-top: var(--space-md); font-size: var(--fs-sm); color: var(--color-gray-600);">JR小倉駅より徒歩5分</p>
          </div>
          <div style="background: var(--color-gray-200); aspect-ratio: 16/10; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; color: var(--color-gray-500); font-size: var(--fs-sm);">
            Google Maps 埋め込み
          </div>
        </div>
      </div>
    </section>

    <?php get_template_part('template-parts/section', 'cta'); ?>
  </main>

<?php get_footer(); ?>
