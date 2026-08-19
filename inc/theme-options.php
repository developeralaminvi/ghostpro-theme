<?php
/**
 * Ghost Pro 3500 UAE - Theme Options & Global Settings
 * Admin panel to dynamically change WhatsApp, Hotline, Delivery Schedule, Address, Announcements & Homepage Images
 *
 * @package GhostPro
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Theme Settings Menu in WP Admin
 */
function ghostpro_add_theme_admin_menu() {
    add_menu_page(
        __('Ghost Pro Settings', 'ghostpro'),
        __('Ghost Pro Settings', 'ghostpro'),
        'manage_options',
        'ghostpro-settings',
        'ghostpro_theme_settings_page_html',
        'dashicons-superhero-alt',
        59
    );
}
add_action('admin_menu', 'ghostpro_add_theme_admin_menu');

/**
 * Enqueue Media Scripts on Ghost Pro Settings Page
 */
function ghostpro_admin_settings_scripts($hook) {
    if ($hook !== 'toplevel_page_ghostpro-settings') {
        return;
    }
    wp_enqueue_media();
}
add_action('admin_enqueue_scripts', 'ghostpro_admin_settings_scripts');

/**
 * Register Settings, Sections, and Fields
 */
function ghostpro_register_theme_settings() {
    register_setting('ghostpro_options_group', 'ghostpro_options', 'ghostpro_sanitize_options');

    // Section 1: Contact & Support
    add_settings_section(
        'ghostpro_contact_section',
        __('Contact & Communication Settings', 'ghostpro'),
        null,
        'ghostpro-settings'
    );

    add_settings_field(
        'ghostpro_whatsapp_number',
        __('WhatsApp Number (with Country Code)', 'ghostpro'),
        'ghostpro_field_whatsapp_render',
        'ghostpro-settings',
        'ghostpro_contact_section'
    );

    add_settings_field(
        'ghostpro_hotline_number',
        __('Hotline Display & Tel Phone', 'ghostpro'),
        'ghostpro_field_hotline_render',
        'ghostpro-settings',
        'ghostpro_contact_section'
    );

    add_settings_field(
        'ghostpro_support_email',
        __('Customer Support Email', 'ghostpro'),
        'ghostpro_field_email_render',
        'ghostpro-settings',
        'ghostpro_contact_section'
    );

    add_settings_field(
        'ghostpro_dispatch_location',
        __('Central Dispatch Hub Location', 'ghostpro'),
        'ghostpro_field_location_render',
        'ghostpro-settings',
        'ghostpro_contact_section'
    );

    // Section 2: Store Bar & Shipping Promos
    add_settings_section(
        'ghostpro_store_section',
        __('Announcement Bar & Delivery Settings', 'ghostpro'),
        null,
        'ghostpro-settings'
    );

    add_settings_field(
        'ghostpro_announcement_text',
        __('Top Announcement Bar Text', 'ghostpro'),
        'ghostpro_field_announcement_render',
        'ghostpro-settings',
        'ghostpro_store_section'
    );

    add_settings_field(
        'ghostpro_free_shipping_min',
        __('Free Delivery Minimum Amount (AED)', 'ghostpro'),
        'ghostpro_field_free_shipping_render',
        'ghostpro-settings',
        'ghostpro_store_section'
    );

    // Section 3: Homepage Visuals & Banners
    add_settings_section(
        'ghostpro_home_images_section',
        __('Homepage Visuals & Promotional Images', 'ghostpro'),
        null,
        'ghostpro-settings'
    );

    add_settings_field(
        'ghostpro_hero_image',
        __('Hero Section Device Image', 'ghostpro'),
        'ghostpro_field_hero_image_render',
        'ghostpro-settings',
        'ghostpro_home_images_section'
    );

    add_settings_field(
        'ghostpro_bundle_image',
        __('Box of 10 Bundle Banner Image', 'ghostpro'),
        'ghostpro_field_bundle_image_render',
        'ghostpro-settings',
        'ghostpro_home_images_section'
    );
}
add_action('admin_init', 'ghostpro_register_theme_settings');

// Field Render Callbacks
function ghostpro_field_whatsapp_render() {
    $options = get_option('ghostpro_options');
    $val = !empty($options['whatsapp_number']) ? $options['whatsapp_number'] : '971501234567';
    echo '<input type="text" name="ghostpro_options[whatsapp_number]" value="' . esc_attr($val) . '" class="regular-text" placeholder="971501234567">';
    echo '<p class="description">' . esc_html__('Numbers only, e.g. 971501234567 (used for direct WhatsApp chat & order triggers).', 'ghostpro') . '</p>';
}

