<?php
$page_title = "HeroVibes | Engelsiz Yaşam E-Ticaret Platformu";
$active_page = "home";
require_once __DIR__ . '/includes/header.php';

$tum_urunler = get_tum_urunler();
$toplam_urun_sayisi = count($tum_urunler);
$urunler = array_slice($tum_urunler, 0, 8);
$askida_stats = get_askida_istatistikleri();
?>

<!-- 1. HERO ALANI -->
<section class="hero-section">
    <div class="container hero-grid">
        <div class="hero-content">
            <div class="hero-badge" data-sesli="Erişilebilir Yaşam Teknolojileri">
                <span>✨</span> %100 ERİŞİLEBİLİR VE ERGOTERAPİ ONAYLI
            </div>
            <h1 class="hero-title" data-sesli="Engelleri Kaldıran Alışveriş Deneyimi. Hayatı bağımsız yaşamak herkesin hakkı.">
                Engelleri Kaldıran <span>Alışveriş</span> Deneyimi
            </h1>
            <p class="hero-lead" data-sesli="HeroVibes; görme, işitme, ortopedik ve günlük yaşam kısıtlılığı yaşayan bireyler için ergoterapi onaylı akıllı ürünler ve dayanışmayı büyüten Askıda Ürün modeli sunar.">
                Hayatı bağımsız, özgür ve güvenle yaşamak herkesin hakkı. Yenilikçi destekleyici teknolojiler ve toplum dayanışmasını buluşturan platformumuza hoş geldiniz.
            </p>
            <div class="hero-cta-group">
                <a href="urunler.php" class="btn btn-accent" data-sesli="Ürünleri Keşfet Butonu">
                    🛍️ Ürünleri Keşfet
                </a>
                <a href="askida-urun.php" class="btn btn-outline-light" data-sesli="Askıda Ürün Bağışı Yap Butonu">
                    🤝 Askıda Ürün Modeli
                </a>
            </div>
        </div>
        <div class="hero-banner-box">
            <img src="assets/images/hero-banner.jpg" alt="HeroVibes Engelsiz Yaşam Teknolojileri" data-sesli="HeroVibes Ana Sayfa Görseli: Engelsiz yaşam teknolojileri ile bağımsız ve mutlu bir hayat.">
        </div>
    </div>
</section>

<!-- 2. GÜVEN VE HİZMET BANTLARI (TRUST STRIP) -->
<section class="trust-strip">
    <div class="container">
        <div class="trust-grid">
            <div class="trust-item" data-sesli="Ergoterapi Onaylı Ürünler. Tüm ürünlerimiz uzman fizyoterapistler ve ergoterapistler tarafından test edilmiştir.">
                <div class="trust-icon">🩺</div>
                <div class="trust-info">
                    <h4>Ergoterapi Onaylı</h4>
                    <p>Klinik test edilmiş ergonomi</p>
                </div>
            </div>
            <div class="trust-item" data-sesli="Braille ve Kolay Açılır Kutu. Ambalajlarımız kabartma Braille alfabeli ve fermuarlı şeritlidir.">
                <div class="trust-icon">📦</div>
                <div class="trust-info">
                    <h4>Erişilebilir Paketleme</h4>
                    <p>Braille fatura ve kolay açılır kutu</p>
                </div>
            </div>
            <div class="trust-item" data-sesli="İşaret Diliyle Canlı Destek. İşitme engelli kullanıcılarımız için görüntülü tercüman desteği.">
                <div class="trust-icon">🤟</div>
                <div class="trust-info">
                    <h4>İşaret Dili Desteği</h4>
                    <p>Görüntülü uzman danışman</p>
                </div>
            </div>
            <div class="trust-item" data-sesli="Yüzde Yüz WCAG 2.1 AA Uyumluluk. Sesli ekran okuyucu ve yüksek kontrast standartları.">
                <div class="trust-icon">♿</div>
                <div class="trust-info">
                    <h4>WCAG 2.1 AA Uyumlu</h4>
                    <p>Yüksek kontrast ve sesli asistan</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. İNOVATİF ÜRÜNLER VİTRİNİ -->
