<?php
defined('ABSPATH') || exit;

/* ============================================================
   THƯ VIỆN XANH - THEME SETUP
   ============================================================ */

define('TVX_VERSION', '1.0.0');
define('TVX_DIR', get_template_directory());
define('TVX_URI', get_template_directory_uri());

// ── Theme supports ──
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'gallery', 'caption']);
    add_theme_support('custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-width'  => true,
        'flex-height' => true,
    ]);
    register_nav_menus([
        'primary' => 'Menu chính',
        'footer'  => 'Menu footer',
    ]);
});

// ── Enqueue assets ──
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'tvx-fonts',
        'https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Source+Sans+3:wght@300;400;600&display=swap',
        [],
        null
    );
    wp_enqueue_style('tvx-main', TVX_URI . '/css/main.css', ['tvx-fonts'], TVX_VERSION);
    wp_enqueue_script('tvx-main', TVX_URI . '/js/main.js', ['jquery'], TVX_VERSION, true);
    wp_localize_script('tvx-main', 'TVX', [
        'ajax_url'   => admin_url('admin-ajax.php'),
        'home_url'   => home_url('/'),
        'theme_uri'  => TVX_URI,
        'nonce'      => wp_create_nonce('tvx_nonce'),
        'logged_in'  => is_user_logged_in(),
        'user_name'  => is_user_logged_in() ? wp_get_current_user()->display_name : '',
        'account_verified' => is_user_logged_in() ? tvx_is_account_verified(get_current_user_id()) : false,
    ]);
});

// ── Widget areas ──
add_action('widgets_init', function () {
    register_sidebar([
        'name'          => 'Sidebar Thư Viện',
        'id'            => 'tvx-sidebar',
        'before_widget' => '<div class="tvx-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="tvx-widget-title">',
        'after_title'   => '</h3>',
    ]);
});

// ── Helper: active nav link ──
function tvx_active_class(string $page_slug): string {
    global $post;
    if (isset($post) && $post->post_name === $page_slug) {
        return ' tvx-nav-active';
    }
    return '';
}

// ── Helper: breadcrumb ──
function tvx_breadcrumb(): void {
    if (is_front_page()) return;
    echo '<nav class="tvx-breadcrumb" aria-label="Breadcrumb">';
    echo '<a href="' . home_url('/') . '">Trang chủ</a>';
    echo '<span class="tvx-bc-sep">›</span>';
    if (is_page()) {
        echo '<span>' . get_the_title() . '</span>';
    } elseif (is_single()) {
        echo '<span>' . get_the_title() . '</span>';
    } elseif (is_search()) {
        echo '<span>Tìm kiếm: "' . esc_html(get_search_query()) . '"</span>';
    } elseif (is_404()) {
        echo '<span>Không tìm thấy trang</span>';
    }
    echo '</nav>';
}

// ── Helper: lấy permalink trang thư viện ──
function tvx_library_url(): string {
    $page = get_page_by_path('thu-vien');
    return $page ? get_permalink($page) : home_url('/');
}

// ── Helper: lấy permalink trang tìm kiếm Elasticsearch ──
function tvx_elasticsearch_search_url(): string {
    $pages = get_pages([
        'meta_key'   => '_wp_page_template',
        'meta_value' => 'timkiemthongminhvoielasticsearch.php',
        'number'     => 1,
    ]);

    if (!empty($pages)) {
        return get_permalink($pages[0]);
    }

    $page = get_page_by_path('tim-kiem-thong-minh');
    if ($page) {
        return get_permalink($page);
    }

    return tvx_library_url();
}

// ── Helper: lấy permalink trang blog ──
function tvx_blog_url(): string {
    $pages = get_pages([
        'meta_key'   => '_wp_page_template',
        'meta_value' => 'blog.php',
        'number'     => 1,
    ]);

    if (!empty($pages)) {
        return get_permalink($pages[0]);
    }

    $page = get_page_by_path('blog');
    if ($page) {
        return get_permalink($page);
    }

    return home_url('/blog/');
}

