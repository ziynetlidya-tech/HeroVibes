<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$page_title = "İletişim & Canlı Destek | HeroVibes";
$active_page = "contact";
require_once __DIR__ . '/includes/header.php';

$mesaj_sonuc = null;
$mesaj_hata = null;
$hedef_emailler = ['e.hanars21@gmail.com', 'aziynetlidya@gmail.com'];
$hedef_email_str = implode(', ', $hedef_emailler);

function sanitize_header_value($val) {
    return trim(str_replace(["\r", "\n"], '', $val));
}

// 1. GENEL İLETİŞİM FORMU (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'genel_iletisim') {
    $csrf = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $csrf)) {
        $mesaj_hata = "Güvenlik doğrulaması başarısız oldu. Lütfen sayfayı yenileyip tekrar deneyiniz.";
    } else {
        $ad_soyad = sanitize_header_value($_POST['ad_soyad'] ?? '');
        $email = sanitize_header_value($_POST['email'] ?? '');
        $konu = sanitize_header_value($_POST['konu'] ?? 'Genel Danışma');
        $mesaj = trim($_POST['mesaj'] ?? '');

        if (empty($ad_soyad) || empty($email) || empty($mesaj)) {
            $mesaj_hata = "Lütfen tüm zorunlu alanları doldurunuz.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $mesaj_hata = "Lütfen geçerli bir e-posta adresi giriniz.";
        } else {
            $subject = "HeroVibes İletişim Formu: " . $konu;
            $body = "Yeni İletişim Formu Mesajı:\n\n" .
                    "Ad Soyad: " . $ad_soyad . "\n" .
                    "E-Posta: " . $email . "\n" .
                    "Konu: " . $konu . "\n\n" .
                    "Mesaj:\n" . $mesaj . "\n\n" .
                    "Tarih: " . date('d.m.Y H:i:s') . "\n";

            $headers = "From: HeroVibes <no-reply@emirhanarslan.com.tr>\r\n" .
                       "Reply-To: " . $email . "\r\n" .
                       "Content-Type: text/plain; charset=UTF-8\r\n";

            $mail_ok = @mail($hedef_email_str, $subject, $body, $headers);

            $db_ok = false;
            $db = get_db_connection();
            if ($db) {
                try {
                    $db->query("CREATE TABLE IF NOT EXISTS `iletisim_mesajlari` (
                        `id` INT AUTO_INCREMENT PRIMARY KEY,
                        `ad_soyad` VARCHAR(100) NOT NULL,
                        `email` VARCHAR(100) NOT NULL,
                        `konu` VARCHAR(150),
                        `mesaj` TEXT NOT NULL,
                        `tarih` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

                    $stmt = $db->prepare("INSERT INTO iletisim_mesajlari (ad_soyad, email, konu, mesaj) VALUES (?, ?, ?, ?)");
                    $db_ok = $stmt->execute([$ad_soyad, $email, $konu, $mesaj]);
                } catch (Exception $e) {}
            }

            if ($mail_ok || $db_ok) {
                $mesaj_sonuc = "Mesajınız başarıyla iletildi! Ekibimiz en kısa sürede ({$email}) adresinize geri dönüş yapacaktır.";
            } else {
                $mesaj_hata = "Mesajınız iletilirken teknik bir sorun oluştu. Lütfen doğrudan e.hanars21@gmail.com veya aziynetlidya@gmail.com adresine e-posta gönderiniz.";
            }
        }
    }
}

