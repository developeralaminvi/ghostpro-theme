<?php
/**
 * Ghost Pro 3500 UAE - Footer Template
 *
 * @package GhostPro
 */

if (!defined('ABSPATH')) {
    exit;
}

$whatsapp       = ghostpro_get_option('whatsapp_number', '971501234567');
$hotline        = ghostpro_get_option('hotline_number', '+971 50 123 4567');
$location       = ghostpro_get_option('dispatch_location', 'Business Bay, Dubai, UAE');
$free_ship_min  = ghostpro_get_option('free_shipping_min', '700');
$cart_url       = function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/');
$checkout_url   = function_exists('wc_get_checkout_url') ? wc_get_checkout_url() : home_url('/checkout/');
$shop_url       = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
?>

<!-- Site Footer -->
<footer class="site-footer">
    <div class="container">
        <!-- 21+ Age Restriction Bar -->
        <div class="age-legal-warning">
            <i class="fa-solid fa-triangle-exclamation"></i> 
            <strong><?php esc_html_e('AGE RESTRICTION (21+):', 'ghostpro'); ?></strong> 
            <?php esc_html_e('Sale to minors under 21 years of age is strictly prohibited in UAE. Valid Emirates ID required upon delivery.', 'ghostpro'); ?>
        </div>

        <div class="footer-grid">
            <!-- Col 1: Brand -->
            <div class="footer-col">
                <?php if (has_custom_logo()) : ?>
                    <div class="footer-logo-wrap" style="margin-bottom:1rem;">
                        <?php the_custom_logo(); ?>
                    </div>
                <?php else : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo" style="margin-bottom:1rem;">
                        <img src="<?php echo esc_url(GHOSTPRO_URI . '/assets/images/ghost-logo-D4uds7tN.webp'); ?>" alt="<?php bloginfo('name'); ?>" width="40" height="40">
                        <div class="logo-text">GHOST PRO <span>3500 UAE</span></div>
                    </a>
                <?php endif; ?>
                <p style="font-size:0.9rem; line-height:1.6; margin-bottom:1.2rem;">
                    <?php esc_html_e("UAE's #1 verified distributor for original Vapes Bars Ghost Pro 3500 Puffs. 2-Hour Dubai delivery & cash on delivery.", 'ghostpro'); ?>
                </p>
            </div>

            <!-- Col 2: Categories -->
            <div class="footer-col">
                <h4><i class="fa-solid fa-compass"></i> <?php esc_html_e('Flavour Categories', 'ghostpro'); ?></h4>
                <ul class="footer-links">
                    <li><a href="<?php echo esc_url($shop_url . '?category=fruit'); ?>"><i class="fa-solid fa-angle-right"></i> <?php esc_html_e('Fruit Blends (12)', 'ghostpro'); ?></a></li>
                    <li><a href="<?php echo esc_url($shop_url . '?category=ice'); ?>"><i class="fa-solid fa-angle-right"></i> <?php esc_html_e('Icy Menthol (8)', 'ghostpro'); ?></a></li>
                    <li><a href="<?php echo esc_url($shop_url . '?category=candy'); ?>"><i class="fa-solid fa-angle-right"></i> <?php esc_html_e('Sweet & Candy (6)', 'ghostpro'); ?></a></li>
                    <li><a href="<?php echo esc_url($shop_url . '?category=drink'); ?>"><i class="fa-solid fa-angle-right"></i> <?php esc_html_e('Beverage & Sodas (6)', 'ghostpro'); ?></a></li>
                </ul>
            </div>

            <!-- Col 3: Customer Service -->
            <div class="footer-col">
                <h4><i class="fa-solid fa-circle-info"></i> <?php esc_html_e('Customer Service', 'ghostpro'); ?></h4>
                <ul class="footer-links">
                    <li><a href="<?php echo esc_url(home_url('/delivery-policy/')); ?>"><i class="fa-solid fa-angle-right"></i> <?php esc_html_e('2hr Dubai Delivery Info', 'ghostpro'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>"><i class="fa-solid fa-angle-right"></i> <?php esc_html_e('Privacy & Compliance', 'ghostpro'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/contact-us/')); ?>"><i class="fa-solid fa-angle-right"></i> <?php esc_html_e('Wholesale Orders', 'ghostpro'); ?></a></li>
                    <li><a href="<?php echo esc_url($cart_url); ?>"><i class="fa-solid fa-angle-right"></i> <?php esc_html_e('View Shopping Cart', 'ghostpro'); ?></a></li>
                </ul>
            </div>

            <!-- Col 4: Dynamic Contact Points -->
            <div class="footer-col">
                <h4><i class="fa-solid fa-headset"></i> <?php esc_html_e('Quick Contact', 'ghostpro'); ?></h4>
                <div class="footer-contact-item hotline">
                    <i class="fa-solid fa-phone"></i>
                    <div><strong><?php esc_html_e('Hotline:', 'ghostpro'); ?></strong> <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $hotline)); ?>" style="color:inherit;"><?php echo esc_html($hotline); ?></a></div>
                </div>
                <div class="footer-contact-item whatsapp">
                    <i class="fa-brands fa-whatsapp"></i>
                    <div><strong><?php esc_html_e('WhatsApp:', 'ghostpro'); ?></strong> <a href="https://wa.me/<?php echo esc_attr($whatsapp); ?>" target="_blank" style="color:inherit;"><?php esc_html_e('24/7 Live Support', 'ghostpro'); ?></a></div>
                </div>
                <div class="footer-contact-item location">
                    <i class="fa-solid fa-truck-fast"></i>
                    <div><strong><?php esc_html_e('Delivery:', 'ghostpro'); ?></strong> <?php esc_html_e('2h (Dubai) | 6h (UAE)', 'ghostpro'); ?></div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php esc_html_e('All rights reserved.', 'ghostpro'); ?></div>
            <div style="display:flex; gap:1.5rem;">
                <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>"><?php esc_html_e('Privacy Policy', 'ghostpro'); ?></a>
                <a href="<?php echo esc_url(home_url('/delivery-policy/')); ?>"><?php esc_html_e('Delivery Policy', 'ghostpro'); ?></a>
                <a href="<?php echo esc_url(home_url('/contact-us/')); ?>"><?php esc_html_e('Contact Support', 'ghostpro'); ?></a>
            </div>
        </div>
    </div>
