<?php
/**
 * Plugin Name:     Library Manager Pro
 * Plugin URI:      https://yoursite.com/library-manager
 * Description:     Hệ thống quản lý thư viện sách hoàn chỉnh cho WordPress
 * Version:         2.0.3
 * Author:          Your Name
 * License:         GPL-2.0+
 * Text Domain:     lib-manager
 * Requires PHP:    8.0
 * Requires at least: 5.8
 */

defined('ABSPATH') || exit;

define('LIB_VERSION',     '2.0.3');
define('LIB_PLUGIN_FILE', __FILE__);
define('LIB_PLUGIN_DIR',  plugin_dir_path(__FILE__));
define('LIB_PLUGIN_URL',  plugin_dir_url(__FILE__));

/* ============================================================
   CÀI ĐẶT & GỠ CÀI ĐẶT
   ============================================================ */
require_once plugin_dir_path(__FILE__) . 'sql/activate.php';
require_once plugin_dir_path(__FILE__) . 'sql/deactivate.php';

register_activation_hook(__FILE__, 'lib_db_setup_activate');
register_deactivation_hook(__FILE__, 'lib_db_setup_deactivate');

/* ============================================================
   LỚP CHÍNH
   ============================================================ */

class LibManager {

    private static ?LibManager $instance = null;

    public static function instance(): LibManager {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('init',            [$this, 'init']);
        add_action('admin_menu',      [$this, 'admin_menu']);
        add_action('admin_enqueue_scripts', [$this, 'admin_assets']);
        add_action('wp_ajax_lib_action',    [$this, 'handle_ajax']);
        add_action('wp_ajax_nopriv_lib_action', fn() => wp_send_json_error('Unauthorized', 401));
        add_action('lib_daily_due_reminders', [LibDB::class, 'send_due_reminders']);
    }

    public function init(): void {
        load_plugin_textdomain('lib-manager', false, dirname(plugin_basename(__FILE__)) . '/languages');
        if (!wp_next_scheduled('lib_daily_due_reminders')) {
            wp_schedule_event(time() + HOUR_IN_SECONDS, 'daily', 'lib_daily_due_reminders');
        }
    }

    public function admin_assets(string $hook): void {
        if (strpos($hook, 'lib-manager') === false && strpos($hook, 'lib-') === false) return;

        wp_enqueue_style('lib-admin', LIB_PLUGIN_URL . 'assets/css/admin.css', [], LIB_VERSION);
        wp_enqueue_script('lib-admin', LIB_PLUGIN_URL . 'assets/js/admin.js', ['jquery'], LIB_VERSION, true);
        wp_localize_script('lib-admin', 'LibAjax', [
            'url'   => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('lib_nonce'),
        ]);
    }

    public function admin_menu(): void {
        add_menu_page(
            'Quản lý Thư Viện', 'Thư Viện',
            'manage_options', 'lib-manager',
            [LibPages::class, 'dashboard'],
            'dashicons-book-alt', 25
        );
        
        $pages = [
            ['Tổng quan',       'lib-manager',      [LibPages::class, 'dashboard']],
            ['Quản lý sách',    'lib-books',        [LibPages::class, 'books']],
            ['Thêm sách mới',   'lib-add-book',     [LibPages::class, 'add_book']],
            ['Thành viên',      'lib-members',      [LibPages::class, 'members']],
            ['Mượn / Trả',      'lib-loans',        [LibPages::class, 'loans']],
            ['Yêu cầu mượn',    'lib-reservations', [LibPages::class, 'reservations']],
            ['Thông báo',       'lib-notifications',[LibPages::class, 'notifications']],
            ['Quá hạn & Phạt',  'lib-fines',        [LibPages::class, 'fines']],
            ['Thể loại',        'lib-categories',   [LibPages::class, 'categories']],
            ['Tác giả',         'lib-authors',      [LibPages::class, 'authors']],
            ['Nhà xuất bản',    'lib-publishers',   [LibPages::class, 'publishers']],
            ['Báo cáo',         'lib-reports',      [LibPages::class, 'reports']],
            ['Cài đặt',         'lib-settings',     [LibPages::class, 'settings']],
        ];
        foreach ($pages as [$title, $slug, $cb]) {
            add_submenu_page('lib-manager', $title, $title, 'manage_options', $slug, $cb);
        }
    }

    public function handle_ajax(): void {
        check_ajax_referer('lib_nonce', 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Không có quyền', 403);
        }

        $action = sanitize_key($_POST['lib_action'] ?? '');
        
        $result = match ($action) {
            'get_books'       => LibDB::get_books($_POST),
            'get_book'        => LibDB::get_book((int)($_POST['id'] ?? 0)),
            'add_book'        => LibDB::add_book($_POST),
            'update_book'     => LibDB::update_book($_POST),
            'delete_book'     => LibDB::delete_book((int)($_POST['id'] ?? 0)),
            'get_members'     => LibDB::get_members($_POST),
            'get_member'      => LibDB::get_member((int)($_POST['id'] ?? 0)),
            'add_member'      => LibDB::add_member($_POST),
            'update_member'   => LibDB::update_member($_POST),
            'delete_member'   => LibDB::delete_member((int)($_POST['id'] ?? 0)),
            'create_loan'     => LibDB::create_loan($_POST),
            'return_book'     => LibDB::return_book($_POST),
            'renew_loan'      => LibDB::renew_loan($_POST),
            'pay_fine'        => LibDB::pay_fine($_POST),
            'get_loans'       => LibDB::get_loans($_POST),
            'get_overdue'     => LibDB::get_overdue(),
            'get_reservations'=> LibDB::get_reservations($_POST),
            'approve_reservation' => LibDB::approve_reservation($_POST),
            'reject_reservation' => LibDB::reject_reservation($_POST),
            'get_notifications' => LibDB::get_notifications($_POST),
            'send_notification' => LibDB::send_manual_notification($_POST),
            'run_due_reminders' => LibDB::send_due_reminders(),
            'get_dashboard_stats' => LibDB::get_dashboard_stats(),
            'get_categories'  => LibDB::get_categories(),
            'add_category'    => LibDB::add_category($_POST),
            'update_category' => LibDB::update_category($_POST),
            'delete_category' => LibDB::delete_category((int)($_POST['id'] ?? 0)),
            'get_authors'     => LibDB::get_authors($_POST),
            'add_author'      => LibDB::add_author($_POST),
            'update_author'   => LibDB::update_author($_POST),
            'delete_author'   => LibDB::delete_author((int)($_POST['id'] ?? 0)),
            'get_publishers'  => LibDB::get_publishers(),
            'add_publisher'   => LibDB::add_publisher($_POST),
            'update_publisher'=> LibDB::update_publisher($_POST),
            'delete_publisher'=> LibDB::delete_publisher((int)($_POST['id'] ?? 0)),
            'get_settings'    => LibDB::get_settings(),
            'save_settings'   => LibDB::save_settings($_POST),
            'export_report'   => LibDB::export_report($_POST),
            default           => ['error' => 'Hành động không hợp lệ: ' . $action],
        };

        if (isset($result['error'])) {
            wp_send_json_error($result['error']);
        } else {
            wp_send_json_success($result);
        }
    }

    public static function activate(): void {
        // Database đã được tạo từ SQL, chỉ thêm settings nếu chưa có
        self::insert_default_settings();
        if (!wp_next_scheduled('lib_daily_due_reminders')) {
            wp_schedule_event(time() + HOUR_IN_SECONDS, 'daily', 'lib_daily_due_reminders');
        }
        add_option('lib_manager_version', LIB_VERSION);
        flush_rewrite_rules();
    }

    public static function deactivate(): void {
        wp_clear_scheduled_hook('lib_daily_due_reminders');
        flush_rewrite_rules();
    }

