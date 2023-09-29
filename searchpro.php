<?php
/**
 * Plugin Name:         SearchPro - Live search
 * Description:         Live search posts, pages, products, categories using a shortcode with improved User Experience.
 * Version:             1.1
 * Requires at least:   5.2
 * Requires PHP:        7.0
 * Author:              Berqier
 * Author URI:          https://berqier.com
 * License:             GPL v2 or later
 * License URI:         https://www.gnu.org/licenses/gpl-2.0.html
 */

if (!defined('ABSPATH')) {
    exit();
}

define('SPRO_PATH', plugin_dir_path(__FILE__));
define('SPRO_URL', plugin_dir_url(__FILE__));
define('SPRO_VERSION', '1.1');

if (!is_admin()) {
    require SPRO_PATH . 'public/class-searchpro.php';
    require SPRO_PATH . 'inc/class-searchresult.php';
}
require SPRO_PATH . 'inc/class-admin.php';
