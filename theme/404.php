<?php get_header(); ?>

  <div class="page-header">
    <div class="container">
      <h1 class="page-header__title">ページが見つかりません</h1>
      <p class="page-header__desc">お探しのページは存在しないか、移動した可能性があります。</p>
    </div>
  </div>

  <?php freudegizmo_breadcrumb(); ?>

  <main id="main">
    <section class="section">
      <div class="container" style="text-align: center;">
        <p style="font-size: var(--fs-4xl); font-family: var(--font-heading); font-weight: 700; color: var(--color-gray-300); margin-bottom: var(--space-xl);">404</p>
        <p style="margin-bottom: var(--space-2xl); color: var(--color-gray-600);">URLが正しいかご確認ください。サイトリニューアルに伴い、URLが変更された可能性があります。</p>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn--navy">トップページへ戻る <span class="btn__arrow" aria-hidden="true">&rarr;</span></a>
      </div>
    </section>
  </main>

<?php get_footer(); ?>
