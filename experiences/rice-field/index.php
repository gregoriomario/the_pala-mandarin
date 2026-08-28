<?php
require $_SERVER['DOCUMENT_ROOT'] . '/cn/config.php';


$exp = [
   'slug'        => 'rice-field',
   'name_cn'     => '稻田',
   'name_cn2'    => '农耕体验',
   'name_latin'  => 'Rice Field Experience',
   'tagline'     => '城市遗忘的节奏',

   'duration'    => '约 1–1.5 小时 · 季节性开放，仅在插秧季进行',
   'suitable'    => '适合所有年龄与体能 · 家庭、静修团体',

   /* PERLU DIISI — begitu diisi, section harga otomatis muncul */
   'price'       => '',
   'price_unit'  => '/ 位',
   'price_note'  => '含迎宾饮品与全程讲解',

   'lede' => [
      '在这里，巴厘岛以另一种方式计算时间。早在庙宇建起、供品折就之前，'
         . '这座岛屿的整个文明便已围绕水与稻米展开——灌溉水渠、共同劳作与顺应时令的祈祷，'
         . '构成一套神圣的秩序，至今仍安静地延续在您别墅之外的层层梯田里。'
         . '在一切都能即刻获得的今天，我们大多已失去对食物来处的真实感知。'
         . '这段体验，邀请您重新回到那里。',

      '走下小径，走进泥土。带领您的是庄园的园艺团队——从香料园、热带果林，'
         . '到最终出现在您厨房与水疗护理中的香草，整片土地的生长都由他们照料。'
         . '您将学会把稻田读作一本活的历法，也会听他们讲述我们与周边村落如何紧密协作。'
         . '离开时，指甲缝里会留着泥土，还有一些更难命名的东西：'
         . '与耐心、与滋养、与孕育二者的土地之间，一种更安静的关系。',
   ],

   'inclusion'   => [
      '抵达田间时的迎宾饮品',
      '耕作方式导览讲解：稻米、香料、热带水果等',
      '我们与周边村落合作方式的分享',
      '为小客人准备的特别惊喜——亲近土地，了解食物从何而来，体会亲手劳作的乐趣',
   ],

   'note'        => '本体验仅在插秧季开放，具体档期由我们的团队在预订时确认。'
      . '请穿着不介意沾上泥土的舒适衣物，田间雨靴可由我们提供。',

   'seo_title'   => '稻田农耕体验 | 帕拉乌布度假村 · 巴厘岛乌布梯田',
   'seo_desc'    => '走进帕拉乌布度假村的稻田，随园艺团队了解巴厘岛的水稻耕作、'
      . '香料园与热带果林，感受岛屿的时令节奏。约 1–1.5 小时，仅在插秧季开放。',
];

/* Tautan pemesanan khusus experience ini */
$exp_book = 'mailto:enquiry@thepalaubudresort.com'
   . '?subject=' . rawurlencode('预订咨询 · ' . $exp['name_cn'] . $exp['name_cn2'])
   . '&body='    . rawurlencode(
      "您好，我想预订{$exp['name_cn']}{$exp['name_cn2']}：\r\n\r\n"
         . "希望参加日期：\r\n参加人数：\r\n其中儿童人数：\r\n联系电话：\r\n\r\n"
   );
?>
<!doctype html>
<html lang="zh-CN">

<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title><?php echo $exp['seo_title']; ?></title>
   <meta name="description" content="<?php echo $exp['seo_desc']; ?>">

   <link rel="canonical" href="<?php echo tpr_url('experiences/' . $exp['slug']); ?>">
   <link rel="alternate" hreflang="zh-Hans" href="<?php echo tpr_url('experiences/' . $exp['slug']); ?>">
   <link rel="alternate" hreflang="en" href="https://thepalaubudresort.com/experiences/rice-field/">
   <link rel="alternate" hreflang="x-default" href="https://thepalaubudresort.com/experiences/rice-field/">

   <link rel="stylesheet" href="<?php echo tpr_asset('css/style.css'); ?>">
</head>

<body>

   <?php require TPR_ROOT . '/header.php'; ?>

   <main class="pala-ed">
      <div class="pala-ed__inner">

         <!-- ==================== 1. PENGANTAR ==================== -->
         <section class="pala-ed-intro" aria-labelledby="pala-ed-name">

            <h1 class="pala-ed-name" id="pala-ed-name">
               <span class="pala-ed-name__a"><?php echo $exp['name_cn']; ?></span>
               <span class="pala-ed-name__b"><?php echo $exp['name_cn2']; ?></span>
            </h1>

            <?php if (!empty($exp['tagline'])): ?>
               <p class="pala-ed-tagline"><?php echo $exp['tagline']; ?></p>
            <?php endif; ?>

            <div class="pala-ed-lede">
               <?php foreach ($exp['lede'] as $par): ?>
                  <p><?php echo $par; ?></p>
               <?php endforeach; ?>
            </div>

         </section>

         <!-- ==================== 2. 体验时长 ==================== -->
         <section class="pala-ed-block">
            <h2 class="pala-ed-block__title">体验时长</h2>
            <p class="pala-ed-block__body"><?php echo $exp['duration']; ?></p>
         </section>

         <!-- ==================== 3. 体验包含 ==================== -->
         <section class="pala-ed-block">
            <h2 class="pala-ed-block__title">体验包含</h2>
            <ul class="pala-ed-list">
               <?php foreach ($exp['inclusion'] as $item): ?>
                  <li><?php echo $item; ?></li>
               <?php endforeach; ?>
            </ul>
         </section>

         <!-- ==================== 4. 适合人群 ==================== -->
         <section class="pala-ed-block">
            <h2 class="pala-ed-block__title">适合人群</h2>
            <p class="pala-ed-block__body"><?php echo $exp['suitable']; ?></p>
         </section>

         <!-- ========== 5. 体验费用 — hanya kalau harga sudah diisi ========== -->
         <?php if (!empty($exp['price'])): ?>
            <section class="pala-ed-block">
               <h2 class="pala-ed-block__title">体验费用</h2>
               <p class="pala-ed-price">
                  <b><?php echo $exp['price']; ?></b> <?php echo $exp['price_unit']; ?>
               </p>
               <p class="pala-ed-price-note"><?php echo $exp['price_note']; ?></p>
            </section>
         <?php endif; ?>

         <!-- ==================== 6. CATATAN & CTA ==================== -->
         <aside class="pala-ed-note"><?php echo $exp['note']; ?></aside>

         <a class="pala-ed-cta" href="<?php echo $exp_book; ?>">预订稻田体验</a>

      </div>
   </main>

</body>

</html>