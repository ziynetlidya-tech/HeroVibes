<?php
// Dinamik toplam ürün sayısını çek (hata durumunda 60)
$footer_urun_sayisi = 60;
if (function_exists('get_tum_urunler')) {
    $say = count(get_tum_urunler());
    if ($say > 0) {
        $footer_urun_sayisi = $say;
    }
}
?>

<!-- ======================================================================= -->
<!-- HEROVIBES ALT BİLGİ (FOOTER) - aziynetlidya@gmail.com + e.hanars21@... -->
<!-- ======================================================================= -->
<footer class="site-footer" style="background:#071324; color:#CBD5E1; border-top:3px solid #00C4CC; margin-top:64px; font-size:0.92rem;">
    <div class="container" style="padding:52px 20px 32px;">
        <div class="footer-grid" style="display:grid; grid-template-columns:1.35fr 1fr 1fr 1.15fr; gap:36px; margin-bottom:36px;">

            <!-- 1. SÜTUN: HEROVIBES -->
            <div>
                <h4 style="color:#FFFFFF; font-size:1rem; font-weight:800; letter-spacing:0.6px; margin:0 0 14px;">HEROVIBES</h4>
                <p style="color:#94A3B8; line-height:1.7; margin:0 0 18px;">
                    HeroVibes; görme, işitme, ortopedik ve günlük yaşam kısıtlılığı yaşayan bireylerin bağımsız, özgür ve güvenli bir hayat sürmesini hedefleyen sosyal e-ticaret platformudur.
                </p>
                <div style="display:flex; flex-direction:column; gap:10px;">
                    <div style="display:flex; align-items:center; gap:8px; color:#E2E8F0;">
                        <span aria-hidden="true">📍</span>
                        <span>Ankara, Türkiye</span>
                    </div>
                    <div style="display:flex; align-items:center; gap:8px;">
                        <span aria-hidden="true">✉️</span>
                        <a href="mailto:aziynetlidya@gmail.com" style="color:#00C4CC; text-decoration:none; font-weight:600;">aziynetlidya@gmail.com</a>
                    </div>
                    <div style="display:flex; align-items:center; gap:8px;">
                        <span aria-hidden="true">✉️</span>
                        <a href="mailto:e.hanars21@gmail.com" style="color:#00C4CC; text-decoration:none; font-weight:600;">e.hanars21@gmail.com</a>
                    </div>
                </div>
            </div>

            <!-- 2. SÜTUN: HIZLI MENÜ -->
            <div>
                <h4 style="color:#FFFFFF; font-size:1rem; font-weight:800; letter-spacing:0.6px; margin:0 0 14px;">HIZLI MENÜ</h4>
                <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:10px;">
                    <li><a href="index.php" style="color:#94A3B8; text-decoration:none;">Ana Sayfa</a></li>
                    <li><a href="urunler.php" style="color:#94A3B8; text-decoration:none;">Tüm İnovatif Ürünler (<?= (int)$footer_urun_sayisi ?>)</a></li>
                    <li><a href="ergoterapi-testi.php" style="color:#94A3B8; text-decoration:none;">🩺 Ergoterapi İhtiyaç Testi</a></li>
                    <li><a href="askida-urun.php" style="color:#94A3B8; text-decoration:none;">🤝 Askıda Ürün Havuzu</a></li>
                    <li><a href="sosyal-etki.php" style="color:#94A3B8; text-decoration:none;">🌱 Şeffaf Sosyal Etki Panosu</a></li>
                    <li><a href="blog.php" style="color:#94A3B8; text-decoration:none;">📖 Bağımsız Yaşam Blogu</a></li>
                    <li><a href="canli-destek-odasi.php" style="color:#94A3B8; text-decoration:none;">🤟 Görüntülü İşaret Dili Odası</a></li>
                </ul>
            </div>

            <!-- 3. SÜTUN: STANDARTLAR -->
            <div>
                <h4 style="color:#FFFFFF; font-size:1rem; font-weight:800; letter-spacing:0.6px; margin:0 0 14px;">STANDARTLAR</h4>
                <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:10px; color:#94A3B8;">
                    <li><span style="color:#00C4CC;">✓</span> WCAG 2.1 AA Uyumluluk</li>
                    <li><span style="color:#00C4CC;">✓</span> Ergoterapi Danışma Onayı</li>
                    <li><span style="color:#00C4CC;">✓</span> Braille Kabartmalı Ambalaj</li>
                    <li><span style="color:#00C4CC;">✓</span> Kolay Açılır Kutu Tasarımı</li>
                    <li><span style="color:#00C4CC;">✓</span> Şeffaf Bağış Takip Havuzu</li>
                </ul>
            </div>

            <!-- 4. SÜTUN: ERİŞİLEBİLİR DESTEK -->
            <div>
                <h4 style="color:#FFFFFF; font-size:1rem; font-weight:800; letter-spacing:0.6px; margin:0 0 14px;">ERİŞİLEBİLİR DESTEK</h4>
                <p style="color:#94A3B8; line-height:1.6; margin:0 0 14px;">
                    Görüntülü işaret dili desteği veya tüm sorularınız için doğrudan bize e-posta ile ulaşabilirsiniz.
                </p>
                <div style="display:flex; flex-direction:column; gap:10px;">
                    <a href="mailto:aziynetlidya@gmail.com" style="display:flex; align-items:center; justify-content:center; gap:8px; background:#00C4CC; color:#0A192F; font-weight:800; padding:11px 14px; border-radius:8px; text-decoration:none;">
                        <span aria-hidden="true">✉️</span> aziynetlidya@gmail.com
                    </a>
                    <a href="mailto:e.hanars21@gmail.com" style="display:flex; align-items:center; justify-content:center; gap:8px; background:#00C4CC; color:#0A192F; font-weight:800; padding:11px 14px; border-radius:8px; text-decoration:none;">
                        <span aria-hidden="true">✉️</span> e.hanars21@gmail.com
                    </a>
                    <a href="iletisim.php#isaret-dili" style="display:flex; align-items:center; justify-content:center; gap:8px; background:transparent; color:#FFFFFF; font-weight:700; padding:10px 14px; border-radius:8px; border:1px solid #00C4CC; text-decoration:none;">
                        <span aria-hidden="true">🤟</span> İşaret Dili Randevusu Al
                    </a>
                </div>
            </div>
        </div>

        <!-- Alt Güven Rozetleri & Telif -->
        <div style="border-top:1px solid rgba(255,255,255,0.1); padding-top:22px;">
            <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:14px;">
                <span style="background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.12); color:#E2E8F0; font-size:0.78rem; padding:6px 12px; border-radius:6px;">🔒 256-Bit SSL Güvenli Altyapı</span>
                <span style="background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.12); color:#E2E8F0; font-size:0.78rem; padding:6px 12px; border-radius:6px;">🛡️ 3D Secure Ödeme</span>
                <span style="background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.12); color:#E2E8F0; font-size:0.78rem; padding:6px 12px; border-radius:6px;">♿ %100 Web Erişilebilirliği</span>
                <span style="background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.12); color:#E2E8F0; font-size:0.78rem; padding:6px 12px; border-radius:6px;">📦 Braille Fatura &amp; Hızlı Kargo</span>
            </div>
            <div style="font-size:0.82rem; color:#64748B;">
                &copy; <?= date('Y') ?> <strong style="color:#CBD5E1;">HeroVibes Engelsiz Yaşam Teknolojileri</strong>. Tüm hakları saklıdır.
            </div>
        </div>
    </div>
