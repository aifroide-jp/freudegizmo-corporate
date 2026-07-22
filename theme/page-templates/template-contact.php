<?php
/**
 * Template Name: お問合せ
 */

get_header();
?>

  <div class="page-header">
    <div class="container">
      <h1 class="page-header__title">お問合せ</h1>
      <p class="page-header__desc">Webサイト制作、DX推進、研修・育成について、お気軽にご相談ください。</p>
    </div>
  </div>

  <?php freudegizmo_breadcrumb(); ?>

  <main id="main">
    <section class="section">
      <div class="container">
        <?php
        while (have_posts()) :
            the_post();
            $content = get_the_content();
            if (trim($content)) :
                the_content();
            else :
        ?>
        <form class="contact-form" action="#" method="post" novalidate>
          <div class="form-group">
            <label class="form-label" for="contact-type">
              お問合せ種別
              <span class="form-label__required" aria-label="必須">*</span>
            </label>
            <select class="form-select" id="contact-type" name="type" required>
              <option value="">選択してください</option>
              <option value="web">アクセシビリティ対応のWebサイト制作</option>
              <option value="dx">生成AIを活用したDX推進</option>
              <option value="training">生成AI研修・ITエンジニア育成</option>
              <option value="recruit">採用について</option>
              <option value="other">その他</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="contact-company">
              会社名
              <span class="form-label__required" aria-label="必須">*</span>
            </label>
            <input class="form-input" type="text" id="contact-company" name="company" required autocomplete="organization">
          </div>
          <div class="form-group">
            <label class="form-label" for="contact-name">
              お名前
              <span class="form-label__required" aria-label="必須">*</span>
            </label>
            <input class="form-input" type="text" id="contact-name" name="name" required autocomplete="name">
          </div>
          <div class="form-group">
            <label class="form-label" for="contact-email">
              メールアドレス
              <span class="form-label__required" aria-label="必須">*</span>
            </label>
            <input class="form-input" type="email" id="contact-email" name="email" required autocomplete="email">
          </div>
          <div class="form-group">
            <label class="form-label" for="contact-phone">電話番号</label>
            <input class="form-input" type="tel" id="contact-phone" name="phone" autocomplete="tel">
          </div>
          <div class="form-group">
            <label class="form-label" for="contact-message">
              お問合せ内容
              <span class="form-label__required" aria-label="必須">*</span>
            </label>
            <textarea class="form-textarea" id="contact-message" name="message" required></textarea>
          </div>
          <div class="form-submit">
            <button type="submit" class="btn btn--navy">送信する <span class="btn__arrow" aria-hidden="true">&rarr;</span></button>
          </div>
        </form>
        <?php
            endif;
        endwhile;
        ?>
      </div>
    </section>
  </main>

<?php get_footer(); ?>
