<?php

require_once get_template_directory() . '/inc/setup-content.php';

function freudegizmo_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);
    add_theme_support('custom-logo', [
        'height'      => 40,
        'width'       => 200,
        'flex-height'  => true,
        'flex-width'   => true,
    ]);

    register_nav_menus([
        'primary' => 'メインナビゲーション',
        'footer_services' => 'フッター：事業内容',
        'footer_company'  => 'フッター：企業情報',
        'footer_other'    => 'フッター：その他',
    ]);

    add_image_size('work-card', 640, 400, true);
    add_image_size('member-card', 480, 480, true);
}
add_action('after_setup_theme', 'freudegizmo_setup');

function freudegizmo_enqueue() {
    wp_enqueue_style(
        'google-fonts',
        'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;600;700&family=Noto+Serif+JP:wght@700&display=swap',
        [],
        null
    );
    wp_enqueue_style(
        'freudegizmo-style',
        get_template_directory_uri() . '/assets/css/style.css',
        ['google-fonts'],
        wp_get_theme()->get('Version')
    );
    wp_enqueue_script(
        'freudegizmo-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        wp_get_theme()->get('Version'),
        ['strategy' => 'defer']
    );
}
add_action('wp_enqueue_scripts', 'freudegizmo_enqueue');

function freudegizmo_preconnect($urls, $relation_type) {
    if ($relation_type === 'preconnect') {
        $urls[] = [
            'href' => 'https://fonts.googleapis.com',
        ];
        $urls[] = [
            'href'        => 'https://fonts.gstatic.com',
            'crossorigin' => 'anonymous',
        ];
    }
    return $urls;
}
add_filter('wp_resource_hints', 'freudegizmo_preconnect', 10, 2);

// Custom post type: 業務実績
function freudegizmo_register_works() {
    register_post_type('work', [
        'labels' => [
            'name'               => '業務実績',
            'singular_name'      => '実績',
            'add_new'            => '新規追加',
            'add_new_item'       => '新規実績を追加',
            'edit_item'          => '実績を編集',
            'view_item'          => '実績を表示',
            'all_items'          => 'すべての実績',
            'search_items'       => '実績を検索',
            'not_found'          => '実績が見つかりません',
        ],
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => ['slug' => 'works'],
        'menu_icon'    => 'dashicons-portfolio',
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt'],
        'show_in_rest' => true,
    ]);

    register_taxonomy('industry', 'work', [
        'labels' => [
            'name'          => '業界',
            'singular_name' => '業界',
            'add_new_item'  => '新規業界を追加',
            'search_items'  => '業界を検索',
            'all_items'     => 'すべての業界',
        ],
        'public'       => true,
        'hierarchical' => true,
        'rewrite'      => ['slug' => 'industry'],
        'show_in_rest' => true,
    ]);

    register_taxonomy('service_type', 'work', [
        'labels' => [
            'name'          => 'サービス種別',
            'singular_name' => 'サービス種別',
        ],
        'public'       => true,
        'hierarchical' => true,
        'rewrite'      => ['slug' => 'service-type'],
        'show_in_rest' => true,
    ]);
}
add_action('init', 'freudegizmo_register_works');

// Breadcrumb helper
function freudegizmo_breadcrumb() {
    if (is_front_page()) return;

    echo '<nav class="breadcrumb" aria-label="パンくずリスト"><div class="container"><ol class="breadcrumb__list">';
    echo '<li class="breadcrumb__item"><a class="breadcrumb__link" href="' . esc_url(home_url('/')) . '">ホーム</a></li>';

    if (is_page()) {
        $ancestors = array_reverse(get_post_ancestors(get_the_ID()));
        foreach ($ancestors as $ancestor_id) {
            echo '<li class="breadcrumb__item"><a class="breadcrumb__link" href="' . esc_url(get_permalink($ancestor_id)) . '">' . esc_html(get_the_title($ancestor_id)) . '</a></li>';
        }
        echo '<li class="breadcrumb__item"><span class="breadcrumb__current" aria-current="page">' . esc_html(get_the_title()) . '</span></li>';
    } elseif (is_singular('work')) {
        echo '<li class="breadcrumb__item"><a class="breadcrumb__link" href="' . esc_url(get_post_type_archive_link('work')) . '">業務実績</a></li>';
        echo '<li class="breadcrumb__item"><span class="breadcrumb__current" aria-current="page">' . esc_html(get_the_title()) . '</span></li>';
    } elseif (is_post_type_archive('work')) {
        echo '<li class="breadcrumb__item"><span class="breadcrumb__current" aria-current="page">業務実績</span></li>';
    } elseif (is_tax('industry')) {
        echo '<li class="breadcrumb__item"><a class="breadcrumb__link" href="' . esc_url(get_post_type_archive_link('work')) . '">業務実績</a></li>';
        echo '<li class="breadcrumb__item"><span class="breadcrumb__current" aria-current="page">' . esc_html(single_term_title('', false)) . '</span></li>';
    } elseif (is_singular()) {
        echo '<li class="breadcrumb__item"><a class="breadcrumb__link" href="' . esc_url(get_permalink(get_option('page_for_posts'))) . '">お知らせ</a></li>';
        echo '<li class="breadcrumb__item"><span class="breadcrumb__current" aria-current="page">' . esc_html(get_the_title()) . '</span></li>';
    } elseif (is_home()) {
        echo '<li class="breadcrumb__item"><span class="breadcrumb__current" aria-current="page">お知らせ</span></li>';
    } elseif (is_404()) {
        echo '<li class="breadcrumb__item"><span class="breadcrumb__current" aria-current="page">ページが見つかりません</span></li>';
    }

    echo '</ol></div></nav>';
}

