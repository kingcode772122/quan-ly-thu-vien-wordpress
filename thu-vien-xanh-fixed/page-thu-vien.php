<?php
/**
 * Template Name: Trang Thư Viện
 * Description: Hiển thị danh sách sách, tra cứu và chức năng mượn trả.
 */

get_header();

global $wpdb;

// ── Tham số lọc ──
$search_keyword = isset($_GET['q'])
    ? sanitize_text_field(wp_unslash($_GET['q']))
    : (isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '');
$filter_cat     = isset($_GET['category']) ? intval($_GET['category'])              : 0;
$filter_year    = isset($_GET['year'])     ? intval($_GET['year'])                  : 0;
$filter_status  = isset($_GET['status'])   ? sanitize_text_field(wp_unslash($_GET['status']))   : '';
$paged          = max(1, intval($_GET['paged'] ?? 1));
$per_page       = 9;
$offset         = ($paged - 1) * $per_page;

// ── Xây dựng query ──
$where  = "WHERE b.status = 'active'";
$params = [];

if (!empty($search_keyword)) {
    $like     = '%' . $wpdb->esc_like($search_keyword) . '%';
    $where   .= " AND (b.title LIKE %s OR b.isbn LIKE %s OR a.full_name LIKE %s)";
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}
if ($filter_cat > 0) {
    $where   .= " AND b.category_id = %d";
    $params[] = $filter_cat;
}
if ($filter_year > 0) {
    $where   .= " AND b.published_year = %d";
    $params[] = $filter_year;
}
if ($filter_status === 'available') {
    $where .= " AND b.available_copies > 0";
} elseif ($filter_status === 'borrowed') {
    $where .= " AND b.available_copies = 0";
}

$base_sql = "FROM wp_lib_books b
             LEFT JOIN wp_lib_book_authors ba ON b.id = ba.book_id
             LEFT JOIN wp_lib_authors a       ON ba.author_id = a.id
             LEFT JOIN wp_lib_categories c    ON b.category_id = c.id
             $where";

$group_sql = " GROUP BY b.id";

// Đếm tổng
$count_sql = !empty($params)
    ? $wpdb->prepare("SELECT COUNT(DISTINCT b.id) $base_sql", $params)
    : "SELECT COUNT(DISTINCT b.id) $base_sql";
$total_books = (int) $wpdb->get_var($count_sql);
$total_pages = (int) ceil($total_books / $per_page);

// Lấy sách
$data_sql = !empty($params)
    ? $wpdb->prepare(
        "SELECT b.*, GROUP_CONCAT(DISTINCT a.full_name SEPARATOR ', ') as authors_name, c.name as category_name
         $base_sql $group_sql ORDER BY b.title ASC LIMIT %d OFFSET %d",
        array_merge($params, [$per_page, $offset])
      )
    : $wpdb->prepare(
        "SELECT b.*, GROUP_CONCAT(DISTINCT a.full_name SEPARATOR ', ') as authors_name, c.name as category_name
         $base_sql $group_sql ORDER BY b.title ASC LIMIT %d OFFSET %d",
        $per_page, $offset
      );
$books = $wpdb->get_results($data_sql);

// Thống kê sidebar
$total_available = (int) $wpdb->get_var("SELECT SUM(available_copies) FROM wp_lib_books WHERE status='active'");
$total_all       = (int) $wpdb->get_var("SELECT COUNT(*) FROM wp_lib_books WHERE status='active'");
$total_loans     = (int) $wpdb->get_var("SELECT COUNT(*) FROM wp_lib_loans");

// Danh mục
$categories = $wpdb->get_results(
    "SELECT c.*, COUNT(b.id) as book_count
     FROM wp_lib_categories c
     LEFT JOIN wp_lib_books b ON c.id = b.category_id AND b.status='active'
     GROUP BY c.id ORDER BY c.sort_order ASC, c.name ASC"
);

$tvx_account_verified = is_user_logged_in() ? tvx_is_account_verified(get_current_user_id()) : false;
?>

<!-- ── MODAL CHI TIẾT SÁCH ── -->
<div id="tvx-modal" class="tvx-modal" style="display:none;" role="dialog" aria-modal="true">
    <div class="tvx-modal-overlay"></div>
    <div class="tvx-modal-box">
        <button class="tvx-modal-close" id="tvx-modal-close" aria-label="Đóng">✕</button>
        <div id="tvx-modal-body">
            <div class="tvx-modal-loading">⏳ Đang tải...</div>
        </div>
    </div>
