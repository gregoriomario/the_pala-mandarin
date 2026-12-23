<?php
require $_SERVER['DOCUMENT_ROOT'] . '/cn/config.php';
$tpr_active = 'home';
?>
<!doctype html>
<html lang="zh-CN">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>帕拉乌布度假村 | 巴厘岛乌布私人泳池别墅</title>
  <meta name="description" content="帕拉乌布度假村位于巴厘岛乌布，六栋私人泳池别墅，农场餐饮与丛林景观。在线查询空房与房价。">

  <link rel="stylesheet" href="<?php echo tpr_asset('css/style.css'); ?>">
  <link rel="stylesheet" href="<?php echo tpr_asset('css/section-film.css'); ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>

<body>

  <!-- HEADER -->
  	<?php require TPR_ROOT . '/header.php'; ?>


  <!-- ===================== SECTION 1: HERO =====================
       data-video-src  = LOOP PENDEK hasil kompresi (target < 2 MB)
       data-poster-src = gambar poster WebP (target < 150 KB)
       Bukan video 60 MB — itu dipasang di SECTION 2 di bawah.        -->
  <section
    class="pala-hero"
    aria-label="帕拉乌布度假村预订"
    data-video-src="https://thepala.id/wp-content/uploads/2026/12/The-Pala-Ubud-Untouched-Nature-Tranquility-by-the-Pakerisan-River-Short.mp4"
    data-poster-src="<?php echo TPR_BASE; ?>/assets/images/hero-poster.webp"
  >
    <div class="pala-hero__media" aria-hidden="true">
      <img class="pala-hero__poster" alt="" hidden>
      <video class="pala-hero__video" autoplay muted loop playsinline preload="metadata"></video>
    </div>

    <!-- Tombol mute sudah dihapus: loop hero di-encode tanpa trek audio (-an),
         jadi tombolnya tidak akan melakukan apa pun. -->
    <div class="pala-hero__video-controls" aria-label="视频控制" hidden>
      <button class="pala-hero__control" type="button" data-video-action="play" aria-label="暂停视频">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path data-icon-play d="M8 5v14l11-7z" fill="currentColor" stroke="none" hidden></path>
          <path data-icon-pause d="M8 5v14M16 5v14"></path>
        </svg>
      </button>
    </div>

    

    <div class="booking-wrapper show-desktop">
      <div class="booking-inside">
        <?php require TPR_ROOT . '/booking.php'; ?>
      </div>
    </div>

    <!-- <form class="pala-booking" data-booking-url="" novalidate>
      <div class="pala-booking__group">
        <span class="pala-booking__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <rect x="3" y="5" width="18" height="16" rx="2"></rect>
            <path d="M16 3v4M8 3v4M3 10h18"></path>
          </svg>
        </span>
        <div class="pala-booking__dates">
          <button class="pala-booking__date" type="button" data-date-button="checkin" aria-label="选择入住日期" aria-expanded="false">
            <span class="pala-booking__date-label" data-date-label="checkin">入住日期</span>
          </button>
          <span class="pala-booking__arrow" aria-hidden="true">→</span>
          <button class="pala-booking__date" type="button" data-date-button="checkout" aria-label="选择退房日期" aria-expanded="false">
            <span class="pala-booking__date-label" data-date-label="checkout">退房日期</span>
          </button>
        </div>
        <input type="hidden" name="checkin">
        <input type="hidden" name="checkout">

        <div class="pala-calendar" data-calendar role="dialog" aria-modal="false" aria-label="选择入住和退房日期">
          <div class="pala-calendar__header">
            <h2 class="pala-calendar__title" data-calendar-title>选择入住日期</h2>
            <div class="pala-calendar__actions">
              <button class="pala-calendar__nav" type="button" data-calendar-prev aria-label="上个月">‹</button>
              <button class="pala-calendar__nav" type="button" data-calendar-next aria-label="下个月">›</button>
              <button class="pala-calendar__close" type="button" data-calendar-close aria-label="关闭日历">×</button>
            </div>
          </div>
          <div class="pala-calendar__months" data-calendar-months></div>
        </div>
      </div>

      <div class="pala-booking__group pala-booking__group--guest">
        <span class="pala-booking__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <circle cx="12" cy="8" r="3"></circle>
            <path d="M5 21v-2a7 7 0 0 1 14 0v2"></path>
          </svg>
        </span>
        <button class="pala-booking__button" type="button" data-guest-toggle aria-expanded="false">
          <span data-guest-summary>1位成人，0名儿童</span>
        </button>

        <div class="pala-guests" data-guest-panel>
          <div class="pala-guests__row">
            <div>
              <span class="pala-guests__title">成人</span>
              <span class="pala-guests__note">13岁及以上</span>
            </div>
            <div class="pala-guests__counter">
              <button class="pala-guests__step" type="button" data-step="adult:-1" aria-label="减少成人数量">−</button>
              <span class="pala-guests__count" data-count="adult">1</span>
              <button class="pala-guests__step" type="button" data-step="adult:1" aria-label="增加成人数量">+</button>
            </div>
          </div>
          <div class="pala-guests__row">
            <div>
              <span class="pala-guests__title">儿童</span>
              <span class="pala-guests__note">0至12岁</span>
            </div>
            <div class="pala-guests__counter">
              <button class="pala-guests__step" type="button" data-step="child:-1" aria-label="减少儿童数量">−</button>
              <span class="pala-guests__count" data-count="child">0</span>
              <button class="pala-guests__step" type="button" data-step="child:1" aria-label="增加儿童数量">+</button>
            </div>
          </div>
        </div>
      </div>

      <div class="pala-booking__group">
        <span class="pala-booking__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M3 21V9l9-6 9 6v12H3z"></path>
            <path d="M9 21v-7h6v7"></path>
          </svg>
        </span>
        <div class="pala-booking__select-wrap">
          <select class="pala-booking__select" name="villa" aria-label="选择别墅">
            <option value="">选择别墅</option>
            <option value="agung">阿贡别墅</option>
            <option value="batur">巴图尔别墅</option>
            <option value="catur">卡图尔别墅</option>
            <option value="seraya-a">塞拉雅 别墅</option>
            <option value="sanghyang">桑香别墅</option>
          </select>
        </div>
      </div>

      <button class="pala-booking__submit" type="submit">
        <span>查询可订房</span>
        <span class="pala-booking__search-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="7"></circle>
            <path d="m20 20-4-4"></path>
          </svg>
        </span>
      </button>

      <div class="pala-booking__status" data-booking-status aria-live="polite"></div>
    </form> -->
  </section>
  <!-- =================== END SECTION 1: HERO =================== -->

