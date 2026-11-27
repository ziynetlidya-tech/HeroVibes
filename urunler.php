<?php
$page_title = "Ürün Kataloğu | HeroVibes Engelsiz Yaşam";
$active_page = "products";
require_once __DIR__ . '/includes/header.php';

$secilen_kategori = isset($_GET['kategori']) ? trim($_GET['kategori']) : null;
$arama = isset($_GET['q']) ? trim($_GET['q']) : null;
$sayfa = isset($_GET['sayfa']) ? max(1, (int)$_GET['sayfa']) : 1;
$sayfa_basina = 12;

$tum_urunler = get_tum_urunler($secilen_kategori);

// Arama Filtresi
if (!empty($arama)) {
    $arama_kucuk = mb_strtolower($arama, 'UTF-8');
    $tum_urunler = array_values(array_filter($tum_urunler, function($u) use ($arama_kucuk) {
        $baslik = mb_strtolower($u['baslik'], 'UTF-8');
        $ozet = mb_strtolower($u['ozet'], 'UTF-8');
        $kat = mb_strtolower($u['kategori'], 'UTF-8');
        return strpos($baslik, $arama_kucuk) !== false || strpos($ozet, $arama_kucuk) !== false || strpos($kat, $arama_kucuk) !== false;
    }));
}

$toplam_urun_sayisi = count($tum_urunler);
$toplam_sayfa = max(1, ceil($toplam_urun_sayisi / $sayfa_basina));
$sayfa = min($sayfa, $toplam_sayfa);
$baslangic = ($sayfa - 1) * $sayfa_basina;
$gosterilen_urunler = array_slice($tum_urunler, $baslangic, $sayfa_basina);
?>

