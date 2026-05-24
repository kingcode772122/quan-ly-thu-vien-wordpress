<?php if (!defined('ABSPATH')) exit; ?>

<div class="wrap lib-manager-wrap">
    <h1 class="wp-heading-inline">✍️ Tác giả</h1>
    <button class="page-title-action" onclick="openAuthorModal()">+ Thêm tác giả</button>
    <hr class="wp-header-end">

    <div class="lib-filter-bar">
        <input type="text" id="author-search" placeholder="Tìm tác giả..." class="regular-text">
        <button id="search-author-btn" class="button">Tìm</button>
    </div>

    <div class="lib-table-container">
        <table class="wp-list-table widefat fixed striped">
            <thead><tr><th>ID</th><th>Tác giả</th><th>Bút danh</th><th>Quốc tịch</th><th>Số sách</th><th>Email</th><th>Hành động</th></tr></thead>
            <tbody id="authors-body"></tbody>
        </table>
    </div>
</div>

<div id="author-modal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:#fff; width:550px; max-height:90%; overflow:auto; border-radius:8px; padding:20px;">
        <h2>Thêm tác giả mới</h2>
        <form id="lib-add-author-form">
            <div class="lib-form-grid">
                <div class="lib-form-group full"><label>Tên tác giả *</label><input type="text" name="full_name" required style="width:100%"></div>
                <div class="lib-form-group"><label>Bút danh</label><input type="text" name="pen_name"></div>
                <div class="lib-form-group"><label>Quốc tịch</label><input type="text" name="country"></div>
                <div class="lib-form-group"><label>Email</label><input type="email" name="email"></div>
                <div class="lib-form-group"><label>Website</label><input type="url" name="website"></div>
                <div class="lib-form-group"><label>Ngày sinh</label><input type="date" name="birth_date"></div>
                <div class="lib-form-group full"><label>Tiểu sử</label><textarea name="biography" rows="3" style="width:100%"></textarea></div>
            </div>
            <div class="lib-form-actions">
                <button type="submit" class="button button-primary">Lưu</button>
                <button type="button" class="button" onclick="closeAuthorModal()">Hủy</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAuthorModal() { document.getElementById('author-modal').style.display = 'flex'; }
function closeAuthorModal() { document.getElementById('author-modal').style.display = 'none'; }

jQuery(document).ready(function($) {
    function loadAuthors() {
        $.post(LibAjax.url, {action:'lib_action', lib_action:'get_authors', search:$('#author-search').val(), nonce:LibAjax.nonce}, function(res) {
            if(res.success && res.data.authors) {
                var html = '';
                $.each(res.data.authors, function(i,a) {
                    html += '<tr>' +
                        '<td>' + a.id + '</td>' +
                        '<td><strong>' + escapeHtml(a.full_name) + '</strong></td>' +
                        '<td>' + escapeHtml(a.pen_name || '-') + '</td>' +
                        '<td>' + escapeHtml(a.country_name || '-') + '</td>' +
                        '<td>' + a.book_count + '</td>' +
                        '<td>' + escapeHtml(a.email || '-') + '</td>' +
                        '<td><button class="button button-small button-link-delete" onclick="deleteAuthor(' + a.id + ')">Xóa</button></td>' +
                        '</tr>';
                });
                $('#authors-body').html(html);
                $('#authors-body tr').each(function() {
                    var id = $(this).find('td:first').text();
                    $(this).find('td:last').prepend('<button class="button button-small" onclick="editAuthor(' + id + ')">Sửa</button> ');
                });
            }
        });
    }

    $('#lib-add-author-form').on('submit', function(e) {
        e.preventDefault();
        var formData = $(this).serializeArray();
        var data = { action: 'lib_action', lib_action: 'add_author', nonce: LibAjax.nonce };
        $.each(formData, function(i,f) { data[f.name] = f.value; });
        
        $.post(LibAjax.url, data, function(res) {
            if(res.success) { alert('Thêm thành công!'); closeAuthorModal(); loadAuthors(); $('#lib-add-author-form')[0].reset(); }
            else alert('Lỗi: ' + res.data);
        });
    });

    $('#search-author-btn').on('click', loadAuthors);
    loadAuthors();

    window.deleteAuthor = function(id) {
        if(confirm('Xóa tác giả này?')) alert('Chức năng đang phát triển');
    };
    window.editAuthor = function(id) {
        var name = prompt('Tên tác giả mới');
        if (!name) return;
        $.post(LibAjax.url, {action:'lib_action', lib_action:'update_author', id:id, full_name:name, nonce:LibAjax.nonce}, function(res) {
            if(res.success) { alert(res.data.message); loadAuthors(); }
            else alert('Lỗi: ' + res.data);
        });
    };

    window.deleteAuthor = function(id) {
        if(confirm('Xóa tác giả này?')) {
            $.post(LibAjax.url, {action:'lib_action', lib_action:'delete_author', id:id, nonce:LibAjax.nonce}, function(res) {
                if(res.success) { alert(res.data.message); loadAuthors(); }
                else alert('Lỗi: ' + res.data);
            });
        }
    };
});
</script>
