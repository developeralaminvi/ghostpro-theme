<?php
/**
 * Ghost Pro 3500 UAE - WooCommerce Product Card in Loop
 *
 * @package GhostPro
 */

if (!defined('ABSPATH')) {
    exit;
}

global $product;

if (empty($product) || !$product->is_visible()) {
    return;
}

$product_id   = $product->get_id();
$badge        = get_post_meta($product_id, '_ghostpro_badge', true) ?: 'AUTHENTIC';
$rating       = $product->get_average_rating() ?: '4.9';
$review_count = $product->get_review_count() ?: '128';
$single_price = $product->get_regular_price() ?: '40';
$box_price    = get_post_meta($product_id, '_ghostpro_box_price', true) ?: '350';
$categories   = wc_get_product_category_list($product_id);
?>

<div <?php wc_product_class('product-card', $product); ?>>
    <div class="product-thumb-wrap">
        <?php if (!empty($badge)) : ?>
            <span class="badge badge-neon product-badge-float"><?php echo esc_html($badge); ?></span>
        <?php endif; ?>

        <a href="<?php the_permalink(); ?>">
            <?php
            if (has_post_thumbnail()) {
                the_post_thumbnail('woocommerce_thumbnail');
            } else {
                echo '<img src="' . esc_url(GHOSTPRO_URI . '/assets/images/vape-device-3500.webp') . '" alt="' . esc_attr(get_the_title()) . '">';
            }
            ?>
        </a>

        <a href="<?php the_permalink(); ?>" class="product-quick-view-btn" title="<?php esc_attr_e('View Flavour Details', 'ghostpro'); ?>">
            <i class="fa-solid fa-eye"></i>
        </a>
    </div>

    <div class="product-info">
        <div class="product-category">
            <?php echo wp_strip_all_tags($categories ?: 'Ghost Pro 3500'); ?>
        </div>

        <h3 class="product-title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>

        <div class="product-ratings">
            <span class="stars" style="color:var(--color-warning);">
                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </span>
            <span style="color:#fff; font-weight:700;"><?php echo esc_html($rating); ?></span>
            <span class="review-count">(<?php echo esc_html($review_count); ?>)</span>
        </div>

        <div class="product-price-row">
            <div>
                <div class="product-price"><span class="currency">AED</span><?php echo esc_html($single_price); ?></div>
            </div>
        </div>

        <div class="product-actions" style="display:flex; align-items:center; gap:0.5rem; margin-top:0.75rem;">
            <form action="<?php echo esc_url($product->add_to_cart_url()); ?>" method="post" enctype="multipart/form-data" class="ghostpro-quick-add-form" style="display:flex; align-items:center; gap:0.4rem; width:100%;">
                <div class="qty-stepper" style="height:38px;">
                    <button type="button" class="qty-btn" onclick="let inp = this.parentElement.querySelector('input'); inp.value = Math.max(1, (parseInt(inp.value)||1) - 1);">-</button>
                    <input type="number" name="quantity" value="1" min="1" max="99" class="qty-input" style="width:34px; font-size:0.9rem;">
                    <button type="button" class="qty-btn" onclick="let inp = this.parentElement.querySelector('input'); inp.value = (parseInt(inp.value)||1) + 1;">+</button>
                </div>
                <input type="hidden" name="add-to-cart" value="<?php echo esc_attr($product_id); ?>">
                <button type="submit" class="btn btn-primary btn-sm" style="flex:1; height:38px; padding:0 0.75rem; white-space:nowrap;">
                    <i class="fa-solid fa-cart-plus"></i> <?php esc_html_e('Add to Cart', 'ghostpro'); ?>
                </button>
            </form>
        </div>
    </div>
</div>
