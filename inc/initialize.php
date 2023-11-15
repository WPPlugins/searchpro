<?php
if (!defined('ABSPATH')) exit;

if (get_option('berqwp_enable_sandbox') == null) {
    update_option('berqwp_enable_sandbox', 0);
}

if (get_option('berqwp_enable_cache_for_loggedin') == null) {
    update_option('berqwp_enable_cache_for_loggedin', 0);
}

if (get_option('berqwp_cache_lifespan') == null) {
    update_option('berqwp_cache_lifespan', 10);
}

if (get_option('berqwp_webp_max_width') == null) {
    update_option('berqwp_webp_max_width', 1920);
}

if (get_option('berqwp_webp_quality') == null) {
    update_option('berqwp_webp_quality', 90);
}

if (get_option('berqwp_image_lazyloading') == null) {
    update_option('berqwp_image_lazyloading', 1);
}

if (get_option('berqwp_disable_emojis') == null) {
    update_option('berqwp_disable_emojis', 1);
}

if (get_option('berqwp_lazyload_youtube_embed') == null) {
    update_option('berqwp_lazyload_youtube_embed', 1);
}

if (get_option('berqwp_javascript_execution_mode') == null) {
    update_option('berqwp_javascript_execution_mode', 1);
}

if (get_option('berqwp_enable_preload_mostly_used_font') == null) {
    update_option('berqwp_enable_preload_mostly_used_font', 0);
}
