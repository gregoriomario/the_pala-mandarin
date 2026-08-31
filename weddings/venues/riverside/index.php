<?php
require $_SERVER['DOCUMENT_ROOT'] . '/cn/config.php';

/* =========================================================
   FOREST RIVERSIDE — RIVERSIDE LAWN · 森林河畔 河畔草坪

   File ini HANYA berisi data. Markup ada di
   /cn/weddings/venues/_venue-template.php.

   >>> CATATAN DARI HALAMAN INGGRIS <<<
   1. Blok "Plan Your Event" di halaman EN tersalin dari halaman
      Hura — tertulis "at Hura Restaurant & Lawn" dengan subtitle
      "Intimate. Warm. Entirely yours." 'plan_sub' di bawah saya
      tulis ulang sesuai karakter venue ini. Ganti kalau tim resort
      sudah punya kalimat resminya.
   2. 'ideal_for' venue ini berisi ENAM item — paling banyak di
      antara semua venue. Perhatikan tampilannya di layar sedang;
      kalau berdesakan, mungkin perlu diturunkan jadi empat.
   ========================================================= */

$venue = [
    'slug'        => 'riverside',
    'url_en'      => 'https://thepalaubudresort.com/the-resort/detail-venue-riverside/',

    'place_cn'    => '森林河畔',
    'place_latin' => 'Forest Riverside',
    'name_cn'     => '河畔草坪',
    'name_latin'  => 'Riverside Lawn',
    'tagline'     => '河流承载仪式，森林承载寂静',

    /* Dipakai bar melayang */
    'capacity'    => 60,
    'area'        => 270,
    'dimension'   => '21 × 13',

    /* Dipakai section spesifikasi */
    'figures' => [
        ['label' => '容纳人数', 'value' => '最多 60', 'unit' => '位宾客'],
        ['label' => '面积',     'value' => '270',     'unit' => 'm²'],
        ['label' => '尺寸',     'value' => '21 × 13', 'unit' => '米'],
    ],

    'ideal_for'   => ['仪式', '婚礼', '瑜伽与冥想', '太极与气功', '养生静修', '河畔聚会'],

    'hero'        => 'assets/wedding-events/images/riverside.jpg',
    'hero_alt'    => '森林环抱的河畔草坪与仪式布置',

    'lede' => [
        '帕克里桑河（Pakerisan）在此流淌的时间，比任何人记得的都要久远。'
            . '它对巴厘岛人而言是圣河，也被联合国教科文组织列入名录，'
            . '却对场合毫不在意——它只是继续流着，一如既往，'
            . '带着某种无法命名、却在您走近到能听见水声时便能感受到的东西。',
        '草坪就在河的边上，三面被森林环抱，只向天空敞开。'
            . '这是庄园里最安静的地方，同时——以某种难以解释的方式——也是最有生气的地方。'
            . '仪式在这里获得一种特别的分量，养生练习在这里抵达一种特别的深度。'
            . '而只是前来静坐的人会发现，河流一直在等的，正是这个。',
    ],

    'features' => [
        [
            'title' => '神圣与庆典<br>在此交汇',
            'desc'  => '世界上很少有活动场地，紧邻着一条真正具有神圣意义的河流。'
                . '帕克里桑河不是背景——它是一种在场，'
                . '让在此举行的每一次聚会都几乎不由自主地获得意义。'
                . '婚礼、仪式与人生的重要时刻来到水边，'
                . '便成为在别处不会成为的样子。',
        ],
        [
            'title' => '完全的私密<br>没有例外',
            'desc'  => '森林将这片空间完整地合拢起来。'
                . '没有一条通向外界的视线，没有一丝越过树林的杂音，'
                . '没有任何迹象提醒您外面还存在着别的东西。'
                . '发生在这里的，就留在这里——这不是一条规定，而只是地理的事实。',
        ],
        [
            'title' => '土地本身<br>即是疗愈',
            'desc'  => '瑜伽、气功、太极、冥想、声音疗愈——'
                . '每一种练习在这个地方都会呈现出不同的质地。'
                . '流动的水、年老的树，以及被两者一同承托时那种静的质感：'
                . '巴厘岛人一直明白这条河的分量。'
                . '来到这里的人往往也会明白，即使没有人告诉他们。',
        ],
        [
            'title' => '小到可以感受<br>大到足以容纳',
            'desc'  => '最多 60 位宾客，但这个空间从不显得被安排或被管理。'
                . '两个人的仪式在这里，与六十人的聚会有着同样的分量。'
                . '河流不会为人数调整自己，森林也不会。'
                . '场合只是抵达，而这片土地接住它。',
        ],
    ],

    'gallery_dir' => 'assets/wedding-events/images/gallery/riverside',
    'gallery' => [
        ['file' => 'riverside-01.png', 'alt' => '黄昏时的屋顶露台'],
        ['file' => 'riverside-02.png', 'alt' => '全天候凉亭与座位布置'],
        ['file' => 'riverside-03.png', 'alt' => '阳光房休息厅'],
        ['file' => 'riverside-04.jpg', 'alt' => '泳池与森林景观'],
        ['file' => 'riverside-05.jpg', 'alt' => '夜间灯光下的露台'],
        ['file' => 'riverside-06.jpg', 'alt' => '宁静舒适的休息区域'],
        ['file' => 'riverside-07.jpg', 'alt' => '别墅周围的自然景观'],
        ['file' => 'riverside-09.jpg', 'alt' => '别墅户外空间与热带环境'],
        ['file' => 'riverside-10.jpg', 'alt' => '别墅室内空间'],
    ],

    'plan_sub'    => '静谧 · 隐蔽 · 完全属于您',

    'seo_title'   => '森林河畔 河畔草坪 | 帕拉乌布度假村 · 巴厘岛乌布婚礼与静修场地',
    'seo_desc'    => '森林河畔草坪：270 m² 临圣河帕克里桑的开放草坪，三面环林，'
        . '最多可容纳 60 位宾客。适合婚礼仪式、瑜伽冥想、太极与养生静修。',
];

require dirname(__DIR__) . '/_venue-template.php';
