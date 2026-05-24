<?php if (!defined('ABSPATH')) exit; ?>

<div class="wrap lib-manager-wrap">
    <h1 class="wp-heading-inline">🏷️ Thể loại sách</h1>
    <button class="page-title-action" onclick="openCatModal()">+ Thêm thể loại</button>
    <hr class="wp-header-end">

    <div class="lib-table-container">
        <table class="wp-list-table widefat fixed striped">
            <thead><tr><th>ID</th><th>Tên thể loại</th><th>Slug</th><th>Mô tả</th><th>Số sách</th><th>Hành động</th></tr></thead>
            <tbody id="categories-body"></tbody>
        </table>
    </div>
</div>

<div id="cat-modal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:#fff; width:500px; border-radius:8px; padding:20px;">
        <h2>Thêm thể loại mới</h2>
        <form id="lib-add-cat-form">
            <div class="lib-form-group"><label>Tên thể loại *</label><input type="text" name="name" required style="width:100%"></div>
            <div class="lib-form-group"><label>Mô tả</label><textarea name="description" rows="3" style="width:100%"></textarea></div>
            <div class="lib-form-group"><label>Thứ tự sắp xếp</label><input type="number" name="sort_order" value="0"></div>
            <div class="lib-form-actions" style="margin-top:15px">
                <button type="submit" class="button button-primary">Lưu</button>
                <button type="button" class="button" onclick="closeCatModal()">Hủy</button>
            </div>
        </form>
    </div>
</div>

<script>
function openCatModal() { document.getElementById('cat-modal').style.display = 'flex'; }
function closeCatModal() { document.getElementById('cat-modal').style.display = 'none'; }

jQuery(document).ready(function($) {
    function loadCategories() {
        $.post(LibAjax.url, {action:'lib_action', lib_action:'get_categories', nonce:LibAjax.nonce}, function(res) {
            if(res.success && res.data.categories) {
                var html = '';
                $.each(res.data.categories, function(i,c) {
                    html += '<tr>' +
                        '<td>' + c.id + '</td>' +
                        '<td><strong>' + escapeHtml(c.name) + '</strong></td>' +
                        '<td>' + escapeHtml(c.slug) + '</td>' +
                        '<td>' + escapeHtml(c.description || '-') + '</td>' +
                        '<td>' + c.book_count + '</td>' +
                        '<td><button class="button button-small button-link-delete" onclick="deleteCat(' + c.id + ')">Xóa</button></td>' +
                        '</tr>';
                });
                $('#categories-body').html(html);
            }
        });
    }

    $('#lib-add-cat-form').on('submit', function(e) {
        e.preventDefault();
        $.post(LibAjax.url, {
            action: 'lib_action',
            lib_action: 'add_category',
            nonce: LibAjax.nonce,
            name: $('input[name="name"]').val(),
            description: $('textarea[name="description"]').val(),
            sort_order: $('input[name="sort_order"]').val()
        }, function(res) {
            if(res.success) { alert('Thêm thành công!'); closeCatModal(); loadCategories(); $('#lib-add-cat-form')[0].reset(); }
            else alert('Lỗi: ' + res.data);
        });
    });

    window.deleteCat = function(id) {
        if(confirm('Xóa thể loại này?')) {
            alert('Chức năng đang phát triển');
        }
    };

    window.editCat = function(id) {
        var name = prompt('Tên thể loại mới');
        if (!name) return;
        $.post(LibAjax.url, {action:'lib_action', lib_action:'update_category', id:id, name:name, description:'', sort_order:0, nonce:LibAjax.nonce}, function(res) {
            if(res.success) { alert(res.data.message); loadCategories(); }
            else alert('Lỗi: ' + res.data);
        });
    };

    window.deleteCat = function(id) {
        if(confirm('Xóa thể loại này?')) {
            $.post(LibAjax.url, {action:'lib_action', lib_action:'delete_category', id:id, nonce:LibAjax.nonce}, function(res) {
                if(res.success) { alert(res.data.message); loadCategories(); }
                else alert('Lỗi: ' + res.data);
            });
        }
    };

    loadCategories();
});
</script>
