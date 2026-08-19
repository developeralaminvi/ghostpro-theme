<?php
/**
 * Ghost Pro 3500 UAE - WooCommerce Single Product Template
 *
 * @package GhostPro
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header(); ?>

<main class="single-product-main-container">
    <?php
    while (have_posts()) :
        the_post();
        wc_get_template_part('content', 'single-product');
    endwhile;
    ?>
</main>

<?php
get_footer();
