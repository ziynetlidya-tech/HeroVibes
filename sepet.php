<?php
$page_title = "Alışveriş Sepeti | HeroVibes";
$active_page = "cart";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container section-padding">
    <div class="section-header">
        <span class="section-badge">ALIŞVERİŞ SEPETİ</span>
        <h1 class="section-title">Sepetim ve Sipariş Özeti</h1>
    </div>

    <!-- Boş Sepet Uyarısı -->
    <div id="empty-cart-message" style="display:none; text-align:center; padding:60px 20px; background:#FFFFFF; border-radius:16px; border:1px solid #E2E8F0; margin-bottom:40px;">
        <div style="font-size:3.5rem; margin-bottom:14px;">🛒</div>
        <h3 style="font-size:1.4rem; color:#0A192F; margin-bottom:8px;">Sepetiniz Henüz Boş</h3>
        <p style="color:#64748B; margin-bottom:24px;">Hayatı kolaylaştıran ergoterapi onaylı ürünlerimizi keşfetmeye hemen başlayın.</p>
        <a href="urunler.php" class="btn btn-accent" style="padding:12px 28px;">
            🛍️ Ürünleri Keşfet
        </a>
    </div>

    <!-- Dolu Sepet İki Kolonlu Grid -->
    <div class="cart-main-grid">
        <!-- Sol: Sepetteki Ürünlerin Listesi -->
        <div style="background:#FFFFFF; border-radius:16px; border:1px solid #E2E8F0; overflow:hidden; box-shadow:var(--shadow-sm);">
            <div style="padding:18px 24px; background:#F8FAFC; border-bottom:1px solid #E2E8F0; font-weight:800; color:#0A192F; font-size:1.05rem;">
                Seçilen Ürünler &amp; Askı Payları
            </div>
            
            <div id="cart-items-container">
                <!-- Javascript (sepet.js) tarafından dinamik doldurulur -->
            </div>

            <!-- Sepet İçi Hızlı Askıda Destek / Özel Tutar Ekleme Şeridi -->
            <div class="cart-askida-strip" style="padding:20px; background:#E0F9FA; border-top:1px dashed #00C4CC; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:14px;">
                <div style="flex:1; min-width:220px;">
                    <strong style="color:#0A192F; font-size:0.98rem; display:flex; align-items:center; gap:6px;">
                        🤝 Sepetinize Askıda Destek Ekleyin
                    </strong>
                    <div style="font-size:0.84rem; color:#475569; margin-top:3px;">
                        İstediğiniz tutarı girerek ihtiyaç sahibi kardeşlerimizin teknoloji fonuna katkıda bulunun.
                    </div>
                </div>
                <div class="cart-askida-controls" style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                    <div style="position:relative; display:inline-flex; align-items:center;">
                        <input type="number" id="cart-custom-askida-amount" min="1" step="1" placeholder="Tutar girin" style="width:130px; padding:10px 32px 10px 12px; border:2px solid #00C4CC; border-radius:8px; font-size:0.95rem; font-weight:700; color:#0A192F; background:#FFFFFF;" onkeydown="if(event.key==='Enter'){handleCartCustomDonation();}">
                        <span style="position:absolute; right:10px; font-weight:700; color:#0A192F; font-size:0.85rem; pointer-events:none;">TL</span>
                    </div>
                    <button type="button" onclick="handleCartCustomDonation()" class="btn btn-accent" style="font-size:0.9rem; padding:10px 18px; font-weight:700; white-space:nowrap;">
                        🤝 Askıya Ekle
                    </button>
                </div>
            </div>
        </div>

        <!-- Sağ: Sipariş Özeti ve Ödeme -->
        <div style="background:#FFFFFF; border-radius:16px; border:1px solid #E2E8F0; padding:24px; box-shadow:var(--shadow-sm);">
            <h3 style="font-size:1.2rem; font-weight:800; color:#0A192F; margin-bottom:20px; padding-bottom:12px; border-bottom:1px solid #E2E8F0;">
                Sipariş Özeti
            </h3>

            <div style="display:flex; justify-content:space-between; margin-bottom:12px; font-size:0.95rem; color:#475569;">
                <span>Ürün Ara Toplamı:</span>
                <strong id="summary-subtotal" style="color:#0A192F;">0,00 TL</strong>
            </div>

            <div style="display:flex; justify-content:space-between; margin-bottom:12px; font-size:0.95rem; color:#475569;">
                <span>Askıda Ürün Katkısı:</span>
                <strong id="summary-donation" style="color:#10B981;">0,00 TL</strong>
            </div>

            <div style="display:flex; justify-content:space-between; margin-bottom:16px; font-size:0.95rem; color:#475569;">
                <span>Kargo Bedeli:</span>
                <strong id="summary-shipping" style="color:#0A192F;">Ücretsiz Kargo</strong>
            </div>

            <div style="border-top:2px solid #E2E8F0; padding-top:16px; margin-top:8px; display:flex; justify-content:space-between; align-items:baseline; margin-bottom:24px;">
                <span style="font-size:1.1rem; font-weight:800; color:#0A192F;">Genel Toplam:</span>
                <span id="summary-total" style="font-size:1.6rem; font-weight:900; color:#0A192F;">0,00 TL</span>
            </div>

            <button type="button" id="btn-checkout" onclick="openCheckoutModal()" class="btn btn-accent" style="width:100%; padding:14px; font-size:1.05rem; justify-content:center;">
                🔒 Güvenli Siparişi Tamamla
            </button>

            <div style="margin-top:18px; display:flex; flex-direction:column; gap:8px; font-size:0.8rem; color:#64748B;">
                <div>✓ 256-Bit SSL ve 3D Secure ile Güvenli Ödeme</div>
                <div>✓ Braille Kabartmalı Fatura &amp; Gizli Ambalaj</div>
                <div>✓ 14 Gün Koşulsuz Ücretsiz İade Garantisi</div>
            </div>
        </div>
    </div>