    public static function uninstall(): void {
        if (!defined('WP_UNINSTALL_PLUGIN')) return;
        // Không xóa dữ liệu khi gỡ plugin
        delete_option('lib_manager_version');
    }

    private static function insert_default_settings(): void {
        global $wpdb;
        $table = 'wp_lib_settings';
        
        if ($wpdb->get_var("SHOW TABLES LIKE '$table'") != $table) {
            return;
        }
        
        $defaults = [
            ['library_name', get_bloginfo('name') . ' - Thư Viện', 'string'],
            ['loan_period_days', '14', 'integer'],
            ['max_books_student', '5', 'integer'],
            ['max_books_teacher', '7', 'integer'],
            ['max_books_public', '3', 'integer'],
            ['fine_per_day', '2000', 'integer'],
            ['max_renewals', '2', 'integer'],
            ['renewal_period_days', '7', 'integer'],
            ['reminder_days_before', '3', 'integer'],
        ];
        
        foreach ($defaults as [$key, $val, $type]) {
            $exists = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$table} WHERE setting_key = %s", $key
            ));
            if (!$exists) {
                $wpdb->insert($table, [
                    'setting_key'   => $key,
                    'setting_value' => $val,
                    'setting_type'  => $type,
                ]);
            }
        }
    }
}

register_uninstall_hook(__FILE__, [LibManager::class, 'uninstall']);

/* ============================================================
   LỚP DATABASE - TÊN BẢNG ĐÚNG VỚI SQL CỦA BẠN
   ============================================================ */

class LibDB {

    // Tên bảng theo đúng SQL bạn đã chạy
    private const TABLE_BOOKS        = 'wp_lib_books';
    private const TABLE_CATEGORIES   = 'wp_lib_categories';
    private const TABLE_AUTHORS      = 'wp_lib_authors';
    private const TABLE_PUBLISHERS   = 'wp_lib_publishers';
    private const TABLE_MEMBERS      = 'wp_lib_members';
    private const TABLE_LOANS        = 'wp_lib_loans';
    private const TABLE_FINES        = 'wp_lib_fines';
    private const TABLE_BOOK_COPIES  = 'wp_lib_book_copies';
    private const TABLE_BOOK_AUTHORS = 'wp_lib_book_authors';
    private const TABLE_SETTINGS     = 'wp_lib_settings';
    private const TABLE_COUNTRIES    = 'wp_lib_countries';
    private const TABLE_NOTIFICATIONS = 'wp_lib_notifications';
    private const TABLE_RESERVATIONS  = 'wp_lib_reservations';
    private const TABLE_RENEWALS      = 'wp_lib_renewals';

    private static function wpdb(): wpdb {
    global $wpdb;
    return $wpdb;
}

    private static function sanitize_ids($ids): array {
        if (!is_array($ids)) {
            $ids = $ids === null || $ids === '' ? [] : [$ids];
        }
        return array_values(array_unique(array_filter(array_map('intval', $ids))));
    }

    private static function setting(string $key, $default = null) {
        $db = self::wpdb();
        $value = $db->get_var($db->prepare(
            "SELECT setting_value FROM " . self::TABLE_SETTINGS . " WHERE setting_key = %s",
            $key
        ));
        return $value !== null ? $value : $default;
    }

    private static function create_notification(int $member_id, string $type, string $subject, string $message, string $channel = 'email', ?int $loan_id = null, bool $send_email = true): array {
        $db = self::wpdb();
        $member = $db->get_row($db->prepare("SELECT * FROM " . self::TABLE_MEMBERS . " WHERE id = %d", $member_id), ARRAY_A);
        if (!$member) {
            return ['error' => 'Không tìm thấy thành viên'];
        }

        $sent_at = null;
        if ($send_email && in_array($channel, ['email', 'both'], true) && !empty($member['email'])) {
            $headers = ['Content-Type: text/plain; charset=UTF-8'];
            if (wp_mail($member['email'], $subject, $message, $headers)) {
                $sent_at = current_time('mysql');
            }
        }

        $ok = $db->insert(self::TABLE_NOTIFICATIONS, [
            'member_id' => $member_id,
            'type' => $type,
            'subject' => $subject,
            'message' => $message,
            'channel' => $channel,
            'sent_at' => $sent_at,
            'loan_id' => $loan_id,
        ]);

        if (!$ok) {
            return ['error' => 'Lỗi lưu thông báo: ' . $db->last_error];
        }

        return ['id' => $db->insert_id, 'sent' => $sent_at !== null];
    }

    private static function sync_book_authors(int $book_id, $author_ids): void {
        $db = self::wpdb();
        $db->delete(self::TABLE_BOOK_AUTHORS, ['book_id' => $book_id]);
        foreach (self::sanitize_ids($author_ids) as $author_id) {
            $db->insert(self::TABLE_BOOK_AUTHORS, [
                'book_id' => $book_id,
                'author_id' => $author_id,
            ]);
        }
    }

    private static function sync_book_copies(int $book_id, int $new_total): ?string {
        $db = self::wpdb();
        $book = $db->get_row($db->prepare("SELECT total_copies FROM " . self::TABLE_BOOKS . " WHERE id = %d", $book_id), ARRAY_A);
        if (!$book) return 'Sách không tồn tại';

        $old_total = (int)$book['total_copies'];
        if ($new_total === $old_total) return null;

        if ($new_total > $old_total) {
            for ($i = $old_total + 1; $i <= $new_total; $i++) {
                $db->insert(self::TABLE_BOOK_COPIES, [
                    'book_id' => $book_id,
                    'barcode' => 'BC-' . str_pad((string)$book_id, 4, '0', STR_PAD_LEFT) . '-' . str_pad((string)$i, 2, '0', STR_PAD_LEFT),
                    'status' => 'available',
                ]);
            }
            $db->query($db->prepare("UPDATE " . self::TABLE_BOOKS . " SET available_copies = available_copies + %d WHERE id = %d", $new_total - $old_total, $book_id));
            return null;
        }

        $remove = $old_total - $new_total;
        $available_ids = $db->get_col($db->prepare(
            "SELECT id FROM " . self::TABLE_BOOK_COPIES . " WHERE book_id = %d AND status = 'available' ORDER BY id DESC LIMIT %d",
            $book_id,
            $remove
        ));
        if (count($available_ids) < $remove) {
            return 'Không thể giảm số lượng vì một số bản sao đang được mượn hoặc không khả dụng';
        }
        foreach ($available_ids as $copy_id) {
            $db->delete(self::TABLE_BOOK_COPIES, ['id' => (int)$copy_id]);
        }
        $db->query($db->prepare("UPDATE " . self::TABLE_BOOKS . " SET available_copies = GREATEST(0, available_copies - %d) WHERE id = %d", $remove, $book_id));
        return null;
    }

    /* ── SÁCH ─────────────────────────────────────────────── */

