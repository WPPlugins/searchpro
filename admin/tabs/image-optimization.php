<?php
if (!defined('ABSPATH'))
    exit;
?>
<div id="image-optimization" style="display:none">
    <h2 class="berq-tab-title">Image Optimization</h2>
    <div class="berqwp-webp">
        <div class="berqwp-webp-content">
            <div class="berq-box-content">
                <h3 class="berq-box-title">WebP conversion</h3>
                <p>Images will be automatically converted to the WebP format. This helps improve
                    website
                    performance by reducing image file sizes without compromising quality. It does
                    not
                    modify the original images. <br><br> <a href="https://berqwp.com/help-center/should-i-bulk-convert-all-images-into-webp/" target="_blank">Read why you shouldn't bulk convert to WebP</a></p>
                <table class="berq-image-settings">
                    <tr>
                        <td>
                            <p>Max image width:</p>
                        </td>
                        <td><input type="number" min="0" name="berqwp_webp_max_width"
                                value="<?php echo esc_attr(get_option('berqwp_webp_max_width')); ?>" style="width:60px">
                            px</td>
                    </tr>
                    <tr>
                        <td>
                            <p>Image quality:</p>
                        </td>
                        <td><input type="number" min="0" max="100" name="berqwp_webp_quality"
                                value="<?php echo esc_attr(get_option('berqwp_webp_quality')); ?>" style="width:60px"> %
                        </td>
                    </tr>
                </table>

                <div class="berq-img-action">
                    <div class="berq-convert-webp">Bulk convert to WebP</div>
                    <div class="berq-delete-webp">Delete all WebP images</div>
                </div>
            </div>
            <div class="berqwp-webp-chart">
                <div class="berq-progress-circles">
                    <div class="berq-progress-optimized-images"></div>
                    <div class="berq-generating-images">
                        <div class="lds-ring"><div></div><div></div><div></div><div></div></div>
                    </div>
                    <div class="berq-optimized-images">Optimized Images: <span></span></div>
                    <div class="berq-unoptimized-images">Unoptimized Images: <span></span></div>
                </div>
            </div>
        </div>
    </div>
    <div class="berq-info-box">
        <h3 class="berq-box-title">LazyLoad images</h3>
        <div class="berq-box-content">
            <p>Optimize your web page loading time by loading only the images that are visible on
                the screen. The remaining images will be loaded as soon as the user scrolls to them.
            </p>
            <label class="berq-check">
                <input type="checkbox" name="berqwp_image_lazyloading" <?php checked(1, get_option('berqwp_image_lazyloading'), true); ?>>
                Enable lazyload for images
            </label>
        </div>
    </div>
    <button type="submit" class="berqwp-save"><svg width="20" height="20" viewBox="0 0 20 20" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path d="M4.16663 10.8333L7.49996 14.1667L15.8333 5.83334" stroke="white" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        Save changes</button>
</div>