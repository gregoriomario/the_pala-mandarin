<?php
require $_SERVER['DOCUMENT_ROOT'] . '/cn/config.php';


$exp = [
   'slug'        => 'cooking-class',
   'kicker'      => '文化与美食',
   'name_cn'     => '巴厘岛',
   'name_cn2'    => '传统料理课',
   'name_latin'  => 'Balinese Cooking Class',

   'duration'    => '约 3 小时，上午 9:00 开始',
   'suitable'    => '零基础亦可参加 · 家庭、情侣与静修团体 · 最少 2 位',

   /* PERLU DIISI — begitu diisi, section harga otomatis muncul */
   'price'       => '',
   'price_unit'  => '/ 位',
   'price_note'  => '含午餐与食谱卡',

   'lede' => [
      '巴厘岛的灵魂藏在厨房里。清晨从您的别墅出发，几步之遥便是 The Pala 自有的香草与厨房花园——'
         . '姜黄、南姜、香茅与圣罗勒在此静静生长。跟随驻店厨师辨认每一味香料的气息与形态，'
         . '采下当季所需，再带回半开放式厨房。',

      '在这里，您将亲手研磨属于自己的香料酱 bumbu——这是每一道巴厘菜肴真正的起点。'
         . '从六道菜单中选择三道，亲手烹制。而您烹制的这一餐，也正是您坐下来享用的那一餐。',
   ],

   'inclusion'   => [
      'The Pala 香草与厨房花园导览',
      '巴厘岛驻店厨师全程指导',
      '到场迎宾饮品',
      '六道菜单中自选三道',
      '课后享用亲手烹制的午餐',
      '可带走的纸质食谱卡',
      '专属结业证书',
   ],

   'note'        => '如有饮食禁忌或食物过敏，请于预订时提前告知，我们将另行安排。'
      . '静修团体及包场客人可预约私人专场。',

   'seo_title'   => '巴厘岛传统料理课 | 帕拉乌布度假村 · 乌布厨艺体验',
   'seo_desc'    => '在帕拉乌布度假村跟随驻店巴厘厨师，从香草园采摘当季香料，'
      . '亲手研磨 bumbu 香料酱，烹制三道地道巴厘菜肴。约 3 小时，上午开课，可安排私人专场。',
];

/* Tautan pemesanan khusus experience ini — pola sama dengan $villa_book */
$exp_book = 'mailto:enquiry@thepalaubudresort.com'
   . '?subject=' . rawurlencode('预订咨询 · ' . $exp['name_cn'] . $exp['name_cn2'])
   . '&body='    . rawurlencode(
      "您好，我想预订{$exp['name_cn2']}：\r\n\r\n"
         . "参加日期：\r\n参加人数：\r\n联系电话：\r\n饮食禁忌／过敏：\r\n\r\n"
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
   <link rel="alternate" hreflang="en" href="https://thepalaubudresort.com/experiences/cooking-class/">
   <link rel="alternate" hreflang="x-default" href="https://thepalaubudresort.com/experiences/cooking-class/">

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

            <div class="pala-ed-lede">
               <?php foreach ($exp['lede'] as $par): ?>
                  <p><?php echo $par; ?></p>
               <?php endforeach; ?>
            </div>

         </section>

         <!-- ==================== 2. 课程时长 ==================== -->
         <section class="pala-ed-block">
            <h2 class="pala-ed-block__title">课程时长</h2>
            <p class="pala-ed-block__body"><?php echo $exp['duration']; ?></p>
         </section>

         <!-- ==================== 3. 课程包含 ==================== -->
         <section class="pala-ed-block">
            <h2 class="pala-ed-block__title">课程包含</h2>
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

         <!-- ========== 5. 课程费用 — hanya kalau harga sudah diisi ========== -->
         <?php if (!empty($exp['price'])): ?>
            <section class="pala-ed-block">
               <h2 class="pala-ed-block__title">课程费用</h2>
               <p class="pala-ed-price">
                  <b><?php echo $exp['price']; ?></b> <?php echo $exp['price_unit']; ?>
               </p>
               <p class="pala-ed-price-note"><?php echo $exp['price_note']; ?></p>
            </section>
         <?php endif; ?>

         <!-- ==================== 6. CATATAN & CTA ==================== -->
         <aside class="pala-ed-note"><?php echo $exp['note']; ?></aside>

         <a class="pala-ed-cta" href="<?php echo $exp_book; ?>">预订料理课</a>

      </div>
   </main>

</body>

</html>