/* ==========================================================================
   GHOST PRO 3500 PUFFS UAE - MASTER INTERACTION ENGINE
   Handles Age Verification Modal, WhatsApp Launcher, FAQs, Swatches, Mobile Nav
   ========================================================================== */

document.addEventListener("DOMContentLoaded", () => {
  initAgeVerification();
  initMobileNavigation();
  initFloatingContact();
  initFaqAccordions();
  initGlobalSearch();
  initCartDrawer();
  initAjaxAddToCart();
  initMobileFilterDrawer();
});

/* --- Mobile Filter Drawer Open/Close Handler --- */
function initMobileFilterDrawer() {
  const openBtn = document.getElementById("openMobileFilterBtn");
  const drawer = document.getElementById("filterDrawer");
  const overlay = document.getElementById("filterDrawerOverlay");
  const closeBtn = document.getElementById("closeFilterDrawer");

  function openFilter(e) {
    if (e) e.preventDefault();
    if (drawer && overlay) {
      drawer.classList.add("active");
      overlay.classList.add("active");
      document.body.style.overflow = "hidden";
    }
  }

  function closeFilter(e) {
    if (e) e.preventDefault();
    if (drawer && overlay) {
      drawer.classList.remove("active");
      overlay.classList.remove("active");
      document.body.style.overflow = "";
    }
  }

  if (openBtn) openBtn.addEventListener("click", openFilter);
  if (closeBtn) closeBtn.addEventListener("click", closeFilter);
  if (overlay) overlay.addEventListener("click", closeFilter);

  window.openFilterDrawer = openFilter;
  window.closeFilterDrawer = closeFilter;
}

/* --- Cart Drawer Open/Close Handler --- */
function initCartDrawer() {
  const openBtns = document.querySelectorAll(".open-cart-drawer");
  const drawer = document.getElementById("cartDrawer");
  const overlay = document.getElementById("cartDrawerOverlay");
  const closeBtn = document.getElementById("closeCartDrawer");

  function openCart(e) {
    if (e) e.preventDefault();
    if (drawer && overlay) {
      drawer.classList.add("open");
      overlay.classList.add("open");
      document.body.style.overflow = "hidden";
    }
  }

  function closeCart() {
    if (drawer && overlay) {
      drawer.classList.remove("open");
      overlay.classList.remove("open");
      document.body.style.overflow = "";
    }
  }

  openBtns.forEach(btn => btn.addEventListener("click", openCart));
  if (closeBtn) closeBtn.addEventListener("click", closeCart);
  if (overlay) overlay.addEventListener("click", closeCart);

  window.openCartDrawer = openCart;
  window.closeCartDrawer = closeCart;
}

/* --- AJAX Add to Cart & Open Drawer --- */
function initAjaxAddToCart() {
  if (typeof jQuery === "undefined") return;

  jQuery(document).off("submit", "form.cart, .ghostpro-quick-add-form").on("submit", "form.cart, .ghostpro-quick-add-form", function(e) {
    const $form = jQuery(this);
    const $submitBtn = $form.find("button[type=submit]");
    
    // Prevent double clicking while processing
    if ($submitBtn.data("processing") === true) {
      e.preventDefault();
      return false;
    }

    $submitBtn.data("processing", true);
    const originalText = $submitBtn.html();
    e.preventDefault();

    $submitBtn.prop("disabled", true).html('<i class="fa-solid fa-spinner fa-spin"></i> Adding...');

    // Extract product ID and Quantity cleanly
    let productId = $form.find("[name='add-to-cart']").val() || $submitBtn.val();
    let quantity = $form.find("[name='quantity']").val() || 1;

    let postData = {
      'action': 'woocommerce_add_to_cart',
      'product_id': productId,
      'quantity': quantity
    };

    // Determine clean endpoint
    let ajaxUrl = (typeof ghostproData !== 'undefined' && ghostproData.wcAjaxUrl && ghostproData.wcAjaxUrl.indexOf('%%endpoint%%') === -1) 
      ? ghostproData.wcAjaxUrl 
      : '?wc-ajax=add_to_cart';

    jQuery.ajax({
      url: ajaxUrl,
      type: "POST",
      data: postData,
      dataType: "json",
      success: function(response) {
        $submitBtn.prop("disabled", false).data("processing", false).html(originalText);

        if (response && response.error && response.product_url) {
          window.location = response.product_url;
          return;
        }

        // If fragments returned, directly update elements
        if (response && response.fragments) {
          jQuery.each(response.fragments, function(key, value) {
            jQuery(key).replaceWith(value);
          });
        }

        // Trigger WC fragment refresh
        jQuery(document.body).trigger("wc_fragment_refresh");

        // Automatically open slide-out cart drawer
        if (typeof window.openCartDrawer === "function") {
          window.openCartDrawer();
        }
      },
      error: function(xhr) {
        // Fallback to admin-ajax.php if wc-ajax fails
        jQuery.ajax({
          url: (typeof ghostproData !== 'undefined' && ghostproData.ajaxUrl) ? ghostproData.ajaxUrl : '/wp-admin/admin-ajax.php',
          type: "POST",
          data: postData,
          success: function() {
            $submitBtn.prop("disabled", false).data("processing", false).html(originalText);
            jQuery(document.body).trigger("wc_fragment_refresh");
            if (typeof window.openCartDrawer === "function") {
              window.openCartDrawer();
            }
          },
          error: function() {
            $submitBtn.prop("disabled", false).data("processing", false).html(originalText);
          }
        });
      }
    });
  });
}