</footer>

<!-- ======================================================================= -->
<!-- HEROAI DANIŞMAN YÜZEN BUTONU VE WCAG 2.1 AA UYUMLU SOHBET PENCERESİ     -->
<!-- ======================================================================= -->
<button type="button" id="heroai-fab" onclick="toggleHeroAI(true)" aria-label="HeroAI Danışman penceresini aç" aria-expanded="false">
    <span aria-hidden="true">🤖</span>
    <span>HeroAI Danışman</span>
    <span class="heroai-status-dot" aria-hidden="true"></span>
</button>

<div id="heroai-modal" role="dialog" aria-modal="true" aria-labelledby="heroai-title" style="display:none;">
    <div class="heroai-header">
        <div style="display:flex; align-items:center; gap:10px;">
            <div class="heroai-avatar" aria-hidden="true">🤖</div>
            <div>
                <h3 id="heroai-title" style="margin:0; font-size:1rem; font-weight:800; color:#FFFFFF;">HeroAI Ergoterapi Danışmanı</h3>
                <span style="font-size:0.75rem; color:#94A3B8;">Bilgilendirme amaçlıdır &bull; Tıbbi teşhis koymaz</span>
            </div>
        </div>
        <button type="button" class="heroai-close-btn" onclick="toggleHeroAI(false)" aria-label="Sohbeti kapat">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>

    <!-- Hızlı Soru Çipleri (Kompakt, Yatay Kaydırılabilir) -->
    <div class="heroai-quick-bar" aria-label="Hızlı sorular">
        <button type="button" onclick="sendQuickHeroAI('Parkinson el titremesi için hangi ürünü önerirsiniz?')">Parkinson &amp; Tremor</button>
        <button type="button" onclick="sendQuickHeroAI('Akıllı baston fiyatı ne kadar?')">Akıllı Baston Fiyatı</button>
        <button type="button" onclick="sendQuickHeroAI('Banyoda düşmeyi önlemek için ne önerirsiniz?')">Banyo Güvenliği</button>
        <button type="button" onclick="sendQuickHeroAI('Artrit ve kavanoz açma güçlüğü için çözüm var mı?')">Artrit &amp; Kavrama</button>
        <button type="button" onclick="sendQuickHeroAI('Askıda Ürün modeli nasıl çalışır?')">Askıda Ürün</button>
    </div>

    <!-- Mesaj Akışı (Opak, Yüksek Kontrastlı) -->
    <div id="heroai-messages" role="log" aria-live="polite">
        <div class="heroai-msg heroai-msg-bot">
            Merhaba! Ben <strong>HeroAI</strong>. Ergoterapi ev tavsiyeleri, ürün özellikleri ve güncel fiyatlar hakkında sorularınızı yanıtlayabilirim. <em>(Acil tıbbi durumlarda lütfen 112'yi arayın.)</em>
        </div>
    </div>

    <!-- Mesaj Giriş Alanı -->
    <form class="heroai-input-row" onsubmit="event.preventDefault(); sendAIMessage();">
        <label for="ai-user-input" style="position:absolute; width:1px; height:1px; overflow:hidden; clip:rect(0,0,0,0);">HeroAI'a sorunuzu yazın</label>
        <input type="text" id="ai-user-input" placeholder="Ürün, fiyat veya ergoterapi sorusu yazın..." autocomplete="off">
        <button type="submit" id="heroai-send-btn" aria-label="Mesajı gönder">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="22" y1="2" x2="11" y2="13"></line>
                <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
            </svg>
        </button>
    </form>
</div>

<style>
@media (max-width: 960px) {
    .footer-grid {
        grid-template-columns: 1fr 1fr !important;
    }
}
@media (max-width: 600px) {
    .footer-grid {
        grid-template-columns: 1fr !important;
    }
}

#heroai-fab {
    position: fixed;
    right: 22px;
    bottom: 22px;
    z-index: 9990;
    background: #0A192F;
    color: #FFFFFF;
    border: 2px solid #00C4CC;
    border-radius: 999px;
    padding: 12px 20px;
    font-size: 0.95rem;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    box-shadow: 0 10px 28px rgba(0, 196, 204, 0.28);
}
#heroai-fab:hover {
    background: #172A45;
}
.heroai-status-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: #10B981;
    display: inline-block;
}