// Nếu website đang dùng menu WP tùy chỉnh, tự thêm Blog vào cuối menu chính.
add_filter('wp_nav_menu_items', function (string $items, object $args): string {
    if (($args->theme_location ?? '') !== 'primary') {
        return $items;
    }

    $blog_url = tvx_blog_url();
    if (strpos($items, esc_url($blog_url)) !== false) {
        return $items;
    }

    $active = (is_page('blog') || is_home() || is_singular('post') || is_category() || is_tag()) ? ' tvx-nav-active' : '';
    return $items . '<li class="' . esc_attr($active) . '"><a href="' . esc_url($blog_url) . '">Blog</a></li>';
}, 10, 2);

// ── Helper: trạng thái xác thực tài khoản/thẻ thư viện ──
function tvx_get_current_member(?int $wp_user_id = null) {
    if (!$wp_user_id) {
        $wp_user_id = get_current_user_id();
    }
    if (!$wp_user_id) {
        return null;
    }

    global $wpdb;
    return $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM wp_lib_members WHERE wp_user_id = %d LIMIT 1",
        $wp_user_id
    ));
}

function tvx_is_account_verified(?int $wp_user_id = null): bool {
    $member = tvx_get_current_member($wp_user_id);
    return $member && (int) $member->is_verified === 1;
}

function tvx_send_account_verification_email(int $wp_user_id, string $code): bool {
    $user = get_user_by('id', $wp_user_id);
    if (!$user || !is_email($user->user_email)) {
        return false;
    }

    $site_name = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);
    $subject = '[' . $site_name . '] Ma xac thuc tai khoan';
    $body = '<p>Xin chao ' . esc_html($user->display_name ?: $user->user_login) . ',</p>'
        . '<p>Ma xac thuc tai khoan thu vien cua ban la:</p>'
        . '<p style="font-size:28px;font-weight:700;letter-spacing:6px;margin:18px 0;">' . esc_html($code) . '</p>'
        . '<p>Ma nay co hieu luc trong 10 phut. Neu ban khong yeu cau ma nay, vui long bo qua email.</p>';
    $headers = ['Content-Type: text/html; charset=UTF-8'];

    return wp_mail($user->user_email, $subject, $body, $headers);
}

/* ============================================================
   AJAX: XÁC THỰC TÀI KHOẢN BẰNG MÃ EMAIL
   ============================================================ */
add_action('wp_ajax_tvx_send_verify_code', 'tvx_ajax_send_verify_code');
function tvx_ajax_send_verify_code(): void {
    check_ajax_referer('tvx_nonce', 'nonce');

    if (!is_user_logged_in()) {
        wp_send_json_error(['message' => 'Vui lòng đăng nhập để xác thực tài khoản.']);
    }

    $wp_user_id = get_current_user_id();
    $member = tvx_get_current_member($wp_user_id);
    if (!$member) {
        wp_send_json_error(['message' => 'Bạn cần đăng ký thẻ thư viện trước khi xác thực tài khoản.']);
    }
    if ((int) $member->is_verified === 1) {
        wp_send_json_success(['message' => 'Tài khoản của bạn đã được xác thực.']);
    }

    $last_sent = (int) get_user_meta($wp_user_id, 'tvx_verify_code_sent_at', true);
    if ($last_sent && time() - $last_sent < 60) {
        wp_send_json_error(['message' => 'Vui lòng chờ ít nhất 60 giây trước khi gửi lại mã.']);
    }

    $code = (string) wp_rand(100000, 999999);
    update_user_meta($wp_user_id, 'tvx_verify_code_hash', wp_hash_password($code));
    update_user_meta($wp_user_id, 'tvx_verify_code_expires', time() + 10 * MINUTE_IN_SECONDS);
    update_user_meta($wp_user_id, 'tvx_verify_code_sent_at', time());

    if (!tvx_send_account_verification_email($wp_user_id, $code)) {
        wp_send_json_error(['message' => 'Không gửi được email xác thực. Vui lòng kiểm tra cấu hình WP Mail SMTP.']);
    }

    wp_send_json_success(['message' => 'Mã xác thực 6 số đã được gửi về email đăng ký của bạn.']);
}

