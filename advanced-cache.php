<?php
/**
 * BerqWP Advanced Cache Drop-in
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp', function () {
    if (class_exists('berqCache')) {
        global $berqwp_is_dropin;
        $berqwp_is_dropin = true;
        header('X-BerqWP: HIT from advanced-cache');
        $berqCache = new berqCache();
        $berqCache->html_cache();
    }
});
