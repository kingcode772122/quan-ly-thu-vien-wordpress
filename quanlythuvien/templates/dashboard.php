<?php
/**
 * Template: Dashboard
 */
global $wpdb;

// Kiểm tra kết nối
$test = $wpdb->get_results("SELECT COUNT(*) as total FROM wp_lib_books");
echo '<div class="notice notice-info"><p>';
if ($wpdb->last_error) {
    echo '❌ Lỗi database: ' . $wpdb->last_error;
} else {
    echo '✅ Kết nối thành công! Số sách: ' . $wpdb->get_var("SELECT COUNT(*) FROM wp_lib_books");
}
echo '</p></div>';
if (!defined('ABSPATH')) exit;

$stats = LibDB::get_dashboard_stats();
?>

<div class="wrap lib-manager-wrap">
    <h1 class="wp-heading-inline">📊 Tổng quan Thư viện</h1>
    <hr class="wp-header-end">

    <div class="lib-stats-grid">
        <div class="lib-stat-card blue">
            <div class="label">Tổng số sách</div>
            <div class="value"><?php echo number_format($stats['total_books']); ?></div>
            <div class="sub"><?php echo number_format($stats['total_copies']); ?> bản sao</div>
        </div>
        <div class="lib-stat-card green">
            <div class="label">Thành viên hoạt động</div>
            <div class="value"><?php echo number_format($stats['active_members']); ?></div>
            <div class="sub">/ <?php echo number_format($stats['total_members']); ?> tổng</div>
        </div>
        <div class="lib-stat-card accent">
            <div class="label">Đang được mượn</div>
            <div class="value"><?php echo $stats['active_loans']; ?></div>
            <div class="sub">Còn <?php echo $stats['available_copies']; ?> sách trống</div>
        </div>
        <div class="lib-stat-card red">
            <div class="label">Quá hạn trả</div>
            <div class="value"><?php echo $stats['overdue_loans']; ?></div>
            <div class="sub">Tiền phạt: <?php echo number_format($stats['total_fines']); ?>đ</div>
        </div>
    </div>

    <div class="lib-two-columns">
        <div class="lib-card">
            <h3>Top 5 sách được mượn nhiều nhất</h3>
            <table class="wp-list-table widefat fixed striped">
                <thead><tr><th>Tên sách</th><th>Lượt mượn</th></tr></thead>
                <tbody>
                    <?php foreach ($stats['top_books'] as $book): ?>
                    <tr>
                        <td><?php echo esc_html($book['title']); ?></td>
                        <td><?php echo $book['borrow_count']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="lib-card">
            <h3>Hoạt động gần đây</h3>
            <table class="wp-list-table widefat fixed striped">
                <thead><tr><th>Thành viên</th><th>Sách</th><th>Ngày mượn</th></tr></thead>
                <tbody>
                    <?php foreach ($stats['recent_activity'] as $act): ?>
                    <tr>
                        <td><?php echo esc_html($act['full_name']); ?></td>
                        <td><?php echo esc_html($act['book_title']); ?></td>
                        <td><?php echo $act['loan_date']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.lib-manager-wrap { padding: 20px; background: #f0f0f1; }
.lib-stats-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 20px; margin-bottom: 30px; }
.lib-stat-card { background: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
.lib-stat-card .label { font-size: 13px; color: #666; margin-bottom: 8px; }
.lib-stat-card .value { font-size: 32px; font-weight: 600; }
.lib-stat-card .sub { font-size: 12px; color: #888; margin-top: 6px; }
.lib-stat-card.blue .value { color: #2271b1; }
.lib-stat-card.green .value { color: #00a32a; }
.lib-stat-card.accent .value { color: #f0a100; }
.lib-stat-card.red .value { color: #d63638; }
.lib-two-columns { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
.lib-card { background: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
.lib-card h3 { margin-top: 0; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #eee; }
</style>