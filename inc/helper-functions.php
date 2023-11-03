<?php
if (!defined('ABSPATH')) exit;

function get_file_age_in_hours($file_path)
{
    // Check if the file exists
    if (!file_exists($file_path)) {
        return false;
    }

    // Get the file modification time
    $file_modification_time = filemtime($file_path);

    // Get the current time
    $current_time = time();

    // Find the difference in seconds
    $age_seconds = $current_time - $file_modification_time;

    // Convert the difference to hours
    $age_hours = $age_seconds / 3600;

    return $age_hours;
}

function berqwp_is_slug_excludable($slug) {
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
    $cache_key = 'berq_cache_html_' . md5($slug);
    $cache_directory = optifer_cache . '/html/';
    $cache_file = $cache_directory . $cache_key . '.html';
    $optifer_folder = optifer_cache . '/critical-css/';

    // Delete cache file if expired
    if (get_option('berqwp_cache_lifespan') !== 0) {
        if (get_file_age_in_hours($cache_file) > get_option('berqwp_cache_lifespan')) {
            if (is_file($cache_file)) {
                unlink($cache_file);
            }
        }
    }

    if (!file_exists($optifer_folder . '/desktop_' . md5($slug) . '.css')) {
        
        $critical_css_url = add_query_arg('generating_critical_css', '', $url);
        berqwp_gen_critical_css($critical_css_url);

        if (is_file($cache_file)) {
            unlink($cache_file);
        }

    }

    if (!file_exists($cache_file) && file_exists($optifer_folder . '/desktop_' . md5($slug) . '.css')) {
        $url = add_query_arg('creating_cache', '', $url);
        wp_remote_get($url, array('timeout' => 20));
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

function berqwp_gen_critical_css($critical_css_url)
{
    $slug = str_replace(get_site_url(), "", $critical_css_url);
    // $slug = str_replace('?generating_critical_css','',$slug);
    $slug = explode('?generating_critical_css', $slug)[0];


    if (empty($critical_css_url)) {
        return false;
    }

    $url = 'https://api-critical.hamzamairaj.dev/';
    // API URL
    if (str_contains($_SERVER['HTTP_HOST'], '.local')) {
        $url = 'http://critical.local/critical/';
    }
    $optifer_folder = optifer_cache . '/critical-css/';

    // For Desktop

    // Query parameters
    $params = [
        'url' => $critical_css_url,
        'w' => '1440',
        'h' => '100000',
    ];

    // Add the parameters to the API URL
    $api_url_with_params = add_query_arg($params, $url);

    // Make the API request
    $response = wp_remote_get($api_url_with_params, array('timeout' => 60, 'sslverify' => str_contains($_SERVER['HTTP_HOST'], '.local') ? false : true));

    // Check for errors
    if (is_wp_error($response)) {
        // Handle the error
        $error_message = $response->get_error_message();
        echo "Error: $error_message";
        return false;
    } else {
        // Retrieve the response body
        $response_body = wp_remote_retrieve_body($response);
        if (isset(json_decode($response_body, true)['status']) && json_decode($response_body, true)['status'] == 'error') {
            return false;
        }

        if (!is_dir($optifer_folder)) {
            mkdir($optifer_folder, 0755, true);
        }
        file_put_contents($optifer_folder . '/desktop_' . md5($slug) . '.css', $response_body);
    }
}


function berqwp_extract_most_used_font_face($css) {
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
