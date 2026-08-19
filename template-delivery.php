<?php
/**
 * Template Name: Delivery Policy Page
 *
 * @package GhostPro
 */

get_header();

$free_ship_min = ghostpro_get_option('free_shipping_min', '700');
?>

<main>
    <div class="page-hero">
        <div class="container">
            <div class="badge badge-neon" style="margin-bottom:0.5rem;"><i class="fa-solid fa-bolt text-amber"></i> <?php esc_html_e('2-Hour Dubai Express', 'ghostpro'); ?></div>
            <h1><?php the_title(); ?></h1>
            <div class="breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'ghostpro'); ?></a>
                <span>/</span>
                <span style="color:#ffffff;"><?php esc_html_e('Delivery Policy', 'ghostpro'); ?></span>
            </div>
        </div>
    </div>

    <section class="container" style="padding: 4rem 1.25rem 6rem; max-width:900px;">
        <div class="glass-card" style="padding: 2.5rem; margin-bottom: 2rem;">
            <h2 style="font-size:1.6rem; color:#fff; margin-bottom:1.5rem;"><i class="fa-solid fa-truck-bolt text-cyan"></i> <?php esc_html_e('Delivery Timelines & Coverage Zones', 'ghostpro'); ?></h2>
            
            <div style="display:flex; flex-direction:column; gap:1.5rem;">
                <div style="border-left:4px solid var(--color-primary); padding-left:1rem;">
                    <h3 style="font-size:1.15rem; color:#fff; margin-bottom:0.25rem;"><?php esc_html_e('1. Dubai Metro Express (Within 2 Hours)', 'ghostpro'); ?></h3>
                    <p style="color:var(--text-muted); font-size:0.9rem; line-height:1.6;"><?php esc_html_e('Available across Business Bay, Downtown Dubai, Dubai Marina, JBR, Palm Jumeirah, JLT, Al Barsha, Deira, Bur Dubai, and Mirdif. Orders placed 24/7 are dispatched immediately with dedicated motorcycle couriers.', 'ghostpro'); ?></p>
                </div>

                <div style="border-left:4px solid var(--color-secondary); padding-left:1rem;">
                    <h3 style="font-size:1.15rem; color:#fff; margin-bottom:0.25rem;"><?php esc_html_e('2. Abu Dhabi & Sharjah Same-Day (3 to 6 Hours)', 'ghostpro'); ?></h3>
                    <p style="color:var(--text-muted); font-size:0.9rem; line-height:1.6;"><?php esc_html_e('Same-day fulfillment for orders received prior to 6:00 PM. Direct doorstep delivery with phone confirmation before arrival.', 'ghostpro'); ?></p>
                </div>

                <div style="border-left:4px solid var(--color-accent); padding-left:1rem;">
                    <h3 style="font-size:1.15rem; color:#fff; margin-bottom:0.25rem;"><?php esc_html_e('3. Ajman, RAK, Fujairah & UAQ (Next Day Delivery)', 'ghostpro'); ?></h3>
                    <p style="color:var(--text-muted); font-size:0.9rem; line-height:1.6;"><?php esc_html_e('Standard 24-hour overnight express delivery across all Northern Emirates.', 'ghostpro'); ?></p>
                </div>
            </div>
        </div>

        <div class="glass-card" style="padding: 2.5rem;">
            <h2 style="font-size:1.6rem; color:#fff; margin-bottom:1.5rem;"><i class="fa-solid fa-hand-holding-dollar text-emerald"></i> <?php esc_html_e('Payment Methods & Shipping Rates', 'ghostpro'); ?></h2>
            <ul style="list-style:none; display:flex; flex-direction:column; gap:1rem; padding:0;">
                <li style="display:flex; align-items:center; gap:0.75rem; color:var(--text-muted);">
                    <i class="fa-solid fa-circle-check text-emerald" style="font-size:1.2rem;"></i>
                    <span><strong><?php esc_html_e('Cash on Delivery (COD):', 'ghostpro'); ?></strong> <?php esc_html_e('Pay in cash or credit card POS to rider upon receiving your package.', 'ghostpro'); ?></span>
                </li>
                <li style="display:flex; align-items:center; gap:0.75rem; color:var(--text-muted);">
                    <i class="fa-solid fa-circle-check text-emerald" style="font-size:1.2rem;"></i>
                    <span><strong><?php esc_html_e('Free Delivery Threshold:', 'ghostpro'); ?></strong> <?php printf(esc_html__('Orders over AED %s automatically qualify for 100%% FREE delivery.', 'ghostpro'), esc_html($free_ship_min)); ?></span>
                </li>
                <li style="display:flex; align-items:center; gap:0.75rem; color:var(--text-muted);">
                    <i class="fa-solid fa-circle-check text-emerald" style="font-size:1.2rem;"></i>
                    <span><strong><?php esc_html_e('Standard Shipping Charge:', 'ghostpro'); ?></strong> <?php esc_html_e('AED 30 flat rate across Dubai & UAE on orders below free shipping threshold.', 'ghostpro'); ?></span>
                </li>
            </ul>
        </div>
    </section>
</main>

<?php
get_footer();
