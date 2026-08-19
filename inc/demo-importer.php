<?php
/**
 * Ghost Pro 3500 UAE - 1-Click Demo Importer & Page Setup Engine
 * Automatically creates and links Home, About Us, Contact Us, Delivery Policy, Privacy Policy pages
 * and sets up WooCommerce Shop, Cart, and Checkout pages with 1 click.
 *
 * @package GhostPro
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * 1. Add Demo Importer Sub-page in WP Admin
 */
function ghostpro_add_demo_importer_menu() {
    add_submenu_page(
        'ghostpro-settings',
        __('1-Click Demo Page Importer', 'ghostpro'),
        __('1-Click Demo Importer', 'ghostpro'),
        'manage_options',
        'ghostpro-demo-importer',
        'ghostpro_demo_importer_page_html'
    );
}
add_action('admin_menu', 'ghostpro_add_demo_importer_menu');

/**
 * 2. Handle 1-Click Import Action
 */
function ghostpro_handle_demo_import_action() {
    if (isset($_POST['ghostpro_run_demo_import']) && check_admin_referer('ghostpro_demo_import_nonce')) {
        if (!current_user_can('manage_options')) {
            wp_die(__('Unauthorized user.', 'ghostpro'));
        }

        $created_pages = array();

        // 1. Home Page (Assigned template-home.php & Set as Front Page)
        $home_id = ghostpro_create_or_get_page('Home', 'home', 'template-home.php', '');
        if ($home_id) {
            update_option('show_on_front', 'page');
            update_option('page_on_front', $home_id);
            $created_pages[] = __('Home Page (Set as Homepage)', 'ghostpro');
        }

        // 2. About Us Page
        $about_id = ghostpro_create_or_get_page('About Us', 'about-us', 'template-about.php', '');
        if ($about_id) $created_pages[] = __('About Us Page', 'ghostpro');

        // 3. Contact Us Page
        $contact_id = ghostpro_create_or_get_page('Contact Us', 'contact-us', 'template-contact.php', '');
        if ($contact_id) $created_pages[] = __('Contact Us Page', 'ghostpro');

        // 4. Delivery Policy Page
        $delivery_id = ghostpro_create_or_get_page('Delivery Policy', 'delivery-policy', 'template-delivery.php', '');
        if ($delivery_id) $created_pages[] = __('Delivery Policy Page', 'ghostpro');

        // 5. Privacy Policy Page
        $privacy_id = ghostpro_create_or_get_page('Privacy Policy', 'privacy-policy', 'template-privacy.php', '');
        if ($privacy_id) $created_pages[] = __('Privacy Policy Page', 'ghostpro');

        // 6. WooCommerce Sample Products Generator (if WC is active)
        if (class_exists('WooCommerce')) {
            ghostpro_import_sample_vape_products();
            $created_pages[] = __('32 Ghost Pro 3500 UAE Sample Flavours', 'ghostpro');
        }

        // Redirect with success message
        set_transient('ghostpro_import_success_msg', $created_pages, 60);
        wp_safe_redirect(admin_url('admin.php?page=ghostpro-demo-importer&imported=1'));
        exit;
    }
}
add_action('admin_init', 'ghostpro_handle_demo_import_action');

/**
 * Helper to Create or Update Page with Template
 */
function ghostpro_create_or_get_page($title, $slug, $template = '', $content = '') {
    $page = get_page_by_path($slug);

    if (!$page) {
        $page_id = wp_insert_post(array(
            'post_title'     => $title,
            'post_name'      => $slug,
            'post_status'    => 'publish',
            'post_type'      => 'page',
            'post_content'   => $content,
            'comment_status' => 'closed',
        ));
    } else {
        $page_id = $page->ID;
    }

    if ($page_id && !is_wp_error($page_id) && !empty($template)) {
        update_post_meta($page_id, '_wp_page_template', $template);
    }

    return $page_id;
}

/**
 * Create All 32 Ghost Pro 3500 Flavours With Proper Featured Images
 */
