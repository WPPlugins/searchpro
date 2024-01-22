<?php
if (!defined('ABSPATH')) exit;

if (!class_exists('berqCache')) {
    require_once optifer_PATH . '/inc/class-berqcache.php';
}
$berqCache = new berqCache();
$berqCache->delete_cache_files();