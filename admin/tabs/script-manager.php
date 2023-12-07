<?php
if (!defined('ABSPATH')) exit;
?>
<div id="script-manager" style="display:none">
    <h2 class="berq-tab-title"><?php _e('Script Manager', 'searchpro'); ?></h2>
    <div class="berq-info-box">
        <h3 class="berq-box-title"><?php _e('Disable emojis', 'searchpro'); ?></h3>
        <div class="berq-box-content">
            <p><?php _e('The WordPress emoji script loads on all pages, which can slow down the loading speed.
                If
                your website doesn\'t use emojis, it would be better to disable them.', 'searchpro'); ?></p>
            <label class="berq-check">
                <input type="checkbox" name="berqwp_disable_emojis" <?php checked(1, get_option('berqwp_disable_emojis'), true); ?>>
                <?php _e('Disable WordPress emojis', 'searchpro'); ?>
            </label>
        </div>
    </div>
    <div class="berq-info-box">
        <h3 class="berq-box-title"><?php _e('LazyLoad YouTube embeds', 'searchpro'); ?></h3>
        <div class="berq-box-content">
            <label class="berq-check">
                <input type="checkbox" name="berqwp_lazyload_youtube_embed" <?php checked(1, get_option('berqwp_lazyload_youtube_embed'), true); ?>>
                <?php _e('Enable lazyload for YouTube videos', 'searchpro'); ?>
            </label>
        </div>
    </div>

    <?php if ($this->is_key_verified) { ?>
    <div class="berq-info-box">
        <h3 class="berq-box-title"><?php _e('JavaScript execution mode', 'searchpro'); ?></h3>
        <div class="berq-box-content">
            <p><?php _e('BerqWP offers three JavaScript optimization modes, so every JavaScript-heavy website can unlock its true potential.', 'searchpro'); ?></p>
            <label class="berq-check">
                <input type="radio" name="berqwp_javascript_execution_mode" value="1" <?php echo get_option('berqwp_javascript_execution_mode') == 1 ? 'checked': ''; ?>>
                <?php _e('Delay & inline first execution (Recommended)', 'searchpro'); ?>
            </label>
            <label class="berq-check">
                <input type="radio" name="berqwp_javascript_execution_mode" value="0" <?php echo get_option('berqwp_javascript_execution_mode') == 0 ? 'checked': ''; ?>>
                <?php _e('Delay & sequential execution', 'searchpro'); ?>
            </label>
            <label class="berq-check">
                <input type="radio" name="berqwp_javascript_execution_mode" value="2" <?php echo get_option('berqwp_javascript_execution_mode') == 2 ? 'checked': ''; ?>>
                <?php _e('Defer JavaScript (Safe)', 'searchpro'); ?>
            </label>
        </div>
    </div>
    <?php } ?>
    <div class="berq-info-box">
        <h3 class="berq-box-title"><?php _e('Preload mostly used font-face', 'searchpro'); ?></h3>
        <div class="berq-box-content">
            <p><?php _e('If enabled, the most frequently used font-face will be loaded earlier, along with the critical CSS. Enabling this feature may slightly increase the Largest Contentful Paint (LCP).', 'searchpro'); ?></p>
            <label class="berq-check">
                <input type="checkbox" name="berqwp_enable_preload_mostly_used_font" <?php checked(1, get_option('berqwp_enable_preload_mostly_used_font'), true); ?>>
                <?php _e('Enable preloading for mostly used font-face', 'searchpro'); ?>
            </label>
        </div>
    </div>
    <button type="submit" class="berqwp-save"><svg width="20" height="20" viewBox="0 0 20 20" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path d="M4.16663 10.8333L7.49996 14.1667L15.8333 5.83334" stroke="white" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        <?php _e('Save changes', 'searchpro'); ?></button>
</div>
