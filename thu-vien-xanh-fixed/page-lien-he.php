<?php
/**
 * Template Name: Trang Liên Hệ
 */
defined('ABSPATH') || exit;
get_header();
global $wpdb;
$settings = [];
$rows = $wpdb->get_results("SELECT setting_key, setting_value FROM wp_lib_settings", ARRAY_A);
foreach ($rows as $r) $settings[$r['setting_key']] = $r['setting_value'];
$lib_name    = $settings['library_name']    ?? 'Thư Viện Xanh';
$lib_address = $settings['library_address'] ?? '';
$lib_phone   = $settings['library_phone']   ?? '';
$lib_email   = $settings['library_email']   ?? '';
$sent = false; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tvx_contact_nonce'])) {
    if (!wp_verify_nonce($_POST['tvx_contact_nonce'], 'tvx_contact')) {
        $err = 'Lỗi bảo mật, vui lòng thử lại.';
    } else {
        $name    = sanitize_text_field($_POST['contact_name'] ?? '');
        $email   = sanitize_email($_POST['contact_email'] ?? '');
        $subject = sanitize_text_field($_POST['contact_subject'] ?? 'Liên hệ từ website');
        $message = sanitize_textarea_field($_POST['contact_message'] ?? '');
        if (!$name || !$email || !$message) {
            $err = 'Vui lòng điền đầy đủ thông tin.';
        } elseif (!is_email($email)) {
            $err = 'Email không hợp lệ.';
        } else {
            $to = $lib_email ?: get_option('admin_email');
            $headers = ['Content-Type: text/html; charset=UTF-8', "Reply-To: $name <$email>"];
            $body = "<p><b>Họ tên:</b> $name</p><p><b>Email:</b> $email</p><p><b>Nội dung:</b><br>$message</p>";
            wp_mail($to, "[Thư Viện] $subject", $body, $headers);
            $sent = true;
        }
    }
}
?>
<section class="tvx-page-hero" style="background:linear-gradient(135deg,#1a3a5c 0%,#1b5e20 100%);padding:60px 0;margin-bottom:40px;">
    <div class="tvx-container" style="text-align:center;color:#fff;">
        <h1 style="font-size:2.5rem;margin:0 0 12px;">✉️ Liên Hệ</h1>
        <p style="opacity:.85;"><?= esc_html($lib_name) ?></p>
    </div>
