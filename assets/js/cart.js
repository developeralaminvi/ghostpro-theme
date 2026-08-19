/* ==========================================================================
   GHOST PRO 3500 PUFFS UAE - SHOPPING CART & E-COMMERCE ENGINE
   Handles localStorage persistence, offcanvas cart drawer, coupons & totals
   ========================================================================== */

const FREE_SHIPPING_THRESHOLD = 700; // 2 boxes = 700 AED
const COUPONS = {
  "GHOST10": { type: "percent", value: 10, description: "10% Off Entire Order" },
  "VIPGHOST": { type: "fixed", value: 30, description: "30 AED Flat Discount" }
};

class GhostCart {
  constructor() {
    this.items = this.loadCart();
    this.appliedCoupon = localStorage.getItem("ghost_coupon") || null;
    this.selectedShipping = localStorage.getItem("ghost_shipping") || "dubai-express";
    this.initListeners();
    this.updateHeaderCount();
  }

  loadCart() {
    try {
      const stored = localStorage.getItem("ghost_pro_cart");
      return stored ? JSON.parse(stored) : [];
    } catch (e) {
      console.error("Failed to load cart from localStorage", e);
      return [];
    }
  }

  saveCart() {
    localStorage.setItem("ghost_pro_cart", JSON.stringify(this.items));
    if (this.appliedCoupon) {
      localStorage.setItem("ghost_coupon", this.appliedCoupon);
    } else {
      localStorage.removeItem("ghost_coupon");
    }
    localStorage.setItem("ghost_shipping", this.selectedShipping);
    this.updateHeaderCount();
    this.renderOffCanvasCart();
    
    // If we are on cart.html or checkout.html, refresh their respective views
    if (typeof window.renderCartPage === "function") window.renderCartPage();
    if (typeof window.renderCheckoutSummary === "function") window.renderCheckoutSummary();
  }

  initListeners() {
    document.addEventListener("DOMContentLoaded", () => {
      this.bindCartDrawerEvents();
      this.renderOffCanvasCart();
    });
  }

  addItem(productId, packType = "box", quantity = 1, customFlavors = null) {
    const product = GHOST_PRODUCTS.find(p => p.id === productId || p.slug === productId);
    if (!product) {
      console.error("Product not found:", productId);
      return;
    }

    const unitPrice = packType === "box" ? product.boxPrice : product.singlePrice;
    const itemKey = `${product.id}_${packType}_${customFlavors ? JSON.stringify(customFlavors) : 'std'}`;

    const existingIndex = this.items.findIndex(item => item.key === itemKey);
    if (existingIndex > -1) {
      this.items[existingIndex].quantity += quantity;
    } else {
      this.items.push({
        key: itemKey,
        id: product.id,
        name: product.name,
        slug: product.slug,
        image: product.image,
        packType: packType,
        packLabel: packType === "box" ? "Box of 10 Units" : "Single Device",
        price: unitPrice,
        regularPrice: packType === "box" ? product.regularBoxPrice : 45,
        quantity: quantity,
        customFlavors: customFlavors
      });
    }

    this.saveCart();
    this.showToast("Added to Cart!", `${quantity}x ${product.name} (${packType === "box" ? "Box of 10" : "Single"}) added.`, "success");
    this.openDrawer();
  }

  removeItem(itemKey) {
    const item = this.items.find(i => i.key === itemKey);
    this.items = this.items.filter(i => i.key !== itemKey);
    this.saveCart();
    if (item) {
      this.showToast("Item Removed", `${item.name} removed from your cart.`, "info");
    }
  }

  updateQuantity(itemKey, newQty) {
    const item = this.items.find(i => i.key === itemKey);
    if (!item) return;

    if (newQty <= 0) {
      this.removeItem(itemKey);
    } else {
      item.quantity = parseInt(newQty, 10);
      this.saveCart();
    }
  }

  clearCart() {
    this.items = [];
    this.appliedCoupon = null;
    this.saveCart();
    this.showToast("Cart Cleared", "All items have been removed.", "info");
  }

