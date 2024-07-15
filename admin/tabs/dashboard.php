<?php
if (!defined('ABSPATH')) exit;
?>
<div id="dashboard">
    <h2 class="berq-tab-title">Dashboard</h2>
    <div class="berq-info-box guide">
        <div class="berq-box-content">
            <p><?php esc_html_e('Guide:', 'searchpro'); ?> <a href="https://berqwp.com/help-center/get-started-with-berqwp/" target="_blank"><?php esc_html_e('Get Started With BerqWP', 'searchpro'); ?></a></p>
        </div>
            
    </div>

    <div class="berq-info-box">
        <h3 class="berq-box-title"><?php esc_html_e('Optimization Mode', 'searchpro'); ?></h3>
        <div class="berq-box-content">
            <p style="margin-bottom:20px"><?php esc_html_e("Optimization modes are optimization presets that allow you to balance your website between the best optimization score and website functionality stability.", 'searchpro'); ?> <a href="https://berqwp.com/help-center/berqwp-optimization-modes/" target="_blank"><?php esc_html_e("Learn more", 'searchpro'); ?></a> </p>
            <div class="optimzation-slider">
                <input id="berq_opt_mode" name="berq_opt_mode" type="text" value="<?php echo esc_attr( get_option('berq_opt_mode') ); ?>" style="display:none" />
            </div>

        </div>
    </div>
    <div class="berq-info-box before-after-comparision">
    <h3 class="berq-box-title"><?php esc_html_e('Google PageSpeed Score Comparison', 'searchpro'); ?></h3>
        <div class="without-berqwp">
            <div class="berq-speed-score"></div>
            <p class="device-type"><?php esc_html_e('Device: Mobile', 'searchpro'); ?></p>
            <p class="website-url">
                <?php echo esc_html( home_url(),'/?nocache' ); ?>
            </p>
            <h4><?php esc_html_e('Without BerqWP', 'searchpro'); ?></h4>
        </div>
        <div class="with-berqwp">
            <?php
            if (get_option('berqwp_enable_sandbox')) {
                echo '<div class="berqw-sandbox">Sandbox Optimization</div>';
            }
            ?>
            <div class="berq-speed-score"></div>
            <p class="device-type"><?php esc_html_e('Device: Mobile', 'searchpro'); ?></p>
            <p class="website-url">
                <?php 
                $cache_directory = optifer_cache . '/html/';
                $is_home_ready = file_exists($cache_directory . md5('/') . '.html');
                $msg = '';

                if (get_option('berqwp_enable_sandbox')) {
                    $msg .= '/?berqwp';
                }

                if ($is_home_ready == false) {
                    $msg .= '<br>This page isn\'t cached yet';
                }
                echo wp_kses_post(home_url() . $msg); ?>
            </p>
            <h4><?php esc_html_e('With BerqWP', 'searchpro'); ?></h4>
        </div>
    </div>
    <?php if ($this->is_key_verified) { ?>
    <div class="berq-info-box">
        <h3 class="berq-box-title"><?php esc_html_e('My Account', 'searchpro'); ?></h3>
        <div class="berq-box-content">

            <?php if ($this->key_response->product_ref !== 'AppSumo Deal') { ?>
            <p>
                <?php esc_html_e('License:', 'searchpro'); ?>
                <?php echo esc_html( $this->key_response->product_ref ); ?>
            </p>
            <?php } ?>

            <p><?php esc_html_e('License status:', 'searchpro'); ?>
                <?php echo esc_html( $this->key_response->status ); ?>
            </p>

            <?php if ($this->key_response->product_ref !== 'AppSumo Deal' && $this->key_response->product_ref !== 'Free Account') { ?>
            <p><?php esc_html_e('Expiration date:', 'searchpro'); ?>
                <?php echo esc_html( $this->key_response->date_expiry ); ?>
            </p>
            <?php } ?>
            
        </div>
    </div>
    <?php } ?>
    <div class="berq-dual-box">
        <div class="berq-info-box">
            <h3 class="berq-box-title"><?php esc_html_e('Cached Pages', 'searchpro'); ?></h3>
            <div class="berq-box-content">
                <p class="cached-pages">
                    <?php echo (int) number_format($cached_pages); ?>
                </p>
                <p><?php esc_html_e('Page(s) have been cached', 'searchpro'); ?></p>
            </div>
        </div>
        <div class="berq-info-box">
            <h3 class="berq-box-title"><?php esc_html_e('Quick Actions', 'searchpro'); ?></h3>
            <div class="berq-box-content">
                <a href="<?php echo esc_attr(wp_nonce_url(admin_url('admin-post.php?action=clear_cache'), 'clear_cache_action')); ?>" class="berq-btn"><?php esc_html_e('Flush cache', 'searchpro'); ?></a>
                <a href=https://berqwp.com/help-center/" target="_blank" class="berq-btn"><?php esc_html_e('Visit help center', 'searchpro'); ?></a>
            </div>
        </div>

    </div>
    <div class="berq-info-box">
        <h3 class="berq-box-title"><?php esc_html_e('Sandbox', 'searchpro'); ?></h3>
        <div class="berq-box-content">
            <p><?php esc_html_e("The Sandbox feature allows you to test BerqWP's optimizations without impacting real visitors. Note that pages will load slower when sandbox mode is enabled.", 'searchpro'); ?> <a href="https://berqwp.com/help-center/sandbox-mode-and-how-to-use-it/" target="_blank"><?php esc_html_e("Learn more", 'searchpro'); ?></a> </p>
            <label class="berq-check">
                <input type="checkbox" name="berqwp_enable_sandbox" <?php checked(1, get_option('berqwp_enable_sandbox'), true); ?>>
                <?php esc_html_e('Enable sandbox', 'searchpro'); ?>
            </label>
        </div>
    </div>

    <?php if ($this->is_key_verified) { ?>
    <div class="berq-info-box">
        <h3 class="berq-box-title"><?php esc_html_e('BerqWP CDN', 'searchpro'); ?></h3>
        <div class="berq-box-content">
            <p><?php esc_html_e("BerqWP CDN delivers static files instantly to enhance website performance and user experience.", 'searchpro'); ?></p>
            <label class="berq-check">
                <input type="checkbox" name="berqwp_enable_cdn" <?php checked(1, get_option('berqwp_enable_cdn'), true); ?>>
                <?php esc_html_e('Enable BerqWP CDN', 'searchpro'); ?>
            </label>
        </div>
    </div>
    <?php } ?>

    <button type="submit" class="berqwp-save"><svg width="20" height="20" viewBox="0 0 20 20" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path d="M4.16663 10.8333L7.49996 14.1667L15.8333 5.83334" stroke="white" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        <?php esc_html_e('Save changes', 'searchpro'); ?></button>
</div>