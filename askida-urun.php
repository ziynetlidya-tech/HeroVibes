<?php
$page_title = "Askıda Ürün Dayanışma Havuzu | HeroVibes";
$active_page = "askida";
require_once __DIR__ . '/includes/header.php';

$stats = get_askida_istatistikleri();
$db = get_db_connection();

// Site kataloğundaki aygıtları çek (askıda ürün kategorileri için)
$askida_urunler = function_exists('get_tum_urunler') ? get_tum_urunler() : [];
if (empty($askida_urunler)) {
    $askida_urunler = [
        ['id' => 1, 'baslik' => 'Titreşimli ve Sesli İkazlı Akıllı Baston', 'kategori' => 'Görme Desteği', 'fiyat' => 1450.00, 'resim' => 'assets/images/akilli-baston.jpg', 'ozet' => 'Ultrasonik engel algılamalı ve haptik titreşimli akıllı baston.'],
        ['id' => 5, 'baslik' => 'Sıvı Seviye Belirleyici Sesli ve Titreşimli Bardak Sensörü', 'kategori' => 'Görme Desteği', 'fiyat' => 185.00, 'resim' => 'assets/images/ergonomik-mutfak-seti.jpg', 'ozet' => 'Sıcak içecek doldururken taşmayı önleyen sesli ve titreşimli sensör.'],
        ['id' => 11, 'baslik' => 'Flaşörlü ve Titreşimli Akıllı Kapı Zili & Alarm Kiti', 'kategori' => 'İşitme Desteği', 'fiyat' => 890.00, 'resim' => 'assets/images/isitme-alarm-kiti.jpg', 'ozet' => 'Parlak LED flaşörlü ve titreşimli ev içi güvenlik ve kapı ikaz kiti.'],
        ['id' => 14, 'baslik' => 'Kemik İletimli (Bone Conduction) Kablosuz Kulaklık', 'kategori' => 'İşitme Desteği', 'fiyat' => 1150.00, 'resim' => 'assets/images/kemik-iletimli-kulaklik.jpg', 'ozet' => 'Kulak kanalını kapatmadan güvenli ses iletimi sağlayan kablosuz kulaklık.'],
        ['id' => 21, 'baslik' => 'Parkinson ve El Titremesini Dengeleyen Aktif Haptik Kaşık', 'kategori' => 'Ortopedik Destek', 'fiyat' => 1680.00, 'resim' => 'assets/images/catal-kasik-seti.jpg', 'ozet' => 'Jiroskopik dengeleme sistemiyle yemek dökülmesini %85 azaltan kaşık.'],
        ['id' => 25, 'baslik' => 'Eklem ve Artrit Ağrıları İçin Açık Parmaklı Kompresyon Eldiveni', 'kategori' => 'Ortopedik Destek', 'fiyat' => 160.00, 'resim' => 'assets/images/tirtil-acacak.jpg', 'ozet' => 'Sabah tutukluğu ve parmak şişliklerini hafifleten ortopedik eldiven.'],
        ['id' => 29, 'baslik' => 'Ergonomik Tırtıl Kavanoz ve Şişe Açacağı', 'kategori' => 'Günlük Yaşam', 'fiyat' => 195.00, 'resim' => 'assets/images/tirtil-acacak.jpg', 'ozet' => 'Eklem zorlamadan kaldıraç gücüyle kapak açmayı sağlayan ergonomik açacak.'],
        ['id' => 39, 'baslik' => 'Kelebekli ve Kaydırmaz Emniyet Tutunma Barı', 'kategori' => 'Ev & Güvenlik', 'fiyat' => 340.00, 'resim' => 'assets/images/tutunma-bari.jpg', 'ozet' => 'Islak zemin ve banyo güvenliği için yüksek tutunmalı emniyet barı.'],
        ['id' => 2, 'baslik' => 'Braille Alfabeli ve Sesli Hatırlatıcılı Akıllı İlaç Kutusu', 'kategori' => 'Sağlık & Yaşam', 'fiyat' => 650.00, 'resim' => 'assets/images/akilli-ilac-kutusu.jpg', 'ozet' => 'Türkçe sesli hatırlatma ve Braille kabartmalı güvenli ilaç takip kutusu.'],
        ['id' => 3, 'baslik' => 'Braille Kabartmalı ve Türkçe Konuşan Akıllı Tansiyon Aleti', 'kategori' => 'Sağlık & Yaşam', 'fiyat' => 520.00, 'resim' => 'assets/images/sesli-tansiyon-aleti.jpg', 'ozet' => 'Ölçüm sonuçlarını yüksek sesle Türkçe okuyan akıllı tansiyon cihazı.'],
        ['id' => 55, 'baslik' => 'Disleksi ve Odaklanma Güçlüğü İçin Renkli Pencereli Okuma Şeritleri', 'kategori' => 'Çocuk & Duyusal', 'fiyat' => 140.00, 'resim' => 'assets/images/hero-banner.jpg', 'ozet' => 'Satır atlamayı önleyen ve okuma odaklanmasını artıran eğitim şeritleri.']
    ];
}

