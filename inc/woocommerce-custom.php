<?php
/**
 * Ghost Pro 3500 UAE - Custom WooCommerce Integration Engine
 * Adds custom product meta (Cooling, Sweetness, Richness, Flavour Notes, Badges, Pack Discounts)
 *
 * @package GhostPro
 */

if (!defined('ABSPATH')) {
    exit;
}



/**
 * 4. Free 2-Hour Delivery Threshold Engine & AJAX Mini-Cart Fragment Updating
 */
function ghostpro_apply_dynamic_free_shipping($rates, $package) {
    $options = get_option('ghostpro_options');
    $min_amount = !empty($options['free_shipping_min']) ? floatval($options['free_shipping_min']) : 700;
    $cart_total = WC()->cart ? WC()->cart->get_displayed_subtotal() : 0;

    if ($cart_total >= $min_amount) {
        // If free shipping method exists, give it or make all flat rates 0
        $has_free = false;
        foreach ($rates as $rate_id => $rate) {
            if ($rate->method_id === 'free_shipping') {
                $has_free = true;
                break;
            }
        }

        if (!$has_free) {
            // Set first rate to 0 AED and label Free 2-Hour Express Delivery
            foreach ($rates as $rate_id => $rate) {
                $rates[$rate_id]->cost = 0;
                $rates[$rate_id]->label = __('FREE 2-Hour UAE Express Delivery (Unlocked)', 'ghostpro');
                break;
            }
        }
    }
    return $rates;
}
add_filter('woocommerce_package_rates', 'ghostpro_apply_dynamic_free_shipping', 100, 2);

function ghostpro_cart_fragments($fragments) {
    $options = get_option('ghostpro_options');
    $min_amount = !empty($options['free_shipping_min']) ? floatval($options['free_shipping_min']) : 700;
    $subtotal = (function_exists('WC') && WC()->cart) ? WC()->cart->get_displayed_subtotal() : 0;
    $cart_count = (function_exists('WC') && WC()->cart) ? WC()->cart->get_cart_contents_count() : 0;
    
    $remaining = max(0, $min_amount - $subtotal);
    $percent = ($min_amount > 0) ? min(100, round(($subtotal / $min_amount) * 100)) : 100;

    // 1. Cart Count Badge
    ob_start();
    ?>
    <span class="cart-count cart-count-badge"><?php echo esc_html($cart_count); ?></span>
    <?php
    $fragments['span.cart-count-badge'] = ob_get_clean();

    // 2. Shipping Goal Bar
    ob_start();
    ?>
    <div class="shipping-goal-bar" id="drawerShippingGoalBar">
        <div class="shipping-goal-text" id="drawerShippingText">
            <?php if ($remaining > 0) : ?>
                <i class="fa-solid fa-bolt text-amber"></i> <?php printf(esc_html__('Add AED %s to unlock FREE 2-Hour UAE Delivery!', 'ghostpro'), esc_html(number_format($remaining, 0))); ?>
            <?php else : ?>
                <i class="fa-solid fa-circle-check text-emerald"></i> <span style="color:#10b981; font-weight:700;"><?php esc_html_e('🎉 CONGRATS! You unlocked FREE 2-Hour UAE Express Delivery!', 'ghostpro'); ?></span>
            <?php endif; ?>
        </div>
        <div class="progress-track"><div class="progress-fill" id="drawerShippingProgress" style="width: <?php echo esc_attr($percent); ?>%;"></div></div>
    </div>
    <?php
    $fragments['div#drawerShippingGoalBar'] = ob_get_clean();

    // 3. Mini Cart Items
    ob_start();
    ?>
    <div class="cart-drawer-items" id="cartDrawerItems">
        <?php
        if (function_exists('woocommerce_mini_cart')) {
            woocommerce_mini_cart();
        }
        ?>
    </div>
    <?php
    $fragments['div#cartDrawerItems'] = ob_get_clean();

    return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments', 'ghostpro_cart_fragments');
