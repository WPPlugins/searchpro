<?php
if (!defined('ABSPATH'))
    exit;


function berqwp_is_slug_excludable($slug)
{
    if (empty($slug)) {
        return true;
    }

    $exclude_items = ["elementor_library=", "post_type=", "add_to_wishlist=", "robots.txt", ".html", ".php"];

    foreach ($exclude_items as $item) {
        if (strpos($slug, $item) !== false) {
            return true;
        }
    }

    return false;
}

function warmup_cache_by_slug($slug)
{
    if (empty($slug)) {
        return;
    }

    if (berqwp_is_slug_excludable($slug)) {
        return;
    }

    $url = get_site_url() . $slug;
    $slug_md5 = md5($slug);

    $cache_directory = optifer_cache . '/html/';
    $cache_file = $cache_directory . $slug_md5 . '.html';

    if (!file_exists($cache_file)) {
        update_option($slug_md5, '');
    }


    // API endpoint URL
    $api_endpoint = 'https://boost.berqwp.com/photon';

    // Data to send as POST parameters
    $post_data = array(
        'license_key'               => get_option('berqwp_license_key'),
        'page_url'                  => $url,
        'page_slug'                 => $slug,
        'site_url'                  => get_site_url(),
        'webp_max_width'            => (int) get_option('berqwp_webp_max_width'),
        'webp_quality'              => (int) get_option('berqwp_webp_quality'),
        'img_lazyloading'           => get_option('berqwp_image_lazyloading'),
        'youtube_lazyloading'       => get_option('berqwp_lazyload_youtube_embed'),
        'js_mode'                   => get_option('berqwp_javascript_execution_mode'),
        'key'                       => get_option($slug_md5), // We'll match it on the cloud
        'v'                         => BERQWP_VERSION
    );

    // Set up the request arguments
    $args = array(
        'body'                  => $post_data,  // Pass the POST data here
        'method'                => 'POST',
        // 'blocking'              => false,
        'timeout'               => 60,
        'headers' => array(
            'Content-Type' => 'application/x-www-form-urlencoded', // Adjust content type if needed
        ),
    );

    // Send the POST request
    $response = wp_remote_post($api_endpoint, $args);

    // Check for errors and handle the response
    if (is_wp_error($response)) {
        // There was an error with the request
        error_log( 'Error: ' . $response->get_error_message());
    }
}

function berq_is_localhost()
{
    $whitelist = array('127.0.0.1', '::1');

    if (in_array($_SERVER['REMOTE_ADDR'], $whitelist)) {
        return true;
    }

    return false;
}


function berqwp_extract_most_used_font_face($css)
{
    // Match all font-face declarations
    preg_match_all('/@font-face\s*{[^}]*}/is', $css, $font_face_matches);

    $font_faces = $font_face_matches[0];
    $font_usage_count = [];

    foreach ($font_faces as $font_face) {
        // Extract font family name from the font-face declaration
        if (preg_match('/font-family:\s*([\'"])(.+?)\1/', $font_face, $family_matches)) {
            $font_family = $family_matches[2];

            // Count how many times this font family is used in the CSS
            $font_usage_count[$font_family] = substr_count($css, $font_family);
        }
    }

    // Find the most used font family
    arsort($font_usage_count);
    $most_used_font_family = key($font_usage_count);

    // Return the corresponding font-face declaration
    foreach ($font_faces as $font_face) {
        if (strpos($font_face, $most_used_font_family) !== false) {
            return $font_face;
        }
    }

    return null; // Return null if no font-face found
}

function berqwp_remove_ignore_params($slug) {
    // List of tracking parameters to remove
    $tracking_params = get_option('berq_ignore_urls_params', []);

    // Parse the provided slug
    $url_parts = parse_url($slug);

    // Get the current URL parameters
    $url_params = array();
    if (isset($url_parts['query'])) {
        parse_str($url_parts['query'], $url_params);
    }

    // Remove specified tracking parameters from the URL
    foreach ($tracking_params as $param) {
        if (isset($url_params[$param])) {
            unset($url_params[$param]);
        }
    }

    // Build the new query string
    $new_query_string = http_build_query($url_params);

    // Reconstruct the URL with the new query string
    $new_slug = $url_parts['path'];
    if (!empty($new_query_string)) {
        $new_slug .= '?' . $new_query_string;
    }

    return $new_slug;
}