<section class="section-padding">
    <div class="container">
        <div class="section-header">
            <span class="section-badge" data-sesli="İnovatif Çözümler">ÜRÜN VİTRİNİ</span>
            <h2 class="section-title" data-sesli="Bağımsız Yaşamı Güçlendiren İnovatif Çözümler">
                Bağımsız Yaşamı Güçlendiren Çözümler
            </h2>
            <p class="section-subtitle" data-sesli="Görme, işitme, hareket ve günlük yaşamı kolaylaştıran ergoterapi onaylı ürünlerimizi inceleyin.">
                Her detayı evrensel tasarım ve erişilebilirlik ilkeleri doğrultusunda titizlikle tasarlandı.
            </p>
        </div>

        <div class="product-grid">
            <?php foreach ($urunler as $u): ?>
                <?php
                $js_title = htmlspecialchars(json_encode($u['baslik'], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                $js_img = htmlspecialchars(json_encode($u['resim'], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                ?>
                <div class="product-card">
                    <div class="product-img-box">
                        <img src="<?= htmlspecialchars($u['resim'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($u['baslik'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy" onerror="this.src='assets/images/hero-banner.jpg'">
                        <span class="badge-tag"><?= htmlspecialchars($u['kategori'], ENT_QUOTES, 'UTF-8') ?></span>
                        <?php if (!empty($u['ergoterapi_onay'])): ?>
                            <span class="badge-verified">✓ Onaylı</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-body">
                        <span class="product-category"><?= htmlspecialchars($u['kategori'], ENT_QUOTES, 'UTF-8') ?></span>
                        <a href="urun-detay.php?slug=<?= urlencode($u['slug']) ?>" class="product-title" data-sesli="<?= htmlspecialchars($u['baslik'], ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($u['baslik'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                        <p class="product-desc" data-sesli="<?= htmlspecialchars($u['ozet'], ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($u['ozet'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <div class="product-features-mini">
                            <?php if (!empty($u['braille_destegi'])): ?>
                                <span class="feature-pill">⠃ Braille</span>
                            <?php endif; ?>
                            <span class="feature-pill">⚡ Ergoterapi</span>
                            <span class="feature-pill">🛡️ 2 Yıl Garanti</span>
                        </div>

                        <div class="product-footer">
                            <div class="price-box">
                                <?php if (!empty($u['eski_fiyat'])): ?>
                                    <span class="old-price"><?= number_format((float)$u['eski_fiyat'], 2, ',', '.') ?> TL</span>
                                <?php endif; ?>
                                <span class="current-price" data-sesli="<?= number_format((float)$u['fiyat'], 2, ',', '.') ?> Türk Lirası">
                                    <?= number_format((float)$u['fiyat'], 2, ',', '.') ?> TL
                                </span>
                            </div>
                            <button type="button" class="btn-card-action" onclick="addToCart(<?= (int)$u['id'] ?>, <?= $js_title ?>, <?= (float)$u['fiyat'] ?>, <?= $js_img ?>)" aria-label="<?= htmlspecialchars($u['baslik'], ENT_QUOTES, 'UTF-8') ?> sepete ekle">
                                🛒 Ekle
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center; margin-top:36px; display:flex; justify-content:center; gap:16px; flex-wrap:wrap;">
            <a href="urunler.php" class="btn btn-accent" style="padding:14px 32px; font-size:1.05rem;">
                Tüm Ürün Kataloğunu Görüntüle (<?= $toplam_urun_sayisi ?> Ürün) →
            </a>
        </div>
    </div>
</section>

<!-- 3.1. ERGOTERAPİ İHTİYAÇ TESTİ VE HEROAI DANIŞMAN VİTRİNİ -->
<section style="background:#F1F5F9; padding:50px 0; border-top:1px solid #E2E8F0; border-bottom:1px solid #E2E8F0;">
    <div class="container">
        <div style="display:grid; grid-template-columns:1.1fr 1fr; gap:32px; align-items:center;" class="about-grid consultation-grid">
            <div style="background:#FFFFFF; border-radius:16px; padding:32px; border:2px solid #00C4CC; box-shadow:var(--shadow-sm);">
                <span style="background:#E0F9FA; color:#0A192F; font-size:0.75rem; font-weight:800; padding:4px 10px; border-radius:4px; letter-spacing:1px;">
                    KLİNİK ERGOTERAPİ SİHİRBAZI
                </span>
                <h3 style="font-size:1.45rem; font-weight:800; color:#0A192F; margin:10px 0 8px;">
                    Hangi Ürünün Size Uygun Olduğundan Emin Değil Misiniz?
                </h3>
                <p style="font-size:0.92rem; color:#64748B; line-height:1.6; margin-bottom:20px;">
                    Uzm. Ergoterapist Ziynet Lidya Akbal'ın hazırladığı 4 adımlı kısa testi çözerek, ihtiyaç alanınıza ve günlük yaşam zorluklarınıza en uygun kişisel bağımsız yaşam paketini hemen keşfedin.
                </p>
                <a href="ergoterapi-testi.php" class="btn btn-accent" style="padding:12px 24px;">
                    🩺 4 Adımda İhtiyaç Testini Başlat →
                </a>
            </div>

            <div style="background:linear-gradient(135deg, #0A192F 0%, #172A45 100%); color:#FFFFFF; border-radius:16px; padding:32px; border:2px solid rgba(0,196,204,0.4); box-shadow:var(--shadow-md);">
                <span style="background:rgba(0,196,204,0.25); color:#00FFFF; font-size:0.75rem; font-weight:800; padding:4px 10px; border-radius:4px; letter-spacing:1px;">
                    HEROAI UZMAN DANIŞMAN
                </span>
                <h3 style="font-size:1.45rem; font-weight:800; margin:10px 0 8px;">
                    🤖 Hastalık, Yaşam Tavsiyesi &amp; Ürün Danışmanı
                </h3>
                <p style="font-size:0.92rem; color:#CBD5E1; line-height:1.6; margin-bottom:20px;">
                    Parkinson, Alzheimer, tremor, artrit, görme veya işitme kısıtlılıklarında bilimsel ergoterapi ev tavsiyeleri alın, merak ettiğiniz ürünün özelliklerini anında öğrenin.
                </p>
                <button type="button" onclick="openHeroAIChat()" class="btn btn-accent" style="padding:12px 24px;">
                    💬 HeroAI ile Hemen Konuş →
                </button>
            </div>
        </div>
    </div>
</section>

<!-- 4. ASKIDA ÜRÜN ÇAĞRISI (SOLIDARITY BANNER) -->
<section class="container">
    <div class="askida-banner">
        <div class="askida-content">
            <span style="background:rgba(0,196,204,0.3); color:#FFFFFF; padding:4px 10px; border-radius:4px; font-weight:800; font-size:0.8rem; letter-spacing:1px;">TOPLUMSAL DAYANIŞMA</span>
            <h3 data-sesli="Askıda Ürün Modeli: İhtiyaç Sahibi Bir Hayata Dokunun">Askıda Ürün Modeli: Bir Hayata Dokunun</h3>
            <p data-sesli="Sepetinize ekleyeceğiniz küçük bir askı payı ile maddi imkanı yetersiz engelli bireylerin akıllı baston veya ilaç kutularına ücretsiz ulaşmasını sağlayabilirsiniz.">
                HeroVibes olarak Osmanlı'dan günümüze gelen askıda dayanışma geleneğini modern e-ticarete taşıdık. Havuzda toplanan her katkı, anlaşmalı sivil toplum kuruluşları aracılığıyla gerçek ihtiyaç sahiplerine ergoterapi ürünü olarak ulaştırılır.
            </p>
            <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <button type="button" onclick="addAskidaDonation(50)" class="btn btn-accent" style="font-size:0.9rem;">
                    + 50 TL Askıya Bırak
                </button>
                <button type="button" onclick="addAskidaDonation(100)" class="btn btn-accent" style="font-size:0.9rem;">
                    + 100 TL Askıya Bırak
                </button>
                <a href="askida-urun.php" class="btn btn-outline-light" style="font-size:0.9rem;">
                    Kategori &amp; Cihaz Seç →
                </a>
            </div>
        </div>
        <div class="askida-stats">
            <div class="stat-number" data-sesli="Toplam havuz: <?= number_format((float)$askida_stats['toplam_tutar'], 2, ',', '.') ?> Türk Lirası">
                <?= number_format((float)$askida_stats['toplam_tutar'], 2, ',', '.') ?> TL
            </div>
            <div class="stat-label">Askıda Biriken Destek Havuzu</div>
            <div style="margin-top:14px; font-size:0.88rem; color:#E2E8F0;">
                Bugüne kadar <strong><?= (int)$askida_stats['toplam_bagisci'] ?></strong> duyarlı bağışçımız destek oldu.
            </div>
        </div>
    </div>
</section>

<!-- 5. ZİYNET LİDYA AKBAL VİZYONU & SOSYAL İNOVASYON MANİFESTOSU -->
<section class="section-padding" style="background:#FFFFFF; border-top:1px solid var(--border); border-bottom:1px solid var(--border);">
    <div class="container" style="max-width:900px; text-align:center;">
        <span style="font-size:2.5rem; color:var(--accent); line-height:1;">“</span>
        <blockquote style="font-size:1.35rem; font-weight:700; color:var(--primary); line-height:1.6; margin-bottom:18px;" data-sesli="Gerçek engeller sokaklarda veya binalarda değil; empati kurmaktan ve eşitliği savunmaktan vazgeçtiğimiz anlarda başlar. HeroVibes ile hedefimiz, her bireyin kendi hayatının kahramanı olabileceği bağımsız ve onurlu bir dünyayı inşa etmektir.">
            Gerçek engeller sokaklarda veya binalarda değil; empati kurmaktan ve eşitliği savunmaktan vazgeçtiğimiz anlarda başlar. HeroVibes ile hedefimiz, her bireyin kendi hayatının kahramanı olabileceği bağımsız ve onurlu bir dünyayı inşa etmektir.
        </blockquote>
        <div style="font-weight:800; color:var(--accent-hover); font-size:1.1rem;">
            Ziynet Lidya Akbal
        </div>
        <div style="font-size:0.88rem; color:var(--text-muted); font-weight:600;">
            HeroVibes Kurucu Ortak &amp; Sosyal İnovasyon Lideri
        </div>
    </div>
</section>

<script>
function openHeroAIChat() {
    if (typeof toggleHeroAI === 'function') {
        toggleHeroAI();
    } else if (typeof toggleAiModal === 'function') {
        toggleAiModal(true);
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>