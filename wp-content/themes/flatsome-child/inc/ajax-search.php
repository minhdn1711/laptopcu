<?php
/**
 * AJAX Search – Tìm kiếm sản phẩm trực tiếp (như laptopcugiare)
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* Handler AJAX */
add_action( 'wp_ajax_wl_search',        'wl_ajax_search_handler' );
add_action( 'wp_ajax_nopriv_wl_search', 'wl_ajax_search_handler' );

function wl_ajax_search_handler() {
    $query = sanitize_text_field( $_POST['query'] ?? '' );
    if ( strlen( $query ) < 2 ) {
        wp_send_json_success( [] );
    }

    $results = new WP_Query( [
        'post_type'      => 'product',
        'posts_per_page' => 7,
        's'              => $query,
        'post_status'    => 'publish',
    ] );

    $data = [];
    while ( $results->have_posts() ) {
        $results->the_post();
        $product = wc_get_product( get_the_ID() );
        if ( ! $product ) continue;

        $img = wp_get_attachment_image_src( get_post_thumbnail_id(), 'thumbnail' );
        $data[] = [
            'url'   => get_permalink(),
            'title' => get_the_title(),
            'price' => $product->get_price_html(),
            'image' => $img ? $img[0] : wc_placeholder_img_src( 'thumbnail' ),
        ];
    }
    wp_reset_postdata();

    wp_send_json_success( $data );
}

/* Alpine.js component – Nhúng vào header qua Flatsome > Header Builder > Custom HTML */
/* Đặt đoạn code này vào Flatsome Header Builder ở ô Search */
function wl_search_html() {
    ?>
    <div x-data="wlSearch()" @click.away="results = []" style="position:relative;width:100%;max-width:580px;">
        <form action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get" style="position:relative;">
            <input type="text" name="s" x-model="q" @input.debounce.300ms="search()"
                   placeholder="Tìm kiếm laptop..."
                   style="width:100%;padding:10px 48px 10px 20px;border-radius:9999px;border:1px solid rgba(255,255,255,.15);background:rgba(255,255,255,.1);color:#fff;font-size:14px;outline:none;">
            <button type="submit" style="position:absolute;right:6px;top:50%;transform:translateY(-50%);width:34px;height:34px;border-radius:50%;background:#10B981;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;">
                <svg width="16" height="16" fill="none" stroke="#000" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
            </button>
        </form>

        <!-- Dropdown kết quả -->
        <div x-show="results.length > 0" x-cloak
             style="position:absolute;top:calc(100% + 8px);left:0;right:0;background:#fff;border-radius:16px;box-shadow:0 16px 40px rgba(0,0,0,.15);overflow:hidden;z-index:9999;">
            <template x-for="item in results" :key="item.url">
                <a :href="item.url"
                   style="display:flex;align-items:center;gap:12px;padding:10px 14px;text-decoration:none;transition:background .15s;"
                   onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background=''">
                    <img :src="item.image" style="width:48px;height:48px;object-fit:contain;border-radius:8px;background:#f3f4f6;flex-shrink:0;">
                    <div style="flex:1;min-width:0;">
                        <p x-text="item.title" style="font-size:13px;font-weight:700;color:#1a1a1a;margin:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"></p>
                        <p x-html="item.price" style="font-size:12px;font-weight:900;color:#10B981;margin:2px 0 0;"></p>
                    </div>
                </a>
            </template>
        </div>
    </div>

    <script>
    function wlSearch() {
        return {
            q: '', results: [], loading: false,
            search() {
                if (this.q.length < 2) { this.results = []; return; }
                this.loading = true;
                var fd = new FormData();
                fd.append('action', 'wl_search');
                fd.append('query', this.q);
                fetch(wlAjax, { method: 'POST', body: fd })
                    .then(r => r.json())
                    .then(d => { this.results = d.success ? d.data : []; this.loading = false; });
            }
        }
    }
    </script>
    <?php
}
