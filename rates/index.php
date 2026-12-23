<?php
require $_SERVER['DOCUMENT_ROOT'] . '/cn/config.php';
$tpr_active = 'rates';

/* =========================================================
   rates/index.php — 房价页（中文版）
   源页面：https://thepala.id/rates/

   放置位置：  cn/rates/index.php   →   网址  /cn/rates/
   header.php 里"房价"菜单已经指向 tpr_url('rates')，
   $tpr_active = 'rates' 会让它高亮。

   和英文原页的差别（与其他中文页保持一致）：
   - WhatsApp 按钮 → 邮件 / 微信（WhatsApp 在中国大陆无法使用）
   - 地图区块、弹出式优惠卡 → 不保留
   - 原页中与猴林、Tegalalang、Pejeng 有关的重复模板文字 → 不保留
   - 页内不写死年份，价格改由下方数组维护，改价只需改这里

   ▼ 改价、开关优惠，只改这一段 ▼
   ========================================================= */

/* 活动场地费的"2026 年预订五折"优惠。
   true  = 显示 原价（划线）+ 优惠价
   false = 只显示原价
   2026 年结束后请改为 false，并删除 $promo_note。 */
$show_event_promo = true;
$promo_note = '活动场地费现享 5 折优惠（适用于 2026 年预订）。';

/* 别墅房价 —— 每晚，含税及服务费，单位 印尼盾 (IDR)
   url 为 null 的行不显示"查看别墅"链接 */
$villa_rates = [
    ['type' => '河畔别墅', 'name' => '卡图尔',               'latin' => 'Catur',     'rooms' => 1,  'price' => 4700000,  'url' => 'villas/catur',     'cta' => '查看别墅'],
    ['type' => '河畔别墅', 'name' => '塞拉雅',               'latin' => 'Seraya',    'rooms' => 2,  'price' => 9400000,  'url' => 'villas/seraya-a',   'cta' => '查看别墅'],
    ['type' => '河畔别墅', 'name' => '塞拉雅（单间）',        'latin' => 'Seraya',    'rooms' => 1,  'price' => 4700000,  'url' => null,                'cta' => ''],
    ['type' => '河畔别墅', 'name' => '巴图尔',               'latin' => 'Batur',     'rooms' => 2,  'price' => 9400000,  'url' => 'villas/batur',      'cta' => '查看别墅'],
    ['type' => '河畔别墅', 'name' => '巴图尔（单间）',        'latin' => 'Batur',     'rooms' => 1,  'price' => 4700000,  'url' => null,                'cta' => ''],
    ['type' => '尊享别墅', 'name' => '桑香',                 'latin' => 'Sanghyang', 'rooms' => 5,  'price' => 23500000, 'url' => 'villas/sanghyang',  'cta' => '查看别墅'],
    ['type' => '尊享别墅', 'name' => '阿贡',                 'latin' => 'Agung',     'rooms' => 5,  'price' => 23500000, 'url' => 'villas/agung',      'cta' => '查看别墅'],
    ['type' => '',         'name' => '整座度假村包场',        'latin' => 'Exclusive Resort Buy-out', 'rooms' => 15, 'price' => 70500000, 'url' => 'weddings', 'cta' => '了解详情'],
];

/* 活动场地费 —— 每场活动，含税及服务费，单位 IDR
   键：宾客人数档位。值：原价 => 优惠价（5 折）；没有该档位则为 null */
$venue_rates = [
    [
        'place' => '阿贡别墅', 'name' => '活动草坪', 'cap' => '最多 200 位宾客', 'url' => 'weddings/venues/main-agung',
        'tiers' => [[8750000, 4375000], [14000000, 7000000], [21000000, 10500000]],
    ],
    [
        'place' => '桑香别墅', 'name' => '屋顶露台', 'cap' => '最多 50 位宾客', 'url' => 'weddings/venues/rooftop-deck',
        'tiers' => [[5250000, 2625000], null, null],
    ],
    [
        'place' => 'HURA 餐厅', 'name' => '', 'cap' => '最多 100 位宾客', 'url' => 'weddings/venues/hura-restaurant',
        'tiers' => [[8750000, 4375000], [14000000, 7000000], null],
    ],
    [
        'place' => '森林河畔', 'name' => '河畔草坪', 'cap' => '最多 50 位宾客', 'url' => 'weddings/venues/riverside',
        'tiers' => [[14700000, 7350000], null, null],
    ],
];
$tier_labels = ['1–50 位宾客', '51–100 位宾客', '101–200 位宾客'];