#heroai-modal {
    position: fixed;
    right: 22px;
    bottom: 22px;
    width: 400px;
    max-width: calc(100vw - 24px);
    height: 580px;
    max-height: calc(100vh - 44px);
    z-index: 10000;
    background: #FFFFFF; /* %100 opak - arka sayfa yazıları kesinlikle görünmez */
    border: 2px solid #00C4CC;
    border-radius: 18px;
    box-shadow: 0 20px 50px rgba(10, 25, 47, 0.35);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}
.heroai-header {
    background: #0A192F;
    color: #FFFFFF;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid rgba(255, 255, 255, 0.12);
}
.heroai-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #00C4CC;
    color: #0A192F;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}
.heroai-close-btn {
    background: rgba(255, 255, 255, 0.12);
    color: #FFFFFF;
    border: 1px solid rgba(255, 255, 255, 0.25);
    border-radius: 8px;
    width: 34px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}
.heroai-close-btn:hover {
    background: #EF4444;
    border-color: #EF4444;
}
.heroai-quick-bar {
    background: #F1F5F9;
    padding: 10px 12px;
    display: flex;
    gap: 6px;
    overflow-x: auto;
    border-bottom: 1px solid #E2E8F0;
    flex-shrink: 0;
}
.heroai-quick-bar button {
    white-space: nowrap;
    background: #FFFFFF;
    color: #0A192F;
    border: 1px solid #CBD5E1;
    border-radius: 999px;
    padding: 6px 11px;
    font-size: 0.78rem;
    font-weight: 700;
    cursor: pointer;
}
.heroai-quick-bar button:hover {
    background: #E0F9FA;
    border-color: #00C4CC;
}
#heroai-messages {
    flex: 1;
    overflow-y: auto;
    padding: 14px;
    background: #F8FAFC;
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.heroai-msg {
    padding: 11px 14px;
    border-radius: 12px;
    font-size: 0.88rem;
    line-height: 1.55;
    max-width: 92%;
    white-space: pre-line;
}
.heroai-msg-bot {
    background: #FFFFFF;
    color: #0F172A;
    border: 1px solid #E2E8F0;
    align-self: flex-start;
}
.heroai-msg-emergency {
    background: #FEF2F2;
    color: #991B1B;
    border: 2px solid #EF4444;
    align-self: flex-start;
    font-weight: 600;
}
.heroai-msg-user {
    background: #0A192F;
    color: #FFFFFF;
    align-self: flex-end;
}
.heroai-products-wrap {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: 8px;
}
.heroai-prod-card {
    display: flex;
    gap: 10px;
    align-items: center;
    background: #F8FAFC;
    border: 1px solid #CBD5E1;
    border-radius: 10px;
    padding: 8px;
}
.heroai-prod-card img {
    width: 48px;
    height: 48px;
    object-fit: cover;
    border-radius: 6px;
    flex-shrink: 0;
}
.heroai-input-row {
    display: flex;
    gap: 8px;
    padding: 12px;
    background: #FFFFFF;
    border-top: 1px solid #E2E8F0;
    flex-shrink: 0;
}
#ai-user-input {
    flex: 1;
    padding: 10px 12px;
    border: 1.5px solid #CBD5E1;
    border-radius: 10px;
    font-size: 0.9rem;
    color: #0F172A;
    background: #FFFFFF;
    outline: none;
}
#ai-user-input:focus {
    border-color: #00C4CC;
    box-shadow: 0 0 0 3px rgba(0, 196, 204, 0.22);
}
#heroai-send-btn {
    background: #00C4CC;
    color: #0A192F;
    border: none;
    border-radius: 10px;
    width: 42px;
    height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    flex-shrink: 0;
}
#heroai-send-btn:hover {
    background: #00ADB5;
}
</style>