add_action('wp_ajax_tvx_verify_account_code', 'tvx_ajax_verify_account_code');
function tvx_ajax_verify_account_code(): void {
    check_ajax_referer('tvx_nonce', 'nonce');

    if (!is_user_logged_in()) {
        wp_send_json_error(['message' => 'Vui lòng đăng nhập để xác thực tài khoản.']);
    }

    $wp_user_id = get_current_user_id();
    $member = tvx_get_current_member($wp_user_id);
    if (!$member) {
        wp_send_json_error(['message' => 'Bạn cần đăng ký thẻ thư viện trước khi xác thực tài khoản.']);
    }

    $code = preg_replace('/\D+/', '', (string) ($_POST['code'] ?? ''));
    if (strlen($code) !== 6) {
        wp_send_json_error(['message' => 'Vui lòng nhập đúng mã 6 số.']);
    }

    $expires = (int) get_user_meta($wp_user_id, 'tvx_verify_code_expires', true);
    $hash = (string) get_user_meta($wp_user_id, 'tvx_verify_code_hash', true);
    if (!$hash || !$expires || time() > $expires) {
        wp_send_json_error(['message' => 'Mã xác thực đã hết hạn. Vui lòng gửi lại mã mới.']);
    }
    if (!wp_check_password($code, $hash, $wp_user_id)) {
        wp_send_json_error(['message' => 'Mã xác thực không đúng.']);
    }

    global $wpdb;
    $wpdb->update(
        'wp_lib_members',
        ['is_verified' => 1],
        ['id' => (int) $member->id],
        ['%d'],
        ['%d']
    );
    delete_user_meta($wp_user_id, 'tvx_verify_code_hash');
    delete_user_meta($wp_user_id, 'tvx_verify_code_expires');
    delete_user_meta($wp_user_id, 'tvx_verify_code_sent_at');

    wp_send_json_success(['message' => 'Xác thực tài khoản thành công. Bây giờ bạn có thể mượn sách.']);
}

/* ============================================================
   AJAX: MƯỢN SÁCH
   ============================================================ */
add_action('wp_ajax_tvx_borrow_book', 'tvx_ajax_borrow_book');
function tvx_ajax_borrow_book(): void {
    check_ajax_referer('tvx_nonce', 'nonce');

    if (!is_user_logged_in()) {
        wp_send_json_error(['message' => 'Vui lòng đăng nhập để mượn sách.']);
    }

    $book_id = intval($_POST['book_id'] ?? 0);
    if (!$book_id) {
        wp_send_json_error(['message' => 'Sách không hợp lệ.']);
    }

    global $wpdb;
    $wp_user_id = get_current_user_id();

    // Lấy member từ wp_user_id
    $member = $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM wp_lib_members WHERE wp_user_id = %d AND status = 'active'",
        $wp_user_id
    ));

    if (!$member) {
        wp_send_json_error(['message' => 'Tài khoản của bạn chưa được liên kết với thẻ thư viện. Vui lòng liên hệ thủ thư.']);
    }

    if ((int) $member->is_verified !== 1) {
        wp_send_json_error(['message' => 'Bạn cần xác thực tài khoản bằng mã email trước khi mượn sách.']);
    }

    // Kiểm tra giới hạn mượn
    if ($member->current_borrow >= $member->max_borrow) {
        wp_send_json_error(['message' => "Bạn đã mượn tối đa {$member->max_borrow} cuốn sách. Vui lòng trả sách trước."]);
    }

    // Lấy thông tin sách
    $book = $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM wp_lib_books WHERE id = %d AND status = 'active'",
        $book_id
    ));

    if (!$book) {
        wp_send_json_error(['message' => 'Không tìm thấy sách.']);
    }

    if ($book->available_copies <= 0) {
        wp_send_json_error(['message' => 'Sách hiện đã hết. Vui lòng thử lại sau.']);
    }

    // Lấy bản sao available
    $copy = $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM wp_lib_book_copies WHERE book_id = %d AND status = 'available' LIMIT 1",
        $book_id
    ));

    if (!$copy) {
        wp_send_json_error(['message' => 'Không có bản sao sẵn có.']);
    }

    // Kiểm tra đã mượn chưa
    $already = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM wp_lib_loans WHERE member_id = %d AND book_id = %d AND status = 'active'",
        $member->id, $book_id
    ));
    if ($already > 0) {
        wp_send_json_error(['message' => 'Bạn đang mượn cuốn sách này rồi.']);
    }

    // Tạo phiếu mượn
    $loan_date = current_time('Y-m-d');
    $due_date  = date('Y-m-d', strtotime('+14 days', strtotime($loan_date)));
    $loan_code = 'LN' . date('Ymd') . rand(100, 999);

    $inserted = $wpdb->insert(
        'wp_lib_loans',
        [
            'loan_code'          => $loan_code,
            'member_id'          => $member->id,
            'copy_id'            => $copy->id,
            'book_id'            => $book_id,
            'issued_by'          => $wp_user_id,
            'loan_date'          => $loan_date,
            'due_date'           => $due_date,
            'status'             => 'active',
            'book_condition_out' => 'good',
            'fine_per_day'       => 2000,
        ],
        ['%s','%d','%d','%d','%d','%s','%s','%s','%s','%d']
    );

    if (!$inserted) {
        wp_send_json_error(['message' => 'Có lỗi xảy ra, vui lòng thử lại.']);
    }

    // Cập nhật trạng thái bản sao
    $wpdb->update(
        'wp_lib_book_copies',
        ['status' => 'borrowed'],
        ['id'     => $copy->id],
        ['%s'], ['%d']
    );

    // Cập nhật số lượng sách
    $book_updated = $wpdb->query($wpdb->prepare(
        "UPDATE wp_lib_books
         SET available_copies = GREATEST(available_copies - 1, 0),
             borrow_count = borrow_count + 1
         WHERE id = %d",
        $book_id
    ));

    if ($book_updated === false) {
        wp_send_json_error(['message' => 'Không cập nhật được số lượng sách.']);
    }

    // Cập nhật member
    $wpdb->query($wpdb->prepare(
        "UPDATE wp_lib_members SET current_borrow = current_borrow + 1, total_borrowed = total_borrowed + 1 WHERE id = %d",
        $member->id
    ));

    $updated_book = $wpdb->get_row($wpdb->prepare(
        "SELECT total_copies, available_copies, borrow_count FROM wp_lib_books WHERE id = %d",
        $book_id
    ));

    wp_send_json_success([
        'message'    => "Mượn sách thành công! Mã phiếu: {$loan_code}. Hạn trả: {$due_date}.",
        'loan_code'  => $loan_code,
        'due_date'   => $due_date,
        'book_id'    => $book_id,
        'total_copies' => $updated_book ? (int) $updated_book->total_copies : (int) $book->total_copies,
        'available_copies' => $updated_book ? (int) $updated_book->available_copies : max(0, (int) $book->available_copies - 1),
        'borrow_count' => $updated_book ? (int) $updated_book->borrow_count : (int) $book->borrow_count + 1,
    ]);
}