</footer>

<!-- Age Verification Modal (UAE 21+ Compliance) -->
<div class="age-modal-overlay" id="ageModalOverlay">
    <div class="age-modal-card">
        <div class="age-badge-icon">21+</div>
        <h2 style="font-size:1.8rem; margin-bottom:0.75rem; color:#fff;"><?php esc_html_e('AGE VERIFICATION', 'ghostpro'); ?></h2>
        <p style="font-size:0.95rem; color:var(--text-muted); line-height:1.6; margin-bottom:1.5rem;">
            <?php esc_html_e('You must be at least 21 years of age to view and purchase nicotine vaping products in the UAE.', 'ghostpro'); ?>
        </p>
        <div class="age-modal-actions">
            <button class="btn btn-primary btn-block btn-lg" id="ageAcceptBtn"><?php esc_html_e('I AM 21 OR OLDER', 'ghostpro'); ?></button>
            <button class="btn btn-secondary btn-block btn-lg" id="ageDeclineBtn"><?php esc_html_e('EXIT', 'ghostpro'); ?></button>
        </div>
    </div>
</div>

<!-- Off-Canvas Mini Cart Drawer -->
<div class="cart-drawer-overlay" id="cartDrawerOverlay"></div>
<div class="cart-drawer" id="cartDrawer">
    <div class="cart-drawer-header">
        <h3 style="display:flex; align-items:center; gap:0.5rem;">
            <span><?php esc_html_e('Shopping Cart', 'ghostpro'); ?></span>
            <span class="badge badge-cyan cart-count-badge" style="font-size:0.75rem;">
                <?php echo (function_exists('WC') && WC()->cart) ? WC()->cart->get_cart_contents_count() : 0; ?>
            </span>
        </h3>
        <button class="cart-close-btn" id="closeCartDrawer">&times;</button>
    </div>

    <!-- Free Delivery Goal Bar -->
    <div class="shipping-goal-bar" id="drawerShippingGoalBar">
        <div class="shipping-goal-text" id="drawerShippingText">
            <i class="fa-solid fa-bolt text-amber"></i> <?php printf(esc_html__('Add AED %s to unlock FREE 2-Hour UAE Delivery!', 'ghostpro'), esc_html($free_ship_min)); ?>
        </div>
        <div class="progress-track"><div class="progress-fill" id="drawerShippingProgress"></div></div>
    </div>

    <div class="cart-drawer-items" id="cartDrawerItems">
        <?php
        if (function_exists('woocommerce_mini_cart')) {
            woocommerce_mini_cart();
        }
        ?>
    </div>
</div>

<!-- Floating Quick Contact Widget -->
<div class="floating-contact-widget">
    <div class="floating-quick-menu" id="floatingQuickMenu">
        <a href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=<?php echo rawurlencode('Hello Ghost Pro UAE, I need live support with an order.'); ?>" target="_blank" class="quick-menu-item whatsapp-item">
            <span style="font-size:1.2rem;"><i class="fa-brands fa-whatsapp text-emerald"></i></span>
            <div><div style="font-weight:700; color:#25d366;"><?php esc_html_e('WhatsApp Support', 'ghostpro'); ?></div><div style="font-size:0.7rem; color:var(--text-muted);"><?php esc_html_e('2-Min Response', 'ghostpro'); ?></div></div>
        </a>
        <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $hotline)); ?>" class="quick-menu-item">
            <span style="font-size:1.2rem;"><i class="fa-solid fa-phone text-cyan"></i></span>
            <div><div style="font-weight:700;"><?php esc_html_e('Call Dispatch', 'ghostpro'); ?></div><div style="font-size:0.7rem; color:var(--text-muted);"><?php echo esc_html($hotline); ?></div></div>
        </a>
    </div>
    <button class="floating-contact-btn" id="floatingContactTrigger" aria-label="<?php esc_attr_e('Quick Contact', 'ghostpro'); ?>">
        <i class="fa-solid fa-comment-dots" style="font-size:1.6rem;"></i>
    </button>
</div>

<?php wp_footer(); ?>
</body>
</html>