  applyCoupon(code) {
    const cleanCode = code ? code.trim().toUpperCase() : "";
    if (COUPONS[cleanCode]) {
      this.appliedCoupon = cleanCode;
      this.saveCart();
      this.showToast("Coupon Applied!", `${COUPONS[cleanCode].description} applied to your order.`, "success");
      return { success: true, message: `Coupon applied: ${COUPONS[cleanCode].description}` };
    } else {
      this.showToast("Invalid Coupon", "The entered discount code is invalid or expired.", "error");
      return { success: false, message: "Invalid coupon code. Try 'GHOST10'." };
    }
  }

  removeCoupon() {
    this.appliedCoupon = null;
    this.saveCart();
    this.showToast("Coupon Removed", "Discount has been removed.", "info");
  }

  getTotals() {
    const subtotal = this.items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    
    // Discount Calculation
    let discount = 0;
    if (this.appliedCoupon && COUPONS[this.appliedCoupon]) {
      const c = COUPONS[this.appliedCoupon];
      if (c.type === "percent") {
        discount = (subtotal * c.value) / 100;
      } else if (c.type === "fixed") {
        discount = Math.min(subtotal, c.value);
      }
    }

    // Shipping Calculation
    let shippingCost = 0;
    const isFreeShipping = subtotal >= FREE_SHIPPING_THRESHOLD;

    if (subtotal > 0 && !isFreeShipping) {
      if (this.selectedShipping === "dubai-express") {
        shippingCost = 25;
      } else if (this.selectedShipping === "uae-standard") {
        shippingCost = 20;
      }
    }

    const grandTotal = Math.max(0, subtotal - discount + shippingCost);
    const amountToFreeShipping = Math.max(0, FREE_SHIPPING_THRESHOLD - subtotal);
    const progressPercent = Math.min(100, Math.round((subtotal / FREE_SHIPPING_THRESHOLD) * 100));

    return {
      subtotal,
      discount,
      shippingCost,
      isFreeShipping,
      grandTotal,
      amountToFreeShipping,
      progressPercent,
      itemCount: this.items.reduce((sum, i) => sum + i.quantity, 0)
    };
  }

  updateHeaderCount() {
    const totals = this.getTotals();
    const countElements = document.querySelectorAll(".cart-count-badge");
    countElements.forEach(el => {
      el.textContent = totals.itemCount;
      el.style.display = totals.itemCount > 0 ? "inline-block" : "none";
    });
  }

  openDrawer() {
    const drawer = document.getElementById("cartDrawer");
    const overlay = document.getElementById("cartDrawerOverlay");
    if (drawer && overlay) {
      drawer.classList.add("open");
      overlay.classList.add("open");
      document.body.style.overflow = "hidden";
    }
  }

  closeDrawer() {
    const drawer = document.getElementById("cartDrawer");
    const overlay = document.getElementById("cartDrawerOverlay");
    if (drawer && overlay) {
      drawer.classList.remove("open");
      overlay.classList.remove("open");
      document.body.style.overflow = "";
    }
  }

  bindCartDrawerEvents() {
    const triggers = document.querySelectorAll(".open-cart-drawer");
    triggers.forEach(btn => {
      btn.addEventListener("click", (e) => {
        e.preventDefault();
        this.openDrawer();
      });
    });

    const closeBtn = document.getElementById("closeCartDrawer");
    if (closeBtn) {
      closeBtn.addEventListener("click", () => this.closeDrawer());
    }

    const overlay = document.getElementById("cartDrawerOverlay");
    if (overlay) {
      overlay.addEventListener("click", () => this.closeDrawer());
    }
  }

