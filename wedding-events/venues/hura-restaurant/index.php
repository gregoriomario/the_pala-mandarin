<?php
require $_SERVER['DOCUMENT_ROOT'] . '/cn/config.php';

$venue = [
    'slug'        => 'hura-restaurant',
    'url_en'      => 'https://thepalaubudresort.com/the-resort/detail-venue-hura-restaurant/',

    'place_cn'    => 'HURA 餐厅与草坪',
    'place_latin' => 'Hura Restaurant & Lawn',
    'name_cn'     => '餐厅与草坪',
    'name_latin'  => 'Restaurant & Lawn',
    'tagline'     => '一方舞台，一片草坪，一张长桌——最后一支曲子散去之后，笑声仍留在这里',

    /* Dipakai bar melayang */
    'capacity'    => 60,
    'area'        => 240,
    'dimension'   => '24 × 10',

    /* Dipakai section spesifikasi */
    'figures' => [
        ['label' => '容纳人数', 'value' => '最多 60', 'unit' => '位宾客'],
        ['label' => '面积',     'value' => '240',     'unit' => 'm²'],
        ['label' => '尺寸',     'value' => '24 × 10', 'unit' => '米'],
    ],

    'ideal_for'   => ['婚礼', '私人宴席', '朋友聚会', '现场演出'],

    'hero'        => 'assets/wedding-events/images/hura.png',
    'hero_alt'    => 'HURA 餐厅与草坪的傍晚布置',

    'lede' => [
        '您抵达时，烛火已经点上。草坪还留着午后阳光的温度，'
            . '而在厨房与户外的空气之间，某样您不会忘记的东西正在被准备着。',
        'HURA 存在于食物与相聚之间那个不慌不忙的交点——'
            . '一半在室内，一半向夜晚敞开，完全是它自己的样子。'
            . '菜单是为今晚而拟的，酒也已经选好。'
            . '空间的另一端，一座舞台正等着——等音乐，等一场演出，'
            . '等这个夜晚决定成为什么。',
        '这里没有别的议程，只有相聚本身的愉快：吃得好，'
            . '并且不急着去任何别的地方。',
    ],

    'features' => [
        [
            'title' => '一间<br>名副其实的厨房',
            'desc'  => 'HURA 不是附带餐饮服务的场地——它首先是一家餐厅，'
                . '这意味着它所应有的一切。'
                . '厨房可依场合定制菜单，酒水与葡萄酒经过精选，'
                . '服务懂得何时在场、何时退开。'
                . '无论今晚是一场正式晚宴，还是一顿悠长不散的盛宴，'
                . '食物始终是重点。',
        ],
        [
            'title' => '室内、室外<br>以及之间的一切',
            'desc'  => 'HURA 的半开放结构，让室内与室外的界线更像一种建议，而非规则。'
                . '草坪自然地延展了空间，适合更大的聚会、鸡尾酒酒会或仪式布置；'
                . '有顶的室内则在需要时提供遮蔽与私密。'
                . '两者毫不费力地配合，宾客在其间来去，甚至不会意识到自己正在移动。',
        ],
        [
            'title' => '属于夜晚的<br>舞台',
            'desc'  => '空间的一端可以搭起专属舞台，'
                . '让 HURA 成为现场音乐、文化演出或小型表演的场地——'
                . '而不必牺牲用餐场景的温度。'
                . '演出于是成为夜晚的一部分，而不是对它的打断。'
                . '食物、酒与音乐，在同一口从容的呼吸里。',
        ],
        [
            'title' => '为场合<br>而生的形状',
            'desc'  => 'HURA 没有两场活动是完全一样的。'
                . '布局、菜单、节奏——一切都随您的需要调整。'
                . '一场亲密的婚礼午宴。一顿延续到深夜的家宴。'
                . '一场蔓延到草坪上的鸡尾酒会。'
                . '一场以现场演出为核心的围桌庆典。'
                . '这个空间容得下所有这些，只需要您带着一个想法前来。',
        ],
    ],

    'gallery_dir' => 'assets/wedding-events/images/gallery/hura',
    'gallery' => [
        ['file' => 'hura-01.png', 'alt' => '黄昏时的屋顶露台'],
        ['file' => 'hura-02.png', 'alt' => '全天候凉亭与座位布置'],
        ['file' => 'hura-04.png', 'alt' => '阳光房休息厅'],
        ['file' => 'hura-05.png', 'alt' => '泳池与森林景观'],
        ['file' => 'hura-06.png', 'alt' => '夜间灯光下的露台'],
        ['file' => 'hura-07.webp', 'alt' => '宁静舒适的休息区域'],
        ['file' => 'hura-08.jpg', 'alt' => '别墅周围的自然景观'],
        ['file' => 'hura-09.webp', 'alt' => '别墅户外空间与热带环境'],
        ['file' => 'hura-10.webp', 'alt' => '热带花园与自然景观'],
        ['file' => 'hura-11.png', 'alt' => '别墅室内空间'],
    ],

    'plan_sub'    => '亲密 · 温暖 · 完全属于您',

    'seo_title'   => 'HURA 餐厅与草坪 | 帕拉乌布度假村 · 巴厘岛乌布婚宴场地',
    'seo_desc'    => 'HURA 餐厅与草坪：240 m² 半开放餐厅与户外草坪，最多可容纳 60 位宾客，'
        . '设专属舞台与定制菜单。适合婚礼、私人宴席、朋友聚会与现场演出。',
];

require dirname(__DIR__) . '/_venue-template.php';
