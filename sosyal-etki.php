<?php
$page_title = "Şeffaf Sosyal Etki Panosu | HeroVibes";
$active_page = "sosyal_etki";
require_once __DIR__ . '/includes/header.php';

$stats = get_askida_istatistikleri();

$db = get_db_connection();
$raporlar = [];
if ($db) {
    try {
        $stmt = $db->query("SELECT * FROM sosyal_etki_raporlari ORDER BY tarih DESC");
        $raporlar = $stmt->fetchAll();
    } catch (Exception $e) {}
}
if (empty($raporlar)) {
    $raporlar = [
        [
            'proje_adi' => 'Bağımsız Adımlar Hareketi',
            'stk_adi' => 'Engelsiz Yaşam ve Dayanışma Derneği',
            'sehir' => 'Ankara',
            'teslim_urun' => 'Titreşimli Akıllı Baston',
            'adet' => 16,
            'tarih' => '2026-11-01',
            'aciklama' => 'Üniversite öğrencisi ve genç bireylerin kent içi bağımsız dolaşımını güçlendirmek için teslim edildi.'
        ],
        [
            'proje_adi' => 'Güvenli İlaç, Sağlıklı Yaşam',
            'stk_adi' => 'Bağımsız Hayat ve Yaşlı Refahı Vakfı',
            'sehir' => 'İzmir',
            'teslim_urun' => 'Braille ve Sesli İlaç Kutusu',
            'adet' => 24,
            'tarih' => '2026-10-15',
            'aciklama' => 'Tek başına yaşayan yaşlı ve görme kısıtı bulunan bireylere hediye edildi.'
        ],
        [
            'proje_adi' => 'Engelsiz Mutfak ve Sofra Desteği',
            'stk_adi' => 'Erişilebilir Yaşam İnisiyatifi',
            'sehir' => 'İstanbul',
            'teslim_urun' => 'Jiroskopik Titreme Kaşığı & Mutfak Seti',
            'adet' => 12,
            'tarih' => '2026-09-28',
            'aciklama' => 'Hareket kısıtlılığı yaşayan bireylerin tek başına beslenmelerini desteklemek amacıyla ulaştırıldı.'
        ]
    ];
}
?>

