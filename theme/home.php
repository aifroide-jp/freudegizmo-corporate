<?php
// Blog posts index (お知らせ一覧)
get_header();
?>

  <div class="page-header">
    <div class="container">
      <h1 class="page-header__title">お知らせ</h1>
      <p class="page-header__desc">フロイデギズモからの最新情報をお届けします。</p>
    </div>
  </div>

  <?php freudegizmo_breadcrumb(); ?>

  <main id="main">
    <section class="section">
      <div class="container">
        <?php if (have_posts()) : ?>
        <div class="news-list">
          <?php while (have_posts()) : the_post(); ?>
          <article class="news-item">
            <time class="news-item__date" datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></time>
            <h2 class="news-item__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          </article>
          <?php endwhile; ?>
        </div>

        <?php
        the_posts_pagination([
            'prev_text' => '&larr; 前へ',
            'next_text' => '次へ &rarr;',
        ]);
        ?>

        <?php else : ?>
        <p>お知らせはまだありません。</p>
        <?php endif; ?>
      </div>
    </section>
  </main>

<?php get_footer(); ?>
