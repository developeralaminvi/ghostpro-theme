<?php
/**
 * Ghost Pro 3500 UAE - WooCommerce Single Product Detail Page
 *
 * @package GhostPro
 */

if (!defined('ABSPATH')) {
    exit;
}

global $product;

$product_id   = $product->get_id();
$title        = get_the_title();
$badge        = get_post_meta($product_id, '_ghostpro_badge', true) ?: 'BEST SELLER';
$cooling      = intval(get_post_meta($product_id, '_ghostpro_cooling', true) ?: 4);
$sweetness    = intval(get_post_meta($product_id, '_ghostpro_sweetness', true) ?: 4);
$richness     = intval(get_post_meta($product_id, '_ghostpro_richness', true) ?: 4);
$flavor_notes = get_post_meta($product_id, '_ghostpro_flavor_notes', true);
$single_price = $product->get_regular_price() ?: '40';
$box_price    = get_post_meta($product_id, '_ghostpro_box_price', true) ?: '350';
$rating       = $product->get_average_rating() ?: '4.9';
$review_count = $product->get_review_count() ?: '128';
$whatsapp     = ghostpro_get_option('whatsapp_number', '971501234567');
?>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class('single-product-wrapper', $product); ?>>

    <!-- Main Single Product Section -->
    <section class="container single-product-section" style="padding-top: 2rem;">
        <div class="single-product-grid">

            <!-- Left: Interactive Gallery -->
            <div class="product-gallery-wrap">
                <div class="product-main-view">
                    <?php
                    if (has_post_thumbnail()) {
                        the_post_thumbnail('large', array('id' => 'productMainImg', 'alt' => esc_attr($title)));
                    } else {
                        echo '<img src="' . esc_url(GHOSTPRO_URI . '/assets/images/vape-device-3500.webp') . '" id="productMainImg" alt="' . esc_attr($title) . '">';
                    }
                    ?>
                </div>

                <div class="product-gallery-badges">
                    <span class="badge badge-emerald"><i class="fa-solid fa-circle-check"></i> <?php esc_html_e('100% Genuine QR Code', 'ghostpro'); ?></span>
                    <span class="badge badge-neon"><i class="fa-solid fa-bolt text-amber"></i> <?php esc_html_e('Dubai 2-Hour Delivery', 'ghostpro'); ?></span>
                </div>
            </div>

            <!-- Right: Product Purchase Form & Flavour Meters -->
            <div class="product-info-col">
                
                <!-- In-Column Beautiful Breadcrumb Bar -->
                <div class="product-breadcrumb-wrap" style="margin-bottom: 0.75rem;">
                    <div class="breadcrumb" style="padding: 0; margin: 0; background: transparent; font-size: 0.85rem; display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                        <a href="<?php echo esc_url(home_url('/')); ?>" style="color: var(--text-muted); text-decoration: none; transition: var(--transition-fast);"><i class="fa-solid fa-house" style="font-size: 0.75rem;"></i> <?php esc_html_e('Home', 'ghostpro'); ?></a>
                        <span style="color: var(--text-dim);">/</span>
                        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" style="color: var(--text-muted); text-decoration: none; transition: var(--transition-fast);"><?php esc_html_e('Shop Flavours', 'ghostpro'); ?></a>
                        <span style="color: var(--text-dim);">/</span>
                        <span class="text-cyan" style="font-weight: 600;"><?php echo esc_html($title); ?></span>
                    </div>
                </div>

                <div class="product-category">
                    <i class="fa-solid fa-tag text-cyan"></i> <?php echo wp_strip_all_tags(wc_get_product_category_list($product_id) ?: 'Ghost Pro 3500'); ?>
                </div>

                <h1 class="single-product-title"><?php echo esc_html($title); ?></h1>

                <div class="product-rating-row">
                    <span class="stars" style="color:var(--color-warning);">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </span>
                    <strong class="product-rating-score"><?php echo esc_html($rating); ?></strong>
                    <span class="product-reviews-count">(<?php echo esc_html($review_count); ?> <?php esc_html_e('UAE Reviews', 'ghostpro'); ?>)</span>
                    <span class="badge badge-emerald stock-badge"><i class="fa-solid fa-warehouse"></i> <?php esc_html_e('In Stock Dubai Hub', 'ghostpro'); ?></span>
                </div>

                <!-- Price Box -->
                <div class="product-pricing-box glass-card">
                    <div class="product-pricing-row">
                        <div class="product-price">
                            <span class="currency">AED</span><span id="productPriceDisplay"><?php echo esc_html($single_price); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Flavour Profile & Notes -->
                <div class="flavor-notes-card glass-card">
                    <div class="flavor-notes-heading"><i class="fa-solid fa-chart-simple text-pink"></i> <?php esc_html_e('FLAVOUR CHARACTERISTICS & INTENSITY', 'ghostpro'); ?></div>
                    
                    <?php if (!empty($flavor_notes)) : ?>
                        <div class="flavor-notes-tags">
                            <?php
                            $notes = explode(',', $flavor_notes);
                            foreach ($notes as $note) {
                                echo '<span class="badge badge-neon badge-sm">' . esc_html(trim($note)) . '</span>';
                            }
                            ?>
                        </div>
                    <?php endif; ?>

                    <div class="flavor-meters-grid">
                        <div>
                            <span><?php esc_html_e('Cooling/Ice:', 'ghostpro'); ?></span>
                            <strong><?php echo esc_html($cooling); ?>/5 <i class="fa-solid fa-snowflake text-cyan"></i></strong>
                        </div>
                        <div>
                            <span><?php esc_html_e('Sweetness:', 'ghostpro'); ?></span>
                            <strong><?php echo esc_html($sweetness); ?>/5 <i class="fa-solid fa-candy-cane text-pink"></i></strong>
                        </div>
                        <div>
                            <span><?php esc_html_e('Richness:', 'ghostpro'); ?></span>
                            <strong><?php echo esc_html($richness); ?>/5 <i class="fa-solid fa-fire text-amber"></i></strong>
                        </div>
                    </div>
                </div>

                <!-- Standard Purchase Form -->
                <form class="cart ghostpro-single-cart-form" action="<?php echo esc_url(apply_filters('woocommerce_add_to_cart_form_action', $product->get_permalink())); ?>" method="post" enctype='multipart/form-data'>
                    
                    <!-- Quantity & Add to Cart CTA -->
                    <div class="product-purchase-row">
                        <div class="qty-stepper product-page-qty">
                            <button type="button" class="qty-btn" onclick="adjustSingleQty(-1)">-</button>
                            <input type="number" id="productQuantityInput" name="quantity" value="1" min="1" max="99" class="qty-input">
                            <button type="button" class="qty-btn" onclick="adjustSingleQty(1)">+</button>
                        </div>

                        <button type="submit" name="add-to-cart" value="<?php echo esc_attr($product_id); ?>" class="btn btn-primary btn-lg add-to-cart-cta">
                            <i class="fa-solid fa-cart-plus"></i> <span id="addToCartBtnText"><?php esc_html_e('ADD TO CART', 'ghostpro'); ?></span>
                        </button>
                    </div>
                </form>

                <!-- WhatsApp Quick Order -->
                <div class="whatsapp-order-wrap">
                    <a href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=<?php echo rawurlencode('Hello Ghost Pro UAE, I want to order ' . $title . ' via WhatsApp.'); ?>" target="_blank" class="btn btn-whatsapp btn-block btn-lg">
                        <i class="fa-brands fa-whatsapp"></i> <?php esc_html_e('Quick Order on WhatsApp', 'ghostpro'); ?>
                    </a>
                </div>

                <!-- Trust Badges Grid -->
                <div class="product-trust-grid">
                    <div class="product-trust-item"><i class="fa-solid fa-bolt trust-icon text-amber"></i><div><strong><?php esc_html_e('2-Hour Dubai Express', 'ghostpro'); ?></strong><div style="font-size:0.75rem; color:var(--text-dim);"><?php esc_html_e('Order now for delivery within 2 hours', 'ghostpro'); ?></div></div></div>
                    <div class="product-trust-item"><i class="fa-solid fa-hand-holding-dollar trust-icon text-emerald"></i><div><strong><?php esc_html_e('Cash on Delivery', 'ghostpro'); ?></strong><div style="font-size:0.75rem; color:var(--text-dim);"><?php esc_html_e('Pay when you receive your order', 'ghostpro'); ?></div></div></div>
                    <div class="product-trust-item"><i class="fa-solid fa-shield-check trust-icon text-cyan"></i><div><strong><?php esc_html_e('100% Genuine Authenticity', 'ghostpro'); ?></strong><div style="font-size:0.75rem; color:var(--text-dim);"><?php esc_html_e('Official holographic seal on every box', 'ghostpro'); ?></div></div></div>
                </div>

            </div>

        </div>

        <!-- Single Product Details Tabs (Description, Specs, Delivery, Reviews) -->
        <div class="product-tabs-section">
            <div class="product-tabs-header">
                <button class="product-tab-btn active" onclick="switchProductTab('description', event)"><i class="fa-solid fa-file-lines text-pink"></i> <?php esc_html_e('Product Overview & Details', 'ghostpro'); ?></button>
                <button class="product-tab-btn" onclick="switchProductTab('specs', event)"><i class="fa-solid fa-sliders text-cyan"></i> <?php esc_html_e('Technical Specifications', 'ghostpro'); ?></button>
                <button class="product-tab-btn" onclick="switchProductTab('delivery', event)"><i class="fa-solid fa-truck-fast text-amber"></i> <?php esc_html_e('2-Hour Delivery & COD', 'ghostpro'); ?></button>
                <button class="product-tab-btn" onclick="switchProductTab('reviews', event)"><i class="fa-solid fa-star text-emerald"></i> <?php esc_html_e('Customer Reviews', 'ghostpro'); ?> (<?php echo esc_html($review_count); ?>)</button>
            </div>

            <!-- Tab 1: Description -->
            <div class="product-tab-pane active" id="tab-description">
                <div class="glass-card product-desc-content-card">
                    <div class="product-rich-description">
                        <?php
                        $content = get_the_content();
                        if (!empty($content)) {
                            the_content();
                        } else {
                            ?>
                            <h3><?php printf(esc_html__('Experience %s with Ghost Pro 3500 UAE', 'ghostpro'), esc_html($title)); ?></h3>
                            <p><?php esc_html_e('Engineered for authentic taste lovers across Dubai and the UAE, the Vapes Bars Ghost Pro 3500 Disposable Pod features cutting-edge mesh heating technology and an ultra-pure cobalt battery for smooth, consistent clouds from the first puff to the last.', 'ghostpro'); ?></p>
                            
                            <h4><?php esc_html_e('Key Flavour & Performance Highlights:', 'ghostpro'); ?></h4>
                            <ul>
                                <li><strong><?php esc_html_e('Smart Dual Mesh Coil:', 'ghostpro'); ?></strong> <?php esc_html_e('Prevents burnt taste and delivers ultra-intense, silky vapor with instant draw activation.', 'ghostpro'); ?></li>
                                <li><strong><?php esc_html_e('High-Capacity E-Liquid Chamber:', 'ghostpro'); ?></strong> <?php esc_html_e('Pre-filled with premium 20mg/ml (2%) nicotine salt e-juice for maximum satisfaction.', 'ghostpro'); ?></li>
                                <li><strong><?php esc_html_e('Long-Lasting 850mAh Cobalt Battery:', 'ghostpro'); ?></strong> <?php esc_html_e('Zero drop in flavor power throughout its 3500 puffs lifespan.', 'ghostpro'); ?></li>
                                <li><strong><?php esc_html_e('Anti-Leak & Compact Cyberpunk Chassis:', 'ghostpro'); ?></strong> <?php esc_html_e('Crystal clear casing with ergonomic mouthpiece designed for everyday pocket carry.', 'ghostpro'); ?></li>
                            </ul>

                            <h4><?php esc_html_e('100% Genuine Authenticity Guaranteed', 'ghostpro'); ?></h4>
                            <p><?php esc_html_e('Every single unit dispatched from our Dubai logistics hub includes a scannable holographic security QR code on the back of the packaging to verify factory-sealed authenticity.', 'ghostpro'); ?></p>
                            <?php
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Tab 2: Specs -->
            <div class="product-tab-pane" id="tab-specs">
                <div class="glass-card product-spec-card">
                    <h3 class="tab-pane-title"><?php esc_html_e('Device Hardware Specifications', 'ghostpro'); ?></h3>
                    <table class="specs-table">
                        <tr><td class="spec-label"><?php esc_html_e('Puff Count:', 'ghostpro'); ?></td><td class="spec-val-bold">3500 Puffs Approx</td></tr>
                        <tr><td class="spec-label"><?php esc_html_e('Battery Capacity:', 'ghostpro'); ?></td><td class="spec-val">850mAh Built-In Pure Cobalt Battery</td></tr>
                        <tr><td class="spec-label"><?php esc_html_e('Coil Technology:', 'ghostpro'); ?></td><td class="spec-val">1.2Ω Smart Dual Mesh Coil</td></tr>
                        <tr><td class="spec-label"><?php esc_html_e('Nicotine Strength:', 'ghostpro'); ?></td><td class="spec-val">20mg/ml (2%) Nicotine Salt</td></tr>
                        <tr><td class="spec-label"><?php esc_html_e('Activation:', 'ghostpro'); ?></td><td class="spec-val">Draw-Activated Instant Firing</td></tr>
                    </table>
                </div>
            </div>

            <!-- Tab 3: Delivery -->
            <div class="product-tab-pane" id="tab-delivery">
                <div class="glass-card product-delivery-card">
                    <h3 class="tab-pane-title"><i class="fa-solid fa-truck-bolt text-cyan"></i> <?php esc_html_e('UAE Fast Shipping & Delivery Protocol', 'ghostpro'); ?></h3>
                    <div class="delivery-regions-grid">
                        <div class="delivery-region-box">
                            <h4><i class="fa-solid fa-bolt text-amber"></i> <?php esc_html_e('Dubai Express (2 Hours)', 'ghostpro'); ?></h4>
                            <p><?php esc_html_e('Direct dispatch from Business Bay hub to Marina, Downtown, JBR, Deira, and all Dubai zones within 120 minutes.', 'ghostpro'); ?></p>
                        </div>
                        <div class="delivery-region-box">
                            <h4><i class="fa-solid fa-truck text-emerald"></i> <?php esc_html_e('Abu Dhabi & Sharjah (Same-Day)', 'ghostpro'); ?></h4>
                            <p><?php esc_html_e('Same-day delivery for orders placed before 4:00 PM. Cash on Delivery accepted.', 'ghostpro'); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab 4: Reviews -->
            <div class="product-tab-pane" id="tab-reviews">
                <div class="glass-card product-reviews-pane-card">
                    <div class="reviews-header-summary">
                        <div>
                            <h3 class="tab-pane-title" style="margin-bottom:0.25rem;"><i class="fa-solid fa-star text-amber"></i> <?php esc_html_e('Verified UAE Reviews', 'ghostpro'); ?></h3>
                            <p style="color:var(--text-muted); font-size:0.88rem; margin:0;"><?php esc_html_e('Customer experiences and ratings for this authentic flavour.', 'ghostpro'); ?></p>
                        </div>
                        <div class="reviews-score-badge">
                            <div class="score-num"><?php echo esc_html($rating); ?></div>
                            <div class="score-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                            <div class="score-count"><?php echo esc_html($review_count); ?> <?php esc_html_e('Ratings', 'ghostpro'); ?></div>
                        </div>
                    </div>

                    <div class="product-comments-wrapper">
                        <?php
                        if (comments_open() || get_comments_number()) {
                            comments_template();
                        } else {
                            ?>
                            <div class="sample-review-card">
                                <div class="review-meta">
                                    <span class="reviewer-name">Tariq M. (Dubai Marina)</span>
                                    <span class="badge badge-emerald badge-sm"><i class="fa-solid fa-circle-check"></i> <?php esc_html_e('Verified Buyer', 'ghostpro'); ?></span>
                                    <span class="review-date"><?php esc_html_e('2 days ago', 'ghostpro'); ?></span>
                                </div>
                                <div class="review-rating-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                                <p class="review-text"><?php esc_html_e('Fastest delivery in Dubai! Received in 90 mins at JBR. Flavor is 100% original with strong icy throat hit. Will definitely order again.', 'ghostpro'); ?></p>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <!-- Mobile Bottom Sticky Cart Bar -->
    <div class="mobile-sticky-cart-bar">
        <div class="sticky-cart-info">
            <div class="sticky-cart-price"><span id="stickyPriceText">AED <?php echo esc_html($box_price); ?></span></div>
            <div class="sticky-cart-title"><?php echo esc_html($title); ?></div>
        </div>
        <div class="sticky-cart-actions">
            <a href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=<?php echo rawurlencode('Hello Ghost Pro UAE, I want to order ' . $title . ' via WhatsApp.'); ?>" target="_blank" class="btn btn-whatsapp sticky-whatsapp-btn" aria-label="WhatsApp">
                <i class="fa-brands fa-whatsapp"></i>
            </a>
            <button type="button" onclick="document.querySelector('.ghostpro-single-cart-form button[type=submit]').click()" class="btn btn-primary sticky-add-btn">
                <i class="fa-solid fa-cart-plus"></i> <span><?php esc_html_e('Add to Cart', 'ghostpro'); ?></span>
            </button>
        </div>
    </div>

</div>

<script>
function adjustSingleQty(delta) {
    const input = document.getElementById('productQuantityInput');
    if (!input) return;
    let val = parseInt(input.value) || 1;
    val = Math.max(1, Math.min(99, val + delta));
    input.value = val;
}

function switchProductTab(tabId, evt) {
    document.querySelectorAll('.product-tab-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.product-tab-pane').forEach(pane => pane.classList.remove('active'));
    
    if (evt && evt.currentTarget) evt.currentTarget.classList.add('active');
    const targetPane = document.getElementById('tab-' + tabId);
    if (targetPane) targetPane.classList.add('active');
}
</script>
