<?php
/**
 * Ghost Pro 3500 UAE - Header Template
 *
 * @package GhostPro
 */

if (!defined('ABSPATH')) {
    exit;
}

$announcement = ghostpro_get_option('announcement_text', '2-HOUR EXPRESS DELIVERY IN DUBAI | 6-Hour UAE Wide | Cash on Delivery (COD)');
$whatsapp     = ghostpro_get_option('whatsapp_number', '971501234567');
$shop_url     = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
$cart_url     = function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/');
$cart_count   = (function_exists('WC') && WC()->cart) ? WC()->cart->get_cart_contents_count() : 0;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#07070d">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Top Announcement Bar -->
<div class="announcement-bar">
    <span class="announcement-text">
        <i class="fa-solid fa-bolt" style="color:#f59e0b; margin-right:4px;"></i>
        <?php echo esc_html($announcement); ?>
    </span>
    <a href="<?php echo esc_url($shop_url . '?pack=box'); ?>" class="announcement-link">
        <?php esc_html_e('Box of 10 (350 AED)', 'ghostpro'); ?> <i class="fa-solid fa-arrow-right"></i>
    </a>
</div>

<!-- Main Navigation Header -->
<header class="site-header">
    <div class="container header-container">
        <div class="site-logo-wrap">
            <?php
            if (has_custom_logo()) {
                the_custom_logo();
            } else {
                ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo">
                    <img src="<?php echo esc_url(GHOSTPRO_URI . '/assets/images/ghost-logo-D4uds7tN.webp'); ?>" alt="<?php bloginfo('name'); ?>" width="48" height="48">
                    <div class="logo-text">
                        GHOST PRO
                        <span class="logo-subtitle">3500 PUFFS UAE</span>
                    </div>
                </a>
                <?php
            }
            ?>
        </div>

        <!-- Desktop Nav -->
        <?php
        if (has_nav_menu('primary')) {
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'nav-links',
                'fallback_cb'    => 'ghostpro_default_header_menu',
            ));
        } else {
            ghostpro_default_header_menu();
        }
        ?>

        <!-- Header Actions -->
        <div class="header-actions">
            <a href="<?php echo esc_url($cart_url); ?>" class="cart-trigger-btn open-cart-drawer" aria-label="<?php esc_attr_e('View Shopping Cart', 'ghostpro'); ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                </svg>
                <span class="desktop-only cart-text-label"><?php esc_html_e('Cart', 'ghostpro'); ?></span>
                <span class="cart-count cart-count-badge"><?php echo esc_html($cart_count); ?></span>
            </a>

            <button class="mobile-menu-toggle" id="mobileNavToggle" aria-label="<?php esc_attr_e('Toggle Mobile Navigation', 'ghostpro'); ?>">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
        </div>
    </div>
</header>

<!-- Mobile Nav Drawer -->
<div class="mobile-nav-overlay" id="mobileNavOverlay"></div>
<div class="mobile-nav-drawer" id="mobileNavDrawer">
    <div class="mobile-nav-drawer-header">
        <div class="mobile-nav-title"><?php esc_html_e('MENU', 'ghostpro'); ?></div>
        <button id="closeMobileNav" class="mobile-nav-close" aria-label="<?php esc_attr_e('Close menu', 'ghostpro'); ?>">&times;</button>
    </div>

    <?php
    if (has_nav_menu('mobile')) {
        wp_nav_menu(array(
            'theme_location' => 'mobile',
            'container'      => false,
            'menu_class'     => 'mobile-nav-menu-list',
            'fallback_cb'    => 'ghostpro_default_mobile_menu',
        ));
    } else {
        ghostpro_default_mobile_menu();
    }
    ?>

    <div class="mobile-nav-drawer-footer">
        <a href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=<?php echo rawurlencode('Hello Ghost Pro UAE, I would like to inquire about 3500 Puffs flavours.'); ?>" target="_blank" class="btn btn-whatsapp btn-block btn-sm">
            <i class="fa-brands fa-whatsapp"></i> <?php esc_html_e('Order via WhatsApp', 'ghostpro'); ?>
        </a>
    </div>
</div>
