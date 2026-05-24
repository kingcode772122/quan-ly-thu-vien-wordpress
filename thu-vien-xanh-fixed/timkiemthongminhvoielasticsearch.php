<?php
/**
 * Template Name: Tim kiem thong minh voi Elasticsearch
 * Description: Trang tim kiem sach bang Elasticsearch local.
 */

defined('ABSPATH') || exit;

global $wpdb;

const TVX_ES_ENDPOINT = 'http://localhost:9200';
const TVX_ES_INDEX = 'tvx_books';

if (!function_exists('tvx_es_request')) {
    function tvx_es_request(string $method, string $path, ?array $body = null): array {
        $url = rtrim(TVX_ES_ENDPOINT, '/') . '/' . ltrim($path, '/');
        $args = [
            'method'  => $method,
            'timeout' => 8,
            'headers' => ['Content-Type' => 'application/json'],
        ];
        if ($body !== null) {
            $args['body'] = wp_json_encode($body, JSON_UNESCAPED_UNICODE);
        }

        $response = wp_remote_request($url, $args);
        if (is_wp_error($response)) {
            return ['ok' => false, 'status' => 0, 'data' => null, 'error' => $response->get_error_message()];
        }

        $status = (int) wp_remote_retrieve_response_code($response);
        $raw = (string) wp_remote_retrieve_body($response);
        $data = $raw !== '' ? json_decode($raw, true) : null;

        return [
            'ok'     => $status >= 200 && $status < 300,
            'status' => $status,
            'data'   => $data,
            'error'  => $status >= 400 ? ($data['error']['reason'] ?? 'Elasticsearch request failed') : '',
        ];
    }
}

if (!function_exists('tvx_es_mysql_search')) {
    function tvx_es_mysql_search(string $keyword, int $category, int $year, string $status, int $per_page, int $offset): array {
        global $wpdb;

        $where = "WHERE b.status = 'active'";
        $params = [];

        if ($keyword !== '') {
            $like = '%' . $wpdb->esc_like($keyword) . '%';
            $where .= " AND (b.title LIKE %s OR b.isbn LIKE %s OR b.isbn13 LIKE %s OR b.description LIKE %s OR a.full_name LIKE %s OR c.name LIKE %s)";
            array_push($params, $like, $like, $like, $like, $like, $like);
        }
        if ($category > 0) {
            $where .= " AND b.category_id = %d";
            $params[] = $category;
        }
        if ($year > 0) {
            $where .= " AND b.published_year = %d";
            $params[] = $year;
        }
        if ($status === 'available') {
            $where .= " AND b.available_copies > 0";
        } elseif ($status === 'borrowed') {
            $where .= " AND b.available_copies = 0";
        }

        $from = "FROM wp_lib_books b
            LEFT JOIN wp_lib_book_authors ba ON b.id = ba.book_id
            LEFT JOIN wp_lib_authors a ON ba.author_id = a.id
            LEFT JOIN wp_lib_categories c ON b.category_id = c.id
            $where";

        $count_sql = $params
            ? $wpdb->prepare("SELECT COUNT(DISTINCT b.id) $from", $params)
            : "SELECT COUNT(DISTINCT b.id) $from";
        $total = (int) $wpdb->get_var($count_sql);

        $data_params = array_merge($params, [$per_page, $offset]);
        $data_sql = $wpdb->prepare(
            "SELECT b.*, GROUP_CONCAT(DISTINCT a.full_name SEPARATOR ', ') AS authors_name, c.name AS category_name
             $from
             GROUP BY b.id
             ORDER BY b.title ASC
             LIMIT %d OFFSET %d",
            $data_params
        );

        return ['total' => $total, 'books' => $wpdb->get_results($data_sql), 'source' => 'mysql'];
    }
}

