<?php if (!defined('ABSPATH')) exit; ?>

<div class="wrap lib-manager-wrap">
    <h1 class="wp-heading-inline">Thong bao thanh vien</h1>
    <button class="page-title-action" id="run-due-reminders">Gui nhac sap den han</button>
    <hr class="wp-header-end">

    <div class="lib-form-card">
        <h2>Gui thong bao</h2>
        <form id="send-notification-form">
            <div class="lib-form-grid">
                <div class="lib-form-group full">
                    <label>Chon thanh vien</label>
                    <select id="notification-members" name="member_ids[]" multiple required style="min-height:140px"></select>
                </div>
                <div class="lib-form-group">
                    <label>Kenh gui</label>
                    <select id="notification-channel" name="channel">
                        <option value="email">Email</option>
                        <option value="database">Chi luu trong he thong</option>
                        <option value="both">Email va he thong</option>
                    </select>
                </div>
                <div class="lib-form-group">
                    <label>Tieu de</label>
                    <input type="text" id="notification-subject" required>
                </div>
                <div class="lib-form-group full">
                    <label>Noi dung</label>
                    <textarea id="notification-message" rows="5" required></textarea>
                </div>
            </div>
            <div class="lib-form-actions">
                <button type="submit" class="button button-primary">Gui thong bao</button>
                <button type="button" class="button" id="reload-notifications">Tai lai lich su</button>
            </div>
        </form>
    </div>

    <h2>Lich su thong bao</h2>
    <div class="lib-table-container">
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th>Thanh vien</th>
                    <th>Loai</th>
                    <th>Tieu de</th>
                    <th>Kenh</th>
                    <th>Da gui email</th>
                    <th>Ngay tao</th>
                </tr>
            </thead>
            <tbody id="notifications-body"></tbody>
        </table>
    </div>
</div>

<script>
jQuery(function($) {
    function loadMembers() {
        $.post(LibAjax.url, {action:'lib_action', lib_action:'get_members', nonce:LibAjax.nonce, status:'active'}, function(res) {
            var html = '';
            $.each((res.success && res.data.members) ? res.data.members : [], function(i, m) {
                html += '<option value="' + m.id + '">' + escapeHtml(m.full_name) + ' (' + escapeHtml(m.card_number) + ' - ' + escapeHtml(m.email || 'no email') + ')</option>';
            });
            $('#notification-members').html(html);
        });
    }

    function loadNotifications() {
        $.post(LibAjax.url, {action:'lib_action', lib_action:'get_notifications', nonce:LibAjax.nonce}, function(res) {
            if (!res.success) {
                $('#notifications-body').html('<tr><td colspan="6">Loi: ' + escapeHtml(res.data) + '</td></tr>');
                return;
            }
            var html = '';
            $.each(res.data.notifications || [], function(i, n) {
                html += '<tr>' +
                    '<td>' + escapeHtml(n.member_name) + '<br><small>' + escapeHtml(n.email || '') + '</small></td>' +
                    '<td>' + escapeHtml(n.type) + '</td>' +
                    '<td>' + escapeHtml(n.subject) + '</td>' +
                    '<td>' + escapeHtml(n.channel) + '</td>' +
                    '<td>' + (n.sent_at ? escapeHtml(n.sent_at) : '-') + '</td>' +
                    '<td>' + escapeHtml(n.created_at) + '</td>' +
                    '</tr>';
            });
            $('#notifications-body').html(html || '<tr><td colspan="6">Chua co thong bao</td></tr>');
        });
    }

    $('#send-notification-form').on('submit', function(e) {
        e.preventDefault();
        $.post(LibAjax.url, {
            action: 'lib_action',
            lib_action: 'send_notification',
            nonce: LibAjax.nonce,
            member_ids: $('#notification-members').val() || [],
            channel: $('#notification-channel').val(),
            subject: $('#notification-subject').val(),
            message: $('#notification-message').val()
        }, function(res) {
            alert(res.success ? res.data.message : 'Loi: ' + res.data);
            if (res.success) {
                $('#notification-subject').val('');
                $('#notification-message').val('');
                loadNotifications();
            }
        });
    });

    $('#run-due-reminders').on('click', function() {
        $.post(LibAjax.url, {action:'lib_action', lib_action:'run_due_reminders', nonce:LibAjax.nonce}, function(res) {
            alert(res.success ? res.data.message : 'Loi: ' + res.data);
            loadNotifications();
        });
    });

    $('#reload-notifications').on('click', loadNotifications);
    loadMembers();
    loadNotifications();
});
</script>
