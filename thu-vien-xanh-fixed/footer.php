        </div><!-- .tvx-container -->
    </main><!-- .tvx-main -->

    <!-- ── FOOTER ── -->
    <footer class="tvx-footer">
        <?php
        global $wpdb;
        $tvx_fs = [];
        $tvx_fs_rows = $wpdb->get_results("SELECT setting_key, setting_value FROM wp_lib_settings", ARRAY_A);
        foreach ($tvx_fs_rows as $r) $tvx_fs[$r['setting_key']] = $r['setting_value'];
        $f_name    = $tvx_fs['library_name']    ?? 'Thư Viện Xanh';
        $f_address = $tvx_fs['library_address'] ?? '123 Đường Sách, Quận 1, TP.HCM';
        $f_phone   = $tvx_fs['library_phone']   ?? '1800-xxxx';
        $f_email   = $tvx_fs['library_email']   ?? 'lienhe@thuvienxanh.vn';
        ?>
        <div class="tvx-footer-top">
            <div class="tvx-container">
                <div class="tvx-footer-grid">

                    <!-- Cột 1: Giới thiệu -->
                    <div class="tvx-footer-col">
                        <div class="tvx-footer-logo">
                            <span class="tvx-footer-logo-icon">📚</span>
                            <span class="tvx-footer-logo-name">Thư Viện Xanh</span>
                        </div>
                        <p class="tvx-footer-desc">
                            Hệ thống thư viện số hiện đại, phục vụ nhu cầu đọc sách và tra cứu tài liệu của cộng đồng.
                        </p>
                        <div class="tvx-footer-social">
                            <a href="#" class="tvx-social-link" aria-label="Facebook">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                            </a>
                            <a href="#" class="tvx-social-link" aria-label="Youtube">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 0 0-1.95 1.96A29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58A2.78 2.78 0 0 0 3.41 19.6C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 0 0 1.95-1.95A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"/><polygon fill="#fff" points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Cột 2: Dịch vụ -->
                    <div class="tvx-footer-col">
                        <h4 class="tvx-footer-heading">Dịch vụ</h4>
                        <ul class="tvx-footer-links">
                            <li><a href="<?= get_permalink(get_page_by_path('thu-vien')) ?>">Tra cứu sách</a></li>
                            <li><a href="<?= get_permalink(get_page_by_path('thu-vien')) ?>">Đặt trước sách</a></li>
                            <li><a href="<?= get_permalink(get_page_by_path('thu-vien')) ?>">Đăng ký thẻ thư viện</a></li>
                            <li><a href="#">Gia hạn sách online</a></li>
                            <li><a href="#">Góc đọc sách điện tử</a></li>
                        </ul>
                    </div>

                    <!-- Cột 3: Thông tin -->
                    <div class="tvx-footer-col">
                        <h4 class="tvx-footer-heading">Thông tin</h4>
                        <ul class="tvx-footer-links">
                            <li><a href="<?= esc_url(get_permalink(get_page_by_path('gioi-thieu'))) ?>">Giới thiệu</a></li>
                            <li><a href="<?= esc_url(get_permalink(get_page_by_path('noi-quy'))) ?>">Nội quy thư viện</a></li>
                            <li><a href="<?= esc_url(get_permalink(get_page_by_path('lien-he'))) ?>">Liên hệ</a></li>
                        </ul>
                    </div>

                    <!-- Cột 4: Liên hệ -->
                    <div class="tvx-footer-col">
                        <h4 class="tvx-footer-heading">Liên hệ</h4>
                        <ul class="tvx-footer-contact">
                            <li>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <span><?= esc_html($f_address) ?></span>
                            </li>
                            <li>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                <span><?= esc_html($f_phone) ?></span>
                            </li>
                            <li>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                <span><?= esc_html($f_email) ?></span>
                            </li>
                            <li>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12,6 12,12 16,14"/></svg>
                                <span>Thứ 2 – Thứ 6: 7:30 – 17:00</span>
                            </li>
                        </ul>
                    </div>

                </div><!-- .tvx-footer-grid -->
            </div><!-- .tvx-container -->
        </div><!-- .tvx-footer-top -->

        <div class="tvx-footer-bottom">
            <div class="tvx-container">
                <div class="tvx-footer-bottom-inner">
                    <p>© <?= date('Y') ?> Thư Viện Xanh. Bảo lưu mọi quyền.</p>
                    <p>Được xây dựng bởi <strong>Library Manager Pro</strong></p>
                </div>
            </div>
        </div>
    </footer>

</div><!-- .tvx-site-wrap -->

<?php wp_footer(); ?>
</body>
</html>