// 2. İŞARET DİLİ DESTEK FORMU (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'isaret_dili') {
    $csrf = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $csrf)) {
        $mesaj_hata = "Güvenlik doğrulaması başarısız oldu. Lütfen sayfayı yenileyip tekrar deneyiniz.";
    } else {
        $ad_soyad = sanitize_header_value($_POST['ad_soyad'] ?? '');
        $iletisim = sanitize_header_value($_POST['iletisim'] ?? '');
        $tarih = trim($_POST['talep_tarihi'] ?? date('Y-m-d'));
        $saat = sanitize_header_value($_POST['talep_saati'] ?? '14:00 - 14:30');
        $notlar = trim($_POST['notlar'] ?? '');

        if (empty($ad_soyad) || empty($iletisim)) {
            $mesaj_hata = "Lütfen adınız soyadınız ve iletişim e-posta adresinizi giriniz.";
        } elseif (!filter_var($iletisim, FILTER_VALIDATE_EMAIL)) {
            $mesaj_hata = "Lütfen görüntülü görüşme bağlantısı için geçerli bir e-posta adresi giriniz.";
        } elseif ($tarih < date('Y-m-d')) {
            $mesaj_hata = "Geçmiş bir tarih için randevu oluşturulamaz. Lütfen bugün veya ileri bir tarih seçiniz.";
        } else {
            $subject = "HeroVibes [İŞARET DİLİ RANDEVU TALEBİ]: " . $ad_soyad;
            $body = "Yeni İşaret Dili Canlı Destek Randevusu:\n\n" .
                    "Kullanıcı: " . $ad_soyad . "\n" .
                    "İletişim Adresi/No: " . $iletisim . "\n" .
                    "Tercih Edilen Tarih: " . $tarih . "\n" .
                    "Tercih Edilen Saat: " . $saat . "\n" .
                    "Konu / Notlar: " . $notlar . "\n\n" .
                    "Tarih: " . date('d.m.Y H:i:s') . "\n";

            $headers = "From: HeroVibes <no-reply@emirhanarslan.com.tr>\r\n" .
                       "Reply-To: " . $iletisim . "\r\n" .
                       "Content-Type: text/plain; charset=UTF-8\r\n";

            $mail_ok = @mail($hedef_email_str, $subject, $body, $headers);

            $db_ok = false;
            $db = get_db_connection();
            if ($db) {
                try {
                    $db->query("CREATE TABLE IF NOT EXISTS `destek_talepleri` (
                        `id` INT AUTO_INCREMENT PRIMARY KEY,
                        `ad_soyad` VARCHAR(100) NOT NULL,
                        `iletisim` VARCHAR(120) NOT NULL,
                        `destek_turu` VARCHAR(50) NOT NULL,
                        `talep_tarihi` DATE NOT NULL,
                        `talep_saati` VARCHAR(30) NOT NULL,
                        `notlar` TEXT,
                        `durum` VARCHAR(30) DEFAULT 'Onaylandı',
                        `olusturma_tarihi` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

                    $stmt = $db->prepare("INSERT INTO destek_talepleri (ad_soyad, iletisim, destek_turu, talep_tarihi, talep_saati, notlar, durum) VALUES (?, ?, 'isaret_dili_goruntulu', ?, ?, ?, 'Onaylandı')");
                    $db_ok = $stmt->execute([$ad_soyad, $iletisim, $tarih, $saat, $notlar]);
                } catch (Exception $e) {}
            }

            if ($mail_ok || $db_ok) {
                $mesaj_sonuc = "İşaret Dili Randevu talebiniz başarıyla alındı! ({$iletisim}) adresinize görüntülü bağlantı daveti iletilecektir.";
            } else {
                $mesaj_hata = "Randevu talebiniz kaydedilirken teknik bir sorun oluştu. Lütfen doğrudan e.hanars21@gmail.com veya aziynetlidya@gmail.com üzerinden bize ulaşınız.";
            }
        }
    }
}
?>

