<?php
/**
 * Flatsome Child – WebLaptop
 * functions.php
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'WL_VERSION', '1.0.0' );
define( 'WL_DIR', get_stylesheet_directory() );
define( 'WL_URI', get_stylesheet_directory_uri() );

/* ----------------------------------------------------------------
   1. Enqueue parent + child styles
   ---------------------------------------------------------------- */
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style( 'flatsome-parent', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'weblaptop-child', get_stylesheet_uri(), [ 'flatsome-parent' ], WL_VERSION );

    /* Alpine.js – dùng cho search AJAX, mobile menu */
    wp_enqueue_script( 'alpinejs', 'https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js', [], '3.14.8', true );
    wp_script_add_data( 'alpinejs', 'defer', true );
} );

/* ----------------------------------------------------------------
   2. Theme support
   ---------------------------------------------------------------- */
add_action( 'after_setup_theme', function () {
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
} );

/* ----------------------------------------------------------------
   3. Include modules
   ---------------------------------------------------------------- */
require WL_DIR . '/inc/taxonomies.php';
require WL_DIR . '/inc/woocommerce-setup.php';
require WL_DIR . '/inc/customizer.php';
require WL_DIR . '/inc/shortcodes.php';
require WL_DIR . '/inc/ajax-search.php';

/* ----------------------------------------------------------------
   4. WooCommerce: bỏ sidebar mặc định Flatsome, dùng sidebar riêng
   ---------------------------------------------------------------- */
add_filter( 'flatsome_woocommerce_sidebar', '__return_false' );

/* ----------------------------------------------------------------
   5. Số sản phẩm mỗi trang: 20 (5 cột × 4 hàng)
   ---------------------------------------------------------------- */
add_filter( 'loop_shop_per_page', fn() => 20, 20 );

/* ----------------------------------------------------------------
   6. AJAX: Cập nhật số lượng giỏ hàng (fragment)
   ---------------------------------------------------------------- */
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
    $fragments['.cart-count'] = '<span class="cart-count">' . WC()->cart->get_cart_contents_count() . '</span>';
    return $fragments;
} );

/* ----------------------------------------------------------------
   7. Bỏ nút "Add to cart" ở trang shop – dùng "Xem chi tiết"
   ---------------------------------------------------------------- */
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );

/* ----------------------------------------------------------------
   8. Localize AJAX URL cho JS
   ---------------------------------------------------------------- */
add_action( 'wp_footer', function () {
    echo '<script>var wlAjax = "' . admin_url( 'admin-ajax.php' ) . '";</script>';
} );
