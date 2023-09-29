<?php
if (!defined('ABSPATH')) exit;
?>
<div id="script-manager" style="display:none">
    <h2 class="berq-tab-title">Script Manager</h2>
    <div class="berq-info-box unlock-js-optimization">
        <h3>🚀 Unlock Full Potential with BerqWP Premium!</h3>
        <p>While BerqWP Lite offers fantastic features, our premium version enhances performance even further with <b>JavaScript Optimization</b>. Boost speed, improve SEO, and deliver a seamless user experience.</p>
        <a href="https://berqwp.com/" target="_blank" class="upgrade-btn">Upgrade Now and Elevate Your Site!</a>
    </div>
    <div class="berq-info-box">
        <h3 class="berq-box-title">Disable emojis</h3>
        <div class="berq-box-content">
            <p>The WordPress emoji script loads on all pages, which can slow down the loading speed.
                If
                your website doesn't use emojis, it would be better to disable them.</p>
            <label class="berq-check">
                <input type="checkbox" name="berqwp_disable_emojis" <?php checked(1, get_option('berqwp_disable_emojis'), true); ?>>
                Disable WordPress emojis
            </label>
        </div>
    </div>
    <div class="berq-info-box">
        <h3 class="berq-box-title">LazyLoad YouTube embeds</h3>
        <div class="berq-box-content">
            <p>Load YouTube videos only when the user scrolls to them.</p>
            <label class="berq-check">
                <input type="checkbox" name="berqwp_lazyload_youtube_embed" <?php checked(1, get_option('berqwp_lazyload_youtube_embed'), true); ?>>
                Enable lazyload for YouTube videos
            </label>
        </div>
    </div>
    <div class="berq-info-box">
        <h3 class="berq-box-title">Preload mostly used font-face</h3>
        <div class="berq-box-content">
            <p>If enabled, the most frequently used font-face will be loaded earlier, along with the critical CSS. Enabling this feature may slightly increase the Largest Contentful Paint (LCP).</p>
            <label class="berq-check">
                <input type="checkbox" name="berqwp_enable_preload_mostly_used_font" <?php checked(1, get_option('berqwp_enable_preload_mostly_used_font'), true); ?>>
                Enable preloading for mostly used font-face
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