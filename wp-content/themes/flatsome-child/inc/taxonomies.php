<?php
/**
 * Custom taxonomies cho laptop cũ
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', function () {

    $taxonomies = [
        'product_brand'     => [ 'name' => 'Thương hiệu',         'plural' => 'Thương hiệu',         'slug' => 'brand'     ],
        'cpu'               => [ 'name' => 'CPU',                  'plural' => 'Dòng CPU',             'slug' => 'cpu'       ],
        'ram'               => [ 'name' => 'RAM',                  'plural' => 'Dung lượng RAM',       'slug' => 'ram'       ],
        'ssd'               => [ 'name' => 'Ổ cứng SSD',          'plural' => 'Dung lượng SSD',       'slug' => 'ssd'       ],
        'vga'               => [ 'name' => 'Card đồ họa (VGA)',    'plural' => 'Dòng VGA',             'slug' => 'vga'       ],
        'screen_size'       => [ 'name' => 'Kích thước màn hình', 'plural' => 'Kích thước màn hình',  'slug' => 'screen'    ],
        'usage_needs'       => [ 'name' => 'Nhu cầu sử dụng',     'plural' => 'Nhu cầu',              'slug' => 'nhu-cau'   ],
        'product_series'    => [ 'name' => 'Dòng sản phẩm',       'plural' => 'Dòng sản phẩm',        'slug' => 'series'    ],
        'product_condition' => [ 'name' => 'Tình trạng máy',      'plural' => 'Tình trạng',           'slug' => 'tinh-trang'],
    ];

    foreach ( $taxonomies as $slug => $args ) {
        register_taxonomy( $slug, [ 'product' ], [
            'hierarchical'      => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'show_in_rest'      => true,
            'rewrite'           => [ 'slug' => $args['slug'] ],
            'labels'            => [
                'name'          => $args['name'],
                'singular_name' => $args['name'],
                'all_items'     => 'Tất cả ' . $args['plural'],
                'edit_item'     => 'Sửa ' . $args['name'],
                'add_new_item'  => 'Thêm ' . $args['name'],
                'menu_name'     => $args['name'],
            ],
        ] );
    }
} );

/* --- Tự tạo terms mặc định khi theme kích hoạt --- */
add_action( 'after_switch_theme', function () {

    if ( get_option( 'wl_terms_seeded' ) ) return;

    $defaults = [
        'product_brand'     => [ 'Dell', 'HP', 'Lenovo', 'Asus', 'Acer', 'MSI', 'Apple', 'Samsung', 'LG' ],
        'cpu'               => [ 'Intel Core i3', 'Intel Core i5', 'Intel Core i7', 'Intel Core i9', 'AMD Ryzen 5', 'AMD Ryzen 7', 'AMD Ryzen 9', 'Apple M1', 'Apple M2', 'Apple M3' ],
        'ram'               => [ '4GB', '8GB', '12GB', '16GB', '24GB', '32GB', '64GB' ],
        'ssd'               => [ '128GB', '256GB', '512GB', '1TB', '2TB' ],
        'vga'               => [ 'Intel UHD', 'Intel Iris Xe', 'AMD Radeon', 'NVIDIA GTX 1650', 'NVIDIA RTX 3050', 'NVIDIA RTX 3060', 'NVIDIA RTX 4060', 'NVIDIA RTX 4070' ],
        'screen_size'       => [ '13.3 inch', '14 inch', '15.6 inch', '16 inch', '17.3 inch' ],
        'usage_needs'       => [ 'Văn phòng', 'Gaming', 'Đồ họa', 'Sinh viên', 'Doanh nhân', 'Lập trình' ],
        'product_condition' => [ 'New 100%', 'Like New 99%', 'Đẹp 98%', 'Tốt 97%', 'Khá 95%' ],
    ];

    foreach ( $defaults as $taxonomy => $terms ) {
        foreach ( $terms as $term ) {
            if ( ! term_exists( $term, $taxonomy ) ) {
                wp_insert_term( $term, $taxonomy );
            }
        }
    }

    update_option( 'wl_terms_seeded', true );
} );
