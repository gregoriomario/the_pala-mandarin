<?php
require $_SERVER['DOCUMENT_ROOT'] . '/cn/config.php';

$exp = [
   'slug'        => 'sound-healing',
   'name_cn'     => '声音',
   'name_cn2'    => '疗愈',
   'name_latin'  => 'Sound Healing',
   'tagline'     => '以此刻的样子前来，以本来的样子离开',

   'duration'    => '约 60 至 90 分钟',
   'suitable'    => '个人、情侣与小型团体 · 无需任何经验',

   /* PERLU DIISI — begitu diisi, section harga otomatis muncul */
   'price'       => '',
   'price_unit'  => '/ 场',
   'price_note'  => '可安排私人专场',

   'lede' => [
      '有一种疲惫，睡眠无法修复——那是截止日期、无数决定，'
         . '以及一种始终全速运转的生活所累积下来的重量。'
         . '乌布长久以来被视为可以卸下这份重量的地方，'
         . '而声音疗愈，是这里最古老的方法之一。',

      '在一场完整的疗程里，颂钵、锣与传统乐器的振动会以静止本身无法抵达的方式穿过身体——'
         . '松开那些握得太紧的部分，让不断要求自己「有用」的头脑安静下来，'
         . '几乎不费力气地，把您带回某种近似「自己」的状态。'
         . '在这里，您无需做任何事，只需接受。',

      '无论您独自前来、与伴侣同行，还是与三两好友一同重启，'
         . '每一场都会围绕您来安排——乐器的选择、节奏的快慢、静默的留白。'
         . '空间可以敞开面向丛林的空气，也可以安放在室内的墙垣之间；'
         . '无论哪一种，都完整地承接您。',
   ],

   'inclusion'   => [
      '开场的落地与呼吸引导',
      '以颂钵及疗愈乐器带领的完整声音疗愈',
      '深度放松与正念冥想',
   ],

   'note'        => '声音疗愈是一段非常个人的体验，无需任何基础或练习，只需愿意到场。'
      . '每一场都可依您的需要调整：深度休息、情绪的释放、能量的重新平衡，'
      . '或只是难得的一小时不被打扰的安静。静修私人专场可另行预约。',

   'seo_title'   => '声音疗愈（颂钵）| 帕拉乌布度假村 · 巴厘岛乌布身心体验',
   'seo_desc'    => '在帕拉乌布度假村体验颂钵与锣的声音疗愈：从呼吸引导开始，'
      . '进入深度放松与正念冥想。约 60 至 90 分钟，可安排个人、情侣或小型团体专场。',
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
   <link rel="alternate" hreflang="en" href="https://thepalaubudresort.com/experiences/sound-healing/">
   <link rel="alternate" hreflang="x-default" href="https://thepalaubudresort.com/experiences/sound-healing/">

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

         <a class="pala-ed-cta" href="<?php echo $exp_book; ?>">预订声音疗愈</a>

      </div>
   </main>

</body>

</html>