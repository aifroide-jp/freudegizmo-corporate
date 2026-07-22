<?php get_header(); ?>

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
        <?php
        while (have_posts()) :
            the_post();
            the_content();
        endwhile;
        ?>
      </div>
    </section>
  </main>

<?php get_footer(); ?>