</div>

<!-- SİPARİŞ TAMAMLAMA MODALI -->
<div id="checkout-modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(10,25,47,0.7); z-index:9999; align-items:center; justify-content:center; padding:20px;">
    <div style="background:#FFFFFF; width:100%; max-width:540px; border-radius:16px; padding:32px; box-shadow:0 20px 40px rgba(0,0,0,0.3); position:relative;">
        <button onclick="closeCheckoutModal()" style="position:absolute; top:16px; right:16px; background:none; border:none; font-size:1.5rem; cursor:pointer;">✕</button>
        
        <div id="modal-form-view">
            <h3 style="font-size:1.35rem; color:#0A192F; font-weight:800; margin-bottom:6px;">Teslimat &amp; Güvenli Ödeme</h3>
            <p style="font-size:0.85rem; color:#64748B; margin-bottom:20px;">Lütfen teslimat ve 3D Secure kart bilgilerinizi giriniz.</p>
            
            <form onsubmit="handleOrderSubmit(event)" style="display:flex; flex-direction:column; gap:12px;">
                <div>
                    <label style="display:block; font-size:0.82rem; font-weight:700; color:#0A192F; margin-bottom:4px;">Adınız Soyadınız</label>
                    <input type="text" id="order-name" required placeholder="Örn: Adınız Soyadınız" style="width:100%; padding:10px; border:1px solid #CBD5E1; border-radius:8px;">
                </div>
                <div>
                    <label style="display:block; font-size:0.82rem; font-weight:700; color:#0A192F; margin-bottom:4px;">Telefon Numaranız</label>
                    <input type="tel" id="order-phone" required placeholder="05XX XXX XX XX" style="width:100%; padding:10px; border:1px solid #CBD5E1; border-radius:8px;">
                </div>
                <div>
                    <label style="display:block; font-size:0.82rem; font-weight:700; color:#0A192F; margin-bottom:4px;">Teslimat Adresi</label>
                    <textarea id="order-address" rows="2" required placeholder="Mahalle, Cadde, Sokak, No, İl/İlçe" style="width:100%; padding:10px; border:1px solid #CBD5E1; border-radius:8px;"></textarea>
                </div>
                <div style="background:#F8FAFC; border:1px solid #E2E8F0; padding:12px; border-radius:8px;">
                    <label style="display:block; font-size:0.82rem; font-weight:700; color:#0A192F; margin-bottom:4px;">Kart Numarası (Simülasyon)</label>
                    <input type="text" placeholder="**** **** **** 4242" value="4543 **** **** 2026" style="width:100%; padding:8px 10px; border:1px solid #CBD5E1; border-radius:6px; margin-bottom:8px;">
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                        <input type="text" placeholder="Son Kul. (AA/YY)" value="12/28" style="padding:8px 10px; border:1px solid #CBD5E1; border-radius:6px;">
                        <input type="text" placeholder="CVC" value="849" style="padding:8px 10px; border:1px solid #CBD5E1; border-radius:6px;">
                    </div>
                </div>
                <button type="submit" class="btn btn-accent" style="width:100%; padding:14px; font-size:1rem; margin-top:8px;">
                    ✓ 3D Secure ile Ödemeyi Onayla
                </button>
            </form>
        </div>

        <div id="modal-success-view" style="display:none; text-align:center; padding:20px 0;">
            <div style="font-size:3.5rem; color:#10B981; margin-bottom:12px;">🎉</div>
            <h3 style="font-size:1.5rem; color:#0A192F; font-weight:800; margin-bottom:8px;">Siparişiniz Başarıyla Alındı!</h3>
            <p style="font-size:0.95rem; color:#475569; margin-bottom:16px;">
                Sipariş Numaranız: <strong id="order-code-text" style="color:var(--accent-hover); font-size:1.15rem;">#HV-2026-8942</strong>
            </p>
            <p style="font-size:0.88rem; color:#64748B; line-height:1.6; margin-bottom:24px;">
                Ürününüz Braille kabartmalı faturası ve kolay açılır ambalajı ile hazırlanmaktadır. Varsa Askıda Ürün bağışınız ihtiyaç sahipleri havuzuna anında aktarılmıştır. Teşekkür ederiz!
            </p>
            <a href="index.php" class="btn btn-accent" style="padding:12px 28px;">
                Ana Sayfaya Dön
            </a>
        </div>
    </div>
