<?php if (!defined('ABSPATH')) exit; ?>

<div class="wrap lib-manager-wrap">
    <h1 class="wp-heading-inline">Nhà xuất bản</h1>
    <button class="page-title-action" onclick="openPublisherModal()">+ Thêm NXB</button>
    <hr class="wp-header-end">

    <div class="lib-table-container">
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr><th>ID</th><th>Tên NXB</th><th>Tên viết tắt</th><th>Địa chỉ</th><th>Điện thoại</th><th>Email</th><th>Số sách</th><th>Hành động</th></tr>
            </thead>
            <tbody id="publishers-body"></tbody>
        </table>
    </div>
</div>

<div id="publisher-modal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:#fff; width:550px; max-height:90%; overflow:auto; border-radius:8px; padding:20px;">
        <h2 id="publisher-modal-title">Thêm NXB</h2>
        <form id="lib-publisher-form">
            <div class="lib-form-grid">
                <div class="lib-form-group full"><label>Tên NXB *</label><input type="text" name="name" required style="width:100%"></div>
                <div class="lib-form-group"><label>Tên viết tắt</label><input type="text" name="short_name"></div>
                <div class="lib-form-group"><label>Điện thoại</label><input type="text" name="phone"></div>
                <div class="lib-form-group"><label>Email</label><input type="email" name="email"></div>
                <div class="lib-form-group"><label>Website</label><input type="url" name="website"></div>
                <div class="lib-form-group full"><label>Địa chỉ</label><input type="text" name="address" style="width:100%"></div>
            </div>
            <div class="lib-form-actions" style="margin-top:15px">
                <button type="submit" class="button button-primary">Lưu</button>
                <button type="button" class="button" onclick="closePublisherModal()">Hủy</button>
            </div>
        </form>
    </div>
</div>

<script>
function openPublisherModal() { document.getElementById('publisher-modal').style.display = 'flex'; }
function closePublisherModal() { document.getElementById('publisher-modal').style.display = 'none'; }

jQuery(document).ready(function($) {
    var publishersById = {};
    var editingPublisherId = 0;

    function escapeHtml(str) {
        return String(str || '').replace(/[&<>]/g, function(m){ return {'&':'&amp;','<':'&lt;','>':'&gt;'}[m]; });
    }

    function loadPublishers() {
        $('#publishers-body').html('<tr><td colspan="8">Đang tải...</td></tr>');
        $.post(LibAjax.url, {action:'lib_action', lib_action:'get_publishers', nonce:LibAjax.nonce}, function(res) {
            if(!res.success || !res.data.publishers) {
                $('#publishers-body').html('<tr><td colspan="8">Không có dữ liệu</td></tr>');
                return;
            }
            var html = '';
            publishersById = {};
            $.each(res.data.publishers, function(i,p) {
                publishersById[p.id] = p;
                html += '<tr>' +
                    '<td>' + p.id + '</td>' +
                    '<td><strong>' + escapeHtml(p.name) + '</strong></td>' +
                    '<td>' + escapeHtml(p.short_name || '-') + '</td>' +
                    '<td>' + escapeHtml(p.address || '-') + '</td>' +
                    '<td>' + escapeHtml(p.phone || '-') + '</td>' +
                    '<td>' + escapeHtml(p.email || '-') + '</td>' +
                    '<td>' + p.book_count + '</td>' +
                    '<td><button class="button button-small" onclick="editPublisher(' + p.id + ')">Sửa</button> <button class="button button-small button-link-delete" onclick="deletePublisher(' + p.id + ')">Xóa</button></td>' +
                    '</tr>';
            });
            $('#publishers-body').html(html);
        });
    }

    $('#lib-publisher-form').on('submit', function(e) {
        e.preventDefault();
        var data = { action:'lib_action', lib_action: editingPublisherId ? 'update_publisher' : 'add_publisher', id: editingPublisherId, nonce:LibAjax.nonce };
        $.each($(this).serializeArray(), function(i, f) { data[f.name] = f.value; });
        $.post(LibAjax.url, data, function(res) {
            if(res.success) { alert(res.data.message); editingPublisherId = 0; closePublisherModal(); $('#lib-publisher-form')[0].reset(); loadPublishers(); }
            else alert('Lỗi: ' + res.data);
        });
    });

    window.editPublisher = function(id) {
        var p = publishersById[id];
        if(!p) return;
        editingPublisherId = id;
        $('#publisher-modal-title').text('Sửa NXB');
        $.each(p, function(key, value) { $('#lib-publisher-form [name="' + key + '"]').val(value); });
        openPublisherModal();
    };

    window.openPublisherModal = function() {
        editingPublisherId = 0;
        $('#publisher-modal-title').text('Thêm NXB');
        $('#lib-publisher-form')[0].reset();
        document.getElementById('publisher-modal').style.display = 'flex';
    };

    window.deletePublisher = function(id) {
        if(confirm('Xóa NXB này?')) {
            $.post(LibAjax.url, {action:'lib_action', lib_action:'delete_publisher', id:id, nonce:LibAjax.nonce}, function(res) {
                if(res.success) { alert(res.data.message); loadPublishers(); }
                else alert('Lỗi: ' + res.data);
            });
        }
    };

    loadPublishers();
});
</script>