function ghostpro_field_hotline_render() {
    $options = get_option('ghostpro_options');
    $val = !empty($options['hotline_number']) ? $options['hotline_number'] : '+971 50 123 4567';
    echo '<input type="text" name="ghostpro_options[hotline_number]" value="' . esc_attr($val) . '" class="regular-text" placeholder="+971 50 123 4567">';
    echo '<p class="description">' . esc_html__('Shown in Header, Footer, and Contact sections sitewide.', 'ghostpro') . '</p>';
}

function ghostpro_field_email_render() {
    $options = get_option('ghostpro_options');
    $val = !empty($options['support_email']) ? $options['support_email'] : 'orders@ghostpro3500puffs.com';
    echo '<input type="email" name="ghostpro_options[support_email]" value="' . esc_attr($val) . '" class="regular-text" placeholder="orders@ghostpro3500puffs.com">';
}

function ghostpro_field_location_render() {
    $options = get_option('ghostpro_options');
    $val = !empty($options['dispatch_location']) ? $options['dispatch_location'] : 'Business Bay, Dubai, UAE';
    echo '<input type="text" name="ghostpro_options[dispatch_location]" value="' . esc_attr($val) . '" class="regular-text" placeholder="Business Bay, Dubai, UAE">';
}

function ghostpro_field_announcement_render() {
    $options = get_option('ghostpro_options');
    $val = !empty($options['announcement_text']) ? $options['announcement_text'] : '2-HOUR EXPRESS DELIVERY IN DUBAI | 6-Hour UAE Wide | Cash on Delivery (COD)';
    echo '<input type="text" name="ghostpro_options[announcement_text]" value="' . esc_attr($val) . '" class="large-text">';
}

function ghostpro_field_free_shipping_render() {
    $options = get_option('ghostpro_options');
    $val = !empty($options['free_shipping_min']) ? $options['free_shipping_min'] : '700';
    echo '<input type="number" name="ghostpro_options[free_shipping_min]" value="' . esc_attr($val) . '" class="small-text" step="10"> AED';
}

function ghostpro_field_hero_image_render() {
    $options = get_option('ghostpro_options');
    $default = GHOSTPRO_URI . '/assets/images/ghost-hero-DmIhn-Tl.webp';
    $val = !empty($options['hero_image']) ? $options['hero_image'] : '';
    $display_src = !empty($val) ? $val : $default;
    $is_custom = !empty($val);
    ?>
    <div class="ghostpro-img-uploader" data-default-img="<?php echo esc_url($default); ?>">
        <div style="display:flex; gap:10px; align-items:center; margin-bottom:10px; flex-wrap:wrap;">
            <input type="text" name="ghostpro_options[hero_image]" value="<?php echo esc_attr($val); ?>" class="regular-text ghostpro-img-input" placeholder="<?php echo esc_attr($default); ?>" style="width:380px;">
            <button type="button" class="button ghostpro-upload-img-btn"><span class="dashicons dashicons-upload" style="vertical-align:text-top; margin-right:4px; line-height: 1;"></span><?php esc_html_e('Select / Upload Image', 'ghostpro'); ?></button>
            <button type="button" class="button ghostpro-remove-img-btn" style="<?php echo $is_custom ? '' : 'display:none;'; ?> color:#b91c1c;"><span class="dashicons dashicons-trash" style="vertical-align:text-top; margin-right:2px;"></span><?php esc_html_e('Reset to Default', 'ghostpro'); ?></button>
        </div>
        <div class="ghostpro-img-preview" style="margin-top:6px;">
            <img src="<?php echo esc_url($display_src); ?>" alt="<?php esc_attr_e('Hero Device Preview', 'ghostpro'); ?>" style="max-height:120px; width:auto; border-radius:8px; border:1px solid #cbd5e1; background:#0f172a; padding:6px; <?php echo $is_custom ? '' : 'opacity:0.85;'; ?>">
            <?php if (!$is_custom) : ?>
                <div class="ghostpro-fallback-notice" style="font-size:11px; color:#64748b; margin-top:4px;"><?php esc_html_e('(Currently using default theme hero graphic. Upload or pick a custom image to change.)', 'ghostpro'); ?></div>
            <?php endif; ?>
        </div>
        <p class="description"><?php esc_html_e('Displayed in the Hero section of the homepage. Recommended: High-res WebP or PNG with transparent background (~600x600px).', 'ghostpro'); ?></p>
    </div>
    <?php
}

