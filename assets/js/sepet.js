/**
 * HeroVibes - Canlı Sepet ve Alışveriş Motoru
 * - Ürün ve Askıda Bağış Ekleme / Çıkarma
 * - Canlı Tutar Hesaplama ve LocalStorage Entegrasyonu
 * - Bildirim (Toast) Sistemi
 */

document.addEventListener('DOMContentLoaded', function () {
    updateCartBadge();
    if (document.getElementById('cart-items-container')) {
        renderCartPage();
    }
});

// 1. Sepet Verilerini Oku
function getCart() {
    try {
        const cart = localStorage.getItem('herovibes_cart');
        return cart ? JSON.parse(cart) : [];
    } catch (e) {
        return [];
    }
}

// 2. Sepet Verilerini Kaydet
function saveCart(cart) {
    localStorage.setItem('herovibes_cart', JSON.stringify(cart));
    updateCartBadge();
}

// 3. Rozeti Güncelle
function updateCartBadge() {
    const cart = getCart();
    const count = cart.reduce((total, item) => total + item.quantity, 0);
    const badge = document.getElementById('cart-count-badge');
    if (badge) {
        badge.innerText = count;
        badge.style.display = count > 0 ? 'inline-block' : 'none';
    }
}

// 4. Sepete Ürün Ekle
function addToCart(id, title, price, image, isAskida = false) {
    const cart = getCart();
    const existingIndex = cart.findIndex(item => item.id == id && item.isAskida == isAskida);

    if (existingIndex > -1) {
        cart[existingIndex].quantity += 1;
    } else {
        cart.push({
            id: id,
            title: title,
            price: parseFloat(price),
            image: image,
            quantity: 1,
            isAskida: isAskida
        });
    }

    saveCart(cart);
    showToast(`"${title}" sepete eklendi!`, 'success');

    // Sesli okuma aktifse bildir
    if (typeof speakSystemNotification === 'function') {
        speakSystemNotification(`${title} sepetinize eklendi.`);
    }
}

// 5. Askıda Bağış Ekle (Sabit veya Kullanıcının Girdiği Özel Tutar)
function addAskidaDonation(amount, title = "Askıda Ürün Dayanışma Payı") {
    amount = parseFloat(amount);
    if (!amount || isNaN(amount) || amount <= 0) {
        showToast('Lütfen geçerli bir destek tutarı giriniz.', 'error');
        return;
    }

    const cart = getCart();
    // Benzersiz ID: tutara göre grupla
    const donationId = 'askida_' + Math.round(amount * 100);
    const formattedAmount = amount.toFixed(2).replace('.', ',');
    const existingIndex = cart.findIndex(item => item.id === donationId);

    if (existingIndex > -1) {
        cart[existingIndex].quantity += 1;
    } else {
        cart.push({
            id: donationId,
            title: `${title} (${formattedAmount} TL)`,
            price: amount,
            image: 'assets/images/hero-banner.jpg',
            quantity: 1,
            isAskida: true
        });
    }

    saveCart(cart);
    showToast(`${formattedAmount} TL tutarındaki Askıda Ürün desteğiniz sepete eklendi. Teşekkür ederiz!`, 'success');

    if (typeof speakSystemNotification === 'function') {
        speakSystemNotification(`${formattedAmount} TL askıda ürün desteği sepetinize eklendi.`);
    }

    if (document.getElementById('cart-items-container')) {
        renderCartPage();
    }
}

// 5.1. Sepet Sayfası Özel Tutar Giriş İşleyicisi
function handleCartCustomDonation() {
    const input = document.getElementById('cart-custom-askida-amount');
    if (!input) return;

    const val = parseFloat(input.value);
    if (!val || isNaN(val) || val <= 0) {
        showToast('Lütfen geçerli bir tutar giriniz (Örn: 50, 100, 250 TL).', 'error');
        input.focus();
        return;
    }

    addAskidaDonation(val, 'Askıda Ürün Özel Katkısı');
    input.value = '';
}

// 6. Sepetten Çıkar
function removeFromCart(id, isAskida = false) {
    let cart = getCart();
    cart = cart.filter(item => !(item.id == id && item.isAskida == isAskida));
    saveCart(cart);
    if (document.getElementById('cart-items-container')) {
        renderCartPage();
    }
    showToast('Ürün sepetten kaldırıldı.', 'info');
}

// 7. Adet Güncelle
function updateQuantity(id, delta, isAskida = false) {
    const cart = getCart();
    const item = cart.find(item => item.id == id && item.isAskida == isAskida);
    if (item) {
        item.quantity += delta;
        if (item.quantity <= 0) {
            removeFromCart(id, isAskida);
            return;
        }
        saveCart(cart);
        if (document.getElementById('cart-items-container')) {
            renderCartPage();
        }
    }
}

// 8. Sepeti Temizle
function clearCart() {
    localStorage.removeItem('herovibes_cart');
    updateCartBadge();
    if (document.getElementById('cart-items-container')) {
        renderCartPage();
    }
}

