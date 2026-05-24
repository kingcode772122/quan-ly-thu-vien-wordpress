<?php if (!defined('ABSPATH')) exit; ?>

<div class="wrap lib-manager-wrap">
    <h1 class="wp-heading-inline">⚙️ Cài đặt hệ thống</h1>
    <hr class="wp-header-end">

    <div class="lib-two-columns">
        <div class="lib-card">
            <h3>Thông tin thư viện</h3>
            <form id="lib-settings-form">
                <div class="lib-form-group"><label>Tên thư viện</label><input type="text" name="library_name" id="library_name" class="regular-text"></div>
                <div class="lib-form-group"><label>Địa chỉ</label><input type="text" name="library_address" id="library_address" style="width:100%"></div>
                <div class="lib-form-group"><label>Email</label><input type="email" name="library_email" id="library_email" class="regular-text"></div>
                <div class="lib-form-group"><label>Điện thoại</label><input type="text" name="library_phone" id="library_phone" class="regular-text"></div>
                <button type="submit" class="button button-primary">Lưu thông tin</button>
            </form>
        </div>

        <div class="lib-card">
            <h3>Chính sách mượn sách</h3>
            <form id="lib-policy-form">
                <div class="lib-form-group"><label>Số ngày mượn tối đa</label><input type="number" name="loan_period_days" id="loan_period_days" class="small-text"></div>
                <div class="lib-form-group"><label>Số sách tối đa (sinh viên)</label><input type="number" name="max_books_student" id="max_books_student" class="small-text"></div>
                <div class="lib-form-group"><label>Số sách tối đa (giáo viên)</label><input type="number" name="max_books_teacher" id="max_books_teacher" class="small-text"></div>
                <div class="lib-form-group"><label>Số sách tối đa (cá nhân)</label><input type="number" name="max_books_public" id="max_books_public" class="small-text"></div>
                <div class="lib-form-group"><label>Phí phạt mỗi ngày (VNĐ)</label><input type="number" name="fine_per_day" id="fine_per_day" class="small-text"></div>
                <div class="lib-form-group"><label>Số lần gia hạn tối đa</label><input type="number" name="max_renewals" id="max_renewals" class="small-text"></div>
                <button type="submit" class="button button-primary">Lưu chính sách</button>
            </form>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // Load settings
    $.post(LibAjax.url, {action:'lib_action', lib_action:'get_settings', nonce:LibAjax.nonce}, function(res) {
        if(res.success && res.data) {
            $('#library_name').val(res.data.library_name || '');
            $('#library_address').val(res.data.library_address || '');
            $('#library_email').val(res.data.library_email || '');
            $('#library_phone').val(res.data.library_phone || '');
            $('#loan_period_days').val(res.data.loan_period_days || '14');
            $('#max_books_student').val(res.data.max_books_student || '5');
            $('#max_books_teacher').val(res.data.max_books_teacher || '7');
            $('#max_books_public').val(res.data.max_books_public || '3');
            $('#fine_per_day').val(res.data.fine_per_day || '2000');
            $('#max_renewals').val(res.data.max_renewals || '2');
        }
    });

    $('#lib-settings-form').on('submit', function(e) {
        e.preventDefault();
        $.post(LibAjax.url, {
            action: 'lib_action',
            lib_action: 'save_settings',
            nonce: LibAjax.nonce,
            library_name: $('#library_name').val(),
            library_address: $('#library_address').val(),
            library_email: $('#library_email').val(),
            library_phone: $('#library_phone').val()
        }, function(res) {
            if(res.success) alert('Đã lưu thông tin thư viện!');
            else alert('Lỗi: ' + res.data);
        });
    });

    $('#lib-policy-form').on('submit', function(e) {
        e.preventDefault();
        $.post(LibAjax.url, {
            action: 'lib_action',
            lib_action: 'save_settings',
            nonce: LibAjax.nonce,
            loan_period_days: $('#loan_period_days').val(),
            max_books_student: $('#max_books_student').val(),
            max_books_teacher: $('#max_books_teacher').val(),
            max_books_public: $('#max_books_public').val(),
            fine_per_day: $('#fine_per_day').val(),
            max_renewals: $('#max_renewals').val()
        }, function(res) {
            if(res.success) alert('Đã lưu chính sách mượn!');
            else alert('Lỗi: ' + res.data);
        });
    });
});
</script>