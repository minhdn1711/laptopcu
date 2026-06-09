<?php
/**
 * Trang Chủ – WebLaptop
 * Layout 5 sections: Hero → Cam kết → Flash Sale → Sản phẩm → Tin tức
 */
get_header();
?>

<main id="main" style="background:#f3f4f6;min-height:60vh;">

<?php /* ══════════════════════════════════════════════════════
   1. HERO SLIDER – Flatsome UX Slider
   Chỉnh sửa banner tại: WP Admin → Media (upload ảnh 1230×450)
   rồi cập nhật image_ids bên dưới.
   ══════════════════════════════════════════════════════ */ ?>

<section class="wl-hero-section" style="margin-bottom:0;">
<?php
/* Lấy banners từ theme mods (cài đặt tại Appearance → Customize → Hero Banners) */
$banners = [];
for ( $i = 1; $i <= 5; $i++ ) {
    $img  = get_theme_mod( "wl_banner_{$i}_image", '' );
    $title  = get_theme_mod( "wl_banner_{$i}_title", '' );
    $sub    = get_theme_mod( "wl_banner_{$i}_subtitle", '' );
    $btn    = get_theme_mod( "wl_banner_{$i}_btn", 'MUA NGAY' );
    $link   = get_theme_mod( "wl_banner_{$i}_link", home_url('/cua-hang/') );
    if ( $img ) $banners[] = compact('img','title','sub','btn','link');
}

/* Fallback khi chưa upload banner */
if ( empty($banners) ) {
    $banners = [
        [
            'img'   => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=1230&h=450&fit=crop',
            'title' => 'LAPTOP CŨ GIÁ TỐT NHẤT',
            'sub'   => 'Bảo hành 12 tháng · Đổi trả 7 ngày · Giao toàn quốc',
            'btn'   => 'XEM NGAY',
            'link'  => home_url('/cua-hang/'),
        ],
        [
            'img'   => 'https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=1230&h=450&fit=crop',
            'title' => 'LAPTOP GAMING CAO CẤP',
            'sub'   => 'RTX 3060 · Ryzen 7 · 16GB RAM · Giảm đến 30%',
            'btn'   => 'KHÁM PHÁ',
            'link'  => home_url('/cua-hang/?filter_usage_needs=gaming'),
        ],
        [
            'img'   => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=1230&h=450&fit=crop',
            'title' => 'MACBOOK CHÍNH HÃNG',
            'sub'   => 'MacBook Air M1 · MacBook Pro M2 · Giá từ 16 triệu',
            'btn'   => 'XEM MACBOOK',
            'link'  => home_url('/product-category/macbook/'),
        ],
    ];
}
?>

<div id="wl-hero-slider" class="splide" style="height:450px;overflow:hidden;background:#1a1a1a;">
    <div class="splide__track" style="height:100%;">
        <ul class="splide__list" style="height:100%;">
        <?php foreach ( $banners as $idx => $b ) : ?>
            <li class="splide__slide" style="position:relative;height:100%;">
                <img src="<?php echo esc_url($b['img']); ?>"
                     alt="<?php echo esc_attr($b['title']); ?>"
                     style="width:100%;height:100%;object-fit:cover;display:block;"
                     loading="<?php echo $idx === 0 ? 'eager' : 'lazy'; ?>"
                     <?php echo $idx === 0 ? 'fetchpriority="high"' : ''; ?>>
                <div style="position:absolute;inset:0;background:linear-gradient(to right,rgba(0,0,0,.65) 0%,rgba(0,0,0,.2) 60%,transparent 100%);display:flex;align-items:center;">
                    <div style="max-width:1230px;margin:0 auto;padding:0 48px;width:100%;">
                        <div style="max-width:500px;">
                            <span style="display:inline-block;background:#10B981;color:#000;padding:4px 14px;border-radius:999px;font-size:11px;font-weight:900;text-transform:uppercase;letter-spacing:.1em;margin-bottom:16px;">Khuyến mãi cực hời</span>
                            <h1 style="font-size:clamp(2rem,4vw,3rem);font-weight:900;color:#fff;font-style:italic;line-height:1.1;margin:0 0 12px;"><?php echo esc_html($b['title']); ?></h1>
                            <p style="font-size:1rem;color:rgba(255,255,255,.85);margin:0 0 24px;"><?php echo esc_html($b['sub']); ?></p>
                            <a href="<?php echo esc_url($b['link']); ?>"
                               style="display:inline-block;background:#fff;color:#000;padding:13px 32px;border-radius:999px;font-weight:900;font-size:14px;text-decoration:none;transition:background .2s;"
                               onmouseover="this.style.background='#10B981'" onmouseout="this.style.background='#fff'">
                                <?php echo esc_html($b['btn']); ?> →
                            </a>
                        </div>
                    </div>
                </div>
            </li>
        <?php endforeach; ?>
        </ul>
    </div>
</div>
</section>

<?php /* ══════════════════════════════════════════════════════
   2. CAM KẾT CHẤT LƯỢNG
   ══════════════════════════════════════════════════════ */ ?>

<div style="max-width:1230px;margin:24px auto;padding:0 16px;">
    <?php echo do_shortcode('[wl_policy]'); ?>
</div>

<?php /* ══════════════════════════════════════════════════════
   3. FLASH SALE
   ══════════════════════════════════════════════════════ */ ?>

<div style="max-width:1230px;margin:0 auto;padding:0 16px;">
    <?php echo do_shortcode('[wl_flash_sale]'); ?>
</div>

<?php /* ══════════════════════════════════════════════════════
   4. SẢN PHẨM THEO NHU CẦU (Gaming, VP, Sinh viên…)
   ══════════════════════════════════════════════════════ */ ?>

<?php echo do_shortcode('[wl_products_by_need limit="10"]'); ?>

<?php /* ══════════════════════════════════════════════════════
   5. TIN TỨC CÔNG NGHỆ
   ══════════════════════════════════════════════════════ */ ?>

<?php echo do_shortcode('[wl_news limit="4"]'); ?>

</main>

<?php /* Splide.js chỉ load ở trang chủ */ ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide-core.min.css">
<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var el = document.querySelector('#wl-hero-slider');
    if (el && typeof Splide !== 'undefined') {
        new Splide('#wl-hero-slider', {
            type      : 'loop',
            autoplay  : true,
            interval  : 5000,
            pauseOnHover: true,
            speed     : 600,
            arrows    : true,
            pagination: true,
        }).mount();
    }
});
</script>

<?php get_footer(); ?>
