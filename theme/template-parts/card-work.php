<article class="work-card">
  <?php if (has_post_thumbnail()) : ?>
    <a href="<?php the_permalink(); ?>">
      <?php the_post_thumbnail('work-card', ['class' => 'work-card__image']); ?>
    </a>
  <?php else : ?>
    <div class="work-card__image" role="img" aria-label="<?php echo esc_attr(get_the_title()); ?>のイメージ">実績画像</div>
  <?php endif; ?>
  <div class="work-card__body">
    <?php
    $industries = get_the_terms(get_the_ID(), 'industry');
    $services   = get_the_terms(get_the_ID(), 'service_type');
    $labels     = [];
    if ($industries && !is_wp_error($industries)) {
        $labels[] = $industries[0]->name;
    }
    if ($services && !is_wp_error($services)) {
        $labels[] = $services[0]->name;
    }
    if ($labels) :
    ?>
      <span class="work-card__category"><?php echo esc_html(implode(' / ', $labels)); ?></span>
    <?php endif; ?>
    <h3 class="work-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
    <?php if (has_excerpt()) : ?>
      <p class="work-card__text"><?php echo esc_html(get_the_excerpt()); ?></p>
    <?php endif; ?>
  </div>
</article>
