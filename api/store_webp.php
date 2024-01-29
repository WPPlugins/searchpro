<?php
if (!defined('ABSPATH')) exit;

$webp_img = base64_decode($request->get_param('image'));
$webp_url = sanitize_text_field($request->get_param('url'));
$webp_path = str_replace(get_site_url(), ABSPATH, $webp_url);

// Save the image to the specified path
$store = file_put_contents($webp_path, $webp_img);