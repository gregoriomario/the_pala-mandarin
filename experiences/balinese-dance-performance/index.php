<?php
require $_SERVER['DOCUMENT_ROOT'] . '/cn/config.php';

$exp = [
   'slug'        => 'balinese-dance-performance',
   'name_cn'     => '巴厘岛',
   'name_cn2'    => '传统舞蹈演出',
   'name_latin'  => 'Balinese Dance Performance',
   'tagline'     => '走进巴厘岛最古老的语言——为您而演，也与您同舞',

   'duration'    => '视节目而定 · 详情请咨询您的管家团队',
   'suitable'    => '适合所有年龄 · 家庭、情侣、静修团体与企业活动',

   /* PERLU DIISI — begitu diisi, section harga otomatis muncul */
   'price'       => '',
   'price_unit'  => '/ 场',
   'price_note'  => '可依人数与场合调整',

   'lede' => [
      '在巴厘岛，舞蹈不是娱乐，而是一种语言。手腕的每一次弯折、眼神的每一次闪动、'
         . '脚步的每一次丈量，都承载着数百年的含义，取自印度史诗、宫廷礼制，'
         . '以及早于文字记载的庙宇仪式。巴厘岛舞蹈已被联合国教科文组织列入'
         . '人类非物质文化遗产——它是一门仍在生长的传统，是以身体表达的虔敬。',

      '在 The Pala，我们把这一传统直接带到您面前。我们与本地的专业舞者及舞蹈老师合作，'
         . '在庄园的私密空间里安排一场为您的团队量身设计的演出。'
         . '演出之后还有一段互动时间，邀请您亲自试着做一做那些动作——'
         . '哪怕只有片刻，也能感受到说出这门古老语言需要什么。',
   ],

   'inclusion'   => [
      '专业巴厘岛舞者的私人演出',
      '互动环节——亲自体验舞蹈动作',
      '各舞种文化背景的讲解',
   ],

   'note'        => '本体验需提前预约，仅面向 The Pala 的入住客人，'
      . '并可依人数、兴趣与场合调整——从两人的私密夜晚，到完整的静修节目。'
      . '欢迎与您的管家团队联系，一同规划。',

   'seo_title'   => '巴厘岛传统舞蹈演出（雷贡·巴隆·凯恰克）| 帕拉乌布度假村',
   'seo_desc'    => '在帕拉乌布度假村的私密空间欣赏巴厘岛传统舞蹈：'
      . '雷贡、巴隆、凯恰克与潘德，由本地专业舞者演出，'
      . '并设互动环节可亲自体验舞蹈动作。需提前预约。',
];

/* ---------------------------------------------------------
   Section 舞蹈形式 — daftar dua kolom.
   Struktur ini bisa dipakai ulang di halaman lain: cukup ganti
   isinya, markup dan CSS-nya sama.
   --------------------------------------------------------- */
$dance_intro = '每一种舞蹈都有自己的故事与气质。我们的管家团队会协助您为团队挑选合适的形式。';

$dances = [
   [
      'name_cn'    => '雷贡舞',
      'name_latin' => 'Legong',
      'desc'       => '诞生于巴厘岛的宫廷之中，雷贡舞以繁复的手势、精准的眼神与克制的优雅著称。'
         . '传统上由身着金线华服的年轻女子演出，讲述爱情、神话与虔诚的故事，'
         . '被公认为巴厘岛最美的舞蹈形式。',
   ],
   [
      'name_cn'    => '巴隆舞',
      'name_latin' => 'Barong',
      'desc'       => '巴隆舞演绎善与恶永恒的角力——狮形的 Barong 象征光明与守护，'
         . '与之相对的 Rangda 则代表黑暗与混乱。这场对决从不以胜利收场，而是止于平衡——'
         . '这正是巴厘岛人所理解的：和谐，而非征服，才是最高的理想。',
   ],
   [
      'name_cn'    => '凯恰克舞',
      'name_latin' => 'Kecak',
      'desc'       => '凯恰克舞源自古老的祭祀仪式，后来发展为取材《罗摩衍那》的大型群舞。'
         . '它最特别之处在于完全不用乐器——所有音乐都由人声完成，'
         . '数十名男子以层层交错的节奏吟诵。原始、共鸣，令人难忘。',
   ],
   [
      'name_cn'    => '潘德舞',
      'name_latin' => 'Pendet',
      'desc'       => '巴厘岛最古老的迎宾舞之一，最初在庙宇庭院中作为献花之礼演出。'
         . '舞姿优雅而庄重，舞者手捧花瓣，将花轻轻扬向空中——'
         . '为这片空间与其中的每一个人送上祝福。对静修与聚会而言，是格外有意义的选择。',
   ],
];