    public static function get_books(array $args = []): array {
        $db = self::wpdb();
        
        $where = ['1=1'];
        $params = [];

        if (!empty($args['search'])) {
            $s = '%' . $db->esc_like(sanitize_text_field($args['search'])) . '%';
            $where[] = '(b.title LIKE %s OR b.isbn LIKE %s)';
            $params[] = $s;
            $params[] = $s;
        }
        if (!empty($args['category_id'])) {
            $where[] = 'b.category_id = %d';
            $params[] = (int)$args['category_id'];
        }

        $where_sql = implode(' AND ', $where);
        $limit = min((int)($args['per_page'] ?? 50), 200);
        $offset = ((int)($args['page'] ?? 1) - 1) * $limit;

        $query = "SELECT b.*, c.name AS category_name, p.name AS publisher_name
                  FROM " . self::TABLE_BOOKS . " b
                  LEFT JOIN " . self::TABLE_CATEGORIES . " c ON b.category_id = c.id
                  LEFT JOIN " . self::TABLE_PUBLISHERS . " p ON b.publisher_id = p.id
                  WHERE {$where_sql}
                  ORDER BY b.id DESC
                  LIMIT %d OFFSET %d";
        $params[] = $limit;
        $params[] = $offset;

        $books = $db->get_results($db->prepare($query, ...$params), ARRAY_A);
        
        if ($db->last_error) {
            return ['error' => 'Lỗi truy vấn: ' . $db->last_error, 'books' => [], 'total' => 0];
        }
        
        $total = (int)$db->get_var("SELECT COUNT(*) FROM " . self::TABLE_BOOKS);

        // Lấy tác giả cho từng sách
        foreach ($books as &$book) {
            $authors = $db->get_col($db->prepare(
                "SELECT a.full_name FROM " . self::TABLE_BOOK_AUTHORS . " ba
                 JOIN " . self::TABLE_AUTHORS . " a ON ba.author_id = a.id
                 WHERE ba.book_id = %d",
                $book['id']
            ));
            $book['authors'] = implode(', ', $authors);
            $book['author_ids'] = self::sanitize_ids($db->get_col($db->prepare(
                "SELECT author_id FROM " . self::TABLE_BOOK_AUTHORS . " WHERE book_id = %d",
                $book['id']
            )));
        }

        return ['books' => $books, 'total' => $total];
    }

    public static function get_book(int $id): array {
        if (!$id) return ['error' => 'ID không hợp lệ'];
        $db = self::wpdb();
        $book = $db->get_row($db->prepare("SELECT * FROM " . self::TABLE_BOOKS . " WHERE id = %d", $id), ARRAY_A);
        if (!$book) return ['error' => 'Không tìm thấy sách'];
        $book['author_ids'] = self::sanitize_ids($db->get_col($db->prepare(
            "SELECT author_id FROM " . self::TABLE_BOOK_AUTHORS . " WHERE book_id = %d",
            $id
        )));
        return ['book' => $book];
    }

    public static function add_book(array $data): array {
        $db = self::wpdb();
        
       $insert = [
    'title' => sanitize_text_field($data['title'] ?? ''),
    'isbn' => sanitize_text_field($data['isbn'] ?? ''),
    'category_id' => (int)($data['category_id'] ?? 0) ?: null,
    'publisher_id' => (int)($data['publisher_id'] ?? 0) ?: null,
    'published_year' => (int)($data['published_year'] ?? date('Y')),
    'pages' => (int)($data['pages'] ?? 0) ?: null,
    'price' => (float)($data['price'] ?? 0),
    'total_copies' => max(1, (int)($data['total_copies'] ?? 1)),
    'available_copies' => max(1, (int)($data['total_copies'] ?? 1)),
    'description' => sanitize_textarea_field($data['description'] ?? ''),
    'language' => sanitize_text_field($data['language'] ?? 'vi'),
    'location_shelf' => sanitize_text_field($data['location_shelf'] ?? ''),
    'cover_image' => esc_url_raw($data['cover_image'] ?? ''), // 👈 THÊM DÒNG NÀY
];

        if (empty($insert['title'])) {
            return ['error' => 'Tên sách không được để trống'];
        }

        $ok = $db->insert(self::TABLE_BOOKS, $insert);
        if (!$ok) {
            return ['error' => 'Lỗi khi thêm sách: ' . $db->last_error];
        }

        $book_id = $db->insert_id;
        self::sync_book_authors($book_id, $data['author_ids'] ?? []);

        // Thêm bản sao sách
        $copies = $insert['total_copies'];
        for ($i = 1; $i <= $copies; $i++) {
            $db->insert(self::TABLE_BOOK_COPIES, [
                'book_id' => $book_id,
                'barcode' => 'BC-' . str_pad($book_id, 4, '0', STR_PAD_LEFT) . '-' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'status' => 'available',
            ]);
        }

        return ['book_id' => $book_id, 'message' => 'Thêm sách thành công'];
    }

    public static function update_book(array $data): array {
        $db = self::wpdb();
        $id = (int)($data['id'] ?? 0);
        if (!$id) return ['error' => 'ID không hợp lệ'];

        $old = $db->get_row($db->prepare("SELECT * FROM " . self::TABLE_BOOKS . " WHERE id = %d", $id), ARRAY_A);
        if (!$old) return ['error' => 'Không tìm thấy sách'];

        $new_total = max(1, (int)($data['total_copies'] ?? $old['total_copies']));
        $copy_error = self::sync_book_copies($id, $new_total);
        if ($copy_error) return ['error' => $copy_error];

        $update = [
            'title' => sanitize_text_field($data['title'] ?? ''),
            'isbn' => sanitize_text_field($data['isbn'] ?? ''),
            'category_id' => (int)($data['category_id'] ?? 0) ?: null,
            'publisher_id' => (int)($data['publisher_id'] ?? 0) ?: null,
            'published_year' => (int)($data['published_year'] ?? date('Y')),
            'pages' => (int)($data['pages'] ?? 0) ?: null,
            'price' => (float)($data['price'] ?? 0),
            'total_copies' => $new_total,
            'description' => sanitize_textarea_field($data['description'] ?? ''),
            'language' => sanitize_text_field($data['language'] ?? 'vi'),
            'location_shelf' => sanitize_text_field($data['location_shelf'] ?? ''),
            'cover_image' => esc_url_raw($data['cover_image'] ?? ''),
        ];
        if (empty($update['title'])) return ['error' => 'Tên sách không được để trống'];

        $ok = $db->update(self::TABLE_BOOKS, $update, ['id' => $id]);
        if ($ok === false) return ['error' => 'Lỗi khi cập nhật sách: ' . $db->last_error];

        self::sync_book_authors($id, $data['author_ids'] ?? []);
        return ['book_id' => $id, 'message' => 'Cập nhật sách thành công'];
    }

    public static function delete_book(int $id): array {
        if (!$id) return ['error' => 'ID không hợp lệ'];
        $db = self::wpdb();
        
        $active = $db->get_var($db->prepare(
            "SELECT COUNT(*) FROM " . self::TABLE_LOANS . " WHERE book_id = %d AND status IN ('active', 'overdue')",
            $id
        ));
        if ($active > 0) {
            return ['error' => 'Không thể xóa: Sách đang được mượn'];
        }
        
        $db->delete(self::TABLE_BOOK_AUTHORS, ['book_id' => $id]);
        $db->delete(self::TABLE_BOOK_COPIES, ['book_id' => $id]);
        $db->delete(self::TABLE_BOOKS, ['id' => $id]);
        return ['message' => 'Đã xóa sách'];
    }

    /* ── THÀNH VIÊN ───────────────────────────────────────── */

    public static function get_members(array $args = []): array {
        $db = self::wpdb();
        $where = ['1=1'];
        $params = [];

        if (!empty($args['search'])) {
            $s = '%' . $db->esc_like(sanitize_text_field($args['search'])) . '%';
            $where[] = '(full_name LIKE %s OR email LIKE %s OR card_number LIKE %s)';
            $params[] = $s;
            $params[] = $s;
            $params[] = $s;
        }
        if (!empty($args['member_type'])) {
            $where[] = 'member_type = %s';
            $params[] = sanitize_text_field($args['member_type']);
        }
        if (!empty($args['status'])) {
            $where[] = 'status = %s';
            $params[] = sanitize_text_field($args['status']);
        }

        $where_sql = implode(' AND ', $where);
        $members = $db->get_results($db->prepare(
            "SELECT * FROM " . self::TABLE_MEMBERS . " WHERE {$where_sql} ORDER BY id DESC LIMIT 100",
            ...$params
        ), ARRAY_A);
        
        if ($db->last_error) {
            return ['error' => 'Lỗi truy vấn: ' . $db->last_error, 'members' => [], 'total' => 0];
        }
        
        return ['members' => $members, 'total' => count($members)];
    }