/* ============================================================
   AJAX: XEM CHI TIẾT SÁCH
   ============================================================ */
add_action('wp_ajax_tvx_book_detail', 'tvx_ajax_book_detail');
add_action('wp_ajax_nopriv_tvx_book_detail', 'tvx_ajax_book_detail');
function tvx_ajax_book_detail(): void {
    check_ajax_referer('tvx_nonce', 'nonce');

    $book_id = intval($_POST['book_id'] ?? 0);
    if (!$book_id) {
        wp_send_json_error(['message' => 'Sách không hợp lệ.']);
    }

    global $wpdb;
    $book = $wpdb->get_row($wpdb->prepare(
        "SELECT b.*, 
            GROUP_CONCAT(DISTINCT a.full_name SEPARATOR ', ') as authors_name,
            c.name as category_name,
            p.name as publisher_name
         FROM wp_lib_books b
         LEFT JOIN wp_lib_book_authors ba ON b.id = ba.book_id
         LEFT JOIN wp_lib_authors a ON ba.author_id = a.id
         LEFT JOIN wp_lib_categories c ON b.category_id = c.id
         LEFT JOIN wp_lib_publishers p ON b.publisher_id = p.id
         WHERE b.id = %d
         GROUP BY b.id",
        $book_id
    ));

    if (!$book) {
        wp_send_json_error(['message' => 'Không tìm thấy sách.']);
    }

    // Tăng view count
    $wpdb->query($wpdb->prepare(
        "UPDATE wp_lib_books SET view_count = view_count + 1 WHERE id = %d",
        $book_id
    ));

    // Lấy reviews
    $current_member_id = 0;
    if (is_user_logged_in()) {
        $current_member = tvx_get_current_member(get_current_user_id());
        $current_member_id = $current_member ? (int) $current_member->id : 0;
    }

    $reviews = $wpdb->get_results($wpdb->prepare(
        "SELECT r.*, m.full_name as reviewer_name
         FROM wp_lib_reviews r
         LEFT JOIN wp_lib_members m ON r.member_id = m.id
         WHERE r.book_id = %d AND (r.is_approved = 1 OR r.member_id = %d)
         ORDER BY r.created_at DESC LIMIT 5",
        $book_id, $current_member_id
    ));

    wp_send_json_success(['book' => $book, 'reviews' => $reviews]);
}

