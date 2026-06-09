<?php
/**
 * Homepage Shortcodes – clone layout laptopcugiare
 * Sử dụng trong trang chủ (UX Builder hoặc Classic Editor):
 *   [wl_hero_slider]
 *   [wl_policy]
 *   [wl_flash_sale]
 *   [wl_products_by_need]
 *   [wl_news]
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ================================================================
   HELPER: render product card theo chuẩn wl-card
   ================================================================ */
function wl_render_product_card( $product_id ) {
    if ( ! function_exists( 'wc_get_product' ) ) return;
    $product = wc_get_product( $product_id );
    if ( ! $product ) return;

    $link          = get_permalink( $product_id );
    $title         = get_the_title( $product_id );
    $img           = $product->get_image( 'woocommerce_thumbnail', [ 'class' => '' ] );
    $on_sale       = $product->is_on_sale();
    $price_sale    = $product->get_sale_price();
    $price_regular = $product->get_regular_price();
    $price_current = $product->get_price();
    $rating        = $product->get_average_rating();
    $review_count  = $product->get_review_count();

    /* Discount % */
    $discount = '';
    if ( $on_sale && $price_regular > 0 ) {
        $discount = round( 100 - ( $price_sale / $price_regular * 100 ) );
    }

    /* Specs từ custom taxonomies */
    $specs = [];
    foreach ( [ 'cpu' => 'CPU', 'ram' => 'RAM', 'ssd' => 'SSD', 'vga' => 'VGA', 'screen_size' => 'Màn' ] as $tax => $label ) {
        $terms = get_the_terms( $product_id, $tax );
        if ( $terms && ! is_wp_error( $terms ) ) {
            $specs[ $label ] = $terms[0]->name;
        }
    }

    /* Tình trạng */
    $condition_terms = get_the_terms( $product_id, 'product_condition' );
    $condition = ( $condition_terms && ! is_wp_error( $condition_terms ) ) ? $condition_terms[0]->name : 'Có sẵn';
    ?>
    <div class="wl-card">
        <a href="<?php echo esc_url( $link ); ?>" class="wl-card-link" aria-label="<?php echo esc_attr( $title ); ?>"></a>

        <?php if ( $discount ) : ?>
        <span class="wl-badge-sale">-<?php echo $discount; ?>%</span>
        <?php endif; ?>

        <div class="wl-card-img"><?php echo $img; ?></div>

        <div class="wl-card-body">
            <h3 class="wl-card-name"><?php echo esc_html( $title ); ?></h3>

            <div class="wl-card-rating">
                <?php if ( $rating > 0 ) : ?>
                <span class="stars">
                    <?php echo number_format( $rating, 1 ); ?>
                    <svg width="10" height="10" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                </span>
                <span class="count">(<?php echo $review_count; ?>)</span>
                <?php endif; ?>
            </div>

            <div class="wl-card-price">
                <span class="wl-price-sale"><?php echo wc_price( $on_sale ? $price_sale : $price_current ); ?></span>
                <?php if ( $on_sale ) : ?>
                <span class="wl-price-old"><?php echo wc_price( $price_regular ); ?></span>
                <?php endif; ?>
            </div>

            <div class="wl-card-tags">
                <span class="wl-tag wl-tag-blue">Trả góp 0%</span>
                <span class="wl-tag wl-tag-green"><?php echo esc_html( $condition ); ?></span>
            </div>
        </div>

        <div class="wl-card-footer">
            <span class="wl-card-btn">Xem chi tiết</span>
        </div>

        <?php if ( ! empty( $specs ) ) : ?>
        <div class="wl-card-overlay">
            <p class="wl-overlay-title">Thông số kỹ thuật:</p>
            <ul class="wl-overlay-specs">
                <?php foreach ( $specs as $label => $val ) : ?>
                <li><span class="label"><?php echo esc_html( $label ); ?>:</span> <?php echo esc_html( $val ); ?></li>
                <?php endforeach; ?>
            </ul>
            <div class="wl-overlay-gift">
                <p class="gift-title">🎁 Quà tặng:</p>
                <p>Balo + Chuột không dây + Lót chuột</p>
            </div>
        </div>
        <?php endif; ?>
    </div>
    <?php
}

/* ================================================================
   [wl_hero_slider] – Banner chính
   Sử dụng Flatsome UX Slider nếu có, hoặc dùng Splide.js
   ================================================================ */
