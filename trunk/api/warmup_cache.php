<?php
if (!defined('ABSPATH')) exit;

$slug = $request->get_param('slug');

if (!empty($slug)) {
    warmup_cache_by_slug($slug);
    return;
}