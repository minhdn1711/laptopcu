<?php
/**
 * Footer – WebLaptop (override Flatsome footer)
 */
?>

<footer style="background:#1a1a1a;color:#fff;margin-top:48px;">

    <!-- Policy Strip -->
    <div style="background:#10B981;padding:12px 0;">
        <div style="max-width:1230px;margin:0 auto;padding:0 16px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
            <span style="font-size:12px;font-weight:900;color:#000;">🛡️ Bảo hành 12 tháng</span>
            <span style="font-size:12px;font-weight:900;color:#000;">🔄 Đổi trả 7 ngày</span>
            <span style="font-size:12px;font-weight:900;color:#000;">✅ Máy zin 100%</span>
            <span style="font-size:12px;font-weight:900;color:#000;">🚚 Giao toàn quốc</span>
            <span style="font-size:12px;font-weight:900;color:#000;">💳 Trả góp 0%</span>
        </div>
    </div>

    <!-- Main Footer -->
    <div style="max-width:1230px;margin:0 auto;padding:48px 16px 32px;display:grid;grid-template-columns:repeat(4,1fr);gap:32px;">

        <!-- Cột 1: Thương hiệu -->
        <div>
            <?php
            $logo = get_custom_logo();
            if ( $logo ) : echo $logo;
            else : ?>
                <div style="font-size:1.4rem;font-weight:900;color:#10B981;margin-bottom:16px;">
                    🖥️ <?php bloginfo('name'); ?>
                </div>
            <?php endif; ?>
            <p style="font-size:13px;color:rgba(255,255,255,.6);line-height:1.7;margin:16px 0;">
                <?php echo esc_html( get_theme_mod('wl_footer_about', 'Chuyên mua bán laptop cũ chất lượng cao, bảo hành 12 tháng, đổi trả 7 ngày.') ); ?>
            </p>
            <!-- Social links -->
            <div style="display:flex;gap:10px;margin-top:16px;">
                <?php $fb = get_theme_mod('wl_footer_fanpage','#'); $zalo = get_theme_mod('wl_footer_zalo','#'); $yt = get_theme_mod('wl_footer_youtube',''); ?>
                <a href="<?php echo esc_url($fb); ?>" target="_blank" rel="noopener" style="width:36px;height:36px;background:rgba(255,255,255,.1);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:900;font-size:14px;text-decoration:none;">f</a>
                <a href="<?php echo esc_url($zalo); ?>" target="_blank" rel="noopener" style="width:36px;height:36px;background:rgba(255,255,255,.1);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:900;font-size:11px;text-decoration:none;">Zalo</a>
                <?php if ($yt) : ?>
                <a href="<?php echo esc_url($yt); ?>" target="_blank" rel="noopener" style="width:36px;height:36px;background:rgba(255,255,255,.1);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:900;font-size:11px;text-decoration:none;">YT</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Cột 2: Danh mục -->
        <div>
            <h4 style="font-size:12px;font-weight:900;text-transform:uppercase;letter-spacing:.1em;color:#10B981;margin:0 0 16px;">Danh mục sản phẩm</h4>
            <ul style="list-style:none;padding:0;margin:0;space-y:8px;">
                <?php
                $cats = get_terms(['taxonomy'=>'product_cat','parent'=>0,'hide_empty'=>false,'number'=>8]);
                foreach ((array)$cats as $cat) :
                    if ( is_wp_error($cat) || $cat->slug === 'uncategorized' ) continue;
                    $cat_link = get_term_link($cat);
                    if ( is_wp_error($cat_link) ) continue;
                ?>
                <li style="padding:5px 0;border-bottom:1px solid rgba(255,255,255,.05);">
                    <a href="<?php echo esc_url($cat_link); ?>" style="font-size:13px;color:rgba(255,255,255,.65);text-decoration:none;display:flex;align-items:center;gap:6px;transition:color .15s;" onmouseover="this.style.color='#10B981'" onmouseout="this.style.color='rgba(255,255,255,.65)'">
                        <span style="color:#10B981;font-size:10px;">›</span>
                        <?php echo esc_html($cat->name); ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Cột 3: Hỗ trợ -->
        <div>
            <h4 style="font-size:12px;font-weight:900;text-transform:uppercase;letter-spacing:.1em;color:#10B981;margin:0 0 16px;">Hỗ trợ khách hàng</h4>
            <ul style="list-style:none;padding:0;margin:0;">
                <?php
                $support_links = [
                    'Hướng dẫn mua hàng'  => home_url('/huong-dan-mua-hang/'),
                    'Chính sách bảo hành'  => home_url('/chinh-sach/'),
                    'Chính sách đổi trả'   => home_url('/chinh-sach/'),
                    'Thu cũ đổi mới'       => home_url('/thu-cu-doi-moi/'),
                    'Tra cứu bảo hành'     => home_url('/tra-cuu-bao-hanh/'),
                    'Hướng dẫn trả góp'    => home_url('/tra-gop/'),
                    'Câu hỏi thường gặp'   => home_url('/faq/'),
                    'Liên hệ'              => home_url('/lien-he/'),
                ];
                foreach ($support_links as $text => $url) : ?>
                <li style="padding:5px 0;border-bottom:1px solid rgba(255,255,255,.05);">
                    <a href="<?php echo esc_url($url); ?>" style="font-size:13px;color:rgba(255,255,255,.65);text-decoration:none;display:flex;align-items:center;gap:6px;" onmouseover="this.style.color='#10B981'" onmouseout="this.style.color='rgba(255,255,255,.65)'">
                        <span style="color:#10B981;font-size:10px;">›</span><?php echo esc_html($text); ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Cột 4: Liên hệ -->
        <div>
            <h4 style="font-size:12px;font-weight:900;text-transform:uppercase;letter-spacing:.1em;color:#10B981;margin:0 0 16px;">Thông tin liên hệ</h4>
            <ul style="list-style:none;padding:0;margin:0;">
                <li style="display:flex;gap:10px;margin-bottom:14px;">
                    <span style="font-size:16px;flex-shrink:0;margin-top:2px;">📍</span>
                    <span style="font-size:13px;color:rgba(255,255,255,.65);line-height:1.5;">
                        <?php echo esc_html(get_theme_mod('wl_footer_address','123 Đường ABC, Quận 1, TP.HCM')); ?>
                    </span>
                </li>
                <li style="display:flex;gap:10px;margin-bottom:14px;">
                    <span style="font-size:16px;flex-shrink:0;">📞</span>
                    <div>
                        <p style="font-size:11px;color:rgba(255,255,255,.4);margin:0;text-transform:uppercase;letter-spacing:.05em;">Hotline (8:00–21:00)</p>
                        <a href="tel:<?php echo esc_attr(get_theme_mod('wl_footer_phone','0909123456')); ?>"
                           style="font-size:1.1rem;font-weight:900;color:#10B981;text-decoration:none;letter-spacing:.05em;">
                            <?php echo esc_html(get_theme_mod('wl_footer_phone','0909.123.456')); ?>
                        </a>
                    </div>
                </li>
                <li style="display:flex;gap:10px;margin-bottom:14px;">
                    <span style="font-size:16px;flex-shrink:0;">✉️</span>
                    <a href="mailto:<?php echo esc_attr(get_theme_mod('wl_footer_email','info@weblaptop.vn')); ?>"
                       style="font-size:13px;color:rgba(255,255,255,.65);text-decoration:none;" onmouseover="this.style.color='#10B981'" onmouseout="this.style.color='rgba(255,255,255,.65)'">
                        <?php echo esc_html(get_theme_mod('wl_footer_email','info@weblaptop.vn')); ?>
                    </a>
                </li>
                <li style="display:flex;gap:10px;">
                    <span style="font-size:16px;flex-shrink:0;">🕐</span>
                    <span style="font-size:13px;color:rgba(255,255,255,.65);line-height:1.5;">
                        <?php echo esc_html(get_theme_mod('wl_footer_hours','T2–T7: 8:00–21:00 | CN: 9:00–18:00')); ?>
                    </span>
                </li>
            </ul>

            <!-- Nhãn đảm bảo -->
            <div style="margin-top:20px;padding:14px;background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.2);border-radius:10px;">
                <p style="font-size:11px;font-weight:900;color:#10B981;text-transform:uppercase;letter-spacing:.08em;margin:0 0 4px;">Đã được xác nhận</p>
                <p style="font-size:12px;color:rgba(255,255,255,.6);margin:0;">Bộ Công Thương – ĐKKD số: xxxxxxxxxx</p>
            </div>
        </div>

    </div>

    <!-- Copyright Bar -->
    <div style="border-top:1px solid rgba(255,255,255,.08);padding:16px;text-align:center;">
        <p style="font-size:12px;color:rgba(255,255,255,.4);margin:0;">
            © <?php echo date('Y'); ?> <?php bloginfo('name'); ?> — Chuyên laptop cũ uy tín.
            Thiết kế bởi <strong style="color:#10B981;">WebLaptop Team</strong>
        </p>
    </div>

