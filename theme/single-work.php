<?php get_header(); ?>

  <div class="page-header">
    <div class="container">
      <h1 class="page-header__title"><?php the_title(); ?></h1>
      <?php
      $industries = get_the_terms(get_the_ID(), 'industry');
      $services   = get_the_terms(get_the_ID(), 'service_type');
      $labels     = [];
      if ($industries && !is_wp_error($industries)) $labels[] = $industries[0]->name;
      if ($services && !is_wp_error($services))     $labels[] = $services[0]->name;
      if ($labels) :
      ?>
      <p class="page-header__desc"><?php echo esc_html(implode(' / ', $labels)); ?></p>
      <?php endif; ?>
    </div>
  </div>

  <?php freudegizmo_breadcrumb(); ?>

  <main id="main">
    <section class="section">
      <div class="container">
        <?php if (has_post_thumbnail()) : ?>
        <div style="margin-bottom: var(--space-2xl);">
          <?php the_post_thumbnail('large', ['style' => 'border-radius: var(--radius-md); width: 100%;']); ?>
        </div>
        <?php endif; ?>

        <div class="container--narrow" style="margin-inline: auto;">
          <?php
          while (have_posts()) :
              the_post();
              the_content();
          endwhile;
          ?>
        </div>

        <div style="text-align: center; margin-top: var(--space-3xl); padding-top: var(--space-xl); border-top: 1px solid var(--color-gray-200);">
          <a href="<?php echo esc_url(get_post_type_archive_link('work')); ?>" class="btn btn--navy btn--sm">&larr; 実績一覧に戻る</a>
        </div>
      </div>
    </section>

    <?php get_template_part('template-parts/section', 'cta'); ?>
  </main>

<?php get_footer(); ?>
