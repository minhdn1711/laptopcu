<?php
/**
 * Theme Customizer – WebLaptop
 * Appearance → Customize → WebLaptop Settings
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'customize_register', function ( WP_Customize_Manager $wp_customize ) {

    /* ── PANEL CHÍNH ── */
    $wp_customize->add_panel( 'wl_panel', [
        'title'    => '🏪 WebLaptop Settings',
        'priority' => 30,
    ] );

    /* ════════════════════════════════════════════
       SECTION: HEADER
    ════════════════════════════════════════════ */
    $wp_customize->add_section( 'wl_header', [
        'title'  => 'Header – Thông tin liên hệ',
        'panel'  => 'wl_panel',
    ] );

    $header_settings = [
        'wl_header_store'   => [ 'label' => 'Tên / Địa chỉ cửa hàng', 'default' => 'Hệ thống 5 cửa hàng tại HN & HCM' ],
        'wl_header_hotline' => [ 'label' => 'Số hotline', 'default' => '0909.123.456' ],
        'wl_header_badge'   => [ 'label' => 'Badge sản phẩm sẵn hàng', 'default' => '250+ Laptop sẵn hàng' ],
    ];
    foreach ( $header_settings as $id => $args ) {
        $wp_customize->add_setting( $id, [ 'default' => $args['default'], 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( $id, [
            'label'   => $args['label'],
            'section' => 'wl_header',
            'type'    => 'text',
        ] );
    }

    /* ════════════════════════════════════════════
       SECTION: HERO BANNERS (5 banner)
    ════════════════════════════════════════════ */
    $wp_customize->add_section( 'wl_banners', [
        'title'       => 'Hero Banners (Slider trang chủ)',
        'panel'       => 'wl_panel',
        'description' => 'Upload ảnh kích thước 1230×450px. Banner 1 là banner đầu tiên hiển thị.',
    ] );

    for ( $i = 1; $i <= 5; $i++ ) {
        /* Image */
        $wp_customize->add_setting( "wl_banner_{$i}_image", [ 'sanitize_callback' => 'esc_url_raw' ] );
        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "wl_banner_{$i}_image", [
            'label'   => "Banner $i – Ảnh (1230×450px)",
            'section' => 'wl_banners',
        ] ) );

        /* Title */
        $wp_customize->add_setting( "wl_banner_{$i}_title", [ 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( "wl_banner_{$i}_title", [
            'label'   => "Banner $i – Tiêu đề (IN HOA, ngắn gọn)",
            'section' => 'wl_banners',
            'type'    => 'text',
        ] );

        /* Subtitle */
        $wp_customize->add_setting( "wl_banner_{$i}_subtitle", [ 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( "wl_banner_{$i}_subtitle", [
            'label'   => "Banner $i – Mô tả ngắn",
            'section' => 'wl_banners',
            'type'    => 'text',
        ] );

        /* Button text */
        $wp_customize->add_setting( "wl_banner_{$i}_btn", [ 'default' => 'XEM NGAY', 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( "wl_banner_{$i}_btn", [
            'label'   => "Banner $i – Nút CTA",
            'section' => 'wl_banners',
            'type'    => 'text',
        ] );

        /* Link */
        $wp_customize->add_setting( "wl_banner_{$i}_link", [ 'sanitize_callback' => 'esc_url_raw' ] );
        $wp_customize->add_control( "wl_banner_{$i}_link", [
            'label'   => "Banner $i – Link đích",
            'section' => 'wl_banners',
            'type'    => 'url',
        ] );
    }

    /* ════════════════════════════════════════════
       SECTION: FLASH SALE
    ════════════════════════════════════════════ */
    $wp_customize->add_section( 'wl_flash_sale_section', [
        'title'  => 'Flash Sale – Cài đặt',
        'panel'  => 'wl_panel',
    ] );

    $wp_customize->add_setting( 'wl_flash_sale_end_time', [
        'default'           => date('Y-m-d', strtotime('+7 days')) . 'T23:59',
        'sanitize_callback' => 'sanitize_text_field',
    ] );
    $wp_customize->add_control( 'wl_flash_sale_end_time', [
        'label'   => 'Thời gian kết thúc Flash Sale',
        'section' => 'wl_flash_sale_section',
        'type'    => 'datetime-local',
    ] );

    $wp_customize->add_setting( 'wl_flash_sale_cat_slug', [
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ] );
    $wp_customize->add_control( 'wl_flash_sale_cat_slug', [
        'label'       => 'Slug danh mục Flash Sale',
        'description' => 'Để trống = lấy tất cả SP đang sale. VD: laptop-gaming',
        'section'     => 'wl_flash_sale_section',
        'type'        => 'text',
    ] );

    /* ════════════════════════════════════════════
       SECTION: FOOTER
    ════════════════════════════════════════════ */
    $wp_customize->add_section( 'wl_footer', [
        'title'  => 'Footer – Thông tin liên hệ',
        'panel'  => 'wl_panel',
    ] );

    $footer_fields = [
        'wl_footer_about'   => [ 'label' => 'Giới thiệu ngắn',         'default' => 'Chuyên mua bán laptop cũ chất lượng cao, bảo hành 12 tháng, đổi trả 7 ngày.' ],
        'wl_footer_address' => [ 'label' => 'Địa chỉ',                 'default' => '123 Đường ABC, Quận 1, TP.HCM' ],
        'wl_footer_phone'   => [ 'label' => 'Số điện thoại',           'default' => '0909.123.456' ],
        'wl_footer_email'   => [ 'label' => 'Email liên hệ',           'default' => 'info@weblaptop.vn' ],
        'wl_footer_hours'   => [ 'label' => 'Giờ làm việc',            'default' => 'T2–T7: 8:00 – 21:00 | CN: 9:00 – 18:00' ],
        'wl_footer_fanpage' => [ 'label' => 'Link Facebook Fanpage',   'default' => 'https://facebook.com/' ],
        'wl_footer_zalo'    => [ 'label' => 'Zalo OA Link',            'default' => 'https://zalo.me/' ],
        'wl_footer_youtube' => [ 'label' => 'Link YouTube',            'default' => '' ],
    ];
    foreach ( $footer_fields as $id => $args ) {
        $wp_customize->add_setting( $id, [ 'default' => $args['default'], 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( $id, [
            'label'   => $args['label'],
            'section' => 'wl_footer',
            'type'    => 'text',
        ] );
    }
} );
