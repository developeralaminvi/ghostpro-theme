<?php
/**
 * Ghost Pro 3500 UAE - WooCommerce Shop Archive & Catalog Template
 *
 * @package GhostPro
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$categories = get_terms(array(
    'taxonomy'   => 'product_cat',
    'hide_empty' => false,
));
?>

<main>
    <!-- Page Header Hero -->
    <div class="page-hero">
        <div class="container">
            <div class="badge badge-neon" style="margin-bottom:0.5rem;"><i class="fa-solid fa-sparkles"></i> <?php esc_html_e('Official UAE Flavour Vault', 'ghostpro'); ?></div>
            <h1><?php woocommerce_page_title(); ?></h1>
            <div class="breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'ghostpro'); ?></a>
                <span>/</span>
                <span style="color:#ffffff;"><?php esc_html_e('Shop', 'ghostpro'); ?></span>
            </div>
        </div>
    </div>

    <section class="container" style="padding: 2.5rem 1.25rem 6rem;">
        
        <!-- Mobile Smart Filter Toolbar -->
        <div class="mobile-filter-toolbar">
            <button class="btn-filter-trigger" id="openMobileFilterBtn">
                <i class="fa-solid fa-sliders text-cyan"></i>
                <span><?php esc_html_e('Filter & Search', 'ghostpro'); ?></span>
            </button>
            <div class="mobile-ordering-wrap">
                <?php woocommerce_catalog_ordering(); ?>
            </div>
        </div>

        <div class="shop-layout-grid">
            
            <!-- Left Column: Desktop Sticky Filter Sidebar -->
            <aside class="shop-sidebar-wrap desktop-filters-card">
                <div class="glass-card shop-filter-card">
                    
                    <div class="filter-header-row">
                        <h3><i class="fa-solid fa-filter text-cyan"></i> <?php esc_html_e('Filters', 'ghostpro'); ?></h3>
                        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn-reset-filters"><i class="fa-solid fa-rotate-left"></i> <?php esc_html_e('Reset All', 'ghostpro'); ?></a>
                    </div>

                    <!-- Search Filter Form -->
                    <div class="filter-group">
                        <label class="filter-label"><?php esc_html_e('Search Flavour', 'ghostpro'); ?></label>
                        <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                            <div class="filter-search-box">
                                <i class="fa-solid fa-magnifying-glass search-icon"></i>
                                <input type="hidden" name="post_type" value="product">
                                <input type="text" name="s" class="form-control" placeholder="<?php esc_attr_e('Search by name, fruit, icy...', 'ghostpro'); ?>" value="<?php echo get_search_query(); ?>">
                            </div>
                        </form>
                    </div>

                    <!-- Category Filter List -->
                    <div class="filter-group">
                        <label class="filter-label"><?php esc_html_e('Flavour Categories', 'ghostpro'); ?></label>
                        <div class="quick-filter-pills">
                            <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="quick-filter-btn <?php echo !is_product_category() ? 'active' : ''; ?>">
                                <i class="fa-solid fa-border-all"></i> <?php esc_html_e('All Flavours', 'ghostpro'); ?>
                            </a>
                            <?php
                            if (!empty($categories) && !is_wp_error($categories)) {
                                foreach ($categories as $cat) {
                                    if ($cat->slug === 'uncategorized') continue;
                                    $is_active = is_product_category($cat->slug) ? 'active' : '';
                                    echo '<a href="' . esc_url(get_term_link($cat)) . '" class="quick-filter-btn ' . esc_attr($is_active) . '">';
                                    echo '<i class="fa-solid fa-tag text-cyan"></i> ' . esc_html($cat->name) . ' (' . esc_html($cat->count) . ')';
                                    echo '</a>';
                                }
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Bulk Promo Highlight Box -->
                    <div class="sidebar-promo-box">
                        <span class="badge badge-emerald badge-sm"><i class="fa-solid fa-boxes-stacked"></i> <?php esc_html_e('UAE BEST DEAL', 'ghostpro'); ?></span>
                        <h4><?php esc_html_e('Box of 10 Deal', 'ghostpro'); ?></h4>
                        <p><?php esc_html_e('Get 10 units for just 350 AED (Save 50 AED). Free 2-Hour delivery over 700 AED.', 'ghostpro'); ?></p>
                        <a href="<?php echo esc_url(wc_get_page_permalink('shop') . '?pack=box'); ?>" class="btn btn-primary btn-sm btn-block"><?php esc_html_e('Order Box of 10', 'ghostpro'); ?></a>
                    </div>

                </div>
            </aside>

            <!-- Right Column: Products Display & Dynamic Grid -->
            <div class="shop-catalog-main">
                
                <div class="shop-results-bar">
                    <div class="shop-results-left">
                        <div class="shop-results-count-wrap">
                            <?php woocommerce_result_count(); ?>
                        </div>
                        <div class="shop-pack-selector-pills">
                            <span class="pack-pill-label"><i class="fa-solid fa-boxes-stacked text-cyan"></i> <?php esc_html_e('Select Bulk Mode:', 'ghostpro'); ?></span>
                            <div class="pack-pills-group">
                                <a href="<?php echo esc_url(wc_get_page_permalink('shop') . '?pack=box'); ?>" class="btn-pack-toggle <?php echo (isset($_GET['pack']) && $_GET['pack'] === 'box') ? 'active' : ''; ?>">
                                    <i class="fa-solid fa-box-open"></i> <?php esc_html_e('Box of 10 (350 AED)', 'ghostpro'); ?>
                                </a>
                                <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn-pack-toggle <?php echo (!isset($_GET['pack']) || $_GET['pack'] !== 'box') ? 'active' : ''; ?>">
                                    <i class="fa-solid fa-cube"></i> <?php esc_html_e('Single (40 AED)', 'ghostpro'); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="shop-results-right desktop-ordering-wrap">
                        <?php woocommerce_catalog_ordering(); ?>
                    </div>
                </div>

                <!-- WooCommerce Products Grid -->
                <?php if (woocommerce_product_loop()) : ?>
                    <div class="products-grid shop-products-grid">
                        <?php
                        while (have_posts()) : the_post();
                            wc_get_template_part('content', 'product');
                        endwhile;
                        ?>
                    </div>

                    <!-- Pagination -->
                    <div class="woocommerce-pagination-wrap" style="margin-top:3rem; text-align:center;">
                        <?php woocommerce_pagination(); ?>
                    </div>

                <?php else : ?>
                    <div class="glass-card shop-empty-state">
                        <div style="font-size:3rem; margin-bottom:1rem; color:var(--color-primary);"><i class="fa-solid fa-magnifying-glass"></i></div>
                        <h3><?php esc_html_e('No Flavours Match Your Search', 'ghostpro'); ?></h3>
                        <p><?php esc_html_e('Try resetting filters or searching with a different term.', 'ghostpro'); ?></p>
                        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn btn-secondary mt-3"><i class="fa-solid fa-rotate-left"></i> <?php esc_html_e('Reset All Filters', 'ghostpro'); ?></a>
                    </div>
                <?php endif; ?>

            </div>

        </div>

    </section>

    <!-- Off-Canvas Filter Drawer for Mobile -->
    <div class="filter-drawer-overlay" id="filterDrawerOverlay"></div>
    <div class="filter-drawer" id="filterDrawer">
        <div class="filter-drawer-header">
            <h3><i class="fa-solid fa-sliders text-cyan"></i> <?php esc_html_e('Filter & Search', 'ghostpro'); ?></h3>
            <button class="filter-drawer-close" id="closeFilterDrawer">&times;</button>
        </div>

        <div class="filter-drawer-body">
            <!-- Search Input -->
            <div class="filter-group">
                <label class="filter-label"><?php esc_html_e('Search Flavour Name', 'ghostpro'); ?></label>
                <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                    <div class="filter-search-box">
                        <i class="fa-solid fa-magnifying-glass search-icon"></i>
                        <input type="hidden" name="post_type" value="product">
                        <input type="text" name="s" class="form-control" placeholder="<?php esc_attr_e('Search Banana Ice, Grape...', 'ghostpro'); ?>" value="<?php echo get_search_query(); ?>">
                    </div>
                </form>
            </div>

            <!-- Categories -->
            <div class="filter-group">
                <label class="filter-label"><?php esc_html_e('Category', 'ghostpro'); ?></label>
                <div class="drawer-category-list">
                    <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="drawer-cat-btn <?php echo !is_product_category() ? 'active' : ''; ?>">
                        <i class="fa-solid fa-border-all"></i> <?php esc_html_e('All Categories', 'ghostpro'); ?>
                    </a>
                    <?php
                    if (!empty($categories) && !is_wp_error($categories)) {
                        foreach ($categories as $cat) {
                            if ($cat->slug === 'uncategorized') continue;
                            $is_active = is_product_category($cat->slug) ? 'active' : '';
                            echo '<a href="' . esc_url(get_term_link($cat)) . '" class="drawer-cat-btn ' . esc_attr($is_active) . '">';
                            echo '<i class="fa-solid fa-tag text-cyan"></i> ' . esc_html($cat->name) . ' (' . esc_html($cat->count) . ')';
                            echo '</a>';
                        }
                    }
                    ?>
                </div>
            </div>

            <!-- Bulk Promo Highlight Box -->
            <div class="sidebar-promo-box" style="margin-top:auto;">
                <span class="badge badge-emerald badge-sm"><i class="fa-solid fa-boxes-stacked"></i> <?php esc_html_e('UAE BEST DEAL', 'ghostpro'); ?></span>
                <h4><?php esc_html_e('Box of 10 Deal', 'ghostpro'); ?></h4>
                <p><?php esc_html_e('Get 10 units for just 350 AED (Save 50 AED).', 'ghostpro'); ?></p>
                <a href="<?php echo esc_url(wc_get_page_permalink('shop') . '?pack=box'); ?>" class="btn btn-primary btn-sm btn-block"><?php esc_html_e('Order Box of 10', 'ghostpro'); ?></a>
            </div>
        </div>

        <div class="filter-drawer-footer">
            <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn btn-secondary btn-block"><i class="fa-solid fa-rotate-left"></i> <?php esc_html_e('Reset', 'ghostpro'); ?></a>
            <button type="button" class="btn btn-primary btn-block" onclick="if(typeof window.closeFilterDrawer==='function'){window.closeFilterDrawer();}"><i class="fa-solid fa-check"></i> <?php esc_html_e('Apply', 'ghostpro'); ?></button>
        </div>
    </div>

</main>

<?php
get_footer();