    public static function get_member(int $id): array {
        if (!$id) return ['error' => 'ID không hợp lệ'];
        $db = self::wpdb();
        $member = $db->get_row($db->prepare("SELECT * FROM " . self::TABLE_MEMBERS . " WHERE id = %d", $id), ARRAY_A);
        if (!$member) return ['error' => 'Không tìm thấy thành viên'];
        return ['member' => $member];
    }

    public static function add_member(array $data): array {
        $db = self::wpdb();
        
        if (empty($data['full_name'])) {
            return ['error' => 'Họ tên không được để trống'];
        }

        $last_id = (int)$db->get_var("SELECT MAX(id) FROM " . self::TABLE_MEMBERS);
        $card_number = 'TV' . str_pad($last_id + 1, 4, '0', STR_PAD_LEFT);

        $insert = [
            'card_number' => $card_number,
            'full_name' => sanitize_text_field($data['full_name']),
            'member_type' => sanitize_text_field($data['member_type'] ?? 'public'),
            'email' => sanitize_email($data['email'] ?? ''),
            'phone' => sanitize_text_field($data['phone'] ?? ''),
            'address' => sanitize_textarea_field($data['address'] ?? ''),
            'gender' => sanitize_text_field($data['gender'] ?? ''),
            'birth_date' => sanitize_text_field($data['birth_date'] ?? null),
            'id_card' => sanitize_text_field($data['id_card'] ?? ''),
            'department' => sanitize_text_field($data['department'] ?? ''),
            'student_id' => sanitize_text_field($data['student_id'] ?? ''),
            'max_borrow' => 5,
            'card_issued' => current_time('Y-m-d'),
            'card_expiry' => date('Y-m-d', strtotime('+2 years')),
        ];

        $ok = $db->insert(self::TABLE_MEMBERS, $insert);
        if (!$ok) {
            return ['error' => 'Lỗi tạo thành viên: ' . $db->last_error];
        }

        return ['member_id' => $db->insert_id, 'card_number' => $card_number, 'message' => 'Tạo thành viên thành công'];
    }

    public static function update_member(array $data): array {
        $db = self::wpdb();
        $id = (int)($data['id'] ?? 0);
        if (!$id) return ['error' => 'ID không hợp lệ'];
        if (empty($data['full_name'])) return ['error' => 'Họ tên không được để trống'];

        $update = [
            'full_name' => sanitize_text_field($data['full_name']),
            'member_type' => sanitize_text_field($data['member_type'] ?? 'public'),
            'email' => sanitize_email($data['email'] ?? ''),
            'phone' => sanitize_text_field($data['phone'] ?? ''),
            'address' => sanitize_textarea_field($data['address'] ?? ''),
            'gender' => sanitize_text_field($data['gender'] ?? ''),
            'birth_date' => sanitize_text_field($data['birth_date'] ?? null),
            'id_card' => sanitize_text_field($data['id_card'] ?? ''),
            'department' => sanitize_text_field($data['department'] ?? ''),
            'student_id' => sanitize_text_field($data['student_id'] ?? ''),
            'status' => sanitize_text_field($data['status'] ?? 'active'),
        ];

        $ok = $db->update(self::TABLE_MEMBERS, $update, ['id' => $id]);
        if ($ok === false) return ['error' => 'Lỗi cập nhật thành viên: ' . $db->last_error];
        return ['member_id' => $id, 'message' => 'Cập nhật thành viên thành công'];
    }

    public static function delete_member(int $id): array {
        if (!$id) return ['error' => 'ID không hợp lệ'];
        $db = self::wpdb();
        
        $has_active = $db->get_var($db->prepare(
            "SELECT COUNT(*) FROM " . self::TABLE_LOANS . " WHERE member_id = %d AND status IN ('active', 'overdue')",
            $id
        ));
        if ($has_active) {
            return ['error' => 'Không thể xóa: Thành viên đang mượn sách'];
        }
        
        $db->delete(self::TABLE_MEMBERS, ['id' => $id]);
        return ['message' => 'Đã xóa thành viên'];
    }

    /* ── MƯỢN / TRẢ ───────────────────────────────────────── */

    public static function create_loan(array $data): array {
        $db = self::wpdb();
        $member_id = (int)($data['member_id'] ?? 0);
        $book_id = (int)($data['copy_id'] ?? 0);

        if (!$member_id || !$book_id) {
            return ['error' => 'Thiếu thông tin thành viên hoặc sách'];
        }

        // Kiểm tra sách còn không
        $book = $db->get_row($db->prepare(
            "SELECT * FROM " . self::TABLE_BOOKS . " WHERE id = %d",
            $book_id
        ), ARRAY_A);
        
        if (!$book || $book['available_copies'] <= 0) {
            return ['error' => 'Sách hiện không có sẵn để mượn'];
        }

        // Kiểm tra thành viên
        $member = $db->get_row($db->prepare(
            "SELECT * FROM " . self::TABLE_MEMBERS . " WHERE id = %d",
            $member_id
        ), ARRAY_A);
        
        if (!$member || $member['status'] !== 'active') {
            return ['error' => 'Thành viên không hoạt động'];
        }
        
        if ($member['current_borrow'] >= $member['max_borrow']) {
            return ['error' => 'Thành viên đã đạt giới hạn mượn sách'];
        }
        
        if ($member['unpaid_fines'] > 0) {
            return ['error' => 'Thành viên còn tiền phạt chưa thanh toán'];
        }

        // Lấy bản sao sách khả dụng
        $copy = $db->get_row($db->prepare(
            "SELECT * FROM " . self::TABLE_BOOK_COPIES . " WHERE book_id = %d AND status = 'available' LIMIT 1",
            $book_id
        ), ARRAY_A);
        
        if (!$copy) {
            return ['error' => 'Không tìm thấy bản sao sách khả dụng'];
        }

        // Tạo mã phiếu mượn
        $loan_code = 'LN' . date('Ymd') . rand(100, 999);
        $loan_date = sanitize_text_field($data['loan_date'] ?? current_time('Y-m-d'));
        $period_days = max(1, (int)self::setting('loan_period_days', 14));
        $due_date = date('Y-m-d', strtotime($loan_date . ' +' . $period_days . ' days'));
        $fine_per_day = (int)self::setting('fine_per_day', 2000);

        $insert = [
            'loan_code' => $loan_code,
            'member_id' => $member_id,
            'copy_id' => $copy['id'],
            'book_id' => $book_id,
            'issued_by' => get_current_user_id() ?: null,
            'loan_date' => $loan_date,
            'due_date' => $due_date,
            'status' => 'active',
            'fine_per_day' => $fine_per_day,
        ];

        $ok = $db->insert(self::TABLE_LOANS, $insert);
        if (!$ok) {
            return ['error' => 'Lỗi tạo phiếu mượn: ' . $db->last_error];
        }

        // Cập nhật trạng thái
        $loan_id = (int)$db->insert_id;
        $db->update(self::TABLE_BOOK_COPIES, ['status' => 'borrowed'], ['id' => $copy['id']]);
        $db->query($db->prepare("UPDATE " . self::TABLE_BOOKS . " SET available_copies = available_copies - 1, borrow_count = borrow_count + 1 WHERE id = %d", $book_id));
        $db->query($db->prepare("UPDATE " . self::TABLE_MEMBERS . " SET current_borrow = current_borrow + 1, total_borrowed = total_borrowed + 1 WHERE id = %d", $member_id));

        self::create_notification(
            $member_id,
            'loan_created',
            'Phieu muon sach ' . $loan_code,
            "Ban da muon sach \"{$book['title']}\". Han tra: {$due_date}.",
            'email',
            $loan_id
        );

        return ['loan_code' => $loan_code, 'message' => 'Tạo phiếu mượn thành công. Hạn trả: ' . $due_date];
    }

