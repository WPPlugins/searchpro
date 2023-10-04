<?php
if (!defined('ABSPATH'))
    exit;

require_once optifer_PATH . 'php-selector/selector.inc';
if (class_exists('berqWP')) {
    class berqCache extends berqWP
    {
        function __construct()
        {
            // Generate HTML Cache
            add_action('template_redirect', [$this, 'html_cache']);

            // Add clear cache link to admin bar
            add_action('admin_bar_menu', [$this, 'add_clear_cache_link_to_admin_bar'], 999);

            // Flush cache
            add_action('admin_post_clear_cache', [$this, 'handle_clear_cache_action']);

            // Delete and regenerate critical CSS
            add_action('admin_post_delete_critical_css', [$this, 'handle_delete_critical_css_action']);

            // Delete and regenerate a page critical CSS
            add_action('admin_post_regen_critical_css_page', [$this, 'handle_regen_critical_css_page_action']);

            // Purge a page cache
            add_action('admin_post_berq_purge_page', [$this, 'handle_berq_purge_page_action']);

            // Clear page cache on update
            add_action('save_post', [$this, 'clear_cache_on_post_udpate'], 10, 3);

            // Automattic cache warmup
            add_action('init', [$this, 'warmup_queue']);
            add_action('warmup_cache_by_slug', [$this, 'handle_warmup_cache_by_slug']);
            add_action('admin_notices', [$this, 'cache_warmup_admin_notice']);

        }

        function warmup_queue()
        {
            if (!get_transient('berqwp_doing_cache_warmup')) {
                $post_types = get_option('berqwp_post_type_names');

                $args = array(
                    'post_type' => $post_types,
                    'posts_per_page' => -1,
                    'fields' => 'ids',
                    'post_status' => 'publish',
                );

                $query = new WP_Query($args);

                // Calculate the total number of pages
                $total_posts = count($query->posts);

                $posts_per_batch = 2;
                $total_pages = ceil($total_posts / $posts_per_batch);


                // Schedule the events
                if (false === as_has_scheduled_action('warmup_cache_by_slug')) {
                    for ($page = 1; $page <= $total_pages; $page++) {
                        as_schedule_single_action(time() + (60 * $page), 'warmup_cache_by_slug', array($page));
                    }
                }
            }


        }

        function can_send_warmup_request()
        {
            $requests_sent = get_transient('berqwp_warmup_requests_count');

            // If we haven't set the rate limiting transient yet, or if we're still below our rate, return true.
            if (false === $requests_sent || $requests_sent < BERQWP_MAX_WARMUP_REQUESTS) {
                return true;
            }

            return false;
        }

        function update_warmup_request_count()
        {
            $requests_sent = get_transient('berqwp_warmup_requests_count');

            if (false === $requests_sent) {
                // If this is the first request in our window, set the transient with a timeout.
                set_transient('berqwp_warmup_requests_count', 1, BERQWP_WARMUP_RATE_LIMIT_WINDOW);
            } else {
                // Otherwise, just increment the counter.
                set_transient('berqwp_warmup_requests_count', ++$requests_sent, BERQWP_WARMUP_RATE_LIMIT_WINDOW);
            }
        }



        function handle_warmup_cache_by_slug($page)
        {
            // error_log('-page-' . $page);
            if ($this->can_send_warmup_request()) {
                // error_log('page-' . $page);
                $this->warmup_cache($page);
                $this->update_warmup_request_count();
            } else {
                // You've hit the rate limit.
                $retry_after_seconds = 200; // Retry after 10 minutes. You can adjust this time as needed.
                as_schedule_single_action(time() + $retry_after_seconds, 'warmup_cache_by_slug', array($page));
            }
        }



        function clear_cache_on_post_udpate($post_id, $post, $update)
        {
            // If this is just a revision, don't run the function.
            if (wp_is_post_revision($post_id)) {
                return;
            }

            $post_url = get_permalink($post_id);
            $slug = str_replace(get_site_url(), '', $post_url);
            $cache_key = 'berq_cache_html_' . md5($slug);
            $cache_directory = optifer_cache . '/html/';
            $cache_file = $cache_directory . $cache_key . '.html';

            if (file_exists($cache_file)) {
                unlink($cache_file);
            }

        }

        function flatten_array($array)
        {
            $result = array();
            foreach ($array as $item) {
                if (is_array($item)) {
                    $result = array_merge($result, $this->flatten_array($item));
                } else {
                    $result[] = $item;
                }
            }
            return $result;
        }

        function handle_berq_purge_page_action()
        {
            // Check if the user has the necessary nonce and the action matches
            if (isset($_GET['action']) && $_GET['action'] === 'berq_purge_page' && wp_verify_nonce($_GET['_wpnonce'], 'berq_purge_page_action')) {

                $slug = sanitize_text_field($_GET['uri']);
                $cache_file = optifer_cache . '/html/berq_cache_html_' . md5($slug) . '.html';

                if (is_file($cache_file)) {
                    unlink($cache_file);
                }

                // Redirect back to the referring page after clearing the cache
                wp_safe_redirect(wp_get_referer());
                exit;
            }
        }

        function handle_regen_critical_css_page_action()
        {
            // Check if the user has the necessary nonce and the action matches
            if (isset($_GET['action']) && $_GET['action'] === 'regen_critical_css_page' && wp_verify_nonce($_GET['_wpnonce'], 'regen_critical_css_page_action')) {

                $slug = sanitize_text_field($_GET['uri']);
                $css_file = optifer_cache . '/critical-css/desktop_' . md5($slug) . '.css';

                if (is_file($css_file)) {
                    unlink($css_file);
                }

                // Redirect back to the referring page after clearing the cache
                wp_safe_redirect(wp_get_referer());
                exit;
            }
        }

        function handle_clear_cache_action()
        {
            // Check if the user has the necessary nonce and the action matches
            if (isset($_GET['action']) && $_GET['action'] === 'clear_cache' && wp_verify_nonce($_GET['_wpnonce'], 'clear_cache_action')) {
                // Call your custom cache clearing function here
                $this->delete_cache_files();

                set_transient('berq_cache_cleared_notice', 'true', 60);

                $redirect_url = add_query_arg('berq_clear_cache', '', wp_get_referer());

                // Redirect back to the referring page after clearing the cache
                wp_safe_redirect($redirect_url);
                exit;
            }
        }

        function handle_delete_critical_css_action()
        {
            // Check if the user has the necessary nonce and the action matches
            if (isset($_GET['action']) && $_GET['action'] === 'delete_critical_css' && wp_verify_nonce($_GET['_wpnonce'], 'delete_critical_css_action')) {
                // Call your custom cache clearing function here
                $this->delete_critical_css_files();

                // Redirect back to the referring page after clearing the cache
                wp_safe_redirect(wp_get_referer());
                exit;
            }
        }


        function delete_cache_files()
        {
            // Define the cache directory
            $cache_directory = optifer_cache . '/html/';

            // Delete all cache files within the directory
            $files = glob($cache_directory . '*.html');
            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }

            delete_transient('berqwp_warmup_running');
            delete_transient('cache_warmup_in_progress');
            delete_transient('berqwp_doing_cache_warmup');
        }

        function delete_critical_css_files()
        {
            // Define the cache directory
            $css_directory = optifer_cache . '/critical-css/';

            // Delete all cache files within the directory
            $files = glob($css_directory . '*.css');
            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }
        }

        function add_clear_cache_link_to_admin_bar()
        {
            global $wp_admin_bar;

            // Check if the user has the capability to clear the cache (adjust the capability as needed)
            if (current_user_can('manage_options')) {
                $wp_admin_bar->add_menu(
                    array(
                        'id' => 'berqWP',
                        'title' => 'BerqWP',
                        'href' => get_admin_url() . '/admin.php?page=berqwp',
                    )
                );

                // Add the sub-menu item
                $wp_admin_bar->add_menu(
                    array(
                        'parent' => 'berqWP',
                        // ID of the parent menu item
                        'id' => 'flush-cache',
                        'title' => 'Flush cache',
                        'href' => wp_nonce_url(admin_url('admin-post.php?action=clear_cache'), 'clear_cache_action'),
                        'meta' => array(
                            'class' => 'clear-cache-link',
                            'title' => 'Clear BerqWP cache',
                        ),
                    )
                );

                if (!is_admin()) {
                    // Add the sub-menu item
                    $wp_admin_bar->add_menu(
                        array(
                            'parent' => 'berqWP',
                            // ID of the parent menu item
                            'id' => 'purge-page',
                            'title' => 'Purge this page',
                            'href' => wp_nonce_url(admin_url('admin-post.php?action=berq_purge_page&uri=' . urlencode($_SERVER['REQUEST_URI'])), 'berq_purge_page_action'),
                            'meta' => array(
                                'class' => 'purge-page-link',
                                'title' => 'Clear this page cache',
                            ),
                        )
                    );

                    $wp_admin_bar->add_menu(
                        array(
                            'parent' => 'berqWP',
                            // ID of the parent menu item
                            'id' => 'regen-critical-page',
                            'title' => 'Regenerate Critical CSS',
                            'href' => wp_nonce_url(admin_url('admin-post.php?action=regen_critical_css_page&uri=' . urlencode($_SERVER['REQUEST_URI'])), 'regen_critical_css_page_action'),
                            'meta' => array(
                                'class' => 'regen-critical-css-link',
                                'title' => 'Regenerate critical CSS for this page',
                            ),
                        )
                    );
                }
            }
        }

        function get_LCP_details($url, $device = 'mobile')
        {
            $google_pagespeed_api_url = "https://www.googleapis.com/pagespeedonline/v5/runPagespeed?url=$url&strategy=$device ";

            // Send a GET request to the Google PageSpeed Insights API
            $response = wp_remote_get($google_pagespeed_api_url, array('timeout' => 60));

            if (is_wp_error($response)) {
                return 'Error: ' . $response->get_error_message();
            }

            // Convert the JSON response to a PHP array
            $body = wp_remote_retrieve_body($response);
            $output = json_decode($body, true);

            // Get the LCP data        
            return $output['lighthouseResult']['audits']['largest-contentful-paint-element']['details']['items'][0]['items'][0]['node'];
        }

        function html_cache()
        {
            // Check if the current user is logged in or if it's a POST request
            if ((is_user_logged_in() && get_option('berqwp_enable_cache_for_loggedin') == 0) || $_SERVER['REQUEST_METHOD'] === 'POST') {
                return;
            }

            if (isset($_GET['generating_critical_css'])) {
                return;
            }

            $slug = $_SERVER['REQUEST_URI'];

            if (isset($_GET['creating_cache'])) {
                $slug = explode('?creating_cache', $_SERVER['REQUEST_URI'])[0];
            }

            if (get_option('berqwp_enable_sandbox') == 1 && isset($_GET['berqwp'])) {
                $slug = explode('?berqwp', $_SERVER['REQUEST_URI'])[0];
            } elseif (get_option('berqwp_enable_sandbox') == 1 && !isset($_GET['creating_cache'])) {
                return;
            }



            // Attempt to retrieve the cached HTML from the cache directory
            $cache_directory = optifer_cache . '/html/';

            // Generate a unique cache key based on the current page URL
            $cache_key = 'berq_cache_html_' . md5($slug);
            if (is_user_logged_in()) {
                $current_user = wp_get_current_user();
                $user_id = $current_user->ID;
                $cache_key = 'berq_cache_html_loggedin_' . $user_id . md5($slug);
            }

            $cache_file = $cache_directory . $cache_key . '.html';

            if (is_user_logged_in()) {
                if (get_file_age_in_hours($cache_file) > 0.5) {
                    if (is_file($cache_file)) {
                        unlink($cache_file);
                    }
                }
            }


            // If the cached HTML file exists, serve it and stop further execution
            if (!isset($_GET['creating_cache']) && file_exists($cache_file)) {
                echo file_get_contents($cache_file);
                exit;
            } elseif (!isset($_GET['creating_cache'])) {
                if (!str_contains($slug, '?creating_cache')) {
                    error_log('front-' . $slug);
                    $args = array(
                        'timeout' => 0.01,
                        'blocking' => false,
                        //'sslverify' => apply_filters('https_local_ssl_verify', false),
                        'body' => array(
                            'slug' => $slug,
                        ),
                    );

                    if (!str_contains(get_site_url(), 'https')) {
                        $args['sslverify'] = apply_filters('https_local_ssl_verify', false);
                    }

                    wp_remote_post(get_site_url() . '/wp-json/optifer/v1/warmup-cache', $args);
                }
                return;
            }

            // Start output buffering to capture the HTML content
            ob_start([$this, 'berq_cache_capture_html']);
        }



        function warmup_cache($page)
        {
            $posts_per_batch = 5;

            if (get_transient('berqwp_doing_cache_warmup')) {
                return;
            }

            set_transient('berqwp_doing_cache_warmup', true, 120);

            // Set a transient to indicate that the cache warmup is in progress
            set_transient('cache_warmup_in_progress', true, 120);

            warmup_cache_by_slug('/');

            // $post_types = get_post_types(array('publicly_queryable' => true), 'names');
            $post_types = get_option('berqwp_post_type_names');
            // $post_types[] = 'product';
            $args = array(
                'post_type' => $post_types,
                'posts_per_page' => $posts_per_batch,
                'paged' => $page,
            );

            $query = new WP_Query($args);

            // Loop through all posts and make a GET request
            while ($query->have_posts()) {
                $query->the_post();

                // Get the post URL and make a GET request
                $url = get_permalink();

                $slug = str_replace(get_site_url(), '', $url);

                warmup_cache_by_slug($slug);
            }

            wp_reset_postdata();

            delete_transient('cache_warmup_in_progress');
            delete_transient('berqwp_doing_cache_warmup');

        }


        function cache_warmup_admin_notice()
        {


            if (get_transient('cache_warmup_in_progress')) {
                ?>
                <div class="notice notice-info is-dismissible">
                    <p>Cache warmup is in progress... This process could take some time depending on the number of pages on your
                        website.</p>
                </div>
                <?php
            }

            if (!get_transient('cache_warmup_in_progress') && isset($_GET['berq_warmingup'])) {
                ?>
                <div class="notice notice-info is-dismissible">
                    <p>BerqWP is starting cache warmup. Please wait.</p>
                </div>
                <?php
            }

            if (get_transient('berq_cache_cleared_notice')) {
                delete_transient('berq_cache_cleared_notice');
                ?>
                <div class="notice notice-success is-dismissible">
                    <p>The cache has been cleared. Our automatic cache warm-up system will generate the cache. Alternatively, you can
                        visit any page to create its cache immediately.</p>
                </div>
                <?php
            }
        }

        function generate_lcp_preload_url($buffer, $LCP)
        {

            if (!empty($LCP['selector'])) {
                $res = select_elements($LCP['selector'], $buffer);
                $flattened_array = $this->flatten_array($res);
                $html = implode(" ", $flattened_array);

                // Regular expression to find an image URL
                $image_regex = '/(http(s?):)([\/|.|\w|\s|-])*\.(?:jpg|webp|png|jpeg)/';

                // Find the first match
                preg_match($image_regex, $html, $matches);
                $image_src = $matches[0];
                $image_path = str_replace(get_site_url(), ABSPATH, $image_src);

                if (strpos($image_path, '.png') !== false) {
                    $preload_src = str_replace('.png', '.webp', $image_path);
                    if (file_exists($preload_src)) {
                        $image_src = str_replace('.png', '.webp', $image_src);
                    }
                }

                if (strpos($image_path, '.jpg') !== false) {
                    $preload_src = str_replace('.jpg', '.webp', $image_path);
                    if (file_exists($preload_src)) {
                        $image_src = str_replace('.jpg', '.webp', $image_src);
                    }
                }

                if (strpos($image_path, '.jpeg') !== false) {
                    $preload_src = str_replace('.jpeg', '.webp', $image_path);
                    if (file_exists($preload_src)) {
                        $image_src = str_replace('.jpeg', '.webp', $image_src);
                    }
                }

                if (isset($image_src)) {
                    // $preload = '<!-- LCP Preloading Addedy By BerqWP --><link data-berqwp rel="preload" as="image" href="' . $image_src . '" fetchpriority="high">';
                    return $image_src;
                }
            }

        }


        function berq_cache_capture_html($buffer)
        {

            $pattern = '/<!--(.*?)-->/s';
            $buffer = preg_replace($pattern, '', $buffer);


            $slug = explode('?creating_cache', $_SERVER['REQUEST_URI'])[0];
            $preload = '';
            $lcp_elements = [];

            $LCP = $this->get_LCP_details(get_site_url() . $slug, 'mobile');
            $lcp_img_url_mobile = $this->generate_lcp_preload_url($buffer, $LCP);

            if (!empty($lcp_img_url_mobile)) {
                $lcp_elements['mobile'] = $lcp_img_url_mobile;
            }

            $LCP = $this->get_LCP_details(get_site_url() . $slug, 'desktop');
            $lcp_img_url_desktop = $this->generate_lcp_preload_url($buffer, $LCP);

            if (!empty($lcp_img_url_desktop)) {
                $lcp_elements['desktop'] = $lcp_img_url_desktop;
            }

            define( 'berq_lcp_elements', $lcp_elements );

            $preload = "<script data-berqwp async>
            let lcp_ele = " . json_encode($lcp_elements) . ";

            let linkElem = document.createElement('link');
            linkElem.setAttribute('data-berqwp', '');
            linkElem.setAttribute('rel', 'preload');
            linkElem.setAttribute('as', 'image');
            linkElem.setAttribute('fetchpriority', 'high');
            
            if (window.screen.width <= 999) {
                if (lcp_ele.mobile) {
                    linkElem.setAttribute('href', lcp_ele.mobile);
                    document.head.prepend(linkElem);
                }
            } else {
                if (lcp_ele.desktop) {
                    linkElem.setAttribute('href', lcp_ele.desktop);
                    document.head.prepend(linkElem);
                }
            }
            </script>";





            $styles = [];

            // Combine patterns for CSS links and style tags
            $pattern = '/(<link[^>]+rel=["\']stylesheet["\'][^>]+>|<style\b[^>]*>(.*?)<\/style>)/is';
            preg_match_all($pattern, $buffer, $matches, PREG_OFFSET_CAPTURE);
            $matches = $matches[0];

            // Sort the matches by their original positions
            usort($matches, function ($a, $b) {
                return $a[1] - $b[1];
            });

            $inline_css = '';

            // Output the extracted CSS links and style tags
            foreach (array_column($matches, 0) as $style) {
                // Extract href value
                $pattern = '/href=["\'](.*?)["\']/i';
                preg_match($pattern, $style, $matches);
                $hrefValue = isset($matches[1]) ? $matches[1] : '';

                if (!empty($hrefValue)) {
                    array_push($styles, $hrefValue);
                } else {
                    if (!str_contains($style, 'data-berqwp')) {
                        $inline_css .= $style;
                        array_push($styles, $style);
                    }
                }
            }

            // Define the regular expression pattern for CSS links and style tags
            $pattern = '/(<link[^>]+rel=["\']stylesheet["\'][^>]+>|<style\b[^>]*>(.*?)<\/style>)/is';

            // Remove CSS links and style tags using preg_replace_callback
            $buffer = preg_replace_callback($pattern, function ($matches) {
                $tag = $matches[0];
                if (strpos($tag, 'data-berqwp') !== false) {
                    return $tag; // Keep the CSS link or style tag with id="berqWP"
                } else {
                    return ''; // Remove other CSS links and style tags
                }
            }, $buffer);

            // $supports_webp = strpos($_SERVER['HTTP_ACCEPT'], 'image/webp') !== false;

            // If the browser supports WebP, replace image URLs
            $buffer = preg_replace_callback(
                '/<img(.*?)src=["\'](.*?)["\'](.*?)>/is',
                function ($matches) {
                    $image_url = $matches[2];

                    // Replace image URL with WebP version
                    $webp_url = str_replace(array('.jpg', '.jpeg', '.png'), '.webp', $image_url);

                    // Fix relative image url
                    if (!str_contains($webp_url, get_site_url()) && strpos($webp_url, '/') === 0) {
                        $webp_url = get_site_url() . $webp_url;
                    }

                    // Build the updated image tag
                    // $updated_image_tag = '<img' . $matches[1] . 'data-src="' . $webp_url . '" src="'.$webp_url.'"' . ' loading="lazy" ' . $matches[3] . '>';
                    $file_path = str_replace(get_site_url(), ABSPATH, $webp_url);
					$lazy_tag = '';
					if (get_option('berqwp_image_lazyloading')) {
                        $lcp_elements = berq_lcp_elements;

                        if ($lcp_elements['mobile'] == $webp_url || $lcp_elements['desktop'] == $webp_url) {
                            $lazy_tag = 'loading="eager"';
                        } else {
                            $lazy_tag = 'loading="lazy"';
                        }
					}

                    $thumbnail_width = get_option('thumbnail_size_w');
                    $thumbnail_height = get_option('thumbnail_size_h');

                    if (file_exists($file_path) && filesize($file_path) > 0) {
                        $thumb_url = str_replace('.webp', '-'.$thumbnail_width.'x'.$thumbnail_height.'.webp', $webp_url);
                        $thumb_path = str_replace(get_site_url(), ABSPATH, $thumb_url);
                        
                        $img_srcs = $lazy_tag == 'loading="lazy"' ? '' : $webp_url;

                        if (file_exists($thumb_path) && filesize($thumb_path) > 0) {
                            $img_srcs = $lazy_tag == 'loading="lazy"' ? $thumb_url : $webp_url;

                        } else {

                            if (strpos($image_url, '.png') !== false) {
                                $thumb_url = str_replace('.webp', '-'.$thumbnail_width.'x'.$thumbnail_height.'.png', $webp_url);
                                $thumb_path = str_replace(get_site_url(), ABSPATH, $thumb_url);

                                if (file_exists($thumb_path) && filesize($thumb_path) > 0) {
                                    $img_srcs = $lazy_tag == 'loading="lazy"' ? $thumb_url : $webp_url;
                                }
                            }

                            if (strpos($image_url, '.jpg') !== false) {
                                $thumb_url = str_replace('.webp', '-'.$thumbnail_width.'x'.$thumbnail_height.'.jpg', $webp_url);
                                $thumb_path = str_replace(get_site_url(), ABSPATH, $thumb_url);

                                if (file_exists($thumb_path) && filesize($thumb_path) > 0) {
                                    $img_srcs = $lazy_tag == 'loading="lazy"' ? $thumb_url : $webp_url;
                                }
                            }

                            if (strpos($image_url, '.jpeg') !== false) {
                                $thumb_url = str_replace('.webp', '-'.$thumbnail_width.'x'.$thumbnail_height.'.jpeg', $webp_url);
                                $thumb_path = str_replace(get_site_url(), ABSPATH, $thumb_url);

                                if (file_exists($thumb_path) && filesize($thumb_path) > 0) {
                                    $img_srcs = $lazy_tag == 'loading="lazy"' ? $thumb_url : $webp_url;
                                }
                            }
                        }
                        


                        $updated_image_tag = '<img' . $matches[3] . $matches[1] . 'data-src="' . $webp_url . '" src="' . $img_srcs . '"' . ' '.$lazy_tag.'>';
                    } else {
                        $updated_image_tag = '<img' . $matches[3] . $matches[1] . 'data-src="' . $image_url . '" src="' . $image_url . '"' . ' '.$lazy_tag.'>';
                    }

                    return $updated_image_tag;
                },
                $buffer
            );

            $buffer = preg_replace_callback(
                '/background(?:-image)?\s*:\s*url\(["\']?(\/[^"\'\)]+\.(?:jpg|jpeg|png)|[^"\'\)]+\.(?:jpg|jpeg|png))["\']?\)/i',
                function ($matches) {
                    $webpUrl = preg_replace('/\.(jpg|jpeg|png)$/', '.webp', $matches[1]); // Adjusted index to $matches[1]
    
                    // Fix relative bg image url
                    if (!str_contains($webpUrl, get_site_url()) && strpos($webpUrl, '/') === 0) {
                        $webpUrl = get_site_url() . $webpUrl;
                    }

                    $file_path = str_replace(get_site_url(), ABSPATH, $webpUrl);
                    if (file_exists($file_path) && filesize($file_path) > 0) {
                        return 'background-image: url("' . $webpUrl . '")'; // Adjusted return string
                    }

                    return $matches[0]; // Return the original string if the conditions aren't met
                },
                $buffer
            );


            // important webp bg images
            $buffer = str_replace('.webp");', '.webp")!important;', $buffer);

            // Lazyload YouTube embeds
            if (get_option('berqwp_lazyload_youtube_embed') == 1) {
                $buffer = preg_replace_callback(
                    '/<iframe(.*?)<\/iframe>/s',
                    function ($matches) {
                        $attrs = str_replace('"', '\'', $matches[1]);
                        return '<div class="berqwp-lazy-youtube" data-embed="<iframe' . $attrs . '</iframe>"></div>';
                    },
                    $buffer
                );
            }


            // Generate a unique cache key based on the current page URL
            $cache_key = 'berq_cache_html_' . md5($slug);
            if (is_user_logged_in()) {
                $current_user = wp_get_current_user();
                $user_id = $current_user->ID;
                $cache_key = 'berq_cache_html_loggedin_' . $user_id . md5($slug);
            }

            // Define the cache directory
            $cache_directory = optifer_cache . '/html/';

            // Create the cache directory if it doesn't exist
            if (!file_exists($cache_directory)) {
                mkdir($cache_directory, 0755, true);
            }


            $script = "
            <script defer>
                var comment = document.createComment(' This website is optimized using the BerqWP plugin. ');
                document.documentElement.insertBefore(comment, document.documentElement.firstChild);
            </script>
            <script defer>
            window.addEventListener('DOMContentLoaded', function () {

                let styles = " . json_encode($styles) . ";

                var berq_timeo;
                if (window.screen.width <= 999) {
                    berq_timeo = 3000;
                } else {
                    berq_timeo = 4000;
                }
                
                setTimeout(() => {

                    for (let key in styles) {
                        if (styles[key].includes('//') && (styles[key].includes('.css') || styles[key].includes('fonts.googleapis.com')) ) {
                            let url = styles[key];
                            let link = document.createElement('link');
                            link.rel = 'stylesheet';
                            link.href = url;
                            document.querySelector('head').appendChild(link);
                        } else {
                            let headElement = document.head;
                            headElement.innerHTML = headElement.innerHTML + styles[key];
                        }
                    }
            
                  }, berq_timeo)
            })
            </script>

            <script defer>
                document.addEventListener('DOMContentLoaded', function () {
                    var options = {
                        root: null, // null means the viewport
                        rootMargin: '0px', // adjust as needed
                        threshold: 0.1 // adjust as needed
                    };
                    
                    var observer = new IntersectionObserver(function (entries, observer) {
                        entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            let item = entry.target;
                            let iframe = item.getAttribute('data-embed');
                            
                            let wrapper = document.createElement('div');
                            wrapper.innerHTML = iframe;
                            let iframeElement = wrapper.firstChild;

                            // Insert the iframe next to the item
                            item.insertAdjacentElement('afterend', iframeElement);

                            // Remove the original item
                            item.remove();

                            observer.unobserve(item);
                        }
                    });
                }, options);
                
                let yt_em = document.querySelectorAll('.berqwp-lazy-youtube');
                    yt_em.forEach(function (item) {
                        observer.observe(item);
                    });
                });
            </script>
            <script defer>
                document.addEventListener('DOMContentLoaded', function () {
                    var options = {
                        root: null, // null means the viewport
                        rootMargin: '0px',
                        threshold: 0.1
                    };
                    
                    var observer = new IntersectionObserver(function (entries, observer) {
                        entries.forEach(function (entry) {
                            if (entry.isIntersecting) {
                                let img = entry.target;
                                let imgSrc = img.getAttribute('data-src');
                                
                                // Set the actual image source from data-src
                                img.src = imgSrc;
                                
                                // You might want to remove the data-src attribute after loading
                                img.removeAttribute('data-src');
                
                                observer.unobserve(img);
                            }
                        });
                    }, options);
                    
                    let lazyImages = document.querySelectorAll('img[data-src]');
                    lazyImages.forEach(function (img) {
                        observer.observe(img);
                    });
                });
            
            </script>
            ";


            $buffer = str_replace('</head>', $preload . $inline_css . '</head>', $buffer);
            $buffer = str_replace('</body>', $script . '</body>', $buffer);
            $buffer = str_replace('?creating_cache', '', $buffer);

            // Save the HTML content to a cached HTML file
            $cache_file = $cache_directory . $cache_key . '.html';
            file_put_contents($cache_file, $buffer);

            return $buffer;
        }
    }

    $cache = new berqCache();

}