if (!function_exists('tvx_es_fetch_books_by_ids')) {
    function tvx_es_fetch_books_by_ids(array $ids): array {
        global $wpdb;

        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        if (!$ids) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($ids), '%d'));
        $field_list = implode(',', $ids);
        $sql = $wpdb->prepare(
            "SELECT b.*, GROUP_CONCAT(DISTINCT a.full_name SEPARATOR ', ') AS authors_name, c.name AS category_name
             FROM wp_lib_books b
             LEFT JOIN wp_lib_book_authors ba ON b.id = ba.book_id
             LEFT JOIN wp_lib_authors a ON ba.author_id = a.id
             LEFT JOIN wp_lib_categories c ON b.category_id = c.id
             WHERE b.id IN ($placeholders)
             GROUP BY b.id
             ORDER BY FIELD(b.id, $field_list)",
            $ids
        );

        return $wpdb->get_results($sql);
    }
}

if (!function_exists('tvx_es_search_books')) {
    function tvx_es_search_books(string $keyword, int $category, int $year, string $status, int $per_page, int $offset): array {
        $filters = [['term' => ['status' => 'active']]];
        if ($category > 0) {
            $filters[] = ['term' => ['category_id' => $category]];
        }
        if ($year > 0) {
            $filters[] = ['term' => ['published_year' => $year]];
        }
        if ($status === 'available') {
            $filters[] = ['range' => ['available_copies' => ['gt' => 0]]];
        } elseif ($status === 'borrowed') {
            $filters[] = ['term' => ['available_copies' => 0]];
        }

        $must = $keyword !== ''
            ? [[
                'multi_match' => [
                    'query'     => $keyword,
                    'fields'    => ['title^5', 'isbn^5', 'isbn13^5', 'authors^4', 'category^2', 'description', 'tags'],
                    'type'      => 'best_fields',
                    'fuzziness' => 'AUTO',
                    'operator'  => 'and',
                ],
            ]]
            : [['match_all' => (object) []]];

        $query = [
            'from'  => $offset,
            'size'  => $per_page,
            'track_total_hits' => true,
            'query' => [
                'bool' => [
                    'must'   => $must,
                    'filter' => $filters,
                ],
            ],
            'highlight' => [
                'pre_tags'  => ['<mark>'],
                'post_tags' => ['</mark>'],
                'fields'    => [
                    'title'       => new stdClass(),
                    'authors'     => new stdClass(),
                    'description' => new stdClass(),
                ],
            ],
        ];

        $response = tvx_es_request('POST', TVX_ES_INDEX . '/_search', $query);
        if (!$response['ok']) {
            return ['ok' => false, 'error' => $response['error'] ?: 'Khong ket noi duoc Elasticsearch'];
        }

        $hits = $response['data']['hits']['hits'] ?? [];
        $ids = array_map(static fn($hit) => (int) ($hit['_source']['book_id'] ?? $hit['_id'] ?? 0), $hits);

        return [
            'ok'    => true,
            'total' => (int) ($response['data']['hits']['total']['value'] ?? 0),
            'books' => tvx_es_fetch_books_by_ids($ids),
        ];
    }
}

