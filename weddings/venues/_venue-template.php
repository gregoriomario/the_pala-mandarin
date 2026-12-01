<?php
/* =========================================================
   /cn/venues/_venue-template.php

   Markup bersama untuk SEMUA halaman venue.
   File venue (mis. venues/main-agung/index.php) hanya mendefinisikan
   array $venue lalu me-require file ini. Jangan menaruh konten
   spesifik venue di sini.

   Variabel yang harus sudah terisi sebelum require:
   $venue — lihat venues/main-agung/index.php untuk strukturnya
   ========================================================= */

if (empty($venue)) {
   http_response_code(500);
   exit('venue data missing');
}

$tpr_active = 'wedding-events';

/* Venue lain untuk section 其他场地 — otomatis mengecualikan yang sedang dibuka */
$venue_others = array_values(array_filter(
   TPR_VENUES,
   fn($v) => $v['slug'] !== $venue['slug']
));

/* Tautan enquiry — pola mailto sama dengan halaman villa & experience */
$venue_enquire = 'mailto:enquiry@thepalaubudresort.com'
   . '?subject=' . rawurlencode('活动咨询 · ' . $venue['place_cn'] . ' ' . $venue['name_cn'])
   . '&body='    . rawurlencode(
      "您好，我想咨询在{$venue['place_cn']}{$venue['name_cn']}举办活动：\r\n\r\n"
         . "活动类型（婚礼／静修／企业活动／家庭聚会）：\r\n"
         . "希望日期：\r\n预计人数：\r\n联系电话：\r\n补充说明：\r\n\r\n"
   );
?>
<!doctype html>
<html lang="zh-CN">

<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title><?php echo $venue['seo_title']; ?></title>
   <meta name="description" content="<?php echo $venue['seo_desc']; ?>">

   <link rel="canonical" href="<?php echo tpr_url('venues/' . $venue['slug']); ?>">
   <link rel="alternate" hreflang="zh-Hans" href="<?php echo tpr_url('venues/' . $venue['slug']); ?>">
   <link rel="alternate" hreflang="en" href="<?php echo $venue['url_en']; ?>">
   <link rel="alternate" hreflang="x-default" href="<?php echo $venue['url_en']; ?>">

   <link rel="stylesheet" href="<?php echo tpr_asset('css/style.css'); ?>">
   <link rel="preload" as="image" href="<?php echo tpr_file($venue['hero']); ?>" fetchpriority="high">
</head>

