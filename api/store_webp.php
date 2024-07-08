<?php
if (!defined('ABSPATH')) exit;

$webp_img = base64_decode($request->get_param('image'));
$webp_url = sanitize_text_field($request->get_param('url'));
$webp_path = str_replace(get_site_url(), ABSPATH, $webp_url);
$license_key_hash = sanitize_text_field($request->get_param('license_key_hash'));

if (empty($license_key_hash) || $license_key_hash !== md5(get_option('berqwp_license_key'))) {
    global $berq_log;
    $berq_log->error("Exiting... Invalid license key.");
    return;
}

// Save the image to the specified path
$store = file_put_contents($webp_path, $webp_img);
unset($webp_img);