<?php
/**
 * Shop / Archive Product – WebLaptop
 * Layout: Sidebar filter bên trái + Grid sản phẩm 4 cột bên phải
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_term = null;
if ( is_tax() ) {
    $current_term = get_queried_object();
}
?>

<style>
/* ── Shop Layout ─────────────────────────────────────────── */
.wl-shop-wrap {
    max-width: 1230px; margin: 24px auto; padding: 0 16px;
    display: grid;
    grid-template-columns: 260px 1fr;
    gap: 24px;
    align-items: start;
}
@media (max-width: 768px) {
    .wl-shop-wrap { grid-template-columns: 1fr; }
    .wl-shop-sidebar { display: none; }
    .wl-filter-toggle { display: flex !important; }
}

/* Sidebar */
.wl-shop-sidebar { position: sticky; top: 90px; }
.wl-filter-box {
    background: #fff; border-radius: 12px; padding: 20px;
    border: 1px solid #f3f4f6; margin-bottom: 16px;
}
.wl-filter-box h3 {
    font-size: 12px; font-weight: 900; text-transform: uppercase;
    letter-spacing: .08em; color: #1a1a1a; margin: 0 0 12px;
    padding-bottom: 10px; border-bottom: 2px solid #10B981;
}
.wl-filter-list { list-style: none; padding: 0; margin: 0; }
.wl-filter-list li {
    padding: 5px 0; border-bottom: 1px solid #f9fafb;
}
.wl-filter-list li:last-child { border-bottom: none; }
.wl-filter-list a {
    font-size: 13px; color: #374151; display: flex;
    justify-content: space-between; align-items: center;
    transition: color .15s;
}
.wl-filter-list a:hover, .wl-filter-list a.active { color: #10B981; font-weight: 700; }
.wl-filter-list .count {
    font-size: 10px; background: #f3f4f6; color: #6b7280;
    padding: 1px 6px; border-radius: 10px; font-weight: 600;
}

/* Price range */
.wl-price-inputs { display: flex; gap: 8px; margin-top: 12px; }
.wl-price-inputs input {
    flex: 1; padding: 8px 10px; border: 1px solid #e5e7eb;
    border-radius: 8px; font-size: 12px; text-align: center;
}
.wl-price-btn {
    width: 100%; margin-top: 10px; padding: 9px;
    background: #10B981; color: #000; border: none;
    border-radius: 8px; font-size: 12px; font-weight: 700;
    cursor: pointer; transition: opacity .15s;
}
.wl-price-btn:hover { opacity: .85; }

/* Toolbar */
.wl-shop-toolbar {
    display: flex; align-items: center; justify-content: space-between;
    background: #fff; border-radius: 10px; padding: 12px 16px;
    border: 1px solid #f3f4f6; margin-bottom: 16px; gap: 12px;
    flex-wrap: wrap;
}
.wl-toolbar-title { font-size: 13px; font-weight: 700; color: #1a1a1a; }
.wl-toolbar-title span { color: #10B981; }
.wl-toolbar-sort select {
    font-size: 12px; padding: 6px 10px; border: 1px solid #e5e7eb;
    border-radius: 8px; background: #f9fafb; cursor: pointer;
}
.wl-filter-toggle {
    display: none; align-items: center; gap: 6px;
    background: #1a1a1a; color: #fff; padding: 8px 14px;
    border-radius: 8px; font-size: 12px; font-weight: 700;
    border: none; cursor: pointer;
}
</style>

<main id="main" style="background:#f3f4f6;padding-bottom:60px;">

    <?php /* Breadcrumb */ ?>
    <div style="background:#fff;border-bottom:1px solid #f3f4f6;">
        <div style="max-width:1230px;margin:0 auto;padding:10px 16px;">
            <?php woocommerce_breadcrumb(); ?>
        </div>
    </div>

    <div class="wl-shop-wrap">

        <!-- ── SIDEBAR FILTER ── -->
        <aside class="wl-shop-sidebar">

            <!-- Khoảng giá -->
            <div class="wl-filter-box">
                <h3>💰 Khoảng giá</h3>
                <form method="get" action="<?php echo esc_url( get_pagenum_link() ); ?>">
                    <div class="wl-price-inputs">
                        <input type="number" name="min_price" placeholder="Từ" value="<?php echo isset($_GET['min_price']) ? intval($_GET['min_price']) : ''; ?>" min="0" step="500000">
                        <input type="number" name="max_price" placeholder="Đến" value="<?php echo isset($_GET['max_price']) ? intval($_GET['max_price']) : ''; ?>" min="0" step="500000">
                    </div>
                    <button type="submit" class="wl-price-btn">Lọc giá</button>
                </form>
                <!-- Quick price pills -->
                <div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:10px;">
                    <?php
                    $price_ranges = [
                        'Dưới 5 triệu'     => ['max_price' => 5000000],
                        '5 – 10 triệu'     => ['min_price' => 5000000, 'max_price' => 10000000],
                        '10 – 15 triệu'    => ['min_price' => 10000000, 'max_price' => 15000000],
                        '15 – 20 triệu'    => ['min_price' => 15000000, 'max_price' => 20000000],
                        'Trên 20 triệu'    => ['min_price' => 20000000],
                    ];
                    $current_url = strtok( $_SERVER['REQUEST_URI'], '?' );
                    foreach ( $price_ranges as $label => $params ) {
                        $url = add_query_arg( $params, $current_url );
                        echo '<a href="' . esc_url($url) . '" style="font-size:11px;padding:4px 10px;border:1px solid #e5e7eb;border-radius:20px;color:#374151;white-space:nowrap;transition:all .15s;" onmouseover="this.style.borderColor=\'#10B981\';this.style.color=\'#10B981\'" onmouseout="this.style.borderColor=\'#e5e7eb\';this.style.color=\'#374151\'">' . esc_html($label) . '</a>';
                    }
                    ?>
                </div>
            </div>

            <?php
            /* Danh sách filter theo taxonomy */
            $filter_groups = [
                [ 'tax' => 'product_brand',     'label' => '🏷️ Thương hiệu',        'icon' => '' ],
                [ 'tax' => 'usage_needs',        'label' => '🎯 Nhu cầu sử dụng',   'icon' => '' ],
                [ 'tax' => 'cpu',                'label' => '⚡ Bộ vi xử lý (CPU)',  'icon' => '' ],
                [ 'tax' => 'ram',                'label' => '🔢 RAM',                'icon' => '' ],
                [ 'tax' => 'ssd',                'label' => '💾 Ổ cứng SSD',         'icon' => '' ],
                [ 'tax' => 'vga',                'label' => '🖼️ Card đồ họa (VGA)', 'icon' => '' ],
                [ 'tax' => 'screen_size',        'label' => '📺 Kích thước màn',     'icon' => '' ],
                [ 'tax' => 'product_condition',  'label' => '✅ Tình trạng máy',     'icon' => '' ],
            ];

            foreach ( $filter_groups as $group ) :
                $terms = get_terms( [ 'taxonomy' => $group['tax'], 'hide_empty' => true ] );
                if ( is_wp_error($terms) || empty($terms) ) continue;

                $active_tax  = isset( $_GET[ 'filter_' . $group['tax'] ] ) ? $_GET[ 'filter_' . $group['tax'] ] : '';
                ?>
                <div class="wl-filter-box">
                    <h3><?php echo esc_html( $group['label'] ); ?></h3>
                    <ul class="wl-filter-list">
                        <?php foreach ( $terms as $term ) :
                            $is_active = ( $active_tax === $term->slug );
                            $param_key = 'filter_' . $group['tax'];
                            $link_url  = $is_active
                                ? remove_query_arg( $param_key )
                                : add_query_arg( $param_key, $term->slug );
                            ?>
                            <li>
                                <a href="<?php echo esc_url( $link_url ); ?>" class="<?php echo $is_active ? 'active' : ''; ?>">
                                    <?php if ($is_active) echo '<span style="color:#10B981;margin-right:4px;">✓</span>'; ?>
                                    <?php echo esc_html( $term->name ); ?>
                                    <span class="count"><?php echo $term->count; ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>

        </aside>

        <!-- ── MAIN CONTENT ── -->
        <div class="wl-shop-main">

            <!-- Toolbar -->
            <div class="wl-shop-toolbar">
                <div>
                    <p class="wl-toolbar-title">
                        <?php if ( $current_term ) echo esc_html( $current_term->name ) . ' — '; ?>
                        <span><?php woocommerce_result_count(); ?></span>
                    </p>
                </div>
                <div class="wl-toolbar-sort">
                    <?php woocommerce_catalog_ordering(); ?>
                </div>
            </div>

            <?php if ( woocommerce_product_loop() ) : ?>

                <?php woocommerce_product_loop_start(); ?>

                <div class="wl-product-grid">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <?php wc_get_template_part( 'content', 'product' ); ?>
                    <?php endwhile; ?>
                </div>

                <?php woocommerce_product_loop_end(); ?>
                <?php woocommerce_pagination(); ?>

            <?php else : ?>
                <div style="text-align:center;padding:80px 20px;background:#fff;border-radius:12px;">
                    <p style="font-size:48px;margin:0 0 12px;">😔</p>
                    <h3 style="font-size:18px;font-weight:900;color:#1a1a1a;margin:0 0 8px;">Không tìm thấy sản phẩm</h3>
                    <p style="color:#6b7280;font-size:14px;">Thử thay đổi bộ lọc hoặc <a href="<?php echo wc_get_page_permalink('shop'); ?>" style="color:#10B981;font-weight:700;">xem tất cả sản phẩm</a></p>
                </div>
            <?php endif; ?>

        </div>
    </div>
</main>

<?php
/* ── URL-based filtering hook ── */
add_action( 'woocommerce_product_query', function ( $q ) {
    $tax_map = [
        'filter_product_brand'     => 'product_brand',
        'filter_usage_needs'       => 'usage_needs',
        'filter_cpu'               => 'cpu',
        'filter_ram'               => 'ram',
        'filter_ssd'               => 'ssd',
        'filter_vga'               => 'vga',
        'filter_screen_size'       => 'screen_size',
        'filter_product_condition' => 'product_condition',
    ];

    $tax_query = $q->get( 'tax_query' ) ?: [];
    foreach ( $tax_map as $param => $taxonomy ) {
        if ( ! empty( $_GET[ $param ] ) ) {
            $tax_query[] = [
                'taxonomy' => $taxonomy,
                'field'    => 'slug',
                'terms'    => sanitize_text_field( $_GET[ $param ] ),
            ];
        }
    }
    if ( ! empty( $tax_query ) ) $q->set( 'tax_query', $tax_query );

    if ( ! empty( $_GET['min_price'] ) || ! empty( $_GET['max_price'] ) ) {
        $meta_query   = $q->get( 'meta_query' ) ?: [];
        $meta_query[] = [
            'key'     => '_price',
            'value'   => [ intval( $_GET['min_price'] ?? 0 ), intval( $_GET['max_price'] ?? 9999999999 ) ],
            'compare' => 'BETWEEN',
            'type'    => 'NUMERIC',
        ];
        $q->set( 'meta_query', $meta_query );
    }
} );

get_footer();
