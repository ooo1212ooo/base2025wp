<?php get_header(); ?>

<p style="color:red; font-size:32px;">front-page.php 読み込まれてます</p>

<!-- Swiper -->
<section class="swiper_wrap">
  <div class="swiper main_swiper">
    <div class="swiper-wrapper">
      <div class="swiper-slide">Slide 1</div>
      <div class="swiper-slide">Slide 2</div>
      <div class="swiper-slide">Slide 3</div>
    </div>
    <div class="swiper-pagination"></div>
  </div>
</section>

<!-- Tabs -->
<section id="about" class="tab_wrap container js_fade">
  <div class="tab_btns">
    <button class="tab_btn is_active" data-tab="tab_1">Tab 1</button>
    <button class="tab_btn" data-tab="tab_2">Tab 2</button>
    <button class="tab_btn" data-tab="tab_3">Tab 3</button>
  </div>
  <div class="tab_contents">
    <div id="tab_1" class="tab_content is_active">Tab Content 1</div>
    <div id="tab_2" class="tab_content">Tab Content 2</div>
    <div id="tab_3" class="tab_content">Tab Content 3</div>
  </div>
</section>

<!-- Features -->
<section id="features" class="features_wrap container js_fade">
  <h2 class="section_title">Features</h2>
  <div class="features_list">
    <div class="features_item">Feature 1</div>
    <div class="features_item">Feature 2</div>
    <div class="features_item">Feature 3</div>
  </div>
</section>

<!-- Accordion -->
<section id="faq" class="accordion_wrap container js_fade">
  <div class="accordion_item">
    <button class="accordion_title">Q. よくある質問</button>
    <div class="accordion_content">A. 回答テキスト</div>
  </div>
  <div class="accordion_item">
    <button class="accordion_title">Q. よくある質問</button>
    <div class="accordion_content">A. 回答テキスト</div>
  </div>
</section>

<?php get_footer(); ?>