</div>

<!-- ── MODAL PHIẾU MƯỢN ── -->
<div id="tvx-loans-modal" class="tvx-modal" style="display:none;" role="dialog" aria-modal="true">
    <div class="tvx-modal-overlay"></div>
    <div class="tvx-modal-box tvx-loans-box">
        <button class="tvx-modal-close" id="tvx-loans-close" aria-label="Đóng">✕</button>
        <div id="tvx-loans-body">
            <div class="tvx-modal-loading">⏳ Đang tải...</div>
        </div>
    </div>
</div>

<div class="tvx-library-wrap">

    <!-- HERO -->
    <div class="tvx-lib-hero">
        <div class="tvx-lib-hero-inner">
            <h1>📚 Thư Viện Xanh</h1>
            <p>Khám phá hàng nghìn đầu sách hay, cập nhật liên tục mỗi ngày</p>
            <?php if (!empty($search_keyword)): ?>
            <div class="tvx-search-result-info">
                <span>🔍 Kết quả cho: <strong><?= esc_html($search_keyword) ?></strong></span>
                <a href="<?= get_permalink() ?>" class="tvx-clear-search">✕ Xóa</a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="tvx-lib-layout">

        <!-- SIDEBAR -->
        <aside class="tvx-lib-sidebar">

            <!-- Bộ lọc nâng cao -->
            <div class="tvx-widget">
                <h3 class="tvx-widget-title">🎯 Lọc nâng cao</h3>
                <form method="get" action="" class="tvx-filter-form">
                    <?php if (!empty($search_keyword)): ?>
                        <input type="hidden" name="q" value="<?= esc_attr($search_keyword) ?>">
                    <?php endif; ?>

                    <div class="tvx-filter-group">
                        <label class="tvx-filter-label">Danh mục</label>
                        <select name="category" class="tvx-filter-select">
                            <option value="">Tất cả danh mục</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat->id ?>" <?= selected($filter_cat, $cat->id, false) ?>>
                                    <?= esc_html($cat->name) ?> (<?= $cat->book_count ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="tvx-filter-group">
                        <label class="tvx-filter-label">Năm xuất bản</label>
                        <select name="year" class="tvx-filter-select">
                            <option value="">Tất cả năm</option>
                            <?php for ($y = date('Y'); $y >= 2000; $y--): ?>
                                <option value="<?= $y ?>" <?= selected($filter_year, $y, false) ?>><?= $y ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="tvx-filter-group">
                        <label class="tvx-filter-label">Tình trạng</label>
                        <select name="status" class="tvx-filter-select">
                            <option value="">Tất cả</option>
                            <option value="available" <?= selected($filter_status, 'available', false) ?>>✅ Còn sách</option>
                            <option value="borrowed"  <?= selected($filter_status, 'borrowed', false)  ?>>❌ Đã mượn hết</option>
                        </select>
                    </div>

                    <button type="submit" class="tvx-filter-btn">Áp dụng bộ lọc</button>
                    <?php if ($filter_cat || $filter_year || $filter_status): ?>
                        <a href="<?= esc_url(!empty($search_keyword) ? add_query_arg('q', $search_keyword, get_permalink()) : get_permalink()) ?>"
                           class="tvx-filter-reset">↺ Đặt lại</a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Danh mục nổi bật -->
            <div class="tvx-widget">
                <h3 class="tvx-widget-title">📂 Danh mục</h3>
                <ul class="tvx-cat-list">
                    <?php foreach ($categories as $cat): if ($cat->book_count < 1) continue; ?>
                    <li>
                        <a href="<?= get_permalink() ?>?category=<?= $cat->id ?>">
                            <?= esc_html($cat->name) ?>
                        </a>
                        <span class="tvx-cat-count"><?= $cat->book_count ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Thống kê -->
            <div class="tvx-widget">
                <h3 class="tvx-widget-title">📊 Thống kê</h3>
                <div class="tvx-stats-grid">
                    <div class="tvx-stat-box">
                        <span class="tvx-stat-num"><?= number_format($total_all) ?></span>
                        <span class="tvx-stat-lbl">Đầu sách</span>
                    </div>
                    <div class="tvx-stat-box">
                        <span class="tvx-stat-num"><?= number_format($total_available) ?></span>
                        <span class="tvx-stat-lbl">Sẵn có</span>
                    </div>
                    <div class="tvx-stat-box">
                        <span class="tvx-stat-num"><?= number_format($total_loans) ?></span>
                        <span class="tvx-stat-lbl">Lượt mượn</span>
                    </div>
                </div>
            </div>

            <!-- Thẻ thư viện (nếu đăng nhập) -->
            <?php if (is_user_logged_in()):
                $wp_uid  = get_current_user_id();
                $member  = $wpdb->get_row($wpdb->prepare(
                    "SELECT * FROM wp_lib_members WHERE wp_user_id = %d", $wp_uid
                ));
                if ($member): ?>
                <div class="tvx-widget tvx-card-widget">
                    <h3 class="tvx-widget-title">🃏 Thẻ của tôi</h3>
                    <div class="tvx-member-card">
                        <div class="tvx-mc-name"><?= esc_html($member->full_name) ?></div>
                        <div class="tvx-mc-number"><?= esc_html($member->card_number) ?></div>
                        <div class="tvx-mc-info">
                            <span>Đang mượn: <strong><?= $member->current_borrow ?>/<?= $member->max_borrow ?></strong></span>
                            <span>Hết hạn: <strong><?= esc_html($member->card_expiry) ?></strong></span>
                        </div>
                        <button class="tvx-btn tvx-btn-outline tvx-btn-sm" id="tvx-btn-my-loans-sidebar">📋 Xem phiếu mượn</button>
                    </div>
                </div>
                <?php else: ?>
                <div class="tvx-widget">
                    <h3 class="tvx-widget-title">🃏 Đăng ký thẻ</h3>
                    <p style="font-size:.85rem;color:#666;margin-bottom:12px;">Đăng ký thẻ để mượn sách miễn phí.</p>
                    <button class="tvx-btn tvx-btn-primary tvx-btn-block" id="tvx-btn-register-card">Đăng ký thẻ thư viện</button>
                </div>
                <?php endif;
            endif; ?>

        </aside><!-- .tvx-lib-sidebar -->

        <!-- NỘI DUNG CHÍNH -->
        <div class="tvx-lib-content">

            <!-- Thanh kết quả -->
            <div class="tvx-result-bar">
                <span class="tvx-result-count">
                    <?php if (!empty($search_keyword)): ?>
                        Tìm thấy <strong><?= $total_books ?></strong> kết quả cho "<em><?= esc_html($search_keyword) ?></em>"
                    <?php else: ?>
                        Hiển thị <strong><?= count($books) ?></strong> / <?= $total_books ?> đầu sách
                    <?php endif; ?>
                </span>
            </div>

            <?php if ($books): ?>

                <div class="tvx-books-grid">
                    <?php foreach ($books as $book):
                        $avail = (int) $book->available_copies;
                        $total = (int) $book->total_copies;
                        $pct   = $total > 0 ? round($avail / $total * 100) : 0;
                        $stars = round((float) $book->average_rating);
                    ?>
                    <div class="tvx-book-card" data-book-id="<?= $book->id ?>">

                        <!-- Badge trạng thái -->
                        <div class="tvx-badge <?= $avail > 0 ? 'tvx-badge-ok' : 'tvx-badge-no' ?>">
                            <?= $avail > 0 ? '✅ Còn sách' : '❌ Hết sách' ?>
                        </div>

                        <!-- Bìa sách -->
                        <div class="tvx-book-cover" onclick="tvxOpenDetail(<?= $book->id ?>)">
                            <?php if (!empty($book->cover_image)): ?>
                                <img src="<?= esc_url($book->cover_image) ?>"
                                     alt="<?= esc_attr($book->title) ?>"
                                     loading="lazy">
                            <?php else: ?>
                                <div class="tvx-cover-ph">📚</div>
                            <?php endif; ?>
                        </div>

                        <!-- Chi tiết -->
                        <div class="tvx-book-info">
                            <h3 class="tvx-book-title" onclick="tvxOpenDetail(<?= $book->id ?>)">
                                <?= esc_html($book->title) ?>
                            </h3>

                            <?php if (!empty($book->authors_name)): ?>
                            <div class="tvx-book-author">✍️ <?= esc_html($book->authors_name) ?></div>
                            <?php endif; ?>

                            <?php if (!empty($book->category_name)): ?>
                            <div class="tvx-book-cat">🏷️ <?= esc_html($book->category_name) ?></div>
                            <?php endif; ?>

                            <!-- Rating -->
                            <?php if ($book->average_rating > 0): ?>
                            <div class="tvx-stars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <span class="<?= $i <= $stars ? 'tvx-star-on' : 'tvx-star-off' ?>">★</span>
                                <?php endfor; ?>
                                <small>(<?= number_format((float)$book->average_rating, 1) ?>)</small>
                            </div>
                            <?php endif; ?>

                            <!-- Meta -->
                            <div class="tvx-book-meta">
                                <?php if ($book->published_year): ?>
                                    <span>📅 <?= esc_html($book->published_year) ?></span>
                                <?php endif; ?>
                                <?php if ($book->isbn): ?>
                                    <span>🔢 <?= esc_html($book->isbn) ?></span>
                                <?php endif; ?>
                                <span>📄 <?= $total ?> bản</span>
                            </div>

                            <!-- Thanh tình trạng -->
                            <div class="tvx-avail-bar">
                                <div class="tvx-avail-fill" style="width:<?= $pct ?>%"></div>
                            </div>
                            <div class="tvx-avail-text">Còn <?= $avail ?>/<?= $total ?> bản</div>

                            <!-- Mô tả ngắn -->
                            <?php if (!empty($book->description)): ?>
                            <p class="tvx-book-desc"><?= esc_html(wp_trim_words($book->description, 14, '...')) ?></p>
                            <?php endif; ?>

                            <!-- Nút hành động -->
                            <div class="tvx-card-actions">
                                <?php if (is_user_logged_in() && !$tvx_account_verified && $avail > 0): ?>
                                    <button class="tvx-btn tvx-btn-primary tvx-open-verify" data-auto-send="1">
                                        🔐 Xác thực để mượn
                                    </button>
                                <?php elseif (is_user_logged_in() && $avail > 0): ?>
                                    <button class="tvx-btn tvx-btn-primary borrow-btn"
                                            data-book-id="<?= $book->id ?>"
                                            data-book-title="<?= esc_attr($book->title) ?>">
                                        📖 Mượn sách
                                    </button>
                                <?php elseif (!is_user_logged_in()): ?>
                                    <a href="<?= wp_login_url(get_permalink()) ?>"
                                       class="tvx-btn tvx-btn-accent">
                                        🔐 Đăng nhập
                                    </a>
                                <?php else: ?>
                                    <button class="tvx-btn tvx-btn-reserve reserve-btn"
                                            data-book-id="<?= $book->id ?>">
                                        🔖 Đặt trước
                                    </button>
                                <?php endif; ?>

                                <button class="tvx-btn tvx-btn-ghost detail-btn"
                                        data-book-id="<?= $book->id ?>">
                                    👁️ Chi tiết
                                </button>
                            </div>
                        </div><!-- .tvx-book-info -->

                    </div><!-- .tvx-book-card -->
                    <?php endforeach; ?>
                </div><!-- .tvx-books-grid -->

                <!-- PHÂN TRANG -->
                <?php if ($total_pages > 1): ?>
                <nav class="tvx-pagination" aria-label="Phân trang">
                    <?php
                    $current_url = remove_query_arg('paged');
                    if ($paged > 1): ?>
                        <a href="<?= add_query_arg('paged', $paged - 1, $current_url) ?>" class="tvx-page-btn">← Trước</a>
                    <?php endif;
                    for ($p = max(1, $paged - 2); $p <= min($total_pages, $paged + 2); $p++): ?>
                        <a href="<?= add_query_arg('paged', $p, $current_url) ?>"
                           class="tvx-page-btn <?= $p === $paged ? 'tvx-page-active' : '' ?>">
                            <?= $p ?>
                        </a>
                    <?php endfor;
                    if ($paged < $total_pages): ?>
                        <a href="<?= add_query_arg('paged', $paged + 1, $current_url) ?>" class="tvx-page-btn">Sau →</a>
                    <?php endif; ?>
                </nav>
                <?php endif; ?>

            <?php else: ?>

                <div class="tvx-empty">
                    <div class="tvx-empty-icon">📭</div>
                    <h3>Không tìm thấy sách</h3>
                    <p>
                        <?php if (!empty($search_keyword)): ?>
                            Không có kết quả nào phù hợp với "<strong><?= esc_html($search_keyword) ?></strong>".
                        <?php else: ?>
                            Chưa có sách nào trong thư viện.
                        <?php endif; ?>
                    </p>
                    <a href="<?= get_permalink() ?>" class="tvx-btn tvx-btn-outline">← Xem tất cả sách</a>
                </div>

            <?php endif; ?>

        </div><!-- .tvx-lib-content -->

    </div><!-- .tvx-lib-layout -->
</div><!-- .tvx-library-wrap -->

<!-- MODAL ĐĂNG KÝ THẺ -->
<?php if (is_user_logged_in()):
    $wp_uid_check = get_current_user_id();
    $has_card = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM wp_lib_members WHERE wp_user_id = %d", $wp_uid_check
    ));
    if (!$has_card): ?>
