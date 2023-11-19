<?php
if (!defined('ABSPATH')) exit;

// Page exclusions
$exclude_urls = get_option('berq_exclude_urls', []);
$url_lines = implode("\n", $exclude_urls);

// Ignore URL params
$ignore_params = get_option('berq_ignore_urls_params', []);
$param_lines = implode("\n", $ignore_params);

?>
<div id="cache-management" style="display:none">
    <h2 class="berq-tab-title">Cache Management</h2>
    <div class="berq-info-box">
        <h3 class="berq-box-title">Page exclusions</h3>
        <div class="berq-box-content">
            <p>Exclude pages from being cached. Enter page URLs, one URL per line.</p>
            <textarea name="berq_exclude_urls" cols="30" rows="10"><?php echo esc_textarea($url_lines); ?></textarea>
        </div>
    </div>
    <div class="berq-info-box">
        <h3 class="berq-box-title">Ignore URL parameters</h3>
        <div class="berq-box-content">
            <p>Ignore page URL parameters, these parameters will be disregarded and won't be cached separately. Enter one parameter per line.</p>
            <textarea name="berq_ignore_urls_params" cols="30" rows="10"><?php echo esc_textarea($param_lines); ?></textarea>
        </div>
    </div>
    <button type="submit" class="berqwp-save"><svg width="20" height="20" viewBox="0 0 20 20" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path d="M4.16663 10.8333L7.49996 14.1667L15.8333 5.83334" stroke="white" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        Save changes</button>
</div>