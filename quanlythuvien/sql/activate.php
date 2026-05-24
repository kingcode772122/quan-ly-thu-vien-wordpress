<?php
if (!defined('ABSPATH')) {
    exit;
}

if (!defined('LIB_DB_SETUP_VERSION')) {
    define('LIB_DB_SETUP_VERSION', '2.0.3');
}

function lib_db_setup_activate() {
    global $wpdb;
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    $charset_collate = $wpdb->get_charset_collate();

    // Table names must match the hard-coded wp_lib_* names used by the plugin.
    $tables = [
        'countries'     => 'wp_lib_countries',
        'publishers'    => 'wp_lib_publishers',
        'categories'    => 'wp_lib_categories',
        'authors'       => 'wp_lib_authors',
        'books'         => 'wp_lib_books',
        'book_authors'  => 'wp_lib_book_authors',
        'book_copies'   => 'wp_lib_book_copies',
        'members'       => 'wp_lib_members',
        'loans'         => 'wp_lib_loans',
        'fines'         => 'wp_lib_fines',
        'renewals'      => 'wp_lib_renewals',
        'reservations'  => 'wp_lib_reservations',
        'reviews'       => 'wp_lib_reviews',
        'notifications' => 'wp_lib_notifications',
        'activity_logs' => 'wp_lib_activity_logs',
        'daily_stats'   => 'wp_lib_daily_stats',
        'settings'      => 'wp_lib_settings',
    ];

    // SQL definitions (replace placeholder with actual prefix)
    $sql_definitions = [
        "CREATE TABLE {$tables['countries']} (
            id smallint(6) NOT NULL AUTO_INCREMENT,
            code char(2) NOT NULL,
            name varchar(100) NOT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY uq_code (code)
        ) $charset_collate;",

        "CREATE TABLE {$tables['publishers']} (
            id int(11) NOT NULL AUTO_INCREMENT,
            name varchar(200) NOT NULL,
            short_name varchar(50) DEFAULT NULL,
            country_id smallint(6) DEFAULT NULL,
            address text DEFAULT NULL,
            phone varchar(50) DEFAULT NULL,
            email varchar(200) DEFAULT NULL,
            website varchar(500) DEFAULT NULL,
            logo_url varchar(500) DEFAULT NULL,
            established year(4) DEFAULT NULL,
            created_at datetime NOT NULL DEFAULT current_timestamp(),
            updated_at datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
            PRIMARY KEY (id),
            KEY fk_pub_country (country_id)
        ) $charset_collate;",

        "CREATE TABLE {$tables['categories']} (
            id int(11) NOT NULL AUTO_INCREMENT,
            name varchar(150) NOT NULL,
            slug varchar(150) NOT NULL,
            description text DEFAULT NULL,
            parent_id int(11) DEFAULT NULL,
            image_url varchar(500) DEFAULT NULL,
            sort_order int(5) DEFAULT 0,
            created_at datetime NOT NULL DEFAULT current_timestamp(),
            updated_at datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
            PRIMARY KEY (id),
            UNIQUE KEY uq_slug (slug),
            KEY fk_parent (parent_id)
        ) $charset_collate;",

        "CREATE TABLE {$tables['authors']} (
            id int(11) NOT NULL AUTO_INCREMENT,
            full_name varchar(200) NOT NULL,
            pen_name varchar(200) DEFAULT NULL,
            country_id smallint(6) DEFAULT NULL,
            birth_date date DEFAULT NULL,
            death_date date DEFAULT NULL,
            biography text DEFAULT NULL,
            email varchar(200) DEFAULT NULL,
            website varchar(500) DEFAULT NULL,
            avatar_url varchar(500) DEFAULT NULL,
            created_at datetime NOT NULL DEFAULT current_timestamp(),
            updated_at datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
            PRIMARY KEY (id),
            KEY fk_author_country (country_id)
        ) $charset_collate;",

        "CREATE TABLE {$tables['books']} (
            id int(11) NOT NULL AUTO_INCREMENT,
            isbn varchar(20) DEFAULT NULL,
            isbn13 varchar(20) DEFAULT NULL,
            title varchar(500) NOT NULL,
            subtitle varchar(500) DEFAULT NULL,
            original_title varchar(500) DEFAULT NULL,
            publisher_id int(11) DEFAULT NULL,
            category_id int(11) DEFAULT NULL,
            language varchar(10) DEFAULT 'vi',
            published_year year(4) DEFAULT NULL,
            edition tinyint(3) DEFAULT 1,
            pages smallint(6) DEFAULT NULL,
            description text DEFAULT NULL,
            cover_image varchar(500) DEFAULT NULL,
            location_shelf varchar(50) DEFAULT NULL,
            price decimal(12,0) DEFAULT 0,
            total_copies smallint(6) NOT NULL DEFAULT 1,
            available_copies smallint(6) NOT NULL DEFAULT 1,
            reserved_copies smallint(6) NOT NULL DEFAULT 0,
            lost_copies smallint(6) NOT NULL DEFAULT 0,
            status varchar(20) DEFAULT 'active',
            tags varchar(500) DEFAULT NULL,
            view_count int(11) DEFAULT 0,
            borrow_count int(11) DEFAULT 0,
            created_at datetime NOT NULL DEFAULT current_timestamp(),
            updated_at datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
            average_rating decimal(3,2) DEFAULT 0.00,
            PRIMARY KEY (id),
            UNIQUE KEY uq_isbn (isbn),
            KEY fk_book_publisher (publisher_id),
            KEY fk_book_category (category_id),
            KEY idx_title (title(100))
        ) $charset_collate;",

        "CREATE TABLE {$tables['book_authors']} (
            book_id int(11) NOT NULL,
            author_id int(11) NOT NULL,
            role varchar(20) DEFAULT 'author',
            sort_order tinyint(3) DEFAULT 0,
            PRIMARY KEY (book_id, author_id),
            KEY fk_ba_author (author_id)
        ) $charset_collate;",

        "CREATE TABLE {$tables['book_copies']} (
            id int(11) NOT NULL AUTO_INCREMENT,
            book_id int(11) NOT NULL,
            barcode varchar(50) NOT NULL,
            book_condition varchar(20) DEFAULT 'good',
            acquired_date date DEFAULT NULL,
            acquired_price decimal(12,0) DEFAULT 0,
            source varchar(20) DEFAULT 'purchase',
            notes text DEFAULT NULL,
            status varchar(20) DEFAULT 'available',
            created_at datetime NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (id),
            UNIQUE KEY uq_barcode (barcode),
            KEY fk_copy_book (book_id)
        ) $charset_collate;",

        "CREATE TABLE {$tables['members']} (
            id int(11) NOT NULL AUTO_INCREMENT,
            wp_user_id bigint(20) DEFAULT NULL,
            firebase_uid varchar(128) DEFAULT NULL,
            card_number varchar(20) NOT NULL,
            full_name varchar(200) NOT NULL,
            gender varchar(10) DEFAULT NULL,
            birth_date date DEFAULT NULL,
            id_card varchar(20) DEFAULT NULL,
            member_type varchar(20) DEFAULT 'public',
            email varchar(200) DEFAULT NULL,
            phone varchar(20) DEFAULT NULL,
            address text DEFAULT NULL,
            avatar_url varchar(500) DEFAULT NULL,
            department varchar(200) DEFAULT NULL,
            student_id varchar(50) DEFAULT NULL,
            max_borrow tinyint(3) NOT NULL DEFAULT 5,
            current_borrow tinyint(3) NOT NULL DEFAULT 0,
            total_borrowed int(11) NOT NULL DEFAULT 0,
            total_fines decimal(12,0) NOT NULL DEFAULT 0,
            unpaid_fines decimal(12,0) NOT NULL DEFAULT 0,
            card_issued date DEFAULT NULL,
            card_expiry date DEFAULT NULL,
            status varchar(20) DEFAULT 'active',
            notes text DEFAULT NULL,
            created_at datetime NOT NULL DEFAULT current_timestamp(),
            updated_at datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
            is_verified tinyint(1) DEFAULT 0,
            PRIMARY KEY (id),
            UNIQUE KEY uq_card_number (card_number),
            UNIQUE KEY firebase_uid (firebase_uid),
            KEY idx_member_status (status)
        ) $charset_collate;",

        "CREATE TABLE {$tables['loans']} (
            id int(11) NOT NULL AUTO_INCREMENT,
            loan_code varchar(30) NOT NULL,
            member_id int(11) NOT NULL,
            copy_id int(11) NOT NULL,
            book_id int(11) NOT NULL,
            issued_by bigint(20) DEFAULT NULL,
            returned_by bigint(20) DEFAULT NULL,
            loan_date date NOT NULL,
            due_date date NOT NULL,
            return_date date DEFAULT NULL,
            renewals tinyint(3) NOT NULL DEFAULT 0,
            max_renewals tinyint(3) NOT NULL DEFAULT 2,
            fine_per_day decimal(10,0) NOT NULL DEFAULT 2000,
            overdue_days smallint(6) DEFAULT 0,
            fine_amount decimal(12,0) DEFAULT 0,
            fine_paid decimal(12,0) DEFAULT 0,
            fine_paid_date date DEFAULT NULL,
            fine_status varchar(20) DEFAULT 'none',
            book_condition_out varchar(20) DEFAULT 'good',
            book_condition_in varchar(20) DEFAULT NULL,
            status varchar(20) DEFAULT 'active',
            notes text DEFAULT NULL,
            created_at datetime NOT NULL DEFAULT current_timestamp(),
            updated_at datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
            PRIMARY KEY (id),
            UNIQUE KEY uq_loan_code (loan_code),
            KEY fk_loan_member (member_id),
            KEY fk_loan_copy (copy_id),
            KEY fk_loan_book (book_id),
            KEY idx_loan_status (status),
            KEY idx_due_date (due_date)
        ) $charset_collate;",

        "CREATE TABLE {$tables['fines']} (
            id int(11) NOT NULL AUTO_INCREMENT,
            loan_id int(11) NOT NULL,
            member_id int(11) NOT NULL,
            fine_type varchar(20) NOT NULL DEFAULT 'overdue',
            amount decimal(12,0) NOT NULL DEFAULT 0,
            description text DEFAULT NULL,
            status varchar(20) DEFAULT 'pending',
            paid_amount decimal(12,0) DEFAULT 0,
            paid_at datetime DEFAULT NULL,
            collected_by bigint(20) DEFAULT NULL,
            payment_method varchar(20) DEFAULT 'cash',
            created_at datetime NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (id),
            KEY fk_fine_loan (loan_id),
            KEY fk_fine_member (member_id)
        ) $charset_collate;",

        "CREATE TABLE {$tables['renewals']} (
            id int(11) NOT NULL AUTO_INCREMENT,
            loan_id int(11) NOT NULL,
            renewed_by bigint(20) DEFAULT NULL,
            old_due_date date NOT NULL,
            new_due_date date NOT NULL,
            renewed_at datetime NOT NULL DEFAULT current_timestamp(),
            notes text DEFAULT NULL,
            PRIMARY KEY (id),
            KEY fk_renewal_loan (loan_id)
        ) $charset_collate;",

        "CREATE TABLE {$tables['reservations']} (
            id int(11) NOT NULL AUTO_INCREMENT,
            member_id int(11) NOT NULL,
            book_id int(11) NOT NULL,
            reserved_at datetime NOT NULL DEFAULT current_timestamp(),
            expires_at datetime DEFAULT NULL,
            notified_at datetime DEFAULT NULL,
            fulfilled_at datetime DEFAULT NULL,
            loan_id int(11) DEFAULT NULL,
            status varchar(20) DEFAULT 'pending',
            approved_at datetime DEFAULT NULL,
            reject_reason text DEFAULT NULL,
            notes text DEFAULT NULL,
            PRIMARY KEY (id),
            KEY fk_res_member (member_id),
            KEY fk_res_book (book_id)
        ) $charset_collate;",

        "CREATE TABLE {$tables['reviews']} (
            id int(11) NOT NULL AUTO_INCREMENT,
            book_id int(11) NOT NULL,
            member_id int(11) NOT NULL,
            loan_id int(11) DEFAULT NULL,
            rating int(11) NOT NULL,
            review_text text DEFAULT NULL,
            is_approved tinyint(1) DEFAULT 0,
            approved_by bigint(20) DEFAULT NULL,
            helpful_votes int(11) DEFAULT 0,
            created_at datetime NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (id),
            KEY fk_review_book (book_id),
            KEY fk_review_member (member_id)
        ) $charset_collate;",

        "CREATE TABLE {$tables['notifications']} (
            id int(11) NOT NULL AUTO_INCREMENT,
            member_id int(11) NOT NULL,
            type varchar(30) NOT NULL,
            subject varchar(300) NOT NULL,
            message text NOT NULL,
            channel varchar(20) DEFAULT 'email',
            is_read tinyint(1) DEFAULT 0,
            sent_at datetime DEFAULT NULL,
            read_at datetime DEFAULT NULL,
            loan_id int(11) DEFAULT NULL,
            created_at datetime NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (id),
            KEY fk_notif_member (member_id)
        ) $charset_collate;",

        "CREATE TABLE {$tables['activity_logs']} (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) DEFAULT NULL,
            action varchar(100) NOT NULL,
            entity_type varchar(50) NOT NULL,
            entity_id int(11) DEFAULT NULL,
            old_value text DEFAULT NULL,
            new_value text DEFAULT NULL,
            ip_address varchar(45) DEFAULT NULL,
            user_agent varchar(500) DEFAULT NULL,
            created_at datetime NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (id),
            KEY idx_log_user (user_id),
            KEY idx_log_date (created_at)
        ) $charset_collate;",

        "CREATE TABLE {$tables['daily_stats']} (
            id int(11) NOT NULL AUTO_INCREMENT,
            stat_date date NOT NULL,
            total_loans int(11) DEFAULT 0,
            total_returns int(11) DEFAULT 0,
            total_overdue int(11) DEFAULT 0,
            total_fines decimal(12,0) DEFAULT 0,
            new_members int(11) DEFAULT 0,
            new_books int(11) DEFAULT 0,
            active_members int(11) DEFAULT 0,
            PRIMARY KEY (id),
            UNIQUE KEY uq_stat_date (stat_date)
        ) $charset_collate;",

        "CREATE TABLE {$tables['settings']} (
            setting_key varchar(100) NOT NULL,
            setting_value text DEFAULT NULL,
            setting_type varchar(20) DEFAULT 'string',
            description varchar(500) DEFAULT NULL,
            updated_at datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
            PRIMARY KEY (setting_key)
        ) $charset_collate;"
    ];

    // Run dbDelta for each table
    foreach ($sql_definitions as $sql) {
        dbDelta($sql);
    }

    // Seed data (only if tables are empty)
    $version_option = 'lib_db_setup_version';
    if (get_option($version_option) !== LIB_DB_SETUP_VERSION) {
        lib_db_setup_seed_data($tables);
        update_option($version_option, LIB_DB_SETUP_VERSION);
    }
}

