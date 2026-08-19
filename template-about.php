<?php
/**
 * Template Name: About Us Page
 *
 * @package GhostPro
 */

get_header();

$whatsapp = ghostpro_get_option('whatsapp_number', '971501234567');
?>

<main>
    <div class="page-hero">
        <div class="container">
            <div class="badge badge-neon" style="margin-bottom:0.5rem;"><i class="fa-solid fa-shield-halved"></i> <?php esc_html_e('Official UAE Distributor', 'ghostpro'); ?></div>
            <h1><?php the_title(); ?></h1>
            <div class="breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'ghostpro'); ?></a>
                <span>/</span>
                <span style="color:#ffffff;"><?php esc_html_e('About Us', 'ghostpro'); ?></span>
            </div>
        </div>
    </div>

    <section class="container" style="padding: 4rem 1.25rem 6rem; max-width:900px;">
        <div class="glass-card" style="padding: 2.5rem; margin-bottom: 2rem;">
            <h2 style="font-size:1.8rem; margin-bottom:1rem; color:#fff;">
                <i class="fa-solid fa-award text-pink"></i> <?php esc_html_e('Who We Are', 'ghostpro'); ?>
            </h2>
            <p style="color:var(--text-muted); line-height:1.7; margin-bottom:1.5rem;">
                <?php esc_html_e('Ghost Pro 3500 UAE is the dedicated distribution hub for genuine Vapes Bars Ghost Pro 3500 Puffs across Dubai, Abu Dhabi, Sharjah, Ajman, and all United Arab Emirates emirates.', 'ghostpro'); ?>
            </p>
            <p style="color:var(--text-muted); line-height:1.7;">
                <?php esc_html_e('We operate a direct fulfillment warehouse located in Dubai to provide authentic products backed by scratch-and-scan QR verification codes and lightning fast 2-hour express delivery.', 'ghostpro'); ?>
            </p>
        </div>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap:1.5rem;">
            <div class="glass-card" style="padding:1.5rem;">
                <div style="font-size:2rem; color:var(--color-primary); margin-bottom:0.5rem;"><i class="fa-solid fa-truck-fast"></i></div>
                <h3 style="font-size:1.1rem; color:#fff;"><?php esc_html_e('2-Hour Dubai Dispatch', 'ghostpro'); ?></h3>
                <p style="font-size:0.85rem; color:var(--text-muted);"><?php esc_html_e('Fastest door-to-door vape logistics in Dubai with real-time tracking.', 'ghostpro'); ?></p>
            </div>
            <div class="glass-card" style="padding:1.5rem;">
                <div style="font-size:2rem; color:var(--color-secondary); margin-bottom:0.5rem;"><i class="fa-solid fa-qrcode"></i></div>
                <h3 style="font-size:1.1rem; color:#fff;"><?php esc_html_e('100% Genuine Guaranteed', 'ghostpro'); ?></h3>
                <p style="font-size:0.85rem; color:var(--text-muted);"><?php esc_html_e('Every single unit features official holographic authenticity verification.', 'ghostpro'); ?></p>
            </div>
            <div class="glass-card" style="padding:1.5rem;">
                <div style="font-size:2rem; color:var(--color-accent); margin-bottom:0.5rem;"><i class="fa-solid fa-boxes-stacked"></i></div>
                <h3 style="font-size:1.1rem; color:#fff;"><?php esc_html_e('Wholesale Box of 10 Deals', 'ghostpro'); ?></h3>
                <p style="font-size:0.85rem; color:var(--text-muted);"><?php esc_html_e('Best pricing in the UAE for 10-piece master packs (350 AED).', 'ghostpro'); ?></p>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();
