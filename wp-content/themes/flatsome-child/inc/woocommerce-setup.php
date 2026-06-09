<?php
/**
 * WooCommerce Configuration – WebLaptop
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Only run when WooCommerce is active
if ( ! class_exists( 'WooCommerce' ) ) return;

/* ── Tắt Flatsome's default WC columns (ta dùng wl-product-grid) ── */
add_filter( 'loop_shop_columns', fn() => 5 );
add_filter( 'loop_shop_per_page', fn() => 20, 20 );

/* ── Tắt breadcrumb WooCommerce mặc định (Flatsome tự render) ── */
// remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

/* ── Bỏ nút Add-to-cart ở grid, dùng "Xem chi tiết" ── */
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );

/* ── Tắt sale flash mặc định của WC (ta dùng badge riêng) ── */
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );

/* ── Hỗ trợ HPOS (High-Performance Order Storage) ── */
add_action( 'before_woocommerce_init', function () {
    if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
    }
} );

/* ── Thêm class CSS vào body theo context WC ── */
add_filter( 'body_class', function ( $classes ) {
    if ( is_shop() || is_product_category() || is_tax( [ 'product_brand', 'usage_needs', 'cpu', 'ram' ] ) ) {
        $classes[] = 'wl-shop-page';
    }
    if ( is_product() )  $classes[] = 'wl-product-page';
    if ( is_cart() )     $classes[] = 'wl-cart-page';
    if ( is_checkout() ) $classes[] = 'wl-checkout-page';
    return $classes;
} );

/* ── Số sao đánh giá: hiển thị tên thay vì số ── */
add_filter( 'woocommerce_product_get_rating_html', function ( $html, $rating, $count ) {
    if ( 0 < $rating ) {
        $html  = '<div class="star-rating" role="img" aria-label="' . sprintf( __( 'Rated %s out of 5', 'woocommerce' ), $rating ) . '">';
        $html .= '<span style="width:' . ( ( $rating / 5 ) * 100 ) . '%"></span></div>';
    }
    return $html;
}, 10, 3 );

/* ── Cart fragments: cập nhật số lượng giỏ hàng AJAX ── */
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
    ob_start();
    $count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
    echo '<span class="cart-count">' . $count . '</span>';
    $fragments['.cart-count'] = ob_get_clean();
    return $fragments;
} );

/* ── WooCommerce image sizes tối ưu cho product card 5 cột ── */
add_action( 'after_setup_theme', function () {
    add_image_size( 'wl-product-thumb', 300, 300, false );
    add_image_size( 'wl-product-large', 600, 600, false );
} );

/* ── Đặt thumbnail size mặc định cho WC ── */
add_filter( 'woocommerce_get_image_size_thumbnail', fn() => [
    'width'  => 300,
    'height' => 300,
    'crop'   => 0,
] );

/* ── Guest checkout ── */
add_action( 'init', function () {
    update_option( 'woocommerce_enable_guest_checkout', 'yes' );
    update_option( 'woocommerce_enable_checkout_login_reminder', 'no' );
    update_option( 'woocommerce_require_login_to_checkout', 'no' );
} );

/* ── Thêm tab "Thông số kỹ thuật" ở trang sản phẩm ── */
add_filter( 'woocommerce_product_tabs', function ( $tabs ) {
    $tabs['specs'] = [
        'title'    => 'Thông số kỹ thuật',
        'priority' => 15,
        'callback' => 'wl_product_specs_tab',
    ];
    return $tabs;
} );

function wl_product_specs_tab() {
    global $product;
    $id   = $product->get_id();
    $rows = [
        'CPU'               => 'cpu',
        'RAM'               => 'ram',
        'Ổ cứng SSD'        => 'ssd',
        'Card đồ họa'       => 'vga',
        'Màn hình'          => 'screen_size',
        'Thương hiệu'       => 'product_brand',
        'Dòng sản phẩm'     => 'product_series',
        'Nhu cầu sử dụng'   => 'usage_needs',
        'Tình trạng máy'    => 'product_condition',
    ];
    echo '<h2>Thông số kỹ thuật</h2>';
    echo '<table class="wl-specs-table" style="width:100%;border-collapse:collapse;">';
    $i = 0;
    foreach ( $rows as $label => $tax ) {
        $terms = get_the_terms( $id, $tax );
        if ( ! $terms || is_wp_error( $terms ) ) continue;
        $val  = implode( ', ', wp_list_pluck( $terms, 'name' ) );
        $bg   = $i % 2 === 0 ? '#f9fafb' : '#fff';
        echo "<tr style=\"background:$bg;\">
            <td style=\"padding:10px 16px;font-weight:700;color:#1a1a1a;width:200px;border-bottom:1px solid #f3f4f6;font-size:13px;\">$label</td>
            <td style=\"padding:10px 16px;color:#374151;font-size:13px;border-bottom:1px solid #f3f4f6;\">$val</td>
        </tr>";
        $i++;
    }
    echo '</table>';
}