<body>

   <?php require TPR_ROOT . '/header.php'; ?>

   <!-- ==================== 1. HERO ==================== -->
   <section class="pala-vn-hero">
      <img src="<?php echo tpr_file($venue['hero']); ?>"
         alt="<?php echo $venue['hero_alt']; ?>"
         width="2000" height="1000"
         fetchpriority="high" decoding="async">
   </section>

   <!-- ==================== 2. JUDUL ==================== -->
   <section class="pala-vn-head" aria-labelledby="pala-vn-name">
      <div class="pala-vn-head__inner">
         <div>
            <p class="pala-vn-place"><?php echo $venue['place_cn']; ?></p>
            <h1 class="pala-vn-name" id="pala-vn-name"><?php echo $venue['name_cn']; ?></h1>
         </div>
         <p class="pala-vn-tagline"><?php echo $venue['tagline']; ?></p>
      </div>
   </section>

      <!-- ==================== 3. SPESIFIKASI ==================== -->
      <section class="pala-vn-spec" aria-label="场地规格">
         <div class="pala-vn-spec__inner">

            <dl class="pala-vn-spec__figures">
               <?php foreach ($venue['figures'] as $fig): ?>
                  <div class="pala-vn-spec__item">
                     <dt><?php echo $fig['label']; ?></dt>
                     <dd>
                        <b><?php echo $fig['value']; ?></b>
                        <span><?php echo $fig['unit']; ?></span>
                     </dd>
                  </div>
               <?php endforeach; ?>
            </dl>

            <div class="pala-vn-spec__ideal">
               <p class="pala-vn-spec__ideal-label">适合场合</p>
               <ul>
                  <?php foreach ($venue['ideal_for'] as $item): ?>
                     <li><?php echo $item; ?></li>
                  <?php endforeach; ?>
               </ul>
            </div>

         </div>
      </section>

   <!-- ==================== 4. PENGANTAR ==================== -->
   <section class="pala-vn-lede">
      <div class="pala-vn-lede__inner">
         <?php foreach ($venue['lede'] as $par): ?>
            <p><?php echo $par; ?></p>
         <?php endforeach; ?>
      </div>
   </section>

   <!-- ==================== 5. 场地特色 ==================== -->
   <section class="pala-vn-feat" aria-labelledby="pala-vn-feat-title">
      <div class="pala-vn-feat__inner">

         <p class="pala-vn-feat__label" id="pala-vn-feat-title">场地特色</p>

         <dl class="pala-vn-feat__list">
            <?php foreach ($venue['features'] as $f): ?>
               <div class="pala-vn-feat__row">
                  <dt><?php echo $f['title']; ?></dt>
                  <dd><?php echo $f['desc']; ?></dd>
               </div>
            <?php endforeach; ?>
         </dl>

      </div>
   </section>

   <!-- ==================== 6. GALERI ==================== -->
   <?php if (!empty($venue['gallery'])): ?>
      <section class="pala-vn-gal" aria-labelledby="pala-vn-gal-title" data-vn-gal>

         <div class="pala-vn-gal__head">
            <p class="pala-vn-gal__label" id="pala-vn-gal-title">图片集</p>
            <div class="pala-vn-gal__nav">
               <button type="button" data-vn-gal-prev aria-label="上一张">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                     <path d="M15 5l-7 7 7 7" />
                  </svg>
               </button>
               <button type="button" data-vn-gal-next aria-label="下一张">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                     <path d="M9 5l7 7-7 7" />
                  </svg>
               </button>
            </div>
         </div>

         <div class="pala-vn-gal__track" data-vn-gal-track tabindex="0" role="group" aria-label="图片集">
            <?php foreach ($venue['gallery'] as $img): ?>
               <figure class="pala-vn-gal__item">
                  <img src="<?php echo tpr_file($venue['gallery_dir'] . '/' . $img['file']); ?>"
                     alt="<?php echo $img['alt']; ?>"
                     width="1200" height="800" loading="lazy" decoding="async">
               </figure>
            <?php endforeach; ?>
         </div>

      </section>
   <?php endif; ?>

   <!-- ==================== 7. VENUE LAIN + CTA ==================== -->
   <section class="pala-vn-more">
      <div class="pala-vn-more__inner">

         <div class="pala-vn-more__list">
            <p class="pala-vn-more__label">其他场地</p>
            <div class="pala-vn-more__grid">
               <?php foreach ($venue_others as $v): ?>
                  <a class="pala-vn-more__card" href="<?php echo tpr_url($v['url']); ?>">
                     <img src="<?php echo tpr_file($v['img']); ?>"
                        alt="<?php echo $v['place_cn'] . $v['name_cn']; ?>"
                        width="480" height="360" loading="lazy" decoding="async">
                     <span class="pala-vn-more__place"><?php echo $v['place_cn']; ?></span>
                     <span class="pala-vn-more__name"><?php echo $v['name_cn']; ?></span>
                     <span class="pala-vn-more__meta">最多 <?php echo $v['capacity']; ?> 位 · <?php echo $v['area']; ?> m²</span>
                  </a>
               <?php endforeach; ?>
            </div>
         </div>

         <div class="pala-vn-plan">
            <h2 class="pala-vn-plan__title">
               在<?php echo $venue['place_cn']; ?><br>规划您的活动
            </h2>
            <p class="pala-vn-plan__sub"><?php echo $venue['plan_sub']; ?></p>
            <a class="pala-vn-plan__link" href="https://drive.google.com/file/d/1uf01zc3ptsy4hv-
3j4EjP9sxBvR-3rTA/view?usp=drive_link" download>下载场地资料</a>
            <a class="pala-vn-plan__link" href="<?php echo $venue_enquire; ?>">立即咨询</a>
         </div>

      </div>
   </section>

   <!-- ==================== 8. BAR MELAYANG ==================== -->
   <div class="pala-vn-bar" data-vn-bar hidden>
      <div class="pala-vn-bar__inner">
         <div>
            <p class="pala-vn-bar__name"><?php echo $venue['place_cn']; ?> — <?php echo $venue['name_cn']; ?></p>
            <p class="pala-vn-bar__meta">
               最多 <?php echo $venue['capacity']; ?> 位宾客 · <?php echo $venue['area']; ?> m² · <?php echo $venue['dimension']; ?> 米
            </p>
         </div>
         <div class="pala-vn-bar__actions">
            <a class="pala-vn-bar__btn" href="https://drive.google.com/file/d/1uf01zc3ptsy4hv-
3j4EjP9sxBvR-3rTA/view?usp=drive_link" download>场地资料</a>
            <button class="pala-vn-bar__btn pala-vn-bar__btn--solid pala-mod-open" type="button">立即咨询</button>
         </div>
      </div>
   </div>

   <?php require __DIR__ . '/_venue-modal.php'; ?>

   <script src="<?php echo tpr_asset('js/script.js'); ?>"></script>
</body>
</body>

</html>