<script>
const HEROAI_ENDPOINT = 'api/ai_asistan.php';

function toggleHeroAI(forceState) {
    const modal = document.getElementById('heroai-modal');
    const fab = document.getElementById('heroai-fab');
    if (!modal) return;

    const isOpen = modal.style.display === 'flex';
    const nextOpen = (typeof forceState === 'boolean') ? forceState : !isOpen;

    modal.style.display = nextOpen ? 'flex' : 'none';
    if (fab) {
        fab.style.display = nextOpen ? 'none' : 'inline-flex';
        fab.setAttribute('aria-expanded', nextOpen ? 'true' : 'false');
    }
    if (nextOpen) {
        const input = document.getElementById('ai-user-input');
        if (input) input.focus();
    }
}

// Eski sayfa çağrılarıyla tam uyumluluk için alias
function toggleAiModal(forceState) {
    toggleHeroAI(forceState);
}

function sendQuickHeroAI(text) {
    const input = document.getElementById('ai-user-input');
    if (input) {
        input.value = text;
        sendAIMessage();
    }
}

function appendHeroAIMessage(text, role, products) {
    const box = document.getElementById('heroai-messages');
    if (!box) return null;

    const div = document.createElement('div');
    if (role === 'user') {
        div.className = 'heroai-msg heroai-msg-user';
        div.textContent = text;
    } else {
        div.className = (role === 'emergency') ? 'heroai-msg heroai-msg-emergency' : 'heroai-msg heroai-msg-bot';
        // Güvenli metin basımı + sadece **kalın** biçimlendirmesi
        const escaped = text
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
        div.innerHTML = escaped;

        if (Array.isArray(products) && products.length > 0) {
            const wrap = document.createElement('div');
            wrap.className = 'heroai-products-wrap';
            products.forEach(p => {
                const card = document.createElement('div');
                card.className = 'heroai-prod-card';

                const img = document.createElement('img');
                img.src = p.resim || 'assets/images/hero-banner.jpg';
                img.alt = p.baslik || 'Ürün';
                img.onerror = function() { this.src = 'assets/images/hero-banner.jpg'; };

                const info = document.createElement('div');
                info.style.cssText = 'flex:1; min-width:0;';

                const titleLink = document.createElement('a');
                titleLink.href = p.slug ? ('urun-detay.php?slug=' + encodeURIComponent(p.slug)) : 'urunler.php';
                titleLink.style.cssText = 'display:block; font-weight:700; font-size:0.8rem; color:#0A192F; text-decoration:none; margin-bottom:2px;';
                titleLink.textContent = p.baslik;

                const priceEl = document.createElement('div');
                priceEl.style.cssText = 'font-size:0.8rem; font-weight:800; color:#007C82;';
                priceEl.textContent = p.fiyat_formatli || (Number(p.fiyat).toLocaleString('tr-TR', { minimumFractionDigits: 2 }) + ' TL');

                info.appendChild(titleLink);
                info.appendChild(priceEl);
                card.appendChild(img);
                card.appendChild(info);
                wrap.appendChild(card);
            });
            div.appendChild(wrap);
        }
    }

    box.appendChild(div);
    // Uzun yanıtlarda metnin başlangıcına kaydır (ürün kartlarının en altına atlama)
    div.scrollIntoView({ behavior: 'smooth', block: 'start' });
    return div;
}

