<?php
/**
 * Template Name: Trang Nội Quy
 */
defined('ABSPATH') || exit;

get_header();

global $wpdb;

$settings = [];
$rows = $wpdb->get_results("SELECT setting_key, setting_value FROM wp_lib_settings", ARRAY_A);
foreach ($rows as $r) $settings[$r['setting_key']] = $r['setting_value'];

$loan_days  = $settings['loan_period_days']   ?? '14';
$max_renew  = $settings['max_renewals']       ?? '2';
$fine_day   = $settings['fine_per_day']       ?? '2000';
$max_pub    = $settings['max_books_public']   ?? '3';
$max_stu    = $settings['max_books_student']  ?? '5';
$max_tea    = $settings['max_books_teacher']  ?? '7';
?>

<section class="tvx-page-hero" style="background:linear-gradient(135deg,#1a3a5c 0%,#7b3f00 100%);padding:60px 0;margin-bottom:40px;">
    <div class="tvx-container" style="text-align:center;color:#fff;">
        <h1 style="font-size:2.5rem;margin:0 0 12px;">📜 Nội Quy Thư Viện</h1>
        <p style="opacity:.85;">Quy định dành cho bạn đọc – cập nhật từ hệ thống</p>
    </div>
</section>

<div class="tvx-container" style="max-width:900px;margin:0 auto 60px;">

    <?php if (have_posts()): the_post(); ?>
    <?php if (get_the_content()): ?>
    <div class="tvx-prose" style="line-height:1.85;font-size:1.05rem;margin-bottom:40px;">
        <?php the_content(); ?>
    </div>
    <?php endif; ?>
    <?php endif; ?>

    <!-- QUY ĐỊNH MƯỢN SÁCH TỪ DB -->
    <div style="background:#fff;border-radius:12px;padding:32px;box-shadow:0 2px 12px rgba(0,0,0,.08);margin-bottom:28px;">
        <h2 style="color:#1a3a5c;margin-top:0;border-bottom:2px solid #e8f5e9;padding-bottom:12px;">📖 I. Quy định mượn – trả sách</h2>
        <table style="width:100%;border-collapse:collapse;margin-bottom:16px;">
            <thead>
                <tr style="background:#f0f4f8;">
                    <th style="padding:10px 14px;text-align:left;border-bottom:1px solid #dee2e6;">Đối tượng</th>
                    <th style="padding:10px 14px;text-align:center;border-bottom:1px solid #dee2e6;">Số sách tối đa</th>
                    <th style="padding:10px 14px;text-align:center;border-bottom:1px solid #dee2e6;">Thời hạn mượn</th>
                </tr>
            </thead>
            <tbody>
                <tr><td style="padding:10px 14px;border-bottom:1px solid #f0f0f0;">👤 Bạn đọc phổ thông</td><td style="text-align:center;padding:10px 14px;border-bottom:1px solid #f0f0f0;"><strong><?= esc_html($max_pub) ?> cuốn</strong></td><td style="text-align:center;padding:10px 14px;border-bottom:1px solid #f0f0f0;"><?= esc_html($loan_days) ?> ngày</td></tr>
                <tr><td style="padding:10px 14px;border-bottom:1px solid #f0f0f0;">🎓 Sinh viên / Học sinh</td><td style="text-align:center;padding:10px 14px;border-bottom:1px solid #f0f0f0;"><strong><?= esc_html($max_stu) ?> cuốn</strong></td><td style="text-align:center;padding:10px 14px;border-bottom:1px solid #f0f0f0;"><?= esc_html($loan_days) ?> ngày</td></tr>
                <tr><td style="padding:10px 14px;">👨‍🏫 Giảng viên / Giáo viên</td><td style="text-align:center;padding:10px 14px;"><strong><?= esc_html($max_tea) ?> cuốn</strong></td><td style="text-align:center;padding:10px 14px;"><?= esc_html($loan_days) ?> ngày</td></tr>
            </tbody>
        </table>
        <ul style="margin:0;padding-left:20px;line-height:2;">
            <li>Được gia hạn tối đa <strong><?= esc_html($max_renew) ?> lần</strong>, mỗi lần thêm <?= esc_html($loan_days) ?> ngày</li>
            <li>Phí trễ hạn: <strong><?= number_format($fine_day) ?> đồng/ngày/cuốn</strong></li>
            <li>Sách phải trả đúng tình trạng khi mượn</li>
            <li>Sách hư hỏng hoặc mất phải bồi thường theo giá trị sách</li>
        </ul>
    </div>

    <div style="background:#fff;border-radius:12px;padding:32px;box-shadow:0 2px 12px rgba(0,0,0,.08);margin-bottom:28px;">
        <h2 style="color:#1a3a5c;margin-top:0;border-bottom:2px solid #e8f5e9;padding-bottom:12px;">🏛️ II. Nội quy trong thư viện</h2>
        <ul style="margin:0;padding-left:20px;line-height:2.2;font-size:1rem;">
            <li>Giữ yên lặng, không nói chuyện to, không sử dụng điện thoại ồn ào</li>
            <li>Không mang thức ăn, đồ uống vào khu vực đọc sách</li>
            <li>Giữ gìn vệ sinh, không vứt rác bừa bãi</li>
            <li>Không được viết, vẽ, đánh dấu hoặc xé trang sách</li>
            <li>Trả sách về đúng vị trí sau khi đọc xong</li>
            <li>Xuất trình thẻ bạn đọc khi yêu cầu của nhân viên</li>
            <li>Trang phục phù hợp, lịch sự</li>
        </ul>
    </div>

    <div style="background:#fff;border-radius:12px;padding:32px;box-shadow:0 2px 12px rgba(0,0,0,.08);margin-bottom:28px;">
        <h2 style="color:#1a3a5c;margin-top:0;border-bottom:2px solid #e8f5e9;padding-bottom:12px;">🎫 III. Đăng ký thẻ bạn đọc</h2>
        <ul style="margin:0;padding-left:20px;line-height:2.2;font-size:1rem;">
            <li>Cần có tài khoản thành viên trên hệ thống</li>
            <li>Điền đầy đủ thông tin cá nhân (họ tên, ngày sinh, địa chỉ, số điện thoại)</li>
            <li>Thẻ có hiệu lực trong 1 năm và có thể gia hạn</li>
            <li>Mỗi người chỉ được đăng ký 1 thẻ bạn đọc</li>
        </ul>
    </div>

    <div style="background:#fff3cd;border:1px solid #ffc107;border-radius:12px;padding:24px;margin-bottom:28px;">
        <h3 style="color:#856404;margin-top:0;">⚠️ Xử lý vi phạm</h3>
        <ul style="margin:0;padding-left:20px;line-height:2.2;color:#856404;">
            <li>Vi phạm lần 1: Nhắc nhở, ghi vào hồ sơ bạn đọc</li>
            <li>Vi phạm lần 2: Tạm đình chỉ quyền mượn sách 30 ngày</li>
            <li>Vi phạm lần 3: Hủy thẻ bạn đọc, cấm sử dụng dịch vụ</li>
        </ul>
    </div>

    <div style="text-align:center;margin-top:40px;">
        <a href="<?= esc_url(tvx_library_url()) ?>" class="tvx-btn tvx-btn-primary">🔍 Tra cứu & Mượn sách</a>
    </div>
</div>

<?php get_footer(); ?>