if (!function_exists('tvx_es_reindex_books')) {
    function tvx_es_reindex_books(): array {
        global $wpdb;

        $mapping = [
            'settings' => [
                'analysis' => [
                    'analyzer' => [
                        'tvx_vi_search' => [
                            'tokenizer' => 'standard',
                            'filter'    => ['lowercase', 'asciifolding'],
                        ],
                    ],
                ],
            ],
            'mappings' => [
                'properties' => [
                    'book_id'          => ['type' => 'integer'],
                    'title'            => ['type' => 'text', 'analyzer' => 'tvx_vi_search'],
                    'isbn'             => ['type' => 'keyword'],
                    'isbn13'           => ['type' => 'keyword'],
                    'authors'          => ['type' => 'text', 'analyzer' => 'tvx_vi_search'],
                    'category'         => ['type' => 'text', 'analyzer' => 'tvx_vi_search'],
                    'category_id'      => ['type' => 'integer'],
                    'published_year'   => ['type' => 'integer'],
                    'description'      => ['type' => 'text', 'analyzer' => 'tvx_vi_search'],
                    'tags'             => ['type' => 'text', 'analyzer' => 'tvx_vi_search'],
                    'status'           => ['type' => 'keyword'],
                    'available_copies' => ['type' => 'integer'],
                    'total_copies'     => ['type' => 'integer'],
                    'average_rating'   => ['type' => 'float'],
                    'updated_at'       => ['type' => 'date', 'format' => 'yyyy-MM-dd HH:mm:ss||strict_date_optional_time'],
                ],
            ],
        ];

        tvx_es_request('DELETE', TVX_ES_INDEX);
        $create = tvx_es_request('PUT', TVX_ES_INDEX, $mapping);
        if (!$create['ok']) {
            return ['ok' => false, 'count' => 0, 'message' => $create['error'] ?: 'Khong tao duoc index Elasticsearch'];
        }

        $books = $wpdb->get_results(
            "SELECT b.*, GROUP_CONCAT(DISTINCT a.full_name SEPARATOR ', ') AS authors_name, c.name AS category_name
             FROM wp_lib_books b
             LEFT JOIN wp_lib_book_authors ba ON b.id = ba.book_id
             LEFT JOIN wp_lib_authors a ON ba.author_id = a.id
             LEFT JOIN wp_lib_categories c ON b.category_id = c.id
             GROUP BY b.id"
        );

        $bulk = '';
        foreach ($books as $book) {
            $bulk .= wp_json_encode(['index' => ['_index' => TVX_ES_INDEX, '_id' => (int) $book->id]]) . "\n";
            $bulk .= wp_json_encode([
                'book_id'          => (int) $book->id,
                'title'            => (string) $book->title,
                'isbn'             => (string) $book->isbn,
                'isbn13'           => (string) $book->isbn13,
                'authors'          => (string) $book->authors_name,
                'category'         => (string) $book->category_name,
                'category_id'      => (int) $book->category_id,
                'published_year'   => (int) $book->published_year,
                'description'      => (string) $book->description,
                'tags'             => (string) $book->tags,
                'status'           => (string) $book->status,
                'available_copies' => (int) $book->available_copies,
                'total_copies'     => (int) $book->total_copies,
                'average_rating'   => (float) $book->average_rating,
                'updated_at'       => (string) $book->updated_at,
            ], JSON_UNESCAPED_UNICODE) . "\n";
        }

        if ($bulk !== '') {
            $response = wp_remote_request(rtrim(TVX_ES_ENDPOINT, '/') . '/_bulk', [
                'method'  => 'POST',
                'timeout' => 20,
                'headers' => ['Content-Type' => 'application/x-ndjson'],
                'body'    => $bulk,
            ]);
            if (is_wp_error($response)) {
                return ['ok' => false, 'count' => 0, 'message' => $response->get_error_message()];
            }
            $data = json_decode((string) wp_remote_retrieve_body($response), true);
            if ((int) wp_remote_retrieve_response_code($response) >= 300 || !empty($data['errors'])) {
                return ['ok' => false, 'count' => 0, 'message' => 'Bulk index co loi. Kiem tra Elasticsearch logs.'];
            }
        }

        tvx_es_request('POST', TVX_ES_INDEX . '/_refresh');

        return ['ok' => true, 'count' => count($books), 'message' => 'Da dong bo ' . count($books) . ' sach vao Elasticsearch.'];
    }
}

$search_keyword = isset($_GET['q']) ? sanitize_text_field(wp_unslash($_GET['q'])) : '';
$filter_cat = isset($_GET['category']) ? absint($_GET['category']) : 0;
$filter_year = isset($_GET['year']) ? absint($_GET['year']) : 0;
$filter_status = isset($_GET['status']) ? sanitize_key(wp_unslash($_GET['status'])) : '';
$paged = max(1, absint($_GET['paged'] ?? 1));
$per_page = 9;
$offset = ($paged - 1) * $per_page;
$reindex_notice = null;

if (current_user_can('manage_options') && isset($_GET['tvx_es_reindex'])) {
    $nonce = isset($_GET['_wpnonce']) ? sanitize_text_field(wp_unslash($_GET['_wpnonce'])) : '';
    $reindex_notice = wp_verify_nonce($nonce, 'tvx_es_reindex')
        ? tvx_es_reindex_books()
        : ['ok' => false, 'message' => 'Nonce khong hop le, vui long thu lai.'];
}

