<?php if (!defined('ABSPATH')) exit; ?>

<div class="wrap lib-manager-wrap">
    <h1 class="wp-heading-inline">🔄 Mượn / Trả sách</h1>
    <button class="page-title-action" onclick="openLoanModal()">+ Tạo phiếu mượn</button>
    <hr class="wp-header-end">

    <div class="lib-tabs">
        <button class="lib-tab active" data-tab="active">📖 Đang mượn</button>
        <button class="lib-tab" data-tab="overdue">⚠️ Quá hạn</button>
        <button class="lib-tab" data-tab="history">📜 Lịch sử</button>
    </div>

    <div id="tab-active" class="lib-tab-content active">
        <div class="lib-table-container">
            <table class="wp-list-table widefat fixed striped">
                <thead><tr><th>Thành viên</th><th>Sách</th><th>Mã vạch</th><th>Ngày mượn</th><th>Hạn trả</th><th>Còn lại</th><th>Hành động</th></tr></thead>
                <tbody id="active-loans-body"></tbody>
            </table>
        </div>
    </div>

    <div id="tab-overdue" class="lib-tab-content" style="display:none">
        <div class="lib-table-container">
            <table class="wp-list-table widefat fixed striped">
                <thead><tr><th>Thành viên</th><th>Sách</th><th>Hạn trả</th><th>Trễ (ngày)</th><th>Tiền phạt</th><th>Hành động</th></tr></thead>
                <tbody id="overdue-loans-body"></tbody>
            </table>
        </div>
    </div>

    <div id="tab-history" class="lib-tab-content" style="display:none">
        <div class="lib-table-container">
            <table class="wp-list-table widefat fixed striped">
                <thead><tr><th>Thành viên</th><th>Sách</th><th>Ngày mượn</th><th>Ngày trả</th><th>Trạng thái</th></tr></thead>
                <tbody id="history-loans-body"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal tạo phiếu mượn -->
<div id="loan-modal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:#fff; width:500px; border-radius:8px; padding:20px;">
        <h2>Tạo phiếu mượn sách</h2>
        <form id="lib-add-loan-form">
            <div class="lib-form-group"><label>Thành viên *</label>
                <select name="member_id" required id="loan-member" style="width:100%"></select>
            </div>
            <div class="lib-form-group"><label>Bản sao sách (barcode) *</label>
                <select name="copy_id" required id="loan-copy" style="width:100%"></select>
            </div>
            <div class="lib-form-group"><label>Ngày mượn</label>
                <input type="date" name="loan_date" value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="lib-form-actions" style="margin-top:15px">
                <button type="submit" class="button button-primary">Xác nhận mượn</button>
                <button type="button" class="button" onclick="closeLoanModal()">Hủy</button>
            </div>
        </form>
    </div>
</div>

<script>
function openLoanModal() { 
    loadMembersForLoan();
    loadCopiesForLoan();
    document.getElementById('loan-modal').style.display = 'flex'; 
}
function closeLoanModal() { document.getElementById('loan-modal').style.display = 'none'; }

function loadMembersForLoan() {
    jQuery.post(LibAjax.url, {action:'lib_action', lib_action:'get_members', nonce:LibAjax.nonce, status:'active'}, function(res) {
        if(res.success && res.data.members) {
            var html = '<option value="">-- Chọn thành viên --</option>';
            jQuery.each(res.data.members, function(i,m) {
                html += '<option value="'+m.id+'">'+escapeHtml(m.full_name)+' ('+m.card_number+')</option>';
            });
            jQuery('#loan-member').html(html);
        }
    });
}

function loadCopiesForLoan() {
    jQuery.post(LibAjax.url, {action:'lib_action', lib_action:'get_books', nonce:LibAjax.nonce, per_page:500}, function(res) {
        if(res.success && res.data.books) {
            var html = '<option value="">-- Chọn sách --</option>';
            jQuery.each(res.data.books, function(i,b) {
                html += '<option value="'+b.id+'">'+escapeHtml(b.title)+' (Còn '+b.available_copies+')</option>';
            });
            jQuery('#loan-copy').html(html);
        }
    });
}