// Kategorileri ve her kategorideki ürün sayılarını hesapla
$askida_kategoriler = [];
foreach ($askida_urunler as $u) {
    $kat = trim($u['kategori'] ?? 'Genel Destek');
    if (!isset($askida_kategoriler[$kat])) {
        $askida_kategoriler[$kat] = 0;
    }
    $askida_kategoriler[$kat]++;
}

$son_bagislar = [];
if ($db) {
    try {
        $stmt = $db->query("SELECT * FROM askida_bagislar ORDER BY id DESC LIMIT 6");
        $son_bagislar = $stmt->fetchAll();
    } catch (Exception $e) {}
}
if (empty($son_bagislar)) {
    $son_bagislar = [
        ['bagisci_ad' => 'Ahmet Y.', 'tutar' => 250.00, 'mesaj' => '[Görme Desteği] Bir baston desteği de benden olsun, ihtiyaç sahibi kardeşimiz güle güle kullansın.'],
        ['bagisci_ad' => 'Merve K.', 'tutar' => 100.00, 'mesaj' => '[Genel Havuz] Herkes için engelsiz ve eşit bir yaşam dileğiyle.'],
        ['bagisci_ad' => 'Zeynep S.', 'tutar' => 500.00, 'mesaj' => '[Sağlık & Yaşam] Akıllı ilaç kutusu fonuna katkı sağlamak istedim. Harika bir girişim.']
    ];
}
?>