<div class="container section-padding">
    <div class="section-header">
        <span class="section-badge">BİZE ULAŞIN</span>
        <h1 class="section-title">İletişim &amp; Canlı Destek</h1>
        <p class="section-subtitle">
            Ürünlerimiz hakkında bilgi almak, siparişinizi danışmak veya işaret diliyle görüntülü destek randevusu oluşturmak için formu kullanabilirsiniz.
        </p>
    </div>

    <?php if ($mesaj_sonuc): ?>
        <div role="status" aria-live="polite" style="background:#ECFDF5; border:2px solid #10B981; color:#065F46; padding:18px 24px; border-radius:12px; margin-bottom:30px; font-weight:700; text-align:center;">
            ✓ <?= htmlspecialchars($mesaj_sonuc, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if ($mesaj_hata): ?>
        <div role="alert" style="background:#FEF2F2; border:2px solid #EF4444; color:#991B1B; padding:18px 24px; border-radius:12px; margin-bottom:30px; font-weight:700; text-align:center;">
            ⚠️ <?= htmlspecialchars($mesaj_hata, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <div class="contact-main-grid">
        <!-- Sol: İletişim Bilgileri -->
        <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:16px; padding:32px;">
            <h3 style="font-size:1.3rem; color:#0A192F; font-weight:800; margin-bottom:16px;">
                İletişim Kanalları
            </h3>
            <p style="font-size:0.92rem; color:#64748B; line-height:1.6; margin-bottom:24px;">
                Tüm sorularınız, önerileriniz ve kurumsal iş birlikleri için doğrudan e-posta adreslerimiz üzerinden bize ulaşabilirsiniz.
            </p>

            <div style="display:flex; flex-direction:column; gap:20px; margin-bottom:30px;">
                <div style="display:flex; align-items:flex-start; gap:14px;">
                    <div style="font-size:1.8rem; color:var(--accent);">✉️</div>
                    <div>
                        <div style="font-size:0.85rem; color:#64748B; font-weight:600; margin-bottom:4px;">Doğrudan E-Posta</div>
                        <div style="display:flex; flex-direction:column; gap:6px;">
                            <strong style="color:#0A192F; font-size:1.05rem;">
                                <a href="mailto:e.hanars21@gmail.com" style="color:var(--accent-hover); text-decoration:none;">e.hanars21@gmail.com</a>
                            </strong>
                            <strong style="color:#0A192F; font-size:1.05rem;">
                                <a href="mailto:aziynetlidya@gmail.com" style="color:var(--accent-hover); text-decoration:none;">aziynetlidya@gmail.com</a>
                            </strong>
                        </div>
                    </div>
                </div>

                <div style="display:flex; align-items:center; gap:14px;">
                    <div style="font-size:1.8rem; color:var(--accent);">📍</div>
                    <div>
                        <div style="font-size:0.85rem; color:#64748B; font-weight:600;">Konum / Şehir</div>
                        <strong style="color:#0A192F; font-size:1.05rem;">Ankara, Türkiye</strong>
                    </div>
                </div>

                <div style="display:flex; align-items:center; gap:14px;">
                    <div style="font-size:1.8rem; color:var(--accent);">⚡</div>
                    <div>
                        <div style="font-size:0.85rem; color:#64748B; font-weight:600;">Yanıt Süresi</div>
                        <strong style="color:#0A192F; font-size:1.05rem;">Ortalama 1-2 İş Saati</strong>
                    </div>
                </div>
            </div>

            <div style="background:#E0F9FA; border-left:4px solid var(--accent); padding:16px; border-radius:8px;">
                <h4 style="font-size:0.95rem; color:#0A192F; margin-bottom:4px;">💡 Hızlı Destek Güvencesi</h4>
                <p style="font-size:0.85rem; color:#475569; margin:0;">
                    Form üzerinden iletilen tüm mesajlar anında kurucu ekibimizin gelen kutusuna (<strong>e.hanars21@gmail.com</strong> ve <strong>aziynetlidya@gmail.com</strong>) düşer ve en kısa sürede yanıtlanır.
                </p>
            </div>
        </div>

        <!-- Sağ: Genel İletişim & İşaret Dili Formları -->
        <div style="display:flex; flex-direction:column; gap:30px;">
            <!-- 1. Form: Genel İletişim Formu -->
            <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:16px; padding:32px; box-shadow:var(--shadow-sm);">
                <h3 style="font-size:1.25rem; font-weight:800; color:#0A192F; margin-bottom:6px;">
                    ✉️ Bize Mesaj Gönderin
                </h3>
                <p style="font-size:0.85rem; color:#64748B; margin-bottom:20px;">
                    Formu doldurarak doğrudan <strong>e.hanars21@gmail.com</strong> ve <strong>aziynetlidya@gmail.com</strong> adreslerine mesajınızı iletebilirsiniz.
                </p>

                <form action="iletisim.php" method="POST" style="display:flex; flex-direction:column; gap:14px;">
                    <input type="hidden" name="form_type" value="genel_iletisim">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                    <div>
                        <label for="iletisim-ad-soyad" style="display:block; font-size:0.85rem; font-weight:700; color:#0A192F; margin-bottom:4px;">Adınız Soyadınız *</label>
                        <input type="text" id="iletisim-ad-soyad" name="ad_soyad" required placeholder="Adınız ve soyadınızı giriniz" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:0.95rem;">
                    </div>

                    <div>
                        <label for="iletisim-email" style="display:block; font-size:0.85rem; font-weight:700; color:#0A192F; margin-bottom:4px;">E-Posta Adresiniz *</label>
                        <input type="email" id="iletisim-email" name="email" required placeholder="ornek@alanadi.com" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:0.95rem;">
                    </div>

                    <div>
                        <label for="iletisim-konu" style="display:block; font-size:0.85rem; font-weight:700; color:#0A192F; margin-bottom:4px;">Konu</label>
                        <select id="iletisim-konu" name="konu" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:0.95rem;">
                            <option value="Ürün Bilgisi & Danışmanlık">Ürün Bilgisi &amp; Danışmanlık</option>
                            <option value="Askıda Ürün Hakkında">Askıda Ürün Hakkında</option>
                            <option value="Kargo ve Teslimat">Kargo ve Teslimat</option>
                            <option value="Öneri ve İş Birliği">Öneri ve İş Birliği</option>
                        </select>
                    </div>

                    <div>
                        <label for="iletisim-mesaj" style="display:block; font-size:0.85rem; font-weight:700; color:#0A192F; margin-bottom:4px;">Mesajınız *</label>
                        <textarea id="iletisim-mesaj" name="mesaj" rows="4" required placeholder="Mesajınızı buraya yazınız..." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:0.95rem;"></textarea>
                    </div>

                    <button type="submit" class="btn btn-accent" style="width:100%; padding:12px; font-size:1rem;">
                        ✉️ Mesajı Gönder
                    </button>
                </form>
            </div>

            <!-- 2. Form: İşaret Dili Randevu Formu -->
            <div id="isaret-dili" style="background:#FFFFFF; border:2px solid var(--accent); border-radius:16px; padding:32px; box-shadow:var(--shadow-md);">
                <div style="display:flex; align-items:center; gap:10px; margin-bottom:8px;">
                    <span style="font-size:1.8rem;">🤟</span>
                    <div>
                        <h3 style="font-size:1.25rem; font-weight:800; color:#0A192F; margin:0;">
                            İşaret Diliyle Canlı Destek Randevusu
                        </h3>
                        <span style="font-size:0.8rem; color:var(--accent-hover); font-weight:700;">İşitme Engelli Kullanıcılarımıza Özel Görüntülü Randevu</span>
                    </div>
                </div>

                <div style="background:#E0F9FA; border:1px solid #00C4CC; border-radius:8px; padding:12px; margin-top:8px; text-align:center;">
                    <div style="font-size:0.85rem; color:#0A192F; font-weight:700; margin-bottom:6px;">⚡ Hemen Görüşme Başlatmak İster Misiniz?</div>
                    <a href="canli-destek-odasi.php" class="btn btn-accent" style="width:100%; justify-content:center; padding:10px; font-size:0.9rem;">
                        📹 Canlı İşaret Dili Odasına Şimdi Katıl →
                    </a>
                </div>

                <form action="iletisim.php#isaret-dili" method="POST" style="display:flex; flex-direction:column; gap:14px; margin-top:14px;">
                    <input type="hidden" name="form_type" value="isaret_dili">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                    <div>
                        <label for="randevu-ad-soyad" style="display:block; font-size:0.85rem; font-weight:700; color:#0A192F; margin-bottom:4px;">Adınız ve Soyadınız *</label>
                        <input type="text" id="randevu-ad-soyad" name="ad_soyad" required placeholder="Adınız ve soyadınızı giriniz" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:0.95rem;">
                    </div>

                    <div>
                        <label for="randevu-iletisim" style="display:block; font-size:0.85rem; font-weight:700; color:#0A192F; margin-bottom:4px;">İletişim Adresiniz (E-Posta) *</label>
                        <input type="email" id="randevu-iletisim" name="iletisim" required placeholder="Görüntülü görüşme bağlantısı gönderilecek e-posta adresi" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:0.95rem;">
                    </div>

                    <div class="contact-subgrid" style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                        <div>
                            <label for="randevu-tarih" style="display:block; font-size:0.85rem; font-weight:700; color:#0A192F; margin-bottom:4px;">Randevu Tarihi</label>
                            <input type="date" id="randevu-tarih" name="talep_tarihi" value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>" required style="width:100%; padding:10px; border:1px solid #CBD5E1; border-radius:8px; font-size:0.95rem;">
                        </div>
                        <div>
                            <label for="randevu-saat" style="display:block; font-size:0.85rem; font-weight:700; color:#0A192F; margin-bottom:4px;">Saat Aralığı (08:00 - 23:00)</label>
                            <select id="randevu-saat" name="talep_saati" style="width:100%; padding:10px; border:1px solid #CBD5E1; border-radius:8px; font-size:0.95rem;">
                                <?php
                                for ($h = 8; $h < 23; $h++) {
                                    $s1 = sprintf('%02d:00 - %02d:30', $h, $h);
                                    $s2 = sprintf('%02d:30 - %02d:00', $h, $h + 1);
                                    $sel1 = ($s1 === '14:00 - 14:30') ? 'selected' : '';
                                    echo "<option value=\"{$s1}\" {$sel1}>{$s1}</option>\n";
                                    echo "<option value=\"{$s2}\">{$s2}</option>\n";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="randevu-notlar" style="display:block; font-size:0.85rem; font-weight:700; color:#0A192F; margin-bottom:4px;">Görüşme Notu / Konu</label>
                        <textarea id="randevu-notlar" name="notlar" rows="2" placeholder="Örn: Akıllı baston kutu açılımı ve kullanımı hakkında bilgi almak istiyorum." style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:0.95rem;"></textarea>
                    </div>

                    <button type="submit" class="btn btn-accent" style="width:100%; padding:12px; font-size:1rem;">
                        🤟 Randevuyu Onayla ve Gönder
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>