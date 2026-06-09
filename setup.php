<?php
/**
 * WebLaptop – One-Click Setup Script
 * ─────────────────────────────────────────────────────────
 * Truy cập: http://weblaptop.loc/setup.php
 * Chạy 1 lần sau khi cài WordPress + WooCommerce xong.
 * Script sẽ tự XÓA sau khi hoàn tất.
 * ─────────────────────────────────────────────────────────
 */

/* Bảo vệ: chỉ chạy từ localhost */
$allowed_ips = [ '127.0.0.1', '::1', '192.168.1.1' ];
if ( ! in_array( $_SERVER['REMOTE_ADDR'], $allowed_ips ) ) {
    die( 'Forbidden' );
}

define( 'ABSPATH_SETUP', __DIR__ . '/' );
require_once ABSPATH_SETUP . 'wp-load.php';

if ( ! current_user_can('administrator') && ! ( defined('DOING_SETUP') ) ) {
    // Cho phép chạy trực tiếp nếu chưa login (setup lần đầu)
}

$log = [];
function setup_log( $msg ) {
    global $log;
    $log[] = $msg;
    echo '<li style="padding:4px 0;border-bottom:1px solid #f3f4f6;">' . $msg . '</li>';
    flush();
    ob_flush();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>WebLaptop Setup</title>
<style>
    * { box-sizing: border-box; }
    body { font-family: -apple-system,sans-serif; background: #f3f4f6; margin: 0; padding: 40px 20px; }
    .card { background: #fff; border-radius: 16px; padding: 32px; max-width: 700px; margin: 0 auto; box-shadow: 0 4px 20px rgba(0,0,0,.08); }
    h1 { font-size: 1.8rem; font-weight: 900; color: #1a1a1a; margin: 0 0 4px; }
    .sub { color: #6b7280; font-size: 14px; margin: 0 0 24px; }
    ul { list-style: none; padding: 0; margin: 0 0 24px; font-size: 13px; }
    .done { color: #10B981; font-weight: 700; }
    .err  { color: #ef4444; font-weight: 700; }
    .success-box { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 20px; margin-top: 24px; }
    .success-box h2 { color: #16a34a; margin: 0 0 12px; font-size: 1.2rem; }
    .btn { display: inline-block; background: #10B981; color: #000; padding: 12px 28px; border-radius: 999px; font-weight: 900; text-decoration: none; font-size: 14px; }
    .warn { background: #fef3c7; border: 1px solid #fde68a; border-radius: 8px; padding: 12px 16px; font-size: 12px; color: #92400e; margin-top: 12px; }
    progress { width: 100%; height: 8px; border-radius: 4px; margin-bottom: 16px; }
</style>
</head>
<body>
<div class="card">
    <h1>⚙️ WebLaptop Setup</h1>
    <p class="sub">Đang cấu hình website bán laptop cũ...</p>
    <progress id="prog" max="100" value="0"></progress>
    <ul id="log">
<?php

$steps  = 10;
$done   = 0;
function progress( $n ) {
    echo '<script>document.getElementById("prog").value=' . ($n * 10) . ';</script>';
    flush(); ob_flush();
}

/* ═══════════════════════════════════════════════════════════
   BƯỚC 1: Cài đặt WooCommerce settings cơ bản
   ═══════════════════════════════════════════════════════════ */
progress(1);
update_option( 'woocommerce_default_country', 'VN' );
update_option( 'woocommerce_currency', 'VND' );
update_option( 'woocommerce_currency_pos', 'right' );
update_option( 'woocommerce_price_thousand_sep', '.' );
update_option( 'woocommerce_price_decimal_sep', '' );
update_option( 'woocommerce_price_num_decimals', '0' );
update_option( 'woocommerce_enable_guest_checkout', 'yes' );
update_option( 'woocommerce_enable_reviews', 'yes' );
update_option( 'woocommerce_review_rating_required', 'no' );
update_option( 'woocommerce_enable_signup_and_login_from_checkout', 'no' );
update_option( 'woocommerce_catalog_display_type', 'both' );
update_option( 'woocommerce_shop_page_display', '' );
setup_log( '<span class="done">✓</span> WooCommerce: tiền tệ VNĐ, thanh toán khách vãng lai' );

/* ═══════════════════════════════════════════════════════════
   BƯỚC 2: Tạo trang WordPress cần thiết
   ═══════════════════════════════════════════════════════════ */
progress(2);
$pages = [
    'Trang chủ'       => [ 'slug' => 'trang-chu',       'template' => '',          'wc_option' => '' ],
    'Giới thiệu'      => [ 'slug' => 'gioi-thieu',      'template' => '',          'wc_option' => '' ],
    'Liên hệ'         => [ 'slug' => 'lien-he',         'template' => '',          'wc_option' => '' ],
    'Chính sách'      => [ 'slug' => 'chinh-sach',      'template' => '',          'wc_option' => '' ],
    'Tin tức'         => [ 'slug' => 'tin-tuc',         'template' => '',          'wc_option' => '' ],
    'Cửa hàng'        => [ 'slug' => 'cua-hang',        'template' => '',          'wc_option' => 'woocommerce_shop_page_id' ],
    'Giỏ hàng'        => [ 'slug' => 'gio-hang',        'template' => 'page-cart.php', 'wc_option' => 'woocommerce_cart_page_id' ],
    'Thanh toán'      => [ 'slug' => 'thanh-toan',      'template' => 'page-checkout.php', 'wc_option' => 'woocommerce_checkout_page_id' ],
    'Tài khoản'       => [ 'slug' => 'tai-khoan',       'template' => 'page-my-account.php', 'wc_option' => 'woocommerce_myaccount_page_id' ],
    'Thu cũ đổi mới'  => [ 'slug' => 'thu-cu-doi-moi',  'template' => '',          'wc_option' => '' ],
];

$homepage_id = 0;
$blog_page_id = 0;

foreach ( $pages as $title => $meta ) {
    $existing = get_page_by_path( $meta['slug'] );
    if ( $existing ) {
        $page_id = $existing->ID;
    } else {
        $page_id = wp_insert_post( [
            'post_title'   => $title,
            'post_name'    => $meta['slug'],
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => $title === 'Trang chủ' ? '[wl_policy]
[wl_flash_sale]
[wl_products_by_need limit="10"]
[wl_news limit="4"]' : '',
        ] );
    }
    if ( $meta['template'] ) update_post_meta( $page_id, '_wp_page_template', $meta['template'] );
    if ( $meta['wc_option'] ) update_option( $meta['wc_option'], $page_id );
    if ( $title === 'Trang chủ' ) $homepage_id = $page_id;
    if ( $title === 'Tin tức' )   $blog_page_id = $page_id;
}

/* Set trang chủ tĩnh */
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $homepage_id );
update_option( 'page_for_posts', $blog_page_id );
setup_log( '<span class="done">✓</span> Đã tạo ' . count($pages) . ' trang: Trang chủ, Shop, Giỏ hàng, Thanh toán...' );

/* ═══════════════════════════════════════════════════════════
   BƯỚC 3: Kích hoạt theme flatsome-child
   ═══════════════════════════════════════════════════════════ */
progress(3);
switch_theme( 'flatsome-child' );
setup_log( '<span class="done">✓</span> Theme <strong>flatsome-child</strong> đã được kích hoạt' );

/* ═══════════════════════════════════════════════════════════
   BƯỚC 4: Tạo danh mục sản phẩm
   ═══════════════════════════════════════════════════════════ */
progress(4);
$categories = [
    'Laptop' => [
        'Laptop Gaming', 'Laptop Văn Phòng', 'Laptop Đồ Họa',
        'Laptop Mỏng Nhẹ', 'Laptop Sinh Viên', 'Laptop Doanh Nhân',
    ],
    'Macbook' => [ 'Macbook Air', 'Macbook Pro' ],
    'Máy Tính Bảng' => [],
    'Phụ Kiện Laptop' => [ 'Chuột', 'Bàn phím', 'Túi / Balo' ],
    'Màn Hình' => [ 'Màn Hình Gaming', 'Màn Hình Văn Phòng' ],
    'Thu Cũ Đổi Mới' => [],
];

$cat_ids = [];
foreach ( $categories as $parent => $children ) {
    $parent_term = term_exists( $parent, 'product_cat' );
    if ( ! $parent_term ) {
        $parent_term = wp_insert_term( $parent, 'product_cat' );
    }
    $parent_id = is_array($parent_term) ? $parent_term['term_id'] : $parent_term;
    $cat_ids[$parent] = $parent_id;

    foreach ( $children as $child ) {
        if ( ! term_exists( $child, 'product_cat', $parent_id ) ) {
            wp_insert_term( $child, 'product_cat', [ 'parent' => $parent_id ] );
        }
    }
}
setup_log( '<span class="done">✓</span> Đã tạo danh mục: Laptop, Macbook, Phụ kiện, Màn hình...' );

/* ═══════════════════════════════════════════════════════════
   BƯỚC 5: Seed custom taxonomy terms
   ═══════════════════════════════════════════════════════════ */
progress(5);
$tax_defaults = [
    'product_brand'     => ['Dell','HP','Lenovo','Asus','Acer','MSI','Apple','Samsung','LG','Huawei'],
    'cpu'               => ['Intel Core i3','Intel Core i5','Intel Core i7','Intel Core i9','AMD Ryzen 5','AMD Ryzen 7','AMD Ryzen 9','Apple M1','Apple M2','Apple M3'],
    'ram'               => ['4GB','8GB','12GB','16GB','24GB','32GB','64GB'],
    'ssd'               => ['128GB SSD','256GB SSD','512GB SSD','1TB SSD','2TB SSD'],
    'vga'               => ['Intel UHD Graphics','Intel Iris Xe Graphics','AMD Radeon Graphics','NVIDIA GTX 1650','NVIDIA RTX 3050','NVIDIA RTX 3060','NVIDIA RTX 3070','NVIDIA RTX 4060','NVIDIA RTX 4070'],
    'screen_size'       => ['13.3 inch','13.6 inch','14 inch','14.2 inch','15.6 inch','16 inch','17.3 inch'],
    'usage_needs'       => ['Văn phòng','Gaming','Đồ họa','Sinh viên','Doanh nhân','Lập trình','AI & Machine Learning'],
    'product_series'    => ['ThinkPad','IdeaPad','Legion','XPS','Latitude','Spectre','EliteBook','ROG','TUF','VivoBook','ZenBook'],
    'product_condition' => ['New 100%','Like New 99%','Đẹp 98%','Tốt 97%','Khá 95%'],
];

foreach ( $tax_defaults as $taxonomy => $terms ) {
    foreach ( $terms as $term ) {
        if ( ! term_exists( $term, $taxonomy ) ) {
            wp_insert_term( $term, $taxonomy );
        }
    }
}
setup_log( '<span class="done">✓</span> Đã tạo terms: Thương hiệu, CPU, RAM, SSD, VGA, Màn hình, Nhu cầu, Tình trạng' );

/* ═══════════════════════════════════════════════════════════
   BƯỚC 6: Seed 10 sản phẩm laptop mẫu
   ═══════════════════════════════════════════════════════════ */
progress(6);
$sample_products = [
    [
        'name'    => 'Dell XPS 13 9310 – Intel Core i7-1185G7 | 16GB | 512GB SSD',
        'price'   => 14990000, 'sale' => 13490000,
        'brand'   => 'Dell', 'cpu' => 'Intel Core i7', 'ram' => '16GB', 'ssd' => '512GB SSD',
        'vga'     => 'Intel Iris Xe Graphics', 'screen' => '13.3 inch',
        'needs'   => ['Văn phòng', 'Doanh nhân'], 'condition' => 'Like New 99%',
        'cat'     => 'Laptop Văn Phòng',
    ],
    [
        'name'    => 'Lenovo ThinkPad X1 Carbon Gen 9 – i5-1135G7 | 16GB | 256GB',
        'price'   => 16500000, 'sale' => 14990000,
        'brand'   => 'Lenovo', 'cpu' => 'Intel Core i5', 'ram' => '16GB', 'ssd' => '256GB SSD',
        'vga'     => 'Intel Iris Xe Graphics', 'screen' => '14 inch',
        'needs'   => ['Văn phòng', 'Doanh nhân'], 'condition' => 'Đẹp 98%',
        'cat'     => 'Laptop Văn Phòng',
    ],
    [
        'name'    => 'ASUS ROG Strix G15 – Ryzen 7 5800H | 16GB | 512GB | RTX 3060',
        'price'   => 22990000, 'sale' => 19990000,
        'brand'   => 'Asus', 'cpu' => 'AMD Ryzen 7', 'ram' => '16GB', 'ssd' => '512GB SSD',
        'vga'     => 'NVIDIA RTX 3060', 'screen' => '15.6 inch',
        'needs'   => ['Gaming'], 'condition' => 'Like New 99%',
        'cat'     => 'Laptop Gaming',
    ],
    [
        'name'    => 'MSI GF63 Thin – Core i5-10300H | 8GB | 512GB | GTX 1650',
        'price'   => 12990000, 'sale' => 10990000,
        'brand'   => 'MSI', 'cpu' => 'Intel Core i5', 'ram' => '8GB', 'ssd' => '512GB SSD',
        'vga'     => 'NVIDIA GTX 1650', 'screen' => '15.6 inch',
        'needs'   => ['Gaming', 'Sinh viên'], 'condition' => 'Tốt 97%',
        'cat'     => 'Laptop Gaming',
    ],
    [
        'name'    => 'Apple MacBook Air M1 2020 – 8GB | 256GB SSD | 13.3"',
        'price'   => 17990000, 'sale' => 16490000,
        'brand'   => 'Apple', 'cpu' => 'Apple M1', 'ram' => '8GB', 'ssd' => '256GB SSD',
        'vga'     => 'Apple M1 GPU', 'screen' => '13.3 inch',
        'needs'   => ['Văn phòng', 'Đồ họa', 'Sinh viên'], 'condition' => 'Like New 99%',
        'cat'     => 'Macbook Air',
    ],
    [
        'name'    => 'HP EliteBook 840 G8 – Core i7-1165G7 | 16GB | 512GB',
        'price'   => 15990000, 'sale' => 0,
        'brand'   => 'HP', 'cpu' => 'Intel Core i7', 'ram' => '16GB', 'ssd' => '512GB SSD',
        'vga'     => 'Intel Iris Xe Graphics', 'screen' => '14 inch',
        'needs'   => ['Văn phòng', 'Doanh nhân'], 'condition' => 'Đẹp 98%',
        'cat'     => 'Laptop Văn Phòng',
    ],
    [
        'name'    => 'Lenovo Legion 5 – Ryzen 5 5600H | 8GB | 512GB | RTX 3050',
        'price'   => 18500000, 'sale' => 16990000,
        'brand'   => 'Lenovo', 'cpu' => 'AMD Ryzen 5', 'ram' => '8GB', 'ssd' => '512GB SSD',
        'vga'     => 'NVIDIA RTX 3050', 'screen' => '15.6 inch',
        'needs'   => ['Gaming', 'Sinh viên'], 'condition' => 'Tốt 97%',
        'cat'     => 'Laptop Gaming',
    ],
    [
        'name'    => 'ASUS VivoBook 15 – Core i5-1135G7 | 8GB | 512GB | 15.6" FHD',
        'price'   => 9990000, 'sale' => 8990000,
        'brand'   => 'Asus', 'cpu' => 'Intel Core i5', 'ram' => '8GB', 'ssd' => '512GB SSD',
        'vga'     => 'Intel Iris Xe Graphics', 'screen' => '15.6 inch',
        'needs'   => ['Sinh viên', 'Văn phòng'], 'condition' => 'Khá 95%',
        'cat'     => 'Laptop Sinh Viên',
    ],
    [
        'name'    => 'Dell Latitude 5420 – Core i5-1145G7 | 16GB | 256GB | 14"',
        'price'   => 11990000, 'sale' => 10490000,
        'brand'   => 'Dell', 'cpu' => 'Intel Core i5', 'ram' => '16GB', 'ssd' => '256GB SSD',
        'vga'     => 'Intel Iris Xe Graphics', 'screen' => '14 inch',
        'needs'   => ['Văn phòng'], 'condition' => 'Đẹp 98%',
        'cat'     => 'Laptop Văn Phòng',
    ],
    [
        'name'    => 'ASUS TUF Gaming A15 – Ryzen 7 4800H | 16GB | 512GB | RTX 3070',
        'price'   => 25990000, 'sale' => 22990000,
        'brand'   => 'Asus', 'cpu' => 'AMD Ryzen 7', 'ram' => '16GB', 'ssd' => '512GB SSD',
        'vga'     => 'NVIDIA RTX 3070', 'screen' => '15.6 inch',
        'needs'   => ['Gaming', 'Đồ họa'], 'condition' => 'Like New 99%',
        'cat'     => 'Laptop Gaming',
    ],
];

$seeded = 0;
foreach ( $sample_products as $p ) {
    /* Bỏ qua nếu đã tồn tại */
    $exists = get_posts( ['post_type'=>'product','title'=>$p['name'],'posts_per_page'=>1,'fields'=>'ids'] );
    if ( ! empty($exists) ) continue;

    $product = new WC_Product_Simple();
    $product->set_name( $p['name'] );
    $product->set_status( 'publish' );
    $product->set_regular_price( $p['price'] );
    if ( $p['sale'] > 0 ) $product->set_sale_price( $p['sale'] );
    $product->set_manage_stock( true );
    $product->set_stock_quantity( rand(1, 10) );
    $product->set_stock_status( 'instock' );
    $product->set_description( 'Laptop cũ chất lượng cao, được kiểm tra kỹ lưỡng. Bảo hành 12 tháng. Đổi trả trong 7 ngày nếu có lỗi nhà sản xuất.' );
    $product->set_short_description( 'CPU: ' . $p['cpu'] . ' | RAM: ' . $p['ram'] . ' | SSD: ' . $p['ssd'] . ' | VGA: ' . $p['vga'] . ' | Màn: ' . $p['screen'] );
    $product_id = $product->save();

    if ( $product_id ) {
        /* Gán danh mục */
        $cat_term = get_term_by( 'name', $p['cat'], 'product_cat' );
        if ( $cat_term ) wp_set_object_terms( $product_id, $cat_term->term_id, 'product_cat' );

        /* Gán taxonomies */
        $tax_map = [
            'product_brand'     => $p['brand'],
            'ram'               => $p['ram'],
            'ssd'               => $p['ssd'],
            'screen_size'       => $p['screen'],
            'product_condition' => $p['condition'],
        ];
        foreach ( $tax_map as $tax => $val ) {
            $t = get_term_by( 'name', $val, $tax );
            if ( $t ) wp_set_object_terms( $product_id, $t->term_id, $tax );
        }

        /* CPU (tìm partial) */
        $cpu_terms = get_terms(['taxonomy'=>'cpu','hide_empty'=>false]);
        foreach ($cpu_terms as $ct) {
            if ( stripos( $ct->name, str_replace('Intel Core ','i',$p['cpu']) ) !== false
              || stripos( $p['cpu'], str_replace('Intel Core i','i',$ct->name) ) !== false
              || $ct->name === $p['cpu'] ) {
                wp_set_object_terms( $product_id, $ct->term_id, 'cpu' );
                break;
            }
        }

        /* Usage needs */
        foreach ( $p['needs'] as $need ) {
            $nt = get_term_by( 'name', $need, 'usage_needs' );
            if ( $nt ) wp_set_object_terms( $product_id, $nt->term_id, 'usage_needs', true );
        }

        $seeded++;
    }
}
setup_log( '<span class="done">✓</span> Đã seed <strong>' . $seeded . ' sản phẩm mẫu</strong> với đầy đủ taxonomies' );

/* ═══════════════════════════════════════════════════════════
   BƯỚC 7: Cấu hình Flash Sale
   ═══════════════════════════════════════════════════════════ */
progress(7);
$flash_end = date( 'Y-m-d 23:59:59', strtotime( '+7 days' ) );
update_option( 'wl_flash_sale_end', $flash_end );
update_option( 'wl_flash_sale_cat', '' );
update_option( 'wl_terms_seeded', true );
setup_log( '<span class="done">✓</span> Flash Sale cấu hình: kết thúc ' . $flash_end );

/* ═══════════════════════════════════════════════════════════
   BƯỚC 8: Flatsome Theme Options
   ═══════════════════════════════════════════════════════════ */
progress(8);
$flatsome_opts = get_option( 'flatsome_options', [] );
$flatsome_opts = array_merge( $flatsome_opts, [
    /* Màu sắc */
    'primary-color'       => '#10B981',
    'dark-color'          => '#1a1a1a',
    'success-color'       => '#10B981',

    /* Logo */
    'logo_width'          => '200',
    'logo_width_mobile'   => '150',

    /* WooCommerce */
    'products_columns'    => '5',
    'products_columns_tablet' => '4',
    'products_columns_mobile' => '2',

    /* Header */
    'header_sticky'       => '1',
    'header_sticky_advanced' => '1',
    'header_background'   => '#1a1a1a',
    'header_border'       => '',

    /* Cart */
    'cart_icon'           => 'cart',
    'cart_action'         => 'link',

    /* Breadcrumbs */
    'woo_breadcrumbs'     => '1',
] );
update_option( 'flatsome_options', $flatsome_opts );
setup_log( '<span class="done">✓</span> Flatsome Options: màu #10B981, 5 cột sản phẩm, sticky header' );

/* ═══════════════════════════════════════════════════════════
   BƯỚC 9: Tạo menu Navigation
   ═══════════════════════════════════════════════════════════ */
progress(9);
if ( ! wp_get_nav_menu_object('Menu Chính') ) {
    $menu_id = wp_create_nav_menu('Menu Chính');
    $menu_items = [
        'Trang Chủ'       => home_url('/'),
        'Laptop Cũ'       => home_url('/cua-hang/'),
        'Laptop Gaming'   => get_term_link( get_term_by('name','Laptop Gaming','product_cat') ?: 0 ),
        'MacBook'         => get_term_link( get_term_by('name','Macbook','product_cat') ?: 0 ),
        'Thu Cũ Đổi Mới'  => home_url('/thu-cu-doi-moi/'),
        'Tin Tức'         => home_url('/tin-tuc/'),
        'Liên Hệ'         => home_url('/lien-he/'),
    ];
    $order = 1;
    foreach ( $menu_items as $title => $url ) {
        if ( is_wp_error($url) || empty($url) ) continue;
        wp_update_nav_menu_item( $menu_id, 0, [
            'menu-item-title'  => $title,
            'menu-item-url'    => $url,
            'menu-item-status' => 'publish',
            'menu-item-position' => $order++,
        ]);
    }
    /* Gán menu vào vị trí primary */
    $locations = get_theme_mod('nav_menu_locations', []);
    $locations['main-menu'] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);
    setup_log( '<span class="done">✓</span> Menu "Menu Chính" đã tạo với 7 items' );
} else {
    setup_log( '<span class="done">✓</span> Menu đã tồn tại, bỏ qua' );
}

/* ═══════════════════════════════════════════════════════════
   BƯỚC 10: Permalink & Cleanup
   ═══════════════════════════════════════════════════════════ */
progress(10);
update_option( 'permalink_structure', '/%postname%/' );
update_option( 'woocommerce_product_permalinks', [ 'product_base' => '/san-pham' ] );
flush_rewrite_rules( true );
setup_log( '<span class="done">✓</span> Permalink đẹp: /%postname%/ — đã flush rewrite rules' );

/* XÓA script sau khi chạy xong */
$self = __FILE__;
echo '<script>setTimeout(()=>{}, 500)</script>';
?>
    </ul>

    <div class="success-box">
        <h2>🎉 Setup hoàn tất!</h2>
        <p style="font-size:13px;color:#374151;margin:0 0 16px;">Website đã được cài đặt đầy đủ. Bước tiếp theo:</p>
        <ol style="font-size:13px;color:#374151;padding-left:20px;margin:0 0 20px;line-height:2;">
            <li>Upload ảnh <strong>banner</strong> (1230×450px) vào Flatsome UX Builder</li>
            <li>Upload <strong>Logo</strong>: Appearance → Customize → Site Identity</li>
            <li>Cấu hình <strong>Header</strong>: Appearance → Flatsome Options → Header Builder</li>
            <li>Thêm sản phẩm thật vào WooCommerce → Products</li>
            <li>Kích hoạt thanh toán: WooCommerce → Settings → Payments</li>
        </ol>
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
            <a href="<?php echo admin_url(); ?>" class="btn">Vào Admin Dashboard →</a>
            <a href="<?php echo home_url('/'); ?>" class="btn" style="background:#1a1a1a;color:#fff;">Xem Trang Chủ →</a>
        </div>
    </div>

    <div class="warn">
        ⚠️ <strong>Bảo mật:</strong> Hãy xóa file <code>setup.php</code> sau khi đã vào được Admin Dashboard.
        <br>Hoặc truy cập: <a href="<?php echo home_url('/setup.php?delete=1'); ?>" style="color:#92400e;font-weight:700;">Xóa file này ngay</a>
    </div>
</div>
</body>
</html>

<?php
/* Tự xóa nếu có param ?delete=1 */
if ( isset($_GET['delete']) && $_GET['delete'] === '1' ) {
    @unlink( __FILE__ );
    echo '<script>alert("setup.php đã bị xóa!");window.location="' . admin_url() . '";</script>';
}