add_shortcode( 'wl_hero_slider', function ( $atts ) {
    /* Flatsome slider shortcode (nếu đã dùng UX Builder tạo slider) */
    /* Đây là placeholder – thay bằng shortcode Flatsome slider thực tế */
    ob_start();
    ?>
    <div class="wl-hero">
        [ux_slider timer="5000" arrows="true" bullets="true"]
        [ux_banner_slide image="BANNER_IMAGE_ID" bg_color="#1a1a1a" link="#"]
        [text_box width="50" width__sm="90"]
        <p><span style="background:#10B981;color:#000;padding:4px 12px;border-radius:999px;font-size:11px;font-weight:900;text-transform:uppercase;letter-spacing:.1em;">Khuyến mãi cực hời</span></p>
        <h2 style="font-size:2.8rem;font-weight:900;color:#fff;font-style:italic;line-height:1.1;margin-top:12px;">LAPTOP CŨ<br>GIÁ TỐT NHẤT</h2>
        <p style="color:rgba(255,255,255,.85);font-size:1rem;">Bảo hành 12 tháng · Đổi trả 7 ngày · Giao toàn quốc</p>
        [button text="MUA NGAY" style="outline" link="#" radius="99" color="rgba(255,255,255,1)" text_color="rgba(0,0,0,1)" bg_color="#fff"]
        [/text_box]
        [/ux_banner_slide]
        [/ux_slider]
    </div>
    <?php
    return ob_get_clean();
} );

/* ================================================================
   [wl_policy] – 4 cam kết
   ================================================================ */
add_shortcode( 'wl_policy', function () {
    $items = [
        [ 'icon' => '🛡️', 'title' => 'Bảo hành 12 tháng',  'desc' => 'Bảo hành tại cửa hàng, đổi mới trong 30 ngày nếu lỗi nhà sản xuất' ],
        [ 'icon' => '🔄', 'title' => 'Đổi trả 7 ngày',      'desc' => 'Không hài lòng hoàn tiền 100% trong vòng 7 ngày kể từ ngày mua' ],
        [ 'icon' => '🚚', 'title' => 'Giao hàng toàn quốc', 'desc' => 'Giao hàng nhanh 2-4h nội thành, 1-3 ngày tỉnh thành khác' ],
        [ 'icon' => '✅', 'title' => 'Máy zin 100%',        'desc' => 'Cam kết máy zin, không tân trang, không qua sửa chữa lớn' ],
    ];
    ob_start();
    echo '<div class="wl-section-wrap"><div class="wl-policy">';
    foreach ( $items as $item ) {
        echo '<div class="wl-policy-item">
            <div class="wl-policy-icon">' . $item['icon'] . '</div>
            <div class="wl-policy-text">
                <h4>' . esc_html( $item['title'] ) . '</h4>
                <p>'  . esc_html( $item['desc']  ) . '</p>
            </div>
        </div>';
    }
    echo '</div></div>';
    return ob_get_clean();
} );

/* ================================================================
   [wl_flash_sale end_time="2026-12-31 23:59:59" category="laptop-gaming"]
   ================================================================ */