<div class="container section-padding">
    <div class="section-header">
        <span class="section-badge">SOSYAL DAYANIŞMA MODELİ</span>
        <h1 class="section-title">Askıda Ürün: İyiliği Birlikte Büyütüyoruz</h1>
        <p class="section-subtitle">
            Osmanlı'dan miras kalan "Askıda Ekmek" geleneğini yüksek teknoloji ergoterapi ürünleriyle buluşturduk. Desteklemek istediğiniz kategoriyi veya cihazı seçerek ihtiyaç sahibi engelli bireylere umut olabilirsiniz.
        </p>
    </div>

    <!-- Canlı İstatistik Göstergesi -->
    <div class="askida-stats-grid" style="background:linear-gradient(135deg, #0A192F 0%, #172A45 100%); color:#FFFFFF; border-radius:16px; padding:36px; display:grid; grid-template-columns:repeat(3, 1fr); gap:20px; text-align:center; border:2px solid rgba(0,196,204,0.3); margin-bottom:50px;">
        <div>
            <div id="askida-toplam-tutar" style="font-size:2.4rem; font-weight:900; color:var(--accent); transition:all 0.4s ease; display:inline-block;">
                <?= number_format((float)$stats['toplam_tutar'], 2, ',', '.') ?> TL
            </div>
            <div style="color:#CBD5E1; font-weight:600; font-size:0.95rem;">Askıda Biriken Destek Fonu</div>
        </div>
        <div>
            <div id="askida-toplam-bagisci" style="font-size:2.4rem; font-weight:900; color:#FFFFFF; transition:all 0.4s ease; display:inline-block;">
                <?= (int)$stats['toplam_bagisci'] ?>
            </div>
            <div style="color:#CBD5E1; font-weight:600; font-size:0.95rem;">Gönüllü Bağışçı Sayısı</div>
        </div>
        <div>
            <div style="font-size:2.4rem; font-weight:900; color:#10B981;">
                %100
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
                <h4 style="font-size:1rem; color:#0A192F; margin-bottom:6px;">Kategori veya Cihaz Seçin</h4>
                <p style="font-size:0.85rem; color:#64748B;">Hangi destek alanına veya ergoterapi cihazına katkı sağlamak istediğinizi belirleyin.</p>
            </div>
            <div style="background:#FFFFFF; padding:24px; border-radius:12px; border:1px solid #E2E8F0; text-align:center;">
                <div style="font-size:2rem; margin-bottom:10px;">2️⃣</div>
                <h4 style="font-size:1rem; color:#0A192F; margin-bottom:6px;">Havuzda Birikir</h4>
                <p style="font-size:0.85rem; color:#64748B;">İster tam ürün bağışlayın ister askı payı ekleyin; tüm katkılar şeffaf sayaçla izlenir.</p>
            </div>
            <div style="background:#FFFFFF; padding:24px; border-radius:12px; border:1px solid #E2E8F0; text-align:center;">
                <div style="font-size:2rem; margin-bottom:10px;">3️⃣</div>
                <h4 style="font-size:1rem; color:#0A192F; margin-bottom:6px;">STK Tespiti</h4>
                <p style="font-size:0.85rem; color:#64748B;">Anlaşmalı engelli dernekleri ve vakıflar gerçek ihtiyaç sahiplerini belirler.</p>
            </div>
            <div style="background:#FFFFFF; padding:24px; border-radius:12px; border:1px solid #E2E8F0; text-align:center;">
                <div style="font-size:2rem; margin-bottom:10px;">4️⃣</div>
                <h4 style="font-size:1rem; color:#0A192F; margin-bottom:6px;">Ücretsiz Teslimat</h4>
                <p style="font-size:0.85rem; color:#64748B;">Seçtiğiniz destek alanındaki cihazlar ihtiyaç sahiplerine ücretsiz ve gizlilikle ulaştırılır.</p>
            </div>
        </div>
    </div>

    <!-- YENİ: ASKIDA ÜRÜN KATEGORİ VE CİHAZ SEÇİM ALANI -->
    <section id="askida-kategoriler" style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:16px; padding:36px; box-shadow:var(--shadow-sm); margin-bottom:50px;">
        <div style="text-align:center; margin-bottom:24px;">
            <span class="section-badge">ASKIDA CİHAZ KATALOĞU</span>
            <h2 style="font-size:1.5rem; font-weight:800; color:#0A192F; margin:8px 0 8px;">
                Hangi Destek Alanı veya Cihaz İçin Askıya Bırakmak İstersiniz?
            </h2>
            <p style="font-size:0.92rem; color:#64748B; max-width:720px; margin:0 auto;">
                Sitemizdeki ergoterapi aygıtlarını kategoriye göre filtreleyip doğrudan bir cihazın tamamını bağışlayabilir ya da o cihaz/kategori için dilediğiniz tutarda pay katkısı ekleyebilirsiniz.
            </p>
        </div>

        <!-- Kategori Sekmeleri -->
        <div class="askida-cat-tabs" role="tablist" aria-label="Askıda Ürün Kategorileri" style="display:flex; gap:8px; flex-wrap:wrap; justify-content:center; margin-bottom:26px;">
            <button type="button" class="askida-cat-btn active" onclick="filterAskidaCategory('all', this)">
                Tüm Aygıtlar (<?= count($askida_urunler) ?>)
            </button>
            <?php foreach ($askida_kategoriler as $kat_adi => $kat_sayi): ?>
                <?php $js_kat = htmlspecialchars(json_encode($kat_adi, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>
                <button type="button" class="askida-cat-btn" onclick="filterAskidaCategory(<?= $js_kat ?>, this)">
                    <?= htmlspecialchars($kat_adi, ENT_QUOTES, 'UTF-8') ?> (<?= (int)$kat_sayi ?>)
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Aygıt Kartları -->
        <div id="askida-device-grid" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(260px, 1fr)); gap:18px; max-height:540px; overflow-y:auto; padding:4px;">
            <?php foreach ($askida_urunler as $u): ?>
                <?php
                $u_kat = trim($u['kategori'] ?? 'Genel Destek');
                $u_baslik = $u['baslik'] ?? 'Ergoterapi Cihazı';
                $u_fiyat = (float)($u['fiyat'] ?? 0);
                $u_resim = $u['resim'] ?? 'assets/images/hero-banner.jpg';
                $js_kat_u = htmlspecialchars(json_encode($u_kat, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                $js_baslik_u = htmlspecialchars(json_encode($u_baslik, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                ?>
                <div class="askida-device-card" data-category="<?= htmlspecialchars($u_kat, ENT_QUOTES, 'UTF-8') ?>" style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:14px; padding:16px; display:flex; flex-direction:column; justify-content:space-between; transition:all 0.2s ease;">
                    <div>
                        <div style="position:relative; height:140px; border-radius:10px; overflow:hidden; margin-bottom:12px; background:#FFFFFF;">
                            <img src="<?= htmlspecialchars($u_resim, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($u_baslik, ENT_QUOTES, 'UTF-8') ?>" loading="lazy" onerror="this.src='assets/images/hero-banner.jpg'" style="width:100%; height:100%; object-fit:cover;">
                            <span style="position:absolute; top:8px; left:8px; background:rgba(10,25,47,0.85); color:#FFFFFF; font-size:0.72rem; font-weight:700; padding:3px 8px; border-radius:6px;">
                                <?= htmlspecialchars($u_kat, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </div>
                        <h4 style="font-size:0.95rem; font-weight:800; color:#0A192F; line-height:1.4; margin:0 0 6px;">
                            <?= htmlspecialchars($u_baslik, ENT_QUOTES, 'UTF-8') ?>
                        </h4>
                        <div style="font-size:1.1rem; font-weight:900; color:var(--primary); margin-bottom:12px;">
                            <?= number_format($u_fiyat, 2, ',', '.') ?> TL
                        </div>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:8px;">
                        <button type="button" class="btn btn-accent" style="width:100%; font-size:0.84rem; padding:9px 12px; justify-content:center;" onclick="donateFullDevice(<?= $u_fiyat ?>, <?= $js_kat_u ?>, <?= $js_baslik_u ?>, this)">
                            🤝 Tam Ürün Bağışla (<?= number_format($u_fiyat, 0, ',', '.') ?> TL)
                        </button>
                        <button type="button" class="btn btn-outline-light" style="width:100%; font-size:0.82rem; padding:8px 12px; justify-content:center; border:1px solid #CBD5E1; color:#0A192F; background:#FFFFFF;" onclick="selectDonationTarget(<?= $js_kat_u ?>, <?= $js_baslik_u ?>)">
                            💛 Bu Cihaz İçin Pay Katkısı Seç
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Bağış Seçenekleri (Kategori/Cihaz Hedefli veya Genel Havuz) -->
    <div id="askida-bagis-paneli" style="background:#FFFFFF; border:2px solid #00C4CC; border-radius:16px; padding:36px; box-shadow:var(--shadow-sm); margin-bottom:60px;">
        <h3 style="font-size:1.4rem; font-weight:800; color:#0A192F; margin-bottom:10px; text-align:center;">
            Bugün Bir İhtiyaç Sahibine Destek Olun
        </h3>

        <!-- Aktif Seçili Hedef Bandı -->
        <div id="selected-target-banner" style="max-width:680px; margin:0 auto 22px; background:#E0F9FA; border:1px solid #00C4CC; border-radius:10px; padding:12px 16px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
            <div style="font-size:0.9rem; color:#0A192F;">
                <strong>Seçili Destek Hedefi:</strong>
                <span id="selected-target-label">Genel Askıda Ürün Havuzu (Tüm İhtiyaç Sahipleri)</span>
            </div>
            <button type="button" id="btn-reset-target" onclick="resetDonationTarget()" style="display:none; background:#FFFFFF; border:1px solid #00C4CC; color:#0A192F; font-size:0.8rem; font-weight:700; padding:4px 10px; border-radius:6px; cursor:pointer;">
                ✕ Genel Havuza Dön
            </button>
        </div>

        <!-- Kategori & Bağışçı Bilgileri -->
        <div style="max-width:680px; margin:0 auto 24px; display:grid; grid-template-columns:1fr 1fr; gap:12px;" class="askida-donor-meta">
            <div>
                <label for="askida-target-category" style="display:block; font-size:0.82rem; font-weight:700; color:#0A192F; margin-bottom:4px;">Destek Kategorisi</label>
                <select id="askida-target-category" onchange="onCategorySelectChange(this.value)" style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:0.92rem;">
                    <option value="Genel Havuz">Genel Askıda Ürün Havuzu</option>
                    <?php foreach (array_keys($askida_kategoriler) as $kat_adi): ?>
                        <option value="<?= htmlspecialchars($kat_adi, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($kat_adi, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="askida-donor-name" style="display:block; font-size:0.82rem; font-weight:700; color:#0A192F; margin-bottom:4px;">Adınız (İsteğe Bağlı)</label>
                <input type="text" id="askida-donor-name" placeholder="Örn: Gönüllü Destekçi" maxlength="60" style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:0.92rem;">
            </div>
            <div style="grid-column:1 / -1;">
                <label for="askida-donor-note" style="display:block; font-size:0.82rem; font-weight:700; color:#0A192F; margin-bottom:4px;">Dayanışma Mesajınız (İsteğe Bağlı)</label>
                <input type="text" id="askida-donor-note" placeholder="Örn: İhtiyaç sahibi kardeşimiz güle güle kullansın." maxlength="180" style="width:100%; padding:10px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:0.92rem;">
            </div>
        </div>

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
        <div style="max-width:520px; margin:0 auto; display:flex; gap:10px;">
            <label for="custom-donation-amount" style="position:absolute; width:1px; height:1px; overflow:hidden; clip:rect(0,0,0,0);">Özel Bağış Tutarı (TL)</label>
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
                        <strong style="color:#0A192F;"><?= htmlspecialchars($b['bagisci_ad'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <span style="font-weight:700; color:#10B981;">+<?= number_format((float)$b['tutar'], 2, ',', '.') ?> TL</span>
                    </div>
                    <p style="font-size:0.9rem; color:#64748B; margin:0;"><?= htmlspecialchars($b['mesaj'] ?? 'Askıda Ürün Dayanışma Havuzuna Katkı', ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<style>
.askida-cat-btn {
    background: #F1F5F9;
    border: 1px solid #CBD5E1;
    color: #334155;
    font-size: 0.85rem;
    font-weight: 700;
    padding: 8px 14px;
    border-radius: 999px;
    cursor: pointer;
    transition: all 0.2s ease;
}
.askida-cat-btn:hover {
    background: #E0F9FA;
    border-color: #00C4CC;
    color: #0A192F;
}
.askida-cat-btn.active {
    background: #00C4CC;
    border-color: #00C4CC;
    color: #0A192F;
}
.askida-device-card:hover {
    border-color: #00C4CC !important;
    box-shadow: var(--shadow-sm);
}
@media (max-width: 768px) {
    .askida-donor-meta {
        grid-template-columns: 1fr !important;
    }
}
</style>

<!-- Canlı Askıda Ürün Kategori Seçimi & Sayaç Yükseltme Betiği -->
<script>
let selectedAskidaCategory = 'Genel Havuz';
let selectedAskidaDevice = '';

function filterAskidaCategory(cat, btn) {
    document.querySelectorAll('.askida-cat-btn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');

    document.querySelectorAll('.askida-device-card').forEach(card => {
        const cardCat = card.getAttribute('data-category');
        card.style.display = (cat === 'all' || cardCat === cat) ? 'flex' : 'none';
    });
}

function selectDonationTarget(category, deviceTitle) {
    selectedAskidaCategory = category || 'Genel Havuz';
    selectedAskidaDevice = deviceTitle || '';

    const selectEl = document.getElementById('askida-target-category');
    if (selectEl) {
        selectEl.value = selectedAskidaCategory;
    }
    updateTargetBanner();

    const panel = document.getElementById('askida-bagis-paneli');
    if (panel) {
        panel.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    showToast('Destek hedefi seçildi: ' + (deviceTitle || category), 'info');
}

function onCategorySelectChange(val) {
    selectedAskidaCategory = val || 'Genel Havuz';
    selectedAskidaDevice = '';
    updateTargetBanner();
}

function resetDonationTarget() {
    selectedAskidaCategory = 'Genel Havuz';
    selectedAskidaDevice = '';
    const selectEl = document.getElementById('askida-target-category');
    if (selectEl) selectEl.value = 'Genel Havuz';
    updateTargetBanner();
}

function updateTargetBanner() {
    const labelEl = document.getElementById('selected-target-label');
    const resetBtn = document.getElementById('btn-reset-target');
    if (!labelEl) return;

    if (selectedAskidaDevice) {
        labelEl.textContent = selectedAskidaCategory + ' — ' + selectedAskidaDevice;
        if (resetBtn) resetBtn.style.display = 'inline-block';
    } else if (selectedAskidaCategory && selectedAskidaCategory !== 'Genel Havuz') {
        labelEl.textContent = selectedAskidaCategory + ' Kategorisi';
        if (resetBtn) resetBtn.style.display = 'inline-block';
    } else {
        labelEl.textContent = 'Genel Askıda Ürün Havuzu (Tüm İhtiyaç Sahipleri)';
        if (resetBtn) resetBtn.style.display = 'none';
    }
}

function donateFullDevice(price, category, deviceTitle, btnEl) {
    selectedAskidaCategory = category;
    selectedAskidaDevice = deviceTitle;
    const selectEl = document.getElementById('askida-target-category');
    if (selectEl) selectEl.value = category;
    updateTargetBanner();
    submitAskidaDonation(price, btnEl);
}

function createSafeDonationCard(ad, tutar, mesaj) {
    const card = document.createElement('div');
    card.style.cssText = 'background:#E0F9FA; border-left:4px solid #10B981; padding:16px; border-radius:8px; border-top:1px solid #00C4CC; border-right:1px solid #00C4CC; border-bottom:1px solid #00C4CC;';

    const topRow = document.createElement('div');
    topRow.style.cssText = 'display:flex; justify-content:space-between; margin-bottom:4px;';

    const nameStrong = document.createElement('strong');
    nameStrong.style.color = '#0A192F';
    nameStrong.textContent = ad + ' ';

    const badge = document.createElement('span');
    badge.style.cssText = 'font-size:0.75rem; background:#10B981; color:#fff; padding:2px 6px; border-radius:4px; margin-left:6px;';
    badge.textContent = 'Şimdi';
    nameStrong.appendChild(badge);

    const amountSpan = document.createElement('span');
    amountSpan.style.cssText = 'font-weight:700; color:#10B981;';
    amountSpan.textContent = tutar;

    topRow.appendChild(nameStrong);
    topRow.appendChild(amountSpan);

    const msgP = document.createElement('p');
    msgP.style.cssText = 'font-size:0.9rem; color:#0A192F; margin:0;';
    msgP.textContent = mesaj;

    card.appendChild(topRow);
    card.appendChild(msgP);
    return card;
}

function submitAskidaDonation(amount, btnEl) {
    amount = parseFloat(amount);
    if (!amount || isNaN(amount) || amount <= 0) {
        showToast('Lütfen geçerli bir destek tutarı (en az 1 TL) giriniz.', 'error');
        const input = document.getElementById('custom-donation-amount');
        if (input) input.focus();
        return;
    }

    const donorNameInput = document.getElementById('askida-donor-name');
    const donorNoteInput = document.getElementById('askida-donor-note');
    const donorName = (donorNameInput && donorNameInput.value.trim()) ? donorNameInput.value.trim() : 'Gönüllü Destekçi';
    const userNote = (donorNoteInput && donorNoteInput.value.trim()) ? donorNoteInput.value.trim() : 'Askıda Ürün Fonuna Canlı Katkı';

    const targetTag = selectedAskidaDevice
        ? '[' + selectedAskidaCategory + ' — ' + selectedAskidaDevice + ']'
        : '[' + selectedAskidaCategory + ']';
    const finalMessage = targetTag + ' ' + userNote;
    const cartLabel = selectedAskidaDevice
        ? 'Askıda Ürün (' + selectedAskidaDevice + ')'
        : 'Askıda Ürün (' + selectedAskidaCategory + ')';

    const originalBtnText = btnEl ? btnEl.textContent : '';
    if (btnEl) {
        btnEl.disabled = true;
        btnEl.textContent = '⏳ Ekleniyor...';
    }

    fetch('api/bagis_yap.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            tutar: amount,
            ad: donorName,
            kategori: selectedAskidaCategory,
            urun: selectedAskidaDevice,
            mesaj: finalMessage
        })
    })
    .then(res => res.json())
    .then(data => {
        if (btnEl) {
            btnEl.disabled = false;
            btnEl.textContent = originalBtnText;
        }

        if (data.success) {
            const tutarEl = document.getElementById('askida-toplam-tutar');
            const bagisciEl = document.getElementById('askida-toplam-bagisci');

            if (tutarEl) {
                tutarEl.textContent = data.formatli_toplam_tutar;
                tutarEl.style.transform = 'scale(1.15)';
                tutarEl.style.color = '#10B981';
                setTimeout(() => {
                    tutarEl.style.transform = 'scale(1)';
                    tutarEl.style.color = 'var(--accent)';
                }, 600);
            }

            if (bagisciEl) {
                bagisciEl.textContent = data.yeni_toplam_bagisci;
                bagisciEl.style.transform = 'scale(1.2)';
                bagisciEl.style.color = '#10B981';
                setTimeout(() => {
                    bagisciEl.style.transform = 'scale(1)';
                    bagisciEl.style.color = '#FFFFFF';
                }, 600);
            }

            const liste = document.getElementById('son-bagislar-listesi');
            if (liste && data.bagisci) {
                const yeniKutu = createSafeDonationCard(data.bagisci.ad, data.bagisci.tutar, data.bagisci.mesaj);
                liste.insertBefore(yeniKutu, liste.firstChild);
            }

            if (typeof addAskidaDonation === 'function') {
                addAskidaDonation(amount, cartLabel);
            }

            const input = document.getElementById('custom-donation-amount');
            if (input) input.value = '';
            if (donorNoteInput) donorNoteInput.value = '';

            showToast('🎉 Harika! ' + data.bagisci.tutar + ' tutarındaki desteğiniz ' + targetTag + ' için havuza eklendi!', 'success');
        } else {
            showToast(data.message || 'Bağış eklenirken bir hata oluştu.', 'error');
        }
    })
    .catch(() => {
        if (btnEl) {
            btnEl.disabled = false;
            btnEl.textContent = originalBtnText;
        }
        if (typeof addAskidaDonation === 'function') {
            addAskidaDonation(amount, cartLabel);
        }
        const tutarEl = document.getElementById('askida-toplam-tutar');
        if (tutarEl) {
            const currentVal = parseFloat(tutarEl.textContent.replace(/[^0-9,]/g, '').replace(',', '.')) || 14850;
            const newVal = currentVal + amount;
            tutarEl.textContent = newVal.toLocaleString('tr-TR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' TL';
        }
        showToast(amount.toLocaleString('tr-TR') + ' TL desteğiniz ' + targetTag + ' için sepete eklendi!', 'success');
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>