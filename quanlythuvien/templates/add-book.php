<?php
if (!defined('ABSPATH')) exit;

$categories = LibDB::get_categories();
$authors = LibDB::get_authors();
$publishers = LibDB::get_publishers();
$book_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$editing = $book_id > 0;
$book = $editing ? (LibDB::get_book($book_id)['book'] ?? null) : null;
if ($editing && !$book) {
    wp_die('Không tìm thấy sách');
}
?>

<div class="wrap lib-manager-wrap">
    <h1 class="wp-heading-inline">📖 Thêm sách mới</h1>
    <a href="<?php echo admin_url('admin.php?page=lib-books'); ?>" class="page-title-action">← Quay lại</a>
    <hr class="wp-header-end">

    <div class="lib-form-card">
        <form id="lib-add-book-form" method="post">
            <div class="lib-form-grid">

                <div class="lib-form-group full">
                    <label>Tên sách *</label>
                    <input type="text" name="title" id="title" required class="regular-text" style="width:100%" value="<?php echo esc_attr($book['title'] ?? ''); ?>">
                </div>

                <div class="lib-form-group">
                    <label>ISBN</label>
                    <input type="text" name="isbn" id="isbn" class="regular-text" value="<?php echo esc_attr($book['isbn'] ?? ''); ?>">
                </div>

                <div class="lib-form-group">
                    <label>Năm xuất bản</label>
                    <input type="number" name="published_year" id="published_year" class="small-text" value="<?php echo esc_attr($book['published_year'] ?? date('Y')); ?>">
                </div>

                <div class="lib-form-group">
                    <label>Thể loại *</label>
                    <select name="category_id" id="category_id" required>
                        <option value="">-- Chọn thể loại --</option>
                        <?php foreach ($categories['categories'] as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php selected((int)($book['category_id'] ?? 0), (int)$cat['id']); ?>><?php echo esc_html($cat['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="lib-form-group">
                    <label>Nhà xuất bản</label>
                    <select name="publisher_id" id="publisher_id">
                        <option value="">-- Chọn NXB --</option>
                        <?php foreach ($publishers['publishers'] as $pub): ?>
                        <option value="<?php echo $pub['id']; ?>" <?php selected((int)($book['publisher_id'] ?? 0), (int)$pub['id']); ?>><?php echo esc_html($pub['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="lib-form-group">
                    <label>Tác giả</label>
                    <select name="author_ids[]" id="author_ids" multiple style="height:100px">
                        <?php foreach ($authors['authors'] as $author): ?>
                        <option value="<?php echo $author['id']; ?>" <?php selected(in_array((int)$author['id'], array_map('intval', $book['author_ids'] ?? []), true)); ?>><?php echo esc_html($author['full_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <small>Giữ Ctrl để chọn nhiều</small>
                </div>

                <div class="lib-form-group">
                    <label>Số lượng bản sao</label>
                    <input type="number" name="total_copies" id="total_copies" value="<?php echo esc_attr($book['total_copies'] ?? 1); ?>" min="1" class="small-text">
                </div>

                <div class="lib-form-group">
                    <label>Giá bìa (VNĐ)</label>
                    <input type="number" name="price" id="price" class="small-text" step="1000" value="<?php echo esc_attr($book['price'] ?? ''); ?>">
                </div>

                <div class="lib-form-group">
                    <label>Số trang</label>
                    <input type="number" name="pages" id="pages" class="small-text" value="<?php echo esc_attr($book['pages'] ?? ''); ?>">
                </div>

                <div class="lib-form-group">
                    <label>Ngôn ngữ</label>
                    <select name="language" id="language">
                        <option value="vi">Tiếng Việt</option>
                        <option value="en">Tiếng Anh</option>
                        <option value="fr">Tiếng Pháp</option>
                        <option value="ja">Tiếng Nhật</option>
                        <option value="ko">Tiếng Hàn</option>
                        <option value="zh">Tiếng Trung</option>
                    </select>
                </div>

                <div class="lib-form-group">
                    <label>Vị trí trên giá</label>
                    <input type="text" name="location_shelf" id="location_shelf" placeholder="VD: A-01-03" class="regular-text" value="<?php echo esc_attr($book['location_shelf'] ?? ''); ?>">
                </div>

                <!-- ẢNH BÌA -->
                <div class="lib-form-group full">
                    <label>Ảnh bìa sách (URL)</label>
                    <div style="display:flex; gap:12px; align-items:flex-start; flex-wrap:wrap;">
                        <div style="flex:1; min-width:250px;">
                            <input type="text" name="cover_image" id="cover_image"
                                class="regular-text"
                                placeholder="https://example.com/anh-bia.jpg"
                                style="width:100%; margin-bottom:8px" value="<?php echo esc_attr($book['cover_image'] ?? ''); ?>">
                            <small style="color:#666;">
                                💡 Gợi ý: Tìm ảnh bìa sách trên Google → Click chuột phải → "Sao chép địa chỉ hình ảnh" → Paste vào đây
                            </small>
                        </div>
                        <!-- PREVIEW ẢNH -->
                        <div id="img-preview-box" style="
                            width:120px; height:160px;
                            border:2px dashed #ddd; border-radius:8px;
                            display:flex; align-items:center; justify-content:center;
                            background:#f9f9f9; overflow:hidden; flex-shrink:0;
                        ">
                            <span id="img-placeholder" style="color:#999; font-size:12px; text-align:center;">
                                📷<br>Preview ảnh
                            </span>
                            <img id="img-preview" src="" alt="Preview"
                                style="display:none; width:100%; height:100%; object-fit:cover;">
                        </div>
                    </div>
                </div>

                <div class="lib-form-group full">
                    <label>Mô tả sách</label>
                    <textarea name="description" id="description" rows="5" style="width:100%"><?php echo esc_textarea($book['description'] ?? ''); ?></textarea>
                </div>

            </div>

            <div class="lib-form-actions">
                <button type="submit" class="button button-primary">💾 Lưu sách</button>
                <button type="button" class="button" onclick="window.location.href='<?php echo admin_url('admin.php?page=lib-books'); ?>'">Hủy bỏ</button>
            </div>
        </form>
    </div>
</div>

<style>
.lib-form-card {
    background: #fff;
    border-radius: 8px;
    padding: 24px;
    margin-top: 16px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.08);
}
.lib-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}
.lib-form-group { display: flex; flex-direction: column; gap: 6px; }
.lib-form-group.full { grid-column: 1 / -1; }
.lib-form-group label { font-weight: 600; font-size: 13px; color: #333; }
.lib-form-group input,
.lib-form-group select,
.lib-form-group textarea {
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 8px 10px;
    font-size: 14px;
}
.lib-form-group input:focus,
.lib-form-group select:focus,
.lib-form-group textarea:focus {
    border-color: #4A90D9;
    outline: none;
    box-shadow: 0 0 0 2px rgba(74,144,217,0.15);
}
.lib-form-actions {
    margin-top: 24px;
    display: flex;
    gap: 10px;
}
@media (max-width: 768px) {
    .lib-form-grid { grid-template-columns: 1fr; }
    .lib-form-group.full { grid-column: 1; }
}
</style>

<script>
jQuery(document).ready(function($) {
    var isEditing = <?php echo $editing ? 'true' : 'false'; ?>;
    var bookId = <?php echo (int)$book_id; ?>;

    // PREVIEW ẢNH khi nhập URL
    $('#cover_image').on('input', function() {
        var url = $(this).val().trim();
        if (url) {
            $('#img-preview').attr('src', url).show();
            $('#img-placeholder').hide();
            $('#img-preview-box').css('border', '2px solid #4A90D9');

            // Xử lý lỗi load ảnh
            $('#img-preview').on('error', function() {
                $(this).hide();
                $('#img-placeholder').show();
                $('#img-preview-box').css('border', '2px dashed #E74C3C');
            });
        } else {
            $('#img-preview').hide().attr('src', '');
            $('#img-placeholder').show();
            $('#img-preview-box').css('border', '2px dashed #ddd');
        }
    });

    // SUBMIT FORM
    $('#lib-add-book-form').on('submit', function(e) {
        e.preventDefault();

        var $btn = $(this).find('button[type="submit"]');
        $btn.text('⏳ Đang lưu...').prop('disabled', true);

        var formData = {
            action: 'lib_action',
            lib_action: isEditing ? 'update_book' : 'add_book',
            nonce: LibAjax.nonce,
            id: bookId,
            title: $('#title').val(),
            isbn: $('#isbn').val(),
            published_year: $('#published_year').val(),
            category_id: $('#category_id').val(),
            publisher_id: $('#publisher_id').val(),
            author_ids: $('#author_ids').val(),
            total_copies: $('#total_copies').val(),
            price: $('#price').val(),
            pages: $('#pages').val(),
            language: $('#language').val(),
            location_shelf: $('#location_shelf').val(),
            description: $('#description').val(),
            cover_image: $('#cover_image').val().trim()
        };

        $.post(LibAjax.url, formData, function(res) {
            if (res.success) {
                alert('✅ ' + res.data.message);
                window.location.href = '<?php echo admin_url('admin.php?page=lib-books'); ?>';
            } else {
                alert('❌ Lỗi: ' + res.data);
                $btn.text('💾 Lưu sách').prop('disabled', false);
            }
        }).fail(function() {
            alert('❌ Không thể kết nối server!');
            $btn.text('💾 Lưu sách').prop('disabled', false);
        });
    });

    if ($('#cover_image').val().trim()) {
        $('#cover_image').trigger('input');
    }
});
</script>
