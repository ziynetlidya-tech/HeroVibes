<?php
require_once __DIR__ . '/config/db.php';

$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
$urun = get_urun_by_slug($slug);

if (!$urun) {
    header('Location: urunler.php');
    exit;
}

$page_title = $urun['baslik'] . " | HeroVibes";
$active_page = "products";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container section-padding">
    <!-- Ekmek Kırıntısı (Breadcrumb) -->
    <nav style="font-size:0.88rem; color:#64748B; margin-bottom:24px;" aria-label="Sayfa Konumu">
        <a href="index.php" style="color:#0A192F; text-decoration:none;">Ana Sayfa</a> /
        <a href="urunler.php" style="color:#0A192F; text-decoration:none;">Ürünler</a> /
        <span style="color:var(--accent-hover); font-weight:700;"><?= htmlspecialchars($urun['baslik']) ?></span>
    </nav>

    <div class="product-detail-grid" style="display:grid; grid-template-columns:1fr 1.2fr; gap:40px; align-items:start; background:#FFFFFF; border-radius:16px; border:1px solid #E2E8F0; padding:32px; box-shadow:0 4px 20px rgba(0,0,0,0.04);">
        <!-- Sol: Büyük Ürün Görseli -->
        <div>
            <div style="border-radius:14px; overflow:hidden; border:2px solid #E2E8F0; background:#F8FAFC; position:relative;">
                <img src="<?= htmlspecialchars($urun['resim']) ?>" alt="<?= htmlspecialchars($urun['baslik']) ?>" onerror="this.src='assets/images/hero-banner.jpg'" style="width:100%; height:auto; display:block; object-fit:cover;">
                <span style="position:absolute; top:16px; left:16px; background:#0A192F; color:#FFFFFF; padding:6px 12px; font-size:0.8rem; font-weight:700; border-radius:6px;">
                    <?= htmlspecialchars($urun['kategori']) ?>
                </span>
                <?php if ($urun['ergoterapi_onay']): ?>
                    <span style="position:absolute; top:16px; right:16px; background:#10B981; color:#FFFFFF; padding:6px 12px; font-size:0.8rem; font-weight:700; border-radius:6px;">
                        ✓ Ergoterapi Onaylı
                    </span>
                <?php endif; ?>
            </div>
            
            <!-- Sesli Asistan Butonu -->
            <button type="button" onclick="speakText('<?= addslashes($urun['sesli_rehber_metni']) ?>')" class="btn btn-accent" style="width:100%; margin-top:16px; justify-content:center; gap:10px;">
                🔊 Ürünün Sesli Rehberini Dinle
            </button>
        </div>

        <!-- Sağ: Ürün Bilgileri ve Satın Alma -->
        <div>
            <span style="color:var(--accent-hover); font-weight:800; font-size:0.85rem; text-transform:uppercase;">
                <?= htmlspecialchars($urun['kategori']) ?>
            </span>
            <h1 style="font-size:1.85rem; font-weight:800; color:#0A192F; margin:8px 0 16px; line-height:1.25;" data-sesli="<?= htmlspecialchars($urun['baslik']) ?>">
                <?= htmlspecialchars($urun['baslik']) ?>
            </h1>

            <!-- Fiyat Alanı -->
            <div style="display:flex; align-items:baseline; gap:14px; margin-bottom:20px; padding-bottom:16px; border-bottom:1px solid #E2E8F0;">
                <span style="font-size:2.2rem; font-weight:900; color:#0A192F;" data-sesli="Fiyatı: <?= number_format($urun['fiyat'], 2, ',', '.') ?> Türk Lirası">
                    <?= number_format($urun['fiyat'], 2, ',', '.') ?> TL
                </span>
                <?php if (!empty($urun['eski_fiyat'])): ?>
                    <span style="font-size:1.2rem; color:#94A3B8; text-decoration:line-through;">
                        <?= number_format($urun['eski_fiyat'], 2, ',', '.') ?> TL
                    </span>
                <?php endif; ?>
                <span style="background:#E0F9FA; color:#0A192F; padding:4px 10px; border-radius:6px; font-weight:700; font-size:0.82rem;">
                    Stokta Mevcut (<?= $urun['stok'] ?> adet)
                </span>
            </div>

            <p style="font-size:1rem; color:#475569; line-height:1.6; margin-bottom:24px;" data-sesli="<?= htmlspecialchars($urun['aciklama']) ?>">
                <?= nl2br(htmlspecialchars($urun['aciklama'])) ?>
            </p>

            <!-- Öne Çıkan Özellikler -->
            <?php if (!empty($urun['ozellikler'])): ?>
                <div style="background:#F8FAFC; border-radius:10px; padding:16px; margin-bottom:24px; border:1px solid #E2E8F0;">
                    <h4 style="font-size:0.95rem; font-weight:800; color:#0A192F; margin-bottom:10px;">Teknik ve Ergonomik Özellikler:</h4>
                    <ul style="list-style:none; display:flex; flex-direction:column; gap:8px;">
                        <?php foreach ($urun['ozellikler'] as $oz): ?>
                            <li style="display:flex; align-items:center; gap:8px; font-size:0.9rem; color:#1E293B;">
                                <span style="color:var(--accent); font-weight:bold;">✓</span> <?= htmlspecialchars($oz) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Sepete Ekle Butonu -->
            <div style="display:flex; gap:16px; align-items:center;">
                <button type="button" class="btn btn-accent" style="flex:1; padding:16px; font-size:1.1rem;" onclick="addToCart(<?= $urun['id'] ?>, '<?= addslashes($urun['baslik']) ?>', <?= $urun['fiyat'] ?>, '<?= $urun['resim'] ?>')">
                    🛒 Sepete Ekle
                </button>
                <a href="askida-urun.php" class="btn btn-outline-light" style="background:#0A192F; color:#FFFFFF; border:none; padding:16px; font-size:0.95rem;">
                    🤝 Askıya Bağışla
                </a>
            </div>
        </div>
    </div>

    <!-- Alt Sekmeler: Erişilebilir Paketleme ve Ergoterapi Raporu -->
    <div class="product-detail-subgrid" style="margin-top:40px; display:grid; grid-template-columns:1fr 1fr; gap:30px;">
        <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:14px; padding:24px;">
            <h3 style="font-size:1.2rem; font-weight:800; color:#0A192F; margin-bottom:12px; display:flex; align-items:center; gap:8px;">
                📦 Erişilebilir Kutu ve Ambalaj Standartı
            </h3>
            <p style="font-size:0.92rem; color:#475569; line-height:1.6; margin-bottom:12px;">
                HeroVibes kargo kutuları, kutu açma zorluğu yaşayan bireyler düşünülerek <strong>özel çekme bantları ve yırtma şeritleri</strong> ile tasarlanmıştır. Makas veya bıçak gerektirmeden tek elle kolayca açılır.
            </p>
            <div style="background:#F1F5F9; padding:12px; border-radius:8px; font-size:0.85rem; color:#1E293B;">
                <strong>Kutu İçeriği:</strong> <?= htmlspecialchars($urun['kutu_icerigi']) ?>
            </div>
        </div>

        <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:14px; padding:24px;">
            <h3 style="font-size:1.2rem; font-weight:800; color:#0A192F; margin-bottom:12px; display:flex; align-items:center; gap:8px;">
                🩺 Ergoterapi ve Klinik Uygunluk Raporu
            </h3>
            <p style="font-size:0.92rem; color:#475569; line-height:1.6; margin-bottom:12px;">
                Bu ürün, Ergoterapi Danışma Kurulumuz tarafından hareket kısıtlılığı, kavrama gücü, dokunsal geri bildirim ve psikososyal bağımsızlık kriterleri üzerinden test edilmiş ve <strong>%100 klinik uygunluk</strong> almıştır.
            </p>
            <ul style="list-style:none; font-size:0.88rem; color:#1E293B; display:flex; flex-direction:column; gap:6px;">
                <li>✓ Eklem zorlanmasını %70 oranında azaltır.</li>
                <li>✓ Düşme ve kaza risklerine karşı erken ikaz sunar.</li>
                <li>✓ Kullanıcıyı refakatçi bağımlılığından kurtararak özgüveni artırır.</li>
            </ul>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