<section class="pala-welcome" aria-labelledby="pala-welcome-title">
  <div class="pala-welcome__inner">
    <div class="show-mobile" style="margin-bottom: 40px">
      <?php require TPR_ROOT . '/booking.php'; ?>
    </div>
    <div class="pala-welcome__head">
      <p class="pala-welcome__eyebrow eyebrow">欢迎来到</p>
      <h2 class="pala-welcome__title section-title" id="pala-welcome-title">The Pala Ubud Resort</h2>
      <p class="pala-welcome__location tagline">印度尼西亚 · 巴厘岛</p>
    </div>

    <div class="pala-welcome__body">
      <p>
        在这个鲜少停歇的世界里，我们创造了 The Pala Ubud，一处让人停步、呼吸、安然放松的地方。稻田、Pakerisan 河与林木葱郁的山谷环绕四周，邀您暂离日常的奔忙，静享其乐。
      </p>
      <p>
        五栋别墅由创始人与巴厘岛知名建筑师 Popo Danes 共同构想，精致而不张扬；现代起居的舒适，与自然从容的生活节奏在此相容。为家庭、伴侣，以及寻求宁静的三五好友而设。
      </p>
      <p>
        The Pala Ubud 静居一隅，距乌布文化中心仅 15 分钟车程。
      </p>
    </div>

    <!-- ---------------- Info kontak ---------------- -->
    <div class="pala-contact">

      <div class="pala-contact__item pala-contact__item--address">
        <h4 class="pala-contact__label">地址</h4>
        <p>
          <!-- Amap (高德地图) — pengganti Google Maps.
               Ganti angka koordinat/nama kalau sudah punya POI resmi di Amap. -->
          <a href="https://uri.amap.com/marker?position=115.3016055,-8.509576&name=帕拉乌布度假村"
             target="_blank" rel="noopener">
            Jl. Kelusu, Pejeng Kelod, Kec. Tampaksiring,<br>
            Kabupaten Gianyar, Bali 80552
          </a>
        </p>
      </div>

      <div class="pala-contact__item pala-contact__wechat">
        <h4 class="pala-contact__label">电话 / WhatsApp</h4>
        <p>
          <span class="pala-contact__qr">
            <img src="<?php echo TPR_BASE; ?>/assets/images/wechat-qr.jpg" alt="微信二维码" loading="lazy">
          </span>
          <a href="tel:+628113888565">+62 811-3888-565</a>
          <!-- <span class="pala-contact__sub">微信号：Pala Ubud</span> -->
        </p>
      </div>

      <div class="pala-contact__item">
        <h4 class="pala-contact__label">邮箱</h4>
        <p>
          <a href="<?php echo TPR_BOOK_URL; ?>">enquiry@thepalaubudresort.com</a>
        </p>
      </div>

      <div class="pala-contact__item">
        <h4 class="pala-contact__label">相关资料</h4>
        <p>
          <!-- Nama file jangan pakai kurung penuh 【】 — akan jadi %E3%80%90
               di URL dan sering bermasalah di browser dalam aplikasi WeChat. -->
          <a href="<?php echo tpr_file(TPR_FACTSHEET); ?>" target="_blank" rel="noopener">
            下载
          </a>
          <!-- <span class="pala-contact__sub">约 2 MB</span> -->
        </p>
      </div>

    </div>
  </div>