/* ============================================================
   AJAX: ĐĂNG KÝ THẺ THƯ VIỆN
   ============================================================ */
add_action('wp_ajax_tvx_register_card', 'tvx_ajax_register_card');
function tvx_ajax_register_card(): void {
    check_ajax_referer('tvx_nonce', 'nonce');

    if (!is_user_logged_in()) {
        wp_send_json_error(['message' => 'Vui lòng đăng nhập.']);
    }

    global $wpdb;
    $wp_user_id = get_current_user_id();

    // Kiểm tra đã có thẻ chưa

    $exists = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM wp_lib_members WHERE wp_user_id = %d",
        $wp_user_id
    ));
    if ($exists > 0) {
        wp_send_json_error(['message' => 'Tài khoản của bạn đã có thẻ thư viện.']);
    }

    $full_name = sanitize_text_field($_POST['full_name'] ?? '');
    $phone     = sanitize_text_field($_POST['phone'] ?? '');
    $address   = sanitize_textarea_field($_POST['address'] ?? '');
    $gender    = sanitize_text_field($_POST['gender'] ?? '');

    if (empty($full_name)) {
        wp_send_json_error(['message' => 'Vui lòng nhập họ tên.']);
    }

    $card_number = 'TV' . rand(10000000, 99999999);
    $user = wp_get_current_user();

    $wpdb->insert(
        'wp_lib_members',
        [
            'wp_user_id'   => $wp_user_id,
            'card_number'  => $card_number,
            'full_name'    => $full_name,
            'gender'       => $gender,
            'email'        => $user->user_email,
            'phone'        => $phone,
            'address'      => $address,
            'member_type'  => 'public',
            'max_borrow'   => 5,
            'card_issued'  => current_time('Y-m-d'),
            'card_expiry'  => date('Y-m-d', strtotime('+2 years')),
            'status'       => 'active',
            'is_verified'  => 0,
        ],
        ['%d','%s','%s','%s','%s','%s','%s','%s','%d','%s','%s','%s','%d']
    );

    wp_send_json_success([
        'message'     => "Đăng ký thẻ thành công! Số thẻ: {$card_number}",
        'card_number' => $card_number,
    ]);
}

/* ============================================================
   AJAX: XEM PHIẾU MƯỢN CỦA TÔI
   ============================================================ */
add_action('wp_ajax_tvx_my_loans', 'tvx_ajax_my_loans');
function tvx_ajax_my_loans(): void {
    check_ajax_referer('tvx_nonce', 'nonce');

    if (!is_user_logged_in()) {
        wp_send_json_error(['message' => 'Chưa đăng nhập.']);
    }

    global $wpdb;
    $wp_user_id = get_current_user_id();

    $member = $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM wp_lib_members WHERE wp_user_id = %d",
        $wp_user_id
    ));

    if (!$member) {
        wp_send_json_success(['loans' => [], 'member' => null]);
    }

    $loans = $wpdb->get_results($wpdb->prepare(
        "SELECT l.*, b.title, b.cover_image
         FROM wp_lib_loans l
         JOIN wp_lib_books b ON l.book_id = b.id
         WHERE l.member_id = %d
         ORDER BY l.created_at DESC
         LIMIT 20",
        $member->id
    ));

    wp_send_json_success(['loans' => $loans, 'member' => $member]);
}

/* ============================================================
   AJAX: GIA HẠN PHIẾU MƯỢN
   ============================================================ */
