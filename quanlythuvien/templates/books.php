<?php
if (!defined('ABSPATH')) exit;
?>

<div class="wrap lib-manager-wrap">
    <h1 class="wp-heading-inline">📖 Quản lý sách</h1>
    <a href="<?php echo admin_url('admin.php?page=lib-add-book'); ?>" class="page-title-action">+ Thêm sách mới</a>
    <hr class="wp-header-end">

    <div class="lib-filter-bar">
        <input type="text" id="lib-search" placeholder="Tìm kiếm sách..." class="regular-text">
        <select id="lib-category-filter">
            <option value="">Tất cả thể loại</option>
            <?php
            $cats = LibDB::get_categories();
            foreach ($cats['categories'] as $cat):
            ?>
            <option value="<?php echo $cat['id']; ?>"><?php echo esc_html($cat['name']); ?></option>
            <?php endforeach; ?>
        </select>
        <button id="lib-search-btn" class="button">Tìm kiếm</button>
    </div>

    <div class="lib-table-container">
        <table class="wp-list-table widefat fixed striped" id="lib-books-table">
            <thead>
                <tr><th width="30">ID</th><th>Tên sách</th><th>ISBN</th><th>Tác giả</th><th>Thể loại</th><th>Số lượng</th><th>Còn lại</th><th>Hành động</th></tr>
            </thead>
            <tbody id="lib-books-body">
                <tr><td colspan="8">Đang tải...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    function loadBooks() {
        $('#lib-books-body').html('<tr><td colspan="8">Đang tải...</td></tr>');
        $.post(LibAjax.url, {
            action: 'lib_action',
            lib_action: 'get_books',
            nonce: LibAjax.nonce,
            search: $('#lib-search').val(),
            category_id: $('#lib-category-filter').val()
        }, function(res) {
            if (res.success && res.data.books) {
                var html = '';
                $.each(res.data.books, function(i, b) {
                    html += '<tr>' +
                        '<td>' + b.id + '</td>' +
                        '<td><strong>' + escapeHtml(b.title) + '</strong><br><small>' + escapeHtml(b.publisher_name || '') + '</small></td>' +
                        '<td>' + escapeHtml(b.isbn || '-') + '</td>' +
                        '<td>' + escapeHtml(b.authors || '-') + '</td>' +
                        '<td>' + escapeHtml(b.category_name || '-') + '</td>' +
                        '<td>' + b.total_copies + '</td>' +
                        '<td>' + b.available_copies + '</td>' +
                        '<td><button class="button button-small" onclick="editBook(' + b.id + ')">Sửa</button> ' +
                        '<button class="button button-small button-link-delete" onclick="deleteBook(' + b.id + ')">Xóa</button></td>' +
                        '</tr>';
                });
                $('#lib-books-body').html(html);
            } else {
                $('#lib-books-body').html('<tr><td colspan="8">Không có dữ liệu</td></tr>');
            }
        });
    }

    function escapeHtml(str) { return String(str).replace(/[&<>]/g, function(m){if(m==='&') return '&amp;'; if(m==='<') return '&lt;'; if(m==='>') return '&gt;'; return m;}); }

    $('#lib-search-btn').on('click', loadBooks);
    $('#lib-search, #lib-category-filter').on('keyup change', function(e) { if(e.keyCode===13) loadBooks(); });
    loadBooks();

    window.deleteBook = function(id) {
        if(confirm('Bạn có chắc chắn muốn xóa sách này?')) {
            $.post(LibAjax.url, {action:'lib_action', lib_action:'delete_book', id:id, nonce:LibAjax.nonce}, function(res) {
                if(res.success) { alert('Đã xóa!'); loadBooks(); }
                else alert(res.data);
            });
        }
    };
    window.editBook = function(id) { alert('Chức năng đang phát triển. ID: ' + id); };
    window.editBook = function(id) {
        window.location.href = '<?php echo admin_url('admin.php?page=lib-add-book&id='); ?>' + id;
    };
});
</script>