</section>
<div class="tvx-container" style="max-width:1000px;margin:0 auto 60px;">
    <div style="display:grid;grid-template-columns:1fr 1.5fr;gap:32px;">
        <!-- INFO -->
        <div>
            <div style="background:#fff;border-radius:12px;padding:28px;box-shadow:0 2px 12px rgba(0,0,0,.08);margin-bottom:20px;">
                <h3 style="color:#1a3a5c;margin-top:0;">📋 Thông tin liên hệ</h3>
                <?php if($lib_address): ?><div style="display:flex;gap:10px;margin-bottom:14px;"><span>🏠</span><span><?= esc_html($lib_address) ?></span></div><?php endif; ?>
                <?php if($lib_phone): ?><div style="display:flex;gap:10px;margin-bottom:14px;"><span>📞</span><a href="tel:<?= esc_attr($lib_phone) ?>" style="color:#2d6a4f;"><?= esc_html($lib_phone) ?></a></div><?php endif; ?>
                <?php if($lib_email): ?><div style="display:flex;gap:10px;margin-bottom:14px;"><span>✉️</span><a href="mailto:<?= esc_attr($lib_email) ?>" style="color:#2d6a4f;"><?= esc_html($lib_email) ?></a></div><?php endif; ?>
                <div style="display:flex;gap:10px;margin-bottom:14px;"><span>🕐</span><span>T2–T6: 7:30 – 17:00<br>T7: 7:30 – 12:00</span></div>
            </div>
            <div style="background:#e8f5e9;border-radius:12px;padding:20px;">
                <h4 style="color:#1b5e20;margin-top:0;">🚀 Truy cập nhanh</h4>
                <a href="<?= esc_url(tvx_library_url()) ?>" style="display:block;color:#2d6a4f;padding:6px 0;border-bottom:1px solid #c8e6c9;">📚 Tra cứu sách</a>
                <a href="<?= esc_url(get_permalink(get_page_by_path('gioi-thieu'))) ?>" style="display:block;color:#2d6a4f;padding:6px 0;border-bottom:1px solid #c8e6c9;">ℹ️ Giới thiệu</a>
                <a href="<?= esc_url(get_permalink(get_page_by_path('noi-quy'))) ?>" style="display:block;color:#2d6a4f;padding:6px 0;">📜 Nội quy</a>
            </div>
        </div>
        <!-- FORM -->
        <div style="background:#fff;border-radius:12px;padding:32px;box-shadow:0 2px 12px rgba(0,0,0,.08);">
            <h3 style="color:#1a3a5c;margin-top:0;">💬 Gửi tin nhắn</h3>
            <?php if($sent): ?>
            <div style="background:#e8f5e9;border:1px solid #4caf50;border-radius:8px;padding:20px;text-align:center;color:#1b5e20;">
                <div style="font-size:2rem;margin-bottom:8px;">✅</div>
                <strong>Cảm ơn bạn đã liên hệ!</strong><br>Chúng tôi sẽ phản hồi trong thời gian sớm nhất.
            </div>
            <?php else: ?>
            <?php if($err): ?><div style="background:#ffebee;border:1px solid #ef9a9a;border-radius:8px;padding:12px 16px;color:#c62828;margin-bottom:16px;">⚠️ <?= esc_html($err) ?></div><?php endif; ?>
            <form method="post" action="">
                <?php wp_nonce_field('tvx_contact', 'tvx_contact_nonce'); ?>
                <div style="margin-bottom:16px;">
                    <label style="display:block;font-weight:600;margin-bottom:6px;color:#333;">Họ và tên *</label>
                    <input type="text" name="contact_name" value="<?= esc_attr($_POST['contact_name'] ?? (is_user_logged_in() ? wp_get_current_user()->display_name : '')) ?>" required style="width:100%;padding:10px 14px;border:1px solid #ddd;border-radius:8px;font-size:1rem;box-sizing:border-box;" placeholder="Nguyễn Văn A">
                </div>
                <div style="margin-bottom:16px;">
                    <label style="display:block;font-weight:600;margin-bottom:6px;color:#333;">Email *</label>
                    <input type="email" name="contact_email" value="<?= esc_attr($_POST['contact_email'] ?? (is_user_logged_in() ? wp_get_current_user()->user_email : '')) ?>" required style="width:100%;padding:10px 14px;border:1px solid #ddd;border-radius:8px;font-size:1rem;box-sizing:border-box;" placeholder="email@example.com">
                </div>
                <div style="margin-bottom:16px;">
                    <label style="display:block;font-weight:600;margin-bottom:6px;color:#333;">Chủ đề</label>
                    <select name="contact_subject" style="width:100%;padding:10px 14px;border:1px solid #ddd;border-radius:8px;font-size:1rem;box-sizing:border-box;">
                        <option value="Hỏi về mượn sách">Hỏi về mượn sách</option>
                        <option value="Đăng ký thẻ bạn đọc">Đăng ký thẻ bạn đọc</option>
                        <option value="Góp ý dịch vụ">Góp ý dịch vụ</option>
                        <option value="Báo sách hỏng / mất">Báo sách hỏng / mất</option>
                        <option value="Khác">Khác</option>
                    </select>
                </div>
                <div style="margin-bottom:20px;">
                    <label style="display:block;font-weight:600;margin-bottom:6px;color:#333;">Nội dung *</label>
                    <textarea name="contact_message" required rows="5" style="width:100%;padding:10px 14px;border:1px solid #ddd;border-radius:8px;font-size:1rem;box-sizing:border-box;resize:vertical;" placeholder="Nhập nội dung liên hệ..."><?= esc_textarea($_POST['contact_message'] ?? '') ?></textarea>
                </div>
                <button type="submit" class="tvx-btn tvx-btn-primary" style="width:100%;padding:14px;font-size:1rem;cursor:pointer;">✉️ Gửi tin nhắn</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php get_footer(); ?>