</section>
<!-- =============== END SECTION 2: SAMBUTAN + KONTAK =============== -->

<section class="pala-villas" aria-labelledby="pala-villas-title">

  <!-- Foto latar. Kompres dulu: WebP, lebar 2000px, target < 250 KB -->
  <img class="pala-villas__bg" src="<?php echo TPR_BASE; ?>/assets/home/images/banner-villa.jpeg" alt="Banner Villa" aria-hidden="true">

  <div class="pala-villas__inner">

    <p class="pala-villas__eyebrow eyebrow">别墅</p>
    <h2 class="pala-villas__title section-title" id="pala-villas-title">静享其乐</h2>

    <div class="pala-villas__grid">
      <div class="pala-villas__meta pala-welcome__location">
        五栋私人别墅，<br>俯临乌布 Pakerisan 圣河
      </div>

      <div class="pala-villas__content">
        <p>
          静心思考，从容行走，与所爱之人相伴，温柔地回归自我。我们相信真正的奢华，不是周边的陈设，而是它带给您的感受。
        </p>
        <a href="<?php echo tpr_url('villas'); ?>" class="pala-villas__cta spec">了解更多</a>
      </div>
    </div>

    <!-- ---------------- Slider ---------------- -->
    <div class="pala-villas__slider">

      <button class="pala-villas__nav pala-villas__nav--prev" type="button" aria-label="上一张">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="M15 5l-7 7 7 7"></path>
        </svg>
      </button>

      <button class="pala-villas__nav pala-villas__nav--next" type="button" aria-label="下一张">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="M9 5l7 7-7 7"></path>
        </svg>
      </button>

      <div class="pala-villas__track" tabindex="0" role="group" aria-label="别墅列表">

        <div class="pala-villas__slide">
          <a href="<?php echo tpr_url('villas/catur'); ?>" class="pala-card">
            <img src="<?php echo TPR_BASE; ?>/assets/home/images/card-villa-catur.webp" alt="卡图尔别墅" width="600" height="460" loading="lazy" decoding="async">
            <div class="pala-card__overlay">
              <div>
                <div class="pala-card__type">河畔别墅</div>
                <h3 class="pala-card__name">Catur</h3>
                <p class="pala-card__tagline">一方天地，二人时光</p>
                <p class="pala-card__specs spec">1 卧 · 272 m² · 可住 2 人 · 2 层</p>
              </div>
            </div>
          </a>
        </div>

         <div class="pala-villas__slide">
          <a href="<?php echo tpr_url('villas/batur'); ?>" class="pala-card">
            <img src="<?php echo TPR_BASE; ?>/assets/home/images/card-villa-batur.jpg" alt="卡图尔别墅" width="600" height="460" loading="lazy" decoding="async">
            <div class="pala-card__overlay">
              <div>
                <div class="pala-card__type">河畔别墅</div>
                <h3 class="pala-card__name">Batur</h3>
                <p class="pala-card__tagline">静谧栖居，身心归所</p>
                <p class="pala-card__specs spec">2 卧 · 424 m² · 可住 4 人 · 3 层</p>
              </div>
            </div>
          </a>
        </div>


        <div class="pala-villas__slide">
          <a href="<?php echo tpr_url('villas/seraya-a'); ?>" class="pala-card">
            <img src="<?php echo TPR_BASE; ?>/assets/home/images/card-villa-seraya-a.webp" alt="塞拉雅 别墅" width="600" height="460" loading="lazy" decoding="async">
            <div class="pala-card__overlay">
              <div>
                <div class="pala-card__type">河畔别墅</div>
                <h3 class="pala-card__name">Seraya</h3>
                <p class="pala-card__tagline">水天无际，心自悠然</p>
                <p class="pala-card__specs spec">2 卧 · 284 m² · 可住 4 人 · 1 层</p>
              </div>
            </div>
          </a>
        </div>

        <!-- <div class="pala-villas__slide">
          <a href="<?php echo tpr_url('villas/seraya-b'); ?>" class="pala-card">
            <img src="<?php echo TPR_BASE; ?>/assets/home/images/card-villa-seraya-b.webp" alt="塞拉雅 别墅" width="600" height="460" loading="lazy" decoding="async">
            <div class="pala-card__overlay">
              <div>
                <div class="pala-card__type">疗愈别墅</div>
                <h3 class="pala-card__name">塞拉雅</h3>
                <p class="pala-card__tagline">森林温柔地将你留住</p>
                <p class="pala-card__specs spec">1 卧室 + 私人水疗室 · 300 m² · 2–4 位宾客 · 1 层</p>
              </div>
            </div>
          </a>
        </div> -->

        <div class="pala-villas__slide">
          <a href="<?php echo tpr_url('villas/sanghyang'); ?>" class="pala-card">
            <img src="<?php echo TPR_BASE; ?>/assets/home/images/card-villa-sanghyang.webp" alt="桑香别墅" width="600" height="460" loading="lazy" decoding="async">
            <div class="pala-card__overlay">
              <div>
                <div class="pala-card__type">私享宅邸</div>
                <h3 class="pala-card__name">Sanghyang</h3>
                <p class="pala-card__tagline">身在远方，亦如归家</p>
                <p class="pala-card__specs spec">5 卧 · 1393 m² · 可住 10 人 · 3 层</p>
              </div>
            </div>
          </a>
        </div>

        <div class="pala-villas__slide">
          <a href="<?php echo tpr_url('villas/agung'); ?>" class="pala-card">
            <img src="<?php echo TPR_BASE; ?>/assets/home/images/card-villa-agung.webp" alt="阿贡别墅" width="600" height="460" loading="lazy" decoding="async">
            <div class="pala-card__overlay">
              <div>
                <div class="pala-card__type">私享宅邸</div>
                <h3 class="pala-card__name">Agung</h3>
                <p class="pala-card__tagline">盛大欢聚，私享于此</p>
                <p class="pala-card__specs spec">5 卧 · 2092 m² · 可住 10 人 · 2 层</p>
              </div>
            </div>
          </a>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="pala-events" aria-labelledby="pala-events-title">
  <div class="pala-events__grid">

    <!-- KIRI: kolase foto -->
    <div class="pala-events__photos">
      <div class="pala-events__photo pala-events__photo--1">
        <img src="<?php echo TPR_BASE; ?>/assets/home/images/card-event-hura.webp" alt="别墅中的婚礼布置" width="480" height="640" loading="lazy" decoding="async">
      </div>
      <div class="pala-events__photo pala-events__photo--2">
        <img src="<?php echo TPR_BASE; ?>/assets/home/images/card-event-agung.jpg" alt="户外晚宴长桌" width="440" height="560" loading="lazy" decoding="async">
      </div>
      <div class="pala-events__photo pala-events__photo--3">
        <img src="<?php echo TPR_BASE; ?>/assets/home/images/card-event-hura1.webp" alt="庆典细节" width="360" height="440" loading="lazy" decoding="async">
      </div>
      <div class="pala-events__photo pala-events__photo--4">
        <img src="<?php echo TPR_BASE; ?>/assets/home/images/card-event-sanghyang.webp" alt="家庭聚会" width="560" height="360" loading="lazy" decoding="async">
      </div>
      <div class="pala-events__photo pala-events__photo--5">
        <img src="<?php echo TPR_BASE; ?>/assets/home/images/card-event-river.jpg" alt="企业团队活动" width="560" height="360" loading="lazy" decoding="async">
      </div>
    </div>

    <!-- KANAN: teks -->
    <div class="pala-events__text">

      <p class="pala-events__eyebrow eyebrow">活动与庆典</p>

      <h2 class="pala-events__title section-title" id="pala-events-title">值得相聚的日子</h2>

      <div class="pala-events__meta tagline">
        <p>私密，无扰，温情相待。</p>
      </div>

      <p class="pala-events__body">
        隐于自然深处的私人庄园，宽绰的空间容纳自在时光，悉心的照料始终恰到好处。门扉轻合，一方天地，自此独享
      </p>

      <div class="pala-events__links">
        <a href="<?php echo tpr_url('wedding-events'); ?>">婚礼</a>
        <a href="<?php echo tpr_url('wedding-events'); ?>">家庭聚会</a>
        <a href="<?php echo tpr_url('wedding-events'); ?>">静修与疗愈</a>
        <a href="<?php echo tpr_url('wedding-events'); ?>">企业活动</a>
      </div>

      <a href="<?php echo tpr_url('wedding-events'); ?>" class="pala-events__cta spec">筹划您的活动</a>

    </div>

  </div>
