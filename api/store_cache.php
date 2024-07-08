<?php
if (!defined('ABSPATH')) exit;

$status = sanitize_text_field($request->get_param('status'));
$key = sanitize_text_field($request->get_param('key'));
$license_key_hash = sanitize_text_field($request->get_param('license_key_hash'));
$html = base64_decode($request->get_param('html'));
$slug = sanitize_text_field($request->get_param('page_slug'));

if (empty($license_key_hash) || $license_key_hash !== md5(get_option('berqwp_license_key'))) {
    global $berq_log;
    $berq_log->error("Exiting... Invalid license key.");
    return;
}

if ($status == 'success' && !empty($request->get_param('html'))) {
    // Define the cache directory
    $cache_directory = optifer_cache . '/html/';

    // Create the cache directory if it doesn't exist
    if (!file_exists($cache_directory)) {
        mkdir($cache_directory, 0755, true);
    }

    $cache_file = $cache_directory . md5($slug) . '.html';
    
    // update_option( md5($slug), $key );
    file_put_contents($cache_file, $html);
    
    if (bwp_is_gzip_supported()) {
        $cache_file = $cache_directory . md5($slug) . '.gz';
        $html = gzencode($html, 9);
        file_put_contents($cache_file, $html);
    }
    
    
    do_action('berqwp_stored_page_cache', $slug);
    
    global $berq_log;
    $berq_log->info("Stored cache for $slug");
    
    
}
unset($html); // release memory