function ghostpro_field_bundle_image_render() {
    $options = get_option('ghostpro_options');
    $default = GHOSTPRO_URI . '/assets/images/ghost-hero-DmIhn-Tl.webp';
    $val = !empty($options['bundle_image']) ? $options['bundle_image'] : '';
    $display_src = !empty($val) ? $val : $default;
    $is_custom = !empty($val);
    ?>
    <div class="ghostpro-img-uploader" data-default-img="<?php echo esc_url($default); ?>">
        <div style="display:flex; gap:10px; align-items:center; margin-bottom:10px; flex-wrap:wrap;">
            <input type="text" name="ghostpro_options[bundle_image]" value="<?php echo esc_attr($val); ?>" class="regular-text ghostpro-img-input" placeholder="<?php echo esc_attr($default); ?>" style="width:380px;">
            <button type="button" class="button ghostpro-upload-img-btn"><span class="dashicons dashicons-upload" style="vertical-align:text-top; margin-right:4px; line-height: 1;"></span><?php esc_html_e('Select / Upload Image', 'ghostpro'); ?></button>
            <button type="button" class="button ghostpro-remove-img-btn" style="<?php echo $is_custom ? '' : 'display:none;'; ?> color:#b91c1c;"><span class="dashicons dashicons-trash" style="vertical-align:text-top; margin-right:2px;"></span><?php esc_html_e('Reset to Default', 'ghostpro'); ?></button>
        </div>
        <div class="ghostpro-img-preview" style="margin-top:6px;">
            <img src="<?php echo esc_url($display_src); ?>" alt="<?php esc_attr_e('Bundle Banner Preview', 'ghostpro'); ?>" style="max-height:120px; width:auto; border-radius:8px; border:1px solid #cbd5e1; background:#0f172a; padding:6px; <?php echo $is_custom ? '' : 'opacity:0.85;'; ?>">
            <?php if (!$is_custom) : ?>
                <div class="ghostpro-fallback-notice" style="font-size:11px; color:#64748b; margin-top:4px;"><?php esc_html_e('(Currently using default theme bundle graphic. Upload or pick a custom image to change.)', 'ghostpro'); ?></div>
            <?php endif; ?>
        </div>
        <p class="description"><?php esc_html_e('Displayed in the Box of 10 wholesale bundle banner on the homepage. Recommended: High-res WebP or PNG (~600x600px).', 'ghostpro'); ?></p>
    </div>
    <?php
}

function ghostpro_sanitize_options($input) {
    $output = array();
    $output['whatsapp_number']   = sanitize_text_field($input['whatsapp_number'] ?? '');
    $output['hotline_number']    = sanitize_text_field($input['hotline_number'] ?? '');
    $output['support_email']     = sanitize_email($input['support_email'] ?? '');
    $output['dispatch_location'] = sanitize_text_field($input['dispatch_location'] ?? '');
    $output['announcement_text'] = sanitize_text_field($input['announcement_text'] ?? '');
    $output['free_shipping_min'] = intval($input['free_shipping_min'] ?? 700);
    $output['hero_image']        = esc_url_raw($input['hero_image'] ?? '');
    $output['bundle_image']      = esc_url_raw($input['bundle_image'] ?? '');
    return $output;
}

/**
 * Settings Page HTML - Cyberpunk Neon Admin Dashboard
 */
