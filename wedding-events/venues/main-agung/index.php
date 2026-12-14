<?php
require $_SERVER['DOCUMENT_ROOT'] . '/cn/config.php';


$venue = [
   'slug'        => 'main-agung',
   'url_en'      => 'https://thepalaubudresort.com/the-resort/detail-venue-main-agung/',

   'place_cn'    => '阿贡别墅',
   'place_latin' => 'Villa Agung',
   'name_cn'     => '主草坪',
   'name_latin'  => 'Main Lawn',
   'tagline'     => '为最重要的时刻而建',

   'capacity'    => 200,
   'area'        => 360,
   'dimension'   => '20 × 18',

      /* Dipakai section spesifikasi — urutannya mengikuti versi Inggris */
   'figures' => [
      ['label' => '容纳人数', 'value' => '200',     'unit' => '位宾客'],
      ['label' => '面积',     'value' => '360',     'unit' => 'm²'],
      ['label' => '尺寸',     'value' => '20 × 18', 'unit' => '米'],
   ],

   'ideal_for'   => ['婚礼', '晚宴', '企业峰会', '庆典'],

   'hero'        => 'assets/wedding-events/images/hero-wedding-events.png',
   'hero_alt'    => '阿贡别墅主草坪的婚礼布置与泳池夜景',

   'lede' => [
      '庄园中最开阔的场地。',
      '面朝森林的开放草坪，配备一体式帐篷、专业厨房与独立服务通道——'
         . '为婚礼与大型庆典而建，无需任何妥协。',
   ],

   'features' => [
      [
         'title' => '独立后场<br>全程通达',
         'desc'  => '专属服务区域与主活动空间彼此分开，车辆可直达门口——'
            . '供应商、花艺师与餐饮团队得以全程卸货、布置、运作，'
            . '而不会与您的宾客有任何交集。幕后发生的一切，就留在幕后。',
      ],
      [
         'title' => '为演出而建',
         'desc'  => '专门配置的电力供应与音响系统，'
            . '可支撑从私密仪式到大型宴会与现场演出的一切需求——稳定、隐形，且完全灵活。',
      ],
      [
         'title' => '室内<br>同样开阔',
         'desc'  => '草坪之外，一层通向庄园中最开阔的室内空间之一。仅迎宾厅便有 209 m²，'
            . '室内并非仅仅作为辅助——它本身就是一处独立的场地，'
            . '让每位宾客都有余裕走动、聚拢、呼吸。这样的空间，在私人场所中并不多见。',
      ],
      [
         'title' => '每一位宾客<br>每一种场合',
         'desc'  => '从三代同行的家庭假期到高层静修，从婚礼周末到低调的企业峰会——'
            . '阿贡都能从容承接。它的尺度、布局与私密性，'
            . '让它既能容纳孩子在泳池边的笑声，也能容纳一场不宜外传的会议。',
      ],
   ],

   'gallery_dir' => 'assets/wedding-events/images/gallery/agung',
   'gallery' => [
      ['file' => '1.png', 'alt' => '草坪上的婚礼仪式布置'],
      ['file' => '2.jpeg', 'alt' => '通向别墅入口的花道'],
      ['file' => '3.png', 'alt' => '泳池与草坪'],
      ['file' => '4.webp', 'alt' => '夜间灯光下的草坪'],
      ['file' => '5.png', 'alt' => '宴会长桌布置'],
      ['file' => '6.png', 'alt' => '宴会长桌布置'],
      ['file' => '7.png', 'alt' => '宴会长桌布置'],
      ['file' => '8.png', 'alt' => '宴会长桌布置'],
      ['file' => '9.png', 'alt' => '宴会长桌布置'],
   ],

   'plan_sub'    => '私密 · 无限 · 完全属于您',

   'seo_title'   => '阿贡别墅 主草坪 | 帕拉乌布度假村 · 巴厘岛乌布婚礼场地',
   'seo_desc'    => '阿贡别墅主草坪：360 m² 面朝森林的开放草坪，最多可容纳 200 位宾客，'
      . '配备一体式帐篷、专业厨房与独立服务通道。适合婚礼、晚宴、企业峰会与庆典。',
];

require TPR_ROOT . '/weddings/venues/_venue-template.php';