$es_result = tvx_es_search_books($search_keyword, $filter_cat, $filter_year, $filter_status, $per_page, $offset);
$using_fallback = false;
if (empty($es_result['ok'])) {
    $using_fallback = true;
    $mysql_result = tvx_es_mysql_search($search_keyword, $filter_cat, $filter_year, $filter_status, $per_page, $offset);
    $books = $mysql_result['books'];
    $total_books = $mysql_result['total'];
    $es_error = $es_result['error'] ?? 'Elasticsearch chua san sang';
} else {
    $books = $es_result['books'];
    $total_books = $es_result['total'];
    $es_error = '';
}

$total_pages = (int) ceil($total_books / $per_page);
$categories = $wpdb->get_results(
    "SELECT c.*, COUNT(b.id) AS book_count
     FROM wp_lib_categories c
     LEFT JOIN wp_lib_books b ON c.id = b.category_id AND b.status = 'active'
     GROUP BY c.id
     ORDER BY c.sort_order ASC, c.name ASC"
);
$tvx_account_verified = is_user_logged_in() ? tvx_is_account_verified(get_current_user_id()) : false;

get_header();
?>

<div id="tvx-modal" class="tvx-modal" style="display:none;" role="dialog" aria-modal="true">
    <div class="tvx-modal-overlay"></div>
    <div class="tvx-modal-box">
        <button class="tvx-modal-close" id="tvx-modal-close" aria-label="Dong">x</button>
        <div id="tvx-modal-body"><div class="tvx-modal-loading">Dang tai...</div></div>
    </div>
</div>

