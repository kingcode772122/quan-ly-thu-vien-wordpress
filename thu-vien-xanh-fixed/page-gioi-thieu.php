<?php
/**
 * Template Name: Trang Giới Thiệu
 */
defined('ABSPATH') || exit;

get_header();

global $wpdb;

// Đọc thông tin từ DB
$settings = [];
$rows = $wpdb->get_results("SELECT setting_key, setting_value FROM wp_lib_settings", ARRAY_A);
foreach ($rows as $r) $settings[$r['setting_key']] = $r['setting_value'];

$lib_name    = $settings['library_name']    ?? 'Thư Viện Xanh';
$lib_address = $settings['library_address'] ?? '123 Đường Sách, Quận 1, TP.HCM';
$lib_phone   = $settings['library_phone']   ?? '';
$lib_email   = $settings['library_email']   ?? '';
$loan_days   = $settings['loan_period_days'] ?? '14';
$max_renew   = $settings['max_renewals']    ?? '2';
$fine_day    = $settings['fine_per_day']    ?? '2000';

// Stats từ DB
$total_books   = $wpdb->get_var("SELECT COUNT(*) FROM wp_lib_books WHERE status='active'");
$total_members = $wpdb->get_var("SELECT COUNT(*) FROM wp_lib_members WHERE status='active'");
$total_loans   = $wpdb->get_var("SELECT COUNT(*) FROM wp_lib_loans");
$total_cats    = $wpdb->get_var("SELECT COUNT(*) FROM wp_lib_categories");
?>

<section class="tvx-page-hero" style="background:linear-gradient(135deg,#1a3a5c 0%,#2d6a4f 100%);padding:60px 0;margin-bottom:40px;">
    <div class="tvx-container" style="text-align:center;color:#fff;">
        <h1 style="font-size:2.5rem;margin:0 0 12px;">📚 Giới Thiệu Thư Viện</h1>
        <p style="font-size:1.1rem;opacity:.85;"><?= esc_html($lib_name) ?></p>
    </div>
</section>

<div class="tvx-container" style="max-width:960px;margin:0 auto 60px;">

    <!-- STATS -->
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:50px;">
        <?php foreach ([
            ['📚', number_format($total_books), 'Đầu sách'],
            ['👥', number_format($total_members), 'Bạn đọc'],
            ['📋', number_format($total_loans), 'Lượt mượn'],
            ['🏷️', $total_cats, 'Thể loại'],
        ] as [$icon,$num,$label]): ?>
        <div style="background:#f8f9fa;border-radius:12px;padding:28px 20px;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,.06);">
            <div style="font-size:2rem;margin-bottom:8px;"><?= $icon ?></div>
            <div style="font-size:2rem;font-weight:700;color:#1a3a5c;"><?= $num ?></div>
            <div style="color:#666;font-size:.9rem;"><?= $label ?></div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- NỘI DUNG TRANG hoặc văn bản mặc định -->
    <?php if (have_posts()): the_post(); ?>
    <?php if (get_the_content()): ?>
    <div class="tvx-prose" style="line-height:1.85;font-size:1.05rem;margin-bottom:40px;">
        <?php the_content(); ?>
    </div>
    <?php else: ?>
    <div style="background:#fff;border-radius:12px;padding:36px;box-shadow:0 2px 12px rgba(0,0,0,.08);margin-bottom:40px;">
        <h2 style="color:#1a3a5c;margin-top:0;">🌿 Về chúng tôi</h2>
        <p><?= esc_html($lib_name) ?> là hệ thống thư viện hiện đại phục vụ nhu cầu học tập, nghiên cứu và giải trí của cộng đồng. Chúng tôi cam kết mang đến không gian đọc sách thân thiện, kho tài liệu phong phú và dịch vụ mượn trả tiện lợi.</p>
        <p>Với hơn <strong><?= number_format($total_books) ?> đầu sách</strong> thuộc <strong><?= $total_cats ?> thể loại</strong> khác nhau, thư viện đáp ứng nhu cầu đa dạng từ thiếu nhi đến người lớn, từ văn học đến khoa học kỹ thuật.</p>
    </div>
    <?php endif; ?>
    <?php endif; ?>

    <!-- THÔNG TIN LIÊN HỆ + QUY ĐỊNH -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:40px;">
        <div style="background:#fff;border-radius:12px;padding:28px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
            <h3 style="color:#1a3a5c;margin-top:0;">📍 Thông tin liên hệ</h3>
            <?php if($lib_address): ?><p>🏠 <?= esc_html($lib_address) ?></p><?php endif; ?>
            <?php if($lib_phone): ?><p>📞 <a href="tel:<?= esc_attr($lib_phone) ?>"><?= esc_html($lib_phone) ?></a></p><?php endif; ?>
            <?php if($lib_email): ?><p>✉️ <a href="mailto:<?= esc_attr($lib_email) ?>"><?= esc_html($lib_email) ?></a></p><?php endif; ?>
            <p>🕐 Thứ 2 – Thứ 6: 7:30 – 17:00</p>
            <p>📅 Thứ 7: 7:30 – 12:00</p>
        </div>
        <div style="background:#fff;border-radius:12px;padding:28px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
            <h3 style="color:#1a3a5c;margin-top:0;">📋 Quy định mượn sách</h3>
            <p>📆 Thời hạn mượn: <strong><?= esc_html($loan_days) ?> ngày</strong></p>
            <p>🔄 Gia hạn tối đa: <strong><?= esc_html($max_renew) ?> lần</strong></p>
            <p>💰 Phí trễ hạn: <strong><?= number_format($fine_day) ?> đồng/ngày</strong></p>
            <p>👤 Cần có thẻ bạn đọc để mượn sách</p>
            <p><a href="<?= esc_url(get_permalink(get_page_by_path('noi-quy'))) ?>" style="color:#2d6a4f;font-weight:600;">Xem nội quy đầy đủ →</a></p>
        </div>
    </div>

    <!-- CTA -->
    <div style="text-align:center;background:linear-gradient(135deg,#e8f5e9,#e3f2fd);border-radius:16px;padding:40px;">
        <h3 style="font-size:1.5rem;color:#1a3a5c;margin-top:0;">Sẵn sàng khám phá kho sách?</h3>
        <a href="<?= esc_url(tvx_library_url()) ?>" class="tvx-btn tvx-btn-primary" style="margin-right:12px;">🔍 Tra cứu sách ngay</a>
        <a href="<?= esc_url(get_permalink(get_page_by_path('lien-he'))) ?>" class="tvx-btn tvx-btn-outline">✉️ Liên hệ chúng tôi</a>
    </div>
</div>

<?php get_footer(); ?>
