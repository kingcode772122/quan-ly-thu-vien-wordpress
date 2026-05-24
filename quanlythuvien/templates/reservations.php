<?php if (!defined('ABSPATH')) exit; ?>

<div class="wrap lib-manager-wrap">
    <h1 class="wp-heading-inline">Yeu cau muon sach</h1>
    <hr class="wp-header-end">

    <div class="lib-filter-bar">
        <select id="reservation-status">
            <option value="pending">Dang cho duyet</option>
            <option value="fulfilled">Da chap nhan</option>
            <option value="rejected">Da tu choi</option>
            <option value="">Tat ca</option>
        </select>
        <button class="button" id="reload-reservations">Tai lai</button>
    </div>

    <div class="lib-table-container">
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th>Thanh vien</th>
                    <th>Sach</th>
                    <th>Ngay yeu cau</th>
                    <th>Het han</th>
                    <th>Con san</th>
                    <th>Trang thai</th>
                    <th>Hanh dong</th>
                </tr>
            </thead>
            <tbody id="reservations-body"></tbody>
        </table>
    </div>
</div>

<script>
jQuery(function($) {
    function badge(status) {
        var cls = status === 'pending' ? 'lib-badge-blue' : (status === 'fulfilled' ? 'lib-badge-green' : 'lib-badge-red');
        return '<span class="lib-badge ' + cls + '">' + escapeHtml(status) + '</span>';
    }

    function loadReservations() {
        $.post(LibAjax.url, {
            action: 'lib_action',
            lib_action: 'get_reservations',
            nonce: LibAjax.nonce,
            status: $('#reservation-status').val()
        }, function(res) {
            if (!res.success) {
                $('#reservations-body').html('<tr><td colspan="7">Loi: ' + escapeHtml(res.data) + '</td></tr>');
                return;
            }
            var html = '';
            $.each(res.data.reservations || [], function(i, r) {
                var actions = '';
                if (r.status === 'pending') {
                    actions = '<button class="button button-small button-primary approve-reservation" data-id="' + r.id + '">Chap nhan</button> ' +
                              '<button class="button button-small reject-reservation" data-id="' + r.id + '">Tu choi</button>';
                } else if (r.loan_id) {
                    actions = 'Phieu #' + r.loan_id;
                }
                html += '<tr>' +
                    '<td>' + escapeHtml(r.member_name) + '<br><small>' + escapeHtml(r.card_number || '') + '</small></td>' +
                    '<td>' + escapeHtml(r.book_title) + '</td>' +
                    '<td>' + escapeHtml(r.reserved_at) + '</td>' +
                    '<td>' + escapeHtml(r.expires_at || '') + '</td>' +
                    '<td>' + escapeHtml(r.available_copies) + '</td>' +
                    '<td>' + badge(r.status) + '</td>' +
                    '<td>' + actions + '</td>' +
                    '</tr>';
            });
            $('#reservations-body').html(html || '<tr><td colspan="7">Khong co yeu cau nao</td></tr>');
        });
    }

    $(document).on('click', '.approve-reservation', function() {
        if (!confirm('Chap nhan yeu cau va tao phieu muon?')) return;
        $.post(LibAjax.url, {
            action: 'lib_action',
            lib_action: 'approve_reservation',
            nonce: LibAjax.nonce,
            reservation_id: $(this).data('id')
        }, function(res) {
            alert(res.success ? res.data.message : 'Loi: ' + res.data);
            loadReservations();
        });
    });

    $(document).on('click', '.reject-reservation', function() {
        var reason = prompt('Nhap ly do tu choi:', '');
        if (reason === null) return;
        $.post(LibAjax.url, {
            action: 'lib_action',
            lib_action: 'reject_reservation',
            nonce: LibAjax.nonce,
            reservation_id: $(this).data('id'),
            reason: reason
        }, function(res) {
            alert(res.success ? res.data.message : 'Loi: ' + res.data);
            loadReservations();
        });
    });

    $('#reservation-status, #reload-reservations').on('change click', loadReservations);
    loadReservations();
});
</script>