    public static function return_book(array $data): array {
        $db = self::wpdb();
        $loan_id = (int)($data['loan_id'] ?? 0);
        $condition = sanitize_text_field($data['condition_in'] ?? 'good');

        $loan = $db->get_row($db->prepare("SELECT * FROM " . self::TABLE_LOANS . " WHERE id = %d", $loan_id), ARRAY_A);
        if (!$loan) {
            return ['error' => 'Phiếu mượn không tồn tại'];
        }
        
        if ($loan['status'] === 'returned') {
            return ['error' => 'Sách đã được trả trước đó'];
        }

        $overdue = max(0, (strtotime(current_time('Y-m-d')) - strtotime($loan['due_date'])) / 86400);
        $fine = $overdue * ($loan['fine_per_day'] ?? 2000);

        $db->update(self::TABLE_LOANS, [
            'return_date' => current_time('Y-m-d'),
            'fine_amount' => $fine,
            'fine_status' => $fine > 0 ? 'pending' : 'none',
            'book_condition_in' => $condition,
            'overdue_days' => $overdue,
            'status' => 'returned'
        ], ['id' => $loan_id]);

        // Cập nhật bản sao sách
        $copy_status = ($condition === 'damaged' || $condition === 'lost') ? 'damaged' : 'available';
        $db->update(self::TABLE_BOOK_COPIES, ['status' => $copy_status, 'book_condition' => $condition], ['id' => $loan['copy_id']]);
        
        if ($copy_status === 'available') {
            $db->query($db->prepare("UPDATE " . self::TABLE_BOOKS . " SET available_copies = available_copies + 1 WHERE id = %d", $loan['book_id']));
        }
        
        $db->query($db->prepare("UPDATE " . self::TABLE_MEMBERS . " SET current_borrow = GREATEST(0, current_borrow - 1) WHERE id = %d", $loan['member_id']));

        if ($fine > 0) {
            $db->insert(self::TABLE_FINES, [
                'loan_id' => $loan_id,
                'member_id' => $loan['member_id'],
                'amount' => $fine,
                'fine_type' => 'overdue',
                'description' => "Quá hạn {$overdue} ngày"
            ]);
            $db->query($db->prepare("UPDATE " . self::TABLE_MEMBERS . " SET unpaid_fines = unpaid_fines + %f, total_fines = total_fines + %f WHERE id = %d", $fine, $fine, $loan['member_id']));
        }

        return ['fine_amount' => $fine, 'message' => 'Trả sách thành công' . ($fine > 0 ? '. Tiền phạt: ' . number_format($fine) . 'đ' : '')];
    }

    public static function pay_fine(array $data): array {
        $db = self::wpdb();
        $loan_id = (int)($data['loan_id'] ?? 0);
        $amount = (float)($data['amount'] ?? 0);

        $fine = $db->get_row($db->prepare("SELECT * FROM " . self::TABLE_FINES . " WHERE loan_id = %d AND status = 'pending'", $loan_id), ARRAY_A);
        if (!$fine) {
            return ['error' => 'Không tìm thấy khoản phạt'];
        }

        $total_paid = ($fine['paid_amount'] ?? 0) + $amount;
        $status = $total_paid >= $fine['amount'] ? 'paid' : 'partial';

        $db->update(self::TABLE_FINES, [
            'paid_amount' => $total_paid,
            'paid_at' => current_time('mysql'),
            'status' => $status
        ], ['id' => $fine['id']]);

        $db->query($db->prepare("UPDATE " . self::TABLE_MEMBERS . " SET unpaid_fines = GREATEST(0, unpaid_fines - %f) WHERE id = %d", $amount, $fine['member_id']));
        
        $db->update(self::TABLE_LOANS, [
            'fine_paid' => $total_paid,
            'fine_paid_date' => current_time('Y-m-d'),
            'fine_status' => $status
        ], ['id' => $loan_id]);

        return ['message' => 'Đã thu ' . number_format($amount) . 'đ'];
    }

    public static function renew_loan(array $data): array {
        $db = self::wpdb();
        $loan_id = (int)($data['loan_id'] ?? 0);
        if (!$loan_id) return ['error' => 'ID phieu muon khong hop le'];

        $loan = $db->get_row($db->prepare("SELECT * FROM " . self::TABLE_LOANS . " WHERE id = %d", $loan_id), ARRAY_A);
        if (!$loan) return ['error' => 'Khong tim thay phieu muon'];
        if (!in_array($loan['status'], ['active', 'overdue'], true)) return ['error' => 'Phieu muon khong the gia han'];
        if (strtotime($loan['due_date']) < strtotime(current_time('Y-m-d'))) return ['error' => 'Phieu da qua han, khong the gia han'];

        $max_renewals = (int)($loan['max_renewals'] ?? self::setting('max_renewals', 2));
        if ((int)$loan['renewals'] >= $max_renewals) return ['error' => 'Da dat so lan gia han toi da'];

        $days = max(1, (int)self::setting('renewal_period_days', 7));
        $old_due = $loan['due_date'];
        $new_due = date('Y-m-d', strtotime($old_due . ' +' . $days . ' days'));

        $ok = $db->update(self::TABLE_LOANS, [
            'due_date' => $new_due,
            'renewals' => (int)$loan['renewals'] + 1,
            'updated_at' => current_time('mysql'),
        ], ['id' => $loan_id]);
        if ($ok === false) return ['error' => 'Loi gia han: ' . $db->last_error];

        $db->insert(self::TABLE_RENEWALS, [
            'loan_id' => $loan_id,
            'renewed_by' => get_current_user_id() ?: null,
            'old_due_date' => $old_due,
            'new_due_date' => $new_due,
            'notes' => sanitize_textarea_field($data['notes'] ?? ''),
        ]);

        self::create_notification(
            (int)$loan['member_id'],
            'loan_renewed',
            'Gia han phieu muon ' . $loan['loan_code'],
            "Phieu muon {$loan['loan_code']} da duoc gia han den ngay {$new_due}.",
            'email',
            $loan_id
        );

        return ['message' => 'Gia han thanh cong. Han tra moi: ' . $new_due, 'new_due_date' => $new_due];
    }

