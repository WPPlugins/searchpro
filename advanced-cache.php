<?php
/**
 * BerqWP Advanced Cache Drop-in
 */

add_action('template_redirect', function () {
    if (class_exists('berqCache') && !is_admin()) {
        global $berqwp_is_dropin;
        $berqwp_is_dropin = true;
        $berqCache = new berqCache();
        $berqCache->html_cache();
    }
});