// JSON-LD structured data
function freudegizmo_jsonld() {
    $data = [
        '@context' => 'https://schema.org',
        '@type'    => 'Organization',
        'name'     => '株式会社フロイデギズモ',
        'url'      => home_url('/'),
        'description' => '生成AIを活用したWebサイト制作・DX推進・IT人材育成',
        'address'  => [
            '@type'           => 'PostalAddress',
            'postalCode'      => '802-0001',
            'addressLocality' => '北九州市小倉北区',
            'streetAddress'   => '浅野2丁目14-1 KMMビル',
            'addressRegion'   => '福岡県',
            'addressCountry'  => 'JP',
        ],
    ];

    echo '<script type="application/ld+json">' . wp_json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";

    if (!is_front_page()) {
        $breadcrumb_items = [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'ホーム', 'item' => home_url('/')],
        ];

        if (is_page()) {
            $breadcrumb_items[] = ['@type' => 'ListItem', 'position' => 2, 'name' => get_the_title()];
        } elseif (is_singular('work')) {
            $breadcrumb_items[] = ['@type' => 'ListItem', 'position' => 2, 'name' => '業務実績', 'item' => get_post_type_archive_link('work')];
            $breadcrumb_items[] = ['@type' => 'ListItem', 'position' => 3, 'name' => get_the_title()];
        } elseif (is_tax('industry')) {
            $breadcrumb_items[] = ['@type' => 'ListItem', 'position' => 2, 'name' => '業務実績', 'item' => get_post_type_archive_link('work')];
            $breadcrumb_items[] = ['@type' => 'ListItem', 'position' => 3, 'name' => single_term_title('', false)];
        }

        if (count($breadcrumb_items) > 1) {
            $bc = [
                '@context'        => 'https://schema.org',
                '@type'           => 'BreadcrumbList',
                'itemListElement' => $breadcrumb_items,
            ];
            echo '<script type="application/ld+json">' . wp_json_encode($bc, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
        }
    }
}
add_action('wp_head', 'freudegizmo_jsonld');

// Security headers
function freudegizmo_security_headers($headers) {
    $headers['X-Content-Type-Options'] = 'nosniff';
    $headers['X-Frame-Options']        = 'SAMEORIGIN';
    $headers['Referrer-Policy']        = 'strict-origin-when-cross-origin';
    return $headers;
}
add_filter('wp_headers', 'freudegizmo_security_headers');

// 301 redirects from old Studio.Design URLs
function freudegizmo_legacy_redirects() {
    if (is_admin()) return;

    $redirects = [
        '/about'          => '/company/',
        '/about/'         => '/company/',
        '/service'        => '/services/',
        '/service/'       => '/services/',
        '/works'          => '/works/',
        '/work'           => '/works/',
        '/work/'          => '/works/',
        '/recruit'        => '/careers/',
        '/recruit/'       => '/careers/',
        '/contact'        => '/contact/',
        '/news'           => '/news/',
        '/privacy'        => '/privacy-policy/',
        '/privacy/'       => '/privacy-policy/',
        '/privacy-policy' => '/privacy-policy/',
    ];

    $request_uri = $_SERVER['REQUEST_URI'] ?? '';
    $path = strtok($request_uri, '?');

    if (isset($redirects[$path])) {
        wp_redirect(home_url($redirects[$path]), 301);
        exit;
    }
}
add_action('template_redirect', 'freudegizmo_legacy_redirects');

// Custom walker for primary nav
class Freudegizmo_Nav_Walker extends Walker_Nav_Menu {
    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $classes = $item->classes ?? [];
        $is_cta  = in_array('menu-item-cta', $classes, true);
        $is_current = in_array('current-menu-item', $classes, true);

        $output .= '<li>';

        $class = $is_cta ? 'global-nav__cta' : 'global-nav__link';
        $aria  = $is_current ? ' aria-current="page"' : '';

        $output .= '<a class="' . $class . '" href="' . esc_url($item->url) . '"' . $aria . '>';
        $output .= esc_html($item->title);
        $output .= '</a>';
    }

    public function end_el(&$output, $item, $depth = 0, $args = null) {
        $output .= '</li>';
    }
}
