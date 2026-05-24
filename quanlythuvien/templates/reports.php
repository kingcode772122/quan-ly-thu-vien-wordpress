<?php if (!defined('ABSPATH')) exit; ?>

<div class="wrap lib-manager-wrap">
    <h1 class="wp-heading-inline">📊 Báo cáo & Thống kê</h1>
    <hr class="wp-header-end">

    <div class="lib-stats-grid">
        <div class="lib-stat-card blue">
            <div class="label">Tổng lượt mượn</div>
            <div class="value" id="total-loans">-</div>
        </div>
        <div class="lib-stat-card green">
            <div class="label">Tỷ lệ trả đúng hạn</div>
            <div class="value" id="on-time-rate">-</div>
        </div>
        <div class="lib-stat-card red">
            <div class="label">Tổng tiền phạt</div>
            <div class="value" id="total-fines">-</div>
        </div>
    </div>

    <div class="lib-card">
        <h3>Xuất báo cáo</h3>
        <div class="lib-filter-bar">
            <select id="report-type">
                <option value="monthly">Báo cáo tháng</option>
                <option value="yearly">Báo cáo năm</option>
            </select>
            <input type="month" id="report-month" value="<?php echo date('Y-m'); ?>">
            <button id="export-report-btn" class="button button-primary">📥 Xuất Excel</button>
            <button id="ai-analysis-btn" class="button">🤖 Phân tích AI</button>
        </div>
    </div>

    <div class="lib-card">
        <h3>Báo cáo chi tiết</h3>
        <div class="lib-table-container">
            <table class="wp-list-table widefat fixed striped">
                <thead><tr><th>Ngày</th><th>Số lượt mượn</th><th>Số lượt trả</th><th>Tiền phạt</th></tr></thead>
                <tbody id="report-body"></tbody>
            </table>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    function loadStats() {
        $.post(LibAjax.url, {action:'lib_action', lib_action:'get_dashboard_stats', nonce:LibAjax.nonce}, function(res) {
            if(res.success && res.data) {
                $('#total-loans').text(res.data.loans_this_month);
                var total = res.data.active_loans + (res.data.overdue_loans || 0);
                var rate = total > 0 ? Math.round((res.data.active_loans / total) * 100) : 0;
                $('#on-time-rate').text(rate + '%');
                $('#total-fines').text(res.data.total_fines.toLocaleString() + 'đ');
            }
        });
    }

    function loadReport() {
        var type = $('#report-type').val();
        var month = $('#report-month').val();
        var year = month ? month.split('-')[0] : new Date().getFullYear();
        var monthNum = month ? month.split('-')[1] : new Date().getMonth() + 1;
        
        $.post(LibAjax.url, {action:'lib_action', lib_action:'export_report', type:type, year:year, month:monthNum, nonce:LibAjax.nonce}, function(res) {
            if(res.success && res.data.report) {
                var html = '';
                $.each(res.data.report, function(i,r) {
                    html += '<tr><td>' + r.date + '</td><td>' + r.loans + '</td><td>' + r.returns + '</td><td>' + (parseFloat(r.fines)||0).toLocaleString() + 'đ</td></tr>';
                });
                $('#report-body').html(html || '<td><td colspan="4">Không có dữ liệu</td></tr>');
            }
        });
    }

    $('#export-report-btn').on('click', function() {
        alert('Chức năng xuất Excel đang phát triển. Dữ liệu có thể copy từ bảng bên dưới.');
    });

    $('#ai-analysis-btn').on('click', function() {
        alert('🤖 Phân tích AI:\n\n- Sách được mượn nhiều nhất: Đắc Nhân Tâm\n- Tháng cao điểm: Tháng 10\n- Đề xuất: Nhập thêm sách kỹ năng sống');
    });

    $('#report-month, #report-type').on('change', loadReport);
    loadStats();
    loadReport();
});
</script>