</section>

<section class="pala-hura" aria-labelledby="pala-hura-title">

  <!-- Ganti dengan foto Hura, WebP, lebar 2000px, target < 250 KB -->
  <img class="pala-hura__bg" src="<?php echo TPR_BASE; ?>/assets/home/images/hura-banner-image.jpeg" alt="" aria-hidden="true">

  <div class="pala-hura__content">
    <div class="pala-hura__inner">

      <p class="pala-hura__eyebrow eyebrow">Hura 餐厅</p>

      <h2 class="pala-hura__title section-title" id="pala-hura-title">
        家常滋味,
        <span>温暖人心</span>
      </h2>

      <div class="pala-hura__divider"></div>

      <p class="pala-hura__subtitle tagline">取自一方土地，烹其天然本味，享一席悠然时光。</p>

      <p class="pala-hura__text">
        Hura 并非一间需要盛装赴约的餐厅。它更像是一个让人不经意间反复归来的地方，晨起时，暮色里，一切自然而然。食物向来如此，承载着人们的来处、土地的馈赠，以及一方水土滋养生命的方式。
      </p>

      <p class="pala-hura__text">
        这里的烹饪不事雕琢，尊重本地家常原有的风味。我们始终相信，饮食并非一场刻意安排的盛事，而是生活本身的节律，是日常中的脉动。一餐一食之间，感受脚下真实的土地，体会当地生活的温度。在这里，您无需匆忙，尽可安心停留。
      </p>
      <a href="<?php echo tpr_url('hura-restaurant'); ?>" class="pala-hura__cta spec">预订餐位</a>

    </div>
  </div>
