<?php
/**
 * Plugin Name:       BerqWP Lite
 * Plugin URI:        https://berqwp.com
 * Description:       Automated Core Web Vitals Solution For WordPress. Optimize user experience, SEO and your growth.
 * Version:           1.3.53
 * Requires at least: 5.4
 * Requires PHP:      7.4
 * Author:            Berqier
 * Author URI:        https://berqier.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
*/

if (!defined('ABSPATH')) exit;

define('optifer_PATH', plugin_dir_path(__FILE__));
define('optifer_URL', plugin_dir_url(__FILE__));
define('optifer_cache', WP_CONTENT_DIR . '/cache/berqwp/');
define('BERQWP_VERSION', '1.3.53');
define('BERQWP_MAX_WARMUP_REQUESTS', 1);  // The maximum number of requests in our rate limit window.
define('BERQWP_WARMUP_RATE_LIMIT_WINDOW', 125);  // Time window for rate limit in seconds, i.e., 5 minutes.


if (!file_exists(optifer_cache)) {
	mkdir(optifer_cache, 0755, true);
}

require_once optifer_PATH . '/inc/initialize.php';

if (isset($_GET['generating_critical_css'])) {
	return;
}

if (isset($_GET['nocache'])) {
	return;
}

if (get_option('berqwp_enable_sandbox') == 1 && !isset($_GET['berqwp']) && !is_admin() && !isset($_POST)) {
	return;
}


require_once optifer_PATH . '/vendor/autoload.php';
require_once optifer_PATH . '/vendor/woocommerce/action-scheduler/action-scheduler.php';
require_once optifer_PATH . '/inc/helper-functions.php';
require_once optifer_PATH . '/inc/class-berqwp.php';
require_once optifer_PATH . '/inc/class-berqimages.php';
require_once optifer_PATH . '/inc/class-berqcache.php';
