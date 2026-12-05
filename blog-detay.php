<?php
require_once __DIR__ . '/config/db.php';

$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
$db = get_db_connection();
$yazi = null;
$diger_yazilar = [];
$ilgili_urunler = [];
$toplam_urun_sayisi = 0;

if ($db && !empty($slug)) {
    try {
        $stmt = $db->prepare("SELECT * FROM blog_yazilari WHERE slug = ?");
        $stmt->execute([$slug]);
        $yazi = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($yazi) {
            $stmt_other = $db->prepare("SELECT id, baslik, slug, kategori, resim, okunma_suresi FROM blog_yazilari WHERE id != ? ORDER BY tarih DESC, id DESC LIMIT 3");
            $stmt_other->execute([$yazi['id']]);
            $diger_yazilar = $stmt_other->fetchAll(PDO::FETCH_ASSOC);

            $stmt_cnt = $db->query("SELECT COUNT(*) FROM urunler");
            $toplam_urun_sayisi = (int)$stmt_cnt->fetchColumn();

            $kat = $yazi['kategori'];
            $urun_kat = "Ortopedik Destek";
            if (strpos($kat, 'Görme') !== false) $urun_kat = "Görme Desteği";
            elseif (strpos($kat, 'İşitme') !== false) $urun_kat = "İşitme Desteği";
            elseif (strpos($kat, 'Çocuk') !== false || strpos($kat, 'Eğitim') !== false) $urun_kat = "Çocuk & Duyusal";
            elseif (strpos($kat, 'Sağlık') !== false) $urun_kat = "Sağlık & Yaşam";
            elseif (strpos($kat, 'Güvenlik') !== false) $urun_kat = "Ev & Güvenlik";

            $stmt_prod = $db->prepare("SELECT id, baslik, slug, kategori, fiyat, resim, ozet FROM urunler WHERE kategori = ? LIMIT 3");
            $stmt_prod->execute([$urun_kat]);
            $ilgili_urunler = $stmt_prod->fetchAll(PDO::FETCH_ASSOC);
            if (empty($ilgili_urunler)) {
                $stmt_prod = $db->query("SELECT id, baslik, slug, kategori, fiyat, resim, ozet FROM urunler LIMIT 3");
                $ilgili_urunler = $stmt_prod->fetchAll(PDO::FETCH_ASSOC);
            }
        }
    } catch (Exception $e) {}
}

if (!$yazi) {
    header("Location: blog.php");
    exit;
}

$page_title = htmlspecialchars($yazi['baslik'], ENT_QUOTES, 'UTF-8') . " | HeroVibes Rehber";
$active_page = "blog";
require_once __DIR__ . '/includes/header.php';

$coklu_yazar = (strpos($yazi['yazar'], '&') !== false || strpos($yazi['yazar'], ',') !== false);
$yazar_biyografi = $coklu_yazar
    ? "HeroVibes Kurucu Ekibi & Klinik Danışma Kurulu. Nörolojik, ortopedik ve duyusal kısıtlılık yaşayan bireyler için ergoterapi, evrensel tasarım ve erişilebilir teknoloji çözümleri geliştirmektedir."
    : "HeroVibes Kurucu Ortağı & Klinik Ergoterapi Lideri. Nörolojik, ortopedik ve geriatrik kısıtlılık yaşayan bireylerin bağımsız yaşama katılımı, ev ergonomisi ve yardımcı teknoloji rehabilitasyonu alanında çalışmalar yürütmektedir.";
?>