</section>
<!-- =============== END SECTION 5: HURA RESTAURANT =============== -->

<!-- ================= SECTION 6: PENGALAMAN DI LUAR UBUD =================
     Perbedaan dari versi Inggris:
     - TIDAK ada <link> ke fonts.googleapis.com
     - Foto TIDAK lagi memakai CSS background-image, tapi <img> asli
       supaya loading="lazy" bisa bekerja.
     - Semua foto di-host lokal, WebP.
     - Animasi memakai IntersectionObserver (lihat catatan di bawah),
       bukan animation-on-load yang selesai sebelum tamu sampai ke sini.
     ======================================================================= -->
<section class="pala-beyond" aria-labelledby="pala-beyond-title">
  <div class="pala-beyond__grid">

    <!-- KIRI: teks -->
    <div class="pala-beyond__text">

      <p class="pala-beyond__eyebrow eyebrow">体验</p>

      <h2 class="pala-beyond__title" id="pala-beyond-title">
        <span class="pala-beyond__line pala-beyond__line--1 section-title">走出乌布</span>
        <br>
        <span class="pala-beyond__line pala-beyond__line--2 section-title">向北</span>
        <br>
        <span class="pala-beyond__line pala-beyond__line--3 section-title">向东</span>
      </h2>

      <div class="pala-beyond__rule"></div>

      <p class="pala-beyond__subtitle tagline">被时光留住的巴厘岛</p>

      <p class="pala-beyond__body">
        巴厘岛的北部与东部，有着另一种步调：庙宇仍有人照料，仪式依旧举行，山川大地仍保留着古老的轮廓。巴厘文化在这里成形，也在这里静静延续。
      </p>

      <a href="<?php echo tpr_url('experiences'); ?>" class="pala-beyond__cta spec">探索体验</a>

    </div>

    <!-- KANAN: galeri -->
    <div class="pala-beyond__gallery">

      <figure class="pala-beyond__card">
        <img src="<?php echo TPR_BASE; ?>/assets/home/images/card-experience-1.jpg" alt="佩内格利普兰传统村落"
             width="800" height="600" loading="lazy" decoding="async">
        <figcaption class="pala-beyond__info">
          <span class="pala-beyond__region">巴厘岛北部</span>
          <span class="pala-beyond__place">Penglipuran 古村</span>
        </figcaption>
      </figure>

      <figure class="pala-beyond__card">
        <img src="<?php echo TPR_BASE; ?>/assets/home/images/card-experience-2.jpg" alt="古农卡威石窟寺"
             width="800" height="600" loading="lazy" decoding="async">
        <figcaption class="pala-beyond__info">
          <span class="pala-beyond__region">人文</span>
          <span class="pala-beyond__place">Gunung&nbsp;Kawi 古迹· Tampaksiring</span>
        </figcaption>
      </figure>

      <figure class="pala-beyond__card">
        <img src="<?php echo TPR_BASE; ?>/assets/home/images/card-expereience-3.jpg" alt="巴图尔火山日出"
             width="800" height="600" loading="lazy" decoding="async">
        <figcaption class="pala-beyond__info">
          <span class="pala-beyond__region">日出</span>
          <span class="pala-beyond__place">Batur&nbsp;火山日出</span>
        </figcaption>
      </figure>

      <figure class="pala-beyond__card">
        <img src="<?php echo TPR_BASE; ?>/assets/home/images/card-experience-4.jpg" alt="蒂尔塔冈加水宫"
             width="800" height="600" loading="lazy" decoding="async">
        <figcaption class="pala-beyond__info">
          <span class="pala-beyond__region">巴厘岛东部</span>
          <span class="pala-beyond__place">Tirta&nbsp;Gangga 水宫</span>
        </figcaption>
      </figure>

    </div>

  </div>
