<?php
/**
 * 初期コンテンツセットアップ
 *
 * WP管理画面 → 外観 → テーマセットアップ から実行。
 * 固定ページ作成・テンプレート割当・メニュー登録・表示設定を一括で行う。
 */

function freudegizmo_setup_menu() {
    add_theme_page(
        'テーマセットアップ',
        'テーマセットアップ',
        'manage_options',
        'freudegizmo-setup',
        'freudegizmo_setup_page'
    );
}
add_action('admin_menu', 'freudegizmo_setup_menu');

function freudegizmo_setup_page() {
    if (isset($_POST['freudegizmo_run_setup']) && check_admin_referer('freudegizmo_setup')) {
        freudegizmo_run_setup();
        echo '<div class="notice notice-success"><p>セットアップが完了しました。</p></div>';
    }
    ?>
    <div class="wrap">
        <h1>フロイデギズモ テーマセットアップ</h1>
        <p>以下の初期設定を一括で実行します：</p>
        <ul style="list-style: disc; margin-left: 2em;">
            <li>固定ページの作成とテンプレートの割当</li>
            <li>トップページ・投稿ページの表示設定</li>
            <li>ナビゲーションメニューの作成と割当</li>
            <li>パーマリンク設定（/投稿名/）</li>
        </ul>
        <form method="post">
            <?php wp_nonce_field('freudegizmo_setup'); ?>
            <p><strong>注意：</strong>既に同名の固定ページが存在する場合はスキップされます。</p>
            <p><input type="submit" name="freudegizmo_run_setup" class="button button-primary" value="セットアップを実行"></p>
        </form>
    </div>
    <?php
}

