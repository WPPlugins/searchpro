<?php
if (!defined('ABSPATH')) exit;

$slug = $request->get_param('slug');
$is_forced = (bool) $request->get_param('force');

if (!empty($slug)) {
    error_log("warming up the cache $slug");
    warmup_cache_by_slug($slug, $is_forced);
    return;
}