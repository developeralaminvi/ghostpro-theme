# ⚡ Ghost Pro 3500 UAE - Cyberpunk WooCommerce Theme

[![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-blue.svg)](https://wordpress.org/)
[![WooCommerce](https://img.shields.io/badge/WooCommerce-Compatible-96588a.svg)](https://woocommerce.com/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4.svg)](https://www.php.net/)
[![Version](https://img.shields.io/badge/Version-1.4.0-brightgreen.svg)]()
[![License: GPL v2](https://img.shields.io/badge/License-GPL%20v2-orange.svg)](https://www.gnu.org/licenses/gpl-2.0.html)

A custom, high-performance, conversion-optimized **Cyberpunk & Neon Dark Mode WordPress & WooCommerce Theme** engineered specifically for **Vapes Bars Ghost Pro 3500 Puffs** in Dubai & UAE.

---

## 🌟 Key Features

### 🛍️ WooCommerce & Cart Experience
- **Live AJAX Slide-out Mini-Cart Drawer**: Instant slide-out side drawer with real-time dynamic subtotal calculation and free shipping threshold tracker.
- **700 AED Free 2-Hour UAE Express Delivery Engine**: Built-in progress bar that dynamically encourages larger basket sizes and unlocks free express shipping at 700 AED.
- **Clean Quantity Selector**: Custom cyberpunk stepper (`[-]` `[Qty]` `[+]`) with double-click submission prevention and zero-lag AJAX add-to-cart.
- **Mobile Sticky Bottom Cart Bar**: Floating bar on mobile single product pages with direct WhatsApp ordering and 1-tap cart additions.

### 🎨 Design & Visuals
- **Cyberpunk / Dark Neon Aesthetics**: Handcrafted design tokens using Orbitron typography, neon pinks (`#c026d3`), cyan accents (`#06b6d4`), and glassmorphism cards.
- **Flavour & Specification Meters**: Visual meters for Cooling / Menthol, Sweetness, and Richness on single product pages and product cards.
- **Full 32 Flavour Catalog Ready**: Pre-configured categories for *Fruit Blends*, *Icy Menthol*, *Sweet & Candy*, and *Beverage & Classic*.

### ⚙️ Theme Administration & Utilities
- **Master Theme Settings Control Panel**: Dedicated neon-styled control panel under **WP Admin → Ghost Pro Settings** to manage WhatsApp hotline, Dubai hub location, delivery announcement bar, free delivery thresholds, and customizable homepage banner images (Hero & Bundle Box visuals) with WP media uploader.
- **Custom Site Logo Support**: Seamless left-aligned logo integration into Header & Footer with responsive fallbacks.
- **1-Click 32 Flavour Demo Importer**: Automatically generates essential pages (Home, About, Contact, Delivery, Privacy) and imports all 32 Ghost Pro flavours with their respective official high-resolution WebP images attached to the WordPress media library.
- **UAE 21+ Age Verification Modal**: Built-in legal compliance popup with cookie memory.

---

## 📁 Repository Structure

```text
ghostpro3500puffs/
├── 404.php                     # Cyberpunk 404 error template
├── footer.php                  # Site footer with custom logo & cart drawer
├── functions.php               # Theme setup, assets enqueue & localization
├── header.php                  # Header, announcement bar & custom logo support
├── index.php                   # Fallback blog archive template
├── page.php                    # Default standard page template
├── screenshot.png              # Theme dashboard screenshot
├── style.css                   # WordPress Theme stylesheet headers
├── template-about.php          # About Us custom page template
├── template-contact.php        # Contact Us & Dubai Hub page template
├── template-delivery.php       # 2-Hour Express Delivery policy template
├── template-home.php           # High-converting Hero & Catalog Homepage template
├── template-privacy.php        # Legal & Privacy policy template
├── assets/
│   ├── css/
│   │   └── style.css           # Complete responsive Cyberpunk CSS design system
│   ├── js/
│   │   ├── main.js             # Theme interactivity, AJAX cart, age popup, drawers
│   │   └── products-data.js    # 32 flavour data repository and metadata
│   └── images/                 # All 32 official product WebP images & graphics
├── inc/
│   ├── demo-importer.php       # 1-Click 32 Flavour & Page Demo Importer
│   ├── theme-options.php       # Cyberpunk WP Admin Theme Options panel
│   └── woocommerce-custom.php  # Shipping engine, fragments & template hooks
└── woocommerce/
    ├── archive-product.php     # Shop catalog page with mobile filter drawer
    ├── content-product.php     # Product grid card with quantity selector
    ├── content-single-product.php # Full single product page layout
    ├── single-product.php      # Full-width single product template (no sidebar)
    └── cart/
        └── mini-cart.php       # Custom Cyberpunk mini-cart drawer template
```

---

## 🚀 Installation & Setup

1. **Upload Theme**:
   - Download or clone this repository into your WordPress themes directory:
     ```bash
     wp-content/themes/ghostpro-theme/
     ```
   - Or zip the files and upload via **WP Admin → Appearance → Themes → Add New → Upload Theme**.

2. **Activate Theme & Plugins**:
   - Activate **Ghost Pro 3500 UAE** from Appearance → Themes.
   - Ensure **WooCommerce** is installed and activated.

3. **Run 1-Click Demo Importer**:
   - Go to **WP Admin → Ghost Pro Settings → 1-Click Demo Importer**.
   - Click **"Import All Pages & Sample Data"** to automatically import all 32 flavours (with images), create page templates, and configure the homepage.

4. **Customize Store Details**:
   - Visit **WP Admin → Ghost Pro Settings** to adjust your WhatsApp number, phone hotline, and free shipping minimum limit.
   - Visit **Appearance → Customize → Site Identity** to upload your custom store logo.

---

## 🛠️ Requirements

- **WordPress**: 6.0 or higher
- **PHP**: 7.4, 8.0, 8.1, or 8.2+
- **WooCommerce**: 7.0 or higher

---

## 📄 License

This project is licensed under the **GNU General Public License v2.0 or later** - see [GPL-2.0](http://www.gnu.org/licenses/gpl-2.0.html) for details.