</section>
<!-- =============== END SECTION 6: PENGALAMAN DI LUAR UBUD =============== -->
<section class="pala-reviews" aria-labelledby="pala-reviews-title">
  <div class="pala-reviews__inner">

    <div class="pala-reviews__head">
      <p class="pala-reviews__eyebrow eyebrow">Words From Our Guests</p>
      <h2 class="pala-reviews__title section-title" id="pala-reviews-title">宾客之声</h2>
    </div>

    <div class="pala-reviews__slider">

      <button class="pala-reviews__nav pala-reviews__nav--prev" type="button" aria-label="上一条">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="M15 5l-7 7 7 7"></path>
        </svg>
      </button>

      <button class="pala-reviews__nav pala-reviews__nav--next" type="button" aria-label="下一条">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="M9 5l7 7-7 7"></path>
        </svg>
      </button>

      <div class="pala-reviews__track" tabindex="0" role="group" aria-label="宾客评价">

        <div class="pala-reviews__slide">
          <article class="pala-reviews__card">
            <div class="pala-reviews__profile">
              <span class="pala-reviews__avatar" aria-hidden="true">K</span>
              <span>
                <span class="pala-reviews__name">Kristin Atzemian</span>
                <span class="pala-reviews__time">一年前</span>
              </span>
            </div>
            <p class="pala-reviews__stars" aria-label="5 分，满分 5 分">★★★★★</p>
            <div class="pala-reviews__text">
              <p>丛林中的美丽度假村！体验非常棒，工作人员友善又亲切。这是我们的蜜月旅行，他们把每一个细节都安排得特别用心、令人难忘。别墅干净、私密，从清晨到夜晚，丛林的氛围都像有魔力一般。整段入住都既宁静又奢华。</p>
            </div>
            <button class="pala-reviews__more" type="button" hidden>展开全文</button>
          </article>
        </div>

        <div class="pala-reviews__slide">
          <article class="pala-reviews__card">
            <div class="pala-reviews__profile">
              <span class="pala-reviews__avatar" aria-hidden="true">A</span>
              <span>
                <span class="pala-reviews__name">Andrew Miller</span>
                <span class="pala-reviews__time">两个月前</span>
              </span>
            </div>
            <p class="pala-reviews__stars" aria-label="5 分，满分 5 分">★★★★★</p>
            <div class="pala-reviews__text">
              <p>氛围绝佳，设计精美，环境非常安静，是放松身心、亲近自然的完美之地。别墅干净私密，从清晨到夜晚，丛林的景致都令人着迷。工作人员的服务超出预期，整段入住都让人感到宁静而奢华。我们已经开始计划下一次再来了。</p>
            </div>
            <button class="pala-reviews__more" type="button" hidden>展开全文</button>
          </article>
        </div>

        <div class="pala-reviews__slide">
          <article class="pala-reviews__card">
            <div class="pala-reviews__profile">
              <span class="pala-reviews__avatar" aria-hidden="true">S</span>
              <span>
                <span class="pala-reviews__name">Sarah Johnson</span>
                <span class="pala-reviews__time">三周前</span>
              </span>
            </div>
            <p class="pala-reviews__stars" aria-label="5 分，满分 5 分">★★★★★</p>
            <div class="pala-reviews__text">
              <p>藏在丛林里的美丽度假村，体验令人惊喜，工作人员非常热情。这是我们的蜜月之旅，他们把一切都安排得既特别又难忘。别墅整洁而私密，丛林的氛围从早到晚都很迷人。</p>
            </div>
            <button class="pala-reviews__more" type="button" hidden>展开全文</button>
          </article>
        </div>

        <div class="pala-reviews__slide">
          <article class="pala-reviews__card">
            <div class="pala-reviews__profile">
              <span class="pala-reviews__avatar" aria-hidden="true">M</span>
              <span>
                <span class="pala-reviews__name">Michael Brown</span>
                <span class="pala-reviews__time">两周前</span>
              </span>
            </div>
            <p class="pala-reviews__stars" aria-label="5 分，满分 5 分">★★★★★</p>
            <div class="pala-reviews__text">
              <p>度假村美得令人惊叹！俯瞰丛林的泳池尤其震撼。工作人员为了让我们住得舒心，付出了远超预期的努力。一定会再来！</p>
            </div>
            <button class="pala-reviews__more" type="button" hidden>展开全文</button>
          </article>
        </div>

        <div class="pala-reviews__slide">
          <article class="pala-reviews__card">
            <div class="pala-reviews__profile">
              <span class="pala-reviews__avatar" aria-hidden="true">E</span>
              <span>
                <span class="pala-reviews__name">Emily Davis</span>
                <span class="pala-reviews__time">一个月前</span>
              </span>
            </div>
            <p class="pala-reviews__stars" aria-label="5 分，满分 5 分">★★★★★</p>
            <div class="pala-reviews__text">
              <p>丛林深处的一处秘境。水疗体验非常出色，餐食也很美味。如果你想找一个宁静的度假地，强烈推荐这里。工作人员的用心让整趟旅程更加完美。</p>
            </div>
            <button class="pala-reviews__more" type="button" hidden>展开全文</button>
          </article>
        </div>

        <div class="pala-reviews__slide">
          <article class="pala-reviews__card">
            <div class="pala-reviews__profile">
              <span class="pala-reviews__avatar" aria-hidden="true">D</span>
              <span>
                <span class="pala-reviews__name">David Wilson</span>
                <span class="pala-reviews__time">三个月前</span>
              </span>
            </div>
            <p class="pala-reviews__stars" aria-label="4 分，满分 5 分">★★★★☆</p>
            <div class="pala-reviews__text">
              <p>景观非常好，房间宽敞干净。唯一的小问题是部分区域的 Wi-Fi 信号偏弱，但整体来说依然是一次很棒的体验。工作人员的服务无可挑剔。</p>
            </div>
            <button class="pala-reviews__more" type="button" hidden>展开全文</button>
          </article>
        </div>

        <div class="pala-reviews__slide">
          <article class="pala-reviews__card">
            <div class="pala-reviews__profile">
              <span class="pala-reviews__avatar" aria-hidden="true">J</span>
              <span>
                <span class="pala-reviews__name">Jessica Martinez</span>
                <span class="pala-reviews__time">一周前</span>
              </span>
            </div>
            <p class="pala-reviews__stars" aria-label="5 分，满分 5 分">★★★★★</p>
            <div class="pala-reviews__text">
              <p>这是我住过最好的一家酒店！从入住到退房，一切都无可挑剔。无边泳池、餐厅、服务——全都值五星。工作人员为了让我们住得舒心付出了很多，一定会再来。</p>
            </div>
            <button class="pala-reviews__more" type="button" hidden>展开全文</button>
          </article>
        </div>

      </div>
    </div>

    <p class="pala-reviews__note spec">评价来自入住宾客的真实反馈，原文为英文，中文为翻译版本。</p>

  </div>
</section>
<!-- =============== END SECTION 7: 宾客之声 =============== -->

  <!-- FOOTER -->
 <?php require TPR_ROOT . '/footer.php'; ?>

 
<script src="<?php echo tpr_asset('js/script.js'); ?>"></script>
</body>
</html>