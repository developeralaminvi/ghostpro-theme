<?php
/**
 * Template Name: Privacy & Compliance Policy
 *
 * @package GhostPro
 */

get_header();
?>

<main>
    <div class="page-hero">
        <div class="container">
            <div class="badge badge-neon" style="margin-bottom:0.5rem;"><i class="fa-solid fa-scale-balanced"></i> <?php esc_html_e('UAE Regulatory Standards', 'ghostpro'); ?></div>
            <h1><?php the_title(); ?></h1>
            <div class="breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'ghostpro'); ?></a>
                <span>/</span>
                <span style="color:#ffffff;"><?php esc_html_e('Privacy & Compliance', 'ghostpro'); ?></span>
            </div>
        </div>
    </div>

    <section class="container" style="padding: 4rem 1.25rem 6rem; max-width:900px;">
        <div class="glass-card" style="padding: 2.5rem; line-height:1.7; color:var(--text-muted);">
            <h2 style="font-size:1.6rem; color:#fff; margin-bottom:1rem;"><?php esc_html_e('1. UAE Age Restriction & Identity Verification', 'ghostpro'); ?></h2>
            <p style="margin-bottom:1.5rem;"><?php esc_html_e('In strict accordance with UAE Federal Laws regarding electronic nicotine delivery systems, our products are strictly intended for adults aged 21 years or older. All recipients must present a valid Emirates ID or Passport upon physical delivery.', 'ghostpro'); ?></p>

            <h2 style="font-size:1.6rem; color:#fff; margin-bottom:1rem;"><?php esc_html_e('2. Personal Data Protection', 'ghostpro'); ?></h2>
            <p style="margin-bottom:1.5rem;"><?php esc_html_e('Your personal details (name, delivery address, phone number) are encrypted and utilized solely for logistical fulfillment of your order. We never sell, rent, or lease your private data to third-party marketing entities.', 'ghostpro'); ?></p>

            <h2 style="font-size:1.6rem; color:#fff; margin-bottom:1rem;"><?php esc_html_e('3. Product Authenticity Assurance', 'ghostpro'); ?></h2>
            <p><?php esc_html_e('Every Ghost Pro 3500 Puffs unit is sourced exclusively from official authorized manufacturing facilities and comes sealed with holographic anti-counterfeiting scratch labels for instant manufacturer validation.', 'ghostpro'); ?></p>
        </div>
    </section>
</main>

<?php
get_footer();
