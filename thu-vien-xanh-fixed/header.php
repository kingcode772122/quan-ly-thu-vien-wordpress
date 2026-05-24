<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1a3a5c">
    <?php wp_head(); ?>
</head>
<body <?php body_class('tvx-body'); ?>>
<?php wp_body_open(); ?>

<?php
$tvx_header_keyword = isset($_GET['q'])
    ? sanitize_text_field(wp_unslash($_GET['q']))
    : (isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '');
?>

<div class="tvx-site-wrap">

    <div class="tvx-topbar">
        <div class="tvx-topbar-inner">
            <div class="tvx-topbar-left">
                <span class="tvx-topbar-icon">📍</span>
                <span>Thư viện mở cửa: Thứ 2 - Thứ 6, 7:30 - 17:00</span>
            </div>
            <div class="tvx-topbar-right">
                <?php if (is_user_logged_in()):
                    $user = wp_get_current_user(); ?>
                    <span>Xin chào, <strong><?= esc_html($user->display_name) ?></strong></span>
                    <span class="tvx-topbar-sep">|</span>
                    <a href="<?= esc_url(wp_logout_url(home_url('/'))) ?>">Đăng xuất</a>
                <?php else: ?>
                    <a href="<?= esc_url(wp_login_url(get_permalink())) ?>">Đăng nhập</a>
                    <span class="tvx-topbar-sep">|</span>
                    <a href="<?= esc_url(wp_registration_url()) ?>">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <header class="tvx-header" id="tvx-header">
        <div class="tvx-header-inner">

            <a href="<?= esc_url(home_url('/')) ?>" class="tvx-logo">
                <?php if (has_custom_logo()):
                    the_custom_logo();
                else: ?>
                <div class="tvx-logo-text">
                    <div class="tvx-logo-icon">📚</div>
                    <div class="tvx-logo-name">
                        <span class="tvx-logo-main">Thư Viện Xanh</span>
                        <span class="tvx-logo-sub">Hệ thống thư viện số</span>
                    </div>
                </div>
                <?php endif; ?>
            </a>

            <div class="tvx-header-search">
                <form role="search" method="get" action="<?= esc_url(tvx_library_url()); ?>" class="tvx-search-form">
                    <input type="search" name="q"
                           placeholder="Tìm sách, tác giả, ISBN..."
                           value="<?= esc_attr($tvx_header_keyword) ?>"
                           class="tvx-search-input" />
                    <button type="submit" class="tvx-search-btn" aria-label="Tìm kiếm">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                        </svg>
                    </button>
                </form>
            </div>

            <div class="tvx-header-actions">
                <?php if (is_user_logged_in()): ?>
                <a href="#" class="tvx-action-btn" id="tvx-btn-my-loans" title="Phiếu mượn của tôi">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14,2 14,8 20,8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                    </svg>
                    <span>Phiếu mượn</span>
                </a>
                <?php endif; ?>
                <?php if (is_user_logged_in()):
                    $tvx_verified = tvx_is_account_verified(get_current_user_id()); ?>
                <button type="button"
                        class="tvx-action-btn tvx-verify-trigger <?= $tvx_verified ? 'tvx-verify-ok' : 'tvx-verify-needed' ?>"
                        id="tvx-btn-verify-account"
                        title="<?= esc_attr($tvx_verified ? 'Tài khoản đã xác thực' : 'Xác thực tài khoản') ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.68-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                    <span><?= $tvx_verified ? 'Đã xác thực' : 'Xác thực tài khoản' ?></span>
                </button>
                <?php endif; ?>
                <a href="<?= esc_url(tvx_library_url()) ?>" class="tvx-action-btn tvx-action-primary">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                    </svg>
                    <span>Tra cứu sách</span>
                </a>
                <a href="<?= esc_url(tvx_elasticsearch_search_url()) ?>" class="tvx-action-btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.35-4.35"/>
                        <path d="M8 11h6"/>
                        <path d="M11 8v6"/>
                    </svg>
                    <span>Tra cứu thông minh</span>
                </a>
            </div>

            <button class="tvx-mobile-toggle" id="tvx-mobile-toggle" aria-label="Mở menu" aria-controls="tvx-nav" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>

        </div>
    </header>

    <nav class="tvx-nav" id="tvx-nav">
        <div class="tvx-nav-inner">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'menu_class'     => 'tvx-nav-list',
                'container'      => false,
                'fallback_cb'    => function () {
                    $gioi_thieu = get_permalink(get_page_by_path('gioi-thieu')) ?: '#';
                    $noi_quy    = get_permalink(get_page_by_path('noi-quy'))    ?: '#';
                    $lien_he    = get_permalink(get_page_by_path('lien-he'))    ?: '#';
                    global $post;
                    $slug = isset($post) ? $post->post_name : '';
                    echo '<ul class="tvx-nav-list">';
                    echo '<li class="' . ($slug==='' && is_front_page() ? 'tvx-nav-active' : '') . '"><a href="' . esc_url(home_url('/')) . '">Trang chủ</a></li>';
                    echo '<li class="' . ($slug==='thu-vien' ? 'tvx-nav-active' : '') . '"><a href="' . esc_url(tvx_library_url()) . '">Tra cứu sách</a></li>';
                    echo '<li class="' . ($slug==='tim-kiem-thong-minh' ? 'tvx-nav-active' : '') . '"><a href="' . esc_url(tvx_elasticsearch_search_url()) . '">Tra cứu thông minh</a></li>';
                    echo '<li class="' . ($slug==='gioi-thieu' ? 'tvx-nav-active' : '') . '"><a href="' . esc_url($gioi_thieu) . '">Giới thiệu</a></li>';
                    echo '<li class="' . ($slug==='noi-quy' ? 'tvx-nav-active' : '') . '"><a href="' . esc_url($noi_quy) . '">Nội quy</a></li>';
                    echo '<li class="' . ($slug==='lien-he' ? 'tvx-nav-active' : '') . '"><a href="' . esc_url($lien_he) . '">Liên hệ</a></li>';
                    echo '<li class="' . ($slug==='blog' || is_singular('post') ? 'tvx-nav-active' : '') . '"><a href="' . esc_url(tvx_blog_url()) . '">Blog</a></li>';
                    echo '</ul>';
                },
            ]);
            ?>
            <div class="tvx-nav-extra">
                <span class="tvx-nav-hotline">☎ Hotline: 1800-xxxx</span>
            </div>
            <form role="search" method="get" action="<?= esc_url(tvx_library_url()); ?>" class="tvx-mobile-search tvx-search-form">
                <input type="search" name="q"
                       placeholder="Tìm sách, tác giả, ISBN..."
                       value="<?= esc_attr($tvx_header_keyword) ?>"
                       class="tvx-search-input" />
                <button type="submit" class="tvx-search-btn" aria-label="Tìm kiếm">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                    </svg>
                </button>
            </form>
        </div>
    </nav>

    <?php if (is_user_logged_in()): ?>
    <div id="tvx-verify-modal" class="tvx-modal" style="display:none;" role="dialog" aria-modal="true" aria-labelledby="tvx-verify-title">
        <div class="tvx-modal-overlay"></div>
        <div class="tvx-modal-box tvx-verify-box">
            <button class="tvx-modal-close" id="tvx-verify-close" aria-label="Đóng">✕</button>
            <h2 id="tvx-verify-title">Xác thực tài khoản</h2>
            <p class="tvx-verify-desc">Nhấn gửi mã, hệ thống sẽ gửi mã 6 số về email đăng ký của bạn. Email được gửi qua cấu hình WP Mail SMTP hiện tại.</p>
            <div class="tvx-verify-email">Email: <strong><?= esc_html(wp_get_current_user()->user_email) ?></strong></div>
            <div class="tvx-verify-code-row">
                <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="6" id="tvx-verify-code" class="tvx-verify-code" placeholder="000000" autocomplete="one-time-code">
                <button type="button" class="tvx-btn tvx-btn-primary" id="tvx-send-verify-code">Gửi mã</button>
            </div>
            <button type="button" class="tvx-btn tvx-btn-navy tvx-verify-submit" id="tvx-submit-verify-code">Xác thực</button>
            <div class="tvx-verify-note">Mã có hiệu lực 10 phút và chỉ dùng một lần.</div>
        </div>
    </div>
    <?php endif; ?>

    <div id="tvx-toast" class="tvx-toast" style="display:none;"></div>

    <?php if (!is_front_page()): ?>
    <div class="tvx-breadcrumb-wrap">
        <div class="tvx-container">
            <?php tvx_breadcrumb(); ?>
        </div>
    </div>
    <?php endif; ?>

    <main class="tvx-main" id="tvx-main">
        <div class="tvx-container">