/* 班扎（Banjar）村社费 —— 所有活动均需缴纳 */
$banjar_fees = [
    ['up to' => '最多 50 位宾客',  'price' => 5500000],
    ['up to' => '最多 100 位宾客', 'price' => 7500000],
    ['up to' => '最多 150 位宾客', 'price' => 8500000],
];

$included = [
    '确认入住宾客每日早餐',
    '全庄 Starlink 卫星 Wi-Fi',
    '免费停车',
    '每日客房清洁及夜床服务',
    '专属管家服务与安保',
];

$good_to_know = [
    '活动现场使用扩音设备的宵禁时间为晚上 11:00',
    '欢迎自带外部餐饮供应商',
    '阿贡别墅与桑香别墅可应要求提供别墅内烹饪',
    '车辆服务享优惠价',
    '别墅最低入住要求视最终宾客人数而定',
    '欢迎举办活动前后的小型聚会',
];

/* ---- 小工具 ---- */
function rt_idr(int $n): string { return number_format($n, 0, '.', ','); }

$rt_book = 'mailto:enquiry@thepalaubudresort.com'
  . '?subject=' . rawurlencode('房价咨询 · 帕拉乌布度假村')
  . '&body='    . rawurlencode(
        "您好，我想咨询别墅房价与活动场地费用：\r\n\r\n"
      . "入住日期：\r\n退房日期：\r\n入住人数：\r\n意向别墅：\r\n"
      . "是否举办活动（活动类型 / 人数）：\r\n微信号 / 电话：\r\n\r\n其他需求：\r\n"
    );
