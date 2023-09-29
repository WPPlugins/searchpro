<?php
if (!defined('ABSPATH'))
    exit;

if (isset($_POST['berqwp_save_nonce'])) {
    if (!wp_verify_nonce($_POST['berqwp_save_nonce'], 'berqwp_save_settings')) {
        die('Invalid nonce value');
    }

    if (isset($_POST['berqwp_enable_sandbox'])) {
        update_option('berqwp_enable_sandbox', 1);
    } else {
        update_option('berqwp_enable_sandbox', 0);
    }

    if (isset($_POST['berqwp_enable_cache_for_loggedin'])) {
        update_option('berqwp_enable_cache_for_loggedin', 1);
    } else {
        update_option('berqwp_enable_cache_for_loggedin', 0);
    }

    if (isset($_POST['berqwp_cache_lifespan'])) {
        $val = (int) sanitize_text_field($_POST['berqwp_cache_lifespan']);
        update_option('berqwp_cache_lifespan', $val);
    }

    if (isset($_POST['berqwp_webp_max_width'])) {
        $val = (int) sanitize_text_field($_POST['berqwp_webp_max_width']);
        update_option('berqwp_webp_max_width', $val);
    }

    if (isset($_POST['berqwp_webp_quality'])) {
        $val = (int) sanitize_text_field($_POST['berqwp_webp_quality']);
        update_option('berqwp_webp_quality', $val);
    }

    if (isset($_POST['berqwp_image_lazyloading'])) {
        update_option('berqwp_image_lazyloading', 1);
    } else {
        update_option('berqwp_image_lazyloading', 0);
    }

    if (isset($_POST['berqwp_disable_emojis'])) {
        update_option('berqwp_disable_emojis', 1);
    } else {
        update_option('berqwp_disable_emojis', 0);
    }
    
    if (isset($_POST['berqwp_lazyload_youtube_embed'])) {
        update_option('berqwp_lazyload_youtube_embed', 1);
    } else {
        update_option('berqwp_lazyload_youtube_embed', 0);
    }
    
    if (isset($_POST['berqwp_javascript_execution_mode'])) {
        $val = (int) sanitize_text_field($_POST['berqwp_javascript_execution_mode']);
        update_option('berqwp_javascript_execution_mode', $val);
    }

    if (isset($_POST['berqwp_enable_preload_mostly_used_font'])) {
        update_option('berqwp_enable_preload_mostly_used_font', 1);
    } else {
        update_option('berqwp_enable_preload_mostly_used_font', 0);
    }

    ?>
    <div class="notice notice-success is-dismissible">
        <p>Changes have been saved! Please flush the cache to make changes visible for the visitors.</p>
    </div>
    <?php
}

$cache_directory = optifer_cache . DIRECTORY_SEPARATOR . 'html';
$cache_files = glob($cache_directory . DIRECTORY_SEPARATOR . "*.html");
$cached_pages = count($cache_files);

?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo optifer_URL . '/admin/css/style.css?v=' . BERQWP_VERSION; ?>">