function freudegizmo_run_setup() {
    $pages = [
        [
            'title'    => 'トップページ',
            'slug'     => 'home',
            'template' => '',
            'content'  => '',
        ],
        [
            'title'    => '事業内容',
            'slug'     => 'services',
            'template' => 'page-templates/template-services.php',
            'content'  => '',
        ],
        [
            'title'    => 'アクセシビリティ対応のWebサイト制作',
            'slug'     => 'accessibility',
            'template' => 'page-templates/template-service-accessibility.php',
            'content'  => '',
            'parent'   => 'services',
        ],
        [
            'title'    => '生成AIを活用したDX推進',
            'slug'     => 'dx',
            'template' => 'page-templates/template-service-dx.php',
            'content'  => '',
            'parent'   => 'services',
        ],
        [
            'title'    => '生成AI研修・ITエンジニア育成',
            'slug'     => 'training',
            'template' => 'page-templates/template-coming-soon.php',
            'content'  => '',
            'parent'   => 'services',
        ],
        [
            'title'    => '会社情報',
            'slug'     => 'company',
            'template' => 'page-templates/template-company.php',
            'content'  => '',
        ],
        [
            'title'    => '採用情報',
            'slug'     => 'careers',
            'template' => 'page-templates/template-careers.php',
            'content'  => '',
        ],
        [
            'title'    => 'お問合せ',
            'slug'     => 'contact',
            'template' => 'page-templates/template-contact.php',
            'content'  => '',
        ],
        [
            'title'    => 'お知らせ',
            'slug'     => 'news',
            'template' => '',
            'content'  => '',
        ],
        [
            'title'    => 'プライバシーポリシー',
            'slug'     => 'privacy-policy',
            'template' => '',
            'content'  => freudegizmo_privacy_policy_content(),
        ],
    ];

    $page_ids = [];

    foreach ($pages as $page_data) {
        $existing = get_page_by_path($page_data['slug']);
        if ($existing) {
            $page_ids[$page_data['slug']] = $existing->ID;
            continue;
        }

        $args = [
            'post_title'   => $page_data['title'],
            'post_name'    => $page_data['slug'],
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => $page_data['content'],
        ];

        if (!empty($page_data['parent']) && isset($page_ids[$page_data['parent']])) {
            $args['post_parent'] = $page_ids[$page_data['parent']];
        }

        $page_id = wp_insert_post($args);

        if ($page_id && !is_wp_error($page_id)) {
            $page_ids[$page_data['slug']] = $page_id;
            if (!empty($page_data['template'])) {
                update_post_meta($page_id, '_wp_page_template', $page_data['template']);
            }
        }
    }

    // フロントページ・投稿ページ設定
    if (isset($page_ids['home'])) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $page_ids['home']);
    }
    if (isset($page_ids['news'])) {
        update_option('page_for_posts', $page_ids['news']);
    }

    // パーマリンク
    update_option('permalink_structure', '/%postname%/');
    flush_rewrite_rules();

    // メインメニュー作成
    $menu_name = 'メインナビゲーション';
    $menu_exists = wp_get_nav_menu_object($menu_name);
    if (!$menu_exists) {
        $menu_id = wp_create_nav_menu($menu_name);
        $menu_items = [
            ['title' => '事業内容', 'slug' => 'services'],
            ['title' => '業務実績', 'slug' => 'works',   'url' => home_url('/works/')],
            ['title' => '採用情報', 'slug' => 'careers'],
            ['title' => '会社情報', 'slug' => 'company'],
            ['title' => 'お知らせ', 'slug' => 'news'],
            ['title' => 'お問合せ', 'slug' => 'contact', 'classes' => ['menu-item-cta']],
        ];

        foreach ($menu_items as $item) {
            $args = [
                'menu-item-title'  => $item['title'],
                'menu-item-status' => 'publish',
            ];

            if (!empty($item['url'])) {
                $args['menu-item-url']  = $item['url'];
                $args['menu-item-type'] = 'custom';
            } elseif (isset($page_ids[$item['slug']])) {
                $args['menu-item-object-id'] = $page_ids[$item['slug']];
                $args['menu-item-object']    = 'page';
                $args['menu-item-type']      = 'post_type';
            }

            if (!empty($item['classes'])) {
                $args['menu-item-classes'] = implode(' ', $item['classes']);
            }

            wp_update_nav_menu_item($menu_id, 0, $args);
        }

        $locations = get_theme_mod('nav_menu_locations', []);
        $locations['primary'] = $menu_id;
        set_theme_mod('nav_menu_locations', $locations);
    }

    // フッターメニュー作成
    $footer_menus = [
        'footer_services' => [
            'name'  => 'フッター：事業内容',
            'items' => [
                ['title' => 'Web制作',   'slug' => 'accessibility', 'parent' => 'services'],
                ['title' => 'DX推進',    'slug' => 'dx',            'parent' => 'services'],
                ['title' => '研修・育成', 'slug' => 'training',      'parent' => 'services'],
            ],
        ],
        'footer_company' => [
            'name'  => 'フッター：企業情報',
            'items' => [
                ['title' => '会社情報', 'slug' => 'company'],
                ['title' => '業務実績', 'url'  => home_url('/works/')],
                ['title' => 'お知らせ', 'slug' => 'news'],
            ],
        ],
        'footer_other' => [
            'name'  => 'フッター：その他',
            'items' => [
                ['title' => '採用情報',           'slug' => 'careers'],
                ['title' => 'お問合せ',           'slug' => 'contact'],
                ['title' => 'プライバシーポリシー', 'slug' => 'privacy-policy'],
            ],
        ],
    ];

    $locations = get_theme_mod('nav_menu_locations', []);

    foreach ($footer_menus as $location => $menu_config) {
        $existing_menu = wp_get_nav_menu_object($menu_config['name']);
        if ($existing_menu) continue;

        $fmenu_id = wp_create_nav_menu($menu_config['name']);

        foreach ($menu_config['items'] as $item) {
            $args = [
                'menu-item-title'  => $item['title'],
                'menu-item-status' => 'publish',
            ];

            if (!empty($item['url'])) {
                $args['menu-item-url']  = $item['url'];
                $args['menu-item-type'] = 'custom';
            } else {
                $slug = $item['slug'];
                if (!empty($item['parent'])) {
                    $slug = $item['parent'] . '/' . $slug;
                }
                $page = get_page_by_path($slug);
                if ($page) {
                    $args['menu-item-object-id'] = $page->ID;
                    $args['menu-item-object']    = 'page';
                    $args['menu-item-type']      = 'post_type';
                }
            }

            wp_update_nav_menu_item($fmenu_id, 0, $args);
        }

        $locations[$location] = $fmenu_id;
    }

    set_theme_mod('nav_menu_locations', $locations);

    // 業界タクソノミーの初期データ
    $industries = ['医療・福祉', '自治体・行政', '製造', '小売・サービス', 'IT・通信', '教育'];
    foreach ($industries as $name) {
        if (!term_exists($name, 'industry')) {
            wp_insert_term($name, 'industry');
        }
    }

    // サービス種別タクソノミーの初期データ
    $service_types = ['Webサイト制作', 'DX推進', '研修・育成'];
    foreach ($service_types as $name) {
        if (!term_exists($name, 'service_type')) {
            wp_insert_term($name, 'service_type');
        }
    }
}

function freudegizmo_privacy_policy_content() {
    return <<<'HTML'
<h2>個人情報の取り扱いについて</h2>
<p>株式会社フロイデギズモ（以下「当社」）は、お客様の個人情報を適切に管理・保護することが重要であると考え、以下の方針に基づき個人情報の保護に努めます。</p>

<h3>1. 個人情報の収集</h3>
<p>当社は、お問合せフォーム等を通じて、お客様の氏名、メールアドレス、電話番号、会社名等の個人情報を収集する場合があります。収集にあたっては、利用目的を明示し、必要な範囲内で適正に行います。</p>

<h3>2. 個人情報の利用目的</h3>
<p>収集した個人情報は、以下の目的で利用します。</p>
<ul>
<li>お問合せへの回答・連絡</li>
<li>サービスに関するご案内・ご提案</li>
<li>契約の履行・アフターサポート</li>
<li>当社サービスの改善・向上</li>
</ul>

<h3>3. 個人情報の第三者提供</h3>
<p>当社は、法令に基づく場合を除き、お客様の事前の同意なく個人情報を第三者に提供することはありません。</p>

<h3>4. 個人情報の安全管理</h3>
<p>当社は、個人情報の漏洩、滅失、毀損を防止するため、適切な安全管理措置を講じます。</p>

<h3>5. お問合せ窓口</h3>
<p>個人情報の取り扱いに関するお問合せは、当社お問合せフォームよりご連絡ください。</p>

<p style="margin-top: 2em; color: #868e96; font-size: 0.875rem;">制定日：2026年6月1日<br>株式会社フロイデギズモ</p>
HTML;
}
