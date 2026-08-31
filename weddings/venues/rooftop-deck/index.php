<?php
require $_SERVER['DOCUMENT_ROOT'] . '/cn/config.php';

$venue = [
    'slug'        => 'rooftop-deck',
    'url_en'      => 'https://thepalaubudresort.com/the-resort/detail-venue-rooftop-deck/',

    'place_cn'    => '桑扬别墅',
    'place_latin' => 'Villa Sanghyang',
    'name_cn'     => '屋顶露台',
    'name_latin'  => 'Rooftop Deck',
    'tagline'     => '天空是唯一的屋顶',

    /* Dipakai bar melayang */
    'capacity'    => 45,
    'area'        => 220,
    'dimension'   => '12 × 4.5',

    /* Dipakai section spesifikasi — urutannya mengikuti versi Inggris */
    'figures' => [
        ['label' => '容纳人数', 'value' => '最多 45',  'unit' => '位宾客'],
        ['label' => '面积',     'value' => '220',      'unit' => 'm²'],
        ['label' => '凉亭',     'value' => '最多 25',  'unit' => '位宾客'],
        ['label' => '尺寸',     'value' => '12 × 4.5', 'unit' => '米'],
    ],

    'ideal_for'   => ['日落酒会', '瑜伽与养生', '鸡尾酒聚会', '小型会议'],

    'hero'        => 'assets/wedding-events/images/rooftop-deck.jpg',
    'hero_alt'    => '桑扬别墅屋顶露台的黄昏景色与凉亭',

    'lede' => [
        '这里没有什么称得上是墙。屋顶向天空敞开，并且始终敞开着——'
            . '迎向清晨的薄雾，迎向午后的光线，也迎向乌布黄昏时那种特别的质地：'
            . '森林换了颜色，空气开始转凉。'
            . '楼下，阳光房休息厅静静等待：更安静，更柔软，'
            . '是星星出来后夜晚自然而然流向的地方。',
        '在两者之间，宾客可以随意走动——没有一处过渡让人觉得是在过渡，'
            . '没有一刻要求您待在并不想待的地方。'
            . '这个空间只是承接您带来的一切，并为更多留出余地。',
    ],

    'features' => [
        [
            'title' => '悬于高处的<br>开放空间',
            'desc'  => '屋顶位于别墅主生活层之上，视野毫无遮挡，'
                . '森林、稻田与开阔的天空尽收眼底。'
                . '一座全天候凉亭为空间定下重心，提供遮蔽却不将它封闭——'
                . '适合日落酒会、户外晚宴，以及需要舒展空间的夜间活动。',
        ],
        [
            'title' => '阳光房<br>室内的延伸',
            'desc'  => '充满光线的阳光房休息厅就在屋顶下方，'
                . '两者以自然的动线相连，而非一道正式的过渡。'
                . '它并不是另一处独立场地——它是桑扬别墅的起居空间，'
                . '既可作为分组讨论区、私人餐厅，'
                . '也可以只是星星出来后夜晚移动的方向。'
                . '厅内的一架雅马哈电钢琴，让安静的片刻忽然有了音乐。',
        ],
        [
            'title' => '可以随您<br>流动的空间',
            'desc'  => '很少有私人场地能提供这样的动线自由——'
                . '从屋顶到休息厅再到泳池边，每一处彼此衔接，毫无阻滞，'
                . '布局也从不把人群挤向同一个点。'
                . '宾客会找到自己的角落、自己的节奏、自己穿过这个夜晚的方式。'
                . '大到足以容纳所有人，又亲密到没有人会感到被淹没。',
        ],
        [
            'title' => '与场合<br>一样灵活',
            'desc'  => '屋顶与相邻区域几乎可以按任何形式布置——'
                . '站立式酒会、围桌晚宴、养生晨课、创意工作坊，或一场私人演出。'
                . '凉亭则天然适合作为吧台或现场烹饪的操作区。'
                . '没有什么是固定的，一切皆有可能。',
        ],
    ],

    'gallery_dir' => 'assets/wedding-events/images/gallery/sanghyang',
    'gallery' => [
        ['file' => 'sanghyang-01.jpg', 'alt' => '黄昏时的屋顶露台'],
        ['file' => 'sanghyang-02.png', 'alt' => '全天候凉亭与座位布置'],
        ['file' => 'sanghyang-03.png', 'alt' => '阳光房休息厅'],
        ['file' => 'sanghyang-04.png', 'alt' => '泳池与森林景观'],
        ['file' => 'sanghyang-05.jpg', 'alt' => '夜间灯光下的露台'],
        ['file' => 'sanghyang-06.jpg', 'alt' => '宁静舒适的休息区域'],
        ['file' => 'sanghyang-07.jpg', 'alt' => '别墅周围的自然景观'],
        ['file' => 'sanghyang-08.webp', 'alt' => '别墅户外空间与热带环境'],
    ],

    'plan_sub'    => '私密 · 从容 · 完全属于您',

    'seo_title'   => '桑扬别墅 屋顶露台 | 帕拉乌布度假村 · 巴厘岛乌布活动场地',
    'seo_desc'    => '桑扬别墅屋顶露台：220 m² 开放式屋顶空间，最多可容纳 45 位宾客，'
        . '配全天候凉亭与楼下阳光房休息厅。'
        . '适合日落酒会、瑜伽养生、鸡尾酒聚会与小型会议。',
];

require dirname(__DIR__) . '/_venue-template.php';