?>
<!doctype html>
<html lang="zh-CN">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>房价 | 帕拉乌布度假村 · 巴厘岛乌布私人泳池别墅与活动场地</title>
  <meta name="description" content="帕拉乌布度假村官方房价：卡图尔、塞拉雅、巴图尔、桑香、阿贡别墅每晚价格，整座度假村包场价格，以及活动场地费与班扎村社费。价格以印尼盾（IDR）计，含税及服务费。">

  <link rel="stylesheet" href="<?php echo tpr_asset('css/style.css'); ?>">

  <style>
  /* ===== 房价页（作用域 .pala-rt） ===== */
  .pala-rt, .pala-rt * { box-sizing: border-box; }
  .pala-rt {
    --rt-green: #043323;
    --rt-cream: #f1eee4;
    --rt-paper: #f8f6ef;
    --rt-gold:  #b08d4f;
    --rt-ink:   #2c241f;
    --rt-line:  rgba(4,51,35,.16);
    font-family: var(--tpr-sans);
    color: var(--rt-ink);
    background: var(--rt-cream);
  }
  .pala-rt__wrap { width: min(1100px, calc(100% - 80px)); margin: 0 auto; }

  /* ---- 页首 ---- */
  .pala-rt-hero { padding: 84px 0 56px; text-align: center; }
  .pala-rt-eyebrow {
    font-family: var(--tpr-serif); font-size: 15px; letter-spacing: 3px;
    text-transform: uppercase; color: var(--rt-gold); margin: 0 0 14px;
  }
  .pala-rt-title {
    font-family: var(--tpr-serif); font-weight: 400; color: var(--rt-green);
    font-size: clamp(36px, 5vw, 58px); line-height: 1.15; margin: 0 0 18px;
  }
  .pala-rt-lead { font-size: 16px; line-height: 1.9; margin: 0 auto; max-width: 640px; opacity: .85; }
  .pala-rt-rule { width: 56px; height: 1px; background: var(--rt-gold); margin: 28px auto 0; }
  .pala-rt-promo {
    display: inline-block; margin-top: 26px; padding: 9px 22px; border-radius: 999px;
    border: 1px solid var(--rt-gold); color: var(--rt-green); font-size: 14px; letter-spacing: .5px;
  }

  /* ---- 区块 ---- */
  .pala-rt-sec { padding: 28px 0 56px; }
  .pala-rt-sec--alt { background: var(--rt-paper); padding-top: 56px; }
  .pala-rt-head {
    display: flex; justify-content: space-between; align-items: flex-end;
    gap: 16px 32px; flex-wrap: wrap;
    padding-bottom: 18px; border-bottom: 1px solid var(--rt-green); margin-bottom: 6px;
  }
  .pala-rt-h2 { font-weight: 400; font-family: var(--tpr-serif); font-weight: 400; font-size: clamp(26px, 3vw, 36px); color: var(--rt-green); margin: 0; }
  .pala-rt-sub { font-size: 14px; letter-spacing: .5px; opacity: .7; margin: 6px 0 0; }
  .pala-rt-link {
    font-family: var(--tpr-serif); font-size: 16px; color: var(--rt-green);
    text-decoration: none; border-bottom: 1px solid var(--rt-gold); padding-bottom: 2px; white-space: nowrap;
  }
  .pala-rt-link:hover { color: var(--rt-gold); }
  .pala-rt-note { font-size: 13px; opacity: .65; margin: 16px 0 0; }

  /* ---- 别墅价格行 ---- */
  .pala-rt-rows { list-style: none; margin: 0; padding: 0; }
  .pala-rt-row {
    display: grid; grid-template-columns: 1fr 120px 220px 130px;
    align-items: center; gap: 12px 24px; padding: 22px 0;
    border-bottom: 1px solid var(--rt-line);
  }
  .pala-rt-row__type { display: block; font-size: 13px; letter-spacing: 1px; color: var(--rt-gold); margin-bottom: 4px; }
  .pala-rt-row__name { 
    font-weight: 400;
    font-family: var(--tpr-serif); font-size: 24px; color: var(--rt-green); margin: 0; line-height: 1.25; }
  .pala-rt-row__name small { font-family: var(--tpr-sans); font-size: 13px; opacity: .6; margin-left: 8px; letter-spacing: .5px; }
  .pala-rt-row__rooms { font-size: 15px; opacity: .8; }
  .pala-rt-price { text-align: right; font-family: var(--tpr-serif); font-size: 26px; color: var(--rt-green); white-space: nowrap; }
  .pala-rt-price i { font-style: normal; font-family: var(--tpr-sans); font-size: 12px; letter-spacing: 1px; opacity: .6; margin-right: 6px; }
  .pala-rt-row__go { text-align: right; }
  .pala-rt-row--feature { background: var(--rt-green); color: var(--rt-cream); padding-left: 24px; padding-right: 24px; margin-top: 14px; border-bottom: 0; }
  .pala-rt-row--feature .pala-rt-row__name, .pala-rt-row--feature .pala-rt-price { color: var(--rt-cream); }
  .pala-rt-row--feature .pala-rt-row__name small { opacity: .7; }
  .pala-rt-row--feature .pala-rt-link { color: var(--rt-cream); }
  .pala-rt-row--feature .pala-rt-link:hover { color: #d9bf8a; }

  /* ---- 活动场地费表 ---- */
  .pala-rt-table { width: 100%; border-collapse: collapse; margin-top: 4px; }
  .pala-rt-table th {
    text-align: left; font-weight: 400; font-size: 13px; letter-spacing: 1px; color: var(--rt-gold);
    padding: 18px 12px 12px 0; border-bottom: 1px solid var(--rt-line);
  }
  .pala-rt-table td { padding: 22px 12px 22px 0; border-bottom: 1px solid var(--rt-line); vertical-align: top; font-size: 16px; }
  .pala-rt-table th:nth-child(n+2), .pala-rt-table td:nth-child(n+2) { text-align: right; }
  .pala-rt-table th:last-child, .pala-rt-table td:last-child { padding-right: 0; }
  .pala-rt-venue { font-weight: 400; font-family: var(--tpr-serif); font-size: 22px; color: var(--rt-green); line-height: 1.3; }
  .pala-rt-venue small { display: block; font-family: var(--tpr-sans); font-size: 13px; opacity: .65; margin-top: 4px; }
  .pala-rt-was { display: block; text-decoration: line-through; opacity: .5; font-size: 14px; }
  .pala-rt-now { display: block; font-family: var(--tpr-serif); font-size: 21px; color: var(--rt-green); }
  .pala-rt-na  { opacity: .35; }
  .pala-rt-table td.pala-rt-go { white-space: nowrap; }

  /* ---- 班扎费 ---- */
  .pala-rt-banjar { display: grid; grid-template-columns: 1fr 1.3fr; gap: 40px; align-items: start; padding-top: 28px; }
  .pala-rt-banjar p { font-size: 15px; line-height: 1.9; margin: 0; opacity: .85; }
  .pala-rt-fees { list-style: none; margin: 0; padding: 0; }
  .pala-rt-fees li { display: flex; justify-content: space-between; gap: 16px; padding: 14px 0; border-bottom: 1px solid var(--rt-line); font-size: 16px; }
  .pala-rt-fees li:first-child { border-top: 1px solid var(--rt-line); }
  .pala-rt-fees b { font-family: var(--tpr-serif); font-weight: 400; font-size: 20px; color: var(--rt-green); }

  /* ---- 含 / 须知 ---- */
  .pala-rt-two { display: grid; grid-template-columns: 1fr 1fr; gap: 56px; }
  .pala-rt-two h3 { font-family: var(--tpr-serif); font-weight: 400; font-size: 28px; color: var(--rt-green); margin: 0 0 18px; }
  .pala-rt-list { list-style: none; margin: 0; padding: 0; }
  .pala-rt-list li { position: relative; padding: 11px 0 11px 26px; border-bottom: 1px solid var(--rt-line); font-size: 15.5px; line-height: 1.7; }
  .pala-rt-list li::before {
    content: ""; position: absolute; left: 2px; top: 20px; width: 9px; height: 5px;
    border-left: 1.5px solid var(--rt-gold); border-bottom: 1.5px solid var(--rt-gold); transform: rotate(-45deg);
  }

  /* ---- 结尾 ---- */
  .pala-rt-cta { background: var(--rt-green); color: var(--rt-cream); text-align: center; padding: 76px 0 80px; }
  .pala-rt-cta h2 { font-family: var(--tpr-serif); font-weight: 400; font-size: clamp(28px, 4vw, 42px); margin: 0 0 14px; }
  .pala-rt-cta p { max-width: 560px; margin: 0 auto; line-height: 1.9; font-size: 15.5px; opacity: .85; }
  .pala-rt-cta__act { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; margin-top: 32px; }
  .pala-rt-btn {
    display: inline-block; padding: 13px 34px; border-radius: 999px;
    font-family: var(--tpr-serif); font-size: 16px; letter-spacing: 1.5px; text-decoration: none;
    border: 1px solid var(--rt-cream); transition: background .25s, color .25s;
  }
  .pala-rt-btn--solid { background: var(--rt-cream); color: var(--rt-green); }
  .pala-rt-btn--solid:hover { background: transparent; color: var(--rt-cream); }
  .pala-rt-btn--ghost { background: transparent; color: var(--rt-cream); }
  .pala-rt-btn--ghost:hover { background: var(--rt-cream); color: var(--rt-green); }
  .pala-rt-cta__sub { margin-top: 22px; font-size: 14px; opacity: .7; }
  .pala-rt-cta__sub a { color: inherit; }

  .pala-rt__wrap {
    max-width: 900px; 
  }

  /* ---- 平板 / 手机 ---- */
  @media (max-width: 900px) {
    .pala-rt__wrap {  width: calc(100% - 48px);  }
    .pala-rt-hero { padding: 56px 0 40px; }
    .pala-rt-row { grid-template-columns: 1fr auto; padding: 20px 0; }
    .pala-rt-row__rooms { grid-column: 1; grid-row: 2; }
    .pala-rt-price { grid-column: 2; grid-row: 1 / span 2; align-self: center; font-size: 22px; }
    .pala-rt-row__go { grid-column: 1 / -1; text-align: left; }
    .pala-rt-row--feature { padding-left: 18px; padding-right: 18px; }
    .pala-rt-banjar, .pala-rt-two { grid-template-columns: 1fr; gap: 32px; }

    /* 场地费表在手机上改为卡片 */
    .pala-rt-table thead { position: absolute; left: -9999px; }
    .pala-rt-table, .pala-rt-table tbody, .pala-rt-table tr, .pala-rt-table td { display: block; width: 100%; }
    .pala-rt-table tr { padding: 22px 0; border-bottom: 1px solid var(--rt-line); }
    .pala-rt-table td { border: 0; padding: 6px 0; text-align: left !important; }
    .pala-rt-table td[data-label]:not(.pala-rt-na)::before {
      content: attr(data-label); display: block; font-size: 12px; letter-spacing: 1px; color: var(--rt-gold); margin-bottom: 2px;
    }
    .pala-rt-table td.pala-rt-na { display: none; }
    .pala-rt-table td.pala-rt-go { padding-top: 12px; }
  }
  </style>
</head>

<body>

  <?php require TPR_ROOT . '/header.php'; ?>

  <main class="pala-rt">

    <!-- ==================== 1. 页首 ==================== -->
    <section class="pala-rt-hero">
      <div class="pala-rt__wrap">
        <p class="pala-rt-eyebrow eyebrow">Main Rates</p>
        <h1 class="pala-rt-title">官方房价</h1>
        <p class="pala-rt-lead">
          别墅住宿与活动场地价格一览。所有价格均以印尼盾（IDR）计价，已含税及服务费。
        </p>
        <div class="pala-rt-rule"></div>
        <?php if ($show_event_promo): ?>
          <p class="pala-rt-promo"><?php echo $promo_note; ?></p>
        <?php endif; ?>
      </div>
    </section>


    <!-- ==================== 2. 别墅住宿 ==================== -->
    <section class="pala-rt-sec" aria-labelledby="rt-villas">
      <div class="pala-rt__wrap">

        <div class="pala-rt-head">
          <div>
            <h2 class="pala-rt-h2" id="rt-villas">别墅住宿</h2>
            <p class="pala-rt-sub">每晚价格 · 印尼盾 · 共 15 间客房 · 整座庄园</p>
          </div>
          <a class="pala-rt-link" href="<?php echo tpr_url('the-resort'); ?>">了解度假村 →</a>
        </div>

        <ul class="pala-rt-rows">
          <?php foreach ($villa_rates as $v):
                $is_buyout = ($v['type'] === ''); ?>
            <li class="pala-rt-row<?php echo $is_buyout ? ' pala-rt-row--feature' : ''; ?>">
              <div>
                <?php if (!$is_buyout): ?>
                  <span class="pala-rt-row__type"><?php echo $v['type']; ?></span>
                  <h3 class="pala-rt-row__name"><?php echo $v['name']; ?> <small><?php echo $v['latin']; ?></small></h3>
                <?php else: ?>
                  <h3 class="pala-rt-row__name"><?php echo $v['name']; ?> <small>Exclusive Buy-out</small></h3>
                <?php endif; ?>
              </div>
              <div class="pala-rt-row__rooms"><?php echo (int) $v['rooms']; ?> 间客房</div>
              <div class="pala-rt-price"><i>IDR</i><?php echo rt_idr($v['price']); ?><span style="font-size:13px;opacity:.6;font-family:var(--tpr-sans)"> / 晚</span></div>
              <div class="pala-rt-row__go">
                <?php if ($v['url']): ?>
                  <a class="pala-rt-link" href="<?php echo tpr_url($v['url']); ?>"><?php echo $v['cta']; ?> →</a>
                <?php endif; ?>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>

        <p class="pala-rt-note">* 适用条款与条件。如需了解特别优惠与活动，欢迎联系我们。</p>
      </div>
    </section>


    <!-- ==================== 3. 活动场地费 ==================== -->
    <section class="pala-rt-sec pala-rt-sec--alt" aria-labelledby="rt-venues">
      <div class="pala-rt__wrap">

        <div class="pala-rt-head">
          <div>
            <h2 class="pala-rt-h2" id="rt-venues">活动场地费</h2>
            <p class="pala-rt-sub">每场活动 · 印尼盾 · 4 处场地 · 整座庄园</p>
          </div>
          <a class="pala-rt-link" href="<?php echo tpr_url('wedding-events'); ?>">查看婚礼与活动 →</a>
        </div>

        <table class="pala-rt-table">
          <thead>
            <tr>
              <th scope="col">场地</th>
              <?php foreach ($tier_labels as $label): ?>
                <th scope="col"><?php echo $label; ?></th>
              <?php endforeach; ?>
              <th scope="col"><span class="sr-only" style="position:absolute;left:-9999px">详情</span></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($venue_rates as $r): ?>
              <tr>
                <td>
                  <div class="pala-rt-venue">
                    <?php echo $r['place']; ?><?php echo $r['name'] !== '' ? ' · ' . $r['name'] : ''; ?>
                    <small><?php echo $r['cap']; ?></small>
                  </div>
                </td>
                <?php foreach ($r['tiers'] as $i => $t): ?>
                  <?php if ($t === null): ?>
                    <td class="pala-rt-na" aria-label="不适用">—</td>
                  <?php else: ?>
                    <td data-label="<?php echo $tier_labels[$i]; ?>">
                      <?php if ($show_event_promo): ?>
                        <span class="pala-rt-was">IDR <?php echo rt_idr($t[0]); ?></span>
                        <span class="pala-rt-now">IDR <?php echo rt_idr($t[1]); ?></span>
                      <?php else: ?>
                        <span class="pala-rt-now">IDR <?php echo rt_idr($t[0]); ?></span>
                      <?php endif; ?>
                    </td>
                  <?php endif; ?>
                <?php endforeach; ?>
                <td class="pala-rt-go">
                  <a class="pala-rt-link" href="<?php echo tpr_url($r['url']); ?>">查看场地 →</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <p class="pala-rt-note">* 适用条款与条件。</p>

        <!-- ---- 班扎村社费 ---- -->
        <div class="pala-rt-banjar">
          <div>
            <h3 class="pala-rt-h2" style="font-size:28px;margin-bottom:14px">班扎（Banjar）村社费</h3>
            <p>
              所有活动均需向当地巴厘村社（Banjar）缴纳一笔捐助费，用于支持社区事务。费用按宾客人数分档如下。
            </p>
          </div>
          <ul class="pala-rt-fees">
            <?php foreach ($banjar_fees as $f): ?>
              <li><span><?php echo $f['up to']; ?></span><b>IDR <?php echo rt_idr($f['price']); ?></b></li>
            <?php endforeach; ?>
          </ul>
        </div>

      </div>
    </section>


    <!-- ==================== 4. 包含项目 / 温馨提示 ==================== -->
    <section class="pala-rt-sec" aria-label="包含项目与温馨提示" style="padding-top:64px">
      <div class="pala-rt__wrap">
        <div class="pala-rt-two">
          <div>
            <h3>房价包含</h3>
            <ul class="pala-rt-list">
              <?php foreach ($included as $item): ?>
                <li><?php echo $item; ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <div>
            <h3>温馨提示</h3>
            <ul class="pala-rt-list">
              <?php foreach ($good_to_know as $item): ?>
                <li><?php echo $item; ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
    </section>


    <!-- ==================== 5. 咨询 ==================== -->
    <section class="pala-rt-cta">
      <div class="pala-rt__wrap">
        <h2>准备好规划您的旅程或活动了吗？</h2>
        <p>我们的团队乐意为您解答任何问题。直接预订，我们可以从第一次沟通起就为您量身安排行程。</p>
        <div class="pala-rt-cta__act">
          <a class="pala-rt-btn pala-rt-btn--solid" href="<?php echo $rt_book; ?>">邮件咨询</a>
          <a class="pala-rt-btn pala-rt-btn--ghost" href="<?php echo tpr_url('contact'); ?>">联系我们</a>
        </div>
        <p class="pala-rt-cta__sub">
          微信号：Pala Ubud · 电话 <a href="tel:+628113888565">+62 811-3888-565</a>
        </p>
      </div>
    </section>

  </main>

  <?php require TPR_ROOT . '/footer.php'; ?>

  <script src="<?php echo tpr_asset('js/script.js'); ?>"></script>
</body>
</html>