add_action('wp_ajax_tvx_renew_loan', 'tvx_ajax_renew_loan');
function tvx_ajax_renew_loan(): void {
    check_ajax_referer('tvx_nonce', 'nonce');

    if (!is_user_logged_in()) {
        wp_send_json_error(['message' => 'Chưa đăng nhập.']);
    }

    $loan_id = intval($_POST['loan_id'] ?? 0);
    global $wpdb;
    $wp_user_id = get_current_user_id();

    $loan = $wpdb->get_row($wpdb->prepare(
        "SELECT l.* FROM wp_lib_loans l
         JOIN wp_lib_members m ON l.member_id = m.id
         WHERE l.id = %d AND m.wp_user_id = %d AND l.status = 'active'",
        $loan_id, $wp_user_id
    ));

    if (!$loan) {
        wp_send_json_error(['message' => 'Không tìm thấy phiếu mượn.']);
    }

    if ($loan->renewals >= $loan->max_renewals) {
        wp_send_json_error(['message' => "Bạn đã gia hạn tối đa {$loan->max_renewals} lần."]);
    }

    $new_due = date('Y-m-d', strtotime($loan->due_date . ' +14 days'));

    $wpdb->update(
        'wp_lib_loans',
        ['due_date' => $new_due, 'renewals' => $loan->renewals + 1],
        ['id' => $loan_id],
        ['%s','%d'], ['%d']
    );

    wp_send_json_success(['message' => "Gia hạn thành công! Hạn trả mới: {$new_due}.", 'new_due_date' => $new_due]);
}

/* ============================================================
   AJAX: ĐẶT TRƯỚC SÁCH
   ============================================================ */
add_action('wp_ajax_tvx_reserve_book', 'tvx_ajax_reserve_book');
function tvx_ajax_reserve_book(): void {
    check_ajax_referer('tvx_nonce', 'nonce');

    if (!is_user_logged_in()) {
        wp_send_json_error(['message' => 'Vui lòng đăng nhập để đặt trước sách.']);
    }

    $book_id = intval($_POST['book_id'] ?? 0);
    global $wpdb;
    $wp_user_id = get_current_user_id();

    $member = $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM wp_lib_members WHERE wp_user_id = %d AND status = 'active'",
        $wp_user_id
    ));

    if (!$member) {
        wp_send_json_error(['message' => 'Tài khoản chưa có thẻ thư viện.']);
    }

    // Kiểm tra đã đặt chưa
    $already = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM wp_lib_reservations WHERE member_id = %d AND book_id = %d AND status IN ('pending','confirmed')",
        $member->id, $book_id
    ));

    if ($already > 0) {
        wp_send_json_error(['message' => 'Bạn đã đặt trước cuốn sách này rồi.']);
    }

    $expire = date('Y-m-d', strtotime('+3 days'));
    $res_code = 'RV' . date('Ymd') . rand(100, 999);

    $wpdb->insert(
        'wp_lib_reservations',
        [
            'reservation_code' => $res_code,
            'member_id'        => $member->id,
            'book_id'          => $book_id,
            'status'           => 'pending',
            'expire_date'      => $expire,
        ],
        ['%s','%d','%d','%s','%s']
    );

    wp_send_json_success(['message' => "Đặt trước thành công! Mã đặt: {$res_code}. Sách sẽ được giữ đến {$expire}."]);
}

/* ============================================================
   AJAX: GỬI ĐÁNH GIÁ SÁCH
   ============================================================ */
