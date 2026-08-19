<?php
/**
 * Template Name: Contact Us Page
 *
 * @package GhostPro
 */

get_header();

$whatsapp = ghostpro_get_option('whatsapp_number', '971501234567');
$hotline  = ghostpro_get_option('hotline_number', '+971 50 123 4567');
$email    = ghostpro_get_option('support_email', 'orders@ghostpro3500puffs.com');
$location = ghostpro_get_option('dispatch_location', 'Business Bay, Dubai, UAE');
?>

<main>
    <div class="page-hero">
        <div class="container">
            <div class="badge badge-neon" style="margin-bottom:0.5rem;"><i class="fa-solid fa-headset"></i> <?php esc_html_e('24/7 UAE Customer Care', 'ghostpro'); ?></div>
            <h1><?php the_title(); ?></h1>
            <div class="breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'ghostpro'); ?></a>
                <span>/</span>
                <span style="color:#ffffff;"><?php esc_html_e('Contact Us', 'ghostpro'); ?></span>
            </div>
        </div>
    </div>

    <section class="container" style="padding: 4rem 1.25rem 6rem;">
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap:2rem;">
            
            <!-- WhatsApp Direct Card -->
            <div class="glass-card" style="padding:2rem; text-align:center;">
                <div style="font-size:3rem; color:#25d366; margin-bottom:1rem;"><i class="fa-brands fa-whatsapp"></i></div>
                <h3 style="font-size:1.3rem; margin-bottom:0.5rem; color:#fff;"><?php esc_html_e('WhatsApp Support', 'ghostpro'); ?></h3>
                <p style="color:var(--text-muted); font-size:0.9rem; margin-bottom:1.5rem;"><?php esc_html_e('Instant response for live order tracking, flavour recommendations, and custom box mix requests.', 'ghostpro'); ?></p>
                <a href="https://wa.me/<?php echo esc_attr($whatsapp); ?>" target="_blank" class="btn btn-whatsapp btn-block">
                    <i class="fa-brands fa-whatsapp"></i> <?php esc_html_e('Chat on WhatsApp', 'ghostpro'); ?>
                </a>
            </div>

            <!-- Phone Hotline Card -->
            <div class="glass-card" style="padding:2rem; text-align:center;">
                <div style="font-size:3rem; color:var(--color-secondary); margin-bottom:1rem;"><i class="fa-solid fa-phone-volume"></i></div>
                <h3 style="font-size:1.3rem; margin-bottom:0.5rem; color:#fff;"><?php esc_html_e('Direct Phone Hotline', 'ghostpro'); ?></h3>
                <p style="color:var(--text-muted); font-size:0.9rem; margin-bottom:1.5rem;"><?php esc_html_e('Speak with our Dubai central dispatch center for urgent delivery confirmations.', 'ghostpro'); ?></p>
                <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $hotline)); ?>" class="btn btn-secondary btn-block">
                    <i class="fa-solid fa-phone"></i> <?php echo esc_html($hotline); ?>
                </a>
            </div>

            <!-- Email & Wholesale Card -->
            <div class="glass-card" style="padding:2rem; text-align:center;">
                <div style="font-size:3rem; color:var(--color-primary); margin-bottom:1rem;"><i class="fa-solid fa-envelope-open-text"></i></div>
                <h3 style="font-size:1.3rem; margin-bottom:0.5rem; color:#fff;"><?php esc_html_e('Email & Wholesale Inquiries', 'ghostpro'); ?></h3>
                <p style="color:var(--text-muted); font-size:0.9rem; margin-bottom:1.5rem;"><?php esc_html_e('For bulk wholesale master cartons (100+ units) and business inquiries.', 'ghostpro'); ?></p>
                <a href="mailto:<?php echo esc_attr($email); ?>" class="btn btn-primary btn-block">
                    <i class="fa-solid fa-paper-plane"></i> <?php echo esc_html($email); ?>
                </a>
            </div>

        </div>

        <!-- Central Hub Location Box -->
        <div class="glass-card" style="margin-top:2.5rem; padding:2rem; display:flex; align-items:center; gap:1.5rem; flex-wrap:wrap;">
            <div style="font-size:2.5rem; color:var(--color-primary);"><i class="fa-solid fa-location-dot"></i></div>
            <div>
                <h4 style="font-size:1.2rem; color:#fff; margin-bottom:0.25rem;"><?php esc_html_e('Central UAE Dispatch Facility', 'ghostpro'); ?></h4>
                <p style="color:var(--text-muted); font-size:0.9rem;"><?php echo esc_html($location); ?> | <?php esc_html_e('Operating Hours: 24 Hours / 7 Days a week with express rider dispatch.', 'ghostpro'); ?></p>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();
