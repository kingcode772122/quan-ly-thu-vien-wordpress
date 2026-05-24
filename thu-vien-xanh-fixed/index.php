<?php get_header(); ?>

<?php if (is_front_page()): ?>

<!-- ── HERO BANNER ── -->
<div class="tvx-hero">
    <div class="tvx-hero-inner">
        <div class="tvx-hero-text">
            <h1 class="tvx-hero-title">Chào mừng đến<br><em>Thư Viện Xanh</em></h1>
            <p class="tvx-hero-desc">Kho tàng tri thức với hàng nghìn đầu sách. Tra cứu, đặt trước và mượn sách dễ dàng ngay tại nhà.</p>
            <div class="tvx-hero-actions">
                <a href="<?= esc_url(tvx_library_url()) ?>" class="tvx-btn tvx-btn-primary">
                    🔍 Tra cứu sách ngay
                </a>
                <?php if (!is_user_logged_in()): ?>
                <a href="<?= wp_registration_url() ?>" class="tvx-btn tvx-btn-outline-light">
                    🃏 Đăng ký thẻ miễn phí
                </a>
                <?php else: ?>
                <a href="#" id="tvx-btn-my-loans" class="tvx-btn tvx-btn-outline-light">
                    📋 Phiếu mượn của tôi
                </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="tvx-hero-stats">
            <?php
            global $wpdb;
            $cnt_books   = (int) $wpdb->get_var("SELECT COUNT(*) FROM wp_lib_books WHERE status='active'");
            $cnt_members = (int) $wpdb->get_var("SELECT COUNT(*) FROM wp_lib_members WHERE status='active'");
            $cnt_loans   = (int) $wpdb->get_var("SELECT COUNT(*) FROM wp_lib_loans");
            ?>
            <div class="tvx-stat-card">
                <span class="tvx-stat-num"><?= number_format($cnt_books) ?>+</span>
                <span class="tvx-stat-label">Đầu sách</span>
            </div>
            <div class="tvx-stat-card">
                <span class="tvx-stat-num"><?= number_format($cnt_members) ?>+</span>
                <span class="tvx-stat-label">Thành viên</span>
            </div>
            <div class="tvx-stat-card">
                <span class="tvx-stat-num"><?= number_format($cnt_loans) ?>+</span>
                <span class="tvx-stat-label">Lượt mượn</span>
            </div>
        </div>
    </div>
</div>

<!-- ── SÁCH NỔI BẬT ── -->
<?php
$featured_books = $wpdb->get_results(
    "SELECT b.*, GROUP_CONCAT(DISTINCT a.full_name SEPARATOR ', ') as authors_name
     FROM wp_lib_books b
     LEFT JOIN wp_lib_book_authors ba ON b.id = ba.book_id
     LEFT JOIN wp_lib_authors a ON ba.author_id = a.id
     WHERE b.status='active' AND b.borrow_count > 0
     GROUP BY b.id
     ORDER BY b.borrow_count DESC, b.average_rating DESC
     LIMIT 6"
);
if ($featured_books): ?>
<section class="tvx-section">
    <div class="tvx-section-header">
        <h2 class="tvx-section-title">📚 Sách được mượn nhiều nhất</h2>
        <a href="<?= esc_url(tvx_library_url()) ?>" class="tvx-section-more">Xem tất cả →</a>
    </div>
    <div class="tvx-books-row">
        <?php foreach ($featured_books as $b):
            $avail = (int) $b->available_copies;
            $stars = round((float)$b->average_rating);
        ?>
        <div class="tvx-mini-card" onclick="tvxOpenDetail(<?= $b->id ?>)">
            <div class="tvx-mini-cover">
                <?php if (!empty($b->cover_image)): ?>
                    <img src="<?= esc_url($b->cover_image) ?>" alt="<?= esc_attr($b->title) ?>" loading="lazy">
                <?php else: ?>
                    <div class="tvx-mini-ph">📚</div>
                <?php endif; ?>
                <div class="tvx-mini-badge <?= $avail > 0 ? 'tvx-badge-ok' : 'tvx-badge-no' ?>">
                    <?= $avail > 0 ? 'Còn sách' : 'Hết sách' ?>
                </div>
            </div>
            <div class="tvx-mini-info">
                <div class="tvx-mini-title"><?= esc_html($b->title) ?></div>
                <div class="tvx-mini-author"><?= esc_html($b->authors_name ?: 'Chưa rõ') ?></div>
                <?php if ($b->average_rating > 0): ?>
                <div class="tvx-mini-stars">
                    <?php for ($i=1;$i<=5;$i++) echo '<span style="color:' . ($i<=$stars?'#f39c12':'#dee2e6') . '">★</span>'; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- ── TÍNH NĂNG ── -->
<section class="tvx-section tvx-features-section">
    <div class="tvx-section-header">
        <h2 class="tvx-section-title">Dịch vụ của chúng tôi</h2>
        <p class="tvx-section-sub">Hệ thống quản lý thư viện hiện đại, tiện lợi</p>
    </div>
    <div class="tvx-features-grid">
        <div class="tvx-feature-card">
            <div class="tvx-feature-icon">🔍</div>
            <h3>Tra cứu trực tuyến</h3>
            <p>Tìm kiếm sách theo tên, tác giả, ISBN hoặc danh mục. Xem tình trạng sẵn có theo thời gian thực.</p>
        </div>
        <div class="tvx-feature-card">
            <div class="tvx-feature-icon">🔖</div>
            <h3>Đặt trước sách</h3>
            <p>Đặt trước sách đang hết. Sách sẽ được giữ 3 ngày kể từ khi có sẵn.</p>
        </div>
        <div class="tvx-feature-card">
            <div class="tvx-feature-icon">📋</div>
            <h3>Quản lý phiếu mượn</h3>
            <p>Xem lịch sử mượn sách, theo dõi hạn trả và gia hạn trực tuyến tối đa 2 lần.</p>
        </div>
        <div class="tvx-feature-card">
            <div class="tvx-feature-icon">🃏</div>
            <h3>Thẻ thư viện số</h3>
            <p>Đăng ký thẻ thư viện online, quản lý thông tin và theo dõi hoạt động dễ dàng.</p>
        </div>
    </div>
