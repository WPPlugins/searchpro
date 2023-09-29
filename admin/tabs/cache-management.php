<?php
if (!defined('ABSPATH')) exit;
?>
<div id="cache-management" style="display:none">
    <h2 class="berq-tab-title">Cache Management</h2>
    <div class="berq-info-box">
        <h3 class="berq-box-title">Cache for logged-in users</h3>
        <div class="berq-box-content">
            <p>This feature is useful for WordPress websites with user registration. It serves
                cached
                pages specifically for logged-in users.</p>
            <label class="berq-check">
                <input type="checkbox" name="berqwp_enable_cache_for_loggedin" <?php checked(1, get_option('berqwp_enable_cache_for_loggedin'), true); ?>>
                Enable cache for logged-in users
            </label>
        </div>
    </div>
    <div class="berq-info-box">
        <h3 class="berq-box-title">Cache lifespan</h3>
        <div class="berq-box-content">
            <p>Cache files older than the specified lifespan will be automatically deleted.</p>
            <p><strong>Enter 0 for unlimited cache lifespan.</strong></p>
            <p class="berq-cache-lifespan"><strong>Automatically delete cache file older than <input type="number"
                        name="berqwp_cache_lifespan"
                        value="<?php echo esc_attr(get_option('berqwp_cache_lifespan')); ?>" style="width:50px">
                    Hours.</strong></p>
        </div>
    </div>
    <button type="submit" class="berqwp-save"><svg width="20" height="20" viewBox="0 0 20 20" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path d="M4.16663 10.8333L7.49996 14.1667L15.8333 5.83334" stroke="white" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        Save changes</button>
</div>