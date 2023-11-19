<?php
if (!defined('ABSPATH')) exit;
?>
<div id="dashboard">
    <h2 class="berq-tab-title">Dashboard</h2>
    <?php if (!$this->is_key_verified) { ?>
    <div class="berq-info-box unlock-js-optimization">
        <h3>🚀 Unlock Full Potential with BerqWP Premium!</h3>
        <p>While BerqWP Lite offers fantastic features, our premium version enhances performance even further with <b>JavaScript Optimization</b>. Boost speed, improve SEO, and deliver a seamless user experience.</p>
        <a href="https://berqwp.com/" target="_blank" class="upgrade-btn">Unlock 90+ Mobile & Desktop Score</a>
    </div>
    <?php } ?>
    <div class="berq-info-box before-after-comparision">
    <h3 class="berq-box-title">Google PageSpeed Score Comparison</h3>
        <div class="without-berqwp">
            <div class="berq-speed-score"></div>
            <p class="device-type">Device: Mobile</p>
            <p class="website-url">
                <?php echo get_site_url(); ?>
            </p>
            <h4>Without BerqWP</h4>
        </div>
        <div class="with-berqwp">
            <div class="berq-speed-score"></div>
            <p class="device-type">Device: Mobile</p>
            <p class="website-url">
                <?php 
                $cache_directory = optifer_cache . '/html/';
                $is_home_ready = file_exists($cache_directory . md5('/') . '.html');
                $msg = '';
                if ($is_home_ready == false) {
                    $msg = '<br>This page is currently being optimized';
                }
                echo get_site_url() . $msg; ?>
            </p>
            <h4>With BerqWP</h4>
        </div>
    </div>
    <?php if ($this->is_key_verified) { ?>
    <div class="berq-info-box">
        <h3 class="berq-box-title">My Account</h3>
        <div class="berq-box-content">
            <p>License:
                <?php echo sanitize_text_field( $this->key_response->product_ref ); ?>
            </p>
            <p>License status:
                <?php echo sanitize_text_field( $this->key_response->status ); ?>
            </p>
            <p>Expiration date:
                <?php echo sanitize_text_field( $this->key_response->date_expiry ); ?>
            </p>
        </div>
    </div>
    <?php } ?>
    <div class="berq-dual-box">
        <div class="berq-info-box">
            <h3 class="berq-box-title">Cached Pages</h3>
            <div class="berq-box-content">
                <p class="cached-pages">
                    <?php echo (int) number_format($cached_pages); ?>
                </p>
                <p>Page(s) have been cached</p>
            </div>
        </div>
        <div class="berq-info-box">
            <h3 class="berq-box-title">Quick Actions</h3>
            <div class="berq-box-content">
                <a href="<?php echo esc_attr(wp_nonce_url(admin_url('admin-post.php?action=clear_cache'), 'clear_cache_action')); ?>" class="berq-btn">Flush cache</a>
                <a href=https://berqwp.com/help-center/" target="_blank" class="berq-btn">Visit help center</a>
            </div>
        </div>

    </div>
    <div class="berq-info-box">
        <h3 class="berq-box-title">Sandbox</h3>
        <div class="berq-box-content">
            <p>The Sandbox feature allows you to test BerqWP's optimizations without impacting real
                visitors. <a href="https://berqwp.com/help-center/sandbox-mode-and-how-to-use-it/" target="_blank">Learn more</a> </p>
            <label class="berq-check">
                <input type="checkbox" name="berqwp_enable_sandbox" <?php checked(1, get_option('berqwp_enable_sandbox'), true); ?>>
                Enable sandbox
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