<main class="tvx-es-wrap">
    <section class="tvx-es-hero">
        <div>
            <p class="tvx-es-kicker">Elasticsearch local: <?= esc_html(TVX_ES_ENDPOINT) ?></p>
            <h1>Tim kiem thong minh</h1>
            <p>Tim sach theo ten, tac gia, ISBN, danh muc va mo ta bang index <strong><?= esc_html(TVX_ES_INDEX) ?></strong>.</p>
        </div>
        <?php if (current_user_can('manage_options')): ?>
            <a class="tvx-es-sync" href="<?= esc_url(wp_nonce_url(add_query_arg('tvx_es_reindex', '1'), 'tvx_es_reindex')) ?>">Dong bo lai Elasticsearch</a>
        <?php endif; ?>
    </section>

    <?php if ($reindex_notice): ?>
        <div class="tvx-es-alert <?= !empty($reindex_notice['ok']) ? 'tvx-es-alert-ok' : 'tvx-es-alert-bad' ?>">
            <?= esc_html($reindex_notice['message']) ?>
        </div>
    <?php endif; ?>

    <?php if ($using_fallback): ?>
        <div class="tvx-es-alert tvx-es-alert-warn">
            Elasticsearch chua san sang hoac index chua dung: <?= esc_html($es_error) ?>. Trang dang tam tim bang MySQL.
        </div>
    <?php endif; ?>

    <form method="get" action="" class="tvx-es-searchbar">
        <input type="search" name="q" value="<?= esc_attr($search_keyword) ?>" placeholder="Nhap ten sach, tac gia, ISBN..." autofocus>
        <select name="category">
            <option value="">Tat ca danh muc</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int) $cat->id ?>" <?= selected($filter_cat, (int) $cat->id, false) ?>>
                    <?= esc_html($cat->name) ?> (<?= (int) $cat->book_count ?>)
                </option>
            <?php endforeach; ?>
        </select>
        <select name="year">
            <option value="">Tat ca nam</option>
            <?php for ($year = (int) date('Y'); $year >= 2000; $year--): ?>
                <option value="<?= $year ?>" <?= selected($filter_year, $year, false) ?>><?= $year ?></option>
            <?php endfor; ?>
        </select>
        <select name="status">
            <option value="">Tat ca tinh trang</option>
            <option value="available" <?= selected($filter_status, 'available', false) ?>>Con sach</option>
            <option value="borrowed" <?= selected($filter_status, 'borrowed', false) ?>>Het sach</option>
        </select>
        <button type="submit">Tim kiem</button>
    </form>

    <div class="tvx-es-resultbar">
        <?php if ($search_keyword !== ''): ?>
            Tim thay <strong><?= number_format_i18n($total_books) ?></strong> ket qua cho "<em><?= esc_html($search_keyword) ?></em>"
        <?php else: ?>
            Hien thi <strong><?= count($books) ?></strong> / <?= number_format_i18n($total_books) ?> dau sach
        <?php endif; ?>
        <?php if ($search_keyword || $filter_cat || $filter_year || $filter_status): ?>
            <a href="<?= esc_url(get_permalink()) ?>">Xoa bo loc</a>
        <?php endif; ?>
    </div>

    <?php if ($books): ?>
        <div class="tvx-books-grid">
            <?php foreach ($books as $book):
                $avail = (int) $book->available_copies;
                $total = max(0, (int) $book->total_copies);
                $pct = $total > 0 ? round($avail / $total * 100) : 0;
                $stars = round((float) $book->average_rating);
            ?>
                <article class="tvx-book-card" data-book-id="<?= (int) $book->id ?>">
                    <div class="tvx-badge <?= $avail > 0 ? 'tvx-badge-ok' : 'tvx-badge-no' ?>"><?= $avail > 0 ? 'Con sach' : 'Het sach' ?></div>
                    <div class="tvx-book-cover" onclick="tvxOpenDetail(<?= (int) $book->id ?>)">
                        <?php if (!empty($book->cover_image)): ?>
                            <img src="<?= esc_url($book->cover_image) ?>" alt="<?= esc_attr($book->title) ?>" loading="lazy">
                        <?php else: ?>
                            <div class="tvx-cover-ph">Book</div>
                        <?php endif; ?>
                    </div>
                    <div class="tvx-book-info">
                        <h3 class="tvx-book-title" onclick="tvxOpenDetail(<?= (int) $book->id ?>)"><?= esc_html($book->title) ?></h3>
                        <?php if (!empty($book->authors_name)): ?><div class="tvx-book-author">Tac gia: <?= esc_html($book->authors_name) ?></div><?php endif; ?>
                        <?php if (!empty($book->category_name)): ?><div class="tvx-book-cat">Danh muc: <?= esc_html($book->category_name) ?></div><?php endif; ?>
                        <?php if ((float) $book->average_rating > 0): ?>
                            <div class="tvx-stars">
                                <?php for ($i = 1; $i <= 5; $i++): ?><span class="<?= $i <= $stars ? 'tvx-star-on' : 'tvx-star-off' ?>">*</span><?php endfor; ?>
                                <small><?= number_format((float) $book->average_rating, 1) ?></small>
                            </div>
                        <?php endif; ?>
                        <div class="tvx-book-meta">
                            <?php if ($book->published_year): ?><span>Nam <?= esc_html($book->published_year) ?></span><?php endif; ?>
                            <?php if ($book->isbn): ?><span>ISBN <?= esc_html($book->isbn) ?></span><?php endif; ?>
                            <span><?= (int) $total ?> ban</span>
                        </div>
                        <div class="tvx-avail-bar"><div class="tvx-avail-fill" style="width:<?= (int) $pct ?>%"></div></div>
                        <div class="tvx-avail-text">Con <?= (int) $avail ?>/<?= (int) $total ?> ban</div>
                        <?php if (!empty($book->description)): ?><p class="tvx-book-desc"><?= esc_html(wp_trim_words($book->description, 16, '...')) ?></p><?php endif; ?>
                        <div class="tvx-card-actions">
                            <?php if (is_user_logged_in() && !$tvx_account_verified && $avail > 0): ?>
                                <button class="tvx-btn tvx-btn-primary tvx-open-verify" data-auto-send="1">Xac thuc de muon</button>
                            <?php elseif (is_user_logged_in() && $avail > 0): ?>
                                <button class="tvx-btn tvx-btn-primary borrow-btn" data-book-id="<?= (int) $book->id ?>" data-book-title="<?= esc_attr($book->title) ?>">Muon sach</button>
                            <?php elseif (!is_user_logged_in()): ?>
                                <a href="<?= esc_url(wp_login_url(get_permalink())) ?>" class="tvx-btn tvx-btn-accent">Dang nhap</a>
                            <?php else: ?>
                                <button class="tvx-btn tvx-btn-reserve reserve-btn" data-book-id="<?= (int) $book->id ?>">Dat truoc</button>
                            <?php endif; ?>
                            <button class="tvx-btn tvx-btn-ghost detail-btn" data-book-id="<?= (int) $book->id ?>">Chi tiet</button>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if ($total_pages > 1): ?>
            <nav class="tvx-pagination" aria-label="Phan trang">
                <?php
                $current_url = remove_query_arg('paged');
                if ($paged > 1): ?><a href="<?= esc_url(add_query_arg('paged', $paged - 1, $current_url)) ?>" class="tvx-page-btn">Truoc</a><?php endif;
                for ($p = max(1, $paged - 2); $p <= min($total_pages, $paged + 2); $p++): ?>
                    <a href="<?= esc_url(add_query_arg('paged', $p, $current_url)) ?>" class="tvx-page-btn <?= $p === $paged ? 'tvx-page-active' : '' ?>"><?= $p ?></a>
                <?php endfor;
                if ($paged < $total_pages): ?><a href="<?= esc_url(add_query_arg('paged', $paged + 1, $current_url)) ?>" class="tvx-page-btn">Sau</a><?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php else: ?>
        <div class="tvx-empty">
            <div class="tvx-empty-icon">No result</div>
            <h3>Khong tim thay sach</h3>
            <p>Thu tu khoa khac hoac dong bo lai Elasticsearch neu index chua co du lieu.</p>
        </div>
    <?php endif; ?>
