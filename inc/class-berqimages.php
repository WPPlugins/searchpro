<?php
if (!defined('ABSPATH'))
    exit;

if (class_exists('berqWP')) {
    class berqImages extends berqWP
    {
        function __construct()
        {
            add_action('add_attachment', [$this, 'generate_webp_images']);
            add_filter('wp_calculate_image_srcset', [$this, 'replace_srcset_with_webp']);
            
        }

        function replace_srcset_with_webp($sources)
        {
            foreach ($sources as &$source) {
                $webp_url = str_replace(array('.jpg', '.jpeg', '.png'), '.webp', $source['url']);
                $file_path = str_replace(get_site_url(), ABSPATH, $webp_url);
                if (file_exists($file_path) && filesize($file_path) > 0) {
                    $source['url'] = $webp_url;
                }
            }
            return $sources;
        }

        function delete_generated_webp_images($attachment_id)
        {
            $file = get_attached_file($attachment_id);
            $file_info = pathinfo($file);

            // Check if the uploaded image is in a supported format
            $supported_formats = array('jpg', 'jpeg', 'png');
            if (in_array(strtolower($file_info['extension']), $supported_formats)) {
                // Get the available image sizes defined in WordPress settings
                $image_sizes = get_intermediate_image_sizes();

                // Generate webP version of the image for each size
                foreach ($image_sizes as $size_name) {
                    if ($size = wp_get_attachment_image_src($attachment_id, $size_name)) {
                        $webp_file = $file_info['dirname'] . '/' . $file_info['filename'] . '-' . $size[1] . 'x' . $size[2] . '.webp';
                        // var_dump($webp_file);

                        if (file_exists($webp_file)) {
                            wp_delete_file($webp_file);
                        }
                    }
                }

                // Generate webP version for the original size
                $webp_file_original = $file_info['dirname'] . '/' . $file_info['filename'] . '.webp';

                if (file_exists($webp_file_original)) {
                    wp_delete_file($webp_file_original);
                }
            }

        }


        function generate_webp_images($attachment_id)
        {
            $file = get_attached_file($attachment_id);
            $file_info = pathinfo($file);

            // Check if the uploaded image is in a supported format
            $supported_formats = array('jpg', 'jpeg', 'png');
            if (in_array(strtolower($file_info['extension']), $supported_formats)) {
                // Get the available image sizes defined in WordPress settings
                $image_sizes = get_intermediate_image_sizes();

                // Set the quality of the image (optional)
                $quality = (int) get_option('berqwp_webp_quality');
                $max_width = (int) get_option('berqwp_webp_max_width');

                // Generate webP version of the image for each size
                foreach ($image_sizes as $size_name) {
                    if ($size = wp_get_attachment_image_src($attachment_id, $size_name)) {
                        $webp_file = $file_info['dirname'] . '/' . $file_info['filename'] . '-' . $size[1] . 'x' . $size[2] . '.webp';
                        // var_dump($webp_file);

                        if (!file_exists($webp_file)) {
                            // Load the original image
                            $image = null;
                            $extension = strtolower($file_info['extension']);
                            if ($extension === 'jpg' || $extension === 'jpeg') {
                                $image = imagecreatefromjpeg($file);
                            } elseif ($extension === 'png') {
                                $image = imagecreatefrompng($file);
                            }

                            if ($image) {
                                // Resize the image to the defined size
                                $resized_image = imagescale($image, $size[1], $size[2]);

                                if (!$resized_image) {
                                    continue;
                                }

                                // Check if the width exceeds the maximum width
                                if ($size[1] > $max_width) {
                                    $resized_image = imagescale($resized_image, $max_width);
                                }

                                // Save the resized image as WebP
                                imagewebp($resized_image, $webp_file, $quality);

                                // Free up memory
                                imagedestroy($image);
                                imagedestroy($resized_image);
                            }
                        }
                    }
                }

                // Generate webP version for the original size
                $webp_file_original = $file_info['dirname'] . '/' . $file_info['filename'] . '.webp';
                // var_dump($webp_file_original);

                if (!file_exists($webp_file_original)) {
                    // Load the original image
                    $image_original = null;
                    $extension_original = strtolower($file_info['extension']);
                    if ($extension_original === 'jpg' || $extension_original === 'jpeg') {
                        $image_original = imagecreatefromjpeg($file);
                    } elseif ($extension_original === 'png') {
                        $image_original = imagecreatefrompng($file);

                        // Ensure the image is true color, not palette-based
                        imagepalettetotruecolor($image_original);
                    }

                    if ($image_original) {
                        // Check if the width exceeds the maximum width
                        $image_width = imagesx($image_original); // get image width
                        if ($image_width > $max_width) {
                            $image_original = imagescale($image_original, $max_width);
                        }

                        // Save the original image as WebP
                        imagewebp($image_original, $webp_file_original, $quality);

                        // Free up memory
                        imagedestroy($image_original);
                    }
                }
            }
        }
        
        function delete_webp_images($attachment_id)
        {
            $file = get_attached_file($attachment_id);
            $file_info = pathinfo($file);

            // Check if the uploaded image is in a supported format
            $supported_formats = array('jpg', 'jpeg', 'png');
            if (in_array(strtolower($file_info['extension']), $supported_formats)) {
                // Get the available image sizes defined in WordPress settings
                $image_sizes = get_intermediate_image_sizes();

                // Set the quality of the image (optional)
                $quality = (int) get_option('berqwp_webp_quality');
                $max_width = (int) get_option('berqwp_webp_max_width');

                // Generate webP version of the image for each size
                foreach ($image_sizes as $size_name) {
                    if ($size = wp_get_attachment_image_src($attachment_id, $size_name)) {
                        $webp_file = $file_info['dirname'] . '/' . $file_info['filename'] . '-' . $size[1] . 'x' . $size[2] . '.webp';
                        // var_dump($webp_file);

                        if (file_exists($webp_file)) {
                            unlink($webp_file);
                        }
                    }
                }

                // Generate webP version for the original size
                $webp_file_original = $file_info['dirname'] . '/' . $file_info['filename'] . '.webp';
                // var_dump($webp_file_original);

                if (file_exists($webp_file_original)) {
                    unlink($webp_file_original);
                }
            }
        }




        function remove_webp_image($attachment_id)
        {
            $file = get_attached_file($attachment_id);
            $file_info = pathinfo($file);

            // Check if the uploaded image is in a supported format
            $supported_formats = array('jpg', 'jpeg', 'png');
            if (isset($file_info['extension']) && in_array(strtolower($file_info['extension']), $supported_formats)) {
                // Remove the corresponding WebP image if it exists
                $webp_file = $file_info['dirname'] . '/' . $file_info['filename'] . '.webp';
                if (file_exists($webp_file)) {
                    unlink($webp_file);
                }
            }
        }


    }

    $berqImages = new berqImages();
}