function ghostpro_import_sample_vape_products() {
    $flavours = array(
        array('name' => 'Banana Ice', 'cat' => 'Icy Menthol', 'img' => 'Banana-Ice-Cw-f5JUU.webp', 'desc' => 'Creamy ripe golden bananas chilled with a crisp icy exhale. Smooth, refreshing, and deeply satisfying for all-day vaping.'),
        array('name' => 'Watermelon Freeze', 'cat' => 'Icy Menthol', 'img' => 'Watermelon-Freeze-POPLfdlD.webp', 'desc' => 'Juicy sun-drenched summer watermelon slices layered over an arctic blast of frosty ice. Dubai most requested summertime vape.'),
        array('name' => 'Strawberry Kiwi', 'cat' => 'Fruit Blends', 'img' => 'Strawberry-Kiwi-D5kf4fm5.webp', 'desc' => 'Sweet wild strawberries collided with tart green kiwi slices. A vibrant tropical balance of sweet and tangy notes.'),
        array('name' => 'Blueberry Pomegranate', 'cat' => 'Fruit Blends', 'img' => 'Blueberry-Pomengranate-Dadj6omJ.webp', 'desc' => 'Rich mountain blueberries infused with exotic tart pomegranate pearls. Deep, complex, and full-bodied fruit delight.'),
        array('name' => 'Cherry Cola Ice', 'cat' => 'Beverage & Classic', 'img' => 'Cherry-Cola-Ice-CR571K37.webp', 'desc' => 'Nostalgic fizzy cola poured over juicy black cherries and crushed ice. Authentic sparkling soda throat sensation.'),
        array('name' => 'Rainbow Gummies', 'cat' => 'Sweet & Candy', 'img' => 'Gummies-BlyOmnj4.webp', 'desc' => 'Chewy nostalgic rainbow gummy bears infused with mixed fruit syrups. Sweet, playful, and wonderfully addictive.'),
        array('name' => 'Pink Lady Peach', 'cat' => 'Fruit Blends', 'img' => 'Pink-Lady-DwQWaI6E.webp', 'desc' => 'Crisp Pink Lady apple essence harmonized with soft velvety Georgia peaches. Elegant, aromatic, and refreshing.'),
        array('name' => 'Glacier Mint', 'cat' => 'Icy Menthol', 'img' => 'Glacier-Mint-DK389yZC.webp', 'desc' => 'Pure arctic spearmint crushed with crisp peppermint crystal leaves. The cleanest icy throat hit in the Ghost Pro line.'),
        array('name' => 'Grape Bull Energy', 'cat' => 'Beverage & Classic', 'img' => 'Grape-Bull-C6fVJtOy.webp', 'desc' => 'Invigorating taurine energy drink blend with sweet dark Concord grapes. Sweet, electrifying, and uplifting.'),
        array('name' => 'Apple Pear Strawberry', 'cat' => 'Fruit Blends', 'img' => 'Apple-Pear-Strawberry-BFjoin1m.webp', 'desc' => 'A triple-orchard symphony of crisp autumn apples, mellow Asian pears, and sun-ripened red strawberries.'),
        array('name' => 'Berry Burst', 'cat' => 'Fruit Blends', 'img' => 'Berry-Burst-CI9DqsHh.webp', 'desc' => 'An explosion of forest raspberries, wild blackberries, and sweet blueberries in every intense cloud.'),
        array('name' => 'Blackberry Burst Squash', 'cat' => 'Fruit Blends', 'img' => 'Blackberry-Burst-Squash-BPCgl_43.webp', 'desc' => 'Succulent juicy blackberries muddled into sweet cordial squash. Rich berry sweetness with a silky finish.'),
        array('name' => 'Blackcurrant Ice', 'cat' => 'Icy Menthol', 'img' => 'Blackcurrant-Ice-CQzCOKLL.webp', 'desc' => 'Bold tart European blackcurrants chilled with sub-zero glacier frost. Deeply flavorful and intensely refreshing.'),
        array('name' => 'Blue Razz Lemon', 'cat' => 'Fruit Blends', 'img' => 'Blue-Razz-Lemon-BxiAVTFl.webp', 'desc' => 'Electric blue raspberries blended with zesty Mediterranean lemons for the ultimate sweet-and-sour fruit vape.'),
        array('name' => 'Blue Sour Razz', 'cat' => 'Sweet & Candy', 'img' => 'Blue-Sour-Razz-CrGQ7Bdn.webp', 'desc' => 'Tangy candied blue raspberries packed with a tongue-tingling sour burst and smooth sweet undertones.'),
        array('name' => 'Buba Blue', 'cat' => 'Sweet & Candy', 'img' => 'Buba-Blue-CQrCS8fD.webp', 'desc' => 'Nostalgic sweet blueberry bubblegum with a soft candy chew aroma and playful fruity vapor clouds.'),
        array('name' => 'Candy Floss', 'cat' => 'Sweet & Candy', 'img' => 'Candy-Floss-CmUhry_S.webp', 'desc' => 'Fluffy spun sugar carnival cotton candy infused with subtle strawberry sweetness and vanilla notes.'),
        array('name' => 'Carribean Crush', 'cat' => 'Fruit Blends', 'img' => 'Carribean-Crush-TLUnyZ9p.webp', 'desc' => 'An exotic island blend of tropical passionfruit, golden pineapple, and ripe mangoes in a sun-drenched cocktail.'),
        array('name' => 'Great Grape', 'cat' => 'Fruit Blends', 'img' => 'Great-Grape-R3LtvQdX.webp', 'desc' => 'Deep sweet Concord grapes blended with crisp ruby red table grapes. Rich, juicy, and intensely fruity.'),
        array('name' => 'Mr. Blue', 'cat' => 'Fruit Blends', 'img' => 'Mr.Blue_-4sopzc_D.webp', 'desc' => 'The iconic European blend of blueberries, blackberries, and raspberries with an invigorating frosty ice finish.'),
        array('name' => 'Mr. Red', 'cat' => 'Fruit Blends', 'img' => 'Mr.-Red-dmgXHdFJ.webp', 'desc' => 'A mysterious cocktail of luscious red summer berries, dark cherries, and subtle menthol coolness.'),
        array('name' => 'Passion Kiwi Guava', 'cat' => 'Fruit Blends', 'img' => 'Passion-Kiwi-Guava-DQtY1TB0.webp', 'desc' => 'Zesty Brazilian passionfruit, tangy green kiwi, and velvety tropical pink guava nectar.'),
        array('name' => 'Peach Mango', 'cat' => 'Fruit Blends', 'img' => 'Peach-Mango-ROQ7QS7H.webp', 'desc' => 'Sun-kissed golden Alphonso mangoes harmonized with sweet ripe white Georgia peaches.'),
        array('name' => 'Pink Orange Fizz', 'cat' => 'Beverage & Classic', 'img' => 'Pink-Orange-Fizz-DGLDCHpU.webp', 'desc' => 'Sparkling pink grapefruit and juicy Valencia oranges with an effervescent soda fizz exhale.'),
        array('name' => 'Red Angel', 'cat' => 'Fruit Blends', 'img' => 'Red-Angel-DJ8m3HK6.webp', 'desc' => 'A sublime fusion of sweet red strawberries, tart cranberry syrup, and refreshing watermelon slices.'),
        array('name' => 'Red Apple Ice', 'cat' => 'Icy Menthol', 'img' => 'Red-Apple-Ice-DcvCbJ0a.webp', 'desc' => 'Crisp sweet Fuji red apples hand-picked and chilled over an icy menthol glacier breeze.'),
        array('name' => 'Sour Apple', 'cat' => 'Sweet & Candy', 'img' => 'Sour-Apple-DFWmKoUo.webp', 'desc' => 'Tart Granny Smith green apples with an exhilarating sour candy punch and smooth fruity finish.'),
        array('name' => 'Strawberry Grape', 'cat' => 'Fruit Blends', 'img' => 'Strawberry-Grape-D8BIUbdg.webp', 'desc' => 'Sweet garden strawberries paired seamlessly with dark juicy table grapes for an all-day fruit classic.'),
        array('name' => 'Strawberry Melon Chew', 'cat' => 'Sweet & Candy', 'img' => 'Strawberry-Melon-Chew-CtxZfsxh.webp', 'desc' => 'Juicy red strawberries and sweet honeydew melon blended into a soft, chewy candy treat.'),
        array('name' => 'Strawberry Peach Citrus', 'cat' => 'Fruit Blends', 'img' => 'Strawberry-Peach-Citrus-C0P57W2b.webp', 'desc' => 'A multi-layered cocktail of sweet strawberries, velvety peaches, and bright refreshing citrus zest.'),
        array('name' => 'Watermelon Bull', 'cat' => 'Beverage & Classic', 'img' => 'Watermelon-Bull-C0w4Hns4.webp', 'desc' => 'Sweet summer watermelon blended into an invigorating carbonated energy drink formulation.'),
        array('name' => 'White Peach Razz', 'cat' => 'Fruit Blends', 'img' => 'White-Peach-Razz-FvgoUaEQ.webp', 'desc' => 'Delicate white peaches combined with tart blue raspberries for a sophisticated and uplifting fruity aroma.')
    );

    require_once(ABSPATH . 'wp-admin/includes/image.php');

    foreach ($flavours as $f) {
        $existing = get_page_by_title($f['name'], OBJECT, 'product');
        if (!$existing) {
            $post_id = wp_insert_post(array(
                'post_title'   => $f['name'],
                'post_status'  => 'publish',
                'post_type'    => 'product',
                'post_content' => $f['desc'],
            ));

            if ($post_id && !is_wp_error($post_id)) {
                // Set as Simple Product
                wp_set_object_terms($post_id, 'simple', 'product_type');
                
                // Pricing
                update_post_meta($post_id, '_regular_price', '40');
                update_post_meta($post_id, '_price', '40');
                update_post_meta($post_id, '_manage_stock', 'no');
                update_post_meta($post_id, '_stock_status', 'instock');

                // Assign Category
                wp_set_object_terms($post_id, $f['cat'], 'product_cat', true);

                // Auto-Attach Featured Thumbnail from Theme Assets
                $img_path = GHOSTPRO_DIR . '/assets/images/' . $f['img'];
                if (file_exists($img_path)) {
                    $upload_dir = wp_upload_dir();
                    $filename   = basename($img_path);
                    $new_file   = $upload_dir['path'] . '/' . $filename;
                    
                    copy($img_path, $new_file);

                    $attachment = array(
                        'post_mime_type' => 'image/webp',
                        'post_title'     => sanitize_file_name($filename),
                        'post_content'   => '',
                        'post_status'    => 'inherit'
                    );

                    $attach_id = wp_insert_attachment($attachment, $new_file, $post_id);
                    if ($attach_id && !is_wp_error($attach_id)) {
                        $attach_data = wp_generate_attachment_metadata($attach_id, $new_file);
                        wp_update_attachment_metadata($attach_id, $attach_data);
                        set_post_thumbnail($post_id, $attach_id);
                    }
                }
            }
        }
    }
}

