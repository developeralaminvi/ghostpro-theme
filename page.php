<?php
/**
 * Ghost Pro 3500 UAE - Default Page Template
 *
 * @package GhostPro
 */

get_header();
?>

<main>
    <div class="page-hero">
        <div class="container">
            <h1><?php the_title(); ?></h1>
            <div class="breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'ghostpro'); ?></a>
                <span>/</span>
                <span style="color:#ffffff;"><?php the_title(); ?></span>
            </div>
        </div>
    </div>

    <section class="container" style="padding: 4rem 1.25rem 6rem;">
        <div class="glass-card" style="padding: 2.5rem; color: var(--text-main); line-height: 1.7;">
            <?php
            while (have_posts()) : the_post();
                the_content();
            endwhile;
            ?>
        </div>
    </section>
</main>

<?php
get_footer();