/* Tautan pemesanan khusus experience ini */
$exp_book = 'mailto:enquiry@thepalaubudresort.com'
   . '?subject=' . rawurlencode('预订咨询 · ' . $exp['name_cn'] . $exp['name_cn2'])
   . '&body='    . rawurlencode(
      "您好，我想预订{$exp['name_cn']}{$exp['name_cn2']}：\r\n\r\n"
         . "希望日期：\r\n参加人数：\r\n希望的舞蹈形式：\r\n场合（如生日、纪念日、静修）：\r\n联系电话：\r\n\r\n"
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
   <link rel="alternate" hreflang="en" href="https://thepalaubudresort.com/experiences/balinese-dance-performance/">
   <link rel="alternate" hreflang="x-default" href="https://thepalaubudresort.com/experiences/balinese-dance-performance/">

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

         <!-- ============ 2. 舞蹈形式 — section khusus halaman ini ============ -->
         <?php if (!empty($dances)): ?>
            <section class="pala-ed-block">
               <h2 class="pala-ed-block__title">舞蹈形式</h2>

               <?php if (!empty($dance_intro)): ?>
                  <p class="pala-ed-dance__intro"><?php echo $dance_intro; ?></p>
               <?php endif; ?>

               <dl class="pala-ed-dance">
                  <?php foreach ($dances as $d): ?>
                     <div class="pala-ed-dance__row">
                        <dt class="pala-ed-dance__name">
                           <?php echo $d['name_cn']; ?>
                           <span><?php echo $d['name_latin']; ?></span>
                        </dt>
                        <dd class="pala-ed-dance__desc"><?php echo $d['desc']; ?></dd>
                     </div>
                  <?php endforeach; ?>
               </dl>
            </section>
         <?php endif; ?>

         <!-- ==================== 3. 体验时长 ==================== -->
         <section class="pala-ed-block">
            <h2 class="pala-ed-block__title">体验时长</h2>
            <p class="pala-ed-block__body"><?php echo $exp['duration']; ?></p>
         </section>

         <!-- ==================== 4. 体验包含 ==================== -->
         <section class="pala-ed-block">
            <h2 class="pala-ed-block__title">体验包含</h2>
            <ul class="pala-ed-list">
               <?php foreach ($exp['inclusion'] as $item): ?>
                  <li><?php echo $item; ?></li>
               <?php endforeach; ?>
            </ul>
         </section>

         <!-- ==================== 5. 适合人群 ==================== -->
         <section class="pala-ed-block">
            <h2 class="pala-ed-block__title">适合人群</h2>
            <p class="pala-ed-block__body"><?php echo $exp['suitable']; ?></p>
         </section>

         <!-- ========== 6. 体验费用 — hanya kalau harga sudah diisi ========== -->
         <?php if (!empty($exp['price'])): ?>
            <section class="pala-ed-block">
               <h2 class="pala-ed-block__title">体验费用</h2>
               <p class="pala-ed-price">
                  <b><?php echo $exp['price']; ?></b> <?php echo $exp['price_unit']; ?>
               </p>
               <p class="pala-ed-price-note"><?php echo $exp['price_note']; ?></p>
            </section>
         <?php endif; ?>

         <!-- ==================== 7. CATATAN & CTA ==================== -->
         <aside class="pala-ed-note"><?php echo $exp['note']; ?></aside>

         <a class="pala-ed-cta" href="<?php echo $exp_book; ?>">预订舞蹈演出</a>

      </div>
   </main>

</body>

</html>