<div class="container section-padding" style="max-width:940px;">
    <!-- Ekmek Kırıntısı (Breadcrumbs) -->
    <nav style="font-size:0.85rem; color:#64748B; margin-bottom:24px;" aria-label="Sayfa Yolu">
        <a href="index.php" style="color:#0A192F; text-decoration:none;">Ana Sayfa</a> /
        <a href="blog.php" style="color:#0A192F; text-decoration:none;">Rehber &amp; Blog</a> /
        <span style="color:var(--accent-hover); font-weight:700;"><?= htmlspecialchars($yazi['baslik'], ENT_QUOTES, 'UTF-8') ?></span>
    </nav>

    <!-- Ana Makale Kartı -->
    <article style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:24px; padding:44px; box-shadow:var(--shadow-sm);" id="printable-article">
        <!-- Kategori & Meta Bilgileri -->
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
            <span style="background:#E0F9FA; color:#0A192F; font-size:0.85rem; font-weight:800; padding:4px 14px; border-radius:6px; letter-spacing:0.5px;">
                <?= htmlspecialchars($yazi['kategori'], ENT_QUOTES, 'UTF-8') ?>
            </span>
            <div style="font-size:0.88rem; color:#64748B;">
                <span>📅 <?= date('d.m.Y', strtotime($yazi['tarih'])) ?></span> &bull;
                <span>⏱️ <?= (int)$yazi['okunma_suresi'] ?> dakika okuma</span>
            </div>
        </div>

        <!-- Başlık -->
        <h1 style="font-size:2.2rem; font-weight:900; color:#0A192F; line-height:1.3; margin-bottom:18px;">
            <?= htmlspecialchars($yazi['baslik'], ENT_QUOTES, 'UTF-8') ?>
        </h1>

        <!-- Yazar ve Eylemler Çubuğu -->
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; padding:16px 0; border-top:1px solid #E2E8F0; border-bottom:1px solid #E2E8F0; margin-bottom:28px;">
            <div style="display:flex; align-items:center; gap:12px;">
                <div style="width:44px; height:44px; border-radius:50%; background:#00C4CC; color:#0A192F; font-size:1.3rem; display:flex; align-items:center; justify-content:center; font-weight:800;">
                    🩺
                </div>
                <div>
                    <strong style="display:block; color:#0A192F; font-size:0.95rem;"><?= htmlspecialchars($yazi['yazar'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <span style="font-size:0.8rem; color:#64748B;">HeroVibes Klinik Danışma Kurulu</span>
                </div>
            </div>

            <!-- Sesli Dinleme ve Yazdırma Araçları -->
            <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                <button type="button" id="btn-read-article" onclick="toggleReadArticle()" class="btn btn-accent" style="padding:8px 16px; font-size:0.88rem; font-weight:700;">
                    🔊 <span id="read-btn-text">Sesli Dinle</span>
                </button>
                <button type="button" onclick="window.print()" class="btn btn-outline-light" style="padding:8px 14px; font-size:0.88rem; border:1px solid #CBD5E1; color:#0A192F;" title="Makaleyi Yazdır / PDF Kaydet">
                    🖨️ Yazdır
                </button>
                <button type="button" onclick="copyArticleLink()" class="btn btn-outline-light" style="padding:8px 14px; font-size:0.88rem; border:1px solid #CBD5E1; color:#0A192F;" title="Bağlantıyı Kopyala">
                    🔗 Paylaş
                </button>
            </div>
        </div>

        <!-- Kapak Görseli -->
        <div style="border-radius:16px; overflow:hidden; margin-bottom:32px; background:#F8FAFC; max-height:420px;">
            <img src="<?= htmlspecialchars($yazi['resim'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($yazi['baslik'], ENT_QUOTES, 'UTF-8') ?>" onerror="this.src='assets/images/hero-banner.jpg'" style="width:100%; height:100%; object-fit:cover;">
        </div>

        <!-- Özet Kutusu -->
        <div style="background:#F8FAFC; border-left:4px solid #00C4CC; padding:18px 24px; border-radius:8px; margin-bottom:32px; font-size:1.05rem; font-weight:600; color:#1E293B; line-height:1.7;">
            💡 <strong>Klinik Özet:</strong> <?= htmlspecialchars($yazi['ozet'], ENT_QUOTES, 'UTF-8') ?>
        </div>

        <!-- Makale Ana Metni -->
        <div id="article-main-body" style="font-size:1.05rem; color:#334155; line-height:1.85; margin-bottom:44px;">
            <?= $yazi['icerik'] ?>
        </div>

        <!-- Uzman Ergoterapist İmzası ve Biyografi Kutusu -->
        <div style="background:#F1F5F9; border:1px solid #CBD5E1; border-radius:16px; padding:28px; display:flex; align-items:center; gap:20px; margin-bottom:40px;">
            <div style="width:70px; height:70px; border-radius:50%; background:var(--primary); color:#00C4CC; font-size:2rem; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                🩺
            </div>
            <div>
                <h4 style="margin:0 0 6px; color:#0A192F; font-size:1.15rem; font-weight:800;">
                    <?= htmlspecialchars($yazi['yazar'], ENT_QUOTES, 'UTF-8') ?>
                </h4>
                <p style="margin:0; font-size:0.88rem; color:#475569; line-height:1.6;">
                    <?= htmlspecialchars($yazar_biyografi, ENT_QUOTES, 'UTF-8') ?>
                </p>
            </div>
        </div>

        <!-- 3. MAKALE İLE İLGİLİ ERGOTERAPİ ÜRÜNLERİ VİTRİNİ -->
        <?php if (!empty($ilgili_urunler)): ?>
            <div style="border-top:2px solid #E2E8F0; padding-top:36px; margin-bottom:36px;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:10px;">
                    <div>
                        <span style="background:#E0F9FA; color:#0A192F; font-size:0.75rem; font-weight:800; padding:3px 10px; border-radius:4px;">
                            KLİNİK TAVSİYE EDİLEN ÇÖZÜMLER
                        </span>
                        <h3 style="font-size:1.3rem; color:#0A192F; font-weight:800; margin:6px 0 0;">
                            Bu Rehberdeki İnovatif Ürünler
                        </h3>
                    </div>
                    <a href="urunler.php" style="color:var(--accent-hover); font-weight:700; text-decoration:none; font-size:0.9rem;">
                        Tüm Ürünleri Gör<?= $toplam_urun_sayisi > 0 ? " ({$toplam_urun_sayisi})" : '' ?> →
                    </a>
                </div>

                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:20px;">
                    <?php foreach ($ilgili_urunler as $prod): ?>
                        <?php
                        $js_prod_title = htmlspecialchars(json_encode($prod['baslik'], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                        $js_prod_img = htmlspecialchars(json_encode($prod['resim'], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                        ?>
                        <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:14px; padding:16px; text-align:center; display:flex; flex-direction:column; justify-content:space-between;">
                            <div>
                                <img src="<?= htmlspecialchars($prod['resim'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($prod['baslik'], ENT_QUOTES, 'UTF-8') ?>" onerror="this.src='assets/images/hero-banner.jpg'" style="width:100%; height:140px; object-fit:cover; border-radius:10px; margin-bottom:12px;">
                                <span style="font-size:0.75rem; color:#64748B; display:block; margin-bottom:4px;"><?= htmlspecialchars($prod['kategori'], ENT_QUOTES, 'UTF-8') ?></span>
                                <h4 style="font-size:0.95rem; font-weight:800; color:#0A192F; margin-bottom:8px; line-height:1.4; min-height:40px;">
                                    <a href="urun-detay.php?slug=<?= urlencode($prod['slug']) ?>" style="color:#0A192F; text-decoration:none;">
                                        <?= htmlspecialchars($prod['baslik'], ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                </h4>
                            </div>
                            <div>
                                <strong style="color:var(--primary); font-size:1.15rem; display:block; margin:8px 0 10px;">
                                    <?= number_format((float)$prod['fiyat'], 2, ',', '.') ?> TL
                                </strong>
                                <button type="button" onclick="addToCart(<?= (int)$prod['id'] ?>, <?= $js_prod_title ?>, <?= (float)$prod['fiyat'] ?>, <?= $js_prod_img ?>)" class="btn btn-accent" style="width:100%; font-size:0.85rem; padding:8px 12px; justify-content:center;">
                                    🛒 Sepete Ekle
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- 4. BENZER DİĞER REHBERLER -->
        <?php if (!empty($diger_yazilar)): ?>
            <div style="border-top:1px solid #E2E8F0; padding-top:32px;">
                <h3 style="font-size:1.2rem; font-weight:800; color:#0A192F; margin-bottom:16px;">
                    İlginizi Çekebilecek Diğer Rehberler
                </h3>
                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:16px;">
                    <?php foreach ($diger_yazilar as $dy): ?>
                        <a href="blog-detay.php?slug=<?= urlencode($dy['slug']) ?>" style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:12px; padding:14px; text-decoration:none; display:flex; gap:12px; align-items:center; transition:var(--transition);" onmouseover="this.style.borderColor='#00C4CC'" onmouseout="this.style.borderColor='#E2E8F0'">
                            <img src="<?= htmlspecialchars($dy['resim'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($dy['baslik'], ENT_QUOTES, 'UTF-8') ?>" onerror="this.src='assets/images/hero-banner.jpg'" style="width:60px; height:60px; object-fit:cover; border-radius:8px; flex-shrink:0;">
                            <div>
                                <span style="font-size:0.7rem; color:var(--accent-hover); font-weight:700; display:block;"><?= htmlspecialchars($dy['kategori'], ENT_QUOTES, 'UTF-8') ?></span>
                                <h5 style="margin:2px 0 0; font-size:0.85rem; font-weight:800; color:#0A192F; line-height:1.3;">
                                    <?= htmlspecialchars($dy['baslik'], ENT_QUOTES, 'UTF-8') ?>
                                </h5>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Alt Geri Dön Butonu -->
        <div style="margin-top:36px; text-align:center;">
            <a href="blog.php" class="btn btn-outline-light" style="padding:12px 28px; font-size:0.95rem; border:2px solid #CBD5E1; color:#0A192F; font-weight:700;">
                ← Tüm Klinik Rehberlere Geri Dön
            </a>
        </div>
    </article>
</div>

<script>
let isArticleSpeaking = false;
let articleUtterance = null;

function toggleReadArticle() {
    if (!('speechSynthesis' in window)) {
        showToast('Tarayıcınız sesli okuma özelliğini desteklemiyor.', 'error');
        return;
    }

    const btnText = document.getElementById('read-btn-text');

    if (isArticleSpeaking) {
        window.speechSynthesis.cancel();
        isArticleSpeaking = false;
        btnText.textContent = 'Sesli Dinle';
        showToast('Sesli okuma durduruldu.', 'info');
    } else {
        const bodyText = document.getElementById('article-main-body').innerText;
        const titleText = document.querySelector('h1').innerText;
        const fullText = titleText + ". " + bodyText;

        articleUtterance = new SpeechSynthesisUtterance(fullText);
        articleUtterance.lang = 'tr-TR';
        articleUtterance.rate = 1.0;

        articleUtterance.onend = function() {
            isArticleSpeaking = false;
            btnText.textContent = 'Sesli Dinle';
        };

        articleUtterance.onerror = function() {
            isArticleSpeaking = false;
            btnText.textContent = 'Sesli Dinle';
        };

        window.speechSynthesis.speak(articleUtterance);
        isArticleSpeaking = true;
        btnText.textContent = 'Durdur ⏹️';
        showToast('Makale sesli okunuyor...', 'success');
    }
}

function copyArticleLink() {
    navigator.clipboard.writeText(window.location.href).then(() => {
        showToast('Makale bağlantısı panoya kopyalandı!', 'success');
    }).catch(() => {
        prompt('Makale bağlantısını kopyalayabilirsiniz:', window.location.href);
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>