</main>

<style>
.tvx-es-wrap{max-width:1360px;margin:0 auto;padding:32px 20px 56px}
.tvx-es-hero{display:flex;align-items:flex-end;justify-content:space-between;gap:24px;background:#12324f;color:#fff;border-radius:14px;padding:34px 30px;margin-bottom:20px}
.tvx-es-kicker{margin:0 0 8px;color:#c9d8e6;font-size:.86rem}
.tvx-es-hero h1{margin:0 0 8px;font-size:2rem}
.tvx-es-hero p{margin:0;max-width:720px;color:#eef5fb}
.tvx-es-sync{background:#fff;color:#12324f;text-decoration:none;border-radius:8px;padding:11px 15px;font-weight:700;white-space:nowrap}
.tvx-es-alert{border-radius:10px;padding:12px 14px;margin-bottom:14px;background:#eef5fb;color:#12324f}
.tvx-es-alert-ok{background:#e8f5ef;color:#1f7a4d}
.tvx-es-alert-bad{background:#fee9e7;color:#a33126}
.tvx-es-alert-warn{background:#fff5df;color:#7a4a00}
.tvx-es-searchbar{display:grid;grid-template-columns:minmax(260px,1fr) 190px 150px 170px auto;gap:10px;background:#fff;border-radius:12px;padding:14px;box-shadow:0 2px 10px rgba(0,0,0,.07);margin-bottom:18px}
.tvx-es-searchbar input,.tvx-es-searchbar select{width:100%;border:1.5px solid #dee2e6;border-radius:8px;padding:10px 11px;font-size:.92rem;outline:none}
.tvx-es-searchbar input:focus,.tvx-es-searchbar select:focus{border-color:#1a3a5c;box-shadow:0 0 0 3px rgba(26,58,92,.1)}
.tvx-es-searchbar button{border:0;border-radius:8px;background:#1a3a5c;color:#fff;font-weight:700;padding:10px 18px;cursor:pointer}
.tvx-es-resultbar{display:flex;align-items:center;justify-content:space-between;gap:12px;background:#fff;border-radius:10px;padding:12px 16px;margin-bottom:20px;box-shadow:0 1px 4px rgba(0,0,0,.06)}
.tvx-es-resultbar a{color:#1a3a5c;font-weight:700}
.tvx-books-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px}
.tvx-book-card{background:#fff;border-radius:12px;overflow:hidden;position:relative;box-shadow:0 2px 10px rgba(0,0,0,.07);transition:transform .25s,box-shadow .25s;display:flex;flex-direction:column}
.tvx-book-card:hover{transform:translateY(-4px);box-shadow:0 10px 28px rgba(0,0,0,.12)}
.tvx-badge{position:absolute;top:10px;right:10px;padding:4px 10px;border-radius:20px;font-size:.72rem;font-weight:700;z-index:2}
.tvx-badge-ok{background:#e8f5ef;color:#27ae60}.tvx-badge-no{background:#fee9e7;color:#c0392b}
.tvx-book-cover{height:200px;background:#f5f6fa;display:flex;align-items:center;justify-content:center;cursor:pointer;overflow:hidden}
.tvx-book-cover img{width:100%;height:100%;object-fit:cover;transition:transform .3s}.tvx-book-card:hover .tvx-book-cover img{transform:scale(1.04)}
.tvx-cover-ph{font-size:1.1rem;color:#8b98a6}
.tvx-book-info{padding:16px;flex:1;display:flex;flex-direction:column;gap:7px}
.tvx-book-title{font-size:1rem;font-weight:700;color:#1a3a5c;margin:0;cursor:pointer;line-height:1.4;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.tvx-book-author,.tvx-book-cat{font-size:.82rem;color:#6c757d}.tvx-stars{display:flex;align-items:center;gap:2px;font-size:.9rem}.tvx-star-on{color:#f39c12}.tvx-star-off{color:#dee2e6}
.tvx-book-meta{display:flex;flex-wrap:wrap;gap:8px}.tvx-book-meta span{font-size:.74rem;color:#868e96}
.tvx-avail-bar{height:4px;background:#dee2e6;border-radius:2px;overflow:hidden}.tvx-avail-fill{height:100%;background:#27ae60;border-radius:2px}.tvx-avail-text{font-size:.74rem;color:#6c757d}
.tvx-book-desc{font-size:.82rem;color:#6c757d;line-height:1.5;margin:0;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.tvx-card-actions{display:flex;gap:8px;margin-top:auto;padding-top:10px}.tvx-btn{display:inline-flex;align-items:center;justify-content:center;gap:5px;padding:9px 14px;border:none;border-radius:8px;font-size:.82rem;font-weight:700;cursor:pointer;transition:all .2s;text-decoration:none;white-space:nowrap;flex:1}
.tvx-btn-primary{background:#1a3a5c;color:#fff}.tvx-btn-accent{background:#e67e22;color:#fff}.tvx-btn-reserve{background:#f8f9fa;color:#1a3a5c;border:1.5px solid #1a3a5c}.tvx-btn-ghost{background:#f0f5fa;color:#495057}
.tvx-pagination{display:flex;justify-content:center;gap:8px;margin-top:34px;flex-wrap:wrap}.tvx-page-btn{padding:8px 14px;background:#fff;border-radius:8px;text-decoration:none;color:#343a40;box-shadow:0 1px 4px rgba(0,0,0,.08)}.tvx-page-active,.tvx-page-btn:hover{background:#1a3a5c;color:#fff}
.tvx-empty{text-align:center;padding:56px 20px;background:#fff;border-radius:12px}.tvx-empty h3{margin:8px 0;color:#343a40}.tvx-empty p{color:#6c757d}
@media(max-width:980px){.tvx-es-hero{align-items:flex-start;flex-direction:column}.tvx-es-searchbar{grid-template-columns:1fr 1fr}.tvx-es-searchbar input{grid-column:1/-1}.tvx-es-searchbar button{grid-column:1/-1}}
@media(max-width:640px){.tvx-es-wrap{padding:18px 12px 40px}.tvx-es-hero{padding:24px 18px}.tvx-es-searchbar{grid-template-columns:1fr}.tvx-books-grid{grid-template-columns:1fr}.tvx-es-resultbar{align-items:flex-start;flex-direction:column}}
</style>

<?php get_footer(); ?>
