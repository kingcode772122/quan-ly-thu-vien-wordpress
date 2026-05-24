// Hàm escape HTML chung
function escapeHtml(str) {
    if (!str) return '';
    return String(str).replace(/[&<>]/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}

// Hàm hiển thị thông báo
function showNotice(message, type) {
    var notice = $('<div class="notice notice-' + (type || 'success') + ' is-dismissible"><p>' + message + '</p></div>');
    $('.lib-manager-wrap h1').after(notice);
    setTimeout(function() { notice.fadeOut(function() { $(this).remove(); }); }, 3000);
}

// Khởi tạo khi document sẵn sàng
jQuery(document).ready(function($) {
    // Thêm style cho badges
    $('<style>' +
        '.lib-badge { display: inline-block; padding: 2px 8px; border-radius: 20px; font-size: 11px; font-weight: 500; }' +
        '.lib-badge-green { background: #e4f4ea; color: #2d7a4f; }' +
        '.lib-badge-red { background: #fde8e8; color: #b53232; }' +
        '.lib-badge-blue { background: #e3effd; color: #185fa5; }' +
        '.lib-badge-gray { background: #f0f0f1; color: #666; }' +
        '.lib-tabs { display: flex; gap: 0; margin-bottom: 20px; border-bottom: 1px solid #c3c4c7; }' +
        '.lib-tab { padding: 8px 16px; background: none; border: none; border-bottom: 2px solid transparent; cursor: pointer; font-size: 14px; }' +
        '.lib-tab.active { border-bottom-color: #2271b1; color: #2271b1; font-weight: 500; }' +
        '.lib-form-card { background: #fff; border-radius: 8px; padding: 25px; margin-top: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }' +
        '.lib-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }' +
        '.lib-form-group { display: flex; flex-direction: column; gap: 6px; }' +
        '.lib-form-group.full { grid-column: 1/-1; }' +
        '.lib-form-group label { font-weight: 600; font-size: 13px; }' +
        '.lib-form-group input, .lib-form-group select, .lib-form-group textarea { padding: 8px 10px; border: 1px solid #c3c4c7; border-radius: 4px; }' +
        '.lib-form-actions { margin-top: 20px; padding-top: 15px; border-top: 1px solid #eee; display: flex; gap: 10px; }' +
        '</style>').appendTo('head');
});