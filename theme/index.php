<?php
// Fallback template
get_header();
?>

  <div class="page-header">
    <div class="container">
      <h1 class="page-header__title"><?php echo is_archive() ? get_the_archive_title() : 'ページ'; ?></h1>
    </div>
  </div>

  <?php freudegizmo_breadcrumb(); ?>

  <main id="main">
    <section class="section">
      <div class="container">
        <?php if (have_posts()) : ?>
          <?php while (have_posts()) : the_post(); ?>
            <article style="margin-bottom: var(--space-2xl);">
              <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
              <time datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>" style="font-size: var(--fs-sm); color: var(--color-gray-500);"><?php echo esc_html(get_the_date()); ?></time>
              <div style="margin-top: var(--space-md);"><?php the_excerpt(); ?></div>
            </article>
          <?php endwhile; ?>
          <?php the_posts_pagination(); ?>
        <?php else : ?>
          <p>コンテンツが見つかりませんでした。</p>
        <?php endif; ?>
      </div>
    </section>
  </main>

<?php get_footer(); ?>