jQuery(document).ready(function($) {
    function loadActiveLoans() {
        $.post(LibAjax.url, {action:'lib_action', lib_action:'get_loans', status:'active', nonce:LibAjax.nonce}, function(res) {
            if(res.success && res.data.loans) {
                var html = '';
                $.each(res.data.loans, function(i,l) {
                    html += '<tr>' +
                        '<td>' + escapeHtml(l.member_name) + '</td>' +
                        '<td>' + escapeHtml(l.book_title) + '</td>' +
                        '<td>' + escapeHtml(l.barcode) + '</td>' +
                        '<td>' + l.loan_date + '</td>' +
                        '<td>' + l.due_date + '</td>' +
                        '<td>' + loanDueText(l.due_date, l.days_overdue) + '</td>' +
                        '<td><button class="button button-small" onclick="returnBook(' + l.id + ')">Trả sách</button> <button class="button button-small" onclick="renewLoan(' + l.id + ')">Gia hạn</button></td>' +
                        '</tr>';
                });
                $('#active-loans-body').html(html || '<tr><td colspan="7">Không có phiếu mượn đang hoạt động</td></tr>');
            }
        });
    }

    function loadOverdue() {
        $.post(LibAjax.url, {action:'lib_action', lib_action:'get_overdue', nonce:LibAjax.nonce}, function(res) {
            if(res.success && res.data.overdue) {
                var html = '';
                $.each(res.data.overdue, function(i,l) {
                    html += '<tr>' +
                        '<td>' + escapeHtml(l.member_name) + '</td>' +
                        '<td>' + escapeHtml(l.book_title) + '</td>' +
                        '<td>' + l.due_date + '</td>' +
                        '<td style="color:red">' + l.overdue_days + '</td>' +
                        '<td>' + (l.overdue_days * l.fine_per_day).toLocaleString() + 'đ</td>' +
                        '<td><button class="button button-small" onclick="returnBook(' + l.id + ')">Trả & tính phạt</button></td>' +
                        '</tr>';
                });
                $('#overdue-loans-body').html(html || '<tr><td colspan="6">Không có phiếu quá hạn</td></tr>');
            }
        });
    }

    function loadHistory() {
        $.post(LibAjax.url, {action:'lib_action', lib_action:'get_loans', nonce:LibAjax.nonce}, function(res) {
            if(res.success && res.data.loans) {
                var html = '';
                $.each(res.data.loans, function(i,l) {
                    html += '<tr>' +
                        '<td>' + escapeHtml(l.member_name) + '</td>' +
                        '<td>' + escapeHtml(l.book_title) + '</td>' +
                        '<td>' + escapeHtml(l.loan_date) + '</td>' +
                        '<td>' + escapeHtml(l.return_date || '-') + '</td>' +
                        '<td>' + escapeHtml(l.status) + '</td>' +
                        '</tr>';
                });
                $('#history-loans-body').html(html || '<tr><td colspan="5">Khong co du lieu</td></tr>');
            }
        });
    }

    $('#lib-add-loan-form').on('submit', function(e) {
        e.preventDefault();
        $.post(LibAjax.url, {
            action: 'lib_action',
            lib_action: 'create_loan',
            nonce: LibAjax.nonce,
            member_id: $('#loan-member').val(),
            copy_id: $('#loan-copy').val(),
            loan_date: $('input[name="loan_date"]').val()
        }, function(res) {
            if(res.success) {
                alert(res.data.message);
                closeLoanModal();
                loadActiveLoans();
            } else {
                alert('Lỗi: ' + res.data);
            }
        });
    });

    $('.lib-tab').on('click', function() {
        var tab = $(this).data('tab');
        $('.lib-tab').removeClass('active');
        $(this).addClass('active');
        $('.lib-tab-content').hide();
        $('#tab-' + tab).show();
        if(tab === 'overdue') loadOverdue();
        if(tab === 'active') loadActiveLoans();
        if(tab === 'history') loadHistory();
    });

    window.returnBook = function(loanId) {
        var condition = prompt('Nhập tình trạng sách khi trả:\nnew, good, fair, poor, damaged, lost', 'good');
        if(condition) {
            $.post(LibAjax.url, {action:'lib_action', lib_action:'return_book', loan_id:loanId, condition_in:condition, nonce:LibAjax.nonce}, function(res) {
                if(res.success) { alert(res.data.message); loadActiveLoans(); loadOverdue(); }
                else alert('Lỗi: ' + res.data);
            });
        }
    };

    window.renewLoan = function(loanId) {
        if(confirm('Xác nhận gia hạn thêm 7 ngày?')) {
            $.post(LibAjax.url, {action:'lib_action', lib_action:'renew_loan', loan_id:loanId, nonce:LibAjax.nonce}, function(res) {
                if(res.success) { alert(res.data.message); loadActiveLoans(); }
                else alert('Lỗi: ' + res.data);
            });
        }
    };

    loadActiveLoans();
});

function loanDueText(dueDate, daysOverdue) {
    var overdue = parseInt(daysOverdue || 0, 10);
    if (overdue > 0) return '<span style="color:red">Qua han ' + overdue + ' ngay</span>';
    var today = new Date();
    today.setHours(0,0,0,0);
    var due = new Date(dueDate + 'T00:00:00');
    var left = Math.ceil((due - today) / (1000 * 3600 * 24));
    return 'Con ' + Math.max(0, left) + ' ngay';
}
</script>
