(function ($) {
    'use strict';

    /* ── Mobile menu toggle ── */
    $('#tvx-mobile-toggle').on('click', function () {
        $('#tvx-nav').toggleClass('tvx-nav-open');
        $(this).toggleClass('tvx-toggle-open');
        $(this).attr('aria-expanded', $('#tvx-nav').hasClass('tvx-nav-open') ? 'true' : 'false');
    });

    /* ── Sticky header shadow on scroll ── */
    const $header = $('#tvx-header');
    $(window).on('scroll', function () {
        $header.toggleClass('tvx-header-scrolled', $(this).scrollTop() > 10);
    });

    /* ── Smooth scroll to anchor ── */
    $('a[href^="#"]').on('click', function (e) {
        const target = $(this.getAttribute('href'));
        if (target.length) {
            e.preventDefault();
            $('html, body').animate({ scrollTop: target.offset().top - 88 }, 400);
        }
    });

    /* ── Animate elements vào viewport ── */
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('tvx-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.tvx-feature-card, .tvx-stat-card').forEach(el => {
            el.classList.add('tvx-animate');
            observer.observe(el);
        });
    }

    /* ======================================================
       TOAST NOTIFICATION
       ====================================================== */
    window.tvxToast = function (msg, type = 'success', duration = 3500) {
        if (!$('#tvx-toast').length) {
            $('body').append('<div id="tvx-toast" class="tvx-toast" style="display:none;"></div>');
        }
        const $t = $('#tvx-toast').first();
        $t.attr('class', 'tvx-toast tvx-toast-' + type).html(msg).fadeIn(250);
        setTimeout(() => $t.fadeOut(400), duration);
    };

    /* ======================================================
       MỞ / ĐÓNG MODAL CHUNG
       ====================================================== */
    function openModal($modal) {
        $modal.css('display', 'flex').hide().fadeIn(200);
        $('body').css('overflow', 'hidden');
    }
    function closeModal($modal) {
        $modal.fadeOut(200);
        $('body').css('overflow', '');
    }

    // Đóng modal khi click overlay
    $(document).on('click', '.tvx-modal-overlay', function () {
        closeModal($(this).closest('.tvx-modal'));
    });
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape') $('.tvx-modal:visible').each(function () { closeModal($(this)); });
    });

    /* ======================================================
       XÁC THỰC TÀI KHOẢN
       ====================================================== */
    function openVerifyModal(autoSend = false) {
        const $modal = $('#tvx-verify-modal');
        if (!$modal.length) {
            tvxToast('Vui lòng đăng nhập để xác thực tài khoản.', 'info');
            return;
        }
        $('#tvx-verify-code').val('');
        openModal($modal);
        if (autoSend) {
            $('#tvx-send-verify-code').trigger('click');
        }
    }

    $('#tvx-btn-verify-account').on('click', function (e) {
        e.preventDefault();
        if (TVX.account_verified) {
            tvxToast('Tài khoản của bạn đã được xác thực.', 'success');
            return;
        }
        openVerifyModal(false);
    });

    $('#tvx-verify-close').on('click', function () {
        closeModal($('#tvx-verify-modal'));
    });

    $('#tvx-send-verify-code').on('click', function () {
        const $btn = $(this);
        $btn.prop('disabled', true).text('Đang gửi...');

        $.post(TVX.ajax_url, {
            action: 'tvx_send_verify_code',
            nonce: TVX.nonce
        }, function (res) {
            if (res.success) {
                tvxToast('✅ ' + res.data.message, 'success', 5000);
                $('#tvx-verify-code').trigger('focus');
                $btn.text('Gửi lại mã');
            } else {
                tvxToast('❌ ' + res.data.message, 'error', 5000);
            }
        }).fail(() => {
            tvxToast('Lỗi kết nối. Vui lòng thử lại.', 'error');
        }).always(() => {
            $btn.prop('disabled', false);
            if ($btn.text() === 'Đang gửi...') $btn.text('Gửi mã');
        });
    });

    $('#tvx-submit-verify-code').on('click', function () {
        const $btn = $(this);
        const code = $('#tvx-verify-code').val().replace(/\D/g, '');
        if (code.length !== 6) {
            tvxToast('Vui lòng nhập đúng mã 6 số.', 'error');
            return;
        }

        $btn.prop('disabled', true).text('Đang xác thực...');
        $.post(TVX.ajax_url, {
            action: 'tvx_verify_account_code',
            nonce: TVX.nonce,
            code: code
        }, function (res) {
            if (res.success) {
                TVX.account_verified = true;
                $('#tvx-btn-verify-account')
                    .removeClass('tvx-verify-needed')
                    .addClass('tvx-verify-ok')
                    .attr('title', 'Tài khoản đã xác thực')
                    .find('span').text('Đã xác thực');
                $('.tvx-book-card .tvx-open-verify').each(function () {
                    const $card = $(this).closest('.tvx-book-card');
                    const bookId = $card.data('book-id');
                    const title = $card.find('.tvx-book-title').text().trim() || 'cuốn sách này';
                    $(this).replaceWith(`<button class="tvx-btn tvx-btn-primary borrow-btn" data-book-id="${bookId}" data-book-title="${escHtml(title)}">📖 Mượn sách</button>`);
                });
                $('.tvx-detail-actions .tvx-open-verify').replaceWith('<button class="tvx-btn tvx-btn-primary" onclick="location.reload()">📖 Tải lại để mượn</button>');
                tvxToast('✅ ' + res.data.message, 'success', 5000);
                closeModal($('#tvx-verify-modal'));
            } else {
                tvxToast('❌ ' + res.data.message, 'error', 5000);
            }
        }).fail(() => {
            tvxToast('Lỗi kết nối. Vui lòng thử lại.', 'error');
        }).always(() => {
            $btn.prop('disabled', false).text('Xác thực');
        });
    });

    $('#tvx-verify-code').on('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 6);
    }).on('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            $('#tvx-submit-verify-code').trigger('click');
        }
    });

    /* ======================================================
       CHI TIẾT SÁCH
       ====================================================== */
    window.tvxOpenDetail = function (bookId) {
        const $modal = $('#tvx-modal');
        $('#tvx-modal-body').html('<div class="tvx-modal-loading">⏳ Đang tải chi tiết sách...</div>');
        openModal($modal);

        $.post(TVX.ajax_url, {
            action: 'tvx_book_detail',
            nonce:   TVX.nonce,
            book_id: bookId
        }, function (res) {
            if (!res.success) { tvxToast(res.data.message, 'error'); return; }
            const b = res.data.book;
            const reviews = res.data.reviews || [];
            const avail = parseInt(b.available_copies);
            const total = parseInt(b.total_copies);
            const pct   = total > 0 ? Math.round(avail / total * 100) : 0;

            // Stars
            const rating = parseFloat(b.average_rating) || 0;
            let starsHtml = '';
            for (let i = 1; i <= 5; i++) {
                starsHtml += `<span style="color:${i <= Math.round(rating) ? '#f39c12' : '#dee2e6'}">★</span>`;
            }

            // Reviews
            let reviewsHtml = '';
            reviews.forEach(r => {
                let rStars = '';
                for (let i = 1; i <= 5; i++) rStars += `<span style="color:${i <= r.rating ? '#f39c12' : '#dee2e6'}">★</span>`;
                reviewsHtml += `<div class="tvx-review-item">
                    <div class="tvx-review-header">
                        <span class="tvx-review-name">${escHtml(r.reviewer_name || 'Ẩn danh')}</span>
                        <span class="tvx-review-stars">${rStars}</span>
                    </div>
                    <div class="tvx-review-text">${escHtml(r.review_text || '')}</div>
                </div>`;
            });

            // Nút action
            let actionBtn = '';
            if (TVX.logged_in && !TVX.account_verified && avail > 0) {
                actionBtn = `<button class="tvx-btn tvx-btn-primary tvx-open-verify" data-auto-send="1">🔐 Xác thực để mượn</button>`;
            } else if (TVX.logged_in && avail > 0) {
                actionBtn = `<button class="tvx-btn tvx-btn-primary borrow-btn" data-book-id="${b.id}" data-book-title="${escHtml(b.title)}">📖 Mượn sách</button>`;
            } else if (!TVX.logged_in) {
                actionBtn = `<a href="${TVX.home_url}wp-login.php" class="tvx-btn tvx-btn-accent">🔐 Đăng nhập để mượn</a>`;
            } else {
                actionBtn = `<button class="tvx-btn tvx-btn-reserve reserve-btn" data-book-id="${b.id}">🔖 Đặt trước</button>`;
            }

            // Review form
            let reviewForm = '';
            if (TVX.logged_in) {
                reviewForm = `<div class="tvx-review-form">
                    <h4>✍️ Đánh giá của bạn</h4>
                    <div class="tvx-star-pick" id="tvx-star-pick">
                        ${[1,2,3,4,5].map(i => `<span data-val="${i}" title="${i} sao">★</span>`).join('')}
                    </div>
                    <textarea id="tvx-review-text" class="tvx-input" style="height:80px;resize:vertical" placeholder="Nhận xét của bạn..."></textarea>
                    <button class="tvx-btn tvx-btn-primary" style="margin-top:10px;flex:none" id="tvx-submit-review" data-book-id="${b.id}">
                        Gửi đánh giá
                    </button>
                </div>`;
            }

            $('#tvx-modal-body').html(`
                <div class="tvx-detail-layout">
                    <div class="tvx-detail-cover">
                        ${b.cover_image
                            ? `<img src="${escHtml(b.cover_image)}" alt="${escHtml(b.title)}">`
                            : `<div class="tvx-detail-cover-ph">📚</div>`}
                    </div>
                    <div class="tvx-detail-info">
                        <h2 class="tvx-detail-title">${escHtml(b.title)}</h2>
                        <div class="tvx-detail-author">✍️ ${escHtml(b.authors_name || 'Chưa rõ')}</div>
                        <div class="tvx-detail-meta-grid">
                            <div class="tvx-detail-meta-item"><label>Danh mục</label><span>${escHtml(b.category_name || 'N/A')}</span></div>
                            <div class="tvx-detail-meta-item"><label>Năm XB</label><span>${escHtml(b.published_year || 'N/A')}</span></div>
                            <div class="tvx-detail-meta-item"><label>ISBN</label><span>${escHtml(b.isbn || 'N/A')}</span></div>
                            <div class="tvx-detail-meta-item"><label>Số trang</label><span>${escHtml(b.pages || 'N/A')}</span></div>
                            <div class="tvx-detail-meta-item"><label>Nhà XB</label><span>${escHtml(b.publisher_name || 'N/A')}</span></div>
                            <div class="tvx-detail-meta-item"><label>Vị trí kệ</label><span>${escHtml(b.location_shelf || 'N/A')}</span></div>
                        </div>
                        <div class="tvx-detail-meta-grid" style="grid-template-columns:1fr;margin-bottom:12px">
                            <div class="tvx-detail-meta-item">
                                <label>Tình trạng</label>
                                <span>Còn <strong>${avail}</strong>/${total} bản • 
                                <div class="tvx-avail-bar" style="display:inline-block;width:80px;vertical-align:middle;margin:0 4px">
                                    <div class="tvx-avail-fill" style="width:${pct}%"></div>
                                </div> ${pct}%</span>
                            </div>
                        </div>
                        ${rating > 0 ? `<div style="margin-bottom:10px">${starsHtml} <small style="color:#6c757d">${rating.toFixed(1)}/5.0</small></div>` : ''}
                        ${b.description ? `<div class="tvx-detail-desc">${escHtml(b.description)}</div>` : ''}
                        <div class="tvx-detail-actions">
                            ${actionBtn}
                        </div>
                    </div>
                </div>
                <div class="tvx-reviews">
                    <h4>💬 Đánh giá (${reviews.length})</h4>
                    ${reviewsHtml || '<p style="color:#6c757d;font-size:.88rem">Chưa có đánh giá nào.</p>'}
                    ${reviewForm}
                </div>
            `);

            // Star picker
            let selectedStar = 0;
            $('#tvx-star-pick span').on('mouseenter', function () {
                const v = parseInt($(this).data('val'));
                $('#tvx-star-pick span').each(function (i) {
                    $(this).toggleClass('active', i < v);
                });
            }).on('mouseleave', function () {
                $('#tvx-star-pick span').each(function (i) {
                    $(this).toggleClass('active', i < selectedStar);
                });
            }).on('click', function () {
                selectedStar = parseInt($(this).data('val'));
                $('#tvx-star-pick').data('rating', selectedStar);
                $(this).trigger('mouseenter');
            });

        }).fail(() => tvxToast('Lỗi kết nối. Vui lòng thử lại.', 'error'));
    };

    // Nút detail-btn
    $(document).on('click', '.detail-btn', function () {
        tvxOpenDetail($(this).data('book-id'));
    });
    $(document).on('click', '.tvx-open-verify', function (e) {
        e.preventDefault();
        openVerifyModal($(this).data('auto-send') == 1);
    });
    $('#tvx-modal-close').on('click', function () {
        closeModal($('#tvx-modal'));
    });

    /* ======================================================
       GỬI ĐÁNH GIÁ
       ====================================================== */
    $(document).on('click', '#tvx-submit-review', function () {
        const $btn    = $(this);
        const bookId  = $btn.data('book-id');
        const rating  = parseInt($('#tvx-star-pick').data('rating'), 10) || 0;
        const comment = $('#tvx-review-text').val().trim();

        if (!rating) { tvxToast('Vui lòng chọn số sao.', 'error'); return; }

        $btn.prop('disabled', true).text('Đang gửi...');
        $.post(TVX.ajax_url, {
            action:  'tvx_submit_review',
            nonce:   TVX.nonce,
            book_id: bookId,
            rating:  rating,
            comment: comment
        }, function (res) {
            if (res.success) {
                tvxToast(res.data.message, 'success');
                $('#tvx-review-text').val('');
                tvxOpenDetail(bookId);
            } else {
                tvxToast(res.data.message, 'error');
            }
        }).always(() => $btn.prop('disabled', false).text('Gửi đánh giá'));
    });

    /* ======================================================
       MƯỢN SÁCH
       ====================================================== */
    $(document).on('click', '.borrow-btn', function () {
        const $btn  = $(this);
        const bookId = $btn.data('book-id');
        const title  = $btn.data('book-title') || 'cuốn sách này';

        if (!TVX.account_verified) {
            tvxToast('Bạn cần xác thực tài khoản trước khi mượn sách.', 'info', 5000);
            openVerifyModal(true);
            return;
        }

        if (!confirm(`Bạn muốn mượn "${title}"?\nHạn trả: 14 ngày kể từ hôm nay.`)) return;

        $btn.prop('disabled', true).html('⏳ Đang xử lý...');

        $.post(TVX.ajax_url, {
            action:  'tvx_borrow_book',
            nonce:   TVX.nonce,
            book_id: bookId
        }, function (res) {
            if (res.success) {
                tvxToast('✅ ' + res.data.message, 'success', 5000);
                // Cập nhật giao diện thẻ sách
                const available = parseInt(res.data.available_copies, 10);
                const total = parseInt(res.data.total_copies, 10);
                const pct = total > 0 ? Math.round(available / total * 100) : 0;
                const $card = $(`.tvx-book-card[data-book-id="${bookId}"]`);
                $card.find('.tvx-badge').removeClass('tvx-badge-ok').addClass('tvx-badge-no').html('❌ Hết sách');
                $btn.replaceWith(`<button class="tvx-btn tvx-btn-reserve reserve-btn" data-book-id="${bookId}">🔖 Đặt trước</button>`);
                // Đóng modal nếu đang mở
                $card.find('.tvx-badge')
                    .toggleClass('tvx-badge-ok', available > 0)
                    .toggleClass('tvx-badge-no', available <= 0)
                    .html(available > 0 ? '✅ Còn sách' : '❌ Hết sách');
                $card.find('.tvx-avail-fill').css('width', pct + '%');
                $card.find('.tvx-avail-text').text(`Còn ${available}/${total} bản`);
                $card.find('.borrow-btn, .reserve-btn').replaceWith('<button class="tvx-btn tvx-btn-ghost" disabled>✅ Đã mượn</button>');
                closeModal($('#tvx-modal'));
            } else {
                tvxToast('❌ ' + res.data.message, 'error');
                $btn.prop('disabled', false).html('📖 Mượn sách');
            }
        }).fail(() => {
            tvxToast('Lỗi kết nối. Vui lòng thử lại.', 'error');
            $btn.prop('disabled', false).html('📖 Mượn sách');
        });
    });

    /* ======================================================
       ĐẶT TRƯỚC SÁCH
       ====================================================== */
    $(document).on('click', '.reserve-btn', function () {
        const $btn   = $(this);
        const bookId = $btn.data('book-id');

        if (!TVX.logged_in) {
            tvxToast('Vui lòng đăng nhập để đặt trước sách.', 'info');
            return;
        }
        if (!confirm('Bạn muốn đặt trước cuốn sách này? Sách sẽ được giữ trong 3 ngày.')) return;

        $btn.prop('disabled', true).html('⏳ Đang xử lý...');

        $.post(TVX.ajax_url, {
            action:  'tvx_reserve_book',
            nonce:   TVX.nonce,
            book_id: bookId
        }, function (res) {
            if (res.success) {
                tvxToast('🔖 ' + res.data.message, 'success', 5000);
                $btn.html('✅ Đã đặt trước').prop('disabled', true);
            } else {
                tvxToast('❌ ' + res.data.message, 'error');
                $btn.prop('disabled', false).html('🔖 Đặt trước');
            }
        }).fail(() => {
            tvxToast('Lỗi kết nối. Vui lòng thử lại.', 'error');
            $btn.prop('disabled', false).html('🔖 Đặt trước');
        });
    });

    /* ======================================================
       PHIẾU MƯỢN CỦA TÔI
       ====================================================== */
    function loadMyLoans() {
        const $modal = $('#tvx-loans-modal');
        $('#tvx-loans-body').html('<div class="tvx-modal-loading">⏳ Đang tải phiếu mượn...</div>');
        openModal($modal);

        $.post(TVX.ajax_url, {
            action: 'tvx_my_loans',
            nonce:  TVX.nonce
        }, function (res) {
            if (!res.success) { tvxToast(res.data.message, 'error'); return; }
            const loans  = res.data.loans  || [];
            const member = res.data.member;

            if (!member) {
                $('#tvx-loans-body').html(`
                    <h2 style="margin:0 0 16px;color:#1a3a5c">📋 Phiếu mượn</h2>
                    <div class="tvx-empty">
                        <div class="tvx-empty-icon">🃏</div>
                        <h3>Chưa có thẻ thư viện</h3>
                        <p>Vui lòng đăng ký thẻ thư viện để sử dụng dịch vụ mượn sách.</p>
                    </div>`);
                return;
            }

            const active   = loans.filter(l => l.status === 'active' || l.status === 'overdue');
            const returned = loans.filter(l => l.status === 'returned');

            function renderLoans(list) {
                if (!list.length) return '<p style="color:#6c757d;text-align:center;padding:20px">Không có phiếu nào.</p>';
                return list.map(l => {
                    const isOverdue = l.status === 'overdue' || (l.status === 'active' && new Date(l.due_date) < new Date());
                    const statusClass = l.status === 'returned' ? 'status-returned' : (isOverdue ? 'status-overdue' : 'status-active');
                    const statusLabel = l.status === 'returned' ? '✅ Đã trả' : (isOverdue ? '⚠️ Quá hạn' : '📖 Đang mượn');
                    const coverHtml = l.cover_image
                        ? `<img src="${escHtml(l.cover_image)}" alt="" class="tvx-loan-cover">`
                        : `<div class="tvx-loan-cover">📚</div>`;
                    const renewBtn = (l.status === 'active' && parseInt(l.renewals) < parseInt(l.max_renewals))
                        ? `<button class="tvx-btn tvx-btn-outline tvx-btn-sm renew-btn" data-loan-id="${l.id}" style="flex:none">↺ Gia hạn (còn ${l.max_renewals - l.renewals} lần)</button>`
                        : '';
                    return `<div class="tvx-loan-item">
                        ${coverHtml}
                        <div class="tvx-loan-info">
                            <div class="tvx-loan-title">${escHtml(l.title)}</div>
                            <div class="tvx-loan-code">Mã: ${escHtml(l.loan_code)}</div>
                            <div class="tvx-loan-dates">📅 Mượn: ${l.loan_date} &nbsp;|&nbsp; Hạn trả: <strong>${l.due_date}</strong>
                            ${l.return_date ? ` &nbsp;|&nbsp; Trả: ${l.return_date}` : ''}
                            </div>
                            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-top:6px">
                                <span class="tvx-loan-status ${statusClass}">${statusLabel}</span>
                                ${l.fine_amount > 0 && l.status !== 'returned' ? `<span style="color:#c0392b;font-size:.78rem">Phạt: ${parseInt(l.fine_amount).toLocaleString('vi-VN')}đ</span>` : ''}
                            </div>
                            <div class="tvx-loan-actions">${renewBtn}</div>
                        </div>
                    </div>`;
                }).join('');
            }

            $('#tvx-loans-body').html(`
                <div class="tvx-loans-header">
                    <h2>📋 Phiếu mượn của tôi</h2>
                    <p style="color:#6c757d;font-size:.88rem;margin:4px 0 0">
                        Đang mượn: <strong>${member.current_borrow}/${member.max_borrow}</strong> &nbsp;|&nbsp;
                        Tổng đã mượn: <strong>${member.total_borrowed}</strong>
                        ${parseInt(member.unpaid_fines) > 0 ? ` &nbsp;|&nbsp; <span style="color:#c0392b">Phạt chưa đóng: ${parseInt(member.unpaid_fines).toLocaleString('vi-VN')}đ</span>` : ''}
                    </p>
                </div>
                <div class="tvx-loans-tabs">
                    <button class="tvx-loans-tab active" data-tab="active">Đang mượn (${active.length})</button>
                    <button class="tvx-loans-tab" data-tab="returned">Đã trả (${returned.length})</button>
                </div>
                <div id="tvx-tab-active">${renderLoans(active)}</div>
                <div id="tvx-tab-returned" style="display:none">${renderLoans(returned)}</div>
            `);

            // Tab switch
            $('.tvx-loans-tab').on('click', function () {
                const tab = $(this).data('tab');
                $('.tvx-loans-tab').removeClass('active');
                $(this).addClass('active');
                $('#tvx-tab-active, #tvx-tab-returned').hide();
                $(`#tvx-tab-${tab}`).show();
            });
        }).fail(() => tvxToast('Lỗi kết nối.', 'error'));
    }

    $('#tvx-btn-my-loans, #tvx-btn-my-loans-sidebar').on('click', function (e) {
        e.preventDefault();
        if (!TVX.logged_in) { tvxToast('Vui lòng đăng nhập.', 'info'); return; }
        loadMyLoans();
    });
    $('#tvx-loans-close').on('click', function () { closeModal($('#tvx-loans-modal')); });

    /* ======================================================
       GIA HẠN PHIẾU MƯỢN
       ====================================================== */
    $(document).on('click', '.renew-btn', function () {
        const $btn   = $(this);
        const loanId = $btn.data('loan-id');

        if (!confirm('Bạn muốn gia hạn phiếu mượn này thêm 14 ngày?')) return;
        $btn.prop('disabled', true).text('⏳ Đang gia hạn...');

        $.post(TVX.ajax_url, {
            action:  'tvx_renew_loan',
            nonce:   TVX.nonce,
            loan_id: loanId
        }, function (res) {
            if (res.success) {
                tvxToast('✅ ' + res.data.message, 'success', 5000);
                // Reload lại danh sách phiếu
                setTimeout(loadMyLoans, 1500);
            } else {
                tvxToast('❌ ' + res.data.message, 'error');
                $btn.prop('disabled', false).text('↺ Gia hạn');
            }
        }).fail(() => { tvxToast('Lỗi kết nối.', 'error'); $btn.prop('disabled', false).text('↺ Gia hạn'); });
    });

    /* ======================================================
       ĐĂNG KÝ THẺ THƯ VIỆN
       ====================================================== */
    $('#tvx-btn-register-card').on('click', function () {
        openModal($('#tvx-register-modal'));
    });

    $('#tvx-reg-submit').on('click', function () {
        const $btn    = $(this);
        const name    = $('#tvx-reg-name').val().trim();
        const phone   = $('#tvx-reg-phone').val().trim();
        const address = $('#tvx-reg-address').val().trim();
        const gender  = $('#tvx-reg-gender').val();

        if (!name) { tvxToast('Vui lòng nhập họ tên.', 'error'); return; }

        $btn.prop('disabled', true).html('⏳ Đang đăng ký...');

        $.post(TVX.ajax_url, {
            action:    'tvx_register_card',
            nonce:     TVX.nonce,
            full_name: name,
            phone:     phone,
            address:   address,
            gender:    gender
        }, function (res) {
            if (res.success) {
                tvxToast('✅ ' + res.data.message, 'success', 6000);
                closeModal($('#tvx-register-modal'));
                setTimeout(() => location.reload(), 2000);
            } else {
                tvxToast('❌ ' + res.data.message, 'error');
                $btn.prop('disabled', false).html('✅ Đăng ký thẻ');
            }
        }).fail(() => { tvxToast('Lỗi kết nối.', 'error'); $btn.prop('disabled', false).html('✅ Đăng ký thẻ'); });
    });

    /* ── Helper: escape HTML ── */
    function escHtml(str) {
        return String(str || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

}(jQuery));