<div class="wrap">
    <div></div>
    <div class="berq-optimization-guide">
        <p class="p2">Boost Your Website's Performance in Just Two Simple Steps!</p>
        <p class="p3">Step-1: Image optimization</p>
        <p class="text">Click on the "Image Optimization" tab, then click the "Bulk convert to WebP" button to start the image optimization process. This procedure might take a while, depending on the number of images on your website. If you encounter any errors, please report them on our support page.</p>
        <p class="p3">Step-2: Cache warmup</p>
        <p class="text">After image optimization, our "Cache Warmup" feature will start caching pages. This can take 5-10 minutes to begin. Once initiated, a dashboard notice will appear, and the "Cached Pages" count will rise. For quicker results, open a page in incognito mode, and BerqWP will cache it immediately.</p>
    </div>
    <div class="berqwp-dashbaord">
        <div class="berqwp-header">
            <img src="<?php echo optifer_URL . '/admin/img/logo.png'; ?>" alt="BerqWP Logo">
            <div class="berqwp-header-right">
            <a href="https://berqwp.com/" target="_blank" class="upgrade-btn">Unlock JavaScript Optimization!</a>
                <a href="#" class="berqwp-upgrade" style="display:none">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M11.3449 1.92495C11.5754 2.0231 11.7251 2.24944 11.7251 2.5V8.33182H15.0001C15.2223 8.33182 15.4279 8.44985 15.5399 8.64181C15.6519 8.83377 15.6536 9.07078 15.5442 9.26428L15.1342 9.99C13.5791 12.7422 11.5958 15.2294 9.25889 17.3582L8.59597 17.962C8.413 18.1287 8.14892 18.1717 7.92252 18.0717C7.69613 17.9717 7.55008 17.7475 7.55008 17.5V11.7176H4.16675C3.82157 11.7176 3.54175 11.4378 3.54175 11.0926C3.54175 10.9808 3.5711 10.8759 3.62252 10.7851C5.08818 8.07553 6.96467 5.60931 9.18526 3.47412L10.6669 2.04948C10.8475 1.87581 11.1144 1.8268 11.3449 1.92495ZM5.23723 10.4676H8.17508C8.52026 10.4676 8.80008 10.7474 8.80008 11.0926V16.0788C10.8156 14.1741 12.5431 11.9856 13.9279 9.58182H11.1001C10.7549 9.58182 10.4751 9.302 10.4751 8.95682V3.96801L10.0516 4.37516C8.176 6.17867 6.55659 8.22868 5.23723 10.4676Z"
                            fill="white" />
                    </svg>
                    Upgrade
                </a>
            </div>
        </div>
        <div class="berqwp-dashbord-body">
            <div class="berqwp-tabs">
                <div class="berqwp-tab active" data-tab="dashboard">Dashboard</div>
                <div class="berqwp-tab" data-tab="cache-management">Cache Management</div>
                <div class="berqwp-tab" data-tab="image-optimization">Image Optimization</div>
                <div class="berqwp-tab" data-tab="script-manager">Script Manager</div>
            </div>
            <div class="berqwp-tab-content">
                <form action="" method="post">
                    <?php
                    wp_nonce_field('berqwp_save_settings', 'berqwp_save_nonce');
                    require_once optifer_PATH . '/admin/tabs/dashboard.php';
                    require_once optifer_PATH . '/admin/tabs/cache-management.php';
                    require_once optifer_PATH . '/admin/tabs/image-optimization.php';
                    require_once optifer_PATH . '/admin/tabs/script-manager.php';
                    ?>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    (function ($) {
        $(document).ready(function () {
            function numberWithCommas(x) {
                return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }

            function berq_clear_cache() {
                $.ajax({
                    url: '<?php echo get_site_url(); ?>/wp-json/optifer/v1/clear-cache',
                    method: 'POST',
                    success: function (response) {

                    }
                })
            }

            $('.berqwp-tab').click(function () {
                let tab = $(this).attr('data-tab');

                $('.berqwp-tab-content > form > div').hide();
                $('.berqwp-tab').removeClass('active');
                $(this).addClass('active');
                $(`.berqwp-tab-content #${tab}`).show();

            })

            $.ajax({
                method: 'GET',
                url: 'https://www.googleapis.com/pagespeedonline/v5/runPagespeed',
                data: {
                    url: '<?php echo get_site_url(); ?>?nocache',
                    strategy: 'mobile'
                },
                success: function (data) {
                    let mobileSpeedScore = data.lighthouseResult.categories.performance.score * 100;
                    if (mobileSpeedScore >= 90) {
                        $('.without-berqwp .berq-speed-score').css('background', `radial-gradient(closest-side, white 79%, transparent 80% 100%), conic-gradient(#2eb91e ${mobileSpeedScore}%, #caffd1 0)`);
                        $('.without-berqwp .berq-speed-score').css('color', '#2eb91e');

                    } else if (mobileSpeedScore >= 50) {
                        $('.without-berqwp .berq-speed-score').css('background', `radial-gradient(closest-side, white 79%, transparent 80%, transparent 100%), conic-gradient(rgb(246 174 76) ${mobileSpeedScore}%, rgb(255 248 202) 0deg)`);
                        $('.without-berqwp .berq-speed-score').css('color', 'rgb(246 174 76)');

                    } else if (mobileSpeedScore <= 49) {
                        $('.without-berqwp .berq-speed-score').css('background', `radial-gradient(closest-side, white 79%, transparent 80%, transparent 100%), conic-gradient(rgb(246 76 76) ${mobileSpeedScore}%, rgb(255 202 202) 0deg)`);
                        $('.without-berqwp .berq-speed-score').css('color', 'rgb(246 76 76)');
                    }

                    $('.without-berqwp .berq-speed-score').html(Math.round(mobileSpeedScore));
                }
            });

            <?php 
            $cache_directory = optifer_cache . '/html/';
            $is_home_ready = file_exists($cache_directory . 'berq_cache_html_' . md5('/') . '.html');
            if ($is_home_ready) { ?>
            $.ajax({
                method: 'GET',
                url: 'https://www.googleapis.com/pagespeedonline/v5/runPagespeed',
                data: {
                    url: '<?php echo get_site_url(); ?>',
                    strategy: 'mobile'
                },
                success: function (data) {
                    let mobileSpeedScore = data.lighthouseResult.categories.performance.score * 100;
                    if (mobileSpeedScore >= 90) {
                        $('.with-berqwp .berq-speed-score').css('background', `radial-gradient(closest-side, white 79%, transparent 80% 100%), conic-gradient(#2eb91e ${mobileSpeedScore}%, #caffd1 0)`);
                        $('.with-berqwp .berq-speed-score').css('color', '#2eb91e');
                    } else if (mobileSpeedScore >= 50) {
                        $('.with-berqwp .berq-speed-score').css('background', `radial-gradient(closest-side, white 79%, transparent 80%, transparent 100%), conic-gradient(rgb(246 174 76) ${mobileSpeedScore}%, rgb(255 248 202) 0deg)`);
                        $('.with-berqwp .berq-speed-score').css('color', 'rgb(246 174 76)');
                    } else if (mobileSpeedScore <= 49) {
                        $('.with-berqwp .berq-speed-score').css('background', `radial-gradient(closest-side, white 79%, transparent 80%, transparent 100%), conic-gradient(rgb(246 76 76) ${mobileSpeedScore}%, rgb(255 202 202) 0deg)`);
                        $('.with-berqwp .berq-speed-score').css('color', 'rgb(246 76 76)');
                    }
                    $('.with-berqwp .berq-speed-score').html(Math.round(mobileSpeedScore) + `<svg width="40" height="40" viewBox="0 0 40 40" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_405_102)">
                                            <path
                                                d="M29.2683 0H10.7317C4.80475 0 0 4.80475 0 10.7317V29.2683C0 35.1952 4.80475 40 10.7317 40H29.2683C35.1952 40 40 35.1952 40 29.2683V10.7317C40 4.80475 35.1952 0 29.2683 0Z"
                                                fill="#1F71FF" />
                                            <path
                                                d="M14.3327 21.2558L26.3146 6.82928L21.3023 17.3L27.3171 18.3704L11.7073 34.1464L20.5862 21.2558H14.3327Z"
                                                fill="white" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_405_102">
                                                <rect width="40" height="40" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>`);
                }
            });
            <?php } ?>

            $.ajax({
                method: 'POST',
                url: '<?php echo get_site_url(); ?>/wp-json/optifer/v1/media-ids',
                success: function (data) {
                    let unoptimized_images = data['unoptimized'];
                    let optimized_images = data['optimized'];
                    let total_images = unoptimized_images.length + optimized_images.length;
                    let optimized_images_count = optimized_images.length;
                    let unoptimized_images_count = unoptimized_images.length;
                    let loader = $('.berq-generating-images');

                    $('.berq-optimized-images span').html(optimized_images_count);
                    $('.berq-unoptimized-images span').html(unoptimized_images_count);
                    let wheel_per = (optimized_images_count / total_images) * 100;

                    $(".berq-progress-optimized-images").css('background', `radial-gradient(closest-side, white 79%, transparent 80% 100%), conic-gradient(#2763c9 ${wheel_per}%, #cadeff 0)`);
                    $(".berq-progress-optimized-images").html(`${Math.round(wheel_per)}%`);


                    function sendBatch(products, deleting = false) {
                        var batchSize = 5;
                        var totalBatches = Math.ceil(products.length / batchSize);
                        var currentBatchIndex = 0;

                        function processBatch() {
                            if (currentBatchIndex < totalBatches) {
                                var start = currentBatchIndex * batchSize;
                                var end = start + batchSize;
                                var currentBatch = products.slice(start, end);
                                var url = '<?php echo get_site_url(); ?>/wp-json/optifer/v1/optimize-images';

                                if (deleting) {
                                    var url = '<?php echo get_site_url(); ?>/wp-json/optifer/v1/delete-images';
                                }

                                $.ajax({
                                    url: url,
                                    method: 'POST',
                                    data: {
                                        images: JSON.stringify(currentBatch)
                                    },
                                    success: function (response) {
                                        // Handle the successful response from the server
                                        if (!deleting) {
                                            if (unoptimized_images_count => batchSize) {
                                                unoptimized_images_count = unoptimized_images_count - batchSize;
                                                optimized_images_count = optimized_images_count + batchSize;
                                            }

                                            if (unoptimized_images_count < batchSize) {
                                                optimized_images_count = optimized_images_count + unoptimized_images_count;
                                                unoptimized_images_count = 0;
                                            }

                                            currentBatchIndex++;
                                            let per = (optimized_images_count / total_images) * 100;
                                            $(".berq-progress-optimized-images").css('background', `radial-gradient(closest-side, white 79%, transparent 80% 100%), conic-gradient(#2763c9 ${per}%, #cadeff 0)`);
                                            $(".berq-progress-optimized-images").html(`${Math.round(per)}%`);

                                            $('.berq-optimized-images span').html(numberWithCommas(optimized_images_count));
                                            $('.berq-unoptimized-images span').html(numberWithCommas(unoptimized_images_count));
                                        } else {
                                            currentBatchIndex++;
                                            let per = (currentBatchIndex / totalBatches) * 100;
                                            $(".berq-progress-optimized-images").css('background', `radial-gradient(closest-side, white 79%, transparent 80% 100%), conic-gradient(#2763c9 ${per}%, #cadeff 0)`);

                                            $(".berq-progress-optimized-images").css('font-size', '30px');
                                            $(".berq-progress-optimized-images").html(`Deleting...`);

                                            $('.berq-optimized-images').hide();
                                            $('.berq-unoptimized-images').hide();
                                        }


                                        processBatch(); // Process the next batch
                                    },
                                    error: function (xhr, status, error) {
                                        loader.hide();
                                        // Handle errors that occur during the AJAX request
                                        alert('Error: Unable to connect to the server. If the issue persists, please contact our support team.');
                                    }
                                });
                            } else {
                                loader.hide();
                                berq_clear_cache();
                                if (deleting) {
                                    alert('All WebP images have been deleted.');
                                    location.reload();
                                } else {
                                    alert('Image optimization completed!');
                                }
                            }
                        }

                        processBatch(); // Start processing the batches
                    }

                    $('.berq-convert-webp').click(function () {
                        if (unoptimized_images.length > 0) {
                            loader.show();
                            sendBatch(unoptimized_images);
                        } else {
                            alert('All images have already been optimized for speed.');
                        }
                    })

                    $('.berq-delete-webp').click(function () {
                        if (confirm('Are you sure?')) {
                            if (optimized_images.length > 0) {
                                sendBatch(optimized_images, true);
                            }
                        }
                    })



                }
            });
        })
    })(jQuery)
</script>