add_action('wp_ajax_tvx_submit_review', 'tvx_ajax_submit_review');
function tvx_ajax_submit_review(): void {
    check_ajax_referer('tvx_nonce', 'nonce');

    if (!is_user_logged_in()) {
        wp_send_json_error(['message' => 'Vui lòng đăng nhập để đánh giá.']);
    }

    $book_id = intval($_POST['book_id'] ?? 0);
    $rating  = intval($_POST['rating'] ?? 0);
    $comment = sanitize_textarea_field($_POST['comment'] ?? '');

    if (!$book_id) {
        wp_send_json_error(['message' => 'Sách không hợp lệ.']);
    }

    if ($rating < 1 || $rating > 5) {
        wp_send_json_error(['message' => 'Điểm đánh giá không hợp lệ (1-5 sao).']);
    }

    global $wpdb;
    $wp_user_id = get_current_user_id();

    $member = $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM wp_lib_members WHERE wp_user_id = %d",
        $wp_user_id
    ));

    if (!$member) {
        wp_send_json_error(['message' => 'Tài khoản chưa có thẻ thư viện.']);
    }


    $book_exists = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM wp_lib_books WHERE id = %d AND status = 'active'",
        $book_id
    ));
    if (!$book_exists) {
        wp_send_json_error(['message' => 'Khong tim thay sach.']);
    }
    // Kiểm tra đã đánh giá chưa
    $exists = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM wp_lib_reviews WHERE member_id = %d AND book_id = %d",
        $member->id, $book_id
    ));

    if ($exists > 0) {
        // Cập nhật đánh giá cũ
        $wpdb->update(
            'wp_lib_reviews',
            ['rating' => $rating, 'review_text' => $comment, 'is_approved' => 1, 'created_at' => current_time('mysql')],
            ['member_id' => $member->id, 'book_id' => $book_id],
            ['%d','%s','%d','%s'], ['%d','%d']
        );
    } else {
        $wpdb->insert(
            'wp_lib_reviews',
            [
                'book_id'     => $book_id,
                'member_id'   => $member->id,
                'rating'      => $rating,
                'review_text' => $comment,
                'is_approved' => 1,
                'created_at'  => current_time('mysql'),
            ],
            ['%d','%d','%d','%s','%d','%s']
        );
    }

    // Cập nhật rating trung bình
    $wpdb->query($wpdb->prepare(
        "UPDATE wp_lib_books SET average_rating = COALESCE((
            SELECT AVG(rating) FROM wp_lib_reviews WHERE book_id = %d AND is_approved = 1
        ), 0) WHERE id = %d",
        $book_id, $book_id
    ));

    wp_send_json_success(['message' => 'Cam on danh gia cua ban! Danh gia da duoc cap nhat.']);
}

/* ============================================================
   SEARCH REDIRECT → TRANG THƯ VIỆN
   ============================================================ */
add_action('template_redirect', function () {
    // Nếu WP xử lý request tìm kiếm, redirect sang trang thư viện
    if (is_search() && !is_admin()) {
        $keyword = get_search_query();
        $lib_url = tvx_library_url();
        if ($lib_url && $keyword) {
            wp_redirect(add_query_arg('q', $keyword, $lib_url));
            exit;
        }
    }
});

/* ============================================================
   ĐĂNG KÝ / ĐĂNG NHẬP TÙY CHỈNH (redirect về trang chủ)
   ============================================================ */
// Sau khi đăng nhập → về trang chủ thay vì /wp-admin
add_filter('login_redirect', function ($redirect_to, $request, $user) {
    if (isset($user->roles) && is_array($user->roles)) {
        if (in_array('administrator', $user->roles)) {
            return $redirect_to; // admin vẫn vào dashboard
        }
        return home_url('/');
    }
    return $redirect_to;
}, 10, 3);

// Sau khi đăng xuất → về trang chủ
add_action('wp_logout', function () {
    wp_redirect(home_url('/'));
    exit;
});

/* ============================================================
   AUTO-TẠO TRANG KHI KÍCH HOẠT THEME
   ============================================================ */
add_action('after_switch_theme', 'tvx_create_default_pages');
function tvx_create_default_pages(): void {
    $pages = [
        [
            'title'    => 'Tra Cứu Sách',
            'slug'     => 'thu-vien',
            'template' => 'page-thu-vien.php',
        ],
        [
            'title'    => 'Giới Thiệu',
            'slug'     => 'gioi-thieu',
            'template' => 'page-gioi-thieu.php',
        ],
        [
            'title'    => 'Nội Quy',
            'slug'     => 'noi-quy',
            'template' => 'page-noi-quy.php',
        ],
        [
            'title'    => 'Liên Hệ',
            'slug'     => 'lien-he',
            'template' => 'page-lien-he.php',
        ],
    ];

    foreach ($pages as $p) {
        $exists = get_page_by_path($p['slug']);
        if (!$exists) {
            $id = wp_insert_post([
                'post_title'   => $p['title'],
                'post_name'    => $p['slug'],
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => '',
            ]);
            if ($id && !is_wp_error($id)) {
                update_post_meta($id, '_wp_page_template', $p['template']);
            }
        } else {
            // Đảm bảo template đúng
            update_post_meta($exists->ID, '_wp_page_template', $p['template']);
        }
    }
}
