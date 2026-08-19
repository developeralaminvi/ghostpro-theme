<?php
/**
 * Template Name: Home Page
 *
 * @package GhostPro
 */

get_header();

$whatsapp      = ghostpro_get_option('whatsapp_number', '971501234567');
$shop_url      = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
$delivery_url  = home_url('/delivery-policy/');
$hero_img      = ghostpro_get_option('hero_image', GHOSTPRO_URI . '/assets/images/ghost-hero-DmIhn-Tl.webp');
$bundle_img    = ghostpro_get_option('bundle_image', GHOSTPRO_URI . '/assets/images/ghost-hero-DmIhn-Tl.webp');

if (empty($hero_img)) {
    $hero_img = GHOSTPRO_URI . '/assets/images/ghost-hero-DmIhn-Tl.webp';
}
if (empty($bundle_img)) {
    $bundle_img = GHOSTPRO_URI . '/assets/images/ghost-hero-DmIhn-Tl.webp';
}
?>

<main>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-bg-glow"></div>
        <div class="container hero-grid">
            <div class="hero-content">
                <div class="badge badge-neon">
                    <i class="fa-solid fa-bolt text-amber"></i> <?php esc_html_e('2-Hour Dubai Express Delivery Guaranteed', 'ghostpro'); ?>
                </div>
                <h1 class="hero-title">
                    GHOST PRO <span class="text-gradient">3500 PUFFS</span>
                </h1>
                <p class="hero-subtitle">
                    <?php esc_html_e('The most sought-after disposable vape in Dubai & UAE. Engineered with Smart Dual Mesh Coil, long-lasting 850mAh battery, and 32 authentic burst flavours.', 'ghostpro'); ?>
                </p>

                <!-- Key Specs Pills -->
                <div class="hero-specs-pills">
                    <div class="spec-pill"><span class="icon"><i class="fa-solid fa-wind"></i></span><span>3500 Puffs</span></div>
                    <div class="spec-pill"><span class="icon"><i class="fa-solid fa-battery-full"></i></span><span>850mAh Pure Cobalt</span></div>
                    <div class="spec-pill"><span class="icon"><i class="fa-solid fa-fire-flame-curved"></i></span><span>Smart Mesh 1.2Ω</span></div>
                    <div class="spec-pill"><span class="icon"><i class="fa-solid fa-shield-halved"></i></span><span>20mg Nic Salt</span></div>
                </div>

                <!-- Hero CTAs -->
                <div class="hero-actions">
                    <a href="<?php echo esc_url($shop_url); ?>" class="btn btn-primary btn-lg">
                        <i class="fa-solid fa-bag-shopping"></i> <?php esc_html_e('Shop All 32 Flavours', 'ghostpro'); ?>
                    </a>
                    <a href="<?php echo esc_url($shop_url . '?pack=box'); ?>" class="btn btn-secondary btn-lg">
                        <i class="fa-solid fa-boxes-stacked"></i> <?php esc_html_e('Box of 10 (350 AED)', 'ghostpro'); ?>
                    </a>
                </div>

                <!-- Trust Micro Banner -->
                <div class="hero-trust">
                    <div class="hero-trust-stars">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <div><strong>4.9/5 Rating</strong> <?php esc_html_e('from 3,400+ UAE Customers | 100% Genuine QR Verified', 'ghostpro'); ?></div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="device-glow-ring"></div>
                <img src="<?php echo esc_url($hero_img); ?>" alt="Ghost Pro 3500 Puffs UAE" class="hero-device-img">
                
                <div class="floating-feature-tag floating-tag-top">
                    <span style="font-size:1.1rem;"><i class="fa-solid fa-award text-pink"></i></span>
                    <div>
                        <div style="font-weight:700; font-size:0.8rem;"><?php esc_html_e('100% Authentic', 'ghostpro'); ?></div>
                        <div style="font-size:0.65rem; color:var(--text-dim);"><?php esc_html_e('Scratch & Scan QR Code', 'ghostpro'); ?></div>
                    </div>
                </div>

                <div class="floating-feature-tag floating-tag-bottom">
                    <span style="font-size:1.1rem;"><i class="fa-solid fa-truck-bolt text-cyan"></i></span>
                    <div>
                        <div style="font-weight:700; font-size:0.8rem;"><?php esc_html_e('2-Hour Delivery', 'ghostpro'); ?></div>
                        <div style="font-size:0.65rem; color:var(--text-dim);"><?php esc_html_e('Dubai & Sharjah Same Day', 'ghostpro'); ?></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Bar -->
    <div class="stats-section">
        <div class="container stats-grid">
            <div class="stat-card">
                <div class="stat-number text-gradient">32+</div>
                <div class="stat-label"><?php esc_html_e('Unique Flavours in Stock', 'ghostpro'); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-number text-cyan">2 HR</div>
                <div class="stat-label"><?php esc_html_e('Express Delivery Dubai', 'ghostpro'); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-number text-emerald">50k+</div>
                <div class="stat-label"><?php esc_html_e('Units Delivered UAE Wide', 'ghostpro'); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-number text-amber">100%</div>
                <div class="stat-label"><?php esc_html_e('Authentic QR Guaranteed', 'ghostpro'); ?></div>
            </div>
        </div>
    </div>

    <!-- Featured Flavour Grid Section -->
    <section class="container" style="padding: 4rem 1.25rem;">
        <div class="section-header">
            <div class="badge badge-cyan"><i class="fa-solid fa-fire text-amber"></i> <?php esc_html_e('UAE Best Sellers', 'ghostpro'); ?></div>
            <h2 class="section-title"><?php esc_html_e('Explore Ghost Pro 3500 Flavours', 'ghostpro'); ?></h2>
            <p class="section-desc"><?php esc_html_e('Browse from crisp fruit combinations to sub-zero menthol ice chills and sweet candy aromas.', 'ghostpro'); ?></p>
        </div>

        <div class="products-grid">
            <?php
            $args = array(
                'post_type'      => 'product',
                'posts_per_page' => 8,
                'status'         => 'publish',
            );
            $featured_query = new WP_Query($args);

            if ($featured_query->have_posts()) :
                while ($featured_query->have_posts()) : $featured_query->the_post();
                    global $product;
                    wc_get_template_part('content', 'product');
                endwhile;
                wp_reset_postdata();
            else :
                ?>
                <!-- Fallback if no WooCommerce products created yet -->
                <div class="glass-card" style="grid-column: 1 / -1; text-align: center; padding: 3rem;">
                    <h3><?php esc_html_e('Welcome to Ghost Pro 3500 UAE!', 'ghostpro'); ?></h3>
                    <p style="color:var(--text-muted); margin: 1rem 0;"><?php esc_html_e('Please add products in WooCommerce -> Products to display live catalogue items.', 'ghostpro'); ?></p>
                    <a href="<?php echo esc_url(admin_url('post-new.php?post_type=product')); ?>" class="btn btn-primary"><?php esc_html_e('Add First Product', 'ghostpro'); ?></a>
                </div>
                <?php
            endif;
            ?>
        </div>

        <div style="text-align:center; margin-top:3rem;">
            <a href="<?php echo esc_url($shop_url); ?>" class="btn btn-secondary btn-lg">
                <i class="fa-solid fa-cubes"></i> <?php esc_html_e('View All 32 Flavours &rarr;', 'ghostpro'); ?>
            </a>
        </div>
    </section>

    <!-- Box of 10 Bundle Banner -->
    <section class="container" style="padding: 2rem 1.25rem 4rem;">
        <div class="bundle-card">
            <div>
                <span class="badge badge-emerald"><i class="fa-solid fa-boxes-stacked"></i> <?php esc_html_e('UAE WHOLESALE & BULK DEALS', 'ghostpro'); ?></span>
                <h2 style="font-size:2.2rem; margin:0.75rem 0; color:#fff;"><?php esc_html_e('Ghost Pro 3500 Box of 10 Bundle', 'ghostpro'); ?></h2>
                <p style="color:var(--text-muted); line-height:1.6;">
                    <?php esc_html_e('Get a full master box of 10 units for just 350 AED (Only 35 AED per piece, saving 50 AED). Mix and match your favourite flavours or stock up for best value.', 'ghostpro'); ?>
                </p>
                <div class="bundle-perks-list">
                    <div class="bundle-perk-item"><i class="fa-solid fa-circle-check text-emerald"></i> <?php esc_html_e('Save 50 AED compared to single units', 'ghostpro'); ?></div>
                    <div class="bundle-perk-item"><i class="fa-solid fa-circle-check text-emerald"></i> <?php esc_html_e('Free 2-Hour Express Delivery on orders over 700 AED', 'ghostpro'); ?></div>
                    <div class="bundle-perk-item"><i class="fa-solid fa-circle-check text-emerald"></i> <?php esc_html_e('100% Genuine Hologram & QR Verified', 'ghostpro'); ?></div>
                </div>
                <div style="display:flex; gap:1rem; flex-wrap:wrap; margin-top:1.5rem;">
                    <a href="<?php echo esc_url($shop_url . '?pack=box'); ?>" class="btn btn-primary btn-lg"><?php esc_html_e('Order Box of 10 (350 AED)', 'ghostpro'); ?></a>
                    <a href="https://wa.me/<?php echo esc_attr($whatsapp); ?>?text=<?php echo rawurlencode('Hello Ghost Pro UAE, I would like to order a Box of 10 mix & match.'); ?>" target="_blank" class="btn btn-whatsapp btn-lg"><i class="fa-brands fa-whatsapp"></i> <?php esc_html_e('Order via WhatsApp', 'ghostpro'); ?></a>
                </div>
            </div>
            <div style="text-align:center;">
                <img src="<?php echo esc_url($bundle_img); ?>" alt="Ghost Pro Box of 10" style="max-height:280px; width:auto; filter:drop-shadow(0 20px 30px rgba(0,0,0,0.8));">
            </div>
        </div>
    </section>

</main>

<?php
get_footer();
