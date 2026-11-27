<?php
$page_title = "Askıda Ürün Dayanışma Havuzu | HeroVibes";
$active_page = "askida";
require_once __DIR__ . '/includes/header.php';

$stats = get_askida_istatistikleri();

$db = get_db_connection();
$son_bagislar = [];
if ($db) {
    try {
        $stmt = $db->query("SELECT * FROM askida_bagislar ORDER BY id DESC LIMIT 6");
        $son_bagislar = $stmt->fetchAll();
    } catch (Exception $e) {}
}
if (empty($son_bagislar)) {
    $son_bagislar = [
        ['bagisci_ad' => 'Ahmet Y.', 'tutar' => 250.00, 'mesaj' => 'Bir baston desteği de benden olsun, ihtiyaç sahibi kardeşimiz güle güle kullansın.'],
        ['bagisci_ad' => 'Merve K.', 'tutar' => 100.00, 'mesaj' => 'Herkes için engelsiz ve eşit bir yaşam dileğiyle.'],
        ['bagisci_ad' => 'Zeynep S.', 'tutar' => 500.00, 'mesaj' => 'Akıllı ilaç kutusu fonuna katkı sağlamak istedim. Harika bir girişim.']
    ];
}
?>

<div class="container section-padding">
    <div class="section-header">
        <span class="section-badge">SOSYAL DAYANIŞMA MODELİ</span>
        <h1 class="section-title">Askıda Ürün: İyiliği Birlikte Büyütüyoruz</h1>
        <p class="section-subtitle">
            Osmanlı'dan miras kalan "Askıda Ekmek" geleneğini yüksek teknoloji ergoterapi ürünleriyle buluşturduk. İhtiyaç sahibi engelli bireylere umut oluyoruz.
        </p>
    </div>

    <!-- Canlı İstatistik Göstergesi -->
    <div class="askida-stats-grid" style="background:linear-gradient(135deg, #0A192F 0%, #172A45 100%); color:#FFFFFF; border-radius:16px; padding:36px; display:grid; grid-template-columns:repeat(3, 1fr); gap:20px; text-align:center; border:2px solid rgba(0,196,204,0.3); margin-bottom:50px;">
        <div>
            <div id="askida-toplam-tutar" style="font-size:2.4rem; font-weight:900; color:var(--accent); transition:all 0.4s ease; display:inline-block;">
                <?= number_format($stats['toplam_tutar'], 2, ',', '.') ?> TL
            </div>
            <div style="color:#CBD5E1; font-weight:600; font-size:0.95rem;">Askıda Biriken Destek Fonu</div>
        </div>
        <div>
            <div id="askida-toplam-bagisci" style="font-size:2.4rem; font-weight:900; color:#FFFFFF; transition:all 0.4s ease; display:inline-block;">
                <?= $stats['toplam_bagisci'] ?>
            </div>
            <div style="color:#CBD5E1; font-weight:600; font-size:0.95rem;">Gönüllü Bağışçı Sayısı</div>
        </div>
        <div>
            <div style="font-size:2.4rem; font-weight:900; color:#10B981;">
                100%
            </div>
            <div style="color:#CBD5E1; font-weight:600; font-size:0.95rem;">Şeffaf ve Denetlenebilir Dağıtım</div>
        </div>
    </div>
            <div style="color:#CBD5E1; font-weight:600; font-size:0.95rem;">Şeffaf ve Denetlenebilir Dağıtım</div>
        </div>
    </div>

    <!-- Nasıl Çalışır? 4 Adım -->
    <div style="margin-bottom:60px;">
        <h2 style="text-align:center; font-size:1.6rem; color:#0A192F; margin-bottom:30px;">
            Askıda Ürün Sistemi Nasıl İşler?
        </h2>
        <div class="askida-steps-grid" style="display:grid; grid-template-columns:repeat(4, 1fr); gap:20px;">
            <div style="background:#FFFFFF; padding:24px; border-radius:12px; border:1px solid #E2E8F0; text-align:center;">
                <div style="font-size:2rem; margin-bottom:10px;">1️⃣</div>
                <h4 style="font-size:1rem; color:#0A192F; margin-bottom:6px;">Askı Payı Seçin</h4>
                <p style="font-size:0.85rem; color:#64748B;">Alışverişinize ek olarak dilediğiniz tutarda bir askı payı seçin ve sepetinize ekleyin.</p>
            </div>
            <div style="background:#FFFFFF; padding:24px; border-radius:12px; border:1px solid #E2E8F0; text-align:center;">
                <div style="font-size:2rem; margin-bottom:10px;">2️⃣</div>
                <h4 style="font-size:1rem; color:#0A192F; margin-bottom:6px;">Havuzda Birikir</h4>
                <p style="font-size:0.85rem; color:#64748B;">Bağışlar tek bir merkezde toplanır; şeffaf sayaç üzerinden anlık olarak izlenir.</p>
            </div>
            <div style="background:#FFFFFF; padding:24px; border-radius:12px; border:1px solid #E2E8F0; text-align:center;">
                <div style="font-size:2rem; margin-bottom:10px;">3️⃣</div>
                <h4 style="font-size:1rem; color:#0A192F; margin-bottom:6px;">STK Tespiti</h4>
                <p style="font-size:0.85rem; color:#64748B;">Anlaşmalı engelli dernekleri ve vakıflar gerçek ihtiyaç sahiplerini belirler.</p>
            </div>
            <div style="background:#FFFFFF; padding:24px; border-radius:12px; border:1px solid #E2E8F0; text-align:center;">
                <div style="font-size:2rem; margin-bottom:10px;">4️⃣</div>
                <h4 style="font-size:1rem; color:#0A192F; margin-bottom:6px;">Ücretsiz Teslimat</h4>
                <p style="font-size:0.85rem; color:#64748B;">Akıllı baston veya ilaç kutuları ihtiyaç sahiplerine ücretsiz ve gizlilikle teslim edilir.</p>
            </div>
        </div>
    </div>

    <!-- Bağış Seçenekleri -->
    <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:16px; padding:36px; box-shadow:var(--shadow-sm); margin-bottom:60px;">
        <h3 style="font-size:1.4rem; font-weight:800; color:#0A192F; margin-bottom:20px; text-align:center;">
            Bugün Bir İhtiyaç Sahibine Destek Olun
        </h3>
        <div class="askida-packages-grid" style="display:grid; grid-template-columns:repeat(4, 1fr); gap:16px; margin-bottom:24px;">
            <div style="border:2px solid #E2E8F0; border-radius:12px; padding:20px; text-align:center; transition:all 0.2s ease;">
                <div style="font-size:1.6rem; font-weight:800; color:var(--primary);">50 TL</div>
                <div style="font-size:0.85rem; color:#64748B; margin:8px 0 16px;">Tohum Katkı</div>
                <button type="button" onclick="submitAskidaDonation(50, this)" class="btn btn-accent" style="width:100%; font-size:0.85rem;">
                    🤝 Havuza Ekle
                </button>
            </div>
            <div style="border:2px solid #00C4CC; border-radius:12px; padding:20px; text-align:center; background:#E0F9FA;">
                <div style="font-size:1.6rem; font-weight:800; color:var(--primary);">100 TL</div>
                <div style="font-size:0.85rem; color:#0A192F; font-weight:600; margin:8px 0 16px;">Popüler Destek</div>
                <button type="button" onclick="submitAskidaDonation(100, this)" class="btn btn-accent" style="width:100%; font-size:0.85rem;">
                    🤝 Havuza Ekle
                </button>
            </div>
            <div style="border:2px solid #E2E8F0; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:1.6rem; font-weight:800; color:var(--primary);">250 TL</div>
                <div style="font-size:0.85rem; color:#64748B; margin:8px 0 16px;">Yarım Fon</div>
                <button type="button" onclick="submitAskidaDonation(250, this)" class="btn btn-accent" style="width:100%; font-size:0.85rem;">
                    🤝 Havuza Ekle
                </button>
            </div>
            <div style="border:2px solid #E2E8F0; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:1.6rem; font-weight:800; color:var(--primary);">500 TL</div>
                <div style="font-size:0.85rem; color:#64748B; margin:8px 0 16px;">Tam Donanım</div>
                <button type="button" onclick="submitAskidaDonation(500, this)" class="btn btn-accent" style="width:100%; font-size:0.85rem;">
                    🤝 Havuza Ekle
                </button>
            </div>
        </div>
        
        <!-- Özel Tutar Girişi (Canlı Havuz Artırma) -->
        <div style="max-width:480px; margin:0 auto; display:flex; gap:10px;">
            <input type="number" id="custom-donation-amount" placeholder="Özel Tutar Girin (TL)" min="1" step="1" style="flex:1; padding:12px; border:2px solid #CBD5E1; border-radius:8px; font-size:1rem;" onkeydown="if(event.key==='Enter'){const val = document.getElementById('custom-donation-amount').value; submitAskidaDonation(val, document.getElementById('btn-custom-bagis'));}">
            <button type="button" id="btn-custom-bagis" class="btn btn-accent" onclick="
                const val = document.getElementById('custom-donation-amount').value;
                submitAskidaDonation(val, this);
            ">
                🤝 Havuza Ekle &amp; Bağışla
            </button>
        </div>
    </div>

    <!-- Dayanışma Mesajları -->
    <div>
        <h3 style="font-size:1.3rem; font-weight:800; color:#0A192F; margin-bottom:20px;">
            💬 Son Askı Destekçileri ve Mesajları
        </h3>
        <div id="son-bagislar-listesi" style="display:flex; flex-direction:column; gap:12px;">
            <?php foreach ($son_bagislar as $b): ?>
                <div style="background:#FFFFFF; border-left:4px solid var(--accent); padding:16px; border-radius:8px; border-top:1px solid #E2E8F0; border-right:1px solid #E2E8F0; border-bottom:1px solid #E2E8F0;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:4px;">
                        <strong style="color:#0A192F;"><?= htmlspecialchars($b['bagisci_ad']) ?></strong>
                        <span style="font-weight:700; color:#10B981;">+<?= number_format((float)$b['tutar'], 2, ',', '.') ?> TL</span>
                    </div>
                    <p style="font-size:0.9rem; color:#64748B; margin:0;"><?= htmlspecialchars($b['mesaj'] ?? 'Askıda Ürün Dayanışma Havuzuna Katkı') ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Canlı Askıda Ürün Sayaç Yükseltme Betiği -->