add_shortcode( 'wl_flash_sale', function ( $atts ) {
    $atts = shortcode_atts( [
        'end_time' => get_option( 'wl_flash_sale_end', date( 'Y-m-d 23:59:59' ) ),
        'category' => get_option( 'wl_flash_sale_cat', '' ),
        'limit'    => 10,
    ], $atts );

    $args = [
        'post_type'      => 'product',
        'posts_per_page' => intval( $atts['limit'] ),
        'meta_query'     => [ [ 'key' => '_sale_price', 'value' => '', 'compare' => '!=' ] ],
        'orderby'        => 'date',
        'order'          => 'DESC',
    ];
    if ( $atts['category'] ) {
        $args['tax_query'] = [ [ 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => $atts['category'] ] ];
    }
    $query = new WP_Query( $args );

    ob_start();
    ?>
    <div class="wl-section-wrap wl-mb-12">
    <section class="wl-flash-sale" id="wl-flash-sale">
        <div class="wl-flash-header">
            <div style="display:flex;align-items:center;gap:16px;">
                <div class="wl-flash-icon">⚡</div>
                <div class="wl-flash-title">
                    <h2>FLASH SALE</h2>
                    <p>Giờ vàng giá sốc</p>
                </div>
            </div>
            <div class="wl-countdown">
                <span class="wl-countdown-label">Kết thúc sau:</span>
                <div class="wl-countdown-block">
                    <span class="wl-countdown-digit" id="wl-cd-h">00</span>
                    <span class="wl-countdown-sep">:</span>
                    <span class="wl-countdown-digit" id="wl-cd-m">00</span>
                    <span class="wl-countdown-sep">:</span>
                    <span class="wl-countdown-digit" id="wl-cd-s">00</span>
                </div>
            </div>
        </div>

        <div class="wl-product-grid">
            <?php
            if ( $query->have_posts() ) {
                while ( $query->have_posts() ) {
                    $query->the_post();
                    wl_render_product_card( get_the_ID() );
                }
                wp_reset_postdata();
            } else {
                /* Demo cards khi chưa có sản phẩm */
                for ( $i = 0; $i < 5; $i++ ) : ?>
                <div class="wl-card" style="min-height:320px;">
                    <div style="padding:16px;">
                        <div style="background:#f3f4f6;aspect-ratio:1;border-radius:8px;margin-bottom:12px;display:flex;align-items:center;justify-content:center;color:#9ca3af;font-size:12px;">Ảnh sản phẩm</div>
                        <div style="height:12px;background:#f3f4f6;border-radius:4px;margin-bottom:6px;"></div>
                        <div style="height:12px;background:#f3f4f6;border-radius:4px;width:70%;margin-bottom:12px;"></div>
                        <div style="height:18px;background:#d1fae5;border-radius:4px;width:50%;"></div>
                    </div>
                </div>
                <?php endfor;
            }
            ?>
        </div>
    </section>
    </div>

    <script>
    (function() {
        var end = new Date("<?php echo esc_js( $atts['end_time'] ); ?>").getTime();
        function tick() {
            var now  = Date.now();
            var diff = end - now;
            if (diff <= 0) {
                ['wl-cd-h','wl-cd-m','wl-cd-s'].forEach(function(id){
                    var el = document.getElementById(id);
                    if(el) el.textContent = '00';
                });
                return;
            }
            var h = Math.floor(diff / 3600000);
            var m = Math.floor((diff % 3600000) / 60000);
            var s = Math.floor((diff % 60000) / 1000);
            var hEl = document.getElementById('wl-cd-h');
            var mEl = document.getElementById('wl-cd-m');
            var sEl = document.getElementById('wl-cd-s');
            if(hEl) hEl.textContent = String(h).padStart(2,'0');
            if(mEl) mEl.textContent = String(m).padStart(2,'0');
            if(sEl) sEl.textContent = String(s).padStart(2,'0');
            setTimeout(tick, 1000);
        }
        tick();
    })();
    </script>
    <?php
    return ob_get_clean();
} );

/* ================================================================
   [wl_products_by_need] – Sản phẩm theo nhu cầu (Gaming, VP…)
   ================================================================ */
add_shortcode( 'wl_products_by_need', function ( $atts ) {
    $atts = shortcode_atts( [ 'limit' => 10 ], $atts );

    $usage_terms = get_terms( [
        'taxonomy'   => 'usage_needs',
        'hide_empty' => true,
        'orderby'    => 'count',
        'order'      => 'DESC',
    ] );

    if ( is_wp_error( $usage_terms ) || empty( $usage_terms ) ) {
        return '<p style="color:#9ca3af;font-size:12px;text-align:center;padding:40px 0;">Thêm sản phẩm và gán "Nhu cầu sử dụng" để hiển thị section này.</p>';
    }

    $labels = [
        'gaming'    => 'Laptop Gaming Nổi Bật',
        'van-phong' => 'Laptop Học Tập & Văn Phòng',
        'do-hoa'    => 'Laptop Đồ Họa & Thiết Kế',
        'sinh-vien' => 'Laptop Dành Cho Sinh Viên',
    ];

    ob_start();
    foreach ( $usage_terms as $term ) :
        $title = $labels[ $term->slug ] ?? $term->name;

        $product_ids = get_posts( [
            'post_type'   => 'product',
            'numberposts' => -1,
            'fields'      => 'ids',
            'tax_query'   => [ [ 'taxonomy' => 'usage_needs', 'field' => 'slug', 'terms' => $term->slug ] ],
        ] );

        $brands = ! empty( $product_ids ) ? wp_get_object_terms( $product_ids, 'product_brand' ) : [];
        $brands = is_wp_error( $brands ) ? [] : $brands;

        $loop = new WP_Query( [
            'post_type'      => 'product',
            'posts_per_page' => intval( $atts['limit'] ),
            'tax_query'      => [ [ 'taxonomy' => 'usage_needs', 'field' => 'slug', 'terms' => $term->slug ] ],
        ] );

        if ( ! $loop->have_posts() ) continue;
        ?>
        <div class="wl-section-wrap wl-product-section">
            <div class="wl-section-heading">
                <h2><?php echo esc_html( $title ); ?></h2>
                <div class="wl-brand-links">
                    <?php foreach ( array_slice( $brands, 0, 6 ) as $brand ) : ?>
                    <a href="<?php echo esc_url( get_term_link( $brand ) ); ?>">Laptop <?php echo esc_html( $brand->name ); ?></a>
                    <?php endforeach; ?>
                    <a href="<?php echo esc_url( get_term_link( $term ) ); ?>" class="wl-view-all">Xem tất cả &rsaquo;</a>
                </div>
            </div>

            <div class="wl-product-grid">
                <?php
                while ( $loop->have_posts() ) {
                    $loop->the_post();
                    wl_render_product_card( get_the_ID() );
                }
                wp_reset_postdata();
                ?>
            </div>
        </div>
    <?php
    endforeach;
    return ob_get_clean();
} );