  renderOffCanvasCart() {
    const container = document.getElementById("cartDrawerItems");
    const subtotalEl = document.getElementById("drawerSubtotal");
    const shippingProgressEl = document.getElementById("drawerShippingProgress");
    const shippingTextEl = document.getElementById("drawerShippingText");

    if (!container) return;

    const totals = this.getTotals();

    // Update free shipping bar
    if (shippingProgressEl && shippingTextEl) {
      shippingProgressEl.style.width = `${totals.progressPercent}%`;
      if (totals.isFreeShipping) {
        shippingTextEl.innerHTML = `<i class="fa-solid fa-gift text-emerald"></i> You unlocked <strong>FREE 2-Hour Express UAE Delivery</strong>!`;
        shippingProgressEl.style.background = "#10b981";
      } else {
        shippingTextEl.innerHTML = `Add <strong>AED ${totals.amountToFreeShipping}</strong> more to unlock <strong>FREE Delivery</strong>!`;
        shippingProgressEl.style.background = "var(--grad-primary)";
      }
    }

    if (subtotalEl) {
      subtotalEl.textContent = `AED ${totals.subtotal}`;
    }

    if (this.items.length === 0) {
      container.innerHTML = `
        <div class="cart-empty-state">
          <div class="cart-empty-icon">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
              <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
              <line x1="3" y1="6" x2="21" y2="6"></line>
              <path d="M16 10a4 4 0 0 1-8 0"></path>
            </svg>
          </div>
          <h4 style="font-family:'Orbitron', sans-serif; font-size:1.1rem; color:#fff;">Your cart is empty</h4>
          <p style="font-size:0.85rem; color:var(--text-muted);">Explore our 32 authentic Ghost Pro 3500 flavours and build your box today!</p>
          <a href="shop.html" class="btn btn-primary btn-sm" style="margin-top:0.5rem;" onclick="window.ghostCart.closeDrawer()">Shop Flavours</a>
        </div>
      `;
      return;
    }

    let html = "";
    this.items.forEach(item => {
      html += `
        <div class="cart-item-row" data-key="${item.key}">
          <div class="cart-item-img">
            <img src="${item.image}" alt="${item.name}">
          </div>
          <div class="cart-item-details">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
              <div>
                <a href="product.html?flavor=${item.slug}" class="cart-item-title">${item.name}</a>
                <div class="cart-item-variant">${item.packLabel}</div>
              </div>
              <button class="cart-item-remove" onclick="window.ghostCart.removeItem('${item.key}')" title="Remove">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="18" y1="6" x2="6" y2="18"></line>
                  <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
              </button>
            </div>
            <div class="cart-item-price-qty">
              <div class="qty-stepper">
                <button class="qty-btn" onclick="window.ghostCart.updateQuantity('${item.key}', ${item.quantity - 1})">-</button>
                <input type="number" class="qty-input" value="${item.quantity}" min="1" readonly>
                <button class="qty-btn" onclick="window.ghostCart.updateQuantity('${item.key}', ${item.quantity + 1})">+</button>
              </div>
              <div style="font-family:'Orbitron', sans-serif; font-weight:700; font-size:0.95rem; color:#fff;">
                AED ${item.price * item.quantity}
              </div>
            </div>
          </div>
        </div>
      `;
    });

    container.innerHTML = html;
  }

  showToast(title, message, type = "success") {
    let container = document.getElementById("toastContainer");
    if (!container) {
      container = document.createElement("div");
      container.id = "toastContainer";
      container.className = "toast-container";
      document.body.appendChild(container);
    }

    const toast = document.createElement("div");
    toast.className = `toast toast-${type}`;
    
    let iconSvg = `
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2.5">
        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
        <polyline points="22 4 12 14.01 9 11.01"></polyline>
      </svg>
    `;
    if (type === "error") {
      iconSvg = `
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2.5">
          <circle cx="12" cy="12" r="10"></circle>
          <line x1="15" y1="9" x2="9" y2="15"></line>
          <line x1="9" y1="9" x2="15" y2="15"></line>
        </svg>
      `;
    }

    toast.innerHTML = `
      ${iconSvg}
      <div>
        <div style="font-weight:700; font-size:0.85rem; color:#fff;">${title}</div>
        <div style="font-size:0.75rem; color:var(--text-muted);">${message}</div>
      </div>
    `;

    container.appendChild(toast);

    setTimeout(() => {
      toast.style.transition = "all 0.3s ease";
      toast.style.opacity = "0";
      toast.style.transform = "translateY(20px)";
      setTimeout(() => toast.remove(), 300);
    }, 3500);
  }
}

// Global Cart Instance
window.ghostCart = new GhostCart();
