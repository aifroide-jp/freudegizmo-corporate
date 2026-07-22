<?php
// 業務実績アーカイブ
get_header();
?>

  <div class="page-header">
    <div class="container">
      <h1 class="page-header__title">業務実績</h1>
      <p class="page-header__desc">課題の定義から成果の検証まで、一貫したプロセスで取り組んでいます。</p>
    </div>
  </div>

  <?php freudegizmo_breadcrumb(); ?>

  <main id="main">
    <section class="section">
      <div class="container">
        <?php
        $industries = get_terms([
            'taxonomy'   => 'industry',
            'hide_empty' => true,
        ]);
        if ($industries && !is_wp_error($industries)) :
        ?>
        <div class="filter-bar" role="toolbar" aria-label="業界フィルタ">
          <a class="filter-btn <?php echo !is_tax('industry') ? 'filter-btn--active' : ''; ?>" href="<?php echo esc_url(get_post_type_archive_link('work')); ?>">すべて</a>
          <?php foreach ($industries as $ind) : ?>
          <a class="filter-btn <?php echo is_tax('industry', $ind->term_id) ? 'filter-btn--active' : ''; ?>" href="<?php echo esc_url(get_term_link($ind)); ?>"><?php echo esc_html($ind->name); ?></a>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (have_posts()) : ?>
        <div class="works-grid">
          <?php
          while (have_posts()) :
              the_post();
              get_template_part('template-parts/card', 'work');
          endwhile;
          ?>
        </div>

        <?php
        the_posts_pagination([
            'prev_text' => '&larr; 前へ',
            'next_text' => '次へ &rarr;',
        ]);
        ?>
        <?php else : ?>
        <p>実績はまだ登録されていません。</p>
        <?php endif; ?>
      </div>
    </section>

    <?php get_template_part('template-parts/section', 'cta'); ?>
  </main>

<?php get_footer(); ?>