</div>

<script>
function openCheckoutModal() {
    const modal = document.getElementById('checkout-modal');
    modal.style.display = 'flex';
}
function closeCheckoutModal() {
    const modal = document.getElementById('checkout-modal');
    modal.style.display = 'none';
}
function handleOrderSubmit(e) {
    e.preventDefault();
    const randCode = 'HV-' + Math.floor(100000 + Math.random() * 900000);
    document.getElementById('order-code-text').innerText = '#' + randCode;
    document.getElementById('modal-form-view').style.display = 'none';
    document.getElementById('modal-success-view').style.display = 'block';

    const cart = getCart();
    const nameInput = document.getElementById('order-name');
    const name = (nameInput && nameInput.value) ? nameInput.value.trim() : 'Gönüllü Destekçi';

    // Sepetteki askıda destekleri veritabanına ve havuza aktar
    cart.forEach(item => {
        if (item.isAskida) {
            fetch('api/bagis_yap.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    tutar: item.price * item.quantity,
                    ad: name,
                    mesaj: 'Sipariş İle Birlikte Askıda Ürün Katkısı'
                })
            }).catch(() => {});
        }
    });

    clearCart();
    if (typeof speakSystemNotification === 'function') {
        speakSystemNotification("Tebrikler! Siparişiniz başarıyla alındı. Sipariş numaranız: " + randCode);
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
