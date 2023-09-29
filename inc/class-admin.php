<?php

if (!class_exists('spro_admin')) {
    class spro_admin {
        function __construct() {
            add_action('admin_menu', [$this, 'register_menu']);
        }

        function register_menu() {
            add_menu_page(
                'SearchPro',      // Page title
                'SearchPro',      // Menu title
                'manage_options',         // Capability required to see the menu
                'searchpro',       // Slug name to refer to the menu
                [$this, 'page'], // The function to display the page content
                'dashicons-admin-generic', // Icon URL (optional)
                100                        // Position in menu order (optional)
            );
        }

        function page() {
            require SPRO_PATH . 'admin/admin_page.php';
        }
    }

    $spro_admin = new spro_admin();
}