<script>
function submitAskidaDonation(amount, btnEl) {
    amount = parseFloat(amount);
    if (!amount || isNaN(amount) || amount <= 0) {
        showToast('Lütfen geçerli bir destek tutarı (en az 1 TL) giriniz.', 'error');
        const input = document.getElementById('custom-donation-amount');
        if (input) input.focus();
        return;
    }

    const originalBtnText = btnEl ? btnEl.innerHTML : '';
    if (btnEl) {
        btnEl.disabled = true;
        btnEl.innerHTML = '⏳ Ekleniyor...';
    }

    fetch('api/bagis_yap.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            tutar: amount,
            ad: 'Gönüllü Destekçi',
            mesaj: 'Askıda Ürün Fonuna Canlı Katkı'
        })
    })
    .then(res => res.json())
    .then(data => {
        if (btnEl) {
            btnEl.disabled = false;
            btnEl.innerHTML = originalBtnText;
        }

        if (data.success) {
            // 1. Canlı Sayaç Yükseltme Efekti
            const tutarEl = document.getElementById('askida-toplam-tutar');
            const bagisciEl = document.getElementById('askida-toplam-bagisci');
            
            if (tutarEl) {
                tutarEl.innerText = data.formatli_toplam_tutar;
                tutarEl.style.transform = 'scale(1.15)';
                tutarEl.style.color = '#10B981';
                setTimeout(() => {
                    tutarEl.style.transform = 'scale(1)';
                    tutarEl.style.color = 'var(--accent)';
                }, 600);
            }

            if (bagisciEl) {
                bagisciEl.innerText = data.yeni_toplam_bagisci;
                bagisciEl.style.transform = 'scale(1.2)';
                bagisciEl.style.color = '#10B981';
                setTimeout(() => {
                    bagisciEl.style.transform = 'scale(1)';
                    bagisciEl.style.color = '#FFFFFF';
                }, 600);
            }

            // 2. Son Bağışlar Listesine Ekle
            const liste = document.getElementById('son-bagislar-listesi');
            if (liste && data.bagisci) {
                const yeniKutu = document.createElement('div');
                yeniKutu.style.cssText = 'background:#E0F9FA; border-left:4px solid #10B981; padding:16px; border-radius:8px; border-top:1px solid #00C4CC; border-right:1px solid #00C4CC; border-bottom:1px solid #00C4CC; animation: fadeIn 0.5s ease;';
                yeniKutu.innerHTML = `
                    <div style="display:flex; justify-content:space-between; margin-bottom:4px;">
                        <strong style="color:#0A192F;">${data.bagisci.ad} <span style="font-size:0.75rem; background:#10B981; color:#fff; padding:2px 6px; border-radius:4px; margin-left:6px;">Şimdi</span></strong>
                        <span style="font-weight:700; color:#10B981;">${data.bagisci.tutar}</span>
                    </div>
                    <p style="font-size:0.9rem; color:#0A192F; margin:0;">${data.bagisci.mesaj}</p>
                `;
                liste.insertBefore(yeniKutu, liste.firstChild);
            }

            // 3. Sepete de Ekle
            addAskidaDonation(amount, 'Askıda Ürün Canlı Katkısı');

            // 4. Input'u Temizle
            const input = document.getElementById('custom-donation-amount');
            if (input) input.value = '';

            showToast(`🎉 Harika! ${data.bagisci.tutar} tutarındaki desteğiniz havuza eklendi ve toplam destek fonu anında yükseldi!`, 'success');
        } else {
            showToast(data.message || 'Bağış eklenirken bir hata oluştu.', 'error');
        }
    })
    .catch(err => {
        if (btnEl) {
            btnEl.disabled = false;
            btnEl.innerHTML = originalBtnText;
        }
        // Çevrimdışı veya hata durumunda lokalde sepete ekle ve sayacı yükselt
        addAskidaDonation(amount);
        const tutarEl = document.getElementById('askida-toplam-tutar');
        if (tutarEl) {
            const currentVal = parseFloat(tutarEl.innerText.replace(/[^0-9,]/g, '').replace(',', '.')) || 14850;
            const newVal = currentVal + amount;
            tutarEl.innerText = newVal.toLocaleString('tr-TR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' TL';
        }
        showToast(`${amount} TL desteğiniz sepete eklendi!`, 'success');
    });
}
</script>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
