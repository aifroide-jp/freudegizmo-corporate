<?php
/**
 * Template Name: Coming Soon
 */

get_header();
?>

  <div class="page-header">
    <div class="container">
      <h1 class="page-header__title"><?php the_title(); ?></h1>
      <?php if (has_excerpt()) : ?>
        <p class="page-header__desc"><?php echo esc_html(get_the_excerpt()); ?></p>
      <?php endif; ?>
    </div>
  </div>

  <?php freudegizmo_breadcrumb(); ?>

  <main id="main">
    <section class="section">
      <div class="container">
        <div class="coming-soon">
          <h2 class="coming-soon__title">Coming Soon</h2>
          <p class="coming-soon__text">このページは現在準備中です。<br>近日公開予定です。</p>
          <div style="margin-top: var(--space-2xl);">
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--navy">事前のお問合せはこちら <span class="btn__arrow" aria-hidden="true">&rarr;</span></a>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php get_footer(); ?>
