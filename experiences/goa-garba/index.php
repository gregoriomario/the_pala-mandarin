<?php
require $_SERVER['DOCUMENT_ROOT'] . '/cn/config.php';

$exp = [
   'slug'        => 'goa-garba',
   'name_cn'     => 'Goa Garba',
   'name_cn2'    => '洞窟净化体验',
   'name_latin'  => 'Goa Garba Experience',
   'tagline'     => '古老的世界，仍在此处呼吸',

   'duration'    => '约半日 · 建议上午出发',
   'suitable'    => '适合所有年龄 · 家庭、情侣与静修团体 · 最少 2 位',

   /* PERLU DIISI — begitu diisi, section harga otomatis muncul */
   'price'       => '',
   'price_unit'  => '/ 位',
   'price_note'  => '含向导、纱笼与返程茶点',

   'lede' => [
      '从您的别墅步行不远，丛林向两侧退开，露出巴厘岛最安静的秘密之一。'
         . 'Goa Garba 意为「子宫之洞」，十二世纪由 Pejeng 王朝的祭司'
         . '开凿于圣河 Pakerisan 上方的崖壁之中，作为冥想与净化之地。'
         . '很少有旅人找到这里。而这个清晨，它属于您。',

      '沿着覆满青苔的石阶走下峡谷，空气随之改变，现代世界渐渐远去。'
         . '向导会讲述这些石头里藏着的故事，随后由庄园的祭司带领您完成一场温和的 Melukat——'
         . '取用此地天然圣泉的巴厘岛传统净水仪式。Garba 意为子宫：'
         . '一个向内走的地方，放下已不再需要的，回到自己。'
         . '若您愿意继续，小径可以一直通往河边——一段安静的可选延伸，视季节开放。',
   ],

   'inclusion'   => [
      '从 The Pala 出发前往 Goa Garba 的向导步行',
      '遗址历史与文化意涵的讲解',
      '由庄园祭司带领的温和 Melukat 净水仪式',
      '提供传统纱笼与腰带',
      '河畔延伸步道（可选，视季节与现场条件而定）',
      '返程后的茶点',
   ],

   'note'        => 'Melukat 以身心体验的方式呈现，轻松参与即可，不涉及任何宗教义务。'
      . '静修团体及包场客人可预约私人专场。',

   'seo_title'   => 'Goa Garba 洞窟与 Melukat 净化体验 | 帕拉乌布度假村 · 乌布',
   'seo_desc'    => '从帕拉乌布度假村步行前往十二世纪的 Goa Garba 洞窟，'
      . '在圣河 Pakerisan 上方的崖壁下，由祭司带领体验巴厘岛传统 Melukat 净水仪式。'
      . '约半日，建议上午出发，最少 2 位。',
];

/* Tautan pemesanan khusus experience ini */
$exp_book = 'mailto:enquiry@thepalaubudresort.com'
   . '?subject=' . rawurlencode('预订咨询 · ' . $exp['name_cn'] . ' ' . $exp['name_cn2'])
   . '&body='    . rawurlencode(
      "您好，我想预订 {$exp['name_cn']} {$exp['name_cn2']}：\r\n\r\n"
         . "希望出发日期：\r\n参加人数：\r\n是否需要河畔延伸步道：\r\n联系电话：\r\n\r\n"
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
   <link rel="alternate" hreflang="en" href="https://thepalaubudresort.com/experiences/goa-garba/">
   <link rel="alternate" hreflang="x-default" href="https://thepalaubudresort.com/experiences/goa-garba/">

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

         <a class="pala-ed-cta" href="<?php echo $exp_book; ?>">预订 Goa Garba 体验</a>

      </div>
   </main>

</body>

</html>