/* --- 1. Age Verification Modal (UAE 21+ Compliance) --- */
function initAgeVerification() {
  const isVerified = localStorage.getItem("ghost_age_verified_21");
  const ageModal = document.getElementById("ageModalOverlay");
  const acceptBtn = document.getElementById("ageAcceptBtn");
  const declineBtn = document.getElementById("ageDeclineBtn");

  if (!isVerified && ageModal) {
    // Show modal after 300ms
    setTimeout(() => {
      ageModal.classList.add("active");
      document.body.style.overflow = "hidden";
    }, 300);
  }

  if (acceptBtn) {
    acceptBtn.addEventListener("click", () => {
      localStorage.setItem("ghost_age_verified_21", "true");
      if (ageModal) {
        ageModal.classList.remove("active");
        document.body.style.overflow = "";
      }
      if (window.ghostCart) {
        window.ghostCart.showToast("Age Verified", "Welcome to Ghost Pro 3500 UAE Official Store", "success");
      }
    });
  }

  if (declineBtn) {
    declineBtn.addEventListener("click", () => {
      alert("Access Denied: You must be at least 21 years of age to view and purchase nicotine products in the UAE.");
      window.location.href = "https://www.google.com";
    });
  }
}

/* --- 2. Mobile Navigation Toggle --- */
function initMobileNavigation() {
  const toggleBtn = document.getElementById("mobileNavToggle");
  const drawer = document.getElementById("mobileNavDrawer");
  const overlay = document.getElementById("mobileNavOverlay");
  const closeBtn = document.getElementById("closeMobileNav");

  function openMobile() {
    if (drawer && overlay) {
      drawer.classList.add("active");
      overlay.classList.add("active");
      document.body.style.overflow = "hidden";
    }
  }

  function closeMobile() {
    if (drawer && overlay) {
      drawer.classList.remove("active");
      overlay.classList.remove("active");
      document.body.style.overflow = "";
    }
  }

  if (toggleBtn) toggleBtn.addEventListener("click", openMobile);
  if (closeBtn) closeBtn.addEventListener("click", closeMobile);
  if (overlay) overlay.addEventListener("click", closeMobile);
}

/* --- 3. Floating Quick Contact & WhatsApp Widget --- */
function initFloatingContact() {
  const triggerBtn = document.getElementById("floatingContactTrigger");
  const menu = document.getElementById("floatingQuickMenu");

  if (triggerBtn && menu) {
    triggerBtn.addEventListener("click", (e) => {
      e.stopPropagation();
      menu.classList.toggle("active");
    });

    document.addEventListener("click", (e) => {
      if (!menu.contains(e.target) && e.target !== triggerBtn) {
        menu.classList.remove("active");
      }
    });
  }
}

/* --- 4. FAQ Accordions --- */
function initFaqAccordions() {
  const faqHeaders = document.querySelectorAll(".faq-header");
  faqHeaders.forEach(header => {
    header.addEventListener("click", () => {
      const item = header.parentElement;
      const body = item.querySelector(".faq-body");
      const isActive = item.classList.contains("active");

      // Close other active items in the same container
      const parentContainer = item.parentElement;
      if (parentContainer) {
        parentContainer.querySelectorAll(".faq-item").forEach(other => {
          if (other !== item) {
            other.classList.remove("active");
            const otherBody = other.querySelector(".faq-body");
            if (otherBody) otherBody.style.maxHeight = null;
          }
        });
      }

      if (!isActive) {
        item.classList.add("active");
        body.style.maxHeight = body.scrollHeight + "px";
      } else {
        item.classList.remove("active");
        body.style.maxHeight = null;
      }
    });
  });
}

/* --- 5. Global Search Handler --- */
function initGlobalSearch() {
  const searchInputs = document.querySelectorAll(".site-search-input");
  searchInputs.forEach(input => {
    input.addEventListener("keydown", (e) => {
      if (e.key === "Enter") {
        e.preventDefault();
        const query = input.value.trim();
        if (query) {
          const shopUrl = (typeof ghostproData !== 'undefined' && ghostproData.shopUrl) ? ghostproData.shopUrl : 'shop.html';
          window.location.href = `${shopUrl}?s=${encodeURIComponent(query)}&post_type=product`;
        }
      }
    });
  });
}

/* --- Helper: Send WhatsApp Order directly with cart details --- */
function generateWhatsAppOrderLink(orderDetails = null) {
  const phone = (typeof ghostproData !== 'undefined' && ghostproData.whatsappNumber) ? ghostproData.whatsappNumber : "971501234567";
  let text = "Hello Ghost Pro 3500 UAE,\nI would like to place an order for Ghost Pro 3500 Puffs:\n\n";

  if (orderDetails) {
    text += `*Flavour:* ${orderDetails.flavor}\n*Pack Size:* ${orderDetails.pack}\n*Quantity:* ${orderDetails.qty}\n*Price:* AED ${orderDetails.total}\n\n`;
  } else if (window.ghostCart && window.ghostCart.items && window.ghostCart.items.length > 0) {
    const totals = window.ghostCart.getTotals();
    window.ghostCart.items.forEach(item => {
      text += `• ${item.quantity}x ${item.name} (${item.packLabel}) - AED ${item.price * item.quantity}\n`;
    });
    text += `\n*Subtotal:* AED ${totals.subtotal}\n*Shipping:* AED ${totals.shippingCost}\n*Total:* AED ${totals.grandTotal}\n`;
  } else {
    text += "I want to inquire about Box of 10 flavours and 2hr Dubai delivery.\n";
  }

  text += "\nPlease confirm availability and dispatch time. Thank you!";
  return `https://wa.me/${phone}?text=${encodeURIComponent(text)}`;
}

// Global exposure for onClick handlers
window.generateWhatsAppOrderLink = generateWhatsAppOrderLink;
