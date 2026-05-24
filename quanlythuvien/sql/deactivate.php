<?php
if (!defined('ABSPATH')) {
    exit;
}

function lib_db_setup_deactivate() {
    // Nothing to do; we keep tables for data persistence.
    // If you want to drop tables on deactivation, uncomment the code below (not recommended).
    /*
    global $wpdb;
    $prefix = $wpdb->prefix . 'lib_';
    $tables = ['countries', 'publishers', 'categories', 'authors', 'books', 'book_authors', 'book_copies', 'members', 'loans', 'fines', 'renewals', 'reservations', 'reviews', 'notifications', 'activity_logs', 'daily_stats', 'settings'];
    foreach ($tables as $table) {
        $wpdb->query("DROP TABLE IF EXISTS {$prefix}{$table}");
    }
    delete_option('lib_db_setup_version');
    */
}