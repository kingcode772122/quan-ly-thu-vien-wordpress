<?php if (!defined('ABSPATH')) exit; ?>

<div class="wrap lib-manager-wrap">
    <h1 class="wp-heading-inline">👥 Quản lý thành viên</h1>
    <button class="page-title-action" onclick="openMemberModal()">+ Thêm thành viên</button>
    <hr class="wp-header-end">

    <div class="lib-filter-bar">
        <input type="text" id="lib-search" placeholder="Tìm theo tên, email, mã thẻ..." class="regular-text">
        <select id="lib-type-filter">
            <option value="">Tất cả loại</option>
            <option value="student">Sinh viên</option>
            <option value="teacher">Giáo viên</option>
            <option value="staff">Nhân viên</option>
            <option value="public">Cá nhân</option>
            <option value="vip">VIP</option>
        </select>
        <select id="lib-status-filter">
            <option value="">Tất cả trạng thái</option>
            <option value="active">Hoạt động</option>
            <option value="suspended">Tạm khóa</option>
            <option value="expired">Hết hạn</option>
        </select>
        <button id="lib-search-btn" class="button">Tìm kiếm</button>
    </div>

    <div class="lib-table-container">
        <table class="wp-list-table widefat fixed striped" id="lib-members-table">
            <thead>
                <tr>
                    <th width="50">ID</th>
                    <th>Thành viên</th>
                    <th>Mã thẻ</th>
                    <th>Loại</th>
                    <th>Email</th>
                    <th>SĐT</th>
                    <th>Đang mượn</th>
                    <th>Hạn thẻ</th>
                    <th>Trạng thái</th>
                    <th width="100">Hành động</th>
                </tr>
            </thead>
            <tbody id="lib-members-body"></tbody>
        </table>
    </div>
</div>

<!-- Modal thêm thành viên -->
<div id="member-modal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:#fff; width:600px; max-height:90%; overflow:auto; border-radius:8px; padding:20px;">
        <h2>Thêm thành viên mới</h2>
        <form id="lib-add-member-form">
            <div class="lib-form-grid">
                <div class="lib-form-group full"><label>Họ tên *</label><input type="text" name="full_name" required style="width:100%"></div>
                <div class="lib-form-group"><label>Email</label><input type="email" name="email"></div>
                <div class="lib-form-group"><label>Số điện thoại</label><input type="text" name="phone"></div>
                <div class="lib-form-group"><label>Loại thành viên</label>
                    <select name="member_type">
                        <option value="student">Sinh viên</option>
                        <option value="teacher">Giáo viên</option>
                        <option value="staff">Nhân viên</option>
                        <option value="public">Cá nhân</option>
                        <option value="vip">VIP</option>
                    </select>
                </div>
                <div class="lib-form-group"><label>CCCD/CMND</label><input type="text" name="id_card"></div>
                <div class="lib-form-group"><label>Ngày sinh</label><input type="date" name="birth_date"></div>
                <div class="lib-form-group full"><label>Địa chỉ</label><input type="text" name="address" style="width:100%"></div>
                <div class="lib-form-group"><label>Khoa/Phòng ban</label><input type="text" name="department"></div>
                <div class="lib-form-group"><label>Mã sinh viên (nếu có)</label><input type="text" name="student_id"></div>
            </div>
            <div class="lib-form-actions" style="margin-top:15px">
                <button type="submit" class="button button-primary">Lưu</button>
                <button type="button" class="button" onclick="closeMemberModal()">Hủy</button>
            </div>
        </form>
    </div>
</div>

<script>
function openMemberModal() { document.getElementById('member-modal').style.display = 'flex'; }
function closeMemberModal() { document.getElementById('member-modal').style.display = 'none'; }

jQuery(document).ready(function($) {
    var editingMemberId = 0;
    function loadMembers() {
        $('#lib-members-body').html('<tr><td colspan="10">Đang tải...</td></tr>');
        $.post(LibAjax.url, {
            action: 'lib_action',
            lib_action: 'get_members',
            nonce: LibAjax.nonce,
            search: $('#lib-search').val(),
            member_type: $('#lib-type-filter').val(),
            status: $('#lib-status-filter').val()
        }, function(res) {
            if (res.success && res.data.members) {
                var html = '';
                $.each(res.data.members, function(i, m) {
                    var statusClass = m.status === 'active' ? 'green' : (m.status === 'suspended' ? 'red' : 'gray');
                    html += '<tr>' +
                        '<td>' + m.id + '</td>' +
                        '<td><strong>' + escapeHtml(m.full_name) + '</strong></td>' +
                        '<td>' + escapeHtml(m.card_number) + '</td>' +
                        '<td>' + escapeHtml(m.member_type) + '</td>' +
                        '<td>' + escapeHtml(m.email || '-') + '</td>' +
                        '<td>' + escapeHtml(m.phone || '-') + '</td>' +
                        '<td>' + m.current_borrow + '/' + m.max_borrow + '</td>' +
                        '<td>' + (m.card_expiry || '-') + '</td>' +
                        '<td><span class="lib-badge lib-badge-' + statusClass + '">' + m.status + '</span></td>' +
                        '<td><button class="button button-small" onclick="editMember(' + m.id + ')">Sửa</button> <button class="button button-small button-link-delete" onclick="deleteMember(' + m.id + ')">Xóa</button></td>' +
                        '</tr>';
                });
                $('#lib-members-body').html(html);
            } else {
                $('#lib-members-body').html('<tr><td colspan="10">Không có dữ liệu</td></tr>');
            }
        });
    }

    $('#lib-add-member-form').on('submit', function(e) {
        e.preventDefault();
        var formData = $(this).serializeArray();
        var data = { action: 'lib_action', lib_action: editingMemberId ? 'update_member' : 'add_member', id: editingMemberId, nonce: LibAjax.nonce };
        $.each(formData, function(i, f) { data[f.name] = f.value; });
        
        $.post(LibAjax.url, data, function(res) {
            if (res.success) {
                alert(res.data.message);
                closeMemberModal();
                editingMemberId = 0;
                loadMembers();
                $('#lib-add-member-form')[0].reset();
            } else {
                alert('Lỗi: ' + res.data);
            }
        });
    });

    $('#lib-search-btn').on('click', loadMembers);
    loadMembers();

    window.deleteMember = function(id) {
        if(confirm('Xóa thành viên này?')) {
            $.post(LibAjax.url, {action:'lib_action', lib_action:'delete_member', id:id, nonce:LibAjax.nonce}, function(res) {
                if(res.success) { alert('Đã xóa!'); loadMembers(); }
                else alert(res.data);
            });
        }
    };
    window.editMember = function(id) { alert('Chức năng đang phát triển. ID: ' + id); };
    window.editMember = function(id) {
        $.post(LibAjax.url, {action:'lib_action', lib_action:'get_member', id:id, nonce:LibAjax.nonce}, function(res) {
            if(!res.success || !res.data.member) { alert(res.data || 'Không tìm thấy thành viên'); return; }
            var m = res.data.member;
            editingMemberId = id;
            $.each(m, function(key, value) {
                $('#lib-add-member-form [name="' + key + '"]').val(value);
            });
            openMemberModal();
        });
    };
});
</script>