/* ================================================================
   [wl_news limit="4"] – Tin tức công nghệ
   ================================================================ */
add_shortcode( 'wl_news', function ( $atts ) {
    $atts  = shortcode_atts( [ 'limit' => 4 ], $atts );
    $query = new WP_Query( [ 'post_type' => 'post', 'posts_per_page' => intval( $atts['limit'] ), 'post_status' => 'publish' ] );

    ob_start();
    ?>
    <div class="wl-section-wrap wl-product-section">
        <div class="wl-section-heading">
            <h2>📰 Tin Tức Công Nghệ</h2>
            <a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>" class="wl-view-all">Xem tất cả &rsaquo;</a>
        </div>

        <div class="wl-news-grid">
            <?php if ( $query->have_posts() ) :
                while ( $query->have_posts() ) : $query->the_post(); ?>
                <article class="wl-news-card">
                    <a href="<?php the_permalink(); ?>" class="wl-news-thumb" style="display:block;">
                        <?php if ( has_post_thumbnail() ) :
                            the_post_thumbnail( 'medium_large', [ 'class' => '' ] );
                        else : ?>
                            <img src="https://placehold.co/600x400/1a1a1a/10B981?text=Tin+tức" alt="">
                        <?php endif; ?>
                        <span class="wl-news-date"><?php echo get_the_date( 'd M, Y' ); ?></span>
                    </a>
                    <div class="wl-news-body">
                        <h3 class="wl-news-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p class="wl-news-excerpt"><?php echo wp_trim_words( get_the_excerpt(), 18 ); ?></p>
                        <a href="<?php the_permalink(); ?>" class="wl-news-readmore">
                            Đọc tiếp
                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </article>
            <?php endwhile; wp_reset_postdata();
            else :
                for ( $i = 1; $i <= 4; $i++ ) : ?>
                <article class="wl-news-card">
                    <div class="wl-news-thumb" style="display:block;">
                        <img src="https://placehold.co/600x400/1a1a1a/10B981?text=Tin+tức+<?php echo $i; ?>" alt="">
                        <span class="wl-news-date"><?php echo date( 'd M, Y' ); ?></span>
                    </div>
                    <div class="wl-news-body">
                        <h3 class="wl-news-title">Hướng dẫn chọn mua laptop cũ giá rẻ chất lượng cho sinh viên</h3>
                        <p class="wl-news-excerpt">Tìm hiểu cách chọn laptop cũ phù hợp với nhu cầu và ngân sách của bạn...</p>
                        <span class="wl-news-readmore">
                            Đọc tiếp
                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </span>
                    </div>
                </article>
                <?php endfor;
            endif; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
} );

/* ================================================================
   Admin: Settings cho Flash Sale
   ================================================================ */
add_action( 'admin_menu', function () {
    add_options_page( 'Cài đặt WebLaptop', 'WebLaptop', 'manage_options', 'weblaptop-settings', function () { ?>
        <div class="wrap">
            <h1>⚙️ Cài đặt WebLaptop</h1>
            <form method="post" action="options.php">
                <?php settings_fields( 'weblaptop_settings' ); do_settings_sections( 'weblaptop_settings' ); ?>
                <table class="form-table">
                    <tr>
                        <th>Flash Sale – Thời gian kết thúc</th>
                        <td><input type="datetime-local" name="wl_flash_sale_end" value="<?php echo esc_attr( get_option( 'wl_flash_sale_end', '' ) ); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th>Flash Sale – Slug danh mục</th>
                        <td><input type="text" name="wl_flash_sale_cat" value="<?php echo esc_attr( get_option( 'wl_flash_sale_cat', '' ) ); ?>" class="regular-text" placeholder="vd: laptop-gaming"><br><small>Để trống = lấy sản phẩm đang sale toàn bộ</small></td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
    <?php } );
} );

add_action( 'admin_init', function () {
    register_setting( 'weblaptop_settings', 'wl_flash_sale_end' );
    register_setting( 'weblaptop_settings', 'wl_flash_sale_cat' );
} );
