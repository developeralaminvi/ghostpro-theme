<?php
/**
 * Ghost Pro 3500 UAE - Plugin Recommendations via TGM Plugin Activation
 * Prompts user to install/activate WooCommerce immediately upon theme activation
 *
 * @package GhostPro
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Fallback lightweight admin notice if full TGMPA class is not present
 */
function ghostpro_check_woocommerce_active_notice() {
    if (!class_exists('WooCommerce')) {
        $install_url = wp_nonce_url(self_admin_url('update.php?action=install-plugin&plugin=woocommerce'), 'install-plugin_woocommerce');
        $activate_url = wp_nonce_url('plugins.php?action=activate&plugin=woocommerce/woocommerce.php', 'activate-plugin_woocommerce/woocommerce.php');
        
        $installed_plugins = get_plugins();
        $is_installed = isset($installed_plugins['woocommerce/woocommerce.php']);
        
        ?>
        <div class="notice notice-warning is-dismissible" style="border-left-color: #c026d3; padding: 15px;">
            <p style="font-size: 15px; margin-bottom: 8px;">
                <strong>⚡ <?php esc_html_e('Ghost Pro 3500 UAE Theme requires WooCommerce!', 'ghostpro'); ?></strong>
            </p>
            <p style="margin-bottom: 12px; color: #555;">
                <?php esc_html_e('To enable the 32-flavour vape catalog, Box of 10 pack discounts, dynamic shopping cart, and 2hr Dubai express checkout, please activate WooCommerce.', 'ghostpro'); ?>
            </p>
            <p>
                <?php if ($is_installed) : ?>
                    <a href="<?php echo esc_url($activate_url); ?>" class="button button-primary" style="background:#c026d3; border-color:#a21caf;">
                        <?php esc_html_e('Activate WooCommerce Now &rarr;', 'ghostpro'); ?>
                    </a>
                <?php else : ?>
                    <a href="<?php echo esc_url($install_url); ?>" class="button button-primary" style="background:#c026d3; border-color:#a21caf;">
                        <?php esc_html_e('Install & Activate WooCommerce (Free) &rarr;', 'ghostpro'); ?>
                    </a>
                <?php endif; ?>
            </p>
        </div>
        <?php
    }
}
add_action('admin_notices', 'ghostpro_check_woocommerce_active_notice');