function ghostpro_theme_settings_page_html() {
    if (!current_user_can('manage_options')) {
        return;
    }
    $custom_logo_id = get_theme_mod('custom_logo');
    $logo_url = $custom_logo_id ? wp_get_attachment_image_url($custom_logo_id, 'full') : GHOSTPRO_URI . '/assets/images/ghost-logo-D4uds7tN.webp';
    ?>
    <div class="wrap" style="max-width: 950px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;">
        
        <!-- Header Banner -->
        <div style="background: linear-gradient(135deg, #181829 0%, #0d0d18 100%); padding: 28px 30px; border-radius: 12px; border: 1px solid rgba(192, 38, 211, 0.35); box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25); margin-bottom: 25px; display: flex; align-items: center; justify-content: space-between;">
            <div>
                <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(192, 38, 211, 0.15); border: 1px solid #c026d3; padding: 4px 12px; border-radius: 20px; color: #f472b6; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px;">
                    <span>⚡ OFFICIAL CONTROL PANEL</span>
                </div>
                <h1 style="color: #ffffff; font-size: 26px; font-weight: 800; margin: 0 0 8px 0; line-height: 1.2; text-shadow: 0 0 15px rgba(192, 38, 211, 0.5);">
                    Ghost Pro 3500 UAE - Master Theme Settings
                </h1>
                <p style="color: #94a3b8; font-size: 14px; margin: 0;">
                    Manage your site logo, WhatsApp instant order numbers, live delivery thresholds, homepage banner visuals, and global store contact points.
                </p>
            </div>
            <div style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); padding: 12px 20px; border-radius: 10px; text-align: center;">
                <div style="font-size: 11px; color: #94a3b8; text-transform: uppercase; font-weight: 600;"><?php esc_html_e('Theme Version', 'ghostpro'); ?></div>
                <div style="font-size: 20px; font-weight: 800; color: #06b6d4;">v<?php echo esc_html(GHOSTPRO_VERSION); ?> Pro</div>
            </div>
        </div>

        <!-- Quick Logo Customizer Card -->
        <div style="background: #ffffff; border-radius: 12px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); border: 1px solid #e2e8f0; margin-bottom: 25px; display: flex; align-items: center; justify-content: space-between; gap: 20px;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <div style="width: 70px; height: 70px; border-radius: 10px; background: #0f172a; display: flex; align-items: center; justify-content: center; padding: 6px; border: 2px solid #e2e8f0;">
                    <img src="<?php echo esc_url($logo_url); ?>" alt="Site Logo" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                </div>
                <div>
                    <h3 style="margin: 0 0 5px 0; font-size: 16px; color: #0f172a; font-weight: 700;">
                        <?php esc_html_e('Header & Footer Site Logo', 'ghostpro'); ?>
                    </h3>
                    <p style="margin: 0; color: #64748b; font-size: 13px;">
                        <?php echo $custom_logo_id ? esc_html__('Custom logo is currently active in Header & Footer.', 'ghostpro') : esc_html__('Default Ghost Pro logo is currently active. Upload your custom logo via Customizer.', 'ghostpro'); ?>
                    </p>
                </div>
            </div>
            <div>
                <a href="<?php echo esc_url(admin_url('customize.php?autofocus[control]=custom_logo')); ?>" class="button button-primary" style="background: #0f172a; border-color: #0f172a; font-weight: 600; padding: 4px 16px;">
                    <span class="dashicons dashicons-format-image" style="vertical-align: middle; margin-right: 4px; line-height: 1;"></span> <?php esc_html_e('Change / Upload Logo', 'ghostpro'); ?>
                </a>
            </div>
        </div>

        <!-- Main Settings Form -->
        <div style="background: #ffffff; border-radius: 12px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); border: 1px solid #e2e8f0;">
            <form action="options.php" method="post">
                <?php
                settings_fields('ghostpro_options_group');
                do_settings_sections('ghostpro-settings');
                
                echo '<div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end;">';
                submit_button(__('Save All Settings', 'ghostpro'), 'primary button-hero', 'submit', false, array('style' => 'background: #c026d3; border-color: #a21caf; font-weight: 700; box-shadow: 0 4px 12px rgba(192, 38, 211, 0.35); padding: 6px 28px;'));
                echo '</div>';
                ?>
            </form>
        </div>

    </div>

    <!-- Media Uploader Script -->
    <script>
    jQuery(document).ready(function($) {
        $('.ghostpro-upload-img-btn').on('click', function(e) {
            e.preventDefault();
            var $btn = $(this);
            var $wrapper = $btn.closest('.ghostpro-img-uploader');
            var $input = $wrapper.find('.ghostpro-img-input');
            var $preview = $wrapper.find('.ghostpro-img-preview');
            var $removeBtn = $wrapper.find('.ghostpro-remove-img-btn');

            var customUploader = wp.media({
                title: '<?php echo esc_js(__('Select or Upload Image', 'ghostpro')); ?>',
                button: {
                    text: '<?php echo esc_js(__('Use this image', 'ghostpro')); ?>'
                },
                multiple: false
            });

            customUploader.on('select', function() {
                var attachment = customUploader.state().get('selection').first().toJSON();
                $input.val(attachment.url);
                $preview.html('<img src="' + attachment.url + '" style="max-height:120px; width:auto; border-radius:8px; border:1px solid #cbd5e1; background:#0f172a; padding:6px;">');
                $removeBtn.show();
            });

            customUploader.open();
        });

        $('.ghostpro-remove-img-btn').on('click', function(e) {
            e.preventDefault();
            var $btn = $(this);
            var $wrapper = $btn.closest('.ghostpro-img-uploader');
            var $input = $wrapper.find('.ghostpro-img-input');
            var $preview = $wrapper.find('.ghostpro-img-preview');
            var defaultImg = $wrapper.data('default-img') || '';

            $input.val('');
            if (defaultImg) {
                $preview.html('<img src="' + defaultImg + '" style="max-height:120px; width:auto; border-radius:8px; border:1px solid #cbd5e1; opacity:0.85; background:#0f172a; padding:6px;"><div style="font-size:11px; color:#64748b; margin-top:4px;"><?php echo esc_js(__('(Reset to default theme graphic. Save settings to apply.)', 'ghostpro')); ?></div>');
            } else {
                $preview.empty();
            }
            $btn.hide();
        });
    });
    </script>
    <?php
}

/**
 * Helper function to retrieve options cleanly in templates
 */
function ghostpro_get_option($key, $default = '') {
    $options = get_option('ghostpro_options');
    if (!empty($options[$key])) {
        return $options[$key];
    }
    return $default;
}
