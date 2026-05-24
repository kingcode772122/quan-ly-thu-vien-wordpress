<?php if (!defined('ABSPATH')) exit; ?>

<div class="wrap lib-manager-wrap">
    <h1 class="wp-heading-inline">💰 Quản lý phạt</h1>
    <hr class="wp-header-end">

    <div class="lib-stats-grid" style="margin-bottom:20px">
        <div class="lib-stat-card red">
            <div class="label">Chưa thu</div>
            <div class="value" id="total-pending">0</div>
        </div>
        <div class="lib-stat-card green">
            <div class="label">Đã thu tháng này</div>
            <div class="value" id="total-paid">0</div>
        </div>
    </div>

    <div class="lib-table-container">
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr><th>Thành viên</th><th>Sách</th><th>Lý do</th><th>Số tiền</th><th>Ngày tạo</th><th>Trạng thái</th><th>Hành động</th></tr>
            </thead>
            <tbody id="fines-body"></tbody>
        </table>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    function loadFines() {
        $.post(LibAjax.url, {action:'lib_action', lib_action:'get_loans', status:'returned', nonce:LibAjax.nonce}, function(res) {
            if(res.success && res.data.loans) {
                var html = '';
                var pending = 0, paid = 0;
                $.each(res.data.loans, function(i,l) {
                    if(l.fine_amount > 0) {
                        var status = l.fine_status;
                        var amount = parseFloat(l.fine_amount);
                        if(status === 'pending') pending += amount;
                        if(status === 'paid') paid += amount;
                        html += '<tr>' +
                            '<td>' + escapeHtml(l.member_name) + '</td>' +
                            '<td>' + escapeHtml(l.book_title) + '</td>' +
                            '<td>Quá hạn ' + l.overdue_days + ' ngày</td>' +
                            '<td>' + amount.toLocaleString() + 'đ</td>' +
                            '<td>' + l.return_date + '</td>' +
                            '<td><span class="lib-badge lib-badge-' + (status === 'pending' ? 'red' : 'green') + '">' + status + '</span></td>' +
                            '<td>' + (status === 'pending' ? '<button class="button button-small" onclick="payFine(' + l.id + ', ' + amount + ')">Thu phạt</button>' : 'Đã thu') + '</td>' +
                            '</tr>';
                    }
                });
                $('#fines-body').html(html || '<tr><td colspan="7">Không có khoản phạt nào</td></tr>');
                $('#total-pending').text(pending.toLocaleString() + 'đ');
                $('#total-paid').text(paid.toLocaleString() + 'đ');
            }
        });
    }

    window.payFine = function(loanId, amount) {
        var paid = prompt('Số tiền thu (VNĐ):', amount);
        if(paid && parseFloat(paid) > 0) {
            $.post(LibAjax.url, {action:'lib_action', lib_action:'pay_fine', loan_id:loanId, amount:parseFloat(paid), payment_method:'cash', nonce:LibAjax.nonce}, function(res) {
                if(res.success) { alert('Đã thu ' + parseFloat(paid).toLocaleString() + 'đ'); loadFines(); }
                else alert('Lỗi: ' + res.data);
            });
        }
    };

    loadFines();
});
</script>