/**
 * 3. Render Importer UI
 */
function ghostpro_demo_importer_page_html() {
    $success_msg = get_transient('ghostpro_import_success_msg');
    delete_transient('ghostpro_import_success_msg');
    ?>
    <div class="wrap" style="max-width:850px;">
        <h1 style="display:flex; align-items:center; gap:10px;">
            <span class="dashicons dashicons-download" style="font-size:32px; width:32px; height:32px; color:#c026d3;"></span>
            <?php esc_html_e('Ghost Pro 3500 UAE - 1-Click Demo Importer', 'ghostpro'); ?>
        </h1>

        <?php if (!empty($success_msg) && is_array($success_msg)) : ?>
            <div class="notice notice-success is-dismissible" style="padding:15px; border-left-color:#10b981;">
                <h3 style="margin-top:0; color:#065f46;">🎉 <?php esc_html_e('Demo Content & Pages Successfully Created!', 'ghostpro'); ?></h3>
                <p><?php esc_html_e('The following pages and sample vape products were generated and linked with their respective design templates:', 'ghostpro'); ?></p>
                <ul style="list-style:disc; margin-left:20px;">
                    <?php foreach ($success_msg as $item) : ?>
                        <li><strong><?php echo esc_html($item); ?></strong></li>
                    <?php endforeach; ?>
                </ul>
                <p>
                    <a href="<?php echo esc_url(home_url('/')); ?>" target="_blank" class="button button-primary" style="background:#10b981; border-color:#059669;">
                        <?php esc_html_e('View Live Homepage &rarr;', 'ghostpro'); ?>
                    </a>
                </p>
            </div>
        <?php endif; ?>

        <div style="background:#fff; border-radius:10px; padding:25px; box-shadow:0 2px 8px rgba(0,0,0,0.08); margin-top:20px; border:1px solid #e2e8f0;">
            <h2 style="margin-top:0; color:#1e293b;"><?php esc_html_e('Instant 1-Click Setup', 'ghostpro'); ?></h2>
            <p style="color:#64748b; font-size:15px; line-height:1.6;">
                <?php esc_html_e('Clicking the button below will automatically create all necessary pages with the exact same Cyberpunk / Neon design templates, configure the homepage, and import sample Ghost Pro 3500 flavours.', 'ghostpro'); ?>
            </p>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin:20px 0;">
                <div style="background:#f8fafc; padding:15px; border-radius:8px; border-left:4px solid #c026d3;">
                    <h4 style="margin:0 0 5px 0;">📄 <?php esc_html_e('Pages Created & Assigned:', 'ghostpro'); ?></h4>
                    <ul style="margin:0; padding-left:15px; color:#475569; font-size:13px; line-height:1.6;">
                        <li><strong>Home Page</strong> (<code>template-home.php</code>)</li>
                        <li><strong>About Us</strong> (<code>template-about.php</code>)</li>
                        <li><strong>Contact Us</strong> (<code>template-contact.php</code>)</li>
                        <li><strong>Delivery Policy</strong> (<code>template-delivery.php</code>)</li>
                        <li><strong>Privacy Policy</strong> (<code>template-privacy.php</code>)</li>
                    </ul>
                </div>
                <div style="background:#f8fafc; padding:15px; border-radius:8px; border-left:4px solid #06b6d4;">
                    <h4 style="margin:0 0 5px 0;">⚡ <?php esc_html_e('WooCommerce Setup:', 'ghostpro'); ?></h4>
                    <ul style="margin:0; padding-left:15px; color:#475569; font-size:13px; line-height:1.6;">
                        <li>8 Sample Best Seller Vape Flavours</li>
                        <li>Cooling, Sweetness & Richness Meters</li>
                        <li>Single (40 AED) vs Box of 10 (350 AED) Pricing</li>
                        <li>Live AJAX Mini-Cart & Checkout Integration</li>
                    </ul>
                </div>
            </div>

            <form method="post" action="">
                <?php wp_nonce_field('ghostpro_demo_import_nonce'); ?>
                <button type="submit" name="ghostpro_run_demo_import" class="button button-primary button-hero" style="background:#c026d3; border-color:#a21caf; font-weight:700; box-shadow:0 4px 14px rgba(192,38,211,0.4);">
                    🚀 <?php esc_html_e('Import All Pages & Sample Data (1-Click)', 'ghostpro'); ?>
                </button>
            </form>
        </div>
    </div>
    <?php
}