<div id="tvx-register-modal" class="tvx-modal" style="display:none;" role="dialog">
    <div class="tvx-modal-overlay"></div>
    <div class="tvx-modal-box tvx-reg-box">
        <button class="tvx-modal-close" onclick="document.getElementById('tvx-register-modal').style.display='none'">✕</button>
        <h2 style="margin:0 0 20px;color:var(--navy);">🃏 Đăng ký thẻ thư viện</h2>
        <div class="tvx-form-group">
            <label>Họ và tên <span style="color:red">*</span></label>
            <input type="text" id="tvx-reg-name" placeholder="Nguyễn Văn A" class="tvx-input">
        </div>
        <div class="tvx-form-row">
            <div class="tvx-form-group">
                <label>Giới tính</label>
                <select id="tvx-reg-gender" class="tvx-input">
                    <option value="">-- Chọn --</option>
                    <option value="Nam">Nam</option>
                    <option value="Nữ">Nữ</option>
                    <option value="Khác">Khác</option>
                </select>
            </div>
            <div class="tvx-form-group">
                <label>Số điện thoại</label>
                <input type="tel" id="tvx-reg-phone" placeholder="0912345678" class="tvx-input">
            </div>
        </div>
        <div class="tvx-form-group">
            <label>Địa chỉ</label>
            <input type="text" id="tvx-reg-address" placeholder="123 Đường ABC, Quận 1, TP.HCM" class="tvx-input">
        </div>
        <button class="tvx-btn tvx-btn-primary tvx-btn-block" id="tvx-reg-submit">
            ✅ Đăng ký thẻ
        </button>
    </div>
