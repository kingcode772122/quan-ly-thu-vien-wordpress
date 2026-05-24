<?php
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

delete_option('lib_db_setup_version');