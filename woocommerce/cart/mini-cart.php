<?php
/**
 * Ghost Pro 3500 UAE - Custom Mini-cart Template
 * Overrides WooCommerce default mini-cart for sleek Cyberpunk / Neon drawer styling
 *
 * @package GhostPro
 */

defined('ABSPATH') || exit;

do_action('woocommerce_before_mini_cart'); ?>

<div class="widget_shopping_cart_content">
<?php if (!WC()->cart->is_empty()) : ?>

    <ul class="woocommerce-mini-cart cart_list product_list_widget ghostpro-mini-cart-list">
        <?php
        do_action('woocommerce_before_mini_cart_contents');

        foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
            $_product   = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
            $product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);

            if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_widget_cart_item_visible', true, $cart_item, $cart_item_key)) {
                $product_name      = apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key);
                $thumbnail         = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image(array(65, 65)), $cart_item, $cart_item_key);
                $product_price     = apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($_product), $cart_item, $cart_item_key);
                $product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($cart_item) : '', $cart_item, $cart_item_key);
                $pack_label        = (isset($cart_item['pack_size']) && $cart_item['pack_size'] === 'box') ? __('Box of 10 Units (350 AED)', 'ghostpro') : __('Single Unit (40 AED)', 'ghostpro');
                ?>
                <li class="woocommerce-mini-cart-item <?php echo esc_attr(apply_filters('woocommerce_mini_cart_item_class', 'mini_cart_item ghostpro-cart-item-row', $cart_item, $cart_item_key)); ?>">
                    
                    <div class="cart-item-img">
                        <?php if (empty($product_permalink)) : ?>
                            <?php echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        <?php else : ?>
                            <a href="<?php echo esc_url($product_permalink); ?>">
                                <?php echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            </a>
                        <?php endif; ?>
                    </div>

                    <div class="cart-item-details">
                        <div class="cart-item-title">
                            <?php if (empty($product_permalink)) : ?>
                                <?php echo wp_kses_post($product_name); ?>
                            <?php else : ?>
                                <a href="<?php echo esc_url($product_permalink); ?>" style="color:#ffffff; font-weight:700; text-decoration:none;">
                                    <?php echo wp_kses_post($product_name); ?>
                                </a>
                            <?php endif; ?>
                        </div>

                        <div class="cart-item-price-qty">
                            <span class="cart-item-qty-text"><?php echo sprintf('%s &times; %s', $cart_item['quantity'], $product_price); ?></span>
                            
                            <?php
                            echo apply_filters(
                                'woocommerce_cart_item_remove_link',
                                sprintf(
                                    '<a href="%s" class="remove remove_from_cart_button cart-item-remove" aria-label="%s" data-product_id="%s" data-cart_item_key="%s" data-product_sku="%s" title="%s"><i class="fa-solid fa-trash-can"></i></a>',
                                    esc_url(wc_get_cart_remove_url($cart_item_key)),
                                    esc_attr__('Remove this item', 'ghostpro'),
                                    esc_attr($product_id),
                                    esc_attr($cart_item_key),
                                    esc_attr($_product->get_sku()),
                                    esc_attr__('Remove this item', 'ghostpro')
                                ),
                                $cart_item_key
                            );
                            ?>
                        </div>
                    </div>

                </li>
                <?php
            }
        }

        do_action('woocommerce_mini_cart_contents');
        ?>
    </ul>

    <div class="woocommerce-mini-cart__total total cart-subtotal-row">
        <span class="subtotal-label"><?php esc_html_e('Subtotal:', 'ghostpro'); ?></span>
        <span class="subtotal-amount text-gradient"><?php echo WC()->cart->get_cart_subtotal(); ?></span>
    </div>

    <?php do_action('woocommerce_widget_shopping_cart_before_buttons'); ?>

    <div class="woocommerce-mini-cart__buttons buttons cart-drawer-action-buttons">
        <a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="btn btn-secondary btn-block">
            <i class="fa-solid fa-cart-shopping"></i> <?php esc_html_e('View Full Cart', 'ghostpro'); ?>
        </a>
        <a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="btn btn-primary btn-block">
            <i class="fa-solid fa-bolt"></i> <?php esc_html_e('Express Checkout &rarr;', 'ghostpro'); ?>
        </a>
    </div>

    <?php do_action('woocommerce_widget_shopping_cart_after_buttons'); ?>

<?php else : ?>

    <div class="cart-empty-state">
        <div class="cart-empty-icon"><i class="fa-solid fa-bag-shopping"></i></div>
        <h4 style="font-size:1.2rem; color:#ffffff; margin:0;"><?php esc_html_e('Your Cart is Empty', 'ghostpro'); ?></h4>
        <p style="color:var(--text-muted); font-size:0.85rem; margin:0;"><?php esc_html_e('Explore our 32 authentic flavours and box of 10 wholesale deals.', 'ghostpro'); ?></p>
        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn btn-primary btn-sm" onclick="if(typeof window.closeCartDrawer==='function'){window.closeCartDrawer();}">
            <i class="fa-solid fa-fire"></i> <?php esc_html_e('Start Shopping', 'ghostpro'); ?>
        </a>
    </div>

<?php endif; ?>
</div>

<?php do_action('woocommerce_after_mini_cart'); ?>