// 9. Sepet Sayfasını Oluştur (sepet.php)
function renderCartPage() {
    const container = document.getElementById('cart-items-container');
    const summarySubtotal = document.getElementById('summary-subtotal');
    const summaryDonation = document.getElementById('summary-donation');
    const summaryShipping = document.getElementById('summary-shipping');
    const summaryTotal = document.getElementById('summary-total');
    const emptyBox = document.getElementById('empty-cart-message');
    const checkoutBtn = document.getElementById('btn-checkout');

    if (!container) return;

    const cart = getCart();

    if (cart.length === 0) {
        container.innerHTML = '';
        if (emptyBox) emptyBox.style.display = 'block';
        if (checkoutBtn) checkoutBtn.disabled = true;
        if (summarySubtotal) summarySubtotal.innerText = '0,00 TL';
        if (summaryDonation) summaryDonation.innerText = '0,00 TL';
        if (summaryShipping) summaryShipping.innerText = '0,00 TL';
        if (summaryTotal) summaryTotal.innerText = '0,00 TL';
        return;
    }

    if (emptyBox) emptyBox.style.display = 'none';
    if (checkoutBtn) checkoutBtn.disabled = false;

    let html = '';
    let subtotal = 0;
    let totalDonation = 0;

    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        if (item.isAskida) {
            totalDonation += itemTotal;
        } else {
            subtotal += itemTotal;
        }

        html += `
            <div class="cart-item-row" style="display:flex; align-items:center; justify-content:space-between; padding:16px; border-bottom:1px solid #E2E8F0; gap:16px;">
                <div style="display:flex; align-items:center; gap:14px; flex:1;">
                    <img src="${item.image}" alt="${item.title}" style="width:64px; height:64px; object-fit:cover; border-radius:8px; border:1px solid #E2E8F0;">
                    <div>
                        <h4 style="font-size:1rem; color:#0A192F; margin-bottom:4px;">
                            ${item.isAskida ? '<span style="background:#00C4CC; color:#0A192F; font-size:0.75rem; padding:2px 6px; border-radius:4px; font-weight:700; margin-right:6px;">ASKIDA</span>' : ''}
                            ${item.title}
                        </h4>
                        <div style="font-size:0.9rem; color:#64748B;">Birim Fiyat: <strong>${item.price.toFixed(2)} TL</strong></div>
                    </div>
                </div>
                <div style="display:flex; align-items:center; gap:10px;">
                    <button onclick="updateQuantity('${item.id}', -1, ${item.isAskida})" class="a11y-btn" style="width:30px; height:30px; padding:0; justify-content:center; background:#E2E8F0; color:#0F172A;">-</button>
                    <span style="font-weight:700; min-width:24px; text-align:center;">${item.quantity}</span>
                    <button onclick="updateQuantity('${item.id}', 1, ${item.isAskida})" class="a11y-btn" style="width:30px; height:30px; padding:0; justify-content:center; background:#E2E8F0; color:#0F172A;">+</button>
                </div>
                <div style="font-size:1.1rem; font-weight:800; color:#0A192F; min-width:110px; text-align:right;">
                    ${itemTotal.toFixed(2)} TL
                </div>
                <button onclick="removeFromCart('${item.id}', ${item.isAskida})" title="Kaldır" style="background:none; border:none; color:#EF4444; cursor:pointer; font-size:1.2rem; padding:4px;">
                    🗑️
                </button>
            </div>
        `;
    });

    container.innerHTML = html;

    // Kargo Hesaplama (500 TL üzeri kargo bedava, sadece bağış varsa kargo 0)
    let shipping = 0;
    if (subtotal > 0 && subtotal < 500) {
        shipping = 39.90;
    }

    const grandTotal = subtotal + totalDonation + shipping;

    if (summarySubtotal) summarySubtotal.innerText = subtotal.toFixed(2) + ' TL';
    if (summaryDonation) summaryDonation.innerText = totalDonation.toFixed(2) + ' TL';
    if (summaryShipping) summaryShipping.innerText = shipping === 0 ? 'Ücretsiz Kargo' : shipping.toFixed(2) + ' TL';
    if (summaryTotal) summaryTotal.innerText = grandTotal.toFixed(2) + ' TL';
}

// 10. Bildirim Balonu (Toast Notification)
function showToast(message, type = 'info') {
    let toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toast-container';
        toastContainer.style.position = 'fixed';
        toastContainer.style.bottom = '24px';
        toastContainer.style.right = '24px';
        toastContainer.style.zIndex = '99999';
        toastContainer.style.display = 'flex';
        toastContainer.style.flexDirection = 'column';
        toastContainer.style.gap = '10px';
        document.body.appendChild(toastContainer);
    }

    const toast = document.createElement('div');
    toast.style.background = '#0A192F';
    toast.style.color = '#FFFFFF';
    toast.style.padding = '12px 20px';
    toast.style.borderRadius = '8px';
    toast.style.boxShadow = '0 10px 25px rgba(0,0,0,0.2)';
    toast.style.borderLeft = type === 'success' ? '4px solid #10B981' : '4px solid #00C4CC';
    toast.style.fontSize = '0.92rem';
    toast.style.fontWeight = '600';
    toast.style.maxWidth = '360px';
    toast.style.transition = 'all 0.3s ease';
    toast.innerText = message;

    toastContainer.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(10px)';
        setTimeout(() => toast.remove(), 300);
    }, 3500);
}