function sendAIMessage() {
    const input = document.getElementById('ai-user-input');
    const sendBtn = document.getElementById('heroai-send-btn');
    if (!input) return;

    const text = input.value.trim();
    if (!text) return;

    input.value = '';
    appendHeroAIMessage(text, 'user');

    const loadingEl = appendHeroAIMessage('Yanıt hazırlanıyor...', 'bot');
    if (sendBtn) sendBtn.disabled = true;

    fetch(HEROAI_ENDPOINT, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ message: text })
    })
    .then(r => r.json())
    .then(data => {
        if (loadingEl) loadingEl.remove();
        if (sendBtn) sendBtn.disabled = false;
        const role = (data && data.type === 'emergency') ? 'emergency' : 'bot';
        appendHeroAIMessage(data.reply || 'Şu anda yanıt oluşturulamadı, lütfen tekrar deneyin.', role, data.products || []);
    })
    .catch(() => {
        if (loadingEl) loadingEl.remove();
        if (sendBtn) sendBtn.disabled = false;
        appendHeroAIMessage('Bağlantı sırasında bir sorun oluştu. Doğrudan aziynetlidya@gmail.com veya e.hanars21@gmail.com üzerinden bize ulaşabilirsiniz.', 'bot');
    });
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('heroai-modal');
        if (modal && modal.style.display === 'flex') {
            toggleHeroAI(false);
        }
    }
});
</script>

<!-- Mevcut sitenin ana JS dosyası (sepet, sesli okuma vb.) -->
<script src="assets/js/main.js"></script>
</body>
</html>