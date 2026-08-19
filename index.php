<?php
/**
 * Ghost Pro 3500 UAE - Index Template
 *
 * @package GhostPro
 */

get_header();
?>

<main>
    <div class="page-hero">
        <div class="container">
            <h1><?php bloginfo('name'); ?></h1>
            <p style="color:var(--text-muted);"><?php bloginfo('description'); ?></p>
        </div>
    </div>

    <section class="container" style="padding: 4rem 1.25rem 6rem;">
        <?php
        if (have_posts()) :
            while (have_posts()) : the_post();
                ?>
                <article class="glass-card" style="padding: 2rem; margin-bottom: 2rem;">
                    <h2><a href="<?php the_permalink(); ?>" style="color:#fff;"><?php the_title(); ?></a></h2>
                    <div style="color:var(--text-dim); font-size:0.85rem; margin:0.5rem 0 1rem;"><?php echo get_the_date(); ?></div>
                    <div style="color:var(--text-muted); line-height:1.6;"><?php the_excerpt(); ?></div>
                </article>
                <?php
            endwhile;
            the_posts_pagination();
        else :
            ?>
            <div class="glass-card" style="padding: 3rem; text-align: center;">
                <h2><?php esc_html_e('No Content Found', 'ghostpro'); ?></h2>
            </div>
            <?php
        endif;
        ?>
    </section>
</main>

<?php
get_footer();