</section>

<style>
.tvx-hero{background:linear-gradient(135deg,#1a3a5c 0%,#0f2540 60%,#1a3a5c 100%);padding:64px 0;color:#fff}
.tvx-hero-inner{max-width:1200px;margin:0 auto;padding:0 24px;display:flex;align-items:center;gap:48px}
.tvx-hero-text{flex:1}
.tvx-hero-title{font-family:Arial, sans-serif;font-size:2.6rem;line-height:1.2;margin:0 0 16px;font-weight:700}
.tvx-hero-title em{font-style:normal;color:#b8d4f0}
.tvx-hero-desc{font-size:1.1rem;opacity:.9;margin:0 0 28px;line-height:1.6;max-width:480px}
.tvx-hero-actions{display:flex;gap:12px;flex-wrap:wrap}
.tvx-hero-stats{display:flex;flex-direction:column;gap:14px;flex-shrink:0}
.tvx-stat-card{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);border-radius:12px;padding:18px 28px;text-align:center;backdrop-filter:blur(4px);transition:.3s}
.tvx-stat-card:hover{background:rgba(255,255,255,.18)}
.tvx-stat-num{display:block;font-size:1.8rem;font-weight:700;font-family:var(--font-serif)}
.tvx-stat-label{font-size:.85rem;opacity:.8;letter-spacing:.03em}
.tvx-btn-outline-light{background:transparent;border:1.5px solid rgba(255,255,255,.5);color:#fff;padding:11px 22px;border-radius:8px;font-weight:600;text-decoration:none;font-size:.95rem;transition:.2s;display:inline-flex;align-items:center;gap:6px}
.tvx-btn-outline-light:hover{background:rgba(255,255,255,.15);color:#fff;border-color:#fff}

.tvx-section{padding:48px 0}
.tvx-section-header{display:flex;align-items:baseline;justify-content:space-between;margin-bottom:28px;flex-wrap:wrap;gap:8px}
.tvx-section-title{font-family:Arial, sans-serif;font-size:1.6rem;color:#1a3a5c;margin:0}
.tvx-section-sub{color:#6c757d;margin:4px 0 0;font-size:.95rem}
.tvx-section-more{color:#1a3a5c;font-size:.9rem;font-weight:600;text-decoration:none;border-bottom:1px solid #1a3a5c}
.tvx-section-more:hover{color:#2a5080}

.tvx-books-row{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:16px}
.tvx-mini-card{background:#fff;border-radius:12px;overflow:hidden;cursor:pointer;box-shadow:0 2px 10px rgba(0,0,0,.07);transition:transform .25s,box-shadow .25s}
.tvx-mini-card:hover{transform:translateY(-4px);box-shadow:0 10px 24px rgba(0,0,0,.12)}
.tvx-mini-cover{height:180px;background:#f5f6fa;position:relative;display:flex;align-items:center;justify-content:center;overflow:hidden}
.tvx-mini-cover img{width:100%;height:100%;object-fit:cover}
.tvx-mini-ph{font-size:44px;color:#adb5bd}
.tvx-mini-badge{position:absolute;bottom:6px;left:6px;padding:2px 8px;border-radius:20px;font-size:.65rem;font-weight:700}
.tvx-mini-info{padding:10px 12px}
.tvx-mini-title{font-weight:700;font-size:.88rem;color:#1a3a5c;line-height:1.3;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;margin-bottom:4px}
.tvx-mini-author{font-size:.75rem;color:#6c757d;margin-bottom:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.tvx-mini-stars{font-size:.78rem}

.tvx-features-section{}
.tvx-features-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px}
.tvx-feature-card{background:#fff;border-radius:12px;padding:28px 24px;text-align:center;box-shadow:0 2px 10px rgba(0,0,0,.07);transition:transform .25s,box-shadow .25s;border-top:3px solid #1a3a5c}
.tvx-feature-card:hover{transform:translateY(-4px);box-shadow:0 10px 24px rgba(0,0,0,.12)}
.tvx-feature-icon{font-size:2.4rem;margin-bottom:14px;display:block}
.tvx-feature-card h3{font-size:1rem;color:#1a3a5c;margin:0 0 10px;font-weight:700}
.tvx-feature-card p{font-size:.88rem;color:#6c757d;line-height:1.6;margin:0}
.tvx-animate{opacity:0;transform:translateY(20px);transition:opacity .5s,transform .5s}
.tvx-visible{opacity:1;transform:translateY(0)}

@media(max-width:768px){
    .tvx-hero-inner{flex-direction:column;gap:32px}
    .tvx-hero-stats{flex-direction:row;width:100%}
    .tvx-stat-card{flex:1}
    .tvx-hero-title{font-size:2rem}
    .tvx-books-row{grid-template-columns:repeat(auto-fill,minmax(140px,1fr))}
}
</style>

<?php else: ?>

<!-- Normal page / Post -->
<?php if (have_posts()): while (have_posts()): the_post(); ?>
    <article class="tvx-article">
        <h1 class="tvx-page-title"><?php the_title(); ?></h1>
        <div class="tvx-page-content"><?php the_content(); ?></div>
    </article>
<?php endwhile; endif; ?>

<?php endif; ?>

<?php get_footer(); ?>