</footer>

<!-- Mobile Bottom Nav (giống laptopcugiare) -->
<div style="position:fixed;bottom:0;left:0;right:0;background:#fff;border-top:1px solid #e5e7eb;padding:8px 16px;display:none;justify-content:space-between;align-items:center;z-index:999;box-shadow:0 -2px 10px rgba(0,0,0,.08);" class="wl-mobile-nav">
    <a href="<?php echo home_url('/'); ?>" style="display:flex;flex-direction:column;align-items:center;color:#6b7280;text-decoration:none;font-size:10px;font-weight:600;gap:3px;">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        Trang chủ
    </a>
    <a href="<?php echo home_url('/cua-hang/'); ?>" style="display:flex;flex-direction:column;align-items:center;color:#6b7280;text-decoration:none;font-size:10px;font-weight:600;gap:3px;">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        Danh mục
    </a>
    <?php if (class_exists('WooCommerce')) : ?>
    <a href="<?php echo wc_get_cart_url(); ?>" style="display:flex;flex-direction:column;align-items:center;color:#6b7280;text-decoration:none;font-size:10px;font-weight:600;gap:3px;position:relative;">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/></svg>
        <?php if (WC()->cart && WC()->cart->get_cart_contents_count() > 0) : ?>
        <span style="position:absolute;top:-4px;right:-4px;background:#10B981;color:#000;border-radius:50%;width:16px;height:16px;font-size:9px;font-weight:900;display:flex;align-items:center;justify-content:center;"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
        <?php endif; ?>
        Giỏ hàng
    </a>
    <?php endif; ?>
    <a href="tel:<?php echo esc_attr(str_replace('.','',get_theme_mod('wl_footer_phone','0909123456'))); ?>" style="display:flex;flex-direction:column;align-items:center;color:#10B981;text-decoration:none;font-size:10px;font-weight:700;gap:3px;">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.93 12a19.79 19.79 0 01-3.07-8.67A2 2 0 012.84 1.21h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L7.09 9a16 16 0 006.29 6.29l1.14-.95a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>
        Gọi ngay
    </a>
</div>

<style>
@media (max-width: 768px) {
    .wl-mobile-nav { display: flex !important; }
    main, body { padding-bottom: 64px; }
}
</style>

<?php wp_footer(); ?>
</body>
</html>