    public static function get_loans(array $args = []): array {
        $db = self::wpdb();
        $status = sanitize_text_field($args['status'] ?? '');
        $where = $status ? $db->prepare("WHERE l.status = %s", $status) : '';

        $rows = $db->get_results("
            SELECT l.*, m.full_name AS member_name, m.card_number, b.title AS book_title,
                   cp.barcode, DATEDIFF(CURDATE(), l.due_date) AS days_overdue
            FROM " . self::TABLE_LOANS . " l
            JOIN " . self::TABLE_MEMBERS . " m ON l.member_id = m.id
            JOIN " . self::TABLE_BOOKS . " b ON l.book_id = b.id
            LEFT JOIN " . self::TABLE_BOOK_COPIES . " cp ON l.copy_id = cp.id
            {$where}
            ORDER BY l.loan_date DESC
            LIMIT 200
        ", ARRAY_A);

        return ['loans' => $rows];
    }

    public static function get_overdue(): array {
        $db = self::wpdb();
        $rows = $db->get_results("
            SELECT l.*, m.full_name AS member_name, m.card_number, m.phone, b.title AS book_title,
                   DATEDIFF(CURDATE(), l.due_date) AS overdue_days,
                   DATEDIFF(CURDATE(), l.due_date) * l.fine_per_day AS fine_amount
            FROM " . self::TABLE_LOANS . " l
            JOIN " . self::TABLE_MEMBERS . " m ON l.member_id = m.id
            JOIN " . self::TABLE_BOOKS . " b ON l.book_id = b.id
            WHERE l.status = 'active' AND l.due_date < CURDATE()
            ORDER BY l.due_date ASC
        ", ARRAY_A);
        return ['overdue' => $rows];
    }

    /* ── DASHBOARD ────────────────────────────────────────── */

    public static function get_reservations(array $args = []): array {
        $db = self::wpdb();
        $status = sanitize_text_field($args['status'] ?? 'pending');
        $where = $status ? $db->prepare("WHERE r.status = %s", $status) : '';

        $rows = $db->get_results("
            SELECT r.*, m.full_name AS member_name, m.card_number, m.email, m.phone,
                   b.title AS book_title, b.available_copies
            FROM " . self::TABLE_RESERVATIONS . " r
            JOIN " . self::TABLE_MEMBERS . " m ON r.member_id = m.id
            JOIN " . self::TABLE_BOOKS . " b ON r.book_id = b.id
            {$where}
            ORDER BY r.reserved_at DESC
            LIMIT 200
        ", ARRAY_A);

        return ['reservations' => $rows];
    }

    public static function approve_reservation(array $data): array {
        $db = self::wpdb();
        $reservation_id = (int)($data['reservation_id'] ?? 0);
        if (!$reservation_id) return ['error' => 'ID yeu cau khong hop le'];

        $reservation = $db->get_row($db->prepare(
            "SELECT r.*, b.title AS book_title FROM " . self::TABLE_RESERVATIONS . " r
             JOIN " . self::TABLE_BOOKS . " b ON r.book_id = b.id
             WHERE r.id = %d",
            $reservation_id
        ), ARRAY_A);
        if (!$reservation) return ['error' => 'Khong tim thay yeu cau'];
        if ($reservation['status'] !== 'pending') return ['error' => 'Yeu cau da duoc xu ly'];

        $loan = self::create_loan([
            'member_id' => $reservation['member_id'],
            'copy_id' => $reservation['book_id'],
            'loan_date' => current_time('Y-m-d'),
        ]);
        if (isset($loan['error'])) return $loan;

        $loan_id = (int)$db->get_var($db->prepare(
            "SELECT id FROM " . self::TABLE_LOANS . " WHERE loan_code = %s",
            $loan['loan_code']
        ));

        $db->update(self::TABLE_RESERVATIONS, [
            'status' => 'fulfilled',
            'approved_at' => current_time('mysql'),
            'fulfilled_at' => current_time('mysql'),
            'loan_id' => $loan_id ?: null,
        ], ['id' => $reservation_id]);

        self::create_notification(
            (int)$reservation['member_id'],
            'reservation_approved',
            'Yeu cau muon sach da duoc chap nhan',
            "Yeu cau muon sach \"{$reservation['book_title']}\" da duoc chap nhan. Ma phieu: {$loan['loan_code']}.",
            'email',
            $loan_id ?: null
        );

        return ['message' => 'Da chap nhan yeu cau va tao phieu muon ' . $loan['loan_code']];
    }

    public static function reject_reservation(array $data): array {
        $db = self::wpdb();
        $reservation_id = (int)($data['reservation_id'] ?? 0);
        $reason = sanitize_textarea_field($data['reason'] ?? '');
        if (!$reservation_id) return ['error' => 'ID yeu cau khong hop le'];

        $reservation = $db->get_row($db->prepare(
            "SELECT r.*, b.title AS book_title FROM " . self::TABLE_RESERVATIONS . " r
             JOIN " . self::TABLE_BOOKS . " b ON r.book_id = b.id
             WHERE r.id = %d",
            $reservation_id
        ), ARRAY_A);
        if (!$reservation) return ['error' => 'Khong tim thay yeu cau'];
        if ($reservation['status'] !== 'pending') return ['error' => 'Yeu cau da duoc xu ly'];

        $db->update(self::TABLE_RESERVATIONS, [
            'status' => 'rejected',
            'reject_reason' => $reason,
        ], ['id' => $reservation_id]);

        self::create_notification(
            (int)$reservation['member_id'],
            'reservation_rejected',
            'Yeu cau muon sach bi tu choi',
            "Yeu cau muon sach \"{$reservation['book_title']}\" bi tu choi." . ($reason ? "\nLy do: {$reason}" : ''),
            'email'
        );

        return ['message' => 'Da tu choi yeu cau'];
    }

    public static function get_notifications(array $args = []): array {
        $db = self::wpdb();
        $member_id = (int)($args['member_id'] ?? 0);
        $where = $member_id ? $db->prepare("WHERE n.member_id = %d", $member_id) : '';
        $rows = $db->get_results("
            SELECT n.*, m.full_name AS member_name, m.card_number, m.email
            FROM " . self::TABLE_NOTIFICATIONS . " n
            JOIN " . self::TABLE_MEMBERS . " m ON n.member_id = m.id
            {$where}
            ORDER BY n.created_at DESC
            LIMIT 200
        ", ARRAY_A);
        return ['notifications' => $rows];
    }

    public static function send_manual_notification(array $data): array {
        $member_ids = self::sanitize_ids($data['member_ids'] ?? ($data['member_id'] ?? []));
        $subject = sanitize_text_field($data['subject'] ?? '');
        $message = sanitize_textarea_field($data['message'] ?? '');
        $channel = sanitize_text_field($data['channel'] ?? 'email');

        if (!$member_ids) return ['error' => 'Chua chon thanh vien'];
        if (!$subject || !$message) return ['error' => 'Tieu de va noi dung khong duoc de trong'];
        if (!in_array($channel, ['email', 'database', 'both'], true)) $channel = 'email';

        $sent = 0;
        foreach ($member_ids as $member_id) {
            $result = self::create_notification($member_id, 'manual', $subject, $message, $channel, null, true);
            if (empty($result['error']) && !empty($result['sent'])) $sent++;
        }

        return ['message' => 'Da tao ' . count($member_ids) . ' thong bao. Email gui thanh cong: ' . $sent];
    }

    public static function send_due_reminders(): array {
        $db = self::wpdb();
        $days = max(1, (int)self::setting('reminder_days_before', 3));

        $loans = $db->get_results($db->prepare("
            SELECT l.*, m.email, m.full_name AS member_name, b.title AS book_title
            FROM " . self::TABLE_LOANS . " l
            JOIN " . self::TABLE_MEMBERS . " m ON l.member_id = m.id
            JOIN " . self::TABLE_BOOKS . " b ON l.book_id = b.id
            WHERE l.status = 'active'
              AND l.due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL %d DAY)
              AND NOT EXISTS (
                  SELECT 1 FROM " . self::TABLE_NOTIFICATIONS . " n
                  WHERE n.loan_id = l.id
                    AND n.type = 'due_reminder'
                    AND DATE(n.created_at) = CURDATE()
              )
        ", $days), ARRAY_A);

        $sent = 0;
        foreach ($loans as $loan) {
            $left = max(0, (int)floor((strtotime($loan['due_date']) - strtotime(current_time('Y-m-d'))) / DAY_IN_SECONDS));
            $result = self::create_notification(
                (int)$loan['member_id'],
                'due_reminder',
                'Nhac tra sach sap den han',
                "Sach \"{$loan['book_title']}\" se den han tra vao ngay {$loan['due_date']} (con {$left} ngay).",
                'email',
                (int)$loan['id']
            );
            if (empty($result['error']) && !empty($result['sent'])) $sent++;
        }

        return ['message' => 'Da quet ' . count($loans) . ' phieu sap den han. Email gui thanh cong: ' . $sent, 'count' => count($loans), 'sent' => $sent];
    }

    public static function get_dashboard_stats(): array {
        $db = self::wpdb();
        
        $stats = [
            'total_books' => (int)$db->get_var("SELECT COUNT(*) FROM " . self::TABLE_BOOKS),
            'total_copies' => (int)$db->get_var("SELECT SUM(total_copies) FROM " . self::TABLE_BOOKS),
            'available_copies' => (int)$db->get_var("SELECT SUM(available_copies) FROM " . self::TABLE_BOOKS),
            'total_members' => (int)$db->get_var("SELECT COUNT(*) FROM " . self::TABLE_MEMBERS),
            'active_members' => (int)$db->get_var("SELECT COUNT(*) FROM " . self::TABLE_MEMBERS . " WHERE status = 'active'"),
            'active_loans' => (int)$db->get_var("SELECT COUNT(*) FROM " . self::TABLE_LOANS . " WHERE status = 'active'"),
            'overdue_loans' => (int)$db->get_var("SELECT COUNT(*) FROM " . self::TABLE_LOANS . " WHERE status = 'active' AND due_date < CURDATE()"),
            'total_fines' => (float)$db->get_var("SELECT SUM(amount) FROM " . self::TABLE_FINES . " WHERE status = 'pending'"),
            'loans_this_month' => (int)$db->get_var("SELECT COUNT(*) FROM " . self::TABLE_LOANS . " WHERE MONTH(loan_date) = MONTH(CURDATE()) AND YEAR(loan_date) = YEAR(CURDATE())"),
            'top_books' => $db->get_results("SELECT title, borrow_count FROM " . self::TABLE_BOOKS . " ORDER BY borrow_count DESC LIMIT 5", ARRAY_A),
            'recent_activity' => $db->get_results("
                SELECT l.*, m.full_name, b.title AS book_title 
                FROM " . self::TABLE_LOANS . " l 
                JOIN " . self::TABLE_MEMBERS . " m ON l.member_id = m.id 
                JOIN " . self::TABLE_BOOKS . " b ON l.book_id = b.id 
                ORDER BY l.created_at DESC LIMIT 10", ARRAY_A),
        ];
        
        return $stats;
    }

    /* ── THỂ LOẠI ─────────────────────────────────────────── */

    public static function get_categories(): array {
        $db = self::wpdb();
        $cats = $db->get_results("
            SELECT c.*, COUNT(b.id) AS book_count
            FROM " . self::TABLE_CATEGORIES . " c
            LEFT JOIN " . self::TABLE_BOOKS . " b ON c.id = b.category_id
            GROUP BY c.id
            ORDER BY c.sort_order, c.name
        ", ARRAY_A);
        return ['categories' => $cats];
    }

    public static function add_category(array $data): array {
        $db = self::wpdb();
        $name = sanitize_text_field($data['name'] ?? '');
        if (!$name) return ['error' => 'Tên thể loại không được để trống'];

        $slug = sanitize_title($name);
        
        $db->insert(self::TABLE_CATEGORIES, [
            'name' => $name,
            'slug' => $slug,
            'description' => sanitize_textarea_field($data['description'] ?? ''),
            'sort_order' => (int)($data['sort_order'] ?? 0),
        ]);
        
        return ['id' => $db->insert_id, 'message' => 'Thêm thể loại thành công'];
    }

    /* ── TÁC GIẢ ──────────────────────────────────────────── */

    public static function update_category(array $data): array {
        $db = self::wpdb();
        $id = (int)($data['id'] ?? 0);
        $name = sanitize_text_field($data['name'] ?? '');
        if (!$id) return ['error' => 'ID không hợp lệ'];
        if (!$name) return ['error' => 'Tên thể loại không được để trống'];

        $ok = $db->update(self::TABLE_CATEGORIES, [
            'name' => $name,
            'slug' => sanitize_title($name),
            'description' => sanitize_textarea_field($data['description'] ?? ''),
            'sort_order' => (int)($data['sort_order'] ?? 0),
        ], ['id' => $id]);
        if ($ok === false) return ['error' => 'Lỗi cập nhật thể loại: ' . $db->last_error];
        return ['id' => $id, 'message' => 'Cập nhật thể loại thành công'];
    }

    public static function delete_category(int $id): array {
        if (!$id) return ['error' => 'ID không hợp lệ'];
        $db = self::wpdb();
        $used = (int)$db->get_var($db->prepare("SELECT COUNT(*) FROM " . self::TABLE_BOOKS . " WHERE category_id = %d", $id));
        if ($used) return ['error' => 'Không thể xóa: thể loại đang có sách'];
        $db->delete(self::TABLE_CATEGORIES, ['id' => $id]);
        return ['message' => 'Đã xóa thể loại'];
    }

    public static function get_authors(array $args = []): array {
        $db = self::wpdb();
        $where = '';
        if (!empty($args['search'])) {
            $s = '%' . $db->esc_like(sanitize_text_field($args['search'])) . '%';
            $where = $db->prepare("WHERE a.full_name LIKE %s OR a.pen_name LIKE %s OR a.email LIKE %s", $s, $s, $s);
        }

        $authors = $db->get_results("
            SELECT a.*, c.name AS country_name, COUNT(ba.book_id) AS book_count
            FROM " . self::TABLE_AUTHORS . " a
            LEFT JOIN " . self::TABLE_COUNTRIES . " c ON a.country_id = c.id
            LEFT JOIN " . self::TABLE_BOOK_AUTHORS . " ba ON a.id = ba.author_id
            {$where}
            GROUP BY a.id
            ORDER BY a.full_name
            LIMIT 100
        ", ARRAY_A);
        return ['authors' => $authors];
    }

    public static function add_author(array $data): array {
        $db = self::wpdb();
        if (empty($data['full_name'])) {
            return ['error' => 'Tên tác giả không được để trống'];
        }

        $db->insert(self::TABLE_AUTHORS, [
            'full_name' => sanitize_text_field($data['full_name']),
            'pen_name' => sanitize_text_field($data['pen_name'] ?? ''),
            'biography' => sanitize_textarea_field($data['biography'] ?? ''),
            'email' => sanitize_email($data['email'] ?? ''),
            'website' => esc_url_raw($data['website'] ?? ''),
            'country_id' => (int)($data['country_id'] ?? 0) ?: null,
            'birth_date' => sanitize_text_field($data['birth_date'] ?? null),
        ]);
        
        return ['id' => $db->insert_id, 'message' => 'Thêm tác giả thành công'];
    }

    /* ── NHÀ XUẤT BẢN ─────────────────────────────────────── */

    public static function update_author(array $data): array {
        $db = self::wpdb();
        $id = (int)($data['id'] ?? 0);
        if (!$id) return ['error' => 'ID không hợp lệ'];
        if (empty($data['full_name'])) return ['error' => 'Tên tác giả không được để trống'];

        $ok = $db->update(self::TABLE_AUTHORS, [
            'full_name' => sanitize_text_field($data['full_name']),
            'pen_name' => sanitize_text_field($data['pen_name'] ?? ''),
            'biography' => sanitize_textarea_field($data['biography'] ?? ''),
            'email' => sanitize_email($data['email'] ?? ''),
            'website' => esc_url_raw($data['website'] ?? ''),
            'country_id' => (int)($data['country_id'] ?? 0) ?: null,
            'birth_date' => sanitize_text_field($data['birth_date'] ?? null),
        ], ['id' => $id]);
        if ($ok === false) return ['error' => 'Lỗi cập nhật tác giả: ' . $db->last_error];
        return ['id' => $id, 'message' => 'Cập nhật tác giả thành công'];
    }

    public static function delete_author(int $id): array {
        if (!$id) return ['error' => 'ID không hợp lệ'];
        $db = self::wpdb();
        $used = (int)$db->get_var($db->prepare("SELECT COUNT(*) FROM " . self::TABLE_BOOK_AUTHORS . " WHERE author_id = %d", $id));
        if ($used) return ['error' => 'Không thể xóa: tác giả đang được gắn với sách'];
        $db->delete(self::TABLE_AUTHORS, ['id' => $id]);
        return ['message' => 'Đã xóa tác giả'];
    }

    public static function get_publishers(): array {
        $db = self::wpdb();
        $pubs = $db->get_results("
            SELECT p.*, c.name AS country_name, COUNT(b.id) AS book_count
            FROM " . self::TABLE_PUBLISHERS . " p
            LEFT JOIN " . self::TABLE_COUNTRIES . " c ON p.country_id = c.id
            LEFT JOIN " . self::TABLE_BOOKS . " b ON p.id = b.publisher_id
            GROUP BY p.id
            ORDER BY p.name
        ", ARRAY_A);
        return ['publishers' => $pubs];
    }

    public static function add_publisher(array $data): array {
        $db = self::wpdb();
        $name = sanitize_text_field($data['name'] ?? '');
        if (!$name) return ['error' => 'Tên NXB không được để trống'];
        $db->insert(self::TABLE_PUBLISHERS, [
            'name' => $name,
            'short_name' => sanitize_text_field($data['short_name'] ?? ''),
            'address' => sanitize_textarea_field($data['address'] ?? ''),
            'phone' => sanitize_text_field($data['phone'] ?? ''),
            'email' => sanitize_email($data['email'] ?? ''),
            'website' => esc_url_raw($data['website'] ?? ''),
            'country_id' => (int)($data['country_id'] ?? 0) ?: null,
        ]);
        if ($db->last_error) return ['error' => 'Lỗi thêm NXB: ' . $db->last_error];
        return ['id' => $db->insert_id, 'message' => 'Thêm NXB thành công'];
    }

    public static function update_publisher(array $data): array {
        $db = self::wpdb();
        $id = (int)($data['id'] ?? 0);
        $name = sanitize_text_field($data['name'] ?? '');
        if (!$id) return ['error' => 'ID không hợp lệ'];
        if (!$name) return ['error' => 'Tên NXB không được để trống'];
        $ok = $db->update(self::TABLE_PUBLISHERS, [
            'name' => $name,
            'short_name' => sanitize_text_field($data['short_name'] ?? ''),
            'address' => sanitize_textarea_field($data['address'] ?? ''),
            'phone' => sanitize_text_field($data['phone'] ?? ''),
            'email' => sanitize_email($data['email'] ?? ''),
            'website' => esc_url_raw($data['website'] ?? ''),
            'country_id' => (int)($data['country_id'] ?? 0) ?: null,
        ], ['id' => $id]);
        if ($ok === false) return ['error' => 'Lỗi cập nhật NXB: ' . $db->last_error];
        return ['id' => $id, 'message' => 'Cập nhật NXB thành công'];
    }

    public static function delete_publisher(int $id): array {
        if (!$id) return ['error' => 'ID không hợp lệ'];
        $db = self::wpdb();
        $used = (int)$db->get_var($db->prepare("SELECT COUNT(*) FROM " . self::TABLE_BOOKS . " WHERE publisher_id = %d", $id));
        if ($used) return ['error' => 'Không thể xóa: NXB đang có sách'];
        $db->delete(self::TABLE_PUBLISHERS, ['id' => $id]);
        return ['message' => 'Đã xóa NXB'];
    }

    /* ── CÀI ĐẶT ──────────────────────────────────────────── */

    public static function get_settings(): array {
        $db = self::wpdb();
        $results = $db->get_results("SELECT setting_key, setting_value FROM " . self::TABLE_SETTINGS, ARRAY_A);
        $settings = [];
        foreach ($results as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    }

    public static function save_settings(array $data): array {
        $db = self::wpdb();
        
        $allowed_keys = [
            'library_name', 'library_address', 'library_phone', 'library_email',
            'loan_period_days', 'max_books_student', 'max_books_teacher', 'max_books_public',
            'fine_per_day', 'max_renewals', 'renewal_period_days', 'reminder_days_before'
        ];
        
        foreach ($allowed_keys as $key) {
            if (isset($data[$key])) {
                $exists = $db->get_var($db->prepare(
                    "SELECT COUNT(*) FROM " . self::TABLE_SETTINGS . " WHERE setting_key = %s",
                    $key
                ));
                
                if ($exists) {
                    $db->update(self::TABLE_SETTINGS, ['setting_value' => sanitize_text_field($data[$key])], ['setting_key' => $key]);
                } else {
                    $db->insert(self::TABLE_SETTINGS, [
                        'setting_key' => $key,
                        'setting_value' => sanitize_text_field($data[$key]),
                        'setting_type' => 'string'
                    ]);
                }
            }
        }
        
        return ['message' => 'Lưu cài đặt thành công'];
    }

    /* ── BÁO CÁO ──────────────────────────────────────────── */

    public static function export_report(array $data): array {
        $db = self::wpdb();
        $year = (int)($data['year'] ?? date('Y'));
        $month = (int)($data['month'] ?? date('n'));

        $rows = $db->get_results($db->prepare("
            SELECT DATE(loan_date) AS date,
                   COUNT(*) AS loans,
                   SUM(CASE WHEN status = 'returned' THEN 1 ELSE 0 END) AS returns,
                   SUM(fine_amount) AS fines
            FROM " . self::TABLE_LOANS . "
            WHERE YEAR(loan_date) = %d AND MONTH(loan_date) = %d
            GROUP BY DATE(loan_date)
            ORDER BY date
        ", $year, $month), ARRAY_A);

        return ['report' => $rows, 'period' => "{$year}-{$month}"];
    }
}

/* ============================================================
   TRANG ADMIN (VIEW)
   ============================================================ */

class LibPages {

    public static function dashboard(): void { self::render('dashboard'); }
    public static function books(): void { self::render('books'); }
    public static function add_book(): void { self::render('add-book'); }
    public static function members(): void { self::render('members'); }
    public static function loans(): void { self::render('loans'); }
    public static function reservations(): void { self::render('reservations'); }
    public static function notifications(): void { self::render('notifications'); }
    public static function fines(): void { self::render('fines'); }
    public static function categories(): void { self::render('categories'); }
    public static function authors(): void { self::render('authors'); }
    public static function publishers(): void { self::render('publishers'); }
    public static function reports(): void { self::render('reports'); }
    public static function settings(): void { self::render('settings'); }

    private static function render(string $template, array $vars = []): void {
        extract($vars);
        $file = LIB_PLUGIN_DIR . "templates/{$template}.php";
        if (file_exists($file)) {
            include $file;
        } else {
            echo '<div class="wrap"><h1>Library Manager</h1>';
            echo '<p>Template <code>' . esc_html($template) . '.php</code> chưa được tạo.</p>';
            echo '<p>Tạo file tại: <code>' . esc_html($file) . '</code></p></div>';
        }
    }
}

/* ============================================================
   KHỞI ĐỘNG PLUGIN
   ============================================================ */

function lib_manager(): LibManager {
    return LibManager::instance();
}

add_action('plugins_loaded', 'lib_manager');

/* ============================================================
   HÀM TIỆN ÍCH PUBLIC
   ============================================================ */

function lib_get_setting(string $key, $default = null) {
    global $wpdb;
    $val = $wpdb->get_var($wpdb->prepare("SELECT setting_value FROM wp_lib_settings WHERE setting_key = %s", $key));
    return $val ?? $default;
}

function lib_get_book(int $id): ?array {
    global $wpdb;
    return $wpdb->get_row($wpdb->prepare("SELECT * FROM wp_lib_books WHERE id = %d", $id), ARRAY_A) ?: null;
}

function lib_member_can_borrow(int $member_id): array {
    global $wpdb;
    $m = $wpdb->get_row($wpdb->prepare("SELECT * FROM wp_lib_members WHERE id = %d", $member_id), ARRAY_A);
    if (!$m) return ['can' => false, 'reason' => 'Thành viên không tồn tại'];
    if ($m['status'] !== 'active') return ['can' => false, 'reason' => 'Tài khoản không hoạt động'];
    if ($m['current_borrow'] >= $m['max_borrow']) return ['can' => false, 'reason' => 'Đã đạt giới hạn mượn sách'];
    if ((float)$m['unpaid_fines'] > 0) return ['can' => false, 'reason' => 'Còn tiền phạt chưa thanh toán'];
    return ['can' => true, 'remaining' => $m['max_borrow'] - $m['current_borrow']];
}
