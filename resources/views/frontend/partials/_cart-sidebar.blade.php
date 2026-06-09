<!-- Cart Sidebar -->
<div id="cartSidebar" class="cart-sidebar fixed top-0 right-0 h-full bg-white z-[60] flex flex-col" style="width:420px; max-width:100%; box-shadow: -4px 0 24px rgba(0,0,0,0.12);">

    <!-- Header -->
    <div class="cart-header-iv">
        <div class="cart-header-left-iv">
            <span class="cart-title-iv">Cart</span>
            <span class="cart-count-badge-iv" id="cartHeaderCount">0</span>
        </div>
        <button id="closeCart" class="cart-close-iv">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
    </div>

    <!-- Cart Items -->
    <div id="cartItems" class="cart-items-iv">
        <div class="cart-empty-iv" id="cartEmpty">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#ddd" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="10" cy="20.5" r="1"></circle><circle cx="18" cy="20.5" r="1"></circle><path d="M2.5 2.5h3l2.7 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6l1.6-8.4H7.1"></path></svg>
            <p>Your cart is empty</p>
        </div>
    </div>

    <!-- Footer -->
    <div class="cart-footer-iv">
        <!-- Discount -->
        <div class="cart-discount-iv" id="cartDiscountRow" onclick="toggleDiscount()">
            <span>Discount</span>
            <svg id="discountIcon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        </div>
        <div class="cart-discount-input-iv" id="cartDiscountInput" style="display:none;">
            <input type="text" placeholder="Enter discount code" class="cart-coupon-input-iv">
            <button class="cart-coupon-btn-iv">Apply</button>
        </div>

        <div class="cart-divider-iv"></div>

        <!-- Total -->
        <div class="cart-total-row-iv">
            <span class="cart-total-label-iv">Estimated total</span>
            <span class="cart-total-amount-iv" id="cartTotal">₹0</span>
        </div>
        <p class="cart-tax-note-iv">Duties and taxes included. Shipping is calculated at checkout.</p>

        <!-- Checkout -->
        <button class="cart-checkout-btn-iv">Checkout</button>
    </div>
</div>

