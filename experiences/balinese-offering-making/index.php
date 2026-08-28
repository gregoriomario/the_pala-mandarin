<?php
require $_SERVER['DOCUMENT_ROOT'] . '/cn/config.php';


$exp = [
   'slug'        => 'balinese-offering-making',
   'name_cn'     => '巴厘岛',
   'name_cn2'    => '供品制作',
   'name_latin'  => 'Balinese Offering Making',
   'tagline'     => '源自巴厘岛「三界和谐」Tri Hita Karana 的信仰——'
      . '与神明、与自然、与他人的和谐，凝成一份亲手做成的感恩',

   'duration'    => '1 小时以内 · 时间可按您的行程灵活安排',
   'suitable'    => '适合所有年龄 · 家庭、情侣与静修团体',

   /* PERLU DIISI — begitu diisi, section harga otomatis muncul */
   'price'       => '',
   'price_unit'  => '/ 位',
   'price_note'  => '含全部材料',

   'lede' => [
      '在巴厘岛，供品无处不在——清晨摆在门前，黄昏供于神龛，'
         . '以一种延续数百年而未曾中断的安静虔诚，织进日常生活的节奏里。'
         . '这些用椰叶折成、盛着鲜花、熏香与圣物的小小方盘，被称作 canang sari。'
         . '它们并非装饰，而是每日的一次感恩，是生者与神明之间的对话，'
         . '也是一个提醒：美与心意本就属于彼此。',

      '在巴厘岛主人的陪伴下，您将学习折制椰叶底座，'
         . '依颜色与寓意逐层铺放鲜花，从头到尾完成一份属于自己的供品。'
         . '无需任何基础——只需愿意慢下来，专注地看。'
         . '做好的供品归您带走，一小片带着花香的巴厘岛。',
   ],

   'inclusion'   => [
      'The Pala 团队成员全程指导',
      '全部材料由我们准备——椰叶、鲜花与熏香',
      '完成的供品可带回',
   ],

   'note'        => '本体验需提前预约。它是走近巴厘印度教文化的一扇温和的门，'
      . '我们以最大的敬意呈现它的传统。',

   'seo_title'   => '巴厘岛供品制作 Canang Sari | 帕拉乌布度假村 · 乌布文化体验',
   'seo_desc'    => '在帕拉乌布度假村亲手制作巴厘岛传统供品 canang sari：'
      . '折椰叶底座、依寓意铺放鲜花，完成属于自己的一份感恩。'
      . '1 小时以内，适合所有年龄，需提前预约。',
];

/* Tautan pemesanan khusus experience ini */
$exp_book = 'mailto:enquiry@thepalaubudresort.com'
   . '?subject=' . rawurlencode('预订咨询 · ' . $exp['name_cn'] . $exp['name_cn2'])
   . '&body='    . rawurlencode(
      "您好，我想预订{$exp['name_cn']}{$exp['name_cn2']}：\r\n\r\n"
         . "希望参加日期：\r\n希望时间：\r\n参加人数：\r\n联系电话：\r\n\r\n"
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
   <link rel="alternate" hreflang="en" href="https://thepalaubudresort.com/experiences/balinese-offering-making/">
   <link rel="alternate" hreflang="x-default" href="https://thepalaubudresort.com/experiences/balinese-offering-making/">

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

         <a class="pala-ed-cta" href="<?php echo $exp_book; ?>">预订供品制作</a>

      </div>
   </main>

</body>

</html>