function lib_db_setup_seed_data($tables) {
    global $wpdb;

    // Countries
    if ($wpdb->get_var("SELECT COUNT(*) FROM {$tables['countries']}") == 0) {
        $wpdb->insert($tables['countries'], ['code' => 'VN', 'name' => 'Việt Nam']);
        $wpdb->insert($tables['countries'], ['code' => 'US', 'name' => 'Hoa Kỳ']);
        $wpdb->insert($tables['countries'], ['code' => 'GB', 'name' => 'Vương quốc Anh']);
        $wpdb->insert($tables['countries'], ['code' => 'FR', 'name' => 'Pháp']);
        $wpdb->insert($tables['countries'], ['code' => 'DE', 'name' => 'Đức']);
        $wpdb->insert($tables['countries'], ['code' => 'JP', 'name' => 'Nhật Bản']);
        $wpdb->insert($tables['countries'], ['code' => 'BR', 'name' => 'Brazil']);
        $wpdb->insert($tables['countries'], ['code' => 'AU', 'name' => 'Australia']);
    }

    // Publishers
    if ($wpdb->get_var("SELECT COUNT(*) FROM {$tables['publishers']}") == 0) {
        $publishers = [
            ['name' => 'Nhà xuất bản Trẻ', 'short_name' => 'NXB Trẻ', 'country_id' => 1],
            ['name' => 'Nhà xuất bản Kim Đồng', 'short_name' => 'NXB Kim Đồng', 'country_id' => 1],
            ['name' => 'Alphabooks', 'short_name' => 'Alphabooks', 'country_id' => 1],
            ['name' => 'Nhà xuất bản Thế Giới', 'short_name' => 'NXB Thế Giới', 'country_id' => 1],
            ['name' => 'Nhà xuất bản Lao Động', 'short_name' => 'NXB Lao Động', 'country_id' => 1],
            ['name' => 'First News', 'short_name' => 'First News', 'country_id' => 1],
        ];
        foreach ($publishers as $pub) {
            $wpdb->insert($tables['publishers'], $pub);
        }
    }

    // Categories
    if ($wpdb->get_var("SELECT COUNT(*) FROM {$tables['categories']}") == 0) {
        $cats = [
            ['name' => 'Kỹ năng sống', 'slug' => 'ky-nang-song'],
            ['name' => 'Văn học', 'slug' => 'van-hoc'],
            ['name' => 'Kinh doanh', 'slug' => 'kinh-doanh'],
            ['name' => 'Khoa học', 'slug' => 'khoa-hoc'],
            ['name' => 'Lịch sử', 'slug' => 'lich-su'],
            ['name' => 'Thiếu nhi', 'slug' => 'thieu-nhi'],
            ['name' => 'Triết học', 'slug' => 'triet-hoc'],
            ['name' => 'Tâm lý học', 'slug' => 'tam-ly-hoc'],
            ['name' => 'Ngoại ngữ', 'slug' => 'ngoai-ngu'],
            ['name' => 'kinh tế', 'slug' => 'kinh-te'],
            ['name' => 'tiểu thuyết', 'slug' => 'tieu-thuyet'],
            ['name' => 'kỹ năng', 'slug' => 'ky-nang'],
        ];
        foreach ($cats as $cat) {
            $wpdb->insert($tables['categories'], $cat);
        }
    }

    // Authors (sample)
    if ($wpdb->get_var("SELECT COUNT(*) FROM {$tables['authors']}") == 0) {
        $authors = [
            ['full_name' => 'Dale Carnegie', 'country_id' => 2, 'biography' => 'Nhà văn và giảng viên người Mỹ, nổi tiếng với Đắc Nhân Tâm'],
            ['full_name' => 'Paulo Coelho', 'country_id' => 7, 'biography' => 'Nhà văn Brazil nổi tiếng với Nhà Giả Kim'],
            ['full_name' => 'J.K. Rowling', 'country_id' => 3, 'biography' => 'Tác giả người Anh của series Harry Potter'],
            ['full_name' => 'Nguyễn Nhật Ánh', 'country_id' => 1, 'biography' => 'Nhà văn Việt Nam với các tác phẩm về tuổi học trò'],
            ['full_name' => 'Tô Hoài', 'country_id' => 1, 'biography' => 'Nhà văn Việt Nam, tác giả Dế Mèn Phiêu Lưu Ký'],
            ['full_name' => 'Robert T. Kiyosaki', 'country_id' => 2, 'biography' => 'Tác giả Bố Già Bố Nghèo'],
            ['full_name' => 'Yuval Noah Harari', 'country_id' => 6, 'biography' => 'Sử gia Israel, tác giả Sapiens'],
            ['full_name' => 'Adam Grant', 'country_id' => 2, 'biography' => 'Giáo sư tâm lý học, tác giả Tư Duy Ngược'],
            ['full_name' => 'Nam Quốc Cường', 'country_id' => 1, 'biography' => 'Dịch giả và tác giả Việt Nam'],
            ['full_name' => 'George S. Clason', 'country_id' => 2, 'biography' => 'Tác giả Người Giàu Có Nhất Thành Babylon'],
        ];
        foreach ($authors as $author) {
            $wpdb->insert($tables['authors'], $author);
        }
    }

    // Books (simplified sample, you can extend with full data from dump if needed)
    if ($wpdb->get_var("SELECT COUNT(*) FROM {$tables['books']}") == 0) {
        $books = [
            ['isbn' => '9786041149562', 'title' => 'Đắc Nhân Tâm', 'publisher_id' => 1, 'category_id' => 1, 'language' => 'vi', 'published_year' => 2019, 'pages' => 320, 'price' => 85000, 'total_copies' => 6, 'available_copies' => 4, 'location_shelf' => 'A-01-01', 'borrow_count' => 2],
            ['isbn' => '9786041149563', 'title' => 'Nhà Giả Kim', 'publisher_id' => 4, 'category_id' => 2, 'language' => 'vi', 'published_year' => 2018, 'pages' => 228, 'price' => 72000, 'total_copies' => 4, 'available_copies' => 1, 'location_shelf' => 'B-02-03', 'borrow_count' => 3],
            ['isbn' => '9786042127834', 'title' => 'Harry Potter và Hòn Đá Phù Thủy', 'publisher_id' => 2, 'category_id' => 2, 'language' => 'vi', 'published_year' => 2017, 'pages' => 384, 'price' => 95000, 'total_copies' => 3, 'available_copies' => 0],
            // Add more books as needed from the original dump (too many to list here, but you can copy them)
        ];
        foreach ($books as $book) {
            $wpdb->insert($tables['books'], $book);
            $book_id = $wpdb->insert_id;
            // Insert copies for each book (simplified)
            for ($i = 1; $i <= $book['total_copies']; $i++) {
                $wpdb->insert($tables['book_copies'], [
                    'book_id' => $book_id,
                    'barcode' => 'BC-' . str_pad($book_id, 4, '0', STR_PAD_LEFT) . '-' . str_pad($i, 2, '0', STR_PAD_LEFT),
                    'status' => ($i <= $book['total_copies'] - $book['available_copies']) ? 'borrowed' : 'available'
                ]);
            }
        }
    }

    // Settings
    if ($wpdb->get_var("SELECT COUNT(*) FROM {$tables['settings']}") == 0) {
        $settings = [
            ['setting_key' => 'library_name', 'setting_value' => 'Thư Viện Trung Tâm TP.HCM', 'setting_type' => 'string', 'description' => 'Tên thư viện'],
            ['setting_key' => 'library_address', 'setting_value' => '123 Nguyễn Huệ, Q.1, TP.HCM', 'setting_type' => 'string'],
            ['setting_key' => 'library_phone', 'setting_value' => '028 3823 4567', 'setting_type' => 'string'],
            ['setting_key' => 'library_email', 'setting_value' => 'admin@library.vn', 'setting_type' => 'string'],
            ['setting_key' => 'fine_per_day', 'setting_value' => '2000', 'setting_type' => 'integer', 'description' => 'Phí phạt mỗi ngày trễ (VNĐ)'],
            ['setting_key' => 'loan_period_days', 'setting_value' => '14', 'setting_type' => 'integer', 'description' => 'Số ngày mượn mặc định'],
            ['setting_key' => 'max_renewals', 'setting_value' => '2', 'setting_type' => 'integer', 'description' => 'Số lần gia hạn tối đa'],
            ['setting_key' => 'max_books_student', 'setting_value' => '5', 'setting_type' => 'integer'],
            ['setting_key' => 'max_books_teacher', 'setting_value' => '7', 'setting_type' => 'integer'],
            ['setting_key' => 'max_books_public', 'setting_value' => '3', 'setting_type' => 'integer'],
            ['setting_key' => 'reminder_days_before', 'setting_value' => '3', 'setting_type' => 'integer'],
        ];
        foreach ($settings as $setting) {
            $wpdb->insert($tables['settings'], $setting);
        }
    }
}
