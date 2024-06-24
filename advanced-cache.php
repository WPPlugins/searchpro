<?php
/**
 * BerqWP Advanced Cache Drop-in
 */

add_action('wp', function () {
    if (!is_admin()) {
        if (class_exists('berqCache')) {
            $berqCache = new berqCache();
            $berqCache->html_cache();
        }
    }
}, 2);