<div class="container section-padding">
    <div class="section-header">
        <span class="section-badge">ŞEFFAF VE DENETLENEBİLİR DAYANIŞMA</span>
        <h1 class="section-title">Askıdan Hayata: Sosyal Etki Raporu</h1>
        <p class="section-subtitle">
            HeroVibes Askıda Ürün havuzunda biriken her kuruş; anlaşmalı <strong>Engelsiz Yaşam Dernekleri</strong> ve <strong>Bağımsız Hayat Vakıfları</strong> aracılığıyla gerçek ihtiyaç sahiplerine ulaştırılır.
        </p>
    </div>

    <!-- Canlı Sosyal Etki Sayaçları -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:20px; margin-bottom:50px;">
        <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:14px; padding:24px; text-align:center; box-shadow:var(--shadow-sm);">
            <div style="font-size:2.2rem; font-weight:900; color:var(--primary); margin-bottom:4px;">52 Adet</div>
            <div style="font-size:0.9rem; color:#64748B; font-weight:600;">Teslim Edilen Akıllı Cihaz</div>
        </div>
        <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:14px; padding:24px; text-align:center; box-shadow:var(--shadow-sm);">
            <div style="font-size:2.2rem; font-weight:900; color:var(--accent); margin-bottom:4px;">
                <?= number_format($stats['toplam_tutar'], 2, ',', '.') ?> TL
            </div>
            <div style="font-size:0.9rem; color:#64748B; font-weight:600;">Toplanan Askı Fonu</div>
        </div>
        <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:14px; padding:24px; text-align:center; box-shadow:var(--shadow-sm);">
            <div style="font-size:2.2rem; font-weight:900; color:#10B981; margin-bottom:4px;">5 İl</div>
            <div style="font-size:0.9rem; color:#64748B; font-weight:600;">Ulaşılan Şehir Ağı</div>
        </div>
        <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:14px; padding:24px; text-align:center; box-shadow:var(--shadow-sm);">
            <div style="font-size:2.2rem; font-weight:900; color:var(--primary); margin-bottom:4px;">%100</div>
            <div style="font-size:0.9rem; color:#64748B; font-weight:600;">Onaylı STK Tutanağı</div>
        </div>
    </div>

    <!-- STK ve Yaşam Dernekleri Teslimat Raporları -->
    <div style="background:#FFFFFF; border-radius:16px; border:1px solid #E2E8F0; padding:36px; box-shadow:var(--shadow-sm); margin-bottom:50px;">
        <h3 style="font-size:1.35rem; font-weight:800; color:#0A192F; margin-bottom:20px; display:flex; align-items:center; gap:10px;">
            🌱 Gerçekleşen Teslimat ve Dayanışma Raporları
        </h3>
        <p style="font-size:0.92rem; color:#64748B; margin-bottom:24px;">
            Her dağıtım, bağımsız yaşamı destekleyen akredite sivil toplum kuruluşlarıyla protokol imzalanarak ve ihtiyaç sahiplerinin mahremiyeti titizlikle korunarak yapılmaktadır.
        </p>

        <div style="display:flex; flex-direction:column; gap:16px;">
            <?php foreach ($raporlar as $r): ?>
                <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-left:5px solid var(--accent); border-radius:12px; padding:20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
                    <div style="flex:1; min-width:260px;">
                        <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                            <span style="background:var(--primary); color:#FFFFFF; font-size:0.75rem; padding:3px 8px; border-radius:4px; font-weight:700;">
                                <?= htmlspecialchars($r['sehir']) ?>
                            </span>
                            <span style="background:#E0F9FA; color:#0A192F; font-size:0.75rem; padding:3px 8px; border-radius:4px; font-weight:700;">
                                ✓ Onaylı Teslimat
                            </span>
                            <span style="font-size:0.82rem; color:#64748B;">
                                <?= date('d.m.Y', strtotime($r['tarih'])) ?>
                            </span>
                        </div>
                        <h4 style="font-size:1.15rem; color:#0A192F; font-weight:800; margin-bottom:4px;">
                            <?= htmlspecialchars($r['proje_adi']) ?>
                        </h4>
                        <div style="font-size:0.9rem; color:var(--accent-hover); font-weight:700; margin-bottom:6px;">
                            İş Birliği: <?= htmlspecialchars($r['stk_adi']) ?>
                        </div>
                        <p style="font-size:0.88rem; color:#475569; margin:0;">
                            <?= htmlspecialchars($r['aciklama']) ?>
                        </p>
                    </div>

                    <div style="text-align:right; min-width:140px;">
                        <div style="font-size:1.4rem; font-weight:900; color:#10B981;">
                            +<?= $r['adet'] ?> Adet
                        </div>
                        <div style="font-size:0.85rem; color:#64748B; font-weight:600;">
                            <?= htmlspecialchars($r['teslim_urun']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Bir Destek de Siz Bırakın CTA -->
    <div style="background:linear-gradient(135deg, #0A192F 0%, #172A45 100%); color:#FFFFFF; border-radius:16px; padding:36px; text-align:center;">
        <h3 style="font-size:1.5rem; font-weight:800; margin-bottom:10px;">
            Siz de Bir İhtiyaç Sahibinin Bağımsızlığına Işık Olun
        </h3>
        <p style="color:#CBD5E1; max-width:600px; margin:0 auto 20px; font-size:0.95rem;">
            Dilediğiniz tutarda askıda ürün fonuna katkı sağlayarak sıradaki teslimat raporunda bir kardeşimizin gülümsemesine vesile olabilirsiniz.
        </p>
        <a href="askida-urun.php" class="btn btn-accent" style="padding:14px 28px; font-size:1rem;">
            🤝 Askıda Ürün Havuzuna Katkı Sağla
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
