<?php get_header(); ?>

  <div class="page-header">
    <div class="container">
      <h1 class="page-header__title"><?php the_title(); ?></h1>
      <p class="page-header__desc">
        <time datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>"><?php echo esc_html(get_the_date('Y年n月j日')); ?></time>
      </p>
    </div>
  </div>

  <?php freudegizmo_breadcrumb(); ?>

  <main id="main">
    <section class="section">
      <div class="container container--narrow">
        <?php
        while (have_posts()) :
            the_post();
            the_content();
        endwhile;
        ?>
        <div style="margin-top: var(--space-3xl); padding-top: var(--space-xl); border-top: 1px solid var(--color-gray-200);">
          <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: home_url('/news/')); ?>" class="btn btn--navy btn--sm">&larr; お知らせ一覧に戻る</a>
        </div>
      </div>
    </section>
  </main>

<?php get_footer(); ?>