<style>
    .cart-header-iv { display: flex; align-items: center; justify-content: space-between; padding: 20px 24px; border-bottom: 1px solid #f0f0f0; }
    .cart-header-left-iv { display: flex; align-items: center; gap: 10px; }
    .cart-title-iv { font-size: 16px; font-weight: 600; color: #111; }
    .cart-count-badge-iv { background: #e96894; color: white; font-size: 11px; font-weight: 700; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
    .cart-close-iv { background: none; border: none; cursor: pointer; color: #555; padding: 4px; display: flex; align-items: center; }
    .cart-close-iv:hover { color: #111; }
    .cart-items-iv { flex: 1; overflow-y: auto; padding: 16px 24px; }
    .cart-empty-iv { display: flex; flex-direction: column; align-items: center; justify-content: center; height: 200px; gap: 12px; color: #bbb; font-size: 13px; }
    /* Cart Item */
    .cart-item-iv { display: flex; gap: 14px; padding: 16px 0; border-bottom: 1px solid #f5f5f5; }
    .cart-item-img-iv { width: 72px; height: 90px; object-fit: cover; object-position: top; flex-shrink: 0; border-radius: 2px; }
    .cart-item-info-iv { flex: 1; min-width: 0; }
    .cart-item-name-iv { font-size: 13px; font-weight: 500; color: #111; line-height: 1.4; margin-bottom: 4px; }
    .cart-item-size-iv { font-size: 12px; color: #888; margin-bottom: 6px; }
    .cart-item-prices-iv { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; }
    .cart-item-price-iv { font-size: 13px; font-weight: 600; color: #111; }
    .cart-item-old-iv { font-size: 12px; color: #bbb; text-decoration: line-through; }
    .cart-item-controls-iv { display: flex; align-items: center; gap: 8px; }
    .cart-qty-wrap-iv { display: flex; align-items: center; border: 1px solid #ddd; border-radius: 2px; }
    .cart-qty-btn-iv { background: none; border: none; width: 30px; height: 30px; cursor: pointer; font-size: 16px; color: #555; display: flex; align-items: center; justify-content: center; }
    .cart-qty-btn-iv:hover { background: #f5f5f5; }
    .cart-qty-num-iv { width: 32px; text-align: center; font-size: 13px; font-weight: 500; }
    .cart-delete-btn-iv { background: none; border: none; cursor: pointer; color: #aaa; padding: 4px; display: flex; align-items: center; }
    .cart-delete-btn-iv:hover { color: #e96894; }
    /* Footer */
    .cart-footer-iv { padding: 16px 24px 24px; border-top: 1px solid #f0f0f0; }
    .cart-discount-iv { display: flex; align-items: center; justify-content: space-between; padding: 12px 0; cursor: pointer; font-size: 13px; color: #444; }
    .cart-discount-iv:hover { color: #111; }
    .cart-discount-input-iv { display: flex; gap: 8px; padding-bottom: 12px; }
    .cart-coupon-input-iv { flex: 1; border: 1px solid #ddd; padding: 8px 12px; font-size: 12px; font-family: Montserrat, sans-serif; outline: none; border-radius: 2px; }
    .cart-coupon-input-iv:focus { border-color: #e96894; }
    .cart-coupon-btn-iv { background: #111; color: white; border: none; padding: 8px 16px; font-size: 12px; font-weight: 600; cursor: pointer; border-radius: 2px; font-family: Montserrat, sans-serif; }
    .cart-coupon-btn-iv:hover { background: #e96894; }
    .cart-divider-iv { height: 1px; background: #f0f0f0; margin: 4px 0 12px; }
    .cart-total-row-iv { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
    .cart-total-label-iv { font-size: 13px; color: #444; }
    .cart-total-amount-iv { font-size: 14px; font-weight: 600; color: #111; }
    .cart-tax-note-iv { font-size: 11px; color: #aaa; line-height: 1.5; margin-bottom: 16px; }
    .cart-checkout-btn-iv { width: 100%; background: #e96894; color: white; border: none; padding: 15px; font-size: 14px; font-weight: 600; font-family: Montserrat, sans-serif; cursor: pointer; letter-spacing: 0.03em; transition: background 0.2s; border-radius: 2px; }
    .cart-checkout-btn-iv:hover { background: #d4547f; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Product Catalog for Demo cart
        const cartProducts = [
            { id: 1, name: "Petaline Pink Cosmos Sharara Set", price: 4590, image: "https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png" },
            { id: 2, name: "Lavish Ajrakh Flare Anarkali Suit Set", price: 4450, image: "https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png" },
            { id: 3, name: "Soundarya Red Anarkali Suit Set", price: 4590, image: "https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png" },
            { id: 4, name: "Veda Morpankh Anarkali Suit Set", price: 4450, image: "https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png" },
            { id: 5, name: "Sitara Glow Anarkali Suit Set", price: 4690, image: "https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png" },
            { id: 6, name: "Dreamy Purple Anarkali Suit Set", price: 3243, image: "https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png" },
            { id: 7, name: "Pistachio Green Anarkali Suit Set", price: 3200, image: "https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png" },
            { id: 8, name: "Tanishi Yellow Rose Suit Set", price: 3450, image: "https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png" }
        ];

        // Cart State
        let cart = [];

        window.addToCart = function(productId) {
            const product = cartProducts.find(p => p.id === productId);
            if (!product) return;
            const existingItem = cart.find(item => item.id === productId);
            
            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({ ...product, quantity: 1 });
            }
            
            updateCart();
            openCart();
        }

        window.updateCart = function() {
            const cartCount = document.getElementById('cartCount');
            const cartCountMobile = document.getElementById('cartCountMobile');
            const cartHeaderCount = document.getElementById('cartHeaderCount');
            const cartItems = document.getElementById('cartItems');
            const cartEmpty = document.getElementById('cartEmpty');
            const cartTotal = document.getElementById('cartTotal');

            if (!cartItems) return;

            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            const totalPrice = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);

            if (cartCount) cartCount.textContent = totalItems;
            if (cartCountMobile) cartCountMobile.textContent = totalItems;
            if (cartHeaderCount) cartHeaderCount.textContent = totalItems;
            if (cartTotal) cartTotal.textContent = `₹${totalPrice.toLocaleString('en-IN')}`;

            if (cart.length === 0) {
                cartEmpty.style.display = 'flex';
                Array.from(cartItems.children).forEach(child => {
                    if (!child.id || child.id !== 'cartEmpty') child.remove();
                });
            } else {
                cartEmpty.style.display = 'none';
                Array.from(cartItems.children).forEach(child => {
                    if (!child.id || child.id !== 'cartEmpty') child.remove();
                });
                cart.forEach(item => {
                    const oldPrice = Math.round(item.price * 1.18);
                    const div = document.createElement('div');
                    div.className = 'cart-item-iv';
                    div.innerHTML = `
                        <img src="${item.image}" alt="${item.name}" class="cart-item-img-iv">
                        <div class="cart-item-info-iv">
                            <p class="cart-item-name-iv">${item.name}</p>
                            <p class="cart-item-size-iv">M</p>
                            <div class="cart-item-prices-iv">
                                <span class="cart-item-price-iv">₹ ${item.price.toLocaleString('en-IN')}</span>
                                <span class="cart-item-old-iv">₹ ${oldPrice.toLocaleString('en-IN')}</span>
                            </div>
                            <div class="cart-item-controls-iv">
                                <div class="cart-qty-wrap-iv">
                                    <button class="cart-qty-btn-iv" onclick="updateQuantity(${item.id}, -1)">−</button>
                                    <span class="cart-qty-num-iv">${item.quantity}</span>
                                    <button class="cart-qty-btn-iv" onclick="updateQuantity(${item.id}, 1)">+</button>
                                </div>
                                <button class="cart-delete-btn-iv" onclick="removeFromCart(${item.id})">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path><path d="M9 6V4h6v2"></path></svg>
                                </button>
                            </div>
                        </div>`;
                    cartItems.appendChild(div);
                });
            }
        }

        window.toggleDiscount = function() {
            var inp = document.getElementById('cartDiscountInput');
            var icon = document.getElementById('discountIcon');
            if (!inp) return;
            var open = inp.style.display === 'flex';
            inp.style.display = open ? 'none' : 'flex';
            icon.innerHTML = open
                ? '<line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line>'
                : '<line x1="5" y1="12" x2="19" y2="12"></line>';
        }

        window.updateQuantity = function(productId, change) {
            const item = cart.find(item => item.id === productId);
            if (item) {
                item.quantity += change;
                if (item.quantity <= 0) {
                    removeFromCart(productId);
                } else {
                    updateCart();
                }
            }
        }

        window.removeFromCart = function(productId) {
            cart = cart.filter(item => item.id !== productId);
            updateCart();
        }

        const cartBtn = document.getElementById('cartBtn');
        const cartBtnMobile = document.getElementById('cartBtnMobile');
        const closeCartBtn = document.getElementById('closeCart');
        const cartSidebar = document.getElementById('cartSidebar');
        const overlay = document.getElementById('overlay');

        window.openCart = function() {
            cartSidebar.classList.add('active');
            overlay.classList.add('active');
        }

        window.closeCart = function() {
            cartSidebar.classList.remove('active');
        }
    });
</script>