</div>
    <?php endif;
endif; ?>

<style>
/* ===== THƯ VIỆN XANH – TRANG THƯ VIỆN ===== */
.tvx-library-wrap{max-width:1360px;margin:0 auto;padding:32px 20px}

/* Hero */
.tvx-lib-hero{background:linear-gradient(135deg,#1a3a5c 0%,#0f2540 100%);border-radius:16px;padding:48px 32px;margin-bottom:36px;text-align:center;color:#fff;box-shadow:0 8px 32px rgba(26,58,92,.2)}
.tvx-lib-hero h1{font-size:2.2rem;margin:0 0 10px}
.tvx-lib-hero p{opacity:.9;margin:0;font-size:1.05rem}
.tvx-search-result-info{margin-top:18px;display:inline-flex;align-items:center;gap:16px;background:rgba(255,255,255,.18);border-radius:40px;padding:8px 20px;font-size:.9rem}
.tvx-clear-search{color:#fff;background:rgba(255,255,255,.25);padding:4px 12px;border-radius:20px;text-decoration:none;transition:.2s}
.tvx-clear-search:hover{background:rgba(255,255,255,.4);color:#fff}

/* Layout */
.tvx-lib-layout{display:flex;gap:28px;align-items:flex-start}
.tvx-lib-sidebar{width:280px;flex-shrink:0;position:sticky;top:90px}
.tvx-lib-content{flex:1;min-width:0}

/* Widgets */
.tvx-widget{background:#fff;border-radius:12px;padding:20px;margin-bottom:20px;box-shadow:0 2px 8px rgba(0,0,0,.06)}
.tvx-widget-title{font-size:1rem;font-weight:700;color:#1a3a5c;margin:0 0 14px;display:flex;align-items:center;gap:6px}
.tvx-filter-form{}
.tvx-filter-group{margin-bottom:14px}
.tvx-filter-label{display:block;font-size:.78rem;font-weight:600;color:#6c757d;margin-bottom:5px;text-transform:uppercase;letter-spacing:.04em}
.tvx-filter-select,.tvx-input{width:100%;padding:9px 11px;border:1.5px solid #dee2e6;border-radius:8px;font-size:.9rem;background:#fff;transition:.2s;outline:none}
.tvx-filter-select:focus,.tvx-input:focus{border-color:#1a3a5c;box-shadow:0 0 0 3px rgba(26,58,92,.1)}
.tvx-filter-btn{width:100%;padding:11px;background:#1a3a5c;color:#fff;border:none;border-radius:8px;font-weight:600;cursor:pointer;transition:.2s;font-size:.9rem}
.tvx-filter-btn:hover{background:#0f2540}
.tvx-filter-reset{display:block;text-align:center;margin-top:8px;font-size:.82rem;color:#6c757d;text-decoration:underline;cursor:pointer}

/* Category list */
.tvx-cat-list{list-style:none;padding:0;margin:0}
.tvx-cat-list li{display:flex;justify-content:space-between;align-items:center;padding:9px 0;border-bottom:1px solid #f0f0f0}
.tvx-cat-list li:last-child{border-bottom:none}
.tvx-cat-list a{color:#343a40;font-size:.88rem;text-decoration:none;transition:.15s}
.tvx-cat-list a:hover{color:#1a3a5c}
.tvx-cat-count{background:#f0f5fa;color:#1a3a5c;font-size:.72rem;padding:2px 8px;border-radius:20px;font-weight:600}

/* Stats */
.tvx-stats-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;text-align:center}
.tvx-stat-box{background:#f0f5fa;border-radius:10px;padding:12px 6px}
.tvx-stat-num{display:block;font-size:1.3rem;font-weight:700;color:#1a3a5c}
.tvx-stat-lbl{font-size:.7rem;color:#6c757d}

/* Member card */
.tvx-member-card{background:linear-gradient(135deg,#1a3a5c,#2a5080);border-radius:12px;padding:16px;color:#fff;margin-bottom:12px}
.tvx-mc-name{font-weight:700;font-size:1rem;margin-bottom:4px}
.tvx-mc-number{font-size:.8rem;opacity:.8;margin-bottom:10px;font-family:monospace}
.tvx-mc-info{display:flex;flex-direction:column;gap:4px;font-size:.78rem;opacity:.9;margin-bottom:12px}

/* Result bar */
.tvx-result-bar{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;padding:12px 16px;background:#fff;border-radius:10px;box-shadow:0 1px 4px rgba(0,0,0,.06)}
.tvx-result-count{font-size:.9rem;color:#495057}

/* Books Grid */
.tvx-books-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px}
.tvx-book-card{background:#fff;border-radius:12px;overflow:hidden;position:relative;box-shadow:0 2px 10px rgba(0,0,0,.07);transition:transform .25s,box-shadow .25s;display:flex;flex-direction:column}
.tvx-book-card:hover{transform:translateY(-5px);box-shadow:0 10px 28px rgba(0,0,0,.12)}
.tvx-badge{position:absolute;top:10px;right:10px;padding:4px 10px;border-radius:20px;font-size:.68rem;font-weight:700;z-index:2}
.tvx-badge-ok{background:#e8f5ef;color:#27ae60}
.tvx-badge-no{background:#fee9e7;color:#c0392b}

/* Cover */
.tvx-book-cover{height:200px;background:#f5f6fa;display:flex;align-items:center;justify-content:center;cursor:pointer;overflow:hidden}
.tvx-book-cover img{width:100%;height:100%;object-fit:cover;transition:transform .3s}
.tvx-book-card:hover .tvx-book-cover img{transform:scale(1.04)}
.tvx-cover-ph{font-size:52px;color:#adb5bd}

/* Book info */
.tvx-book-info{padding:16px;flex:1;display:flex;flex-direction:column;gap:6px}
.tvx-book-title{font-size:1rem;font-weight:700;color:#1a3a5c;margin:0;cursor:pointer;line-height:1.4;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.tvx-book-title:hover{color:#2a5080}
.tvx-book-author,.tvx-book-cat{font-size:.8rem;color:#6c757d}
.tvx-stars{display:flex;align-items:center;gap:2px;font-size:.85rem}
.tvx-star-on{color:#f39c12}
.tvx-star-off{color:#dee2e6}
.tvx-stars small{color:#6c757d;font-size:.75rem;margin-left:4px}
.tvx-book-meta{display:flex;flex-wrap:wrap;gap:8px}
.tvx-book-meta span{font-size:.72rem;color:#868e96}
.tvx-avail-bar{height:4px;background:#dee2e6;border-radius:2px;overflow:hidden;margin-top:2px}
.tvx-avail-fill{height:100%;background:#27ae60;border-radius:2px;transition:width .4s}
.tvx-avail-text{font-size:.72rem;color:#6c757d}
.tvx-book-desc{font-size:.8rem;color:#6c757d;line-height:1.5;margin:0;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.tvx-card-actions{display:flex;gap:8px;margin-top:auto;padding-top:10px}

/* Buttons */
.tvx-btn{display:inline-flex;align-items:center;justify-content:center;gap:5px;padding:9px 14px;border:none;border-radius:8px;font-size:.82rem;font-weight:600;cursor:pointer;transition:all .2s;text-decoration:none;white-space:nowrap;flex:1}
.tvx-btn-primary{background:#1a3a5c;color:#fff}
.tvx-btn-primary:hover{background:#0f2540;color:#fff}
.tvx-btn-accent{background:#e67e22;color:#fff}
.tvx-btn-accent:hover{background:#d35400;color:#fff}
.tvx-btn-reserve{background:#f8f9fa;color:#1a3a5c;border:1.5px solid #1a3a5c}
.tvx-btn-reserve:hover{background:#1a3a5c;color:#fff}
.tvx-btn-ghost{background:#f0f5fa;color:#495057}
.tvx-btn-ghost:hover{background:#dee2e6}
.tvx-btn-outline{background:transparent;border:1.5px solid #1a3a5c;color:#1a3a5c}
.tvx-btn-outline:hover{background:#1a3a5c;color:#fff}
.tvx-btn-block{width:100%}
.tvx-btn-sm{font-size:.78rem;padding:7px 12px;flex:none;width:100%}

/* Pagination */
.tvx-pagination{display:flex;justify-content:center;gap:8px;margin-top:36px;flex-wrap:wrap}
.tvx-page-btn{padding:8px 14px;background:#fff;border-radius:8px;text-decoration:none;color:#343a40;font-size:.9rem;box-shadow:0 1px 4px rgba(0,0,0,.08);transition:.2s}
.tvx-page-btn:hover{background:#1a3a5c;color:#fff}
.tvx-page-active{background:#1a3a5c;color:#fff}

/* Empty state */
.tvx-empty{text-align:center;padding:60px 20px;background:#fff;border-radius:12px}
.tvx-empty-icon{font-size:60px;margin-bottom:14px}
.tvx-empty h3{font-size:1.2rem;margin:0 0 8px;color:#343a40}
.tvx-empty p{color:#6c757d;margin-bottom:20px}

/* MODAL */
.tvx-modal{position:fixed;inset:0;z-index:9999;display:flex;align-items:center;justify-content:center}
.tvx-modal-overlay{position:absolute;inset:0;background:rgba(0,0,0,.55);backdrop-filter:blur(2px)}
.tvx-modal-box{position:relative;background:#fff;border-radius:16px;max-width:700px;width:95%;max-height:90vh;overflow-y:auto;padding:32px;box-shadow:0 20px 60px rgba(0,0,0,.3);animation:tvxSlideUp .3s ease}
.tvx-loans-box{max-width:800px}
.tvx-reg-box{max-width:500px}
@keyframes tvxSlideUp{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)}}
.tvx-modal-close{position:absolute;top:14px;right:14px;background:#f0f0f0;border:none;border-radius:50%;width:34px;height:34px;cursor:pointer;font-size:1rem;display:flex;align-items:center;justify-content:center;transition:.2s}
.tvx-modal-close:hover{background:#dee2e6}
.tvx-modal-loading{text-align:center;padding:40px;color:#6c757d;font-size:1rem}

/* Modal nội dung chi tiết sách */
.tvx-detail-layout{display:flex;gap:24px}
.tvx-detail-cover{width:180px;flex-shrink:0}
.tvx-detail-cover img{width:100%;border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,.15)}
.tvx-detail-cover-ph{width:180px;height:240px;background:#f0f5fa;display:flex;align-items:center;justify-content:center;border-radius:8px;font-size:60px}
.tvx-detail-info{flex:1}
.tvx-detail-title{font-size:1.4rem;font-weight:700;color:#1a3a5c;margin:0 0 8px;line-height:1.3}
.tvx-detail-author{font-size:.95rem;color:#6c757d;margin-bottom:14px}
.tvx-detail-meta-grid{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:16px}
.tvx-detail-meta-item{background:#f8f9fa;border-radius:8px;padding:10px}
.tvx-detail-meta-item label{display:block;font-size:.7rem;color:#6c757d;text-transform:uppercase;letter-spacing:.04em;margin-bottom:2px}
.tvx-detail-meta-item span{font-weight:600;color:#343a40;font-size:.9rem}
.tvx-detail-desc{background:#f8f9fa;border-radius:8px;padding:14px;font-size:.88rem;color:#495057;line-height:1.6;margin-bottom:16px}
.tvx-detail-actions{display:flex;gap:10px;margin-bottom:20px}

/* Reviews */
.tvx-reviews{margin-top:24px;border-top:1px solid #dee2e6;padding-top:20px}
.tvx-reviews h4{margin:0 0 14px;color:#1a3a5c}
.tvx-review-item{padding:12px;background:#f8f9fa;border-radius:8px;margin-bottom:10px}
.tvx-review-header{display:flex;justify-content:space-between;margin-bottom:6px}
.tvx-review-name{font-weight:600;font-size:.88rem;color:#343a40}
.tvx-review-stars{color:#f39c12;font-size:.85rem}
.tvx-review-text{font-size:.85rem;color:#495057}
.tvx-review-form{border-top:1px solid #eee;padding-top:16px;margin-top:16px}
.tvx-review-form h4{margin:0 0 12px;font-size:1rem;color:#1a3a5c}
.tvx-star-pick{display:flex;gap:8px;margin-bottom:12px}
.tvx-star-pick span{font-size:1.8rem;cursor:pointer;color:#dee2e6;transition:.15s;line-height:1}
.tvx-star-pick span.active,.tvx-star-pick span:hover{color:#f39c12}

/* Phiếu mượn modal */
.tvx-loans-header{margin-bottom:20px}
.tvx-loans-header h2{margin:0 0 6px;color:#1a3a5c}
.tvx-loans-tabs{display:flex;gap:8px;margin-bottom:20px;border-bottom:2px solid #dee2e6}
.tvx-loans-tab{padding:8px 16px;border:none;background:none;cursor:pointer;font-size:.9rem;color:#6c757d;border-bottom:2px solid transparent;margin-bottom:-2px;transition:.2s}
.tvx-loans-tab.active{color:#1a3a5c;border-bottom-color:#1a3a5c;font-weight:600}
.tvx-loan-item{display:flex;gap:14px;padding:14px;background:#f8f9fa;border-radius:10px;margin-bottom:10px;align-items:flex-start}
.tvx-loan-cover{width:50px;height:68px;background:#dee2e6;border-radius:6px;object-fit:cover;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:22px}
.tvx-loan-cover img{width:100%;height:100%;object-fit:cover;border-radius:6px}
.tvx-loan-info{flex:1}
.tvx-loan-title{font-weight:700;color:#1a3a5c;font-size:.95rem;margin-bottom:4px}
.tvx-loan-code{font-size:.78rem;color:#6c757d;font-family:monospace}
.tvx-loan-dates{font-size:.8rem;color:#495057;margin:4px 0}
.tvx-loan-status{display:inline-block;padding:3px 10px;border-radius:20px;font-size:.72rem;font-weight:700}
.status-active{background:#e8f5ef;color:#27ae60}
.status-returned{background:#f0f5fa;color:#2a5080}
.status-overdue{background:#fee9e7;color:#c0392b}
.tvx-loan-actions{display:flex;gap:6px;margin-top:8px}

/* Form */
.tvx-form-group{margin-bottom:14px}
.tvx-form-group label{display:block;font-size:.82rem;font-weight:600;color:#495057;margin-bottom:5px}
.tvx-form-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}

/* Toast */
.tvx-toast{position:fixed;bottom:24px;right:24px;padding:14px 22px;border-radius:10px;font-size:.92rem;font-weight:500;z-index:99999;max-width:380px;box-shadow:0 8px 24px rgba(0,0,0,.2);animation:tvxSlideUp .3s ease}
.tvx-toast-success{background:#27ae60;color:#fff}
.tvx-toast-error{background:#c0392b;color:#fff}
.tvx-toast-info{background:#1a3a5c;color:#fff}

/* Responsive */
@media(max-width:1000px){
    .tvx-lib-layout{flex-direction:column}
    .tvx-lib-sidebar{width:100%;position:static}
    .tvx-lib-sidebar .tvx-widget{display:block}
}
@media(max-width:640px){
    .tvx-library-wrap{padding:16px 12px}
    .tvx-lib-hero{padding:28px 16px}
    .tvx-lib-hero h1{font-size:1.6rem}
    .tvx-books-grid{grid-template-columns:1fr}
    .tvx-detail-layout{flex-direction:column}
    .tvx-detail-cover{width:100%;text-align:center}
    .tvx-form-row{grid-template-columns:1fr}
}
</style>

<?php get_footer(); ?>
