<?php
/**
 * Ghost Pro 3500 UAE - Master functions and definitions
 *
 * @package GhostPro
 */

if (!defined('ABSPATH')) {
    exit;
}

define('GHOSTPRO_VERSION', '1.4.0');
define('GHOSTPRO_DIR', get_template_directory());
define('GHOSTPRO_URI', get_template_directory_uri());

/**
 * 1. Theme Setup & WooCommerce Support
 */
function ghostpro_theme_setup() {
    // Make theme available for translation
    load_theme_textdomain('ghostpro', GHOSTPRO_DIR . '/languages');

    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails on posts and pages
    add_theme_support('post-thumbnails');
    set_post_thumbnail_size(600, 600, true);

    // Register Nav Menus
    register_nav_menus(array(
        'primary' => esc_html__('Primary Header Navigation', 'ghostpro'),
        'mobile'  => esc_html__('Mobile Drawer Menu', 'ghostpro'),
        'footer_flavours' => esc_html__('Footer Flavour Categories', 'ghostpro'),
        'footer_customer' => esc_html__('Footer Customer Service', 'ghostpro'),
    ));

    // HTML5 markup support
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Custom Logo Support
    add_theme_support('custom-logo', array(
        'height'      => 96,
        'width'       => 96,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    // Full WooCommerce Support
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'ghostpro_theme_setup');

/**
 * 2. Enqueue Styles & Scripts
 */
function ghostpro_enqueue_scripts() {
    // Google Fonts
    wp_enqueue_style('ghostpro-google-fonts', 'https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700;800&display=swap', array(), null);

    // Font Awesome 6.5.1
    wp_enqueue_style('ghostpro-font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1');

    // Core Theme CSS
    wp_enqueue_style('ghostpro-main-style', GHOSTPRO_URI . '/assets/css/style.css', array(), GHOSTPRO_VERSION);
    wp_enqueue_style('ghostpro-theme-root', get_stylesheet_uri(), array('ghostpro-main-style'), GHOSTPRO_VERSION);

    // JavaScripts
    wp_enqueue_script('ghostpro-main-js', GHOSTPRO_URI . '/assets/js/main.js', array('jquery'), GHOSTPRO_VERSION, true);

    // Pass Dynamic Data to JS (WhatsApp, Hotline, AJAX URL)
    $options = get_option('ghostpro_options');
    wp_localize_script('ghostpro-main-js', 'ghostproData', array(
        'ajaxUrl'        => admin_url('admin-ajax.php'),
        'wcAjaxUrl'      => function_exists('WC') ? WC_AJAX::get_endpoint('%%endpoint%%') : '',
        'whatsappNumber' => !empty($options['whatsapp_number']) ? $options['whatsapp_number'] : '971501234567',
        'hotlineNumber'  => !empty($options['hotline_number']) ? $options['hotline_number'] : '+971 50 123 4567',
        'currency'       => get_woocommerce_currency_symbol() ?: 'AED',
        'homeUrl'        => home_url('/'),
        'shopUrl'        => function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/'),
        'cartUrl'        => function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/'),
        'checkoutUrl'    => function_exists('wc_get_checkout_url') ? wc_get_checkout_url() : home_url('/checkout/'),
    ));
}
add_action('wp_enqueue_scripts', 'ghostpro_enqueue_scripts');

/**
 * 3. Include Sub-modules
 */
require_once GHOSTPRO_DIR . '/inc/theme-options.php';
require_once GHOSTPRO_DIR . '/inc/woocommerce-custom.php';
require_once GHOSTPRO_DIR . '/inc/plugin-recommendations.php';
require_once GHOSTPRO_DIR . '/inc/demo-importer.php';

/**
 * 4. Helper: Fallback Menu Nav Walker
 */
function ghostpro_default_header_menu() {
    ?>
    <ul class="nav-links">
        <li><a href="<?php echo esc_url(home_url('/')); ?>" class="nav-link <?php echo is_front_page() ? 'active' : ''; ?>"><i class="fa-solid fa-house" style="color:var(--color-primary);"></i> <?php esc_html_e('Home', 'ghostpro'); ?></a></li>
        <li><a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/')); ?>" class="nav-link <?php echo is_shop() ? 'active' : ''; ?>"><i class="fa-solid fa-bag-shopping" style="color:var(--color-secondary);"></i> <?php esc_html_e('Shop Flavours', 'ghostpro'); ?></a></li>
        <li><a href="<?php echo esc_url(home_url('/about-us/')); ?>" class="nav-link"><i class="fa-solid fa-circle-info" style="color:#34d399;"></i> <?php esc_html_e('About Us', 'ghostpro'); ?></a></li>
        <li><a href="<?php echo esc_url(home_url('/delivery-policy/')); ?>" class="nav-link"><i class="fa-solid fa-truck-fast" style="color:#fbbf24;"></i> <?php esc_html_e('Delivery Policy', 'ghostpro'); ?></a></li>
        <li><a href="<?php echo esc_url(home_url('/contact-us/')); ?>" class="nav-link"><i class="fa-solid fa-envelope" style="color:#f472b6;"></i> <?php esc_html_e('Contact Us', 'ghostpro'); ?></a></li>
    </ul>
    <?php
}

function ghostpro_default_mobile_menu() {
    ?>
    <ul class="mobile-nav-menu-list">
        <li><a href="<?php echo esc_url(home_url('/')); ?>"><i class="fa-solid fa-house"></i> <?php esc_html_e('Home', 'ghostpro'); ?></a></li>
        <li><a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/')); ?>"><i class="fa-solid fa-bag-shopping"></i> <?php esc_html_e('Shop All Flavours', 'ghostpro'); ?></a></li>
        <li><a href="<?php echo esc_url(function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/')); ?>"><i class="fa-solid fa-cart-shopping"></i> <?php esc_html_e('Shopping Cart', 'ghostpro'); ?></a></li>
        <li><a href="<?php echo esc_url(function_exists('wc_get_checkout_url') ? wc_get_checkout_url() : home_url('/checkout/')); ?>"><i class="fa-solid fa-credit-card"></i> <?php esc_html_e('Checkout', 'ghostpro'); ?></a></li>
        <li><a href="<?php echo esc_url(home_url('/about-us/')); ?>"><i class="fa-solid fa-circle-info"></i> <?php esc_html_e('About Ghost Pro', 'ghostpro'); ?></a></li>
        <li><a href="<?php echo esc_url(home_url('/delivery-policy/')); ?>"><i class="fa-solid fa-truck-fast"></i> <?php esc_html_e('Delivery Information', 'ghostpro'); ?></a></li>
        <li><a href="<?php echo esc_url(home_url('/contact-us/')); ?>"><i class="fa-solid fa-envelope"></i> <?php esc_html_e('Contact Us', 'ghostpro'); ?></a></li>
    </ul>
    <?php
}