<div class="container section-padding">
    <div class="section-header">
        <span class="section-badge">60 İNOVATİF ERGOTERAPİ ÜRÜNÜ</span>
        <h1 class="section-title">Engelsiz Yaşam Ürün Kataloğu</h1>
        <p class="section-subtitle">
            Görme, işitme, ortopedik ve günlük yaşam kısıtlılığı yaşayan bireyler için ergoterapi onaylı 60 bağımsız yaşam çözümü.
        </p>
    </div>

    <!-- Arama ve Hızlı Filtre Çubuğu -->
    <div style="max-width:600px; margin:0 auto 30px; display:flex; gap:10px;">
        <form action="urunler.php" method="GET" style="display:flex; width:100%; gap:10px;">
            <?php if (!empty($secilen_kategori)): ?>
                <input type="hidden" name="kategori" value="<?= htmlspecialchars($secilen_kategori) ?>">
            <?php endif; ?>
            <input type="text" name="q" value="<?= htmlspecialchars($arama ?? '') ?>" placeholder="Ürün adı veya özellik ara (örn: baston, braille, kaşık)..." style="flex:1; padding:12px 18px; border:2px solid #CBD5E1; border-radius:999px; font-size:0.95rem; outline:none;">
            <button type="submit" class="btn btn-accent" style="border-radius:999px; padding:12px 24px;">
                🔍 Ara
            </button>
            <?php if (!empty($arama)): ?>
                <a href="urunler.php<?= !empty($secilen_kategori) ? '?kategori='.urlencode($secilen_kategori) : '' ?>" class="btn btn-outline-light" style="border-radius:999px; padding:12px 18px; background:#E2E8F0; color:#0A192F; border:none;" title="Aramayı Temizle">
                    ✕
                </a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Kategori Filtre Butonları (Yazısı Her Zaman Net ve Görünür) -->
    <div style="display:flex; justify-content:center; gap:10px; flex-wrap:wrap; margin-bottom:36px;">
        <a href="urunler.php" class="category-filter-btn <?= empty($secilen_kategori) ? 'active' : '' ?>">
            Tüm Ürünler (60)
        </a>
        <a href="urunler.php?kategori=<?= urlencode('Görme Desteği') ?>" class="category-filter-btn <?= $secilen_kategori === 'Görme Desteği' ? 'active' : '' ?>">
            👁️ Görme Desteği (10)
        </a>
        <a href="urunler.php?kategori=<?= urlencode('İşitme Desteği') ?>" class="category-filter-btn <?= $secilen_kategori === 'İşitme Desteği' ? 'active' : '' ?>">
            🦻 İşitme Desteği (8)
        </a>
        <a href="urunler.php?kategori=<?= urlencode('Ortopedik Destek') ?>" class="category-filter-btn <?= $secilen_kategori === 'Ortopedik Destek' ? 'active' : '' ?>">
            🦾 Ortopedik Destek (10)
        </a>
        <a href="urunler.php?kategori=<?= urlencode('Günlük Yaşam') ?>" class="category-filter-btn <?= $secilen_kategori === 'Günlük Yaşam' ? 'active' : '' ?>">
            🍽️ Günlük Yaşam (10)
        </a>
        <a href="urunler.php?kategori=<?= urlencode('Ev & Güvenlik') ?>" class="category-filter-btn <?= $secilen_kategori === 'Ev & Güvenlik' ? 'active' : '' ?>">
            🛡️ Ev &amp; Güvenlik (8)
        </a>
        <a href="urunler.php?kategori=<?= urlencode('Sağlık & Yaşam') ?>" class="category-filter-btn <?= $secilen_kategori === 'Sağlık & Yaşam' ? 'active' : '' ?>">
            💊 Sağlık &amp; Yaşam (8)
        </a>
        <a href="urunler.php?kategori=<?= urlencode('Çocuk & Duyusal') ?>" class="category-filter-btn <?= $secilen_kategori === 'Çocuk & Duyusal' ? 'active' : '' ?>">
            🎨 Çocuk &amp; Duyusal (6)
        </a>
    </div>

    <!-- Sonuç Bilgisi -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; padding-bottom:12px; border-bottom:1px solid #E2E8F0; font-size:0.92rem; color:#64748B;">
        <div>
            Toplam <strong><?= $toplam_urun_sayisi ?></strong> üründen 
            <strong><?= min($baslangic + 1, $toplam_urun_sayisi) ?> - <?= min($baslangic + $sayfa_basina, $toplam_urun_sayisi) ?></strong> arası listeleniyor.
            <?php if (!empty($secilen_kategori)): ?>
                (Kategori: <strong style="color:var(--primary);"><?= htmlspecialchars($secilen_kategori) ?></strong>)
            <?php endif; ?>
        </div>
        <div>
            Sayfa <strong><?= $sayfa ?></strong> / <?= $toplam_sayfa ?>
        </div>
    </div>

    <?php if (empty($gosterilen_urunler)): ?>
        <div style="text-align:center; padding:60px 20px; background:#FFFFFF; border-radius:16px; border:1px solid #E2E8F0;">
            <div style="font-size:3rem; margin-bottom:10px;">🔍</div>
            <h3 style="color:#0A192F; font-size:1.3rem;">Aradığınız kriterlere uygun ürün bulunamadı.</h3>
            <p style="color:#64748B; margin-bottom:20px;">Lütfen farklı bir arama terimi deneyin veya filtreleri temizleyin.</p>
            <a href="urunler.php" class="btn btn-accent">Tüm Kataloğu Göster</a>
        </div>
    <?php else: ?>
        <!-- Ürün Grid -->
        <div class="product-grid">
            <?php foreach ($gosterilen_urunler as $u): ?>
                <div class="product-card">
                    <div class="product-img-box">
                        <img src="<?= htmlspecialchars($u['resim']) ?>" alt="<?= htmlspecialchars($u['baslik']) ?>" loading="lazy" onerror="this.src='assets/images/hero-banner.jpg'">
                        <span class="badge-tag"><?= htmlspecialchars($u['kategori']) ?></span>
                        <?php if ($u['ergoterapi_onay']): ?>
                            <span class="badge-verified">✓ Onaylı</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-body">
                        <span class="product-category"><?= htmlspecialchars($u['kategori']) ?></span>
                        <a href="urun-detay.php?slug=<?= urlencode($u['slug']) ?>" class="product-title" data-sesli="<?= htmlspecialchars($u['baslik']) ?>">
                            <?= htmlspecialchars($u['baslik']) ?>
                        </a>
                        <p class="product-desc" data-sesli="<?= htmlspecialchars($u['ozet']) ?>">
                            <?= htmlspecialchars($u['ozet']) ?>
                        </p>

                        <!-- Sesli Tanıtım Butonu -->
                        <div style="margin-bottom:12px;">
                            <button type="button" onclick="speakText('<?= addslashes($u['sesli_rehber_metni']) ?>')" class="a11y-btn" style="width:100%; justify-content:center; background:#F1F5F9; color:#0A192F !important; font-size:0.8rem; font-weight:700; border:1px solid #E2E8F0;" aria-label="<?= htmlspecialchars($u['baslik']) ?> sesli tanıtımını dinle">
                                🔊 Sesli Rehberi Dinle
                            </button>
                        </div>

                        <div class="product-footer">
                            <div class="price-box">
                                <?php if (!empty($u['eski_fiyat'])): ?>
                                    <span class="old-price"><?= number_format($u['eski_fiyat'], 2, ',', '.') ?> TL</span>
                                <?php endif; ?>
                                <span class="current-price" data-sesli="<?= number_format($u['fiyat'], 2, ',', '.') ?> Türk Lirası">
                                    <?= number_format($u['fiyat'], 2, ',', '.') ?> TL
                                </span>
                            </div>
                            <div style="display:flex; gap:6px;">
                                <a href="urun-detay.php?slug=<?= urlencode($u['slug']) ?>" class="btn-card-action" style="background:#F1F5F9; color:#0A192F;" title="Detayları İncele">
                                    🔍
                                </a>
                                <button type="button" class="btn-card-action" onclick="addToCart(<?= $u['id'] ?>, '<?= addslashes($u['baslik']) ?>', <?= $u['fiyat'] ?>, '<?= $u['resim'] ?>')" aria-label="Sepete ekle">
                                    🛒 Ekle
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Sayfalama (Pagination) -->
        <?php if ($toplam_sayfa > 1): ?>
            <div style="display:flex; justify-content:center; gap:8px; margin-top:50px; flex-wrap:wrap;">
                <?php
                $url_params = [];
                if (!empty($secilen_kategori)) $url_params['kategori'] = $secilen_kategori;
                if (!empty($arama)) $url_params['q'] = $arama;
                
                function build_page_url($p, $params) {
                    $params['sayfa'] = $p;
                    return 'urunler.php?' . http_build_query($params);
                }
                ?>

                <?php if ($sayfa > 1): ?>
                    <a href="<?= build_page_url($sayfa - 1, $url_params) ?>" class="category-filter-btn" style="padding:8px 16px;">
                        ← Önceki
                    </a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $toplam_sayfa; $i++): ?>
                    <a href="<?= build_page_url($i, $url_params) ?>" class="category-filter-btn <?= $i === $sayfa ? 'active' : '' ?>" style="padding:8px 14px; min-width:40px; justify-content:center;">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>

                <?php if ($sayfa < $toplam_sayfa): ?>
                    <a href="<?= build_page_url($sayfa + 1, $url_params) ?>" class="category-filter-btn" style="padding:8px 16px;">
                        Sonraki →
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
